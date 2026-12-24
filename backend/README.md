# LokasiQ — Backend Documentation

Dokumen ini menjadi acuan pengembangan **backend LokasiQ** (Laravel 13) yang berjalan pada branch `backend`, mengacu pada spesifikasi produk dan ERD 37 tabel di [../docs/LokasiQ-PRD-v0.2.md](../docs/LokasiQ-PRD-v0.2.md).

---

## 1. Overview

**LokasiQ** adalah platform riset lokasi berbayar untuk calon pemilik *coffee shop* pertama di Jabodetabek (*takeaway* dan *dine-in*). Backend LokasiQ dibangun sebagai **aplikasi Laravel 13 monolith modular** yang dipisahkan foldernya dari tampilan UI:

- **`backend/`** — Seluruh logika server, routing, middleware, autentikasi, model, migration, seeder, layanan bisnis, antrean, dan pengujian otomatis.
- **`frontend/`** — Seluruh template Blade (`resources/views/`), CSS, JavaScript modular, serta entry publik (`public/`).

Penghubungan keduanya dilakukan secara native oleh Laravel:
- `backend/bootstrap/app.php` mengarahkan `usePublicPath()` ke `../frontend/public`.
- `backend/config/view.php` mengarahkan jalur Blade view dan komponen ke `../frontend/resources/views`.
- `frontend/public/index.php` memuat `vendor/autoload.php` dan `bootstrap/app.php` dari `../../backend/`.

### Menjalankan Secara Lokal

Dari root repositori:
```sh
npm run frontend:build   # menyalin aset CSS/JS frontend ke public/assets
npm run backend:dev      # menjalankan server di http://127.0.0.1:8790
npm run backend:test     # menjalankan seluruh test PHPUnit
```

Atau langsung dari folder `backend/`:
```sh
cd backend
php artisan migrate --seed
php artisan serve --host=127.0.0.1 --port=8790
php artisan test --compact
```

### Akun Awal Pengembangan (`IdentitySeeder`)
Password semua akun awal: `password123`

| Role | Nama | Email | Redirect Beranda |
| --- | --- | --- | --- |
| `admin` | Dimas Pratama | `admin@lokasiq.test` | `/admin` |
| `partner` | Raka Pradana | `mitra@lokasiq.test` | `/mitra` |
| `customer` | Nara Aditya | `pelanggan@lokasiq.test` | `/pelanggan` |

---

## 2. Fitur-Fitur Backend

### Sudah Selesai — Tahap 1 (Modul `Identity`)
- **Autentikasi Sesi Nyata:** Registrasi pelanggan (`POST /daftar`), login (`POST /masuk`), logout (`POST /keluar`), lupa kata sandi (`POST /lupa-password`), dan reset kata sandi (`GET /reset-password/{token}` + `POST /reset-password`).
- **Role Tunggal & Anti-Eskalasi (AC-21 / FR-20):** Registrasi publik selalu menetapkan `role = customer` dan `status = active` di server; input `role` dari publik diabaikan.
- **Normalisasi Email Case-Insensitive:** Seluruh email dinormalkan ke huruf kecil sebelum validasi unik maupun penyimpanan.
- **Rate Limiting Login:** Membatasi percobaan login gagal maksimal 5×/menit per kombinasi email + IP.
- **Middleware Role & Pencabutan Sesi Nonaktif (FR-27):** `EnsureUserHasRole` memblokir akses lintas role (`403`) dan otomatis me-logout akun berstatus `inactive`.
- **Manajemen Akun Mitra oleh Admin:** Admin dapat membuat akun `partner` beserta `partner_profiles` (`POST /admin/mitra`) dan mengubah status aktif/nonaktif (`PATCH /admin/mitra/{partner}/status`).
- **Audit Trail *Append-Only*:** Mencatat `user.registered`, `user.logged_in`, `user.logged_out`, `user.password_reset`, `partner.account_created`, dan `partner.status_updated` ke tabel `audit_events`.

### Sudah Selesai — Tahap 2 (Modul `Orders`)
- **Katalog Paket & Komponen Harga:** `packages` dan `package_components` (`property_search`, `analysis_report`, `consultation`) dikelola admin melalui `PackageController` & `PackageCatalogService` (`PUT /admin/paket/{package}`). Paket `Draft` atau total Rp0 otomatis memblokir checkout.
- **Draf Brief & Versi Brief *Immutable* (FR-01 / FR-02 / AC-01):** Pelanggan menyimpan draf parsial (`POST /pelanggan/brief`, `PUT /pelanggan/brief/{brief}`) lalu mengirim versi brief terkunci (`POST /pelanggan/brief/{brief}/kirim`) dengan validasi 1 konsep (`takeaway` / `dine_in`) dan cakupan 13 kota/kabupaten Jabodetabek.
- **Checkout & Penguncian Snapshot Harga (FR-18 / AC-20 / AC-35):** `OrderController` & `OrderCheckoutService` (`POST /pelanggan/pesanan`) memeriksa batas kapasitas pilot global (`config/lokasiq.php`), menyalin `package_components` → `order_components`, serta mengunci `terms_snapshot` agar perubahan katalog tidak mengubah pesanan lama.
- **Otorisasi & Audit:** `BriefPolicy`, `OrderPolicy`, dan `PreviewPageRenderer` memastikan pelanggan tidak bisa mengakses brief/order milik akun lain (`403`), serta mencatat seluruh kejadian ke `audit_events`.
- **Automated Tests:** 8 skenario end-to-end di `OrdersModuleTest` lulus penuh.

### Sudah Selesai — Tahap 3 (Modul `Payments` Bagian 1)
- **Inisiasi Pembayaran Pelanggan:** `Customer\PaymentController` & `PaymentInitiationService` (`POST /pelanggan/pesanan/{order}/bayar`) membuat transaksi `payments` (`pending`), memanggil adapter `PaymentGatewayContract`, mengecek kapasitas aktif, dan tidak pernah menganggap redirect browser sebagai bukti lunas (**FR-03**).
- **Adapter Payment Gateway:** `PaymentGatewayContract` & `MidtransGateway` (terikat di `AppServiceProvider`, konfigurasi di `config/services.php`) dengan verifikasi *signature* SHA-512 tahan *timing-attack* (`hash_equals`).
- **Webhook Idempoten & Rekonsiliasi (AC-03 / AC-42):** `Webhooks\MidtransWebhookController` (`POST /webhooks/midtrans`, dikecualikan dari CSRF di `bootstrap/app.php`) & `PaymentWebhookService` menolak *signature* palsu (`403`), mengabaikan callback duplikat lewat `deduplication_key`, memvalidasi nominal/mata uang, mengunci maksimal 1 pembayaran teralokasi per pesanan (`allocated_at`), dan menandai pembayaran sukses kedua/terlambat untuk rekonsiliasi tanpa mereset SLA.
- **Kalkulator SLA Jam Kerja Operasional:** `WorkingHoursCalculator` menghitung `area_choice_due_at` (+8 jam kerja) dan `original_report_due_at` (+24 jam kerja) mengikuti jam operasional Senin–Jumat 09.00–17.00 WIB serta kalender libur (`config/lokasiq.php`), disimpan dalam UTC.
- **Automated Tests:** 6 skenario end-to-end di `PaymentsModuleTest` lulus penuh.

