# LokasiQ — Rancangan Dataset Rekomendasi Area

**Tanggal:** 24 Desember 2026  
**Status:** rancangan, belum ada migration atau kode. Mengikuti batas di [PRD aktif](LokasiQ-PRD-v0.2.md).

Hasilnya disebut **skor kecocokan**, bukan peluang sukses usaha. Admin tetap meninjau rekomendasi sebelum dikirim. Skor area terpisah dari skor properti yang bobotnya ditetapkan mitra.

## 1. Susunan data

| Tabel | Satu baris berarti |
| --- | --- |
| `area_features` | Satu zona (atau petak 500 × 500 m) pada satu periode |
| `cafes` | Satu kafe yang terdata |
| `footfall_samples` | Satu sesi hitung pejalan kaki selama 15 menit |
| `brief_features` | Satu versi brief |
| `brief_area_pairs` | Satu brief × satu zona; dataset utama |

**P** = prioritas versi pertama.

## 2. `area_features`

| Kelompok | Kolom | Sumber |
| --- | --- | --- |
| Identitas | `cell_id` **P**, `area_version_id`, `city` **P**, `lat` **P**, `lng` **P**, `period` **P** | Sistem |
| Penduduk | `population_500m` **P**, `population_1km` **P**, `productive_age_pct` | WorldPop |
| Pesaing | `cafe_count_500m` **P**, `cafe_count_1km` **P**, `nearest_cafe_m` **P**, `cafe_per_1000_people` **P**, `chain_cafe_pct` | `cafes`, OSM |
| Penarik pengunjung | `office_count_1km` **P**, `campus_count_1km` **P**, `school_count_1km` **P**, `restaurant_count_500m` **P**, `mall_count_1km`, `hospital_count_1km`, `poi_diversity` | OSM |
| Pejalan kaki | `footfall_weekday_avg` **P**, `footfall_weekend_avg` **P**, `footfall_session_count` **P** | `footfall_samples` |
| Transit | `nearest_station_m` **P**, `nearest_bus_stop_m` **P**, `transit_count_1km` | OSM/data operator |
| Lalu lintas | `congestion_morning`, `congestion_midday`, `congestion_evening`, `congestion_weekend` | API lalu lintas |
| Akses | `main_road_distance_m` **P**, `sidewalk_pct`, `parking_count_500m`, `intersection_density` | OSM, survei |
| Tata ruang | `zoning_allows_fnb` **P**, `zoning_source` **P**, `zoning_checked_at` **P**, `zoning_note` | RDTR |
| Kenyamanan | `park_distance_m`, `flood_risk`, `noise_score`, `cleanliness_score`, `safety_score` | Data pemerintah, survei |
| Properti | `median_rent_m2_year` **P**, `listing_count` **P**, `median_size_m2` | Listing terverifikasi |
| Kualitas data | `completeness_pct` **P**, `source_updated_at` **P**, `survey_count` | Sistem |

Kemacetan = `1 − (kecepatan saat ini ÷ kecepatan saat lancar)`.

### `zoning_allows_fnb`

Nilai: `yes`, `partial` (hanya sebagian zona atau bersyarat), `no`, `unknown`.

- Dipakai sebagai peringatan admin, **bukan** penambah skor atau input model.
- `unknown` tidak boleh dianggap `yes`.
- Hasil per zona tidak menggantikan pemeriksaan izin setiap properti.

## 3. `cafes`

| Kolom | Isi |
| --- | --- |
| `name`, `lat`, `lng` | Identitas dan titik kafe |
| `concept` | `takeaway`, `dine_in`, `both`, atau `NULL` bila belum ditandai |
| `price_class` | `low`, `mid`, `premium`, atau `NULL` |
| `is_chain` | Cabang jaringan atau bukan |
| `source`, `checked_at` | Sumber dan tanggal pemeriksaan |

Batas rupiah setiap `price_class` harus ditetapkan sebelum pengisian agar penandaan konsisten.

## 4. `footfall_samples`

