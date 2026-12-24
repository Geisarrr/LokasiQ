from __future__ import annotations

from dataclasses import dataclass
from typing import Any

import numpy as np

FEATURE_COLUMNS: list[str] = [
    "is_dine_in",
    "similar_business_count",
    "place_comfort_score",
    "population_density_norm",
    "traffic_congestion_index",
    "transit_access_score",
    "office_campus_count",
    "parking_score",
    "rent_budget_ratio",
    "target_segment_match",
    "comfort_x_dine_in",
    "transit_x_takeaway",
    "parking_x_dine_in",
    "congestion_x_takeaway",
]

DEFAULT_AREA_FEATURES: dict[str, float] = {
    "similar_business_count": 16.0,
    "place_comfort_score": 76.0,
    "population_density_per_km2": 17500.0,
    "traffic_congestion_index": 65.0,
    "transit_access_score": 68.0,
    "office_campus_count": 18.0,
    "parking_score": 72.0,
    "avg_annual_rent_idr": 135_000_000.0,
}

SEGMENT_KEYWORDS: dict[str, tuple[str, ...]] = {
    "pekerja_kantor": ("kantor", "pekerja", "karyawan", "office", "eksekutif", "bisnis"),
    "pekerja_komuter": ("komuter", "mrt", "krl", "stasiun", "transit", "ojol"),
    "pekerja_harian": ("harian", "pekerja", "komuter", "warga"),
    "pekerja_remote": ("remote", "wfc", "laptop", "freelance", "nongkrong", "kerja"),
    "mahasiswa": ("mahasiswa", "kampus", "pelajar", "kuliah", "anak muda"),
    "komunitas_kreatif": ("kreatif", "komunitas", "anak muda", "estetik", "nongkrong", "lifestyle"),
    "keluarga_muda": ("keluarga", "residensial", "perumahan", "weekend", "santai"),
}


@dataclass(frozen=True)
class FeatureExtractionResult:
    vector: list[float]
    raw_metrics: dict[str, float]
    missing_fields: list[str]


def compute_segment_match(target_customers: str, dominant_segment: str | None) -> float:
    text = (target_customers or "").lower()
    segment = (dominant_segment or "").lower().strip()

    if not text or not segment:
        return 0.5

    keywords = SEGMENT_KEYWORDS.get(segment, (segment.replace("_", " "),))
    hits = sum(1 for kw in keywords if kw in text)

    if hits >= 2:
        return 1.0
    if hits == 1:
        return 0.8
    return 0.35


def extract_features(brief: dict[str, Any], area: dict[str, Any]) -> FeatureExtractionResult:
    """
    Build the deterministic ML feature vector combining a customer brief with an area's attributes.
    Tracks missing fields so confidence & transparency warnings follow LokasiQ PRD rules.
    """
    missing: list[str] = []

    def read_float(key: str) -> float:
        val = area.get(key)
        if val is None or val == "":
            missing.append(key)
            return DEFAULT_AREA_FEATURES[key]
        return float(val)

    concept = str(brief.get("concept", "takeaway")).lower().strip()
    is_dine_in = 1.0 if concept == "dine_in" else 0.0
    is_takeaway = 1.0 - is_dine_in

    budget = max(10_000_000.0, float(brief.get("annual_rent_budget_idr") or 135_000_000.0))

    similar_count = read_float("similar_business_count")
    comfort = read_float("place_comfort_score")
    pop_density = read_float("population_density_per_km2")
    congestion = read_float("traffic_congestion_index")
    transit = read_float("transit_access_score")
    office_campus = read_float("office_campus_count")
    parking = read_float("parking_score")
    avg_rent = read_float("avg_annual_rent_idr")

    pop_density_norm = min(100.0, (pop_density / 27000.0) * 100.0)
    rent_budget_ratio = min(2.5, avg_rent / budget)
    segment_match = compute_segment_match(
        str(brief.get("target_customers", "")),
        area.get("dominant_segment"),
    )

    vector = [
        is_dine_in,
        similar_count,
        comfort,
        pop_density_norm,
        congestion,
        transit,
        office_campus,
        parking,
        rent_budget_ratio,
        segment_match,
        comfort * is_dine_in,
        transit * is_takeaway,
        parking * is_dine_in,
        congestion * is_takeaway,
    ]

    raw_metrics = {
        "is_dine_in": is_dine_in,
        "similar_business_count": similar_count,
        "place_comfort_score": comfort,
        "population_density_per_km2": pop_density,
        "population_density_norm": pop_density_norm,
        "traffic_congestion_index": congestion,
        "transit_access_score": transit,
        "office_campus_count": office_campus,
        "parking_score": parking,
        "avg_annual_rent_idr": avg_rent,
        "rent_budget_ratio": rent_budget_ratio,
        "target_segment_match": segment_match,
    }

    return FeatureExtractionResult(
        vector=vector,
        raw_metrics=raw_metrics,
        missing_fields=missing,
    )


