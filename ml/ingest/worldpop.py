"""WorldPop: estimasi jumlah penduduk dalam radius 500 m dan 1 km.

Jalankan dari folder ml/:  python -m ingest.worldpop
"""

from __future__ import annotations

import math
from pathlib import Path
from typing import Any

import numpy as np
import rasterio
from rasterio.windows import Window

from ingest.common import (
    EARTH_RADIUS_M, FEATURE_DIR, RAW_DIR, IngestError, base_parser, download, load_areas, log,
    now_utc, run, upsert_csv, valid_period,
)

URL = (
    "https://data.worldpop.org/GIS/Population/Global_2015_2030/R2025A/{year}/IDN/v1/100m/"
    "constrained/idn_pop_{year}_CN_100m_R2025A_v1.tif"
)


def population_within(dataset: Any, lat: float, lng: float, radius: float) -> int | None:
    """Jumlahkan petak yang titik tengahnya berada di dalam radius."""
    if not (dataset.bounds.left <= lng <= dataset.bounds.right
            and dataset.bounds.bottom <= lat <= dataset.bounds.top):
        return None

    row, col = dataset.index(lng, lat)
    pad_y = math.ceil(math.degrees(radius / EARTH_RADIUS_M) / abs(dataset.transform.e)) + 1
    pad_x = math.ceil(
        math.degrees(radius / (EARTH_RADIUS_M * math.cos(math.radians(lat)))) / dataset.transform.a
    ) + 1
    top, left = max(0, row - pad_y), max(0, col - pad_x)
    bottom, right = min(dataset.height, row + pad_y + 1), min(dataset.width, col + pad_x + 1)
    window = Window(left, top, right - left, bottom - top)
    cells = dataset.read(1, window=window, masked=True)

    transform = dataset.window_transform(window)
    lngs = transform.c + (np.arange(cells.shape[1]) + 0.5) * transform.a
    lats = transform.f + (np.arange(cells.shape[0]) + 0.5) * transform.e
    grid_lng, grid_lat = np.meshgrid(np.radians(lngs), np.radians(lats))
    origin_lat, origin_lng = math.radians(lat), math.radians(lng)
    a = (
        np.sin((grid_lat - origin_lat) / 2) ** 2
        + math.cos(origin_lat) * np.cos(grid_lat) * np.sin((grid_lng - origin_lng) / 2) ** 2
    )
    inside = 2 * EARTH_RADIUS_M * np.arcsin(np.sqrt(a)) <= radius

    values = np.ma.masked_invalid(cells)[inside]
    # Seluruh petak kosong berarti tidak ada estimasi, bukan nol penduduk.
    return None if values.count() == 0 else int(round(float(values.sum())))


def main() -> int:
    parser = base_parser("Hitung penduduk sekitar zona dari WorldPop.")
    parser.add_argument("--year", type=int, default=2025, choices=range(2015, 2031), metavar="2015-2030")
    parser.add_argument("--file", type=Path, help="Pakai GeoTIFF yang sudah diunduh")
    parser.add_argument("--refresh", action="store_true", help="Unduh ulang berkas")
    args = parser.parse_args()
    period = valid_period(args.period)
    areas = load_areas(args.areas, args.only)

    url = URL.format(year=args.year)
    path = args.file or download(url, RAW_DIR / "worldpop" / url.rsplit("/", 1)[1], refresh=args.refresh)

    rows = []
    try:
        with rasterio.open(path) as dataset:
            if dataset.crs is None or dataset.crs.to_epsg() != 4326:
                raise IngestError(f"Proyeksi raster harus EPSG:4326, ditemukan {dataset.crs}.")
            for area in areas:
                rows.append({
                    "area_code": area.code,
                    "period": period,
                    "population_500m": population_within(dataset, area.lat, area.lng, 500),
                    "population_1km": population_within(dataset, area.lat, area.lng, 1000),
                    "source": "WorldPop R2025A v1 constrained (doi:10.5258/SOTON/WP00839)",
                    "source_updated_at": args.year,
                    "retrieved_at": now_utc(),
                })
    except rasterio.errors.RasterioError as error:
        raise IngestError(f"GeoTIFF tidak dapat dibaca ({path}): {error}") from error

    missing = [r["area_code"] for r in rows if r["population_1km"] is None]
    if missing:
        log(f"Tanpa estimasi penduduk: {', '.join(missing)}")
    upsert_csv(FEATURE_DIR / "worldpop.csv", rows, ("area_code", "period"))
    return 0


if __name__ == "__main__":
    run(main)