### Sudah Selesai — Tahap 4 (Modul `Areas & Properties`)
- **Katalog Zona Komersial Berversi (FR-04 / AC-38):** `areas` dan `area_versions` (GeoJSON `MultiPolygon` + centroid + sumber & keterbatasan data) dikelola admin melalui `AreaCatalogController` & `AreaCatalogService` (`POST /admin/area`, `POST /admin/area/{area}/versi`, `PATCH /admin/area/{area}/arsip`). Perubahan batas selalu membuat versi baru tanpa mengubah versi lama yang sudah dipakai pesanan.
- **Rekomendasi & Pemilihan Area (FR-04 / FR-05 / AC-01 / AC-39):** Admin menyusun draf kandidat internal (`POST /admin/pesanan/{order}/area/draf`) yang tersembunyi dari pelanggan, lalu mengirim rekomendasi terkurasi (`POST /admin/pesanan/{order}/area/kirim`). Pelanggan memilih maksimal 3 area (termasuk lintas kota Jabodetabek) via `Customer\OrderAreaController` & `AreaSelectionService` (`GET /pelanggan/pesanan/{order}/area`, `POST /pelanggan/pesanan/{order}/area/pilih`) dengan validasi batas waktu & kepemilikan pesanan yang sama.
- **Katalog Properti Bersama & Deduplikasi Unit Fisik (FR-06 / FR-30 / FR-31 / AC-36):** `data_sources`, `properties`, dan `property_listings` memungkinkan banyak iklan/agen ditautkan ke satu unit fisik yang sama (`POST /admin/properti`, `POST /admin/properti/{property}/listing`), sementara dua unit berbeda dalam satu gedung dibedakan lewat `unit_reference`. Izin publikasi kontak dikontrol eksplisit via `contact_share_allowed`.
- **Mulai Pencarian & Verifikasi Per Pesanan (FR-07 / FR-08 / AC-02 / AC-04 / AC-28 / AC-37):** `OrderPropertyController` & `OrderPropertyService` mencatat `WorkEvent::Started` eksplisit pada komponen `property_search` (`POST /admin/pesanan/{order}/pencarian/mulai`), menautkan kandidat unik per `(order_id, property_id)` pada zona terpilih (`POST /admin/pesanan/{order}/properti`), dan merekam bukti `property_verifications` *append-only* (`POST /admin/pesanan/{order}/properti/{orderProperty}/verifikasi`) dengan aturan nilai *unknown*/belum terkonfirmasi tidak pernah meloloskan kriteria wajib.
- **Layanan Spasial Radius 500 m & 1 km (FR-09 / AC-05):** `SpatialService` menghitung jarak geodesik Haversine (SRID 4326), pengecekan titik dalam batas poligon GeoJSON, serta peringatan keterbatasan eksplisit bila data POI kosong.
- **Seeder & Automated Tests:** `DataSourceSeeder` & `AreaCatalogSeeder` (6 zona komersial lintas Jabodetabek) serta 6 skenario end-to-end di `AreasAndPropertiesModuleTest` lulus penuh.

### Sudah Selesai — Tahap 5 (Modul `Analysis & Reports`)
- **Penawaran & Penugasan Mitra (FR-21 / AC-22 / AC-23 / AC-33):** `Admin\PartnerAssignmentController` & `PartnerAssignmentService` mengirim tawaran ke mitra aktif berkapasitas tersedia (`POST /admin/pesanan/{order}/tawaran-mitra`) dan mencabut penugasan aktif tanpa menghapus atribusi historis (`PATCH /admin/penugasan-mitra/{assignment}/cabut`). `Partner\PartnerOfferController` & `PartnerOfferResponseService` menangani terima atomik (`POST /mitra/tawaran/{offer}/terima`, menolak tawaran kedaluwarsa) serta tolak yang memicu penawaran berurutan otomatis ke mitra berikutnya atau eskalasi admin (`POST /mitra/tawaran/{offer}/tolak`).
- **Editor Bobot 100% & Penilaian Skor (FR-10 / AC-06 / AC-26):** `Partner\AnalysisController` & `AnalysisScoringService` memvalidasi bobot non-negatif berjumlah tepat 100% (`POST /mitra/penugasan/{order}/analisis/kriteria`), permintaan perbaikan bukti (`.../perbaikan`), serta perhitungan skor berbobot `Σ (bobot/100 × skor)` dengan nilai *unknown* tetap `NULL` (`.../nilai`).
- **Penerbitan Laporan Langsung & Snapshot *Immutable* (FR-11 / AC-07 / AC-08 / AC-12 / AC-13 / AC-25 / AC-38 / AC-42):** `ReportPublicationService` mengizinkan hanya mitra aktif menerbitkan langsung (2–3 unit fisik berbeda lolos kriteria wajib, cek `analysis_input_revision` terkini, peringkat seri, `snapshot_hash` SHA-256, jendela pengganti 7 hari ditetapkan sekali). Pelanggan mengakses snapshot JSON & ekspor cetak/PDF dari sumber yang sama via `Customer\ReportController` (`GET /pelanggan/pesanan/{order}/laporan/{version}/data|ekspor`).
- **Automated Tests:** 4 skenario end-to-end di `AnalysisAndReportsModuleTest` lulus penuh.

### Sudah Selesai — Tahap 6 (Modul `Communication & Files`)
- **Pemisahan Kanal Percakapan (FR-22 / AC-24 / AC-33):** `conversations` (`customer_admin` vs `admin_partner`) dan `messages` dikelola melalui `ConversationService` serta controller per role (`Customer\ConversationController`, `Partner\ConversationController`, `Admin\ConversationController`). Pelanggan hanya bisa mengakses `customer_admin`, mitra aktif hanya `admin_partner`, dan akses mitra langsung tercabut saat penugasan di-*revoke*.
- **Berkas Privat Terotorisasi (FR-27 / FR-31 / AC-12 / AC-38 / AC-39):** `private_files` (`PrivateFileService` & `Shared\PrivateFileController` di `GET /berkas/{privateFile}`) menyimpan seluruh lampiran pesan, bukti verifikasi, dan berkas laporan di disk privat `local` dengan kepemilikan tunggal dan otorisasi server ketat (bukti verifikasi tidak pernah bisa diunduh pelanggan).
- **Automated Tests:** 2 skenario end-to-end isolasi kanal & berkas di `CommunicationAndFilesModuleTest` lulus penuh.

