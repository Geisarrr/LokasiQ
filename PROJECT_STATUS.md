# LokasiQ — status pekerjaan

Diperbarui 26 Oktober 2026.

Status frontend terbaru:

- Desain final v1.0 adalah `DESIGN.md`: Roundor/Poppins, espresso–krem, Warm Liquid Glass. Baseline dan aset tersimpan di `design/approved/2026-10-26-liquid-glass-roundor/`. Gradasi bergerak berada dalam eksperimen terpisah dan bukan default frontend.
- Implementasi frontend lokal berada di `frontend/` (Laravel 13, Blade, CSS dan JavaScript modular). View dan JavaScript memakai struktur role → halaman: `public`, `customer`, `partner`, `admin`; komponen dan utilitas umum dipisahkan.
- Tersedia 44 route UI: 8 publik/akun, 18 pelanggan, 12 admin, dan 6 mitra. Demo pelanggan/mitra/admin ada di `/demo`, hanya aktif pada environment local/testing dengan `FRONTEND_PREVIEW=true`.
- Layout pelanggan direvisi mengikuti 13 tampilan dari `Untitled (1).zip`: katalog koridor, kartu pesanan, audit teknis, peta terbuka/terkunci, komparasi, pilihan ruko, garansi/refund, pengganti, kalender, ruang sesi, contoh notulensi, dan thread. Lima halaman lanjutan baru tetap berada pada struktur role → halaman. Desain final Roundor/Poppins dan Warm Liquid Glass dipertahankan; isi referensi disesuaikan ke fixture dan aturan PRD.
- Interaksi contoh mencakup wizard/draf, filter, tab, konfirmasi area, pesan dengan kanal terpisah, penerimaan/penolakan tawaran, editor bobot 100%, review laporan, usulan jadwal, permintaan layanan, profil, tema, dan persetujuan refund sebagai simulasi.
- Animasi halus dan elegan diterapkan lintas role melalui `resources/js/shared/motion.js` dan `resources/css/shared/motion.css`: tombol naik 2 px/skala 1,015 dengan sorotan mengikuti pointer, kartu interaktif naik 4 px, feedback tekan, masuknya tab/filter/dialog/toast, serta reveal section saat scroll. Efek menghormati reduced motion, fokus keyboard, cetak, dan perangkat tanpa hover. Pemeriksaan browser memverifikasi hover aktif vs tombol nonaktif, posisi kontrol password/dialog, transisi tab, reveal, dan navigasi mobile; hasil ada di `work/frontend-qa/elegant-motion-checks.json`.
- Kedua beranda (`/` dan `/pelanggan`) mendapat adaptasi navbar/animasi dari referensi BEM FILKOM: menu kaca fixed, logo/aksi menyisih ketika scroll, menu yang diperlebar (hingga 720/780 px; teks 13 px), dropdown mobile, intro bertahap, parallax tipis, dan reveal kartu. Elemen/aset LokasiQ dipertahankan. Pemeriksaan responsif mencakup 390/768/980/1024 px untuk keduanya, tanpa overflow halaman atau tabrakan menu dengan aksi; Escape/fokus, anchor section, popup foto, serta tautan pesanan juga diperiksa.
- Data contoh tersimpan dalam browser; autentikasi, gateway pembayaran/refund, email, data bisnis dan otorisasi produksi belum diimplementasikan. Harga publik tetap belum ditetapkan dan checkout diblokir.
- Jalankan `npm run frontend:build`, lalu `npm run frontend:dev` dari root. Pratinjau lokal: `http://127.0.0.1:8790`. Skrip dan batas implementasi dijelaskan dalam `frontend/README.md`.
- Verifikasi 26 Oktober: suite 13 tes lulus (275 assertion); 55 modul JavaScript lolos pemeriksaan sintaks. Pemeriksaan browser pelanggan mencakup 13 tampilan pada lebar 390 px tanpa overflow halaman/gambar rusak, filter pesanan, penyimpanan pilihan ruko, usulan konsultasi, dan pengajuan peninjauan layanan. Pemeriksaan sebelumnya mencakup landing, login/registrasi, editor bobot mitra, serta navigasi mobile admin/mitra. Tangkapan layar dan hasil pemeriksaan mobile tersimpan di `work/frontend-qa/`.

