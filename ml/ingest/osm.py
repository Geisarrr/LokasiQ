"""OpenStreetMap lewat Overpass: kafe, penarik pengunjung, transit, dan jalan utama.

Jalankan dari folder ml/:  python -m ingest.osm
"""

from __future__ import annotations

import math
from dataclasses import astuple
from datetime import datetime
from typing import Any

from ingest.common import (
    EARTH_RADIUS_M, FEATURE_DIR, RAW_DIR, WIB, Area, Checkpoint, IngestError, add_restart,
    base_parser, count_within, distance_m, get_json, http_request, load_areas, load_json, nearest,
    now_utc, process_areas, run, upsert_csv, valid_period, write_json,
)

ENDPOINT = "https://overpass.private.coffee/api/interpreter"
SOURCE = "OpenStreetMap (ODbL)"
SEARCH_RADIUS_M = 2000
STATION_RADIUS_M = 10000
# Di bawah jumlah ini, pemetaan dianggap belum memadai dan hitungan dikosongkan, bukan nol.
MIN_MAPPED_POI = 10
DUPLICATE_DISTANCE_M = 150


def build_query(area: Area) -> str:
    near = f"(around:{SEARCH_RADIUS_M},{area.lat},{area.lng})"
    close = f"(around:1000,{area.lat},{area.lng})"
    station = f"(around:{STATION_RADIUS_M},{area.lat},{area.lng})"
    return f"""[out:json][timeout:90];
(
  nwr{near}["amenity"="cafe"];
  nwr{near}["shop"="coffee"];
  nwr{near}["leisure"="park"];
  nwr{near}["highway"="bus_stop"];
  nwr{station}["railway"~"^(station|halt)$"];
  nwr{close}["office"];
  nwr{close}["amenity"~"^(university|college|school|hospital|parking|restaurant|fast_food)$"];
  nwr{close}["shop"="mall"];
);
out center;
way{near}["highway"~"^(trunk|primary|secondary)$"];
out geom;"""


def categorize(tags: dict[str, str]) -> str | None:
    amenity = tags.get("amenity")
    if amenity == "cafe" or tags.get("shop") == "coffee":
        return "cafe"
    if amenity in {"university", "college"}:
        return "campus"
    if amenity in {"restaurant", "fast_food"}:
        return "restaurant"
    if amenity in {"school", "hospital", "parking"}:
        return amenity
    if tags.get("shop") == "mall":
        return "mall"
    if tags.get("railway") in {"station", "halt"}:
        return "station"
    if tags.get("highway") == "bus_stop":
        return "bus_stop"
    if tags.get("leisure") == "park":
        return "park"
    if "office" in tags:
        return "office"
    return None


def distance_to_way(lat: float, lng: float, geometry: list[dict[str, float]]) -> float:
    """Jarak titik ke garis jalan pada proyeksi lokal; cukup teliti untuk beberapa kilometer."""
    scale = math.cos(math.radians(lat))
    points = [
        (
            math.radians(p["lon"] - lng) * EARTH_RADIUS_M * scale,
            math.radians(p["lat"] - lat) * EARTH_RADIUS_M,
        )
        for p in geometry
    ]
    best = min(math.hypot(x, y) for x, y in points)
    for (x1, y1), (x2, y2) in zip(points, points[1:]):
        dx, dy = x2 - x1, y2 - y1
        length = dx * dx + dy * dy
        if length:
            t = max(0.0, min(1.0, -(x1 * dx + y1 * dy) / length))
            best = min(best, math.hypot(x1 + t * dx, y1 + t * dy))
    return best


def parse_places(elements: list[dict[str, Any]], area: Area) -> list[dict[str, Any]]:
    places: list[dict[str, Any]] = []
    for element in elements:
        tags = element.get("tags") or {}
        category = categorize(tags)
        position = element.get("center") or element
        if category is None or "lat" not in position:
            continue
        name = tags.get("name", "").strip()
        lat, lng = position["lat"], position["lon"]
        # Satu tempat sering dipetakan sebagai titik dan bangunan sekaligus.
        duplicate = name and any(
            p["category"] == category
            and p["name"].casefold() == name.casefold()
            and distance_m(lat, lng, p["lat"], p["lng"]) <= DUPLICATE_DISTANCE_M
            for p in places
        )
        if duplicate:
            continue
        places.append({
            "id": f"{element['type']}/{element['id']}",
            "category": category,
            "name": name,
            "lat": lat,
            "lng": lng,
            "is_chain": bool(tags.get("brand")),
            "distance": distance_m(area.lat, area.lng, lat, lng),
        })
    return places


