from __future__ import annotations

from pathlib import Path
from typing import Any, Literal

import joblib
import numpy as np
from fastapi import FastAPI, HTTPException
from pydantic import BaseModel, Field

from app.features import explain_candidate, extract_features
from train import MODEL_PATH, train_and_save

app = FastAPI(
    title="LokasiQ Area Recommendation ML Service",
    version="1.0.0",
    description="Explainable Gradient Boosting recommender for Jabodetabek commercial zones.",
)

_MODEL_BUNDLE: dict[str, Any] | None = None


class BriefPayload(BaseModel):
    concept: Literal["takeaway", "dine_in"] = "takeaway"
    annual_rent_budget_idr: int = Field(default=140_000_000, ge=1_000_000)
    min_size_sqm: float | None = Field(default=30.0, ge=5.0)
    target_customers: str = ""
    cities: list[str] = Field(default_factory=list)


class AreaCandidatePayload(BaseModel):
    area_id: int | None = None
    area_version_id: int | None = None
    area_code: str
    name: str
    city: str
    similar_business_count: float | None = Field(default=None, ge=0)
    place_comfort_score: float | None = Field(default=None, ge=0, le=100)
    population_density_per_km2: float | None = Field(default=None, ge=0)
    traffic_congestion_index: float | None = Field(default=None, ge=0, le=100)
    transit_access_score: float | None = Field(default=None, ge=0, le=100)
    office_campus_count: float | None = Field(default=None, ge=0)
    parking_score: float | None = Field(default=None, ge=0, le=100)
    avg_annual_rent_idr: float | None = Field(default=None, ge=0)
    dominant_segment: str | None = None


class RecommendAreasRequest(BaseModel):
    brief: BriefPayload
    candidates: list[AreaCandidatePayload] = Field(min_length=1)
    top_k: int | None = Field(default=None, ge=1, le=50)


class RankedAreaRecommendation(BaseModel):
    area_id: int | None = None
    area_version_id: int | None = None
    area_code: str
    name: str
    city: str
    rank: int
    ml_score: float
    confidence: Literal["high", "medium", "low"]
    missing_features: list[str]
    top_positive_factors: list[str]
    top_risk_factors: list[str]
    limitations_note: str


class RecommendAreasResponse(BaseModel):
    source: str
    model_version: str
    recommendations: list[RankedAreaRecommendation]


def load_model_bundle(model_path: Path = MODEL_PATH) -> dict[str, Any]:
    global _MODEL_BUNDLE
    if _MODEL_BUNDLE is not None:
        return _MODEL_BUNDLE

    if not model_path.exists():
        train_and_save()

    _MODEL_BUNDLE = joblib.load(model_path)
    return _MODEL_BUNDLE


@app.get("/health")
def health() -> dict[str, Any]:
    bundle = load_model_bundle()
    return {
        "status": "ok",
        "model_version": bundle["model_version"],
        "trained_at": bundle["trained_at"],
        "metrics": bundle["metrics"],
    }


@app.post("/recommend-areas", response_model=RecommendAreasResponse)
def recommend_areas(payload: RecommendAreasRequest) -> RecommendAreasResponse:
    if not payload.candidates:
        raise HTTPException(status_code=422, detail="Daftar kandidat area tidak boleh kosong.")

    bundle = load_model_bundle()
    model = bundle["model"]
    brief_dict = payload.brief.model_dump()

    feature_matrix: list[list[float]] = []
    extracted_rows = []

    for candidate in payload.candidates:
        extracted = extract_features(brief_dict, candidate.model_dump())
        feature_matrix.append(extracted.vector)
        extracted_rows.append((candidate, extracted))

    predictions = np.clip(model.predict(np.array(feature_matrix, dtype=float)), 0.0, 100.0)

    scored: list[tuple[float, AreaCandidatePayload, Any]] = []
    for pred, (candidate, extracted) in zip(predictions, extracted_rows, strict=True):
        scored.append((round(float(pred), 2), candidate, extracted))

    scored.sort(key=lambda item: (-item[0], item[1].area_code))

    if payload.top_k is not None:
        scored = scored[: payload.top_k]

    recommendations: list[RankedAreaRecommendation] = []

    for idx, (score, candidate, extracted) in enumerate(scored, start=1):
        missing_count = len(extracted.missing_fields)
        if missing_count == 0:
            confidence: Literal["high", "medium", "low"] = "high"
        elif missing_count <= 2:
            confidence = "medium"
        else:
            confidence = "low"

        positives, risks = explain_candidate(extracted.raw_metrics)
        limitations = (
            "Skor ML merupakan rekomendasi awal untuk ditinjau Admin sebelum dikirim ke pelanggan; "
            "bukan prediksi omzet atau jaminan performa usaha."
        )
        if extracted.missing_fields:
            limitations += f" Terdapat {missing_count} fitur daerah yang belum lengkap sehingga memakai nilai acuan sementara."

        recommendations.append(
            RankedAreaRecommendation(
                area_id=candidate.area_id,
                area_version_id=candidate.area_version_id,
                area_code=candidate.area_code,
                name=candidate.name,
                city=candidate.city,
                rank=idx,
                ml_score=score,
                confidence=confidence,
                missing_features=extracted.missing_fields,
                top_positive_factors=positives,
                top_risk_factors=risks,
                limitations_note=limitations,
            )
        )

    return RecommendAreasResponse(
        source="ml_gradient_boosting",
        model_version=str(bundle["model_version"]),
        recommendations=recommendations,
    )
