from __future__ import annotations

import os
from dataclasses import dataclass, field
from pathlib import Path

ML_ROOT = Path(__file__).resolve().parents[1]
DEFAULT_PRODUCTION_DIR = ML_ROOT / "artifacts" / "production"


def _parse_cors_origins(raw: str | None) -> tuple[str, ...]:
    if not raw:
        return (
            "http://127.0.0.1:8790",
            "http://localhost:8790",
            "http://127.0.0.1:3000",
            "http://localhost:3000",
            "http://127.0.0.1:5173",
            "http://localhost:5173",
        )
    return tuple(item.strip() for item in raw.split(",") if item.strip())


@dataclass(frozen=True)
class Settings:
    app_name: str = "LokasiQ Spatial ML Service"
    app_version: str = "2.1.0"
    production_dir: Path = field(
        default_factory=lambda: Path(
            os.getenv("LOKASIQ_ML_PRODUCTION_DIR", str(DEFAULT_PRODUCTION_DIR))
        ).resolve()
    )
    cors_origins: tuple[str, ...] = field(
        default_factory=lambda: _parse_cors_origins(os.getenv("LOKASIQ_ML_CORS_ORIGINS"))
    )


settings = Settings()
