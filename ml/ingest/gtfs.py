"""GTFS Transjakarta: halte terdekat, jumlah halte, dan jumlah rute.

Jalankan dari folder ml/:  python -m ingest.gtfs
"""

from __future__ import annotations

import csv
import io
import zipfile
from datetime import datetime, timezone
from pathlib import Path
from typing import Any, Iterator

from ingest.common import (
    FEATURE_DIR, RAW_DIR, WIB, IngestError, base_parser, distance_m, download, load_areas, nearest,
    now_utc, run, upsert_csv, valid_period,
)

URL = "https://gtfs.transjakarta.co.id/files/file_gtfs.zip"


def read_table(archive: zipfile.ZipFile, name: str) -> Iterator[dict[str, str]]:
    try:
        with archive.open(name) as handle:
            yield from csv.DictReader(io.TextIOWrapper(handle, encoding="utf-8-sig", newline=""))
    except KeyError as error:
        raise IngestError(f"{name} tidak ada di berkas GTFS.") from error


def load_stops(archive: zipfile.ZipFile) -> list[dict[str, Any]]:
    stops = []
    for row in read_table(archive, "stops.txt"):
        # Hanya titik naik/turun; stasiun induk, pintu masuk, dan node dilewati.
        if (row.get("location_type") or "0").strip() not in {"", "0"}:
            continue
        try:
            lat, lng = float(row["stop_lat"]), float(row["stop_lon"])
        except (TypeError, ValueError):
            continue
        stops.append({
            "id": row["stop_id"], "lat": lat, "lng": lng,
            # Beberapa peron pada satu halte dihitung sebagai satu halte.
            "group": (row.get("parent_station") or "").strip() or row["stop_id"],
        })
    if not stops:
        raise IngestError("Tidak ada halte valid di stops.txt.")
    return stops


def load_stop_routes(archive: zipfile.ZipFile) -> dict[str, set[str]]:
    trip_route = {row["trip_id"]: row["route_id"] for row in read_table(archive, "trips.txt")}
    routes: dict[str, set[str]] = {}
    for row in read_table(archive, "stop_times.txt"):
        route = trip_route.get(row["trip_id"])
        if route:
            routes.setdefault(row["stop_id"], set()).add(route)
    return routes


def build_features(
    stops: list[dict[str, Any]], routes: dict[str, set[str]], lat: float, lng: float,
) -> dict[str, Any]:
    measured = [(distance_m(lat, lng, s["lat"], s["lng"]), s) for s in stops]
    near = [s for d, s in measured if d <= 1000]
    return {
        "nearest_transjakarta_stop_m": nearest(d for d, _ in measured),
        "transjakarta_stop_count_1km": len({s["group"] for s in near}),
        "transjakarta_route_count_1km": len(set().union(*(routes.get(s["id"], set()) for s in near))),
    }


def main() -> int:
    parser = base_parser("Hitung akses Transjakarta dari GTFS resmi.")
    parser.add_argument("--file", type=Path, help="Pakai ZIP GTFS yang sudah diunduh")
    parser.add_argument("--refresh", action="store_true", help="Unduh ulang berkas bulan ini")
    args = parser.parse_args()
    period = valid_period(args.period)
    areas = load_areas(args.areas, args.only)

    month = datetime.now(WIB).strftime("%Y-%m")
    path = args.file or download(URL, RAW_DIR / "gtfs" / f"transjakarta-{month}.zip", refresh=args.refresh)
    try:
        with zipfile.ZipFile(path) as archive:
            stops = load_stops(archive)
            routes = load_stop_routes(archive)
            # Tanggal stops.txt di dalam ZIP dipakai sebagai umur data.
            updated = datetime(*archive.getinfo("stops.txt").date_time, tzinfo=timezone.utc).date()
    except (zipfile.BadZipFile, FileNotFoundError) as error:
        raise IngestError(f"Berkas GTFS tidak valid: {path}") from error

    rows = [{
        "area_code": area.code,
        "period": period,
        **build_features(stops, routes, area.lat, area.lng),
        "source": "GTFS PT Transportasi Jakarta",
        "source_updated_at": updated.isoformat(),
        "retrieved_at": now_utc(),
    } for area in areas]
    upsert_csv(FEATURE_DIR / "gtfs.csv", rows, ("area_code", "period"))
    return 0


if __name__ == "__main__":
    run(main)
