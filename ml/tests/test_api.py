from __future__ import annotations

import json
import time
from pathlib import Path

import numpy as np
import pytest
from fastapi.testclient import TestClient

from app.config import settings
from app.main import app
from app.serving import ProductionServingEngine

BPS_ATTRIBUTION = "Layanan ini menggunakan API Badan Pusat Statistik (BPS)."
OPTION_A_TIERS = {
    "Sangat Potensial",
    "Potensial",
    "Cukup Potensial",
    "Kurang Potensial",
    "Tidak Disarankan",
}


@pytest.fixture(scope="module")
def client() -> TestClient:
    with TestClient(app) as test_client:
        yield test_client


# ---------------------------------------------------------------------------
# 1. Health & Production Model Metadata
# ---------------------------------------------------------------------------
def test_health_v1_and_legacy_alias_return_v21_metadata(client: TestClient) -> None:
    for path in ("/api/v1/health", "/health"):
        resp = client.get(path)
        assert resp.status_code == 200
        body = resp.json()
        assert body["status"] == "ok"
        assert body["model_version"] == "lokasiq-hybrid-v2.1-t4"
        assert body["prd_version"] == "0.7"
        assert body["spatial_coverage"]["total_land_cells"] == 5815
        assert body["spatial_coverage"]["h3_resolution"] == 8
        assert body["evaluation_metrics"]["roc_auc_oof_calibrated"] > 0.90
        assert body["evaluation_metrics"]["ece_10bin_calibrated"] < 0.05
        assert body["evaluation_metrics"]["brier_score_calibrated"] < 0.12
        assert body["serving_stats"]["ram_footprint_mb"] < 25.0
        assert body["bps_attribution"] == BPS_ATTRIBUTION


# ---------------------------------------------------------------------------
# 2. Explore Point — AC-43 Concept Differentiation & Golden Contract
# ---------------------------------------------------------------------------
def test_explore_point_ac43_blok_m_differentiates_takeaway_vs_dine_in(client: TestClient) -> None:
    ta_resp = client.post(
        "/api/v1/explore-point",
        json={"lat": -6.2442, "lng": 106.7995, "concept": "takeaway"},
    )
    di_resp = client.post(
        "/api/v1/explore-point",
        json={"lat": -6.2442, "lng": 106.7995, "concept": "dine_in"},
    )
    assert ta_resp.status_code == 200
    assert di_resp.status_code == 200

    ta = ta_resp.json()
    di = di_resp.json()

    assert ta["ok"] is True and di["ok"] is True
    assert ta["h3_index"] == di["h3_index"]
    assert ta["status_skor"] == "indikatif, bukan laporan resmi"
    assert di["status_skor"] == "indikatif, bukan laporan resmi"
    assert ta["atribusi"] == BPS_ATTRIBUTION
    assert "bukan prediksi omzet" in ta["disclaimer"].lower()

    # AC-43: same coordinates must differ materially between takeaway and dine-in
    assert ta["skor"] != di["skor"]
    assert ta["skor"] > di["skor"]
    assert ta["tier_kelayakan"] == "Sangat Potensial"
    assert di["tier_kelayakan"] == "Cukup Potensial"
    assert ta["klaster_peringkat"] == {"rank": 1, "label": "Sangat Potensial"}

    # Exact MCDA weight sum == 100%
    assert sum(item["weight_pct"] for item in ta["breakdown"]) == 100
    assert sum(item["weight_pct"] for item in di["breakdown"]) == 100

    # Alternatives: <= 3, strictly higher score, sorted descending
    assert 1 <= len(ta["alternatif_terdekat"]) <= 3
    alt_scores = [a["skor"] for a in ta["alternatif_terdekat"]]
    assert alt_scores == sorted(alt_scores, reverse=True)
    assert all(s > ta["skor"] for s in alt_scores)
    assert all(a["tier_kelayakan"] in OPTION_A_TIERS for a in ta["alternatif_terdekat"])


def test_explore_point_matches_nb08_golden_contract(client: TestClient) -> None:
    golden_path = Path(settings.production_dir) / "sample_api_responses.json"
    golden = json.loads(golden_path.read_text(encoding="utf-8"))

    resp = client.post(
        "/api/v1/explore-point",
        json={"lat": -6.2442, "lng": 106.7995, "concept": "takeaway"},
    )
    assert resp.status_code == 200
    actual = resp.json()
    expected = golden["ac43_blok_m_takeaway"]

    for key in (
        "h3_index",
        "city",
        "konsep",
        "skor",
        "tier_kelayakan",
        "klaster_peringkat",
        "tipe_kawasan",
        "saturasi",
        "ringkasan_data",
        "breakdown",
        "enrichment_breakdown",
        "alasan",
        "peringatan_khusus",
        "komponen_tidak_diketahui",
        "alternatif_terdekat",
        "atribusi",
        "disclaimer",
    ):
        assert actual[key] == expected[key], f"Contract mismatch on key: {key}"