def build_features(payload: dict[str, Any], area: Area) -> tuple[dict[str, Any], list[dict[str, Any]]]:
    elements = payload["elements"]
    places = parse_places(elements, area)
    roads = [
        distance_to_way(area.lat, area.lng, e["geometry"]) for e in elements if e.get("geometry")
    ]

    def distances(category: str) -> list[float]:
        return [p["distance"] for p in places if p["category"] == category]

    mapped = count_within((p["distance"] for p in places if p["category"] != "station"), 1000)
    sufficient = mapped >= MIN_MAPPED_POI

    def count(category: str, radius: float) -> int | None:
        return count_within(distances(category), radius) if sufficient else None

    near_cafes = [p for p in places if p["category"] == "cafe" and p["distance"] <= 1000]
    features = {
        "cafe_count_500m": count("cafe", 500),
        "cafe_count_1km": count("cafe", 1000),
        "nearest_cafe_m": nearest(distances("cafe")),
        "chain_cafe_pct": (
            round(100 * sum(p["is_chain"] for p in near_cafes) / len(near_cafes), 1)
            if near_cafes and sufficient else None
        ),
        "restaurant_count_500m": count("restaurant", 500),
        "office_count_1km": count("office", 1000),
        "campus_count_1km": count("campus", 1000),
        "school_count_1km": count("school", 1000),
        "mall_count_1km": count("mall", 1000),
        "hospital_count_1km": count("hospital", 1000),
        "parking_count_500m": count("parking", 500),
        "nearest_station_m": nearest(distances("station")),
        "nearest_bus_stop_m": nearest(distances("bus_stop")),
        "park_distance_m": nearest(distances("park")),
        "main_road_distance_m": nearest(roads),
        "osm_mapped_poi_1km": mapped,
    }
    return features, [p for p in places if p["category"] == "cafe"]


def fetch(area: Area, endpoint: str, refresh: bool) -> tuple[dict[str, Any], bool]:
    day = datetime.now(WIB).strftime("%Y-%m-%d")
    path = RAW_DIR / "osm" / day / f"{area.code}.json"
    cached = None if refresh else load_json(path)
    if cached is not None:
        return cached, False

    response = http_request("POST", endpoint, data={"data": build_query(area)}, timeout=120)
    payload = get_json(response, "Overpass")
    # Overpass dapat membalas HTTP 200 dengan hasil terpotong; tandanya ada di `remark`.
    if payload.get("remark"):
        raise IngestError(f"Overpass: {payload['remark']}")
    if "elements" not in payload:
        raise IngestError("Respons Overpass tidak memiliki elements.")
    write_json(path, payload)
    return payload, True


def save(payload: dict[str, Any], area: Area, period: str) -> None:
    updated = (payload.get("osm3s") or {}).get("timestamp_osm_base")
    features, cafes = build_features(payload, area)
    meta = {"source": SOURCE, "source_updated_at": updated, "retrieved_at": now_utc()}
    upsert_csv(
        FEATURE_DIR / "osm.csv", [{"area_code": area.code, "period": period, **features, **meta}],
        ("area_code", "period"), quiet=True,
    )
    upsert_csv(
        FEATURE_DIR / "cafes_osm.csv",
        [{
            "source_id": cafe["id"], "name": cafe["name"], "lat": cafe["lat"], "lng": cafe["lng"],
            "is_chain": int(cafe["is_chain"]), "concept": "", "price_class": "", "checked_at": "",
            "source": SOURCE, "last_seen_at": updated,
        } for cafe in cafes],
        ("source_id",), preserve=("concept", "price_class", "checked_at"), quiet=True,
    )


def main() -> int:
    parser = base_parser("Ambil data tempat dari OpenStreetMap.")
    parser.add_argument("--endpoint", default=ENDPOINT, help="Server Overpass")
    parser.add_argument("--delay", type=float, default=2.0, help="Jeda antar permintaan (detik)")
    parser.add_argument("--refresh", action="store_true", help="Abaikan cache hari ini")
    add_restart(parser)
    args = parser.parse_args()
    period = valid_period(args.period)

    areas = load_areas(args.areas, args.only)
    checkpoint = Checkpoint(
        "osm", [period, args.endpoint, args.refresh, [astuple(a) for a in areas]], restart=args.restart,
    )

    def work(area: Area) -> bool:
        payload, downloaded = fetch(area, args.endpoint, args.refresh)
        save(payload, area, period)
        return downloaded

    return process_areas(areas, checkpoint, work, args.delay)


if __name__ == "__main__":
    run(main)
