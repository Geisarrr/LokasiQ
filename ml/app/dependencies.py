from __future__ import annotations

from fastapi import Request

from app.config import settings
from app.serving import ProductionServingEngine

_FALLBACK_ENGINE: ProductionServingEngine | None = None


def get_serving_engine(request: Request) -> ProductionServingEngine:
    """
    FastAPI dependency returning the preloaded ProductionServingEngine from app.state.
    Falls back to lazy initialization if a caller invokes endpoints without running lifespan.
    """
    engine: ProductionServingEngine | None = getattr(request.app.state, "engine", None)
    if engine is not None:
        return engine

    global _FALLBACK_ENGINE
    if _FALLBACK_ENGINE is None:
        _FALLBACK_ENGINE = ProductionServingEngine(settings.production_dir)
    request.app.state.engine = _FALLBACK_ENGINE
    return _FALLBACK_ENGINE