# ---------------------------------------------------------------------------
# 3. Explore Point — AC-05 Unknown Components & Destination Anomaly Warning
# ---------------------------------------------------------------------------
def test_explore_point_ac05_whitespace_exposes_unknown_components(client: TestClient) -> None:
    resp = client.post(
        "/api/v1/explore-point",
        json={"lat": -6.2896, "lng": 106.9842, "concept": "dine_in"},
    )
    assert resp.status_code == 200
    body = resp.json()
    assert body["city"] == "Kota Bekasi"
    assert body["tier_kelayakan"] == "Sangat Potensial"
    assert body["enrichment_breakdown"] == []
    assert "osm_poi_pendukung_kantor_kampus_stasiun" in body["komponen_tidak_diketahui"]
    assert "inarisk_risiko_banjir" in body["komponen_tidak_diketahui"]


def test_explore_point_destination_pik_triggers_special_warning(client: TestClient) -> None:
    resp = client.post(
        "/api/v1/explore-point",
        json={"lat": -6.0910, "lng": 106.7420, "concept": "dine_in", "max_alternatives": 0},
    )
    assert resp.status_code == 200
    body = resp.json()
    assert body["tipe_kawasan"] == "Kawasan Destinasi / Non-Residensial"
    assert any("destinasi/non-residensial" in w.lower() for w in body["peringatan_khusus"])
    assert any("tepi luar batas cakupan" in w.lower() for w in body["peringatan_khusus"])
    assert body["alternatif_terdekat"] == []


# ---------------------------------------------------------------------------
# 4. Explore Point — AC-44 Out-of-Bounds Rejection & Input Validation
# ---------------------------------------------------------------------------
def test_explore_point_ac44_rejects_outside_jabodetabek_bandung(client: TestClient) -> None:
    resp = client.post(
        "/api/v1/explore-point",
        json={"lat": -6.9175, "lng": 107.6191, "concept": "takeaway"},
    )
    assert resp.status_code == 422
    body = resp.json()
    assert body["ok"] is False
    assert body["error_code"] == "OUT_OF_JABODETABEK_COVERAGE"
    assert body["distance_outside_m"] > 50_000


def test_explore_point_rejects_invalid_payloads(client: TestClient) -> None:
    # Invalid concept
    r1 = client.post("/api/v1/explore-point", json={"lat": -6.24, "lng": 106.80, "concept": "drive_thru"})
    assert r1.status_code == 422

    # Out-of-range latitude
    r2 = client.post("/api/v1/explore-point", json={"lat": -95.0, "lng": 106.80, "concept": "takeaway"})
    assert r2.status_code == 422

    # Unexpected extra field (extra="forbid")
    r3 = client.post(
        "/api/v1/explore-point",
        json={"lat": -6.24, "lng": 106.80, "concept": "takeaway", "unknown_param": 123},
    )
    assert r3.status_code == 422


# ---------------------------------------------------------------------------
# 5. Curated 42-Zone Catalog & Map Grid Layer
# ---------------------------------------------------------------------------
def test_zones_catalog_returns_42_ranked_zones_with_filters(client: TestClient) -> None:
    resp = client.get("/api/v1/zones", params={"concept": "takeaway"})
    assert resp.status_code == 200
    body = resp.json()
    assert body["total"] == 42
    assert len(body["zones"]) == 42
    assert body["atribusi"] == BPS_ATTRIBUTION

    scores = [z["skor"] for z in body["zones"]]
    assert scores == sorted(scores, reverse=True)
    assert all(z["tier_kelayakan"] in OPTION_A_TIERS for z in body["zones"])

    # Filter by city & limit
    filtered = client.get("/api/v1/zones", params={"concept": "dine_in", "city": "Bekasi", "limit": 5})
    assert filtered.status_code == 200
    fbody = filtered.json()
    assert 1 <= fbody["total"] <= 5
    assert all("bekasi" in z["city"].lower() for z in fbody["zones"])


def test_map_grid_returns_h3_layer_and_supports_viewport_filtering(client: TestClient) -> None:
    full = client.get("/api/v1/map-grid", params={"concept": "takeaway"})
    assert full.status_code == 200
    fbody = full.json()
    assert fbody["total_cells"] == 5815
    assert fbody["h3_resolution"] == 8

    bbox = client.get(
        "/api/v1/map-grid",
        params={
            "concept": "takeaway",
            "city": "Jakarta Selatan",
            "min_score": 75.0,
            "south": -6.30,
            "north": -6.20,
            "west": 106.75,
            "east": 106.86,
        },
    )
    assert bbox.status_code == 200
    bbody = bbox.json()
    assert 0 < bbody["total_cells"] < 5815
    for cell in bbody["cells"]:
        assert cell["city"] == "Jakarta Selatan"
        assert cell["skor"] >= 75.0
        assert -6.30 <= cell["lat"] <= -6.20
        assert 106.75 <= cell["lng"] <= 106.86


