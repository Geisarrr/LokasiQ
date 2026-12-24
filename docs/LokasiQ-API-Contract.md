# LokasiQ — Kontrak API Backend & ML (Acuan Tim Frontend)

Dokumen ini merangkum seluruh endpoint JSON aktif di **Laravel Backend (`:8790`)** dan **FastAPI Spatial ML (`:8001`)** berdasarkan PRD **v0.7**.

> **Aturan Utama Integrasi:**
> 1. Frontend cukup memanggil **Laravel Backend (`http://127.0.0.1:8790`)** dengan session cookie + header `X-CSRF-TOKEN` & `Accept: application/json`. Frontend **tidak perlu** memanggil FastAPI `:8001` secara langsung.
> 2. Seluruh akses dikontrol server berdasarkan role (`customer`, `admin`, `partner`). Akses lintas role mengembalikan `403`, sesi tidak terautentikasi mengembalikan `401`.
> 3. Skor eksplorasi peta ML selalu berstatus **`indikatif, bukan laporan resmi`** dan wajib menampilkan atribusi BPS: `"Layanan ini menggunakan API Badan Pusat Statistik (BPS)."`

---

## 1. Autentikasi (`routes/roles/auth.php`)

| Method | Endpoint | Body Utama | Keterangan |
| :--- | :--- | :--- | :--- |
| `POST` | `/daftar` | `name`, `email`, `password`, `password_confirmation` | Registrasi publik (selalu `role=customer`, `status=active`) |
| `POST` | `/masuk` | `email`, `password`, `remember?` | Login sesi (rate limit 5×/menit) |
| `POST` | `/keluar` | — | Logout & invalidasi sesi |
| `POST` | `/lupa-password` | `email` | Kirim tautan reset sandi |
| `POST` | `/reset-password` | `token`, `email`, `password`, `password_confirmation` | Simpan sandi baru |

---

## 2. Role Pelanggan (`routes/roles/customer.php`)

### 2.1 Eksplorasi Peta ML Interaktif (PRD v0.7 FR-32 / AC-05 / AC-43 / AC-44)

| Method | Endpoint | Parameter / Body | Respons |
| :--- | :--- | :--- | :--- |
| `POST` | `/pelanggan/eksplorasi-peta/titik` | `{ "lat": -6.2442, "lng": 106.7995, "concept": "takeaway" \| "dine_in", "max_alternatives"?: 3, "alternative_radius_m"?: 2000 }` | `200` skor indikatif, tier Opsi A (`Sangat Potensial` s.d. `Tidak Disarankan`), `breakdown`, `alasan`, `peringatan_khusus`, `komponen_tidak_diketahui`, `alternatif_terdekat`, `atribusi`, `disclaimer`.<br>`422` `OUT_OF_JABODETABEK_COVERAGE` jika titik >2,5 km di luar Jabodetabek.<br>`503` `ML_SERVICE_UNAVAILABLE` jika FastAPI sedang offline. |
| `GET` | `/pelanggan/eksplorasi-peta/grid` | `?concept=takeaway&city=&min_score=0&south=&north=&west=&east=` | Layer 5.815 sel H3 res-8 ringan untuk peta/heatmap (di-cache Laravel). |
| `GET` | `/pelanggan/eksplorasi-peta/zona` | `?concept=takeaway&city=&tier=&limit=42` | Daftar 42 kawasan Jabodetabek terperingkat. |

### 2.2 Brief, Checkout, Pembayaran & Pemilihan Area

| Method | Endpoint | Fungsi |
| :--- | :--- | :--- |
| `POST` | `/pelanggan/brief` | Simpan draf brief baru (`title`, `concept`, `requirements`) |
| `PUT` | `/pelanggan/brief/{brief}` | Perbarui draf brief |
| `POST` | `/pelanggan/brief/{brief}/kirim` | Kunci versi brief *immutable* (1 konsep + kota Jabodetabek) |
| `POST` | `/pelanggan/pesanan` | Buat pesanan + kunci snapshot harga paket (`brief_id`, `package_id`) |
| `POST` | `/pelanggan/pesanan/{order}/bayar` | Inisiasi transaksi pembayaran Midtrans |
| `GET` | `/pelanggan/pesanan/{order}/area` | Lihat rekomendasi area yang **sudah dikirim Admin** (draf internal tidak pernah tampil) |
| `POST` | `/pelanggan/pesanan/{order}/area/pilih` | Pilih 1–3 area (`order_area_ids[]`) sebelum `area_choice_due_at` |

### 2.3 Laporan, Percakapan & Dukungan/Pengganti

| Method | Endpoint | Fungsi |
| :--- | :--- | :--- |
| `GET` | `/pelanggan/pesanan/{order}/laporan/{version}/data` | Ambil JSON snapshot laporan resmi *immutable* |
| `GET` | `/pelanggan/pesanan/{order}/laporan/{version}/ekspor` | Unduh tampilan cetak/PDF dari snapshot yang sama (AC-38) |
| `GET` / `POST` | `/pelanggan/pesanan/{order}/percakapan/pesan` | Baca/kirim pesan pada kanal `customer_admin` |
| `POST` | `/pelanggan/pesanan/{order}/layanan` | Ajukan koreksi laporan atau permintaan pencarian properti pengganti (dalam jendela 7 hari) |
| `POST` | `/pelanggan/pesanan/{order}/layanan/{supportRequest}/keputusan-keterlambatan` | Pilih lanjut tunggu atau refund bila SLA terlambat |
| `GET` | `/berkas/{privateFile}` | Unduh berkas privat terotorisasi (bukti verifikasi Admin tidak pernah bisa diakses pelanggan) |

