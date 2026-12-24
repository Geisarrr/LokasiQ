from __future__ import annotations

import json
from datetime import datetime, timezone
from pathlib import Path

import joblib
import numpy as np
import pandas as pd
from sklearn.ensemble import GradientBoostingRegressor
from sklearn.metrics import mean_absolute_error, ndcg_score, r2_score, root_mean_squared_error
from sklearn.model_selection import GroupShuffleSplit

from app.features import (
    FEATURE_COLUMNS,
    compute_domain_suitability_label,
    extract_features,
)

BASE_DIR = Path(__file__).resolve().parent
DATA_PATH = BASE_DIR / "data" / "jabodetabek_areas.csv"
ARTIFACT_DIR = BASE_DIR / "artifacts"
MODEL_PATH = ARTIFACT_DIR / "area_recommender.joblib"
METRICS_PATH = ARTIFACT_DIR / "metrics.json"

SYNTHETIC_BRIEFS: list[dict[str, object]] = [
    {"concept": "takeaway", "annual_rent_budget_idr": 100_000_000, "target_customers": "mahasiswa kampus komuter krl"},
    {"concept": "takeaway", "annual_rent_budget_idr": 130_000_000, "target_customers": "pekerja kantor komuter mrt"},
    {"concept": "takeaway", "annual_rent_budget_idr": 160_000_000, "target_customers": "pekerja kantor harian ojol"},
    {"concept": "takeaway", "annual_rent_budget_idr": 200_000_000, "target_customers": "eksekutif kantor bisnis mrt"},
    {"concept": "takeaway", "annual_rent_budget_idr": 90_000_000, "target_customers": "mahasiswa pelajar harian"},
    {"concept": "dine_in", "annual_rent_budget_idr": 110_000_000, "target_customers": "keluarga muda perumahan santai"},
    {"concept": "dine_in", "annual_rent_budget_idr": 145_000_000, "target_customers": "pekerja remote wfc laptop"},
    {"concept": "dine_in", "annual_rent_budget_idr": 180_000_000, "target_customers": "komunitas kreatif anak muda estetik"},
    {"concept": "dine_in", "annual_rent_budget_idr": 230_000_000, "target_customers": "pekerja remote komunitas kreatif"},
    {"concept": "dine_in", "annual_rent_budget_idr": 125_000_000, "target_customers": "mahasiswa nongkrong kampus"},
    {"concept": "takeaway", "annual_rent_budget_idr": 145_000_000, "target_customers": "pekerja komuter stasiun"},
    {"concept": "dine_in", "annual_rent_budget_idr": 165_000_000, "target_customers": "keluarga muda weekend santai"},
]


def build_training_frame(areas_df: pd.DataFrame, seed: int = 42) -> tuple[np.ndarray, np.ndarray, np.ndarray]:
    rng = np.random.default_rng(seed)
    rows: list[list[float]] = []
    targets: list[float] = []
    groups: list[int] = []

    area_records = areas_df.to_dict(orient="records")

    for brief_idx, brief in enumerate(SYNTHETIC_BRIEFS):
        # Generate 3 budget jitter variations per template brief for generalization.
        for jitter_step in range(3):
            jitter_multiplier = 1.0 + (jitter_step - 1) * 0.12
            varied_brief = {
                **brief,
                "annual_rent_budget_idr": int(round(int(brief["annual_rent_budget_idr"]) * jitter_multiplier)),
            }
            group_id = brief_idx * 10 + jitter_step

            for area in area_records:
                extracted = extract_features(varied_brief, area)
                label = compute_domain_suitability_label(extracted.raw_metrics, rng=rng)
                rows.append(extracted.vector)
                targets.append(label)
                groups.append(group_id)

    return np.array(rows, dtype=float), np.array(targets, dtype=float), np.array(groups, dtype=int)


def train_and_save() -> dict[str, object]:
    areas_df = pd.read_csv(DATA_PATH)
    X, y, groups = build_training_frame(areas_df)

    splitter = GroupShuffleSplit(n_splits=1, test_size=0.25, random_state=42)
    train_idx, test_idx = next(splitter.split(X, y, groups=groups))

    model = GradientBoostingRegressor(
        n_estimators=220,
        learning_rate=0.05,
        max_depth=4,
        subsample=0.85,
        random_state=42,
    )
    model.fit(X[train_idx], y[train_idx])

    preds = np.clip(model.predict(X[test_idx]), 0.0, 100.0)
    y_test = y[test_idx]
    g_test = groups[test_idx]

    ndcg_scores: list[float] = []
    for gid in np.unique(g_test):
        mask = g_test == gid
        if np.sum(mask) >= 3:
            ndcg_scores.append(float(ndcg_score([y_test[mask]], [preds[mask]], k=3)))

    # Retrain on full curated dataset for production artifact.
    full_model = GradientBoostingRegressor(
        n_estimators=220,
        learning_rate=0.05,
        max_depth=4,
        subsample=0.85,
        random_state=42,
    )
    full_model.fit(X, y)

    importances = {
        name: round(float(score), 4)
        for name, score in zip(FEATURE_COLUMNS, full_model.feature_importances_, strict=True)
    }

    trained_at = datetime.now(timezone.utc).isoformat()
    model_version = "gbr-jabodetabek-v1"

    metrics: dict[str, object] = {
        "model_version": model_version,
        "algorithm": "GradientBoostingRegressor",
        "trained_at": trained_at,
        "dataset_areas_count": int(len(areas_df)),
        "training_samples": int(len(X)),
        "holdout_mae": round(float(mean_absolute_error(y_test, preds)), 3),
        "holdout_rmse": round(float(root_mean_squared_error(y_test, preds)), 3),
        "holdout_r2": round(float(r2_score(y_test, preds)), 4),
        "holdout_ndcg_at_3": round(float(np.mean(ndcg_scores)) if ndcg_scores else 0.0, 4),
        "feature_importances": importances,
    }

    ARTIFACT_DIR.mkdir(parents=True, exist_ok=True)
    joblib.dump(
        {
            "model": full_model,
            "feature_columns": FEATURE_COLUMNS,
            "model_version": model_version,
            "trained_at": trained_at,
            "metrics": metrics,
        },
        MODEL_PATH,
    )
    METRICS_PATH.write_text(json.dumps(metrics, indent=2), encoding="utf-8")

    return metrics


if __name__ == "__main__":
    result = train_and_save()
    print(json.dumps(result, indent=2))