### Sudah Selesai — Tahap 7 (Modul `Consultations, Support & Refunds`)
- **Koordinasi Konsultasi 30 Menit & Kuota Terpisah (FR-13 / FR-24 / FR-26 / AC-18 / AC-29 / AC-30 / AC-32 / AC-34 / AC-41):** `consultations` & `consultation_appointments` dikelola via `ConsultationService`, `Admin\ConsultationController`, dan `Partner\ConsultationController`. Usulan tidak otomatis terkonfirmasi; hak 1× *reschedule* (≥24 jam) terpisah dari kuota 1× pengecualian (<24 jam/tidak hadir); kendala mitra tidak mengurangi kuota pelanggan.
- **Koreksi, Keterlambatan, & 1× Pencarian Pengganti 7 Hari (FR-15 / FR-19 / FR-23 / AC-10 / AC-11 / AC-16 / AC-17 / AC-27):** `support_requests` & `replacement_searches` dikelola via `SupportAndReplacementService`, `Customer\SupportRequestController`, dan `Admin\SupportAndRefundController`. Pencarian pengganti yang gagal otomatis mengusulkan refund komponen `property_search` berdasarkan harga snapshot checkout dalam status `pending_approval`.
- **Mesin Refund Berbasis Persetujuan & Idempotensi (FR-14 / FR-25 / AC-15 / AC-19 / AC-28 / AC-31 / AC-39 / AC-40):** `refunds` & `refund_items` dikelola via `RefundEngineService` & `PaymentGatewayContract::requestRefund()`. Pembatalan sukarela menghitung refund penuh sebelum `property_search` dimulai atau komponen yang belum dimulai setelahnya; persetujuan admin selalu mendahului panggilan gateway; total refund + reservasi tidak pernah melebihi pembayaran awal.
- **Automated Tests:** 4 skenario end-to-end di `ConsultationsSupportAndRefundsModuleTest` lulus penuh (**seluruh 37/37 tabel bisnis ERD PRD telah dimigrasi!**).

### Sudah Selesai — Integrasi Spatial ML Service (PRD v0.7 FR-32 & FR-04)
- **Konfigurasi & HTTP Client Terpusat:** `config/services.php` (`services.ml`) & `Services\Shared\MlServiceClient` (dengan *timeout*, caching terukur untuk `map-grid`/`zones`, serta `Exceptions\MlServiceException` agar error AC-44 diteruskan sebagai HTTP `422` dan gangguan jaringan/timeout ditangani bersih sebagai HTTP `503`).
- **Eksplorasi Peta Pelanggan (FR-32 / AC-05 / AC-43 / AC-44):** `Customer\MapExplorationController` & `Customer\ExplorePointRequest` membuka `POST /pelanggan/eksplorasi-peta/titik` (*rate-limited* 60×/menit), `GET /pelanggan/eksplorasi-peta/grid`, dan `GET /pelanggan/eksplorasi-peta/zona` di `routes/roles/customer.php`.
- **Draf Shortlist Berbasis ML untuk Admin (FR-04):** `Admin\OrderAreaRecommendationService::generateMlDraftCandidates()` & `Admin\OrderAreaController` membuka `POST /admin/pesanan/{order}/area/draf-ml` dan `GET /admin/ml/status` di `routes/roles/admin.php`. Seluruh hasil ranking ML disimpan dalam status `draft` (tersembunyi dari pelanggan sampai Admin meninjau & mengirim via `/area/kirim`) serta tercatat di `audit_events` (`order_areas.ml_drafts_generated`).
- **Automated Tests:** 5 skenario end-to-end berbasis `Http::fake()` di `MlIntegrationTest` lulus penuh (AC-43, AC-44, cache grid/zona, isolasi draf FR-04, health & *graceful fallback* 503).

### Sudah Selesai — Tahap 8 (Queue, Scheduler & Notifikasi)
- **Konfigurasi Otomasi (`config/lokasiq.php`):** Mengatur `partner_offer_ttl_hours` (4 jam), jendela pengingat pilih area (2 jam sebelum tenggat), peringatan SLA laporan (4 jam sebelum jatuh tempo), dan pengingat konsultasi (60 menit sebelum sesi).
- **6 Notifikasi Email Transaksional Berbasis Queue (`ShouldQueue` + `afterCommit()`):** `PartnerOfferReceivedNotification` (pratinjau terbatas tawaran mitra), `PartnerOfferEscalatedNotification` (eskalasi admin bila seluruh mitra tidak tersedia), `AreaChoiceReminderNotification` (pengingat & pemberitahuan tenggat terlewat), `SlaDeadlineAlertNotification` (peringatan & pelanggaran SLA), `ConsultationReminderNotification` (pengingat sesi 30 menit), serta `OrderMilestoneNotification` (pembayaran terverifikasi, rekomendasi area dikirim, laporan resmi terbit, dan refund berhasil).
- **Layanan Otomasi Idempoten (`Services\Shared\AutomationSchedulerService`):** Memeriksa `audit_events` dan `idempotency_key` agar penjadwalan berulang tidak pernah mengirim notifikasi atau pengajuan refund ganda:
  - Penawaran ulang mitra otomatis saat tawaran kedaluwarsa tanpa memperpanjang SLA pelanggan (**FR-21 / AC-22**).
  - Pengingat batas pilih area dan pengajuan refund penuh otomatis dalam status `pending_approval` bila tenggat terlewat tanpa pernah memilihkan area secara otomatis (**AC-09**).
  - Pemantauan SLA laporan (`warning` & `breached`) untuk Admin + Mitra aktif.
  - Pengingat sesi konsultasi terkonfirmasi untuk Pelanggan + Mitra aktif (**FR-24**).
- **4 Queued Jobs & Artisan Scheduler (`app/Jobs/`, `app/Console/Commands/`, `routes/console.php`):**
  - `lokasiq:process-partner-offers` (tiap 5 menit) → `ProcessExpiredPartnerOffersJob`
  - `lokasiq:process-area-deadlines` (tiap 10 menit) → `ProcessAreaChoiceDeadlinesJob`
  - `lokasiq:monitor-sla` (tiap 15 menit) → `MonitorOrderSlaJob`
  - `lokasiq:send-consultation-reminders` (tiap 10 menit) → `SendConsultationRemindersJob`
  - Seluruh perintah mendukung opsi `--sync` untuk eksekusi langsung serta `withoutOverlapping()->onOneServer()`.
