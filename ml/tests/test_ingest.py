"""Uji skrip ingest tanpa jaringan, memakai respons tiruan sesuai dokumentasi tiap sumber."""

from __future__ import annotations

import csv
import json
import sys
import threading
import zipfile
from datetime import datetime, timedelta, timezone
from email.utils import format_datetime
from http.server import BaseHTTPRequestHandler, HTTPServer
from pathlib import Path

import duckdb
import numpy as np
import pytest
import rasterio
import requests
from rasterio.transform import from_origin

from ingest import bps, common, gtfs, inarisk, osm, overture, worldpop

LAT, LNG = -6.2305, 106.8495


class FakeResponse:
    def __init__(self, payload): self.payload = payload
    def json(self): return self.payload


@pytest.fixture()
def workspace(tmp_path, monkeypatch):
    areas = tmp_path / "areas.csv"
    areas.write_text(f"area_code,name,city,latitude,longitude\ntebet,Tebet,Jakarta Selatan,{LAT},{LNG}\n")
    for module in (bps, gtfs, inarisk, osm, overture, worldpop):
        monkeypatch.setattr(module, "FEATURE_DIR", tmp_path / "features")
        if hasattr(module, "RAW_DIR"):
            monkeypatch.setattr(module, "RAW_DIR", tmp_path / "raw")
    monkeypatch.setattr(common, "STATE_DIR", tmp_path / "raw" / "state")
    monkeypatch.setattr("time.sleep", lambda _: None)

    def execute(module, *args, areas_flag=True):
        flags = ["--areas", str(areas), "--period", "2026-12"] if areas_flag else []
        monkeypatch.setattr(sys, "argv", ["x", *args, *flags])
        return module.main()

    return tmp_path, execute


def rows(path: Path) -> list[dict[str, str]]:
    with path.open(newline="", encoding="utf-8") as handle:
        return list(csv.DictReader(handle))


def node(i, north, east=0, **tags):
    lat, lng = common.offset_point(LAT, LNG, north, east)
    return {"type": "node", "id": i, "lat": lat, "lon": lng, "tags": tags}


def osm_payload(offices=10):
    building = node(3, 320, amenity="cafe", name="Kopi A")
    building.update(type="way", center={"lat": building.pop("lat"), "lon": building.pop("lon")})
    south, north = common.offset_point(LAT, LNG, -500, 200), common.offset_point(LAT, LNG, 500, 200)
    road = {"type": "way", "id": 99, "tags": {"highway": "primary"},
            "geometry": [{"lat": p[0], "lon": p[1]} for p in (south, north)]}
    return {"osm3s": {"timestamp_osm_base": "2026-12-23T00:00:00Z"}, "elements": [
        node(1, 300, amenity="cafe", name="Kopi A", brand="Kopi A"), building,
        node(2, 800, amenity="cafe", name="Kopi B"), node(4, 3000, railway="station"),
        *[node(100 + i, 600, i * 20, office="company") for i in range(offices)], road,
    ]}


def test_osm_features_deduplicate_and_keep_manual_labels(workspace, monkeypatch):
    base, execute = workspace
    monkeypatch.setattr(osm, "http_request", lambda *a, **k: FakeResponse(osm_payload()))
    assert execute(osm) == 0

    row = rows(base / "features/osm.csv")[0]
    assert (row["cafe_count_500m"], row["cafe_count_1km"], row["office_count_1km"]) == ("1", "2", "10")
    assert (row["nearest_cafe_m"], row["nearest_station_m"]) == ("300", "3000")
    assert row["main_road_distance_m"] == "200"
    assert row["nearest_bus_stop_m"] == ""

    cafes = base / "features/cafes_osm.csv"
    cafes.write_text(cafes.read_text().replace(",,,,OpenStreetMap", ",takeaway,low,2026-12-24,OpenStreetMap"))
    assert execute(osm, "--refresh") == 0
    assert {c["concept"] for c in rows(cafes)} == {"takeaway"}


