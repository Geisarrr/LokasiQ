from __future__ import annotations

from fastapi.testclient import TestClient

from app.main import app

client = TestClient(app)


def test_health_endpoint_returns_trained_model_metrics() -> None:
    response = client.get("/health")
    assert response.status_code == 200
    body = response.json()
    assert body["status"] == "ok"
    assert body["model_version"] == "gbr-jabodetabek-v1"
    assert body["metrics"]["holdout_r2"] > 0.85
    assert body["metrics"]["holdout_ndcg_at_3"] > 0.90


def test_recommend_areas_adapts_ranking_for_dine_in_vs_takeaway() -> None:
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
            "avg_annual_rent_idr": 145000000,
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
            "avg_annual_rent_idr": 145000000,
            "dominant_segment": "pekerja_kantor",
        },
    ]

    # Dine-in with WFC/remote target should prefer Bintaro (comfort 92, parking 93, low congestion 48).
    dine_in_resp = client.post(
        "/recommend-areas",
        json={
            "brief": {
                "concept": "dine_in",
                "annual_rent_budget_idr": 160000000,
                "min_size_sqm": 60,
                "target_customers": "pekerja remote wfc laptop santai",
            },
            "candidates": candidates,
        },
    )
    assert dine_in_resp.status_code == 200
    dine_in_recs = dine_in_resp.json()["recommendations"]
    assert dine_in_recs[0]["area_code"] == "tangsel-bintaro-sektor-9"
    assert dine_in_recs[0]["confidence"] == "high"
    assert len(dine_in_recs[0]["top_positive_factors"]) >= 1

    # Takeaway targeting office commuters should prefer Bendungan Hilir (transit 92, offices 46, dense pop 25k).
    takeaway_resp = client.post(
        "/recommend-areas",
        json={
            "brief": {
                "concept": "takeaway",
                "annual_rent_budget_idr": 160000000,
                "min_size_sqm": 25,
                "target_customers": "pekerja kantor komuter mrt ojol",
            },
            "candidates": candidates,
        },
    )
    assert takeaway_resp.status_code == 200
    takeaway_recs = takeaway_resp.json()["recommendations"]
    assert takeaway_recs[0]["area_code"] == "jakpus-bendungan-hilir"


def test_missing_area_features_lower_confidence_transparently() -> None:
    response = client.post(
        "/recommend-areas",
        json={
            "brief": {
                "concept": "takeaway",
                "annual_rent_budget_idr": 130000000,
                "target_customers": "mahasiswa",
            },
            "candidates": [
                {
                    "area_code": "area-parsial",
                    "name": "Zona Baru Belum Lengkap",
                    "city": "Kota Depok",
                    "similar_business_count": 14,
                }
            ],
        },
    )
    assert response.status_code == 200
    rec = response.json()["recommendations"][0]
    assert rec["confidence"] == "low"
    assert len(rec["missing_features"]) >= 5
    assert "belum lengkap" in rec["limitations_note"]