Catatan Figma di bawah adalah riwayat 25 Oktober; bukan bukti seluruh canvas sudah dimigrasikan ke desain final Roundor.


Status terbaru:

- File Figma pengguna sudah diperbarui langsung: [mulai review](https://www.figma.com/design/C3E9YvfYuzu6jWR4feK4fQ/Untitled?node-id=31-1044). Tersedia 22 tampilan admin, 12 tampilan mitra website, 102 dialog desktop, serta adaptasi 390/768 px dan tautan prototype. Pemeriksaan native struktur/render selesai; mode Present belum diuji sesuai pilihan pengguna. Lihat `docs/LokasiQ-Figma-Progress-2026-10-25.md`. Catatan paket lokal di bawah adalah hasil tahap sebelumnya, bukan status koneksi Figma saat ini.

- Satu master prompt Stitch siap tempel: `docs/LokasiQ-Stitch-Master-Prompt.md` dan `.txt` identik, 35 halaman lengkap dalam satu brief, espresso–krem/Playfair Display/Poppins dan adaptasi Taste. Sudah diperiksa 35 halaman utama, 32 alur alternatif dengan layar lanjutan lintas role, serta pemetaan 42 AC; belum dijalankan di Stitch.

- Pengguna memilih review dalam file Figma baru, semua role, mengikuti ZIP espresso–krem dengan Playfair Display/Poppins.
- PRD aktif tetap `docs/LokasiQ-PRD-v0.2.md`, revisi internal 0.6. Design system aktif `docs/design-system.md` v0.2. Tidak mengubah aturan bisnis atau stack produksi Laravel.
- Paket desain: `design/figma-lokasiq/`; 69 frame termasuk 35 halaman utama, master komponen, font asli/lisensi, SVG, PNG pratinjau dan pengimpor Figma. Landing/login/registrasi/lupa/reset password mengikuti adaptasi Taste; detail di `DESIGN-REVIEW.md`.
- Pemeriksaan 73 pasangan warna solid lulus; teks/lebar frame/tujuan tautan diperiksa; pengimpor diuji dengan model API. Belum dieksekusi langsung di Figma dan belum menjadi berkas `.fig` yang diekspor Figma. Tidak ada deployment atau migrasi backend pada pekerjaan ini.
- Source React starter di `app/` tetap tidak berubah. Paket ini adalah desain UI, bukan implementasi layanan berbayar.

Riwayat sampai 19 Oktober 2026 (pilihan visual lama di bawah telah digantikan):

- PRD aktif: [LokasiQ-PRD-v0.2.md](docs/LokasiQ-PRD-v0.2.md). Isi mencakup tech stack, flow, dan ERD terbaru.
- Riwayat PRD: [versi 0.1](docs/LokasiQ-PRD-v0.1.md).
- Sesuai permintaan pengguna, pembaruan berikutnya dilakukan langsung pada file PRD aktif; jangan membuat salinan file versi baru kecuali diminta.
- Catatan discovery: [lokasiq-prd-discovery.md](docs/lokasiq-prd-discovery.md).
- Revisi internal PRD terbaru: 0.5; total 49 jawaban discovery, 24 use case, 31 kebutuhan fungsional, dan 42 skenario penerimaan. ERD bagian 10 berisi enam diagram Mermaid dan 37 tabel bisnis beserta relasi, kamus data, indeks dan aturan transaksi. Penambahan ini masih dokumentasi, bukan implementasi fitur.
- Paket Stitch direvisi 19 Oktober 2026 di docs/LokasiQ-Stitch-Prompts.md: 18 prompt (0 konteks sistem, 1–15 UI per role/use case, 16 halaman publik, 17 audit). Seluruh 24 UC dan 42 AC dipetakan; visual mengikuti design system Charoe/Poppins, Light/Dark dan glassmorphism classy. Belum dijalankan di Stitch.
- Prompt Figma Make terbaru: docs/LokasiQ-Figma-Make-Master-Prompt.md, satu prompt utuh untuk 35 halaman (8 publik/akses akun, 9 pelanggan, 12 admin, 6 mitra), konteks/aturan PRD, design system Light/Dark Charoe/Poppins, glassmorphism, 24 UC, dan 42 AC. Dua skill lampiran pengguna (glassmorphism, web-design-engineer) disertakan lengkap dengan aturan adaptasi agar tidak mengganti identitas/flow LokasiQ. Paket tujuh prompt sebelumnya di docs/LokasiQ-Figma-Make-Prompts.md ditandai arsip. Belum dijalankan di Figma Make; tidak mengubah PRD atau stack produksi.
- Design system v0.1: docs/design-system.md, 10 bagian; gaya classy, Charoe Heritage Type untuk headline, Poppins untuk UI, simbol lokasi + wordmark dan tema terang/gelap. Ada 27 token warna semantik dual-theme serta pasangan status; 104 pemeriksaan kontras warna solid lulus. Font/artwork belum tersedia dan visual belum dirender; ini spesifikasi, bukan implementasi. Menjadi acuan visual terbaru di atas prompt lama; flow tetap dibahas terpisah.
- DESIGN.md di root proyek adalah dokumen distribusi untuk unggah/paste ke Stitch, mengikuti struktur format DESIGN.md dengan delapan section dan YAML tokens. Berisi 79 warna (anchor, pasangan tema/status dan glass), 11 gaya teks, 60 definisi komponen/varian, konteks 35 halaman, serta kedua skill pengguna lengkap dengan adaptasi untuk LokasiQ. Pemeriksaan lokal: YAML valid, 222 referensi token terhubung, 27 pasangan semantik dan lima palet status sesuai fondasi, 58 pasangan teks/surface solid komponen melewati 4.5:1. Bukan pemeriksaan komposit foto/glass, render UI, CLI resmi atau uji impor Stitch. Generator tersedia di work/build_stitch_design_md.py dan narasi di work/design-md-body.md; nilai warna diturunkan dari docs/design-system.md. PRD dan fondasi tetap acuan; aset font/logo masih pending.
- Rekomendasi stack dalam PRD: Laravel/PHP, Blade + Livewire, Filament, PostgreSQL + PostGIS, dan Leaflet; rencana hosting memakai runtime PHP. Migrasi kode belum dilakukan.
- Kode aplikasi berada pada folder utama proyek. Ini masih kerangka Vinext/React; fitur MVP LokasiQ belum diimplementasikan atau diuji. README.md masih merupakan petunjuk starter.
- Dependency telah diunduh; node_modules dan state alat lokal ikut dipindahkan.
- Skrip contoh data berada pada tools/fetch_lokasiq_data.py dan menggunakan root proyek relatif terhadap file. Snapshot data dan aset Leaflet belum berhasil diunduh; folder public/data dan public/vendor masih kosong.
- Identitas Sites yang sudah dibuat dipertahankan dalam .openai/hosting.json. Aplikasi belum dipublikasikan.
- Harga, mitra, sumber listing, dan metode skor rinci masih perlu disiapkan sebelum penjualan; lihat PRD.

Struktur:

```text
lokasiQ/
  docs/                 PRD dan catatan discovery
  tools/                skrip pendukung
  app/                  kerangka aplikasi
  components/           komponen starter
  db/                   kerangka database
  public/               aset
  .openai/hosting.json   identitas Sites
  PROJECT_STATUS.md      status dan panduan hasil kerja
```