def test_osm_sparse_mapping_is_unknown_and_partial_response_is_rejected(workspace, monkeypatch):
    base, execute = workspace
    monkeypatch.setattr(osm, "http_request", lambda *a, **k: FakeResponse(osm_payload(offices=1)))
    execute(osm)
    assert rows(base / "features/osm.csv")[0]["cafe_count_500m"] == ""

    broken = {"remark": "runtime error: Query timed out", "elements": []}
    monkeypatch.setattr(osm, "http_request", lambda *a, **k: FakeResponse(broken))
    assert execute(osm, "--refresh") == 1


def write_raster(path: Path, value: float) -> None:
    size = 1 / 1200
    data = np.full((60, 60), value, dtype="float32")
    with rasterio.open(path, "w", driver="GTiff", height=60, width=60, count=1, dtype="float32",
                       crs="EPSG:4326", nodata=-99999,
                       transform=from_origin(LNG - 30 * size, LAT + 30 * size, size, size)) as target:
        target.write(data, 1)


def test_worldpop_sums_circle_and_keeps_nodata_unknown(workspace):
    base, execute = workspace
    write_raster(base / "pop.tif", 10)
    execute(worldpop, "--file", str(base / "pop.tif"))
    row = rows(base / "features/worldpop.csv")[0]
    cell = (common.EARTH_RADIUS_M * np.radians(1 / 1200)) ** 2 * np.cos(np.radians(LAT))
    assert int(row["population_1km"]) == pytest.approx(np.pi * 1000**2 / cell * 10, rel=0.03)
    assert int(row["population_500m"]) == pytest.approx(np.pi * 500**2 / cell * 10, rel=0.05)

    write_raster(base / "empty.tif", -99999)
    execute(worldpop, "--file", str(base / "empty.tif"))
    assert rows(base / "features/worldpop.csv")[0]["population_1km"] == ""


def test_gtfs_groups_platforms_and_counts_routes(workspace):
    base, execute = workspace
    a, b, c = (common.offset_point(LAT, LNG, n, 0) for n in (200, 220, 5000))
    with zipfile.ZipFile(base / "g.zip", "w") as archive:
        archive.writestr("stops.txt", "stop_id,stop_lat,stop_lon,location_type,parent_station\n"
                         f"S,{LAT},{LNG},1,\nA,{a[0]},{a[1]},0,S\nB,{b[0]},{b[1]},,S\nC,{c[0]},{c[1]},0,\n")
        archive.writestr("trips.txt", "route_id,trip_id\nR1,T1\nR2,T2\nR3,T3\n")
        archive.writestr("stop_times.txt", "trip_id,stop_id\nT1,A\nT2,B\nT3,C\n")
    execute(gtfs, "--file", str(base / "g.zip"))
    row = rows(base / "features/gtfs.csv")[0]
    assert row["nearest_transjakarta_stop_m"] == "200"
    assert (row["transjakarta_stop_count_1km"], row["transjakarta_route_count_1km"]) == ("1", "2")


def test_overture_filters_category_status_and_confidence(workspace):
    base, execute = workspace
    values = []
    cases = [("a", 300, "coffee_shop", 0.9, "open"), ("b", 700, "cafe", 0.9, None),
             ("c", 100, "bank", 0.9, "open"), ("d", 100, "cafe", 0.1, "open"),
             ("e", 100, "cafe", 0.9, "permanently_closed")]
    for key, north, category, confidence, status in cases:
        lat, lng = common.offset_point(LAT, LNG, north, 0)
        state = f"'{status}'" if status else "NULL::VARCHAR"
        values.append(f"('{key}', {{'primary': '{key}'}}, {{'xmin': {lng}, 'xmax': {lng}, 'ymin': {lat}, "
                      f"'ymax': {lat}}}, {{'primary': '{category}', 'hierarchy': ['food_and_drink', "
                      f"'{category}']}}, {confidence}, {state})")
    duckdb.sql(f"COPY (SELECT * FROM (VALUES {','.join(values)}) t(id, names, bbox, taxonomy, confidence, "
               f"operating_status)) TO '{base / 'p.parquet'}' (FORMAT parquet)")
    execute(overture, "--path", str(base / "p.parquet"))
    row = rows(base / "features/overture.csv")[0]
    assert (row["overture_cafe_count_500m"], row["overture_cafe_count_1km"]) == ("1", "2")