# ---------------------------------------------------------------------------
# 6. Admin Shortlist Recommendation (/api/v1/recommend-areas & /recommend-areas)
# ---------------------------------------------------------------------------
def test_recommend_areas_adapts_ranking_for_dine_in_vs_takeaway(client: TestClient) -> None:
    candidates = [
        {
            "area_id": 1,
            "area_code": "tangsel-bintaro-sektor-9",
            "name": "Koridor Bintaro Jaya Sektor 9",
            "city": "Kota Tangerang Selatan",
            "similar_business_count": 21,
            "place_comfort_score": 92,
            "population_density_per_km2": 13600,
            "traffic_congestion_index": 48,
            "transit_access_score": 68,
            "office_campus_count": 16,
            "parking_score": 93,
            "avg_annual_rent_idr": 145_000_000,
            "dominant_segment": "pekerja_remote",
        },
        {
            "area_id": 2,
            "area_code": "jakpus-bendungan-hilir",
            "name": "Koridor Bendungan Hilir",
            "city": "Jakarta Pusat",
            "similar_business_count": 19,
            "place_comfort_score": 68,
            "population_density_per_km2": 25000,
            "traffic_congestion_index": 76,
            "transit_access_score": 92,
            "office_campus_count": 46,
            "parking_score": 45,
            "avg_annual_rent_idr": 145_000_000,
            "dominant_segment": "pekerja_kantor",
        },
    ]

    dine_in_resp = client.post(
        "/api/v1/recommend-areas",
        json={
            "brief": {
                "concept": "dine_in",
                "annual_rent_budget_idr": 160_000_000,
                "min_size_sqm": 60,
                "target_customers": "pekerja remote wfc laptop santai",
            },
            "candidates": candidates,
        },
    )
    assert dine_in_resp.status_code == 200
    dine_in_body = dine_in_resp.json()
    assert dine_in_body["model_version"] == "lokasiq-hybrid-v2.1-t4"
    assert dine_in_body["atribusi"] == BPS_ATTRIBUTION
    assert dine_in_body["recommendations"][0]["area_code"] == "tangsel-bintaro-sektor-9"
    assert dine_in_body["recommendations"][0]["confidence"] == "high"
    assert dine_in_body["recommendations"][0]["tier_kelayakan"] in OPTION_A_TIERS

    # Legacy alias /recommend-areas must work identically for takeaway
    takeaway_resp = client.post(
        "/recommend-areas",
        json={
            "brief": {
                "concept": "takeaway",
                "annual_rent_budget_idr": 160_000_000,
                "min_size_sqm": 25,
                "target_customers": "pekerja kantor komuter mrt ojol",
            },
            "candidates": candidates,
        },
    )
    assert takeaway_resp.status_code == 200
    assert takeaway_resp.json()["recommendations"][0]["area_code"] == "jakpus-bendungan-hilir"


def test_recommend_areas_empty_candidates_ranks_curated_catalog(client: TestClient) -> None:
    resp = client.post(
        "/api/v1/recommend-areas",
        json={
            "brief": {
                "concept": "takeaway",
                "annual_rent_budget_idr": 150_000_000,
                "target_customers": "pekerja kantor komuter",
                "cities": ["Jakarta Selatan"],
            },
            "candidates": [],
            "top_k": 5,
        },
    )
    assert resp.status_code == 200
    recs = resp.json()["recommendations"]
    assert 1 <= len(recs) <= 5
    assert all(r["city"] == "Jakarta Selatan" for r in recs)
    assert all(r["klaster_peringkat"] is not None for r in recs)


def test_missing_area_features_lower_confidence_transparently(client: TestClient) -> None:
    resp = client.post(
        "/api/v1/recommend-areas",
        json={
            "brief": {
                "concept": "takeaway",
                "annual_rent_budget_idr": 130_000_000,
                "target_customers": "mahasiswa",
            },
            "candidates": [
                {
                    "area_code": "area-parsial-baru",
                    "name": "Zona Baru Belum Lengkap",
                    "city": "Kota Depok",
                    "similar_business_count": 14,
                }
            ],
        },
    )
    assert resp.status_code == 200
    rec = resp.json()["recommendations"][0]
    assert rec["confidence"] == "low"
    assert len(rec["missing_features"]) >= 5
    assert "belum lengkap" in rec["limitations_note"]


# ---------------------------------------------------------------------------
# 7. Zero-Pickle Engine Budget & Latency SLA
# ---------------------------------------------------------------------------
def test_serving_engine_cold_start_and_api_latency_sla(client: TestClient) -> None:
    engine = ProductionServingEngine(settings.production_dir)
    assert engine.load_ms < 500.0
    assert engine.ram_mb < 25.0

    # 50 sequential HTTP requests through FastAPI TestClient
    sample = engine.df.sample(n=50, random_state=42)
    latencies_ms: list[float] = []
    for lat_v, lng_v, concept in zip(sample["lat"], sample["lng"], ["takeaway", "dine_in"] * 25):
        t0 = time.perf_counter()
        resp = client.post(
            "/api/v1/explore-point",
            json={"lat": float(lat_v), "lng": float(lng_v), "concept": concept},
        )
        latencies_ms.append((time.perf_counter() - t0) * 1000.0)
        assert resp.status_code == 200

    p95 = float(np.percentile(latencies_ms, 95))
    assert p95 < 50.0, f"FastAPI p95 latency {p95:.2f} ms exceeded 50 ms SLA"