---

## 3. Role Admin (`routes/roles/admin.php`)

| Method | Endpoint | Fungsi |
| :--- | :--- | :--- |
| `GET` | `/admin/ml/status` | Cek status, versi (`lokasiq-hybrid-v2.1-t4`), dan metrik layanan ML FastAPI |
| `POST` | `/admin/mitra` & `PATCH /admin/mitra/{partner}/status` | Buat akun mitra & aktif/nonaktifkan status |
| `PUT` | `/admin/paket/{package}` | Kelola harga & komponen paket |
| `POST` | `/admin/area`, `POST /admin/area/{area}/versi`, `PATCH /admin/area/{area}/arsip` | Katalog zona komersial berversi |
| `POST` | `/admin/pesanan/{order}/area/draf` | Susun draf kandidat area internal dari katalog DB |
| `POST` | `/admin/pesanan/{order}/area/draf-ml` | Susun & peringkat draf kandidat area memakai FastAPI ML (`area_ids?`, `top_k?`), tetap berstatus `draft` |
| `POST` | `/admin/pesanan/{order}/area/kirim` | Kirim kandidat terpilih ke pelanggan (`order_area_ids[]`) |
| `POST` | `/admin/properti` & `POST /admin/properti/{property}/listing` | Katalog properti bersama + deduplikasi unit fisik |
| `POST` | `/admin/pesanan/{order}/pencarian/mulai` | Catat mulai kerja komponen `property_search` |
| `POST` | `/admin/pesanan/{order}/properti` | Tautkan kandidat properti ke pesanan |
| `POST` | `/admin/pesanan/{order}/properti/{orderProperty}/verifikasi` | Rekam bukti verifikasi *append-only* |
| `POST` | `/admin/pesanan/{order}/tawaran-mitra` & `PATCH /admin/penugasan-mitra/{assignment}/cabut` | Kirim tawaran penugasan mitra / cabut penugasan aktif |
| `GET` / `POST` | `/admin/pesanan/{order}/percakapan/{channel}` | Kanal terpisah `customer_admin` & `admin_partner` |
| `POST` | `/admin/pesanan/{order}/konsultasi/jadwal` & `PATCH /admin/konsultasi/jadwal/{appointment}/konfirmasi\|kendala-mitra` | Koordinasi jadwal konsultasi 30 menit |
| `POST` | `/admin/pesanan/{order}/refund` & `POST /admin/refund/{refund}/setujui` | Usulkan & setujui eksekusi refund ke payment gateway |

---

## 4. Role Mitra (`routes/roles/partner.php`)

| Method | Endpoint | Fungsi |
| :--- | :--- | :--- |
| `POST` | `/mitra/tawaran/{offer}/terima` | Terima tawaran penugasan secara atomik (anti-dobel & cek kedaluwarsa) |
| `POST` | `/mitra/tawaran/{offer}/tolak` | Tolak tawaran (otomatis memicu penawaran ulang ke mitra berikutnya / eskalasi admin) |
| `POST` | `/mitra/penugasan/{order}/analisis/kriteria` | Tetapkan kriteria & bobot tepat 100% |
| `POST` | `/mitra/penugasan/{order}/analisis/perbaikan` | Minta perbaikan bukti verifikasi ke Admin |
| `POST` | `/mitra/penugasan/{order}/analisis/nilai` | Simpan penilaian indikator (`unknown` tetap `NULL`) |
| `POST` | `/mitra/penugasan/{order}/laporan/terbit` | Terbitkan laporan resmi *immutable* langsung (2–3 unit lolos kriteria wajib) |
| `GET` / `POST` | `/mitra/penugasan/{order}/percakapan/pesan` | Kanal `admin_partner` (tercabut otomatis bila penugasan di-*revoke*) |
| `PATCH` | `/mitra/konsultasi/jadwal/{appointment}/konfirmasi\|selesai` | Konfirmasi jadwal & simpan ringkasan sesi 30 menit |

---

## 5. Menjalankan Prototipe Lengkap (Laravel + FastAPI ML)

```sh
# 1. Siapkan database pilot demo
cd backend && php artisan migrate:fresh --seed && php artisan db:seed --class=PilotDemoSeeder

# 2. Terminal 1 — Jalankan FastAPI ML (port 8001)
cd ml && .venv/bin/uvicorn app.main:app --host 127.0.0.1 --port 8001

# 3. Terminal 2 — Jalankan Laravel (port 8790)
cd backend && php artisan serve --host=127.0.0.1 --port=8790

# 4. (Opsional) Terminal 3 — Worker antrean & scheduler
cd backend && php artisan queue:work
```

Akun pilot (`password123`): `pelanggan@lokasiq.test`, `admin@lokasiq.test`, `mitra@lokasiq.test`, `mitra2@lokasiq.test`.