def test_inarisk_ignores_nodata(workspace, monkeypatch):
    base, execute = workspace
    sent = {}

    def respond(*args, **kwargs):
        sent.update(kwargs["data"])
        return FakeResponse({"samples": [{"value": "0.2"}, {"value": "0.6"}, {"value": "NoData"}]})

    monkeypatch.setattr(inarisk, "http_request", respond)
    execute(inarisk)
    row = rows(base / "features/inarisk.csv")[0]
    assert (row["flood_hazard_index_mean"], row["flood_hazard_index_max"]) == ("0.4", "0.6")
    assert row["flood_sample_count"] == "2"
    assert '"points": [[106.8495, -6.2305]' in sent["geometry"]

    monkeypatch.setattr(inarisk, "http_request", lambda *a, **k: FakeResponse({"error": {"message": "x"}}))
    assert execute(inarisk) == 1


def test_bps_decodes_documented_key(workspace, monkeypatch):
    base, execute = workspace
    monkeypatch.setenv("BPS_API_KEY", "rahasia")
    monkeypatch.setattr(bps, "http_request", lambda *a, **k: FakeResponse({
        "status": "OK", "data-availability": "available",
        "var": [{"val": 145, "label": "Contoh", "unit": "persen"}],
        "vervar": [{"val": 9999, "label": "Indonesia"}], "turvar": [{"val": 289, "label": "Total"}],
        "tahun": [{"val": 100, "label": "2000"}], "turtahun": [{"val": 0, "label": "Tahun"}],
        "datacontent": {"99991452891000": 83.68},
    }))
    execute(bps, "data", "--domain", "0000", "--var", "145", "--period-id", "100", areas_flag=False)
    row = rows(base / "features/bps.csv")[0]
    assert (row["region"], row["year"], row["value"]) == ("Indonesia", "2000", "83.68")


def test_api_key_never_appears_in_errors(monkeypatch):
    def fail(*args, **kwargs):
        raise requests.ConnectionError("https://x/?key=rahasia")

    monkeypatch.setattr(requests, "request", fail)
    with pytest.raises(common.IngestError) as caught:
        common.http_request("GET", "https://x/key/rahasia", retries=0, secrets=["rahasia"])
    assert "rahasia" not in str(caught.value)


def test_upsert_keeps_other_periods(tmp_path):
    path = tmp_path / "x.csv"
    common.upsert_csv(path, [{"area_code": "a", "period": "2026-11", "v": 1}], ("area_code", "period"))
    common.upsert_csv(path, [{"area_code": "a", "period": "2026-12", "v": None}], ("area_code", "period"))
    common.upsert_csv(path, [{"area_code": "a", "period": "2026-12", "v": 3}], ("area_code", "period"))
    assert [(r["period"], r["v"]) for r in rows(path)] == [("2026-11", "1"), ("2026-12", "3")]


def add_areas(base: Path, *codes: str) -> None:
    with (base / "areas.csv").open("a") as handle:
        handle.writelines(f"{code},{code},Jakarta Selatan,{LAT},{LNG}\n" for code in codes)


def respond_in_order(monkeypatch, module, *outcomes):
    """Setiap permintaan memakai hasil berikutnya; Exception dilempar. Mengembalikan daftar panggilan."""
    calls, queue = [], list(outcomes)

    def respond(*args, **kwargs):
        calls.append((args, kwargs))
        outcome = queue.pop(0)
        if isinstance(outcome, BaseException):
            raise outcome
        return FakeResponse(outcome)

    monkeypatch.setattr(module, "http_request", respond)
    return calls