def explain_candidate(raw_metrics: dict[str, float]) -> tuple[list[str], list[str]]:
    """
    Produce human-readable Indonesian positive & risk factors directly from observed area features
    so admin & partners see transparent reasoning (never black-box scores).
    """
    positives: list[tuple[float, str]] = []
    risks: list[tuple[float, str]] = []

    is_dine_in = raw_metrics["is_dine_in"] > 0.5
    similar = raw_metrics["similar_business_count"]
    comfort = raw_metrics["place_comfort_score"]
    pop_density = raw_metrics["population_density_per_km2"]
    congestion = raw_metrics["traffic_congestion_index"]
    transit = raw_metrics["transit_access_score"]
    office_campus = raw_metrics["office_campus_count"]
    parking = raw_metrics["parking_score"]
    rent_ratio = raw_metrics["rent_budget_ratio"]
    seg_match = raw_metrics["target_segment_match"]

    # 1. Population & office/campus activity
    if pop_density >= 19_000:
        positives.append((2.0, f"Penduduk sekitar ramai ({int(pop_density):,} jiwa/km²)".replace(",", ".")))
    elif pop_density < 12_500 and not is_dine_in:
        risks.append((1.6, f"Kepadatan penduduk relatif rendah ({int(pop_density):,} jiwa/km²) untuk volume takeaway".replace(",", ".")))

    if office_campus >= 25:
        positives.append((1.9, f"Dekat klaster kantor/kampus padat ({int(office_campus)} titik)"))

    # 2. Place comfort & parking
    if comfort >= 84:
        positives.append((2.2 if is_dine_in else 1.3, f"Suasana & kenyamanan lingkungan tinggi ({int(comfort)}/100)"))
    elif comfort < 72:
        risks.append((2.1 if is_dine_in else 1.0, f"Kenyamanan lingkungan tergolong rendah ({int(comfort)}/100)"))

    if parking >= 82 and is_dine_in:
        positives.append((2.0, f"Daya dukung parkir sangat baik ({int(parking)}/100) untuk konsep dine-in"))
    elif parking < 60 and is_dine_in:
        risks.append((2.2, f"Kapasitas parkir terbatas ({int(parking)}/100) untuk pengunjung dine-in"))

    # 3. Transit access
    if transit >= 80:
        positives.append((2.1 if not is_dine_in else 1.4, f"Akses transit & komuter kuat ({int(transit)}/100)"))
    elif transit < 55 and not is_dine_in:
        risks.append((1.8, f"Akses transportasi umum/komuter rendah ({int(transit)}/100) untuk takeaway"))

    # 4. Traffic congestion
    if congestion >= 78:
        risks.append((2.3, f"Sering macet pada jam sibuk (indeks kemacetan {int(congestion)}/100)"))
    elif congestion <= 55:
        positives.append((1.7, f"Arus lalu lintas relatif lancar (indeks kemacetan {int(congestion)}/100)"))

    # 5. Similar businesses / competition
    if 12 <= similar <= 26:
        positives.append((1.6, f"Ekosistem usaha kopi sudah terbentuk ({int(similar)} gerai sejenis, tidak terlalu jenuh)"))
    elif similar > 30:
        risks.append((2.0, f"Persaingan usaha sejenis sangat ketat ({int(similar)} gerai di sekitar zona)"))
    elif similar < 10:
        risks.append((1.2, f"Usaha sejenis masih sedikit ({int(similar)} gerai); butuh validasi permintaan pasar"))

    # 6. Budget vs average rent
    if rent_ratio <= 0.92:
        positives.append((2.4, "Rata-rata sewa zona masih masuk di bawah anggaran tahunan brief"))
    elif rent_ratio > 1.15:
        risks.append((2.6, f"Rata-rata sewa zona (~Rp{int(raw_metrics['avg_annual_rent_idr'] / 1_000_000)} jt/thn) melampaui anggaran brief"))

    # 7. Target customer alignment
    if seg_match >= 0.8:
        positives.append((1.8, "Profil pengunjung dominan zona cocok dengan target pelanggan brief"))

    positives.sort(key=lambda item: item[0], reverse=True)
    risks.sort(key=lambda item: item[0], reverse=True)

    pos_labels = [text for _, text in positives[:3]]
    risk_labels = [text for _, text in risks[:3]]

    if not pos_labels:
        pos_labels.append("Zona memiliki profil fitur komersial seimbang untuk ditinjau lebih lanjut")
    if not risk_labels:
        risk_labels.append("Tetap lakukan verifikasi ketersediaan unit ruko dan kondisi lapangan terkini")

    return pos_labels, risk_labels