- **Automated Tests:** 5 skenario end-to-end di `QueueSchedulerAndNotificationsTest` lulus penuh.

### Sudah Selesai — Tahap 9 (Integrasi Penuh & Kesiapan Pilot — Branch `prototype`)
- **Penyedia Data Database Nyata (`Support\WorkspaceDataProvider` & `Support\PreviewPageRenderer`):** Seluruh 44 halaman Blade kini memprioritaskan data database nyata (`Order`, `Area`, `OrderArea`, `OrderProperty`, `Report`, `ConsultationAppointment`) sesuai otorisasi role server-side (`Gate::authorize`), dengan *fallback* otomatis ke `PreviewData` hanya ketika database kosong pada mode pratinjau lokal/pengujian.
- **Seeder Pilot Lengkap (`Database\Seeders\PilotDemoSeeder`):** Mengisi skenario nyata Jabodetabek (Admin, 2 Mitra aktif, Pelanggan, paket aktif, 6 area kurasi, pesanan `LQ-PILOT-001` menunggu pilihan area, serta `LQ-PILOT-002` lengkap dengan 2 properti terverifikasi, analisis bobot 100%, laporan *immutable* v1 ber-hash SHA-256, dan jadwal konsultasi terkonfirmasi).
- **Panel Eksplorasi Peta ML Langsung (`/pelanggan/area`):** `frontend/resources/views/customer/map/index.blade.php` & `frontend/resources/js/customer/map/index.js` terhubung langsung ke `POST /pelanggan/eksplorasi-peta/titik` → FastAPI `POST /api/v1/explore-point` (Takeaway vs Dine-In, tier Opsi A, alasan, `komponen_tidak_diketahui` AC-05, alternatif terdekat, penolakan AC-44, & atribusi BPS).
- **Dokumentasi Kontrak API Tim Frontend:** Tersedia di [../docs/LokasiQ-API-Contract.md](../docs/LokasiQ-API-Contract.md) mencakup seluruh endpoint Customer, Admin, Partner, Auth, dan ML.
- **Automated Tests:** 2 skenario kesiapan pilot end-to-end di `PilotEndToEndReadinessTest` lulus penuh bersama seluruh 63 test sebelumnya (**65/65 PHPUnit + 35/35 pytest FastAPI**).

---

## 3. Tech Stack

| Lapisan | Saat Ini (Development) | Target Produksi (PRD) |
| --- | --- | --- |
| Bahasa & Framework | PHP 8.3+ / 8.5 & **Laravel 13** | PHP 8.4+ & **Laravel 13** |
| Database | SQLite (`database/database.sqlite`, `:memory:` untuk test) | **PostgreSQL + PostGIS** (`geography`/`geometry` SRID 4326) |
| Template & UI | Blade (di `../frontend/resources/views`) + CSS/JS modular | Blade + Livewire 4 / Filament 5 + Leaflet (OSM) |
| Autentikasi & Otorisasi | Laravel Session Auth + `EnsureUserHasRole` Middleware | Session Auth + Middleware + Policies/Gates server-side |
| Pembayaran | `PaymentGatewayContract` + `MidtransGateway` (sandbox/mock ready) | Midtrans produksi melalui adapter yang sama |
| PDF & Storage | *(Tahap 5–6)* | `barryvdh/laravel-dompdf` + Laravel Private Filesystem |
| Antrean & Penjadwalan | Database Queue (`jobs`) + Sync saat test | Laravel Queue (database driver) + Scheduler (cron) |
| Pengujian & Formatter | **PHPUnit 12** & **Laravel Pint** | PHPUnit / Feature Tests (42 AC) + Laravel Pint |

---

## 4. Tree Folder `backend/` dan Isi Filenya

