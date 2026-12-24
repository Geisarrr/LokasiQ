from __future__ import annotations

from typing import Any, Literal

from pydantic import BaseModel, ConfigDict, Field

ConceptType = Literal["takeaway", "dine_in"]
ConfidenceType = Literal["high", "medium", "low"]


# ---------------------------------------------------------------------------
# Health & Model Metadata
# ---------------------------------------------------------------------------
class HealthResponse(BaseModel):
    status: Literal["ok"] = "ok"
    model_version: str
    prd_version: str
    trained_at_utc: str
    exported_at_utc: str
    spatial_coverage: dict[str, Any]
    evaluation_metrics: dict[str, Any]
    serving_stats: dict[str, float]
    bps_attribution: str


# ---------------------------------------------------------------------------
# POST /api/v1/explore-point (PRD v0.7 FR-32 / AC-43 / AC-44)
# ---------------------------------------------------------------------------
class ExplorePointRequest(BaseModel):
    model_config = ConfigDict(extra="forbid")

    lat: float = Field(..., ge=-90.0, le=90.0, description="Latitude WGS84 titik yang diklik di peta")
    lng: float = Field(..., ge=-180.0, le=180.0, description="Longitude WGS84 titik yang diklik di peta")
    concept: ConceptType = Field(default="takeaway", description="Konsep kedai kopi: takeaway atau dine_in")
    max_alternatives: int = Field(default=3, ge=0, le=5, description="Maksimal sel alternatif terdekat (0–5)")
    alternative_radius_m: int = Field(
        default=2000, ge=500, le=5000, description="Radius pencarian sel alternatif dalam meter"
    )


class ClusterRankInfo(BaseModel):
    rank: int = Field(..., ge=1, le=5)
    label: str


class DataSummaryInfo(BaseModel):
    penduduk_1km: int
    kafe_1km: int
    jarak_halte_tj_m: int
    enrichment_delta: float


class BreakdownItem(BaseModel):
    key: str
    label: str
    weight_pct: int
    sub_score: float
    points: float
    vs_jabodetabek_avg: float


class EnrichmentBreakdownItem(BaseModel):
    key: str
    label: str
    sub_score: float
    delta_points: float


class ReasonsInfo(BaseModel):
    positif: list[str]
    negatif: list[str]


class NearbyAlternativeItem(BaseModel):
    h3_index: str
    lat: float
    lng: float
    skor: float
    tier_kelayakan: str
    jarak_m: int
    saturasi: str


class ExplorePointResponse(BaseModel):
    ok: Literal[True] = True
    status_skor: str
    model_version: str
    trained_at_utc: str
    h3_index: str
    snap_distance_m: int
    city: str
    konsep: ConceptType
    skor: float = Field(..., ge=0.0, le=100.0)
    tier_kelayakan: str
    klaster_peringkat: ClusterRankInfo
    tipe_kawasan: str
    saturasi: str
    ringkasan_data: DataSummaryInfo
    breakdown: list[BreakdownItem]
    enrichment_breakdown: list[EnrichmentBreakdownItem]
    alasan: ReasonsInfo
    peringatan_khusus: list[str]
    komponen_tidak_diketahui: list[str]
    alternatif_terdekat: list[NearbyAlternativeItem]
    atribusi: str
    disclaimer: str


class ExplorePointErrorResponse(BaseModel):
    ok: Literal[False] = False
    error_code: str
    message: str
    distance_outside_m: int | None = None


# ---------------------------------------------------------------------------
# GET /api/v1/zones (42 Curated Jabodetabek Commercial Zones)
# ---------------------------------------------------------------------------
class ZoneCatalogItem(BaseModel):
    rank: int
    area_code: str
    name: str
    city: str
    lat: float
    lng: float
    h3_index: str
    skor: float
    tier_kelayakan: str
    klaster_peringkat: ClusterRankInfo
    tipe_kawasan: str
    saturasi: str
    penduduk_1km: int
    kafe_1km: int
    avg_annual_rent_idr: int | None = None
    dominant_segment: str | None = None
    komponen_tidak_diketahui: list[str]


class ZonesCatalogResponse(BaseModel):
    status_skor: str
    model_version: str
    konsep: ConceptType
    total: int
    zones: list[ZoneCatalogItem]
    atribusi: str
    disclaimer: str


# ---------------------------------------------------------------------------
# GET /api/v1/map-grid (Lightweight H3 Hex Grid Layer for Map UI)
# ---------------------------------------------------------------------------
class MapGridCell(BaseModel):
    h3_index: str
    lat: float
    lng: float
    city: str
    skor: float
    tier_kelayakan: str
    cluster_tier_rank: int
    cluster_tier_label: str


class MapGridResponse(BaseModel):
    status_skor: str
    model_version: str
    konsep: ConceptType
    h3_resolution: int
    total_cells: int
    cells: list[MapGridCell]
    atribusi: str


# ---------------------------------------------------------------------------
# POST /api/v1/recommend-areas & POST /recommend-areas (Admin Shortlist FR-04)
# ---------------------------------------------------------------------------
class BriefPayload(BaseModel):
    concept: ConceptType = "takeaway"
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
    lat: float | None = Field(default=None, ge=-90.0, le=90.0)
    lng: float | None = Field(default=None, ge=-180.0, le=180.0)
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
    candidates: list[AreaCandidatePayload] = Field(
        default_factory=list,
        description="Daftar kandidat area; jika kosong, sistem memeringkat katalog 42 kawasan Jabodetabek.",
    )
    top_k: int | None = Field(default=None, ge=1, le=50)


class RankedAreaRecommendation(BaseModel):
    area_id: int | None = None
    area_version_id: int | None = None
    area_code: str
    name: str
    city: str
    rank: int
    ml_score: float = Field(..., ge=0.0, le=100.0)
    tier_kelayakan: str
    klaster_peringkat: ClusterRankInfo | None = None
    confidence: ConfidenceType
    missing_features: list[str]
    top_positive_factors: list[str]
    top_risk_factors: list[str]
    limitations_note: str


class RecommendAreasResponse(BaseModel):
    source: str
    status_skor: str
    model_version: str
    recommendations: list[RankedAreaRecommendation]
    atribusi: str
    disclaimer: str
