from __future__ import annotations

import json
import time
from pathlib import Path
from typing import Any

import h3
import numpy as np
import pandas as pd
from sklearn.neighbors import BallTree

from app.features import compute_segment_match, explain_candidate, extract_features
from app.schemas import AreaCandidatePayload, BriefPayload, ConceptType

EARTH_R_M = 6_371_008.8

SHAP_LABELS_ID: dict[str, str] = {
    "fe_log_worldpop_1km": "Populasi radius 1 km",
    "fe_pop_within_city_pct": "Keramaian relatif di dalam kota",
    "fe_pop_concentration_ratio": "Konsentrasi pejalan kaki 500 m",
    "fe_regional_transit_idx": "Akses koridor transit regional",
    "fe_bps_spending_scaled": "Daya beli kota (BPS)",
}

CRITERIA_LABELS: dict[str, str] = {
    "pu_demand_score": "Potensi Permintaan Lingkungan (ML)",
    "sub_pop_takeaway": "Kepadatan Penduduk Jalan Kaki (500m–1km)",
    "sub_pop_dinein": "Basis Penduduk Sekitar (1km & Dalam Kota)",
    "sub_transit_access": "Akses Koridor Transit Regional",
    "sub_comp_takeaway": "Ruang Kompetisi Takeaway",
    "sub_comp_dinein": "Ruang Kompetisi Dine-In",
    "sub_purchasing_power": "Daya Beli Kota (BPS)",
    "sub_commercial_vibrancy": "Ekosistem Komersial Tetangga",
}


def fmt_int_id(value: float | int) -> str:
    return f"{int(round(float(value))):,}".replace(",", ".")


def fmt_dec_id(value: float, decimals: int = 2) -> str:
    return f"{float(value):.{decimals}f}".replace(".", ",")


