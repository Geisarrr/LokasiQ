"""Overture Maps Places: data kafe pelengkap untuk dibandingkan dengan OSM.

Jalankan dari folder ml/:  python -m ingest.overture
"""

from __future__ import annotations

import time
from typing import Any

import duckdb

from ingest.common import (
    FEATURE_DIR, Checkpoint, IngestError, RateLimitError, add_restart, base_parser, count_within,
    distance_m, get_json, http_request, load_areas, log, nearest, now_utc, offset_point, run,
    upsert_csv, valid_period,
)

CATALOG = "https://stac.overturemaps.org/catalog.json"
S3_PATH = "s3://overturemaps-us-west-2/release/{release}/theme=places/type=place/*"
CAFE_CATEGORIES = ("cafe", "coffee_shop", "coffee_roastery")
PADDING_M = 2000


def latest_release() -> str:
    catalog = get_json(http_request("GET", CATALOG), "Katalog Overture")
    release = catalog.get("latest")
    if not isinstance(release, str) or not release:
        raise IngestError("Rilis terbaru tidak ditemukan. Isi manual, misalnya --release 2026-12-16.0")
    return release


def query_cafes(
    connection: duckdb.DuckDBPyConnection, path: str, box: tuple[float, float, float, float],
    min_confidence: float,
) -> list[dict[str, Any]]:
    described = connection.execute("DESCRIBE SELECT * FROM read_parquet(?)", [path]).fetchall()
    columns = {row[0] for row in described}
    missing = {"id", "names", "bbox", "taxonomy", "confidence"} - columns
    if missing:
        raise IngestError(f"Skema Overture berubah; kolom tidak ada: {', '.join(sorted(missing))}")

    open_only = (
        "AND coalesce(operating_status, 'open') = 'open'" if "operating_status" in columns else ""
    )
    west, south, east, north = box
    cursor = connection.execute(
        f"""
        SELECT id, names.primary AS name, taxonomy.primary AS category,
               confidence::DOUBLE AS confidence,
               ((bbox.ymin + bbox.ymax) / 2)::DOUBLE AS lat,
               ((bbox.xmin + bbox.xmax) / 2)::DOUBLE AS lng
        FROM read_parquet(?)
        WHERE bbox.xmin BETWEEN ? AND ? AND bbox.ymin BETWEEN ? AND ?
          AND confidence >= ?
          AND (list_contains(?, taxonomy.primary) OR list_has_any(taxonomy.hierarchy, ?))
          {open_only}
        """,
        [path, west, east, south, north, min_confidence, list(CAFE_CATEGORIES), list(CAFE_CATEGORIES)],
    )
    names = [column[0] for column in cursor.description]
    return [dict(zip(names, row)) for row in cursor.fetchall()]


def read_s3(
    path: str, box: tuple[float, float, float, float], min_confidence: float, retries: int = 3,
) -> list[dict[str, Any]]:
    """Baca dari S3 dengan percobaan ulang. Satu query tidak bisa dilanjutkan dari tengah."""
    for attempt in range(retries + 1):
        try:
            with duckdb.connect() as connection:
                connection.execute("INSTALL httpfs; LOAD httpfs; SET s3_region='us-west-2';")
                return query_cafes(connection, path, box, min_confidence)
        except (duckdb.HTTPException, duckdb.IOException) as error:
            status = getattr(error, "status_code", None)
            if attempt == retries or status == 404 or "No files found" in str(error):
                # S3 memakai 503 (SlowDown) sebagai tanda batas laju.
                kind = RateLimitError if status in {429, 503} else IngestError
                raise kind(f"DuckDB: {error}", status) from error
            wait = 5.0 * 2**attempt
            log(f"  gagal membaca S3, mencoba lagi dalam {wait:.0f} detik")
            time.sleep(wait)
    raise AssertionError("tidak tercapai")


def main() -> int:
    parser = base_parser("Ambil data kafe dari Overture Maps.")
    parser.add_argument("--release", help="Versi rilis; kosongkan untuk memakai yang terbaru")
    parser.add_argument("--path", help="Berkas/pola Parquet lokal sebagai pengganti S3")
    parser.add_argument("--min-confidence", type=float, default=0.5)
    add_restart(parser)
    args = parser.parse_args()
    period = valid_period(args.period)
    areas = load_areas(args.areas, args.only)

    release = args.release or ("lokal" if args.path else latest_release())
    path = args.path or S3_PATH.format(release=release)
    corners = [offset_point(a.lat, a.lng, s * PADDING_M, s * PADDING_M) for a in areas for s in (-1, 1)]
    box = (
        min(c[1] for c in corners), min(c[0] for c in corners),
        max(c[1] for c in corners), max(c[0] for c in corners),
    )

    # Hasil query disimpan supaya kegagalan sesudahnya tidak mengulang pembacaan S3.
    checkpoint = Checkpoint("overture", [path, box, args.min_confidence], restart=args.restart)
    if "cafes" in checkpoint:
        log(f"Memakai hasil baca Overture {release} yang tersimpan.")
        cafes = checkpoint.data["cafes"]
    else:
        log(f"Membaca Overture {release}; langkah ini bisa memakan beberapa menit.")
        try:
            if args.path:
                with duckdb.connect() as connection:
                    cafes = query_cafes(connection, path, box, args.min_confidence)
            else:
                cafes = read_s3(path, box, args.min_confidence)
        except duckdb.InterruptException as error:
            raise KeyboardInterrupt from error
        except duckdb.Error as error:
            raise IngestError(f"DuckDB: {error}") from error
        except RuntimeError as error:
            # Ctrl+C di tengah query dapat muncul sebagai RuntimeError dari DuckDB.
            if not isinstance(error, IngestError) and "interrupt" in str(error).casefold():
                raise KeyboardInterrupt from error
            raise
        if cafes and not args.path:
            checkpoint.mark("cafes", cafes)
    if not cafes:
        raise IngestError("Tidak ada kafe ditemukan. Kategori atau skema Overture mungkin berubah.")

    meta = {"source": "Overture Maps Places", "source_updated_at": release, "retrieved_at": now_utc()}
    rows = []
    for area in areas:
        distances = [distance_m(area.lat, area.lng, c["lat"], c["lng"]) for c in cafes]
        rows.append({
            "area_code": area.code,
            "period": period,
            "overture_cafe_count_500m": count_within(distances, 500),
            "overture_cafe_count_1km": count_within(distances, 1000),
            # Pencarian hanya mencakup 2 km; di luar itu jaraknya tidak diketahui.
            "overture_nearest_cafe_m": nearest(d for d in distances if d <= PADDING_M),
            **meta,
        })
    upsert_csv(FEATURE_DIR / "overture.csv", rows, ("area_code", "period"))
    upsert_csv(
        FEATURE_DIR / "cafes_overture.csv",
        [{
            "source_id": c["id"], "name": c["name"], "lat": round(c["lat"], 6), "lng": round(c["lng"], 6),
            "category": c["category"], "confidence": round(c["confidence"], 3),
            "source": meta["source"], "last_seen_at": release,
        } for c in cafes],
        ("source_id",),
    )
    checkpoint.clear()
    return 0


if __name__ == "__main__":
    run(main)