```text
backend/
├── app/
│   ├── Console/
│   │   └── Commands/
│   │       └── BuildFrontendAssets.php            # Perintah `artisan frontend:build` (copy CSS/JS frontend ke public)
│   ├── Enums/                                     # Shared enums lintas role
│   │   ├── AreaStatus.php                         # Status katalog zona: Active, Archived
│   │   ├── CoffeeConcept.php                      # Konsep usaha: Takeaway, DineIn
│   │   ├── CoordinatePrecision.php                # Ketepatan koordinat: Exact, Street, Approximate
│   │   ├── DataSourceType.php                     # Jenis sumber data: ListingPortal, AgentDirect, OwnerDirect, OSM, BPS
│   │   ├── OrderAreaStatus.php                    # Status rekomendasi area: Draft, Sent, Selected, Rejected, Superseded
│   │   ├── OrderChangeStatus.php                  # Status perubahan scope/tenggat: Proposed, Accepted, Rejected, Expired
│   │   ├── OrderPropertyStage.php                 # Tahap kandidat properti: Sourced, Verifying, Verified, Shortlisted, Rejected
│   │   ├── OrderStatus.php                        # Siklus status pesanan + helper consumesCapacity()
│   │   ├── PackageStatus.php                      # Status paket: Draft, Active, Archived + isPurchasable()
│   │   ├── PaymentEventStatus.php                 # Status pemrosesan inbox webhook pembayaran
│   │   ├── PaymentStatus.php                      # Status pembayaran: Pending, Settled, Failed, Expired, Cancelled
│   │   ├── PropertyCatalogStatus.php              # Status katalog properti/sumber: Active, Archived
│   │   ├── UserRole.php                           # Enum role: Customer, Admin, Partner + homeRoute() & label()
│   │   ├── UserStatus.php                         # Enum status akun: Active, Inactive + isActive() & label()
│   │   ├── VerificationStatus.php                 # Status verifikasi: Found, Unconfirmed, ConfirmedAvailable, Unavailable, Expired
│   │   └── WorkEventType.php                      # Jenis log kerja komponen: Started, Completed, CorrectionNote
│   ├── Http/
│   │   ├── Controllers/                           # Dikelompokkan per role user
│   │   │   ├── Controller.php                     # Base controller Laravel
│   │   │   ├── Public/
│   │   │   │   └── PublicPageController.php       # Halaman publik (/, /paket, /ketentuan, /privasi, /demo) & halaman form auth
│   │   │   ├── Auth/
│   │   │   │   ├── AuthController.php             # Register (customer), Login (rate limit), Logout
│   │   │   │   └── PasswordResetController.php    # Kirim tautan lupa password & simpan password baru
│   │   │   ├── Customer/
│   │   │   │   ├── BriefController.php            # Simpan draf, ubah draf, & submit versi brief
│   │   │   │   ├── CustomerPageController.php     # Seluruh halaman workspace pelanggan (/pelanggan/*)
│   │   │   │   ├── OrderAreaController.php        # Lihat rekomendasi dikirim & pilih maks 3 area (/pelanggan/pesanan/{order}/area*)
│   │   │   │   ├── OrderController.php            # Buat pesanan & kunci snapshot harga saat checkout
│   │   │   │   └── PaymentController.php          # Inisiasi pembayaran pesanan (POST /pelanggan/pesanan/{order}/bayar)
│   │   │   ├── Partner/
│   │   │   │   └── PartnerPageController.php      # Seluruh halaman portal mitra (/mitra/*)
│   │   │   ├── Webhooks/
│   │   │   │   └── MidtransWebhookController.php  # Penerima callback server-to-server Midtrans (/webhooks/midtrans)
│   │   │   └── Admin/
│   │   │       ├── AdminPageController.php        # Seluruh halaman operasional admin (/admin/*)
│   │   │       ├── AreaCatalogController.php      # Kelola zona komersial, versi baru batas, & arsip area
│   │   │       ├── OrderAreaController.php        # Susun draf kandidat area & kirim rekomendasi ke pelanggan
│   │   │       ├── OrderPropertyController.php    # Mulai pencarian properti, tautkan kandidat, & catat verifikasi
│   │   │       ├── PackageController.php          # Admin ubah paket, status aktif, & rincian harga komponen
│   │   │       ├── PartnerAccountController.php   # Admin buat akun mitra & ubah status aktif/nonaktif
│   │   │       └── PropertyCatalogController.php  # Kelola katalog unit fisik properti & tautan multi-listing
│   │   ├── Middleware/
│   │   │   └── EnsureUserHasRole.php              # Cek login, status aktif, & kecocokan role (alias: `role`)
│   │   └── Requests/                              # Validasi Form Request dikelompokkan per role
│   │       ├── Auth/
│   │       │   ├── ForgotPasswordRequest.php      # Normalisasi email & validasi lupa password
│   │       │   ├── LoginRequest.php               # Normalisasi email, validasi login, & throttleKey()
│   │       │   ├── RegisterRequest.php            # Normalisasi email, validasi daftar (tolak duplikat)
│   │       │   └── ResetPasswordRequest.php       # Validasi token, email, & konfirmasi password baru
│   │       ├── Customer/
│   │       │   ├── CreateOrderRequest.php         # Validasi brief_id & package_id untuk checkout
│   │       │   ├── SaveBriefDraftRequest.php      # Validasi fleksibel draf brief pelanggan
│   │       │   ├── SelectOrderAreasRequest.php    # Validasi pilihan maks 3 area rekomendasi oleh pelanggan
│   │       │   └── SubmitBriefRequest.php         # Validasi ketat FR-01 & FR-02 (Jabodetabek, konsep, wajib)
│   │       ├── Partner/                           # Siap untuk Tahap 5+ (tawaran, bobot analisis, terbit laporan)
│   │       └── Admin/
│   │           ├── AttachOrderPropertyRequest.php # Validasi tautan unit properti ke zona terpilih pesanan
│   │           ├── AttachPropertyListingRequest.php # Validasi tautan listing sumber & izin bagi kontak
│   │           ├── CreatePartnerRequest.php       # Validasi & otorisasi pembuatan akun mitra oleh admin
│   │           ├── RecordPropertyVerificationRequest.php # Validasi bukti verifikasi jarak jauh per pesanan
│   │           ├── SendOrderAreasRequest.php      # Validasi pengiriman rekomendasi area ke pelanggan
│   │           ├── StoreAreaRequest.php           # Validasi pembuatan zona komersial Jabodetabek + GeoJSON
│   │           ├── StoreAreaVersionRequest.php    # Validasi pembuatan versi baru batas zona
│   │           ├── StorePropertyRequest.php       # Validasi pembuatan unit fisik properti katalog bersama
│   │           └── UpdatePackageRequest.php       # Validasi paket & komponen harga rupiah non-negatif
│   ├── Models/                                    # Shared Eloquent models lintas role
│   │   ├── Area.php                               # Katalog zona komersial terkurasi + latestVersion()
│   │   ├── AreaVersion.php                        # Snapshot immutable batas GeoJSON & konteks area
│   │   ├── AuditEvent.php                         # Model log audit append-only + helper AuditEvent::record()
│   │   ├── Brief.php                              # Draf brief pelanggan + relasi versions(), latestVersion(), order()
│   │   ├── BriefVersion.php                       # Snapshot immutable versi brief (concept + requirements JSON)
│   │   ├── DataSource.php                         # Sumber listing/dataset (OSM, BPS, Agen, Pemilik)
│   │   ├── Order.php                              # Pesanan pelanggan + orderAreas(), orderProperties(), capacity scope
│   │   ├── OrderArea.php                          # Kandidat/pilihan area per putaran rekomendasi
│   │   ├── OrderChange.php                        # Usulan & persetujuan perubahan brief/tenggat
│   │   ├── OrderComponent.php                     # Snapshot terkunci komponen harga saat checkout
│   │   ├── OrderProperty.php                      # Kandidat properti unik per pesanan + latestVerification()
│   │   ├── Package.php                            # Katalog paket + isPurchasable() & totalPriceIdr()
│   │   ├── PackageComponent.php                   # Rincian komponen katalog paket
│   │   ├── PartnerProfile.php                     # Model profil mitra (PK/FK user_id)
│   │   ├── Payment.php                            # Percobaan pembayaran + alokasi tunggal & flag rekonsiliasi
│   │   ├── PaymentEvent.php                       # Inbox webhook idempoten (deduplication_key unik)
│   │   ├── Property.php                           # Unit fisik sewa bersama (unit_reference + koordinat)
│   │   ├── PropertyListing.php                    # Multi-listing sumber + helper shareableContactSnapshot()
│   │   ├── PropertyVerification.php               # Bukti verifikasi append-only + isEligibleForFulfillment()
│   │   ├── User.php                               # Model user + cast Enum, normalisasi email, relasi briefs/orders
│   │   └── WorkEvent.php                          # Log append-only mulai/selesai pekerjaan per komponen
│   ├── Policies/                                  # Authorization Policies per resource
│   │   ├── BriefPolicy.php                        # Izin lihat/ubah/kirim brief milik pelanggan sendiri
│   │   └── OrderPolicy.php                        # Izin lihat & checkout pesanan milik pelanggan sendiri
│   ├── Providers/
│   │   └── AppServiceProvider.php                 # Service provider utama aplikasi
│   ├── Services/                                  # Logika bisnis dikelompokkan per role + shared
│   │   ├── Admin/
│   │   │   ├── AreaCatalogService.php             # Buat zona, versi baru batas immutable, & arsip area
│   │   │   ├── OrderAreaRecommendationService.php # Susun draf kandidat area & kirim rekomendasi ke pelanggan
│   │   │   ├── OrderPropertyService.php           # Mulai pencarian, deduplikasi kandidat, & verifikasi kriteria wajib
│   │   │   ├── PackageCatalogService.php          # Update paket & komponen harga tanpa mengubah snapshot pesanan lama
│   │   │   └── PropertyCatalogService.php         # Kelola sumber data, unit fisik properti, & multi-listing
│   │   ├── Customer/
│   │   │   ├── AreaSelectionService.php           # Simpan pilihan maks 3 area pelanggan (lintas kota, cek tenggat)
│   │   │   ├── BriefService.php                   # Simpan draf & buat BriefVersion immutable (validasi Jabodetabek)
│   │   │   ├── OrderCheckoutService.php           # Buat Order + kunci OrderComponent snapshot + cek kapasitas pilot
│   │   │   └── PaymentInitiationService.php       # Inisiasi transaksi pembayaran pending & simpan checkout URL
│   │   ├── Partner/                               # Layanan mitra (penugasan, bobot, penerbitan laporan)
│   │   └── Shared/
│   │       ├── Payments/
│   │       │   ├── MidtransGateway.php            # Implementasi adapter Midtrans + verifikasi SHA-512
│   │       │   └── PaymentGatewayContract.php     # Kontrak interface payment gateway
│   │       ├── PaymentWebhookService.php          # Proses webhook idempoten, alokasi, SLA, & rekonsiliasi
│   │       ├── SpatialService.php                 # Jarak geodesik 500 m / 1 km, cek poligon GeoJSON, & peringatan POI kosong
│   │       └── WorkingHoursCalculator.php         # Kalkulator SLA jam kerja operasional WIB (skip akhir pekan & libur)
│   └── Support/
│       ├── PreviewData.php                        # Fixture data contoh sementara untuk tampilan UI
│       └── PreviewPageRenderer.php                # Helper bersama render view Blade sesuai role
├── bootstrap/
│   ├── app.php                                    # Bootstrap Laravel, alias middleware `role`, redirect auth/guest, & `usePublicPath`
│   └── providers.php                              # Registrasi service provider
├── config/
│   ├── app.php, auth.php, cache.php, ...          # Konfigurasi standar Laravel
│   ├── frontend.php                               # Katalog 44 definisi route halaman lintas role
│   ├── lokasiq.php                                # Aturan operasional (Jabodetabek, kapasitas pilot, batas SLA)
│   └── view.php                                   # Mengarahkan path Blade view ke `../frontend/resources/views`
├── database/
│   ├── factories/
│   │   ├── AreaFactory.php                        # Factory zona komersial terkurasi (+ state archived)
│   │   ├── AreaVersionFactory.php                 # Factory versi batas GeoJSON MultiPolygon zona
│   │   ├── BriefFactory.php                       # Factory draf brief pelanggan
│   │   ├── BriefVersionFactory.php                # Factory snapshot versi brief
│   │   ├── DataSourceFactory.php                  # Factory sumber listing/dataset
│   │   ├── OrderAreaFactory.php                   # Factory rekomendasi/pilihan area (+ state sent, selected)
│   │   ├── OrderComponentFactory.php              # Factory snapshot komponen pesanan
│   │   ├── OrderFactory.php                       # Factory pesanan (+ state activeInProgress)
│   │   ├── OrderPropertyFactory.php               # Factory kandidat properti per pesanan
│   │   ├── PackageComponentFactory.php            # Factory komponen katalog paket
│   │   ├── PackageFactory.php                     # Factory paket (+ state active, archived, withStandardComponents)
│   │   ├── PartnerProfileFactory.php              # Factory profil mitra (+ state paused)
│   │   ├── PaymentFactory.php                     # Factory transaksi pembayaran (+ state settled)
│   │   ├── PropertyFactory.php                    # Factory unit fisik properti bersama
│   │   ├── PropertyListingFactory.php             # Factory listing sumber (+ state shareableContact)
│   │   ├── PropertyVerificationFactory.php        # Factory bukti verifikasi append-only
│   │   └── UserFactory.php                        # Factory user (+ state customer, admin, partner, inactive)
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   ├── 2026_12_23_140350_add_role_and_status_to_users_table.php
│   │   ├── 2026_12_23_140351_create_partner_profiles_table.php
│   │   ├── 2026_12_23_140352_create_audit_events_table.php
│   │   ├── 2026_12_23_144628_create_packages_and_components_tables.php
│   │   ├── 2026_12_23_144629_create_briefs_and_versions_tables.php
│   │   ├── 2026_12_23_144630_create_orders_and_lifecycle_tables.php
│   │   ├── 2026_12_23_151447_create_payments_and_events_tables.php
│   │   ├── 2026_12_23_160001_create_areas_and_order_areas_tables.php
│   │   ├── 2026_12_23_160002_create_properties_sources_and_verifications_tables.php
│   │   ├── 2026_12_23_170001_create_analysis_and_reports_tables.php
│   │   ├── 2026_12_23_180001_create_communication_and_private_files_tables.php
│   │   └── 2026_12_23_190001_create_consultations_support_and_refunds_tables.php
│   └── seeders/
│       ├── AreaCatalogSeeder.php                  # Seeder idempoten 6 zona komersial terkurasi lintas Jabodetabek
│       ├── DataSourceSeeder.php                   # Seeder idempoten sumber data (OSM, BPS, Agen, Pemilik)
│       ├── DatabaseSeeder.php                     # Entry seeder utama (Identity, Package, DataSource, AreaCatalog)
│       ├── IdentitySeeder.php                     # Seeder idempoten 1 admin, 1 mitra (+ profil), 1 pelanggan
│       └── PackageSeeder.php                      # Seeder idempoten paket awal `coffee_starter_v1` (status Draft)
├── routes/
│   ├── console.php                                # Route perintah Artisan
│   ├── web.php                                    # Entry router yang memuat seluruh file `routes/roles/*.php`
│   └── roles/                                     # File route terpisah per role (102 route)
│       ├── public.php                             # Route halaman publik (/, /paket, /ketentuan, /privasi, /demo)
│       ├── auth.php                               # Route autentikasi (/masuk, /daftar, /keluar, /lupa-password, /reset-password)
│       ├── customer.php                           # Route pelanggan (brief, pesanan, bayar, area, laporan, chat, layanan)
│       ├── partner.php                            # Route mitra (tawaran, kriteria/skor, terbit laporan, catatan, konsultasi)
│       ├── admin.php                              # Route admin (mitra, paket, area, properti, verifikasi, penugasan, konsultasi, refund)
│       ├── shared.php                             # Route unduhan berkas privat berotorisasi (/berkas/{privateFile})
│       └── webhooks.php                           # Route webhook eksternal (/webhooks/midtrans, tanpa CSRF, verifikasi SHA-512)
├── storage/                                       # Log, compiled Blade views, dan penyimpanan privat
├── tests/
│   ├── Feature/
│   │   ├── AnalysisAndReportsModuleTest.php       # 4 uji end-to-end Tahap 5 (AC-06..08, AC-12..13, AC-22..23, AC-25..26, AC-33, AC-38, AC-42)
│   │   ├── AreasAndPropertiesModuleTest.php       # 6 uji end-to-end Tahap 4 (FR-04..09, FR-30..31, AC-01,02,04,05,36..39)
│   │   ├── CommunicationAndFilesModuleTest.php    # 2 uji end-to-end Tahap 6 (FR-22, FR-27, FR-31, AC-12, AC-24, AC-33, AC-38..39)
│   │   ├── ConsultationsSupportAndRefundsModuleTest.php # 4 uji end-to-end Tahap 7 (AC-10..11, AC-15..19, AC-27..32, AC-34, AC-39..41)
│   │   ├── CustomerReferenceLayoutTest.php        # Uji tampilan pelanggan & aturan akses fixture
│   │   ├── FrontendPreviewTest.php                # Uji render 44 halaman & keamanan rute dasar
│   │   ├── IdentityAuthTest.php                   # 10 uji end-to-end Tahap 1 (AC-21, FR-20, FR-27, rate limit, audit)
│   │   ├── OrdersModuleTest.php                   # 8 uji end-to-end Tahap 2 (AC-01, AC-20, AC-35, FR-01, FR-02, FR-18, FR-29)
│   │   └── PaymentsModuleTest.php                 # 6 uji end-to-end Tahap 3 (FR-03, AC-03, AC-42, SHA-512, SLA jam kerja)
│   ├── Unit/
│   │   └── ExampleTest.php
│   └── TestCase.php
├── artisan                                        # CLI Laravel
├── composer.json & composer.lock                  # Dependensi PHP terkunci
├── phpunit.xml                                    # Konfigurasi test (SQLite :memory:, mail/session array)
├── .env.example                                   # Template variabel lingkungan
└── AGENTS.md / CLAUDE.md                          # Konvensi coding Laravel, Pint, & PHPUnit
```

---

## 5. Visualisasi Flow MVC

### A. Alur Umum MVC (Request → Response)

```mermaid
flowchart TD
    Browser["Browser / Client"] --> PublicEntry["frontend/public/index.php"]
    PublicEntry --> Bootstrap["backend/bootstrap/app.php"]
    Bootstrap --> Router["routes/web.php -> routes/roles/*.php"]

    Router --> PublicRoute["routes/roles/public.php"]
    Router --> AuthRoute["routes/roles/auth.php"]
    Router --> RoleRoute["routes/roles/customer|partner|admin.php"]

    PublicRoute --> PublicCtrl["Controllers/Public/PublicPageController"]

    AuthRoute --> MWGuest{"Middleware: guest / auth"}
    MWGuest -->|"Sudah login (guest)"| HomeRedirect["Redirect ke homeRoute() sesuai role"]
    MWGuest -->|"Lolos"| AuthReq["Requests/Auth/* -> Controllers/Auth/*"]

    RoleRoute --> MWAuth{"Middleware: auth + role:*"}
    MWAuth -->|"Belum login"| LoginRedirect["Redirect 302 ke /masuk"]
    MWAuth -->|"Status inactive"| ForceLogout["Logout + Hapus Sesi -> /masuk"]
    MWAuth -->|"Role tidak cocok"| Forbidden["HTTP 403 Forbidden"]
    MWAuth -->|"Lolos"| RoleCtrl["Controllers/Customer | Partner | Admin"]

    AuthReq --> Models["Services + Models + DB Transaction"]
    RoleCtrl --> Models
    Models --> DB[("Database")]

    Models -->|"POST / PATCH"| ActionRedirect["Redirect 302 + Flash Status / Session"]
    RoleCtrl -->|"GET"| BladeView["View Blade (frontend/resources/views/{role}/...)"]
    PublicCtrl --> BladeView
    BladeView --> Browser
    ActionRedirect --> Browser
```

### B. Ringkasan Pemetaan Arah *Redirect* per Role

| Role | Beranda (`homeRoute()`) | Akses Diizinkan | Jika Akses Role Lain |
| --- | --- | --- | --- |
| `customer` | `/pelanggan` | `/pelanggan/*`, publik, `POST /keluar` | `403 Forbidden` |
| `partner` | `/mitra` | `/mitra/*`, publik, `POST /keluar` | `403 Forbidden` |
| `admin` | `/admin` | `/admin/*`, `POST/PATCH /admin/mitra*`, publik, `POST /keluar` | `403 Forbidden` |
| *Guest* | `/` | `/`, `/paket`, `/ketentuan`, `/privasi`, `/masuk`, `/daftar`, `/lupa-password`, `/reset-password*` | Redirect `302` ke `/masuk` |

---

## 6. Visualisasi ERD Database

### A. ERD Aktif Saat Ini (37/37 Tabel Bisnis PRD Sudah Dimigrasi — Tahap 1–7 Lengkap)

> Seluruh **37 tabel bisnis** pada spesifikasi PRD (6 modul lengkap: `Identity`, `Orders`, `Payments`, `Areas & Properties`, `Analysis & Reports`, `Communication & Files`, serta `Consultations, Support & Refunds`) sudah dimigrasi, memiliki Model Eloquent, layanan bisnis bertransaksi, serta pengujian otomatis di PHPUnit. Diagram arsitektur penuh 37 tabel tersedia di bagian B di bawah ini.

```mermaid
erDiagram
    users ||--o| partner_profiles : "memiliki profil mitra"
    users ||--o{ audit_events : "melakukan aksi"
    users ||--o{ sessions : "memiliki sesi"
    users ||--o{ briefs : "menyusun brief"
    briefs ||--o{ brief_versions : "mempunyai versi"
    briefs ||--o| orders : "menjadi pesanan"
    users ||--o{ orders : "membeli pesanan"
    brief_versions ||--o{ orders : "menjadi acuan"
    packages ||--|{ package_components : "merinci komponen"
    packages ||--o{ orders : "dipilih"
    orders ||--|{ order_components : "mengunci harga"
    package_components ||--o{ order_components : "disalin dari"
    order_components ||--o{ work_events : "mencatat kerja"
    users ||--o{ work_events : "melakukan kerja"
    orders ||--o{ order_changes : "mencatat perubahan"
    orders ||--o{ payments : "mencoba bayar"
    payments ||--o{ payment_events : "menerima webhook"
    areas ||--|{ area_versions : "mempunyai versi batas"
    orders ||--o{ order_areas : "menerima rekomendasi"
    area_versions ||--o{ order_areas : "menjadi acuan zona"
    properties ||--o{ property_listings : "diiklankan"
    data_sources ||--o{ property_listings : "menjadi sumber"
    orders ||--o{ order_properties : "meneliti kandidat"
    properties ||--o{ order_properties : "unit fisik"
    order_areas ||--o{ order_properties : "zona utama"
    order_properties ||--o{ property_verifications : "diverifikasi ulang"
    property_listings ||--o{ property_verifications : "dikonfirmasi melalui"

    users {
        bigint id PK
        string name
        string email UK
        string role "customer | admin | partner"
        string status "active | inactive"
        string phone
    }

    partner_profiles {
        bigint user_id PK,FK
        text bio
        json supported_concepts
        boolean accepting_offers
        tinyint max_active_orders
    }

    packages {
        bigint id PK
        string code UK
        string name
        string status "draft | active | archived"
    }

    package_components {
        bigint id PK
        bigint package_id FK
        string code
        bigint price_idr
    }

    briefs {
        bigint id PK
        bigint customer_id FK
        string title
        json draft_payload
    }

    brief_versions {
        bigint id PK
        bigint brief_id FK
        int version
        string concept "takeaway | dine_in"
        json requirements
        timestamp submitted_at
    }

    orders {
        bigint id PK
        string public_number UK
        bigint customer_id FK
        bigint brief_id FK,UK
        bigint initial_brief_version_id FK
        bigint current_brief_version_id FK
        bigint package_id FK
        bigint total_price_idr
        string status
        json terms_snapshot
        int analysis_input_revision
    }

    order_components {
        bigint id PK
        bigint order_id FK
        bigint package_component_id FK
        string code
        bigint price_idr
    }

    order_changes {
        bigint id PK
        bigint order_id FK
        bigint proposed_by FK
        bigint accepted_by FK
        bigint new_brief_version_id FK
        string change_type
        string status
    }

    work_events {
        bigint id PK
        bigint order_component_id FK
        bigint actor_id FK
        string event_type
        timestamp occurred_at
        timestamp recorded_at
    }

    payments {
        bigint id PK
        bigint order_id FK
        string provider
        string merchant_reference UK
        string provider_reference
        bigint amount_idr
        string status
        timestamp allocated_at
        timestamp reconciliation_flagged_at
    }

    payment_events {
        bigint id PK
        bigint payment_id FK
        string event_type
        string deduplication_key UK
        boolean signature_valid
        string processing_status
        timestamp received_at
    }

    audit_events {
        bigint id PK
        bigint order_id
        bigint actor_id FK
        string event_type
        string subject_type
        bigint subject_id
        timestamp recorded_at
    }

    areas {
        bigint id PK
        string code UK
        string name
        string city
        string status
    }

    area_versions {
        bigint id PK
        bigint area_id FK
        int version
        json boundary_geojson
        decimal centroid_lat
        decimal centroid_lng
    }

    order_areas {
        bigint id PK
        bigint order_id FK
        bigint area_version_id FK
        int recommendation_round
        string status
        timestamp sent_at
        timestamp selected_at
    }

    data_sources {
        bigint id PK
        string code UK
        string name
        string source_type
        string status
    }

    properties {
        bigint id PK
        string canonical_code UK
        string name
        string unit_reference
        decimal latitude
        decimal longitude
        string coordinate_precision
    }

    property_listings {
        bigint id PK
        bigint property_id FK
        bigint data_source_id FK
        string external_reference
        boolean contact_share_allowed
    }

    order_properties {
        bigint id PK
        bigint order_id FK
        bigint property_id FK
        bigint order_area_id FK
        string stage
    }

    property_verifications {
        bigint id PK
        bigint order_property_id FK
        bigint property_listing_id FK
        bigint verified_by FK
        string status
        bigint annual_rent_idr
        boolean mandatory_passed
        timestamp verified_at
    }
```

### B. Peta Arsitektur ERD Target Penuh (6 Modul / 37 Tabel Bisnis PRD)

Diagram berikut merangkum hubungan entitas inti lintas modul yang akan dibangun bertahap dari Tahap 2 sampai Tahap 7 (detail lengkap tiap kolom & constraint ada di [LokasiQ-PRD-v0.2.md bagian 10](../docs/LokasiQ-PRD-v0.2.md)):

```mermaid
erDiagram
    users ||--o| partner_profiles : "profil mitra"
    users ||--o{ briefs : "menyusun"
    briefs ||--o{ brief_versions : "berversi"
    briefs ||--o| orders : "menjadi pesanan"
    users ||--o{ orders : "membeli"

    packages ||--|{ package_components : "merinci harga"
    packages ||--o{ orders : "dipilih"
    orders ||--|{ order_components : "mengunci harga"
    order_components ||--o{ work_events : "log kerja"
    orders ||--o{ payments : "pembayaran"
    payments ||--o{ payment_events : "webhook"
    payments ||--o{ refunds : "sumber refund"
    refunds ||--|{ refund_items : "alokasi komponen"

    areas ||--|{ area_versions : "batas zona"
    orders ||--o{ order_areas : "pilihan area"
    area_versions ||--o{ order_areas : "acuan zona"
    properties ||--o{ property_listings : "iklan sumber"
    data_sources ||--o{ property_listings : "sumber data"
    orders ||--o{ order_properties : "kandidat properti"
    properties ||--o{ order_properties : "unit fisik"
    order_properties ||--o{ property_verifications : "verifikasi ulang"

    orders ||--o{ partner_offers : "tawaran tugas"
    partner_offers ||--o| partner_assignments : "penugasan aktif"
    partner_assignments ||--o{ analyses : "mengerjakan"
    analyses ||--|{ analysis_criteria : "bobot 100 persen"
    analyses ||--o{ candidate_assessments : "penilaian"
    analyses ||--o| reports : "terbit immutable"
    reports ||--|{ report_properties : "properti laporan"

    orders ||--o| consultations : "hak 30 menit"
    consultations ||--o{ consultation_appointments : "jadwal sesi"
    orders ||--o{ support_requests : "koreksi dan refund"
    orders ||--o| replacement_searches : "1x pengganti 7 hari"

    orders ||--o{ conversations : "2 kanal terpisah"
    conversations ||--o{ messages : "pesan"
    orders ||--o{ private_files : "berkas privat"
    orders o|--o{ audit_events : "jejak audit"
```