class ProductionServingEngine:
    """
    Zero-pickle production serving engine powered exclusively by Parquet + JSON artifacts
    exported from Notebook 08 (`ml/artifacts/production/`).

    Thread-safe for concurrent read-only FastAPI requests.
    """

    def __init__(self, prod_dir: Path) -> None:
        t0 = time.perf_counter()
        self.prod_dir = Path(prod_dir).resolve()

        manifest_path = self.prod_dir / "model_manifest.json"
        serving_path = self.prod_dir / "h3_serving_res8.parquet"
        zone42_path = self.prod_dir / "zone_catalog_42_scored.parquet"

        for required in (manifest_path, serving_path, zone42_path):
            if not required.exists():
                raise FileNotFoundError(
                    f"Artefak produksi tidak ditemukan: {required}. Jalankan ml/pipeline/08_export.ipynb terlebih dahulu."
                )

        self.manifest: dict[str, Any] = json.loads(manifest_path.read_text(encoding="utf-8"))
        self.df: pd.DataFrame = pd.read_parquet(serving_path)
        self.zone42: pd.DataFrame = pd.read_parquet(zone42_path)

        # O(1) H3 index map + BallTree haversine fallback & radius search
        self.h3_to_idx: dict[str, int] = {
            h3_id: idx for idx, h3_id in enumerate(self.df["h3_index"].tolist())
        }
        self.zone42_by_code: dict[str, dict[str, Any]] = {
            str(row["area_code"]): row for row in self.zone42.to_dict(orient="records")
        }
        self.coords_rad: np.ndarray = np.radians(self.df[["lat", "lng"]].to_numpy(dtype=np.float64))
        self.tree = BallTree(self.coords_rad, metric="haversine")

        self.h3_resolution: int = int(self.manifest["spatial_coverage"]["h3_resolution"])
        self.max_snap_distance_m: float = float(self.manifest["spatial_coverage"]["max_snap_distance_m"])
        self.score_thresholds: list[dict[str, Any]] = sorted(
            self.manifest["score_tier_thresholds_option_a"],
            key=lambda item: float(item["min_score"]),
            reverse=True,
        )

        self.load_ms: float = round((time.perf_counter() - t0) * 1000.0, 2)
        self.ram_mb: float = round(
            float(
                self.df.memory_usage(deep=True).sum() + self.zone42.memory_usage(deep=True).sum()
            )
            / (1024**2),
            2,
        )

    def score_to_tier(self, score: float) -> str:
        for rule in self.score_thresholds:
            if score >= float(rule["min_score"]):
                return str(rule["label"])
        return "Tidak Disarankan"

    def health_payload(self) -> dict[str, Any]:
        return {
            "status": "ok",
            "model_version": self.manifest["model_version"],
            "prd_version": self.manifest["prd_version"],
            "trained_at_utc": self.manifest["trained_at_utc"],
            "exported_at_utc": self.manifest["exported_at_utc"],
            "spatial_coverage": self.manifest["spatial_coverage"],
            "evaluation_metrics": self.manifest["evaluation_metrics"],
            "serving_stats": {
                "cold_start_load_ms": self.load_ms,
                "ram_footprint_mb": self.ram_mb,
            },
            "bps_attribution": self.manifest["serving_contract"]["bps_attribution_exact"],
        }

    def explore_point(
        self,
        lat: float,
        lng: float,
        concept: ConceptType = "takeaway",
        max_alternatives: int = 3,
        alternative_radius_m: int = 2000,
    ) -> dict[str, Any]:
        cell_id = h3.latlng_to_cell(float(lat), float(lng), self.h3_resolution)
        q_rad = np.radians([[float(lat), float(lng)]])

        if cell_id in self.h3_to_idx:
            hit_idx = self.h3_to_idx[cell_id]
            snap_m = 0.0
        else:
            d_rad, i_arr = self.tree.query(q_rad, k=1)
            snap_m = float(d_rad[0, 0] * EARTH_R_M)
            if snap_m > self.max_snap_distance_m:
                return {
                    "ok": False,
                    "error_code": "OUT_OF_JABODETABEK_COVERAGE",
                    "message": "Titik yang dipilih berada di luar cakupan Jabodetabek yang didukung LokasiQ.",
                    "distance_outside_m": int(round(snap_m)),
                }
            hit_idx = int(i_arr[0, 0])

        row = self.df.iloc[hit_idx]
        is_ta = concept == "takeaway"
        weights: dict[str, float] = self.manifest["mcda_weights"]["takeaway" if is_ta else "dine_in"]
        means: dict[str, float] = self.manifest["mcda_baseline_means"]["takeaway" if is_ta else "dine_in"]
        score_col = "score_final_takeaway" if is_ta else "score_final_dinein"
        tier_col = "tier_takeaway" if is_ta else "tier_dinein"
        delta_col = "enrichment_delta_takeaway" if is_ta else "enrichment_delta_dinein"
        score_val = float(row[score_col])

        breakdown: list[dict[str, Any]] = []
        for col, weight in weights.items():
            sub_score = float(row[col])
            breakdown.append(
                {
                    "key": col,
                    "label": CRITERIA_LABELS[col],
                    "weight_pct": int(round(weight * 100)),
                    "sub_score": round(sub_score, 1),
                    "points": round(weight * sub_score, 2),
                    "vs_jabodetabek_avg": round(weight * (sub_score - float(means[col])), 2),
                }
            )

        enrichment_breakdown: list[dict[str, Any]] = []
        poi_col = "sub_poi_takeaway" if is_ta else "sub_poi_dinein"
        poi_max = 4.0 if is_ta else 3.5
        flood_max = 2.0 if is_ta else 3.5

        if pd.notna(row[poi_col]):
            psc = float(row[poi_col])
            enrichment_breakdown.append(
                {
                    "key": poi_col,
                    "label": "Enrichment OSM POI Pendukung",
                    "sub_score": round(psc, 1),
                    "delta_points": round(((psc - 50.0) / 50.0) * poi_max, 2),
                }
            )
        if pd.notna(row["sub_flood_safety"]):
            fsc = float(row["sub_flood_safety"])
            enrichment_breakdown.append(
                {
                    "key": "sub_flood_safety",
                    "label": "Enrichment Keamanan Banjir (InaRISK)",
                    "sub_score": round(fsc, 1),
                    "delta_points": round(((fsc - 50.0) / 50.0) * flood_max, 2),
                }
            )

        pop1k_s = fmt_int_id(row["worldpop_1km"])
        cafe1k_s = fmt_int_id(row["overture_cafe_count_1km"])
        spend_s = fmt_dec_id(float(row["bps_city_monthly_spending_idr"]) / 1e6, 2)
        sat_band = str(row["fe_saturation_band"])
        is_dest = bool(row["is_destination_anomaly_warning"])

        positives: list[str] = []
        negatives: list[str] = []

        for item in sorted(breakdown, key=lambda d: (-d["vs_jabodetabek_avg"], -d["sub_score"])):
            k, sc = item["key"], item["sub_score"]
            if sc >= 65.0 and len(positives) < 3:
                if k in {"sub_pop_takeaway", "sub_pop_dinein"}:
                    positives.append(
                        f"Basis penduduk kuat: sekitar {pop1k_s} jiwa dalam 1 km (sub-skor {sc:.0f}/100)."
                    )
                elif k in {"sub_comp_takeaway", "sub_comp_dinein"}:
                    positives.append(
                        f"Ruang kompetisi mendukung ({sat_band}, {cafe1k_s} kafe dalam 1 km; sub-skor {sc:.0f}/100)."
                    )
                elif k == "sub_purchasing_power":
                    positives.append(
                        f"Daya beli tingkat kota {row['city']} tinggi (BPS Rp {spend_s} jt/bln; sub-skor {sc:.0f}/100)."
                    )
                elif k == "pu_demand_score":
                    driver = SHAP_LABELS_ID.get(str(row["pu_top_driver_feature"]), "faktor spasial utama").lower()
                    positives.append(
                        f"Sinyal permintaan lingkungan kuat ({sc:.0f}/100), didorong utama oleh {driver}."
                    )
                else:
                    positives.append(f"{item['label']} kuat (sub-skor {sc:.0f}/100).")

        for item in sorted(breakdown, key=lambda d: (d["sub_score"], d["vs_jabodetabek_avg"])):
            k, sc = item["key"], item["sub_score"]
            if sc < 50.0 and len(negatives) < 3:
                if k in {"sub_comp_takeaway", "sub_comp_dinein"}:
                    if is_dest or "Populasi Rendah" in sat_band:
                        negatives.append(
                            f"Rasio kafe terhadap penduduk lokal sangat tinggi ({cafe1k_s} kafe dalam 1 km di area residensial rendah; sub-skor {sc:.0f}/100)."
                        )
                    else:
                        negatives.append(
                            f"Persaingan sangat ketat ({sat_band}: {cafe1k_s} kafe dalam 1 km; sub-skor {sc:.0f}/100)."
                        )
                elif k in {"sub_pop_takeaway", "sub_pop_dinein"}:
                    negatives.append(
                        f"Kepadatan penduduk residensial rendah ({pop1k_s} jiwa dalam 1 km; sub-skor {sc:.0f}/100)."
                    )
                elif k == "sub_purchasing_power":
                    negatives.append(
                        f"Pengeluaran bulanan BPS {row['city']} relatif rendah (Rp {spend_s} jt/bln; sub-skor {sc:.0f}/100)."
                    )
                elif k == "pu_demand_score":
                    drag = SHAP_LABELS_ID.get(str(row["pu_top_drag_feature"]), "faktor spasial utama").lower()
                    negatives.append(
                        f"Sinyal permintaan lingkungan terbatas ({sc:.0f}/100), tertahan terutama oleh {drag}."
                    )
                else:
                    negatives.append(f"{item['label']} masih rendah (sub-skor {sc:.0f}/100).")

        if not positives:
            best = max(breakdown, key=lambda d: d["sub_score"])
            positives.append(
                f"Faktor relatif terbaik adalah {best['label'].lower()} (sub-skor {best['sub_score']:.0f}/100)."
            )
        if not negatives:
            negatives.append(
                "Tidak ada kelemahan ekstrem pada indikator inti; tetap verifikasi sewa & kondisi fisik lapangan."
            )

        warnings: list[str] = []
        if is_dest:
            warnings.append(
                "Terindikasi kawasan destinasi/non-residensial; skor berbasis penduduk dapat meremehkan trafik pengunjung harian."
            )
        if bool(row["is_bbox_edge_cell"]):
            warnings.append(
                "Titik berada di tepi luar batas cakupan Jabodetabek; hitungan radius 1 km dapat sebagian terpotong."
            )

        alts: list[dict[str, Any]] = []
        if max_alternatives > 0:
            cand_i, cand_d = self.tree.query_radius(
                q_rad,
                r=float(alternative_radius_m) / EARTH_R_M,
                return_distance=True,
            )
            for ci, dr in zip(cand_i[0], cand_d[0]):
                if int(ci) == hit_idx:
                    continue
                cr = self.df.iloc[int(ci)]
                if float(cr[score_col]) > score_val + 1.0:
                    alts.append(
                        {
                            "h3_index": str(cr["h3_index"]),
                            "lat": round(float(cr["lat"]), 5),
                            "lng": round(float(cr["lng"]), 5),
                            "skor": round(float(cr[score_col]), 1),
                            "tier_kelayakan": str(cr[tier_col]),
                            "jarak_m": int(round(float(dr * EARTH_R_M))),
                            "saturasi": str(cr["fe_saturation_band"]),
                        }
                    )
            alts = sorted(alts, key=lambda d: (-d["skor"], d["jarak_m"]))[:max_alternatives]

        return {
            "ok": True,
            "status_skor": self.manifest["serving_contract"]["status_skor_wajib"],
            "model_version": self.manifest["model_version"],
            "trained_at_utc": self.manifest["trained_at_utc"],
            "h3_index": str(row["h3_index"]),
            "snap_distance_m": int(round(snap_m)),
            "city": str(row["city"]),
            "konsep": concept,
            "skor": round(score_val, 1),
            "tier_kelayakan": str(row[tier_col]),
            "klaster_peringkat": {
                "rank": int(row["cluster_tier_rank"]),
                "label": str(row["cluster_tier_label"]),
            },
            "tipe_kawasan": str(row["area_archetype"]),
            "saturasi": sat_band,
            "ringkasan_data": {
                "penduduk_1km": int(round(float(row["worldpop_1km"]))),
                "kafe_1km": int(row["overture_cafe_count_1km"]),
                "jarak_halte_tj_m": int(round(float(row["nearest_tj_stop_m"]))),
                "enrichment_delta": round(float(row[delta_col]), 2),
            },
            "breakdown": breakdown,
            "enrichment_breakdown": enrichment_breakdown,
            "alasan": {"positif": positives, "negatif": negatives},
            "peringatan_khusus": warnings,
            "komponen_tidak_diketahui": json.loads(str(row["unknown_components_json"])),
            "alternatif_terdekat": alts,
            "atribusi": self.manifest["serving_contract"]["bps_attribution_exact"],
            "disclaimer": self.manifest["serving_contract"]["disclaimer_wajib"],
        }

    def list_zones(
        self,
        concept: ConceptType = "takeaway",
        city: str | None = None,
        tier: str | None = None,
        limit: int = 42,
    ) -> dict[str, Any]:
        is_ta = concept == "takeaway"
        score_col = "score_final_takeaway" if is_ta else "score_final_dinein"
        tier_col = "tier_takeaway" if is_ta else "tier_dinein"

        sub = self.zone42.copy()
        if city:
            sub = sub[sub["city"].str.lower().str.contains(city.strip().lower(), na=False)]
        if tier:
            sub = sub[sub[tier_col].str.lower() == tier.strip().lower()]

        sub = sub.sort_values([score_col, "area_code"], ascending=[False, True]).head(limit)

        zones: list[dict[str, Any]] = []
        for rank, row in enumerate(sub.to_dict(orient="records"), start=1):
            rent_val = row.get("avg_annual_rent_idr")
            zones.append(
                {
                    "rank": rank,
                    "area_code": str(row["area_code"]),
                    "name": str(row["name"]),
                    "city": str(row["city"]),
                    "lat": round(float(row["latitude"]), 5),
                    "lng": round(float(row["longitude"]), 5),
                    "h3_index": str(row["h3_index"]),
                    "skor": round(float(row[score_col]), 1),
                    "tier_kelayakan": str(row[tier_col]),
                    "klaster_peringkat": {
                        "rank": int(row["cluster_tier_rank"]),
                        "label": str(row["cluster_tier_label"]),
                    },
                    "tipe_kawasan": str(row["area_archetype"]),
                    "saturasi": str(row["fe_saturation_band"]),
                    "penduduk_1km": int(round(float(row["worldpop_1km"]))),
                    "kafe_1km": int(row["overture_cafe_count_1km"]),
                    "avg_annual_rent_idr": int(round(float(rent_val))) if pd.notna(rent_val) else None,
                    "dominant_segment": str(row["dominant_segment"]) if pd.notna(row.get("dominant_segment")) else None,
                    "komponen_tidak_diketahui": json.loads(str(row["unknown_components_json"])),
                }
            )

        return {
            "status_skor": self.manifest["serving_contract"]["status_skor_wajib"],
            "model_version": self.manifest["model_version"],
            "konsep": concept,
            "total": len(zones),
            "zones": zones,
            "atribusi": self.manifest["serving_contract"]["bps_attribution_exact"],
            "disclaimer": self.manifest["serving_contract"]["disclaimer_wajib"],
        }

    def map_grid(
        self,
        concept: ConceptType = "takeaway",
        city: str | None = None,
        min_score: float = 0.0,
        south: float | None = None,
        north: float | None = None,
        west: float | None = None,
        east: float | None = None,
    ) -> dict[str, Any]:
        is_ta = concept == "takeaway"
        score_col = "score_final_takeaway" if is_ta else "score_final_dinein"
        tier_col = "tier_takeaway" if is_ta else "tier_dinein"

        mask = self.df[score_col] >= float(min_score)
        if city:
            mask &= self.df["city"].str.lower().str.contains(city.strip().lower(), na=False)
        if south is not None:
            mask &= self.df["lat"] >= float(south)
        if north is not None:
            mask &= self.df["lat"] <= float(north)
        if west is not None:
            mask &= self.df["lng"] >= float(west)
        if east is not None:
            mask &= self.df["lng"] <= float(east)

        sub = self.df.loc[
            mask,
            [
                "h3_index",
                "lat",
                "lng",
                "city",
                score_col,
                tier_col,
                "cluster_tier_rank",
                "cluster_tier_label",
            ],
        ]

        cells = [
            {
                "h3_index": str(r[0]),
                "lat": round(float(r[1]), 5),
                "lng": round(float(r[2]), 5),
                "city": str(r[3]),
                "skor": round(float(r[4]), 1),
                "tier_kelayakan": str(r[5]),
                "cluster_tier_rank": int(r[6]),
                "cluster_tier_label": str(r[7]),
            }
            for r in sub.itertuples(index=False, name=None)
        ]

        return {
            "status_skor": self.manifest["serving_contract"]["status_skor_wajib"],
            "model_version": self.manifest["model_version"],
            "konsep": concept,
            "h3_resolution": self.h3_resolution,
            "total_cells": len(cells),
            "cells": cells,
            "atribusi": self.manifest["serving_contract"]["bps_attribution_exact"],
        }

    def recommend_areas(
        self,
        brief: BriefPayload,
        candidates: list[AreaCandidatePayload],
        top_k: int | None = None,
    ) -> dict[str, Any]:
        """
        Rank candidate zones for Admin shortlist review (FR-04).
        Uses the calibrated v2.1-t4 spatial score when matched to our H3 grid / 42-zone catalog,
        combined transparently with brief budget fit, target segment alignment, and supplied field metrics.
        Zero pickle/joblib dependency.
        """
        brief_dict = brief.model_dump()
        is_ta = brief.concept == "takeaway"
        score_col = "score_final_takeaway" if is_ta else "score_final_dinein"

        active_candidates = list(candidates)
        if not active_candidates:
            sub = self.zone42.copy()
            if brief.cities:
                city_filters = [c.strip().lower() for c in brief.cities if c.strip()]
                if city_filters:
                    sub = sub[
                        sub["city"].str.lower().apply(lambda x: any(cf in x for cf in city_filters))
                    ]
            for row in sub.to_dict(orient="records"):
                active_candidates.append(
                    AreaCandidatePayload(
                        area_code=str(row["area_code"]),
                        name=str(row["name"]),
                        city=str(row["city"]),
                        lat=float(row["latitude"]),
                        lng=float(row["longitude"]),
                        avg_annual_rent_idr=(
                            float(row["avg_annual_rent_idr"])
                            if pd.notna(row.get("avg_annual_rent_idr"))
                            else None
                        ),
                        dominant_segment=(
                            str(row["dominant_segment"])
                            if pd.notna(row.get("dominant_segment"))
                            else None
                        ),
                    )
                )

        scored_rows: list[tuple[float, AreaCandidatePayload, dict[str, Any]]] = []

        for candidate in active_candidates:
            cand_dict = candidate.model_dump()
            catalog_row = self.zone42_by_code.get(candidate.area_code)
            spatial_res: dict[str, Any] | None = None

            if catalog_row is not None:
                spatial_res = self.explore_point(
                    lat=float(catalog_row["latitude"]),
                    lng=float(catalog_row["longitude"]),
                    concept=brief.concept,
                    max_alternatives=0,
                )
            elif candidate.lat is not None and candidate.lng is not None:
                probe = self.explore_point(
                    lat=float(candidate.lat),
                    lng=float(candidate.lng),
                    concept=brief.concept,
                    max_alternatives=0,
                )
                if probe.get("ok"):
                    spatial_res = probe

            # Check whether caller provided explicit survey metrics (legacy Admin payload)
            survey_fields = (
                "similar_business_count",
                "place_comfort_score",
                "population_density_per_km2",
                "traffic_congestion_index",
                "transit_access_score",
                "office_campus_count",
                "parking_score",
                "avg_annual_rent_idr",
            )
            provided_survey_count = sum(1 for f in survey_fields if cand_dict.get(f) is not None)

            if provided_survey_count > 0:
                extracted = extract_features(brief_dict, cand_dict)
                survey_score = self._score_survey_metrics(extracted.raw_metrics)
                pos_survey, risk_survey = explain_candidate(extracted.raw_metrics)
                missing_fields = list(extracted.missing_fields)

                if spatial_res is not None:
                    spatial_score = float(spatial_res["skor"])
                    # Blend real v2.1-t4 spatial signal with candidate-specific brief/survey fit
                    final_score = round(0.45 * spatial_score + 0.55 * survey_score, 2)
                    positives = (pos_survey[:2] + spatial_res["alasan"]["positif"][:1])[:3]
                    risks = (risk_survey[:2] + spatial_res["alasan"]["negatif"][:1])[:3]
                    cluster_info = spatial_res["klaster_peringkat"]
                else:
                    final_score = round(survey_score, 2)
                    positives = pos_survey[:3]
                    risks = risk_survey[:3]
                    cluster_info = None
            elif spatial_res is not None:
                # Pure v2.1-t4 spatial scoring + brief budget & segment alignment
                base_spatial = float(spatial_res["skor"])
                rent_val = candidate.avg_annual_rent_idr
                if rent_val is None and catalog_row is not None and pd.notna(catalog_row.get("avg_annual_rent_idr")):
                    rent_val = float(catalog_row["avg_annual_rent_idr"])

                seg_val = candidate.dominant_segment
                if seg_val is None and catalog_row is not None and pd.notna(catalog_row.get("dominant_segment")):
                    seg_val = str(catalog_row["dominant_segment"])

                positives = list(spatial_res["alasan"]["positif"])
                risks = list(spatial_res["alasan"]["negatif"])
                missing_fields = list(spatial_res["komponen_tidak_diketahui"])

                adj = 0.0
                if rent_val is not None and brief.annual_rent_budget_idr > 0:
                    rent_ratio = rent_val / float(brief.annual_rent_budget_idr)
                    if rent_ratio <= 0.92:
                        adj += 3.5
                        positives.insert(0, "Rata-rata sewa kawasan masih masuk di bawah anggaran tahunan brief.")
                    elif rent_ratio > 1.15:
                        adj -= min(12.0, (rent_ratio - 1.0) * 20.0)
                        risks.insert(
                            0,
                            f"Estimasi sewa kawasan (~Rp {int(round(rent_val / 1e6))} jt/thn) melampaui anggaran brief.",
                        )
                else:
                    missing_fields.append("avg_annual_rent_idr")

                seg_match = compute_segment_match(brief.target_customers, seg_val)
                if brief.target_customers.strip() and seg_val:
                    if seg_match >= 0.8:
                        adj += 3.0
                        positives.insert(0, "Profil segmen dominan kawasan cocok dengan target pelanggan brief.")
                    elif seg_match <= 0.4:
                        adj -= 2.5

                final_score = round(float(np.clip(base_spatial + adj, 0.0, 100.0)), 2)
                positives = positives[:3]
                risks = risks[:3]
                cluster_info = spatial_res["klaster_peringkat"]
            else:
                # Candidate has neither coordinates/catalog match nor survey features -> low confidence fallback
                extracted = extract_features(brief_dict, cand_dict)
                final_score = round(self._score_survey_metrics(extracted.raw_metrics), 2)
                positives, risks = explain_candidate(extracted.raw_metrics)
                missing_fields = list(extracted.missing_fields)
                cluster_info = None

            missing_count = len(missing_fields)
            if provided_survey_count > 0:
                if missing_count == 0:
                    confidence = "high"
                elif missing_count <= 2:
                    confidence = "medium"
                else:
                    confidence = "low"
            else:
                if spatial_res is not None and missing_count <= 1:
                    confidence = "high"
                elif spatial_res is not None and missing_count <= 3:
                    confidence = "medium"
                else:
                    confidence = "low"

            limitations = self.manifest["serving_contract"]["disclaimer_wajib"]
            if missing_fields:
                limitations += (
                    f" Terdapat {missing_count} komponen/fitur daerah yang belum lengkap "
                    f"sehingga ditandai eksplisit (AC-05)."
                )

            scored_rows.append(
                (
                    final_score,
                    candidate,
                    {
                        "tier_kelayakan": self.score_to_tier(final_score),
                        "klaster_peringkat": cluster_info,
                        "confidence": confidence,
                        "missing_features": missing_fields,
                        "top_positive_factors": positives,
                        "top_risk_factors": risks,
                        "limitations_note": limitations,
                    },
                )
            )

        scored_rows.sort(key=lambda item: (-item[0], item[1].area_code))
        if top_k is not None:
            scored_rows = scored_rows[:top_k]

        recommendations = [
            {
                "area_id": cand.area_id,
                "area_version_id": cand.area_version_id,
                "area_code": cand.area_code,
                "name": cand.name,
                "city": cand.city,
                "rank": idx,
                "ml_score": score,
                "tier_kelayakan": meta["tier_kelayakan"],
                "klaster_peringkat": meta["klaster_peringkat"],
                "confidence": meta["confidence"],
                "missing_features": meta["missing_features"],
                "top_positive_factors": meta["top_positive_factors"],
                "top_risk_factors": meta["top_risk_factors"],
                "limitations_note": meta["limitations_note"],
            }
            for idx, (score, cand, meta) in enumerate(scored_rows, start=1)
        ]

        return {
            "source": "lokasiq_spatial_hybrid_v2_1",
            "status_skor": self.manifest["serving_contract"]["status_skor_wajib"],
            "model_version": self.manifest["model_version"],
            "recommendations": recommendations,
            "atribusi": self.manifest["serving_contract"]["bps_attribution_exact"],
            "disclaimer": self.manifest["serving_contract"]["disclaimer_wajib"],
        }

    @staticmethod
    def _score_survey_metrics(raw_metrics: dict[str, float]) -> float:
        """Deterministic brief-calibrated suitability scorer for survey candidate payloads."""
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

        ideal_comp = 20.0 if is_dine_in else 18.0
        comp_score = max(15.0, 100.0 - abs(similar - ideal_comp) * 2.6 - max(0.0, similar - 28.0) * 1.8)

        if rent_ratio <= 0.85:
            budget_score = 96.0
        elif rent_ratio <= 1.0:
            budget_score = 96.0 - (rent_ratio - 0.85) * 120.0
        else:
            budget_score = max(5.0, 78.0 - (rent_ratio - 1.0) * 95.0)

        traffic_flow = 100.0 - congestion

        if is_dine_in:
            score = (
                0.22 * comfort
                + 0.16 * parking
                + 0.16 * budget_score
                + 0.12 * comp_score
                + 0.11 * traffic_flow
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
                + 0.11 * traffic_flow
                + 0.09 * comp_score
                + 0.05 * comfort
                + 0.04 * seg_match
            )
        return float(np.clip(round(score, 2), 0.0, 100.0))
