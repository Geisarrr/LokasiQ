from __future__ import annotations

from collections.abc import AsyncIterator
from contextlib import asynccontextmanager

from fastapi import APIRouter, Depends, FastAPI, Query
from fastapi.middleware.cors import CORSMiddleware
from fastapi.responses import JSONResponse

from app.config import settings
from app.dependencies import get_serving_engine
from app.schemas import (
    ConceptType,
    ExplorePointErrorResponse,
    ExplorePointRequest,
    ExplorePointResponse,
    HealthResponse,
    MapGridResponse,
    RecommendAreasRequest,
    RecommendAreasResponse,
    ZonesCatalogResponse,
)
from app.serving import ProductionServingEngine


@asynccontextmanager
async def lifespan(application: FastAPI) -> AsyncIterator[None]:
    application.state.engine = ProductionServingEngine(settings.production_dir)
    yield


app = FastAPI(
    title=settings.app_name,
    version=settings.app_version,
    description=(
        "Production explainable spatial ML service for LokasiQ Jabodetabek (PRD v0.7). "
        "Zero-pickle Parquet + JSON serving with H3 res-8 lookup, calibrated PU-MCDA scores, "
        "Opsi A 5-tier classification, and AC-05/AC-43/AC-44 compliance."
    ),
    lifespan=lifespan,
)

app.add_middleware(
    CORSMiddleware,
    allow_origins=list(settings.cors_origins),
    allow_credentials=True,
    allow_methods=["GET", "POST", "OPTIONS"],
    allow_headers=["*"],
)

v1_router = APIRouter(prefix="/api/v1", tags=["v1"])


@v1_router.get("/health", response_model=HealthResponse, summary="Status layanan & metadata model produksi")
def health_v1(engine: ProductionServingEngine = Depends(get_serving_engine)) -> HealthResponse:
    return HealthResponse(**engine.health_payload())


@v1_router.post(
    "/explore-point",
    response_model=ExplorePointResponse,
    responses={
        422: {
            "model": ExplorePointErrorResponse,
            "description": "Titik di luar cakupan Jabodetabek (AC-44) atau parameter tidak valid.",
        }
    },
    summary="Eksplorasi skor indikatif klik peta (PRD v0.7 FR-32)",
)
def explore_point_v1(
    payload: ExplorePointRequest,
    engine: ProductionServingEngine = Depends(get_serving_engine),
) -> ExplorePointResponse | JSONResponse:
    result = engine.explore_point(
        lat=payload.lat,
        lng=payload.lng,
        concept=payload.concept,
        max_alternatives=payload.max_alternatives,
        alternative_radius_m=payload.alternative_radius_m,
    )
    if not result.get("ok"):
        return JSONResponse(status_code=422, content=result)
    return ExplorePointResponse(**result)


@v1_router.get(
    "/zones",
    response_model=ZonesCatalogResponse,
    summary="Daftar 42 kawasan komersial Jabodetabek terperingkat",
)
def list_zones_v1(
    concept: ConceptType = Query(default="takeaway", description="Konsep usaha: takeaway atau dine_in"),
    city: str | None = Query(default=None, description="Filter nama kota/kabupaten (substring)"),
    tier: str | None = Query(default=None, description="Filter label tier kelayakan Opsi A"),
    limit: int = Query(default=42, ge=1, le=42),
    engine: ProductionServingEngine = Depends(get_serving_engine),
) -> ZonesCatalogResponse:
    return ZonesCatalogResponse(
        **engine.list_zones(concept=concept, city=city, tier=tier, limit=limit)
    )


@v1_router.get(
    "/map-grid",
    response_model=MapGridResponse,
    summary="Layer grid H3 resolusi-8 untuk visualisasi peta interaktif",
)
def map_grid_v1(
    concept: ConceptType = Query(default="takeaway"),
    city: str | None = Query(default=None),
    min_score: float = Query(default=0.0, ge=0.0, le=100.0),
    south: float | None = Query(default=None, ge=-90.0, le=90.0),
    north: float | None = Query(default=None, ge=-90.0, le=90.0),
    west: float | None = Query(default=None, ge=-180.0, le=180.0),
    east: float | None = Query(default=None, ge=-180.0, le=180.0),
    engine: ProductionServingEngine = Depends(get_serving_engine),
) -> MapGridResponse:
    return MapGridResponse(
        **engine.map_grid(
            concept=concept,
            city=city,
            min_score=min_score,
            south=south,
            north=north,
            west=west,
            east=east,
        )
    )


@v1_router.post(
    "/recommend-areas",
    response_model=RecommendAreasResponse,
    summary="Peringkat kandidat kawasan untuk shortlist Admin (FR-04)",
)
def recommend_areas_v1(
    payload: RecommendAreasRequest,
    engine: ProductionServingEngine = Depends(get_serving_engine),
) -> RecommendAreasResponse:
    return RecommendAreasResponse(
        **engine.recommend_areas(
            brief=payload.brief,
            candidates=payload.candidates,
            top_k=payload.top_k,
        )
    )


app.include_router(v1_router)


# ---------------------------------------------------------------------------
# Backward-compatible root aliases (/health, /recommend-areas)
# ---------------------------------------------------------------------------
@app.get("/health", response_model=HealthResponse, tags=["legacy-compat"])
def health_root(engine: ProductionServingEngine = Depends(get_serving_engine)) -> HealthResponse:
    return health_v1(engine)


@app.post("/recommend-areas", response_model=RecommendAreasResponse, tags=["legacy-compat"])
def recommend_areas_root(
    payload: RecommendAreasRequest,
    engine: ProductionServingEngine = Depends(get_serving_engine),
) -> RecommendAreasResponse:
    return recommend_areas_v1(payload, engine)
