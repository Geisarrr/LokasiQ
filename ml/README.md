# LokasiQ — ML Area Recommendation Service

Microservice Python (**FastAPI + scikit-learn**) untuk membantu Admin menyusun dan memeringkat draf rekomendasi zona komersial Jabodetabek berdasarkan data fitur daerah dan brief pelanggan.

> **Kepatuhan PRD (FR-04):** Skor ML bersifat *explainable* (menyertakan faktor positif, faktor risiko, tingkat keyakinan, dan catatan keterbatasan) dan hanya menjadi **draf internal untuk ditinjau Admin** sebelum dikirim ke pelanggan — bukan prediksi omzet atau jaminan performa usaha.

## Fitur Daerah yang Dianalisis

| Fitur | Makna |
| --- | --- |
| `similar_business_count` | Jumlah usaha mirip (kedai kopi/F&B sejenis) di sekitar zona |
| `place_comfort_score` | Tingkat kenyamanan lingkungan, pedestrian, & suasana (0–100) |
| `population_density_per_km2` | Kepadatan/keramaian penduduk per km² |
| `traffic_congestion_index` | Indeks kemacetan jam sibuk (0–100; makin tinggi makin sering macet) |
| `transit_access_score` | Kemudahan akses MRT/KRL/TransJakarta/ojol (0–100) |
| `office_campus_count` | Jumlah klaster perkantoran & kampus sekitar |
| `parking_score` | Ketersediaan parkir & akses singgah (0–100) |
| `avg_annual_rent_idr` | Rata-rata harga sewa tahunan dibandingkan anggaran brief |
| `dominant_segment` | Kecocokan segmen dominan zona terhadap `target_customers` brief |

## Menjalankan Secara Lokal

```sh
cd ml
python3 -m venv .venv
source .venv/bin/activate
pip install -r requirements.txt

# Latih ulang model & cetak metrik evaluasi (MAE, RMSE, R², NDCG@3)
python train.py

# Jalankan unit & API test
pytest

# Jalankan server inferensi FastAPI (dipanggil Laravel via ML_RECOMMENDER_URL)
uvicorn app.main:app --host 127.0.0.1 --port 8001 --reload
```

## Endpoint

- `GET /health` — Status layanan, versi model, dan metrik evaluasi holdout.
- `POST /recommend-areas` — Menerima profil brief + daftar kandidat daerah beserta fitur lokalnya, mengembalikan peringkat skor `0–100`, `confidence`, `top_positive_factors`, `top_risk_factors`, dan `limitations_note`.
