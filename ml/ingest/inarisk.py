"""InaRISK BNPB: indeks bahaya banjir di sekitar zona.

Jalankan dari folder ml/:  python -m ingest.inarisk
"""

from __future__ import annotations

import json
import math
from dataclasses import astuple
from typing import Any

from ingest.common import (
    FEATURE_DIR, Area, Checkpoint, IngestError, add_restart, base_parser, get_json, http_request,
    load_areas, now_utc, offset_point, process_areas, run, upsert_csv, valid_period,
)

SERVICE = "https://gis.bnpb.go.id/server/rest/services/inarisk/INDEKS_BAHAYA_BANJIR/ImageServer"


def sample_points(area: Area) -> list[tuple[float, float]]:
    """Titik tengah ditambah 8 arah pada jarak 250 m dan 500 m."""
    points = [(area.lat, area.lng)]
    for radius in (250, 500):
        for step in range(8):
            angle = step * math.pi / 4
            points.append(
                offset_point(area.lat, area.lng, radius * math.cos(angle), radius * math.sin(angle))
            )
    return points


def parse_samples(payload: dict[str, Any]) -> list[float]:
    if payload.get("error"):
        raise IngestError(f"InaRISK: {payload['error'].get('message', 'kesalahan layanan')}")
    if "samples" not in payload:
        raise IngestError("Respons InaRISK tidak memiliki samples.")

    values = []
    for sample in payload["samples"]:
        try:
            value = float(str(sample.get("value", "")).split()[0])
        except (ValueError, IndexError):
            continue  # "NoData"
        # Indeks berada pada 0-1; angka lain adalah penanda data kosong.
        if 0 <= value <= 1:
            values.append(value)
    return values


def fetch(area: Area) -> list[float]:
    geometry = {
        "points": [[lng, lat] for lat, lng in sample_points(area)],
        "spatialReference": {"wkid": 4326},
    }
    response = http_request("POST", f"{SERVICE}/getSamples", data={
        "geometry": json.dumps(geometry),
        "geometryType": "esriGeometryMultipoint",
        "returnFirstValueOnly": "true",
        "f": "json",
    })
    return parse_samples(get_json(response, "InaRISK"))


def main() -> int:
    parser = base_parser("Ambil indeks bahaya banjir InaRISK.")
    parser.add_argument("--delay", type=float, default=1.0, help="Jeda antar permintaan (detik)")
    add_restart(parser)
    args = parser.parse_args()
    period = valid_period(args.period)
    areas = load_areas(args.areas, args.only)

    checkpoint = Checkpoint("inarisk", [period, [astuple(a) for a in areas]], restart=args.restart)

    def work(area: Area) -> bool:
        values = fetch(area)
        upsert_csv(FEATURE_DIR / "inarisk.csv", [{
            "area_code": area.code,
            "period": period,
            # Tanpa nilai berarti tidak diketahui, bukan bebas banjir.
            "flood_hazard_index_mean": round(sum(values) / len(values), 3) if values else None,
            "flood_hazard_index_max": round(max(values), 3) if values else None,
            "flood_sample_count": len(values),
            "source": "InaRISK BNPB - INDEKS_BAHAYA_BANJIR",
            "source_updated_at": None,
            "retrieved_at": now_utc(),
        }], ("area_code", "period"), quiet=True)
        return True

    return process_areas(areas, checkpoint, work, args.delay)


if __name__ == "__main__":
    run(main)