@pytest.mark.parametrize("stop", [common.RateLimitError("HTTP 429", 429), KeyboardInterrupt()])
@pytest.mark.parametrize("module, payload, output", [
    (osm, osm_payload(), "osm.csv"), (inarisk, {"samples": [{"value": "0.2"}]}, "inarisk.csv"),
])
def test_area_scripts_resume_after_limit_or_pause(workspace, monkeypatch, module, payload, output, stop):
    base, execute = workspace
    add_areas(base, "b", "c")
    respond_in_order(monkeypatch, module, payload, stop)
    with pytest.raises(type(stop)):
        execute(module)
    assert [r["area_code"] for r in rows(base / "features" / output)] == ["tebet"]

    # Hapus cache mentah untuk meniru pergantian hari; progres tetap harus dipakai.
    for path in (base / "raw").glob("osm/*/*.json"):
        path.unlink()
    calls = respond_in_order(monkeypatch, module, payload, payload)
    assert execute(module) == 0
    assert len(calls) == 2
    assert len(rows(base / "features" / output)) == 3
    assert not list((base / "raw/state").iterdir())


def test_only_failed_areas_are_repeated_and_restart_starts_over(workspace, monkeypatch):
    base, execute = workspace
    add_areas(base, "b", "c")
    good = {"samples": [{"value": "0.2"}]}
    respond_in_order(monkeypatch, inarisk, good, common.IngestError("x"), good)
    assert execute(inarisk) == 1
    calls = respond_in_order(monkeypatch, inarisk, common.IngestError("x"))
    assert execute(inarisk) == 1
    assert len(calls) == 1
    calls = respond_in_order(monkeypatch, inarisk, good, good, good)
    assert execute(inarisk, "--restart") == 0
    assert len(calls) == 3


def test_repeated_failures_stop_the_run(workspace, monkeypatch):
    base, execute = workspace
    add_areas(base, "b", "c", "d")
    calls = respond_in_order(monkeypatch, inarisk, *[common.IngestError("x")] * 4)
    with pytest.raises(common.IngestError, match="berturut-turut"):
        execute(inarisk)
    assert len(calls) == 3


def test_osm_ignores_truncated_cache(workspace, monkeypatch):
    base, execute = workspace
    respond_in_order(monkeypatch, osm, osm_payload())
    execute(osm)
    next((base / "raw/osm").glob("*/*.json")).write_text('{"elements": [')
    calls = respond_in_order(monkeypatch, osm, osm_payload())
    assert execute(osm) == 0
    assert len(calls) == 1


def test_bps_list_resumes_from_last_page(workspace, monkeypatch):
    def page(number):
        return {"status": "OK", "data": [{"pages": 3}, [{"var_id": number}]]}

    respond_in_order(monkeypatch, bps, page(1), page(2), common.RateLimitError("HTTP 429", 429))
    with pytest.raises(common.RateLimitError):
        bps.fetch_list("list/x", "rahasia")
    calls = respond_in_order(monkeypatch, bps, page(3))
    assert [i["var_id"] for i in bps.fetch_list("list/x", "rahasia")] == [1, 2, 3]
    assert calls[0][1]["params"]["page"] == 3


def test_overture_reuses_finished_read(workspace, monkeypatch):
    base, execute = workspace
    cafe = {"id": "a", "name": "A", "category": "cafe", "confidence": 0.9, "lat": LAT, "lng": LNG}
    reads = []
    monkeypatch.setattr(overture, "read_s3", lambda *a: reads.append(a) or [cafe])
    real = overture.upsert_csv
    monkeypatch.setattr(overture, "upsert_csv", lambda *a, **k: (_ for _ in ()).throw(KeyboardInterrupt()))
    with pytest.raises(KeyboardInterrupt):
        execute(overture, "--release", "r1")
    monkeypatch.setattr(overture, "upsert_csv", real)
    assert execute(overture, "--release", "r1") == 0
    assert len(reads) == 1


