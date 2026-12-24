# LokasiQ — Spatial ML Serving Service (`v2.1-t4`)

Microservice Python (**FastAPI + H3 + BallTree + Parquet/JSON**) yang melayani eksplorasi klik peta interaktif Jabodetabek (**PRD v0.7 FR-32**) dan pemeringkatan shortlist kawasan untuk Admin (**FR-04**) tanpa ketergantungan `pickle`/`joblib` (*zero pickle lock-in*).

> **Kepatuhan PRD v0.7 (AC-05, AC-43, AC-44):**
> - Seluruh skor berstatus **`indikatif, bukan laporan resmi`** — bukan prediksi omzet/laba atau pengganti laporan verifikasi mitra.
> - Fitur eksternal yang tidak tersedia (OSM POI / InaRISK di luar 42 kawasan survei) tidak pernah diimputasi menjadi `0`, melainkan dilaporkan eksplisit pada `komponen_tidak_diketahui`.
> - Titik di luar cakupan Jabodetabek (`> 2.500 m` dari sel daratan terdekat) ditolak bersih dengan HTTP `422` (`OUT_OF_JABODETABEK_COVERAGE`).
> - Atribusi wajib BPS selalu disertakan: `"Layanan ini menggunakan API Badan Pusat Statistik (BPS)."`

## Artefak Produksi (`ml/artifacts/production/`)
Dihasilkan oleh pipeline 8 notebook di `ml/pipeline/` (`01_data_audit.ipynb` s.d. `08_export.ipynb`):
- `h3_serving_res8.parquet` — 5.815 sel H3 resolusi-8 daratan Jabodetabek × 45 kolom ringkas (~605 KB)
- `zone_catalog_42_scored.parquet` — 42 kawasan komersial kurasi LokasiQ beserta skor & tier Opsi A (~20 KB)
- `xgboost_pu_surrogate.json` — model XGBoost native JSON untuk verifikasi TreeSHAP (~309 KB)
- `model_manifest.json` — versi model (`lokasiq-hybrid-v2.1-t4`), bobot MCDA, metrik Spatial-CV, dan checksum SHA-256

## Menjalankan Secara Lokal

```sh
cd ml
python3 -m venv .venv --system-site-packages
source .venv/bin/activate
pip install -r requirements.txt

# Jalankan seluruh unit & contract test
pytest -v

# Jalankan server FastAPI (default port 8001 untuk integrasi Laravel)
uvicorn app.main:app --host 127.0.0.1 --port 8001 --reload
```

Dokumentasi interaktif Swagger UI tersedia di `http://127.0.0.1:8001/docs`.

## Endpoint Utama

| Method | Path | Deskripsi |
| :--- | :--- | :--- |
| `GET` | `/api/v1/health` *(alias `/health`)* | Status layanan, versi model (`lokasiq-hybrid-v2.1-t4`), metrik Spatial-CV, RAM & cold-start time |
| `POST` | `/api/v1/explore-point` | Skor indikatif klik peta (`lat`, `lng`, `concept`), tier Opsi A, breakdown MCDA, narasi ID, `komponen_tidak_diketahui`, & maks 3 alternatif terdekat |
| `GET` | `/api/v1/zones` | Daftar 42 kawasan komersial Jabodetabek terperingkat (filter `concept`, `city`, `tier`, `limit`) |
| `GET` | `/api/v1/map-grid` | Layer grid H3 res-8 ringan untuk peta interaktif (filter `concept`, `city`, `min_score`, viewport `south/north/west/east`) |
| `POST` | `/api/v1/recommend-areas` *(alias `/recommend-areas`)* | Peringkat shortlist kandidat kawasan berbasis brief pelanggan untuk tinjauan Admin |

## Contoh Request `POST /api/v1/explore-point`

```sh
curl -X POST http://127.0.0.1:8001/api/v1/explore-point \
  -H "Content-Type: application/json" \
  -d '{"lat": -6.2442, "lng": 106.7995, "concept": "takeaway"}'
```