def compute_domain_suitability_label(raw_metrics: dict[str, float], rng: np.random.Generator | None = None) -> float:
    """
    Domain-calibrated target suitability score (0-100) used to generate realistic labeled
    training pairs across Jabodetabek zones and coffee shop briefs before historical pilot sales exist.
    """
    is_dine_in = raw_metrics["is_dine_in"] > 0.5
    similar = raw_metrics["similar_business_count"]
    comfort = raw_metrics["place_comfort_score"]
    pop_norm = raw_metrics["population_density_norm"]
    congestion = raw_metrics["traffic_congestion_index"]
    transit = raw_metrics["transit_access_score"]
    office_campus = min(100.0, (raw_metrics["office_campus_count"] / 45.0) * 100.0)
    parking = raw_metrics["parking_score"]
    rent_ratio = raw_metrics["rent_budget_ratio"]
    seg_match = raw_metrics["target_segment_match"] * 100.0

    # Competition sweet-spot curve: moderate competition validates demand (~18-22), extreme >32 hurts margin.
    ideal_comp = 18.0 if not is_dine_in else 20.0
    competition_score = max(15.0, 100.0 - abs(similar - ideal_comp) * 2.6 - max(0.0, similar - 28.0) * 1.8)

    # Budget fit score: sharp penalty once average rent exceeds customer's budget.
    if rent_ratio <= 0.85:
        budget_score = 96.0
    elif rent_ratio <= 1.0:
        budget_score = 96.0 - (rent_ratio - 0.85) * 120.0
    else:
        budget_score = max(5.0, 78.0 - (rent_ratio - 1.0) * 95.0)

    # Congestion: lower congestion is better (especially hurts takeaway pickup & dine-in willingness to travel).
    traffic_flow_score = 100.0 - congestion

    if is_dine_in:
        score = (
            0.22 * comfort
            + 0.16 * parking
            + 0.16 * budget_score
            + 0.12 * competition_score
            + 0.11 * traffic_flow_score
            + 0.10 * pop_norm
            + 0.08 * seg_match
            + 0.05 * transit
        )
    else:
        score = (
            0.20 * transit
            + 0.18 * office_campus
            + 0.17 * pop_norm
            + 0.16 * budget_score
            + 0.11 * traffic_flow_score
            + 0.09 * competition_score
            + 0.05 * comfort
            + 0.04 * seg_match
        )

    if rng is not None:
        score += float(rng.normal(0.0, 1.8))

    return float(np.clip(round(score, 2), 0.0, 100.0))