def http_reply(status, body="", **headers):
    response = requests.Response()
    response.status_code, response._content = status, body.encode()
    response.headers.update({k.replace("_", "-"): v for k, v in headers.items()})
    return response


def test_http_retries_then_reports_limit(monkeypatch):
    waits, queue = [], []
    monkeypatch.setattr("time.sleep", waits.append)
    monkeypatch.setattr(requests, "request", lambda *a, **k: queue.pop(0))

    queue[:] = [http_reply(429, Retry_After="7"), http_reply(200, "ok")]
    assert common.http_request("GET", "https://x").text == "ok"
    assert waits == [7]

    waits.clear()
    later = format_datetime(datetime.now(timezone.utc) + timedelta(hours=1), usegmt=True)
    queue[:] = [http_reply(429, Retry_After=later)]
    with pytest.raises(common.RateLimitError, match="menit"):
        common.http_request("GET", "https://x")
    assert waits == []

    queue[:] = [http_reply(403, "Developer Over Queries Per Day")]
    with pytest.raises(common.RateLimitError):
        common.http_request("GET", "https://x")
    queue[:] = [http_reply(403, "Forbidden")]
    with pytest.raises(common.IngestError) as caught:
        common.http_request("GET", "https://x")
    assert not isinstance(caught.value, common.RateLimitError)


@pytest.fixture()
def file_server():
    """Server HTTP asli yang mendukung Range/If-Range dan dapat memutus koneksi di tengah."""
    state = {"body": bytes(range(256)) * 20000, "etag": '"v1"', "cut_after": None, "ranges": []}

    class Handler(BaseHTTPRequestHandler):
        def do_GET(self):
            body, requested = state["body"], self.headers.get("Range")
            state["ranges"].append(requested)
            start = 0
            if requested and self.headers.get("If-Range") == state["etag"]:
                start = int(requested.removeprefix("bytes=").rstrip("-"))
                self.send_response(206)
                self.send_header("Content-Range", f"bytes {start}-{len(body) - 1}/{len(body)}")
            else:
                self.send_response(200)
            self.send_header("ETag", state["etag"])
            self.send_header("Content-Length", str(len(body) - start))
            self.end_headers()
            cut, state["cut_after"] = state["cut_after"], None
            self.wfile.write(body[start:start + cut] if cut else body[start:])

        def log_message(self, *args): pass

    server = HTTPServer(("127.0.0.1", 0), Handler)
    threading.Thread(target=server.serve_forever, daemon=True).start()
    state["url"] = f"http://127.0.0.1:{server.server_port}/file"
    yield state
    server.shutdown()
    server.server_close()


@pytest.mark.parametrize("changed", [False, True])
def test_download_resumes_unless_file_changed(tmp_path, monkeypatch, file_server, changed):
    monkeypatch.setenv("NO_PROXY", "127.0.0.1")
    target = tmp_path / "file.bin"
    file_server["cut_after"] = 3_000_000
    monkeypatch.setattr("time.sleep", lambda _: (_ for _ in ()).throw(KeyboardInterrupt()))
    with pytest.raises(KeyboardInterrupt):
        common.download(file_server["url"], target)
    assert not target.exists()
    kept = (tmp_path / "file.bin.part").stat().st_size
    assert kept > 0

    if changed:
        file_server.update(body=b"baru" * 1000, etag='"v2"')
    common.download(file_server["url"], target)
    assert file_server["ranges"] == [None, f"bytes={kept}-"]
    assert target.read_bytes() == file_server["body"]
    assert [p.name for p in tmp_path.iterdir()] == ["file.bin"]


def test_run_exit_codes():
    def raises(error):
        def main(): raise error
        return main

    for error, code in ((common.RateLimitError("x"), 75), (KeyboardInterrupt(), 130), (common.IngestError("x"), 1)):
        with pytest.raises(SystemExit) as caught:
            common.run(raises(error))
        assert caught.value.code == code