| Kolom | Isi |
| --- | --- |
| `cell_id`, `lat`, `lng` | Titik hitung yang tetap |
| `day_type` | `weekday` atau `weekend` |
| `time_slot` | `morning`, `midday`, `evening` |
| `counted_at`, `duration_minutes` | Waktu mulai; durasi standar 15 menit |
| `people_count` | Jumlah orang yang melintas |
| `weather`, `note` | Hujan, acara khusus, atau gangguan lain |

- Satu titik membutuhkan 6 sesi: 3 waktu × 2 jenis hari.
- Orang per jam = `people_count × 60 ÷ duration_minutes`.
- Rata-rata hanya diisi bila ketiga waktu pada jenis hari itu lengkap; selain itu `NULL`.
- Ini sampel, bukan jumlah pengunjung harian. Tampilkan jumlah sesi dan tanggalnya.
- Catat jumlah orang saja, tanpa foto wajah atau data pribadi.

## 5. `brief_features`

Sudah ada: `concept`, `cities`, `annual_rent_budget_idr`, `min_size_sqm`, `target_customers`, `mandatory_criteria`, `optional_preferences`.

Perlu ditambahkan: `price_segment` **P** (`low`, `mid`, `premium`), `target_segments` **P** (pilihan tetap), `opening_hours`, `parking_need`.

## 6. `brief_area_pairs`

| Jenis | Kolom |
| --- | --- |
| Pesaing serupa | `similar_cafe_count_500m` **P**, `unclassified_cafe_count_500m` **P** |
| Kecocokan | `rent_budget_ratio` **P**, `target_match` **P**, `city_match` **P**, `competition_fit`, `access_fit` |
| Konteks | `model_version` **P**, `shown_rank` **P**, `recommended_at` **P** |
| Label | `sent_by_admin` **P**, `selected_by_customer` **P**, `partner_rating`, `opened_there`, `still_open_12m` |

### `similar_cafe_count_500m`

Jumlah kafe dalam 500 m yang memenuhi keduanya:

1. `concept` sama dengan brief, atau bernilai `both`;
2. `price_class` sama dengan `price_segment` brief.

Nilainya bergantung pada brief, sehingga disimpan di tabel ini, bukan di `area_features`. Kafe dengan konsep atau kelas harga `NULL` masuk ke `unclassified_cafe_count_500m`. Bila data kafe zona belum dikumpulkan, kedua kolom bernilai `NULL`.

`rent_budget_ratio` = `median_rent_m2_year × min_size_sqm ÷ annual_rent_budget_idr`.

### Contoh baris (angka fiktif)

| brief | zona | konsep | kafe_500m | kafe_serupa | footfall_hari_kerja | rasio_sewa | izin_fnb | dipilih |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| 12 | Margonda | takeaway | 14 | 5 | 620/jam | 0,80 | yes | 1 |
| 12 | Tebet | takeaway | 11 | 3 | 410/jam | 0,96 | partial | 0 |
| 12 | Bintaro | takeaway | 6 | 1 | NULL | 1,12 | unknown | NULL |

`izin_fnb` tampil sebagai informasi admin dan tidak masuk ke model.

## 7. Aturan data

1. Data yang belum ada diisi `NULL`, bukan `0`.
2. Label tidak boleh menjadi input model.
3. Setiap pasangan memakai data daerah pada saat rekomendasi dibuat.
4. `selected_by_customer = NULL` bila zona tidak pernah ditampilkan; `0` bila ditampilkan tetapi tidak dipilih.
5. Dipilih pelanggan tidak sama dengan usaha berhasil.
6. Skor survei membutuhkan rubrik tertulis.

## 8. Tahap model

1. Skor berbobot yang dapat dijelaskan, dengan bobot berbeda untuk takeaway dan dine-in.
2. K-Means pada petak Jabodetabek untuk mencari area mirip. Hanya memakai kolom yang tersedia di seluruh petak; footfall dan tata ruang tidak ikut.
3. Model pemeringkat setelah label nyata mencukupi.

## 9. Keputusan terbuka

- Batas rupiah untuk `price_class`.
- Jumlah dan lokasi titik footfall per zona.
- Bobot awal skor untuk takeaway dan dine-in.
- Sumber data lalu lintas serta izin penyimpanannya.
- Batas zona yang sebenarnya; seeder masih memakai kotak perkiraan.
