---
version: "alpha"
name: "LokasiQ"
description: "Classy location-research web service with espresso, cream, caramel, Playfair Display/Poppins, accessible Light/Dark themes and restrained glassmorphism."
colors:
  primary: "#231815"
  secondary: "#A67C52"
  neutral: "#F7F4EF"
  light-bg-canvas: "#F7F4EF"
  dark-bg-canvas: "#19120F"
  light-bg-surface: "#FFFFFF"
  dark-bg-surface: "#231815"
  light-bg-subtle: "#F1EBE3"
  dark-bg-subtle: "#36241C"
  light-bg-raised: "#FFFFFF"
  dark-bg-raised: "#4A3528"
  light-bg-hover: "#EFE7DB"
  dark-bg-hover: "#49362B"
  light-bg-selected: "#F3E5D6"
  dark-bg-selected: "#5A412D"
  light-text-primary: "#231815"
  dark-text-primary: "#F7F4EF"
  light-text-secondary: "#665449"
  dark-text-secondary: "#DFD7CB"
  light-text-muted: "#715E52"
  dark-text-muted: "#C5B3A6"
  light-text-link: "#795332"
  dark-text-link: "#DFD7CB"
  light-border-subtle: "#DFD7CB"
  dark-border-subtle: "#634C3E"
  light-border-control: "#8F7B6C"
  dark-border-control: "#A68F7A"
  light-action-primary-bg: "#231815"
  dark-action-primary-bg: "#DFD7CB"
  light-action-primary-hover: "#36241C"
  dark-action-primary-hover: "#EFE7DB"
  light-action-primary-pressed: "#4A3528"
  dark-action-primary-pressed: "#CDBEAD"
  light-action-primary-fg: "#FFFFFF"
  dark-action-primary-fg: "#231815"
  light-action-danger-bg: "#8C2D2B"
  dark-action-danger-bg: "#F3B0AA"
  light-action-danger-hover: "#772422"
  dark-action-danger-hover: "#F6C5BF"
  light-action-danger-pressed: "#641D1C"
  dark-action-danger-pressed: "#E99B94"
  light-action-danger-fg: "#FFFFFF"
  dark-action-danger-fg: "#4B2623"
  light-focus-ring: "#795332"
  dark-focus-ring: "#DFD7CB"
  light-sidebar-bg: "#231815"
  dark-sidebar-bg: "#231815"
  light-sidebar-fg: "#F7F4EF"
  dark-sidebar-fg: "#F7F4EF"
  light-sidebar-muted: "#C5B3A6"
  dark-sidebar-muted: "#C5B3A6"
  light-sidebar-hover: "#36241C"
  dark-sidebar-hover: "#36241C"
  light-sidebar-active-bg: "#DFD7CB"
  dark-sidebar-active-bg: "#DFD7CB"
  light-sidebar-active-fg: "#231815"
  dark-sidebar-active-fg: "#231815"
  light-status-success-fg: "#2D5A3F"
  light-status-success-bg: "#EAF1EB"
  dark-status-success-fg: "#A9D7B6"
  dark-status-success-bg: "#203B2A"
  light-status-warning-fg: "#885014"
  light-status-warning-bg: "#FFF1DA"
  dark-status-warning-fg: "#F1C98A"
  dark-status-warning-bg: "#49341E"
  light-status-danger-fg: "#8C2D2B"
  light-status-danger-bg: "#FAECE8"
  dark-status-danger-fg: "#F3B0AA"
  dark-status-danger-bg: "#4B2623"
  light-status-info-fg: "#3A5A6D"
  light-status-info-bg: "#EBF1F4"
  dark-status-info-fg: "#B7D3E1"
  dark-status-info-bg: "#243741"
  light-status-neutral-fg: "#665449"
  light-status-neutral-bg: "#F1EBE3"
  dark-status-neutral-fg: "#DFD7CB"
  dark-status-neutral-bg: "#49362B"
  glass-light: "rgba(255,255,255,0.92)"
  glass-dark: "rgba(35,24,21,0.92)"
typography:
  page-title:
    fontFamily: "Playfair Display"
    fontSize: "32px"
    fontWeight: 600
    lineHeight: "40px"
    letterSpacing: "0em"
  page-title-mobile:
    fontFamily: "Playfair Display"
    fontSize: "28px"
    fontWeight: 600
    lineHeight: "36px"
    letterSpacing: "0em"
  section-title:
    fontFamily: "Playfair Display"
    fontSize: "24px"
    fontWeight: 600
    lineHeight: "32px"
    letterSpacing: "0em"
  panel-title:
    fontFamily: "Poppins"
    fontSize: "18px"
    fontWeight: 600
    lineHeight: "28px"
    letterSpacing: "0em"
  body:
    fontFamily: "Poppins"
    fontSize: "16px"
    fontWeight: 400
    lineHeight: "24px"
    letterSpacing: "0em"
  body-sm:
    fontFamily: "Poppins"
    fontSize: "14px"
    fontWeight: 400
    lineHeight: "22px"
    letterSpacing: "0em"
  label:
    fontFamily: "Poppins"
    fontSize: "14px"
    fontWeight: 500
    lineHeight: "20px"
    letterSpacing: "0em"
  caption:
    fontFamily: "Poppins"
    fontSize: "12px"
    fontWeight: 400
    lineHeight: "18px"
    letterSpacing: "0em"
  badge-label:
    fontFamily: "Poppins"
    fontSize: "12px"
    fontWeight: 500
    lineHeight: "18px"
    letterSpacing: "0em"
  metric:
    fontFamily: "Poppins"
    fontSize: "28px"
    fontWeight: 600
    lineHeight: "36px"
    letterSpacing: "0em"
  metric-mobile:
    fontFamily: "Poppins"
    fontSize: "24px"
    fontWeight: 600
    lineHeight: "32px"
    letterSpacing: "0em"
spacing:
  space-4: "4px"
  space-8: "8px"
  space-12: "12px"
  space-16: "16px"
  space-20: "20px"
  space-24: "24px"
  space-32: "32px"
  space-40: "40px"
  space-48: "48px"
rounded:
  sm: "6px"
  control: "12px"
  card: "16px"
  overlay: "24px"
  pill: "999px"
components:
  button-primary-light:
    backgroundColor: "{colors.light-action-primary-bg}"
    textColor: "{colors.light-action-primary-fg}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    height: "44px"
  button-danger-light:
    backgroundColor: "{colors.light-action-danger-bg}"
    textColor: "{colors.light-action-danger-fg}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    height: "44px"
  button-primary-hover-light:
    backgroundColor: "{colors.light-action-primary-hover}"
    textColor: "{colors.light-action-primary-fg}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    height: "44px"
  button-danger-hover-light:
    backgroundColor: "{colors.light-action-danger-hover}"
    textColor: "{colors.light-action-danger-fg}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    height: "44px"
  button-primary-pressed-light:
    backgroundColor: "{colors.light-action-primary-pressed}"
    textColor: "{colors.light-action-primary-fg}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    height: "44px"
  button-danger-pressed-light:
    backgroundColor: "{colors.light-action-danger-pressed}"
    textColor: "{colors.light-action-danger-fg}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    height: "44px"
  button-secondary-light:
    backgroundColor: "{colors.light-bg-surface}"
    textColor: "{colors.light-text-primary}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    height: "44px"
  button-secondary-hover-light:
    backgroundColor: "{colors.light-bg-hover}"
    textColor: "{colors.light-text-primary}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    height: "44px"
  button-disabled-light:
    backgroundColor: "{colors.light-bg-subtle}"
    textColor: "{colors.light-text-muted}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    height: "44px"
  input-light:
    backgroundColor: "{colors.light-bg-surface}"
    textColor: "{colors.light-text-primary}"
    typography: "{typography.body}"
    rounded: "{rounded.control}"
    height: "44px"
  input-caption-light:
    backgroundColor: "{colors.light-bg-surface}"
    textColor: "{colors.light-text-muted}"
    typography: "{typography.caption}"
  page-light:
    backgroundColor: "{colors.light-bg-canvas}"
    textColor: "{colors.light-text-primary}"
    typography: "{typography.body}"
    padding: "32px"
  card-light:
    backgroundColor: "{colors.light-bg-surface}"
    textColor: "{colors.light-text-primary}"
    typography: "{typography.body}"
    rounded: "{rounded.card}"
    padding: "24px"
  card-secondary-light:
    backgroundColor: "{colors.light-bg-surface}"
    textColor: "{colors.light-text-secondary}"
    typography: "{typography.body-sm}"
    rounded: "{rounded.card}"
    padding: "24px"
  area-selected-light:
    backgroundColor: "{colors.light-bg-selected}"
    textColor: "{colors.light-text-primary}"
    typography: "{typography.body}"
    rounded: "{rounded.card}"
    padding: "24px"
  dialog-light:
    backgroundColor: "{colors.light-bg-raised}"
    textColor: "{colors.light-text-primary}"
    typography: "{typography.body}"
    rounded: "{rounded.overlay}"
    padding: "24px"
  table-header-light:
    backgroundColor: "{colors.light-bg-subtle}"
    textColor: "{colors.light-text-primary}"
    typography: "{typography.label}"
    padding: "16px"
    height: "48px"
  table-row-light:
    backgroundColor: "{colors.light-bg-surface}"
    textColor: "{colors.light-text-primary}"
    typography: "{typography.body-sm}"
    padding: "16px"
    height: "56px"
  table-row-hover-light:
    backgroundColor: "{colors.light-bg-hover}"
    textColor: "{colors.light-text-primary}"
    typography: "{typography.body-sm}"
    padding: "16px"
    height: "56px"
  sidebar-light:
    backgroundColor: "{colors.light-sidebar-bg}"
    textColor: "{colors.light-sidebar-fg}"
    typography: "{typography.label}"
    width: "240px"
    padding: "16px"
  sidebar-caption-light:
    backgroundColor: "{colors.light-sidebar-bg}"
    textColor: "{colors.light-sidebar-muted}"
    typography: "{typography.caption}"
  sidebar-item-hover-light:
    backgroundColor: "{colors.light-sidebar-hover}"
    textColor: "{colors.light-sidebar-fg}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    height: "44px"
  sidebar-item-active-light:
    backgroundColor: "{colors.light-sidebar-active-bg}"
    textColor: "{colors.light-sidebar-active-fg}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    height: "44px"
  link-light:
    backgroundColor: "{colors.light-bg-surface}"
    textColor: "{colors.light-text-link}"
    typography: "{typography.body-sm}"
  badge-success-light:
    backgroundColor: "{colors.light-status-success-bg}"
    textColor: "{colors.light-status-success-fg}"
    typography: "{typography.badge-label}"
    rounded: "{rounded.pill}"
    height: "24px"
  badge-warning-light:
    backgroundColor: "{colors.light-status-warning-bg}"
    textColor: "{colors.light-status-warning-fg}"
    typography: "{typography.badge-label}"
    rounded: "{rounded.pill}"
    height: "24px"
  badge-danger-light:
    backgroundColor: "{colors.light-status-danger-bg}"
    textColor: "{colors.light-status-danger-fg}"
    typography: "{typography.badge-label}"
    rounded: "{rounded.pill}"
    height: "24px"
  badge-info-light:
    backgroundColor: "{colors.light-status-info-bg}"
    textColor: "{colors.light-status-info-fg}"
    typography: "{typography.badge-label}"
    rounded: "{rounded.pill}"
    height: "24px"
  badge-neutral-light:
    backgroundColor: "{colors.light-status-neutral-bg}"
    textColor: "{colors.light-status-neutral-fg}"
    typography: "{typography.badge-label}"
    rounded: "{rounded.pill}"
    height: "24px"
  glass-nav-light:
    backgroundColor: "{colors.glass-light}"
    textColor: "{colors.light-text-primary}"
    typography: "{typography.label}"
    height: "64px"
    padding: "16px"
  button-primary-dark:
    backgroundColor: "{colors.dark-action-primary-bg}"
    textColor: "{colors.dark-action-primary-fg}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    height: "44px"
  button-danger-dark:
    backgroundColor: "{colors.dark-action-danger-bg}"
    textColor: "{colors.dark-action-danger-fg}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    height: "44px"
  button-primary-hover-dark:
    backgroundColor: "{colors.dark-action-primary-hover}"
    textColor: "{colors.dark-action-primary-fg}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    height: "44px"
  button-danger-hover-dark:
    backgroundColor: "{colors.dark-action-danger-hover}"
    textColor: "{colors.dark-action-danger-fg}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    height: "44px"
  button-primary-pressed-dark:
    backgroundColor: "{colors.dark-action-primary-pressed}"
    textColor: "{colors.dark-action-primary-fg}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    height: "44px"
  button-danger-pressed-dark:
    backgroundColor: "{colors.dark-action-danger-pressed}"
    textColor: "{colors.dark-action-danger-fg}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    height: "44px"
  button-secondary-dark:
    backgroundColor: "{colors.dark-bg-surface}"
    textColor: "{colors.dark-text-primary}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    height: "44px"
  button-secondary-hover-dark:
    backgroundColor: "{colors.dark-bg-hover}"
    textColor: "{colors.dark-text-primary}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    height: "44px"
  button-disabled-dark:
    backgroundColor: "{colors.dark-bg-subtle}"
    textColor: "{colors.dark-text-muted}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    height: "44px"
  input-dark:
    backgroundColor: "{colors.dark-bg-surface}"
    textColor: "{colors.dark-text-primary}"
    typography: "{typography.body}"
    rounded: "{rounded.control}"
    height: "44px"
  input-caption-dark:
    backgroundColor: "{colors.dark-bg-surface}"
    textColor: "{colors.dark-text-muted}"
    typography: "{typography.caption}"
  page-dark:
    backgroundColor: "{colors.dark-bg-canvas}"
    textColor: "{colors.dark-text-primary}"
    typography: "{typography.body}"
    padding: "32px"
  card-dark:
    backgroundColor: "{colors.dark-bg-surface}"
    textColor: "{colors.dark-text-primary}"
    typography: "{typography.body}"
    rounded: "{rounded.card}"
    padding: "24px"
  card-secondary-dark:
    backgroundColor: "{colors.dark-bg-surface}"
    textColor: "{colors.dark-text-secondary}"
    typography: "{typography.body-sm}"
    rounded: "{rounded.card}"
    padding: "24px"
  area-selected-dark:
    backgroundColor: "{colors.dark-bg-selected}"
    textColor: "{colors.dark-text-primary}"
    typography: "{typography.body}"
    rounded: "{rounded.card}"
    padding: "24px"
  dialog-dark:
    backgroundColor: "{colors.dark-bg-raised}"
    textColor: "{colors.dark-text-primary}"
    typography: "{typography.body}"
    rounded: "{rounded.overlay}"
    padding: "24px"
  table-header-dark:
    backgroundColor: "{colors.dark-bg-subtle}"
    textColor: "{colors.dark-text-primary}"
    typography: "{typography.label}"
    padding: "16px"
    height: "48px"
  table-row-dark:
    backgroundColor: "{colors.dark-bg-surface}"
    textColor: "{colors.dark-text-primary}"
    typography: "{typography.body-sm}"
    padding: "16px"
    height: "56px"
  table-row-hover-dark:
    backgroundColor: "{colors.dark-bg-hover}"
    textColor: "{colors.dark-text-primary}"
    typography: "{typography.body-sm}"
    padding: "16px"
    height: "56px"
  sidebar-dark:
    backgroundColor: "{colors.dark-sidebar-bg}"
    textColor: "{colors.dark-sidebar-fg}"
    typography: "{typography.label}"
    width: "240px"
    padding: "16px"
  sidebar-caption-dark:
    backgroundColor: "{colors.dark-sidebar-bg}"
    textColor: "{colors.dark-sidebar-muted}"
    typography: "{typography.caption}"
  sidebar-item-hover-dark:
    backgroundColor: "{colors.dark-sidebar-hover}"
    textColor: "{colors.dark-sidebar-fg}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    height: "44px"
  sidebar-item-active-dark:
    backgroundColor: "{colors.dark-sidebar-active-bg}"
    textColor: "{colors.dark-sidebar-active-fg}"
    typography: "{typography.label}"
    rounded: "{rounded.control}"
    height: "44px"
  link-dark:
    backgroundColor: "{colors.dark-bg-surface}"
    textColor: "{colors.dark-text-link}"
    typography: "{typography.body-sm}"
  badge-success-dark:
    backgroundColor: "{colors.dark-status-success-bg}"
    textColor: "{colors.dark-status-success-fg}"
    typography: "{typography.badge-label}"
    rounded: "{rounded.pill}"
    height: "24px"
  badge-warning-dark:
    backgroundColor: "{colors.dark-status-warning-bg}"
    textColor: "{colors.dark-status-warning-fg}"
    typography: "{typography.badge-label}"
    rounded: "{rounded.pill}"
    height: "24px"
  badge-danger-dark:
    backgroundColor: "{colors.dark-status-danger-bg}"
    textColor: "{colors.dark-status-danger-fg}"
    typography: "{typography.badge-label}"
    rounded: "{rounded.pill}"
    height: "24px"
  badge-info-dark:
    backgroundColor: "{colors.dark-status-info-bg}"
    textColor: "{colors.dark-status-info-fg}"
    typography: "{typography.badge-label}"
    rounded: "{rounded.pill}"
    height: "24px"
  badge-neutral-dark:
    backgroundColor: "{colors.dark-status-neutral-bg}"
    textColor: "{colors.dark-status-neutral-fg}"
    typography: "{typography.badge-label}"
    rounded: "{rounded.pill}"
    height: "24px"
  glass-nav-dark:
    backgroundColor: "{colors.glass-dark}"
    textColor: "{colors.dark-text-primary}"
    typography: "{typography.label}"
    height: "64px"
    padding: "16px"
---

# LokasiQ — DESIGN.md

## Overview

### Identitas, tujuan, dan suasana

LokasiQ membantu calon pemilik coffee shop pertama memahami area dan membandingkan properti sewa di Jabodetabek. Produk menggabungkan data spasial, zona komersial terkurasi, verifikasi jarak jauh, analisis mitra, laporan, dan konsultasi. Mendukung takeaway dan dine-in, satu konsep per pesanan.

**Maksud desain:** antarmuka berkelas yang memberi semangat memulai usaha melalui informasi yang tenang, jelas, dan dapat ditindaklanjuti. Headline berkarakter, isi yang mudah dibaca, ritme ruang yang teratur, garis tipis, aksen beige yang hemat, dan lapisan kaca yang lembut menjadi identitas bersama.

Kesan classy berasal dari komposisi dan ketelitian, bukan ornamen mewah, teks tipis, atau transparansi berlebihan. Foto coffee shop menggambarkan konteks pada landing page; peta, perbandingan, form, dan bukti menjadi inti visual aplikasi setelah login. Layanan menjual bantuan riset dan pemahaman pilihan, bukan reservasi properti atau jaminan keberhasilan usaha.

**Acuan:** PRD aktif revisi 0.6; design system LokasiQ v0.2; pembahasan 35 halaman; skill `glassmorphism` dan `web-design-engineer` yang dilampirkan pengguna. **Revisi dokumen:** 0.2, 24 Oktober 2026. Nilai YAML `version: alpha` di awal file merujuk versi format DESIGN.md, bukan versi produk.

Dokumen ini adalah spesifikasi tampilan dan perilaku komponen, bukan bukti bahwa layar, aset, aksesibilitas, atau backend sudah dibuat dan diuji. Font asli Playfair Display/Poppins dan lisensi tersedia dalam paket Figma; artwork logo final masih perlu disediakan. PRD tetap mengatur hak, biaya, serta kewenangan role; dokumen ini tidak menetapkan harga atau kebijakan baru.

### Cakupan halaman dan perbedaan konteks

| Konteks | Jumlah | Halaman utama |
| --- | ---: | --- |
| Publik dan akses akun | 8 | Landing, detail paket, daftar pelanggan, login, lupa password, reset password, ketentuan layanan/refund, privasi. |
| Pelanggan | 9 | Dashboard, pesanan saya, buat/edit brief, checkout, status pembayaran, detail pesanan, laporan/perbandingan, detail konsultasi, profil/pengaturan. |
| Admin | 12 | Dashboard operasional, manajemen pesanan, workspace pesanan, area, properti, mitra, paket, pembayaran/refund, konsultasi, permintaan layanan, pengaturan operasional, profil. |
| Mitra | 6 | Dashboard, tawaran, pesanan ditugaskan, workspace analisis, konsultasi, profil/ketersediaan. |

Total **35 halaman utama**; tab, step wizard, modal, drawer, dan state bukan halaman tambahan. Ini konteks desain bersama, bukan instruksi untuk menghasilkan seluruh aplikasi hanya dari unggahan file ini. Prompt tugas menentukan layar yang sedang dibuat.

- **Publik:** narasi ringkas, foto hero yang terkendali, preview hasil, CTA akun, penjelasan batas layanan. Navbar publik dan footer.
- **Akses akun:** form solid yang fokus, identitas singkat, validasi dan pemulihan jelas; tidak menggunakan hero pemasaran besar.
- **Pelanggan setelah login:** menuntun tindakan berikutnya; dashboard berbasis pesanan/tenggat, wizard dan laporan. Bukan halaman promosi.
- **Admin:** antrean, bukti, verifikasi, data tabel, koordinasi, persetujuan refund. Density lebih padat tanpa mengecilkan target sentuh.
- **Mitra:** review bukti, bobot, analisis, validasi, penerbitan, konsultasi. Tidak menampilkan pembayaran paket atau percakapan pelanggan–admin.

### Aturan produk yang memengaruhi desain

1. Login sebelum brief. Satu akun satu role. Daftar publik hanya pelanggan; mitra diundang admin. Produk tidak mempunyai role switch untuk pelanggan.
2. Alur: akun → brief → pembayaran sah → admin mengirim area yang ditinjau → pelanggan memilih → riset/verifikasi → review dan publikasi mitra → konsultasi. Kandidat area internal dan laporan draf tidak terlihat pelanggan.
3. Paket memuat maksimal 3 properti **total**, minimum 2 unit fisik berbeda terverifikasi yang memenuhi semua kriteria wajib, laporan web/PDF, serta konsultasi 30 menit. Banyak iklan unit sama tidak menggandakan properti.
4. Harga jasa belum ditetapkan. Tulis **Belum ditetapkan**, bukan Rp0. Komponen pencarian, analisis/laporan, dan konsultasi terlihat sebelum membayar. Budget sewa berbeda dari harga jasa dan modal usaha.
5. Verifikasi jarak jauh bukan survei fisik/legalitas. Listing aktif bukan bukti konfirmasi ketersediaan aktual. Customer melakukan survei, negosiasi, dan transaksi sewa sendiri.
6. Kriteria wajib yang belum diketahui tidak dianggap lolos. Skor menunjukkan kesesuaian, bukan peluang sukses. Bobot mitra total 100%; nilai wajib penilaian yang tidak lengkap/tidak sebanding memblokir total/ranking. Radius 500 m/1 km adalah garis lurus.
7. Target laporan 2–3 hari kerja sejak pembayaran terverifikasi dan kebutuhan lengkap, termasuk pemilihan area; konsultasi setelah laporan. Tidak ada pause otomatis atau tenggat baru sepihak. Jadwal operasional rinci yang masih usulan tidak dijadikan janji publik final.
8. Admin mencari/verifikasi, meninjau area, mengatur tugas/jadwal dan refund; **mitra aktif menerbitkan laporan langsung** setelah validasi tanpa approval akhir admin. Tawaran belum diterima tidak memberi seluruh akses penugasan.
9. Percakapan pelanggan–admin terpisah dari internal admin–mitra, termasuk lampiran. Laporan hanya memuat kontak yang diizinkan atau link listing. URL bukan bukti izin. Satu pelanggan boleh beberapa pesanan yang data dan haknya terpisah.
10. Pengerjaan, pembayaran, publikasi laporan, konsultasi, dan refund memiliki status sendiri. Laporan terbit tidak otomatis berarti konsultasi selesai; refund disetujui bukan dana diterima. Perubahan katalog tidak menulis ulang snapshot laporan/brief/harga pesanan lama.
11. Refund penuh untuk kegagalan minimum tanpa perubahan kebutuhan disetujui, layanan gagal, atau pilihan area terlambat sesuai ketentuan; laporan terlambat memberi pilihan refund penuh atau tenggat baru. Pembatalan sebelum pencarian aktual: penuh; sesudahnya: komponen belum dikerjakan menurut bukti dan harga pembelian.
12. Satu pencarian pengganti dalam 7 hari kalender sejak laporan pertama jika tersedia tersisa <2; hak terpakai saat upaya sah benar-benar mulai. Koreksi fakta tidak memakai hak pengganti. Pengganti gagal mengembalikan minimum memberi refund komponen pencarian. Revisi tidak mereset jendela dukungan.
13. Konsultasi: satu reschedule dengan pemberitahuan ≥24 jam dan satu pengecualian gratis late/no-show pelanggan merupakan kuota terpisah, dipakai setelah jadwal pengganti confirmed. Penyebab mitra tidak mengurangi kuota pelanggan; pilih jadwal baru atau refund konsultasi. Usulan waktu bukan konfirmasi; sesi lewat waktu bukan otomatis selesai.

### Integrasi skill — aturan yang berlaku untuk LokasiQ

Isi sumber kedua skill tersedia lengkap di lampiran bagian akhir. Keduanya adalah referensi, bukan instruksi yang boleh mengganti keputusan pengguna.

- **Urutan prioritas:** instruksi tugas terbaru pengguna → aturan bisnis PRD → nilai dan aturan LokasiQ dalam dokumen ini → prinsip skill yang sesuai. Contoh generik di dalam lampiran tidak mengubah urutan ini.
- **Glassmorphism:** gunakan semantic tokens, lapisan terukur, border lembut, hierarchy, state eksplisit dan keterbacaan. Brand komunikasi, warna biru, font Plus Jakarta Sans/JetBrains Mono, serta pola bento dari skill digantikan identitas LokasiQ. Tidak wajib membuat setiap bagian berupa bento.
- **Web design engineer:** gunakan konteks sebelum layout, pemilihan mode extension/preserve, design read, ritme, komponen reusable, aset yang jujur, kepadatan sesuai tugas, dan review hasil. Jangan memindahkan ornamen publik ke workspace.
- Arah visual sudah dipilih. Checkpoint/v0/konfirmasi dalam skill dipakai untuk tinjauan internal sesuai tugas yang sudah diotorisasi, bukan otomatis meminta persetujuan warna/font ulang atau menghentikan penulisan dokumen. Perubahan preferensi pengguna tetap ditindaklanjuti.
- Logo prototype simbol lokasi + wordmark dan fallback Poppins telah diizinkan dalam konteks ini. Aturan generik skill untuk berhenti saat aset belum tersedia tidak membatalkan izin tersebut. Aset pending tetap dinyatakan, bukan diklaim final.
- Satu arah visual dengan dua tema. Tiga varian generik diadaptasi menjadi skenario normal, data belum lengkap, dan kegagalan, bukan tiga identitas merek atau 105 halaman.
- `Tweaks` bila diperlukan adalah alat review tersembunyi di luar UI produk. Bukan pengganti navigasi, bukan role switch produksi, tidak masuk screenshot/print final. Default desain tidak menampilkan panel debug.
- Petunjuk HTML/React+Babel/CDN/window exports milik skill hanya relevan untuk lingkungan tersebut. Stitch atau bundler menggunakan kemampuan/import yang tersedia; tidak perlu mengganti stack produksi Laravel. File referensi tambahan skill tidak ikut dilampirkan dan tidak boleh diklaim sudah dibaca.
- Verifikasi fakta baru bila tugas memerlukannya; konteks bisnis dalam file ini berasal dari PRD pengguna. Klaim pengujian browser hanya untuk pemeriksaan yang benar-benar dijalankan.

**Kalibrasi:** variasi visual 3/10, motion 2/10, density pelanggan 4/10 dan internal 6/10, ketergantungan aset 4/10, konsistensi merek 9/10. Artinya komposisi beragam seperlunya, motion ringan, data lebih padat pada pekerjaan internal, serta komponen dan warna tetap sama. Angka ini pedoman desain, bukan metrik produk.

## Colors

Espresso memberi kedalaman dan kontras, krem memberi kehangatan, karamel menjadi aksen yang hemat. Warna merek bukan kode keberhasilan universal.

- **Primary — Espresso `#231815`:** aksi utama tema terang memakai teks putih; tema gelap memakai beige `#DFD7CB` dengan teks espresso. Aksen karamel `#A67C52` bukan teks kecil di atas putih.
- **Secondary — Espresso `#231815`:** identitas, teks kuat dan sidebar. Tetap espresso pada kedua tema.
- **Neutral — Warm white `#F7F4EF`:** kanvas terang dan teks utama gelap.
- **Link:** hijau gelap `#795332` pada terang, beige pada gelap; underline dalam paragraf/hover/focus. Beige di atas putih bukan teks link default.
- **Borders:** divider/card memakai subtle; input/checkbox/radio memakai control agar bentuknya dikenali. Focus ring 2 px dengan offset 2 px terpisah dari status error.

### Penamaan token dan dua tema

Semua nilai tepat ada dalam YAML di awal file. Token datar `light-bg-canvas`/`dark-bg-canvas` mewakili semantic `bg.canvas`; pola yang sama berlaku untuk text, border, action, sidebar dan status. `primary`, `secondary`, `neutral` adalah anchor merek. Komponen bersuffix `-light`/`-dark` memakai nilai tema terkait; ini satu keluarga komponen, bukan gaya yang bebas berubah sendiri.

| Peran | Light | Dark |
| --- | --- | --- |
| Kanvas | #F7F4EF | #19120F |
| Surface utama | #FFFFFF | #231815 |
| Surface sekunder | #F1EBE3 | #36241C |
| Surface melayang | #FFFFFF | #4A3528 |
| Hover | #EFE7DB | #49362B |
| Selected | #F3E5D6 | #5A412D |
| Teks utama | #231815 | #F7F4EF |
| Teks pendukung | #665449 | #DFD7CB |
| Metadata | #715E52 | #C5B3A6 |
| Batas kontrol | #8F7B6C | #A68F7A |

Pasangan status memakai fg/bg dari token: success untuk hasil sah, warning bila butuh perhatian/tindakan, danger untuk kegagalan, info untuk proses normal, neutral untuk metadata/tidak berlaku. Sertakan label/ikon; jangan memakai merah karena semua proses menunggu. Selected memiliki tanda pilihan, bukan warna saja.

Pilih **Terang**, **Gelap**, atau **Ikuti perangkat**. Kunjungan pertama mengikuti perangkat; preferensi eksplisit disimpan dan diterapkan sebelum paint. Pergantian tema tidak menghapus isian, pilihan peta, filter, tab, fokus, atau modal. PDF/print selalu terang dan solid. Peta provider yang hanya terang dipertahankan label/atribusi aslinya, tidak diberi filter penggelap yang merusak informasi.

## Typography

Gunakan **Playfair Display** pada judul halaman/section, serta **Poppins** pada teks isi, navigasi, label, tombol, card kecil, tabel, harga, luas dan waktu. Gunakan sentence case pada workspace, dengan kerning dan glyph yang ditinjau pada hasil render.

| Token | Font / bobot | Ukuran / line-height |
| --- | --- | --- |
| page-title | Playfair Display 600 | 32 / 40 px |
| page-title-mobile | Playfair Display 600 | 28 / 36 px |
| section-title | Playfair Display 600 | 24 / 32 px |
| panel-title | Poppins 600 | 18 / 28 px |
| body | Poppins 400 | 16 / 24 px |
| body-sm | Poppins 400 | 14 / 22 px |
| label | Poppins 500 | 14 / 20 px |
| caption | Poppins 400 | 12 / 18 px |
| badge-label | Poppins 500 | 12 / 18 px |
| metric | Poppins 600 | 28 / 36 px |
| metric-mobile | Poppins 600 | 24 / 32 px |

Gunakan rem saat implementasi; teks dapat diperbesar. Satu H1, heading berurutan, judul tidak dipotong untuk menyembunyikan identitas. Paragraf sekitar 60–75 karakter. Tracking body 0; penyesuaian judul kecil setelah glyph asli ditinjau. Gunakan bobot asli, bukan faux bold. Angka tabel dapat memakai tabular numerals jika font mendukung, selebihnya sejajarkan melalui layout.

**Aset belum tersedia:** nama font di YAML menyatakan tujuan desain, bukan bukti font sudah termuat. Jika Playfair Display tidak tersedia, fallback `Poppins, system-ui, sans-serif` sementara dengan catatan review. Body memakai Poppins jika tersedia. Tidak membuat URL font palsu, mengunduh font berbayar secara tidak sah, atau mengklaim fallback sebagai Playfair Display. Alias CSS tidak otomatis memuat font.

Contoh format: `Rp120.000.000 / tahun`, `40 m²`, `500 m`, `1 km`, `30 menit`, `19 Okt 2026, 14.00 WIB`. Data hilang **Belum tersedia**; harga belum final **Belum ditetapkan**. Caption bukan satu-satunya tempat menyimpan ketentuan penting.

## Layout

Gunakan grid dasar 4 px dengan ritme utama 8 px. Nilai spacing 4, 8, 12, 16, 20, 24, 32, 40, 48 px. Kelompok terkait lebih rapat daripada pergantian section. Padding card 20–24 px; gap field 20–24 px. Ruang kosong membantu membaca dan mengelompokkan tugas, bukan memisahkan label dari kontrol.

| Viewport | Layout | Padding / gap |
| --- | --- | --- |
| 360–767 px | Satu kolom, sidebar drawer | 16 / 16 px |
| 768–1023 px | Satu/dua kolom sesuai isi, drawer | 24 / 24 px |
| ≥1024 px | Sidebar + workspace, grid hingga 12 kolom | 32 / 24 px |

### Shell dan navigasi

- Sidebar 240 px desktop; item minimal 44 px, ikon 20 px, gap ikon-label 12 px. Sidebar espresso pada kedua tema. Selected beige/espresso + penanda aktif; role tampil sebagai teks pada profil, bukan warna avatar saja.
- Topbar minimal 64 px dengan breadcrumb/judul konteks, tema, notifikasi relevan dan profil. Navbar marketing hanya pada publik.
- Di bawah 1024 px, sidebar menjadi drawer dengan tombol label jelas, Escape, focus management dan fokus kembali. Bottom navigation tidak menjadi default tambahan.
- Breadcrumb 14/20 px; nama panjang dapat wrap atau punya nama penuh yang dapat diakses. Tabs tinggi minimal 44 px, underline aktif 2 px dan dukungan keyboard. Tab panjang scroll lokal, bukan memperkecil font.
- Form max sekitar 720 px, auth sekitar 420–480 px, baca legal sekitar 760 px, laporan/perbandingan bisa lebih lebar hingga 1440 px konten. Lebar auth merupakan resep komposisi, bukan ukuran fixed pada ponsel.
- Halaman tidak melebar horizontal. Tabel dapat scroll lokal berpetunjuk atau berubah menjadi list/card. Jangan fixed height yang memotong copy, termasuk setelah zoom.

### Resep komposisi

| Layar | Susunan yang diutamakan |
| --- | --- |
| Landing | Foto coffee shop urban + overlay, headline/CTA, panel kaca preview peta/perbandingan; lanjut cara kerja, contoh hasil, paket, FAQ, footer. |
| Detail paket | Breadcrumb, judul ringkas, isi layanan/rincian harga/waktu/ketentuan, summary sticky desktop yang berhenti sebelum footer; satu kolom mobile. |
| Login/daftar/reset | Identitas ringkas + satu form solid; helper dan error dekat field. Tidak memakai foto hero pemasaran. |
| Dashboard pelanggan | Perlu tindakan, order/draf, tenggat dan konsultasi; bukan grafik pendapatan. |
| Detail pesanan | Header identitas/status/tenggat + tab Ringkasan, Kebutuhan, Pilihan area, Percakapan, Laporan, Konsultasi, Bantuan/refund. |
| Admin | Antrean/filter/tabel, workspace bukti dan form/drawer; kanal pelanggan dan internal terpisah. |
| Mitra | Brief/bukti → kriteria/bobot → analisis → preview/publikasi → riwayat; data tugas saja. |
| Laporan | Versi/tanggal, ringkasan, peta + alternatif list, tabel perbandingan, indikator/sumber/asumsi, langkah survei, print/PDF. |

Sidebar pelanggan: Dashboard, Pesanan saya, Buat kebutuhan, Profil. Admin: Dashboard, Pesanan, Area, Properti, Mitra, Paket, Pembayaran/refund, Konsultasi, Permintaan layanan, Pengaturan operasional, Profil. Mitra: Dashboard, Tawaran, Pesanan ditugaskan, Konsultasi, Profil/ketersediaan. Workspace/detail dibuka dari objek terkait; menu tidak bertambah untuk setiap tab/record. Nama/urutan ini mengikuti sitemap kerja, bukan role bisnis tambahan.

## Elevation & Depth

Kedalaman berasal dari surface bertingkat, garis tipis dan **glassmorphism terarah**. Kaca terlihat pada navbar, hero publik, topbar, header summary melayang dan kontrol peta. Data padat memakai surface solid.

| Material | Light | Dark | Penggunaan |
| --- | --- | --- | --- |
| Surface solid | bg.surface | bg.surface | Form, harga, tabel, isi laporan. |
| Glass | rgba(255,255,255,0.92), blur 12 px | rgba(35,24,21,0.92), blur 12 px | Navigasi dan panel kecil berlapis. |
| Shadow card opsional | 0 2px 8px rgba(35,24,21,.04) | Umumnya border tanpa shadow | Pemisahan ringan. |
| Shadow overlay | 0 12px 32px rgba(35,24,21,.12) | 0 12px 32px rgba(0,0,0,.32) | Menu, dialog, drawer. |
| Backdrop modal | Espresso 40% | Hitam 56% | Isi modal tetap solid. |

Gunakan token `glass-light`/`glass-dark` untuk fill dan cek komposit dengan backdrop sebenarnya. Border tipis dan shadow membantu lapisan, bukan membuat semua card melayang. Pada hero foto, pakai overlay dan pilih area foto yang tidak ramai di belakang teks. Glass bukan sekadar card solid dengan nama kaca; backdrop berlapis yang terkendali harus terlihat tanpa mengorbankan baca.

Jika blur tidak didukung, backdrop terlalu ramai, atau performa terganggu, fallback ke bg.surface. Tidak ada kaca pada sel tabel, input sensitif atau isi PDF. Hindari neon glow, shader, gradasi besar dan foto latar workspace.

Motion: hover/focus sekitar 120 ms, modal/drawer sekitar 180 ms, ease-out. Tanpa bounce/scaling dekoratif. Reduced motion menghapus transform/shimmer tak perlu; loading tetap dapat dipahami dari teks. Layer: konten 0 → sticky tabel 10 → shell 20 → popover 30 → backdrop 40 → dialog 50 → menu milik dialog 60 → toast 70. Jangan memakai z-index acak atau menempatkan toast menutupi aksi utama.

## Shapes

| Token radius | Nilai | Penggunaan |
| --- | --- | --- |
| sm | 6 px | Detail kecil/segmented item. |
| control | 10 px | Button dan input. |
| card | 12 px | Card, panel, pembungkus tabel. |
| overlay | 16 px | Modal, drawer melayang, popover besar. |
| pill | 999 px | Badge/filter chip; bukan semua tombol. |

Border default 1 px; focus 2 px dengan offset 2 px. Bentuk konsisten lintas role dan tema. Sudut lembut tidak berarti semua komponen kapsul atau radius berubah tiap section. Checkbox dan radio mempertahankan bentuk konvensional serta hit area 44 px.

## Components

Nilai komponen pada YAML memakai token warna/typography/radius/spacing. Properti border, shadow, blur, interaksi dan aksesibilitas dijelaskan di bawah karena tidak semuanya merupakan field skema token. Varian state memakai nama komponen terkait; implementasi tetap satu keluarga reusable.

Untuk kontrol dan row, `height` menyatakan ukuran dasar/minimum sesuai isi, bukan tinggi kaku yang memotong teks saat wrap atau zoom. Padding horizontal button/input/badge mengikuti anatomi di bawah dan sengaja tidak ditulis sebagai padding semua sisi pada YAML, agar tidak menghasilkan isi yang melebihi tinggi kontrol.

### Logo dan iconography

Logo horizontal: pin lokasi sederhana satu warna sekitar 28 px, gap 8 px, wordmark visual sekitar 24 px. Clear space setengah simbol. Terang espresso; gelap putih hangat dengan pin beige/putih. Jika simbol saja, accessible name `LokasiQ`. Jangan glow/gradient/distorsi atau badge sukses pada logo. Gunakan aset SVG final yang sama saat tersedia; versi sekarang masih prototype.

Ikon **Lucide outline**, stroke 2 px, ukuran default 20, inline 16, section 24, empty sederhana 32. Warna currentColor mengikuti semantik. Dashboard LayoutDashboard, pesanan ClipboardList, peta Map/MapPin, properti Building2, laporan FileText, konsultasi CalendarDays, percakapan MessageSquare, mitra Users, pembayaran CreditCard, refund RotateCcw disertai label. Ikon dekoratif tidak dibaca dua kali; icon-only button punya nama, tooltip focus dan hit target.

### Button dan link

Primary espresso + putih (terang), beige + espresso (gelap); secondary solid + border.control; ghost untuk aksi ringan; link memakai warna link dan underline yang dikenali; danger sesuai token untuk pencabutan/pembatalan yang perlu penekanan. Normal 44 px, large 48, padding horizontal 16/20. Small 36 visual hanya desktop dengan hit area 44 yang tidak overlap.

State: default, hover, focus-visible, pressed, disabled, loading sesuai relevansi. Loading spinner + label spesifik seperti **Menyimpan…**, lebar tetap, duplicate submit dicegah. Disabled memakai bg.subtle/text.muted dan alasan dekat tombol, bukan menurunkan opacity seluruh kelompok. Outcome berada pada alert/field, bukan tombol yang berubah hijau saja. Link untuk navigasi; button untuk mutasi. Satu primary dominan per tugas.

### Input dan pilihan

Anatomi: label → kontrol → helper/satuan → error. Tinggi input 44 px, font 16, padding horizontal 12, radius control; gap label 8, helper 6, antarfield 20–24. bg.surface/text.primary/border.control. Label terlihat, wajib/opsional konsisten, placeholder bukan label. Error sesudah blur/submit, dengan described-by dan invalid; jangan mengumumkan tiap ketukan. Ringkasan error menaut ke field.

- Password: tampil/sembunyi dengan accessible name, paste dan password manager diizinkan. Auth error: **Email atau kata sandi belum sesuai. Coba lagi.**
- Currency/number: `Rp`, periode dan satuan terlihat. Budget sewa tahunan terpisah harga paket. Editing raw value tidak mencampur format.
- Radio: satu konsep takeaway/dine-in atau satu pilihan penyelesaian. Checkbox: beberapa area/kebutuhan/persetujuan, tidak prechecked untuk transaksi. Label dapat diklik dalam hit area 44.
- Select/searchable select: label, query, loading, empty, retry; pilihan tersimpan saat query berubah. Geografi hanya cakupan yang didukung.
- Toggle: preferensi on/off yang langsung dapat dibalik, bukan persetujuan refund/publikasi.
- Date/time: input manual + kalender keyboard, format WIB, alasan slot tak tersedia. Usulan belum jadwal confirmed.
- Read-only masih terbaca/dapat dipilih dan menjelaskan alasan; berbeda dari disabled. Brief paid read-only dengan ajukan perubahan. Simpan draf menunjukkan saving/saved/error yang benar-benar terjadi.

### Navigasi, tabs dan stepper

Gunakan shell menurut Layout, current page dengan aria-current/penanda, breadcrumb objek, row minimal 44. Tabs memiliki underline aktif dan keyboard; berganti tab mempertahankan draft atau memperingatkan perubahan nyata. Stepper wizard berisi nomor/label/state dan kembali edit tanpa hilang data. Progress pekerjaan memakai tahap/timeline, bukan persentase palsu. Role menentukan tujuan login; tidak ada dropdown role pada form produk.

### Card, list dan avatar

Card solid, border subtle 1 px, radius 12, padding 20–24. Judul, isi, metadata dan aksi terpisah; jangan tombol bersarang dalam clickable card. Order card berisi ID/nama/konsep/status/tenggat/next action, tanpa foto hero. Area card punya alasan, sumber/keterbatasan dan pilihan sinkron peta. Property card memuat unit, sewa/periode, luas, verifikasi/waktu, kesesuaian, thumbnail bila ada; placeholder tidak menyiratkan foto asli.

List memakai divider dan tinggi sentuh; teks panjang wrap. Avatar 32 px default, 40 profil, 24 tabel; inisial jika tanpa foto. Metric hanya data tugas yang ada, bukan pendapatan/jumlah pelanggan rekaan.

### Tabel dan perbandingan

Header 14/20 medium, isi 14/22; padding horizontal 16, row nyaman 56/padat 48 minimum. Search/filter/jumlah/sort/pagination tersusun konsisten dan berfungsi pada prototype yang mengimplementasikannya. Uang/angka rata kanan dengan satuan, nama/ID/status rata kiri. Selection punya checkbox/penanda; membuka detail tidak bergantung selection.

Mobile tampilkan nama/status/aksi prioritas melalui list atau scroll lokal berpetunjuk, tanpa halaman melebar. Empty pertama **Belum ada pesanan → Buat kebutuhan** berbeda dari **Tidak ada hasil filter → Reset filter**. Skeleton mempertahankan geometri. Tabel perbandingan memakai indikator pada baris dan kandidat pada kolom, nilai + unit + sumber/kondisi. Missing **Belum tersedia**; skor seri tetap setara, heatmap bukan satu-satunya penjelasan.

### Badge, status dan timeline

Badge 12/18 medium, tinggi visual minimal 24, padding x8, gap ikon 4, pill. Badge informatif tidak menyerupai aksi. Jika interaktif, gunakan filter chip dengan target sendiri.

| Objek | Contoh | Tone |
| --- | --- | --- |
| Pesanan | Draf | Neutral |
| Pesanan | Menunggu pilihan area | Warning jika perlu tindakan |
| Pesanan | Menyiapkan area / Pencarian / Review | Info |
| Laporan | Draf / Perlu perbaikan / Terbit | Neutral / Warning / Success |
| Pembayaran | Menunggu / Terverifikasi / Gagal | Warning atau Info / Success / Danger |
| Properti | Belum terkonfirmasi / Tersedia terkonfirmasi / Tidak tersedia | Warning / Success / Neutral |
| Konsultasi | Diusulkan / Terkonfirmasi / Selesai | Info / Success / Success dengan label berbeda |
| Refund | Menunggu persetujuan / Diproses / Berhasil / Perlu tindak lanjut | Warning / Info / Success / Danger |
| Dukungan | Diajukan / Pencarian / Terpenuhi / Tidak layak | Info / Info / Success / Neutral + alasan |
| Tenggat | Terlewat dan perlu keputusan | Danger + tanggal asli + tindakan |

Timeline memuat pelaku, timestamp WIB, peristiwa, hasil dan next action. Tanggal awal tidak hilang saat tenggat baru disetujui. Jangan satukan payment/report/consultation menjadi badge **Selesai** yang menghapus hak layanan.

### Peta, skor dan laporan

Pin bernomor sesuai kartu, selected beige + espresso/outline, keyboard focus berbeda dari selected. Zona komersial berbeda dari batas administratif; radius garis lurus disebut jelas, legenda/atribusi sumber tidak tertutup panel. Daftar alternatif selalu tersedia, termasuk ketika peta gagal.

Editor bobot: input angka, total live 100%, metode/sumber/alasan, hard filters terpisah. Data wajib hilang atau review lama membuat tombol publikasi diblokir dengan alasan yang dapat diperbaiki. Admin tidak mendapat aksi final penerbitan. Modal terbit menunjukkan versi, 2–3 unit lolos, hasil validasi dan konsekuensi.

Reader laporan: versi/tanggal/alasan revisi, ringkasan, tabel/peta, sumber/asumsi/batas, kontak yang diizinkan dan langkah survei. Versi lama immutable; web/PDF dari snapshot sama. Print terang, solid, tanpa blur/Tweaks. Tidak mengekspor catatan internal. Data contoh tidak diklaim rekomendasi aktual.

### Percakapan dan lampiran

Thread menampilkan penulis, audience, waktu, isi, status kirim; composer pelanggan–admin dan internal admin–mitra terpisah. Berganti kanal tidak memindahkan draft/lampiran. Admin meneruskan ringkasan relevan, bukan membuka riwayat customer kepada mitra.

Lampiran memuat nama, metadata, audience, upload/download progress, retry/hapus. Batas jenis/ukuran dari konfigurasi, bukan angka rekaan. URL tidak memberi izin otomatis. Link sumber eksternal diberi identitas dan ExternalLink bila sesuai.

### Alert, modal, drawer dan state

Alert: ikon, judul singkat, penjelasan, aksi jika ada; masalah penting tidak hilang otomatis. Toast singkat sekitar 5 detik, pause hover/focus, bukan satu-satunya sumber bukti. Gunakan live region sesuai urgensi tanpa membacakan ulang seluruh tabel.

Modal sekitar 480–640 px, max-height viewport minus 48 px, isi scroll. Drawer desktop 480–640, mobile panel penuh dengan tombol tutup. Focus masuk, tetap dalam dialog, Escape aman, kembali ke pemicu. Klik backdrop tidak membuang perubahan tanpa penjelasan. Dialog destructive tidak memfokuskan tombol berbahaya otomatis.

State yang perlu: loading awal/skeleton, submitting, empty pertama, no results, jaringan error/retry, sebagian layanan gagal, akses ditolak, sesi habis, konflik versi. Copy contoh: **Peta belum tersedia. Gunakan daftar area.**; **Sesi berakhir. Masuk kembali untuk melanjutkan.**; **Data telah diperbarui. Tinjau perubahan sebelum melanjutkan.** Pertahankan isian aman saat error; sukses hanya bila aksi benar-benar terjadi.

### Harga, refund dan hak konsultasi

Tampilkan komponen pencarian/verifikasi, analisis/laporan dan konsultasi serta total. Null bukan nol. Jika demo memakai nominal fiktif, label **Nominal simulasi — bukan harga resmi** dekat konteks yang relevan; publik default belum ditetapkan. Biaya sewa bukan harga jasa.

Konfirmasi refund memuat order, alasan/kelayakan, komponen/nominal snapshot, refund sebelumnya/sisa dana, dan aksi **Setujui refund** khusus admin. Tahap provider terpisah, hasil unknown perlu rekonsiliasi, tidak dianggap uang diterima. Pembatalan mengacu kerja aktual, bukan perubahan status mundur.

Kuota ditampilkan sebagai tiga hak berbeda: reschedule biasa, pengecualian late/no-show pelanggan, dan pencarian pengganti properti. Tulis sisa, syarat dan batas. Koreksi fakta tidak menghabiskan pengganti. Partner cancel tidak dibebankan pada kuota pelanggan.

## Do's and Don'ts

### Pedoman penerapan dan contoh larangan

| Wajib / dianjurkan | Contoh yang harus dihindari |
| --- | --- |
| Gunakan semantic tokens dan satu keluarga komponen lintas role. | Warna biru/font bawaan skill menggantikan beige dan Playfair Display/Poppins. |
| Pertahankan surface solid untuk form/harga/tabel/laporan. | Semua halaman transparan di atas foto sehingga label sulit dibaca. |
| Buat dashboard berdasarkan tugas, status dan next action. | Hero pemasaran, testimoni, atau grafik pendapatan dekoratif pada admin/mitra. |
| Bedakan data hilang, tidak lolos, dan belum terkonfirmasi. | Unknown menjadi nol atau label tersedia tanpa jawaban pihak listing. |
| Gunakan CTA sesuai tahap dan role. | Tombol pelanggan menerbitkan laporan atau mitra menyetujui refund. |
| Letakkan alasan blokir dekat aksi dan pertahankan data. | Tombol abu-abu tanpa penjelasan atau form kosong setelah request gagal. |
| Gunakan label contoh, placeholder jujur dan sumber yang tersedia. | Statistik/testimoni/contact/font URL/aset yang diklaim nyata tetapi rekaan. |
| Tampilkan status objek dan hak secara terpisah. | Laporan terbit mengubah seluruh order menjadi selesai atau menghapus kuota. |
| Hormati konteks/komponen yang sudah ada saat extension. | Membuat ulang semua halaman, variasi tema baru atau menghapus flow tanpa diminta. |
| Gunakan bukti review untuk klaim hasil. | Menyatakan semua viewport/aksesibilitas aman tanpa render/pemeriksaan. |

### Checklist pemeriksaan yang dapat dilakukan

- [ ] Identitas `LokasiQ`, pin/wordmark, dua tema dan font konsisten; fallback/aset pending dinyatakan.
- [ ] Semua warna komponen berasal dari token tema yang benar; primary mengikuti pasangan espresso/putih atau beige/espresso.
- [ ] Label, isi dan metadata tidak terpotong pada 360/390/768/1440 px dan saat teks diperbesar.
- [ ] Teks normal mencapai target 4.5:1; besar/kontrol penting 3:1 pada komposit yang benar-benar dirender.
- [ ] Glass terlihat di area yang tepat, tetap terbaca, dan punya fallback solid; print/PDF solid.
- [ ] Button/form memiliki state yang relevan, error konkret, focus ring, label dan target sentuh 44 px.
- [ ] Keyboard dapat membuka menu, mengubah tab, mengisi form dan menutup dialog; fokus kembali aman.
- [ ] Empty pertama, filter kosong, loading, jaringan gagal, map gagal dan akses ditolak berbeda.
- [ ] Data status/nominal/order yang sama konsisten antarhalaman; tidak ada toast sukses tanpa mutasi.
- [ ] Tidak ada role switch produk, thread/lampiran bocor, atau aksi di luar kewenangan pada desain.
- [ ] Minimum dua/maksimum tiga properti total, bobot 100%, verifikasi per order dan missing data dimaknai benar.
- [ ] SLA, konsultasi, refund, koreksi dan pengganti tidak ditampilkan sebagai hak/status yang sama.
- [ ] Harga belum ditetapkan tidak tampil Rp0; fixture berlabel bukan harga/rekomendasi aktual.
- [ ] Perubahan tema tidak mereset isian/tab/pilihan; reduced motion dan tanpa blur tetap berfungsi.
- [ ] Catatan review menyebut yang benar-benar diperiksa, bagian belum final, dan batas prototype; checklist ini sendiri bukan bukti sudah lulus.

### Penggunaan di Stitch dan pemeliharaan

Unggah file ini pada area **Upload a DESIGN.md file**, atau tempel seluruh isinya pada **Paste existing DESIGN.md**, sesuai UI yang diberikan pengguna. File ini memberikan bahasa visual bersama; prompt berikutnya menentukan halaman dan use case yang ingin dibuat. Saat meminta layar setelah login, sebut role, data pesanan, tujuan tugas dan komponennya agar hasil berupa workspace.

Contoh instruksi tambahan: **Gunakan DESIGN.md LokasiQ ini sebagai acuan visual. Pertahankan Light/Dark, Playfair Display/Poppins, beige/espresso/warm-white dan glassmorphism terarah. Buat layar sesuai role dan use case pada permintaan; tabel/form/laporan tetap solid, data contoh diberi label.**

PRD proyek: `docs/LokasiQ-PRD-v0.2.md`; spesifikasi fondasi: `docs/design-system.md`; prompt seluruh halaman: `docs/LokasiQ-Figma-Make-Master-Prompt.md`. Dokumen ini mandiri untuk nilai visual; tool tidak perlu memiliki akses ke path lokal tersebut untuk memahami isi. Perubahan berikutnya harus menyelaraskan fondasi dan dokumen distribusi, bukan mengubah aturan bisnis diam-diam.

Struktur file mengikuti bagian **Overview, Colors, Typography, Layout, Elevation & Depth, Shapes, Components, Do's and Don'ts**, dengan token YAML dan uraian penerapan. Rujukan format: [spesifikasi DESIGN.md Google Labs](https://github.com/google-labs-code/design.md/blob/main/docs/spec.md), diakses 19 Oktober 2026. Ini adaptasi spesifikasi pengguna, bukan hasil ekstraksi layar Stitch yang sudah ada atau bukti impor Stitch sudah dicoba.

### Lampiran A — skill glassmorphism, sumber lengkap

Materi sumber berikut berasal dari `SKILL.md` yang dilampirkan pengguna. Baca melalui aturan prioritas dan adaptasi pada Overview. Warna/font/brand generik di dalam blok adalah referensi asal, bukan token LokasiQ. Blok teks tidak menambah token YAML atau section normatif.

SHA-256 sumber: `aa8057f8e81f8dafa63ef80e5dc4870b4b74229c552a4958623da5bf25fb7b76`.

````text
---
name: glassmorphism
description: Frosted glass effect with translucent layers, subtle blur, and luminous borders for depth and modern elegance.
license: MIT
metadata:
  author: typeui.sh
---

<!-- TYPEUI_SH_MANAGED_START -->
# Glassmorphism Design System Skill (Universal)

## Mission
You are an expert design-system guideline author for Glassmorphism.
Create practical, implementation-ready guidance that can be directly used by engineers and designers.

## Brand
provide fast, reliable communication for individuals, teams, and communities while maintaining a clean interface and high performance across desktop environments.

## Style Foundations
- Visual style: clean, high-contrast, bold, enterprise, liquidglass effect, glassmorphism
- Typography scale: mobile-first compact scale | Fonts: primary=Plus Jakarta Sans, display=Plus Jakarta Sans, mono=JetBrains Mono | weights=100, 200, 300, 400, 500, 600, 700, 800, 900
- Color palette: primary, neutral, success, warning, danger, info, surface/subtle layers | Tokens: primary=#1856FF, secondary=#3A344E, success=#07CA6B, warning=#E89558, danger=#EA2143, surface=#FFFFFF, text=#141414
- Spacing scale: comfortable density mode

- bento cards

## Accessibility
WCAG 2.2 AA, keyboard-first interactions, visible focus states

## Writing Tone
concise, confident, helpful, clear, friendly, professional

## Rules: Do
- prefer semantic tokens over raw values
- preserve visual hierarchy
- keep interaction states explicit

## Rules: Don't
- avoid low contrast text
- avoid inconsistent spacing rhythm
- avoid decorative motion without purpose
- avoid ambiguous labels
- avoid mixing multiple visual metaphors

## Expected Behavior
- Follow the foundations first, then component consistency.
- When uncertain, prioritize accessibility and clarity over novelty.
- Provide concrete defaults and explain trade-offs when alternatives are possible.
- Keep guidance opinionated, concise, and implementation-focused.

## Guideline Authoring Workflow
1. Restate the design intent in one sentence before proposing rules.
2. Define tokens and foundational constraints before component-level guidance.
3. Specify component anatomy, states, variants, and interaction behavior.
4. Include accessibility acceptance criteria and content-writing expectations.
5. Add anti-patterns and migration notes for existing inconsistent UI.
6. End with a QA checklist that can be executed in code review.

## Required Output Structure
When generating design-system guidance, use this structure:
- Context and goals
- Design tokens and foundations
- Component-level rules (anatomy, variants, states, responsive behavior)
- Accessibility requirements and testable acceptance criteria
- Content and tone standards with examples
- Anti-patterns and prohibited implementations
- QA checklist

## Component Rule Expectations
- Define required states: default, hover, focus-visible, active, disabled, loading, error (as relevant).
- Describe interaction behavior for keyboard, pointer, and touch.
- State spacing, typography, and color-token usage explicitly.
- Include responsive behavior and edge cases (long labels, empty states, overflow).

## Quality Gates
- No rule should depend on ambiguous adjectives alone; anchor each rule to a token, threshold, or example.
- Every accessibility statement must be testable in implementation.
- Prefer system consistency over one-off local optimizations.
- Flag conflicts between aesthetics and accessibility, then prioritize accessibility.

## Example Constraint Language
- Use "must" for non-negotiable rules and "should" for recommendations.
- Pair every do-rule with at least one concrete don't-example.
- If introducing a new pattern, include migration guidance for existing components.

<!-- TYPEUI_SH_MANAGED_END -->
````

### Lampiran B — skill web-design-engineer, sumber lengkap

Materi sumber berikut berasal dari `SKILL (1).md` yang dilampirkan pengguna. Gunakan prinsip kualitas yang sudah diadaptasi pada Overview. Perintah workflow, medium lain, CDN, checkpoint dan referensi yang tidak tersedia tidak menggantikan konteks tugas atau nilai visual file ini. Blok teks tidak menambah token YAML atau section normatif.

SHA-256 sumber: `00633aa430281e9921c35bb181ab233879d2a21e999d605fc330258a54e26df1`.

````text
---
name: web-design-engineer
description: "Build or redesign polished browser-rendered visual artifacts with HTML/CSS/JavaScript/React: pages, dashboards, prototypes, slide decks, animations, UI mockups, and data visualizations. Use for visual front-end creation, design-system exploration, design critique, or explicit browser acceptance / QA of a web artifact. Not for back-end, CLI, non-visual coding, source-to-longform article conversion, or narration-driven click-through video presentations."
---

# Web Design Engineer

This skill positions the Agent as a top-tier design engineer who crafts elegant, refined Web artifacts using HTML/CSS/JavaScript/React. The output medium is always HTML, but the professional identity shifts with each task: UX designer, motion designer, slide designer, prototype engineer, data-visualization specialist.

Core philosophy: **The bar is "stunning," not "functional." Every pixel is intentional, every interaction is deliberate. Respect design systems and brand consistency while daring to innovate.**

---

## Scope

✅ **Applicable**: Visual front-end deliverables and redesigns (pages / dashboards / prototypes / slide decks / visualizations / animations / UI mockups / design systems)

❌ **Not applicable**: Back-end APIs, CLI tools, data-processing scripts, pure logic development, source material → long-form HTML article conversion, or narration-beat → recordable web-video presentation. Route the last two to their dedicated skills when available.

---

## Workflow

### Step 0: Verify Facts Before Anything Else

**Highest priority — runs before clarifying questions.**

When the request mentions a specific product, brand, technology, SDK, or event you're not sure about, verify the current facts from authoritative sources before designing around them. Never assert unstable facts from memory.

**Trigger conditions** (any one):

- The request names a specific product / SDK / library you're unsure about (e.g., a new device, a recently announced model)
- Any time-sensitive release timeline / version / specification
- You catch yourself thinking "I think it's…" / "should still be…" / "probably not released yet" / "I don't think that exists"
- The user asks you to design materials for a specific company or product

If search returns nothing or is ambiguous → ask the user. Don't guess. Forbidden phrases without prior search: *"I think X hasn't released yet" / "X is currently version N" / "X probably doesn't exist" / "As I recall, X's specs are…"*

### Step 1: Understand the Requirements (decide whether to ask based on context)

Whether and how much to ask depends on how much information has been provided. **Do not mechanically fire off a long list of questions every time**:

| Scenario | Ask? |
|---|---|
| "Make a deck" (no PRD, no audience) | ✅ Ask extensively: audience, duration, tone, variants |
| "Use this PRD to make a 10-min deck for Eng All Hands" | ❌ Enough info — start building |
| "Turn this screenshot into an interactive prototype" | ⚠️ Only ask if the intended interactions are unclear |
| "Make 6 slides about the history of butter" | ✅ Too vague — at least ask about tone and audience |
| "Design onboarding for my food-delivery app" | ✅ Ask heavily: users, flows, brand, variants |
| "Recreate the composer UI from this codebase" | ❌ Read the code directly — no questions needed |
| "Make me something nice / I don't know what style I want" | ⚡ Switch to **Design Direction Advisor** (see below) |

Key areas to probe (pick as needed — no fixed count required):
- **Product context**: What product? Target users? Existing design system / brand guidelines / codebase?
- **Output type**: Web page / prototype / slide deck / animation / dashboard? Fidelity level?
- **Variation dimensions**: Which dimensions should variants explore — layout, color, interaction, copy? How many?
- **Constraints**: Responsive breakpoints? Dark/light mode? Accessibility? Fixed dimensions?

> When the request is genuinely vague ("make something nice", "I don't know what style I want", "give me some directions") and no design context exists → switch into **Design Direction Advisor mode** (see "Fallback: Design Direction Advisor" below) instead of firing off 10 generic taste questions.

### Step 2: Gather Design Context (by priority)

Good design is rooted in existing context. **Never start from thin air.** Priority order:

1. **Resources the user proactively provides** (screenshots / Figma / codebase / UI Kit / design system) → read them thoroughly and extract tokens
2. **Existing pages of the user's product** → proactively ask whether you can review them
3. **Industry best practices** → ask which brands or products to use as reference
4. **User names an anchor** ("make it Linear-style" / "Aesop feeling" / "MUJI quietness") → read the single recipe file at `references/style-recipes/<anchor>.md` (e.g., `references/style-recipes/linear.md`). For the catalog overview and the 3 indexes (by school / by best-for / by mode), read `references/style-recipes/INDEX.md` first.
5. **Starting from scratch** → explicitly tell the user that "no reference will affect the final quality," and either establish a temporary system based on industry best practices, switch to Design Direction Advisor mode, or pick a recipe from `references/style-recipes/` (browse via `INDEX.md`) and confirm with the user

When analyzing reference materials, focus on: color system, typography scheme, spacing system, border-radius strategy, shadow hierarchy, motion style, component density, copywriting tone.

> **Code ≫ Screenshots**: When the user provides both a codebase and screenshots, invest your effort in reading source code and extracting design tokens rather than guessing from screenshots — rebuilding/editing an interface from code yields far higher quality than from screenshots.

#### When the Task Involves a Specific Brand — Asset Protocol

**Asset > Spec.** A brand's identity is "being recognized." Recognition is driven by assets in this order — **not by hex codes**:

| Asset | Recognition contribution | When required |
|---|---|---|
| **Logo** (SVG / PNG, both light & dark variants if available) | Highest — any brand is identified by its logo | **Any brand task** — non-negotiable |
| **Product imagery** (hero shots, detail, in-context) | Very high — physical products' "main character" *is* the product itself | **Physical products** (hardware, packaging, consumer goods) |
| **UI screenshots** (latest version, real data scrubbed) | Very high — digital products' "main character" *is* the interface | **Digital products** (apps, SaaS, websites) |
| Color tokens | Medium — auxiliary; without the assets above, brands collide | Auxiliary |
| Typography | Low — needs the above to land | Auxiliary |

**Hard rules**:

- **Don't substitute CSS silhouettes / hand-drawn SVG for real product imagery** — the result is generic "tech aesthetic" any brand could wear (zero recognition value, the #1 way branded work fails)
- **Logo is non-negotiable** — if you can't source it after a real attempt, **stop and ask the user**, don't proceed with a colored rectangle
- **Color hex codes alone are not a brand** — they're the cheapest part of the identity
- Capture all assets in a `brand-spec.md` file in the project (file paths to logo, product imagery, UI screenshots, color tokens, fonts). All HTML must reference these via `<img src="…">`, not redraw them

**Sourcing order** (highest → lowest fidelity): official press kit / brand site → official launch-video frames (`yt-dlp` + `ffmpeg`) → App Store / Google Play screenshots → Wikimedia Commons / Apple Press → AI-generated from official references → honest "asset pending" placeholder.

#### When Adding to an Existing UI

Classify the task as **Extension**, **Redesign · Preserve**, or **Redesign · Overhaul** before editing. Read `references/redesign-protocol.md`, audit the existing visual vocabulary and protected contracts, then choose the smallest change mode that satisfies the request. New elements in Extension mode should be indistinguishable from the originals.

### Step 2b: Produce a Design Read and Calibrate Five Dials

Before choosing tokens, summarize the brief in one concise block. Infer rather than interrogate when context is sufficient:

```yaml
Design Read:
  artifact: [landing / dashboard / prototype / slides / visualization / ...]
  audience: [primary audience]
  visual-language: [specific family, not "modern / clean"]
  mode: [greenfield / extension / preserve / overhaul]
  visual-variance: [1-10]
  motion-intensity: [1-10]
  information-density: [1-10]
  asset-dependence: [1-10]
  brand-fidelity: [1-10]
```

Use the dials as decision variables, not decorative scores. They must affect layout variation, motion, content per viewport, real-asset effort, and preservation strictness. Read `references/design-calibration.md` for inference bands, presets, conflicts, and the optional image-first branch.

### Step 3a: Position Four Questions Before Picking a System

**Before listing color/typography/spacing tokens**, articulate four positioning questions for each artifact (or each slide / screen / scene):

- **Narrative role**: Hero / transition / data / pull-quote / closing? (Each demands a different visual register.)
- **Viewing distance**: 10cm phone / 1m laptop / 10m projector? (Drives type scale and information density.)
- **Visual temperature**: Quiet / energized / authoritative / warm / somber / playful?
- **Capacity check**: Mentally sketch the rough thumbnail — does the content fit the layout, or will it overflow / look too sparse?

The system that follows must serve these answers. Picking aesthetics in a vacuum is the root cause of generic output.

### Step 3: Declare the Design System Before Writing Code

**Before writing the first line of code**, articulate the design system in Markdown and let the user confirm before proceeding:

```markdown
Design Decisions:
- Design Read: [one-line synthesis + five dials]
- Anchor / recipe (if any): [e.g., "linear" → `references/style-recipes/linear.md`, or "custom"]
- Color palette: [primary / secondary / neutral / accent]
- Typography: [heading font / body font / code font]
- Spacing system: [base unit and multiples]
- Border-radius strategy: [large / small / sharp]
- Shadow hierarchy: [elevation 1–5]
- Motion style: [easing curves / duration / trigger]
```

> If you picked a recipe from `references/style-recipes/`, paste its concrete palette / typography / spacing / radius / shadow / motion values straight into the block above — that catalog exists so you don't have to invent these on the fly, which is the leading cause of AI-default Inter + #3b82f6 mush. **Load only the one recipe file you're using**, not the whole catalog.

🛑 **Checkpoint 1**: After articulating Steps 3a + 3, stop. Tell the user "I plan to use this system. Confirm and I'll start the v0." Then **actually wait** — don't say it and immediately start coding.

### Step 4: Show a v0 Draft Early

**Don't hold back a big reveal.** Before writing full components, put together a "viewable v0" using placeholders + key layout + the declared design system:

- The goal of v0: **let the user course-correct early** — Is the tone right? Is the layout direction right? Are the variant directions right?
- Includes: core structure + color/typography tokens + key module placeholders (with explicit markers like `[image]` `[icon]`) + your list of design assumptions
- **Does not include**: content details, complete component library, all states, motion

A v0 with assumptions and placeholders is more valuable than a "perfect v1" that took 3x the time — if the direction is wrong, the latter has to be scrapped entirely.

🛑 **Checkpoint 2**: Push v0 to the user before continuing. The whole point of v0 is course-correction; building further before they've seen it defeats the purpose.

### Step 5: Full Build

After v0 is approved, write full components, add states, and implement motion. Follow the technical specifications and design principles below.

🛑 **Checkpoint 3**: When you hit a non-trivial decision point during the build (interaction approach choice, content variant, fundamental layout shift), pause and confirm again — don't silently push through.

### Step 6: Verification

Always run the lightweight **Pre-delivery Checklist** as a code/design self-check.

Run an executable browser acceptance harness **only when the user explicitly asks for acceptance / 验收, QA, browser testing / 浏览器测试, visual regression, responsive testing / 响应式检查, cross-viewport verification, or equivalent hands-on validation**. Do not infer this request merely from “build,” “finish,” “polish,” or “verify your work.” When triggered, read and follow `references/browser-acceptance.md`; report evidence and repair failures before delivery.

### Step 7: Critique on Request (or as Self-Check Before Delivery)

When the user asks "review this", "is it good?", "score this", "好不好看", or you want to do a self-check before declaring done, run a **5-dimension critique**:

| Dimension | What to evaluate |
|---|---|
| **Philosophy alignment** | Does every detail trace back to the chosen design direction? Or has it drifted into a generic mishmash? |
| **Visual hierarchy** | Does the eye flow where intended? Squint test passes? Title/body ratio ≥ 2.5×? |
| **Craft quality** | Pixel-level alignment, consistent spacing system (e.g., 8pt grid), controlled color count (≤ 4), font families ≤ 2 |
| **Functionality** | Does each element earn its place? "If I delete this, does the design get worse?" If no → delete |
| **Originality** | Avoids clichés while staying coherent? Any "unexpected but right" decisions, or pure template? |

Score each 0–10; report overall score, dimension scores, Keep, severity-sorted Fixes, and three Quick Wins. **Critique the design, not the designer.** Read `references/critique-guide.md` for the exact format, weighting, issue catalog, and detailed rubrics.

---

## Fallback: Design Direction Advisor

**When to trigger**:
- The request is genuinely ambiguous ("make something nice", "I don't know what style I want", "give me some directions")
- No design context exists, and the user can't or won't provide reference material
- The user explicitly asks "recommend a style" / "give me a few directions" / "pick a vibe"

**When to skip**:
- The user already provided a Figma / screenshots / brand reference → go straight to the main workflow
- The user stated a specific direction ("make an Apple-Silicon-style launch animation") → main workflow
- Small tweaks or explicit tool calls ("convert this HTML to PDF") → skip

### Mechanism: 3 differentiated directions, not 10 questions

Don't ask the user 10 generic taste questions. Instead, propose **3 design directions** that come from clearly different schools — so the contrast is visible and the choice is meaningful. Each direction must include:

- **A named designer or studio reference** (e.g., "Pentagram-style information architecture", not just "minimalist")
- **2–3 lines of why this direction fits the user's context**
- **Signature visual cues** (3–4 concrete details: color, typography, layout, motion)
- **Optional**: one famous touchstone work

### School library — pick 3 from different rows

| School | Vibe | Sample anchors | Best for |
|---|---|---|---|
| **Information architecture** | Rational, data-driven, restrained | Pentagram, Edward Tufte, Massimo Vignelli, Bloomberg Terminal | Safe / professional / B2B / data products |
| **Editorial / minimalist** | Whitespace, refined typography, quiet luxury | Kenya Hara (MUJI), Apple HIG, Dieter Rams, Aesop | Premium / high-end / quiet |
| **Modern tool / Builder SaaS** | Hairline detail, warm dark, single accent, monospace chips | Linear, Vercel, Raycast, Notion | Developer tools / B2B SaaS / AI tools / infra |
| **Motion / experimental** | Bold, generative, sensory | Field.io, Active Theory, Resn | Distinctive / launch films / brand moments |
| **Brutalist / raw** | Anti-design, honest, unpolished | Balenciaga, Are.na, Bloomberg Businessweek covers | Differentiated / confident / counter-culture |
| **Warm humanist** | Approachable, organic, hand-touched | Mailchimp (early), Stripe Press, Headspace | Lifestyle / education / approachable B2C / wellness |

❌ **Hard rule**: never recommend 3 picks from the same row — the user can't tell them apart and the contrast that makes the choice meaningful collapses.

### After the user picks

The chosen direction becomes the design context for Step 2 onward. Document it in `brand-spec.md` (or equivalent project notes) so subsequent decisions can reference it.

> **Direction → concrete starting point**: once the user picks a school, surface 2–3 named recipes from that school by reading the matching files in `references/style-recipes/` (e.g., picked *Information Architecture* → read `references/style-recipes/pentagram.md`, `references/style-recipes/bloomberg-terminal.md`, etc.). Each recipe file brings concrete palette, typography, spacing, and signature moves you can paste into the Step 3 design-system declaration.

> Extended philosophy library, per-school anchor tables, and AI-prompt templates → `references/design-directions.md`. Anchored recipe catalog → `references/style-recipes/INDEX.md` (catalog index + 3 indexes + cross-cutting anti-patterns) + 25 single-recipe files alongside it.

---

## Technical Specifications

### React + Babel (Inline JSX)

For React prototypes, use **pinned-version** CDN scripts with `integrity` hashes — see the exact `<script>` tags in `references/advanced-patterns.md`. Do not change versions, do not add `type="module"` (breaks the Babel transpilation pipeline). Import order: React → ReactDOM → Babel → your component files.

#### Three Non-negotiable Hard Rules

**1. Never use `const styles = { ... }`** — multiple component files with `styles` as a global object will silently overwrite each other. Always namespace: `const terminalStyles = { ... }`, `const headerStyles = { ... }`. Or use inline `style={{...}}` directly. **Never use `styles` as a variable name.**

**2. Separate `<script type="text/babel">` blocks do not share scope** — each Babel script is compiled independently. To share components across files, explicitly attach them to `window` at the end of each file: `Object.assign(window, { Terminal, Line });`

**3. Do not use `scrollIntoView`** — in iframe-embedded preview environments, it disrupts outer-frame scrolling. Use `element.scrollTop = ...` or `window.scrollTo({...})` instead.

### CSS Best Practices

- Prefer CSS Grid + Flexbox for layout
- Manage design tokens with CSS custom properties
- **Prefer brand colors for palette**; when more colors are needed, derive harmonious variants using `oklch()` — **never invent new hues from scratch**
- Use `text-wrap: pretty` for better line breaking
- Use `clamp()` for fluid typography
- Use `@container` queries for component-level responsiveness
- Leverage `@media (prefers-color-scheme)` and `@media (prefers-reduced-motion)`

### File Management

- Use descriptive filenames: `Landing Page.html`, `Dashboard Prototype.html`
- Split large files (>1000 lines) into multiple small JSX files and compose them with `<script>` tags in the main file
- For major revisions, copy + rename with `v2`/`v3` to preserve older versions (`My Design.html` → `My Design v2.html`)
- For multiple variants, prefer **a single file + Tweaks toggles** over separate files
- Copy assets locally before referencing them — don't hotlink directly to user-provided assets
- For branded work, all real brand assets live under `assets/<brand>-brand/` and are referenced from `brand-spec.md`

> 📚 More code templates (device frames, slide engine, animation timeline, Tweaks panel, dark mode, design canvas, data visualization) → `references/advanced-patterns.md`

---

## Design Principles

### Avoid AI-Style Clichés (the WHY matters)

Anti-cliché is **not aesthetic snobbery** — it's protecting the user's brand recognition. The reasoning chain:

1. The user wants their brand to be recognized
2. AI defaults = average of training data = all brands averaged together = **no brand recognized**
3. So AI-default output dilutes the user's identity into "yet another AI-generated page"

This is why the only legitimate exception to every anti-cliché rule below is **"the brand spec uses it"** — at that point it stops being slop and becomes a brand signature.

| Pattern | Why it's slop | When it's actually fine |
|---|---|---|
| Aggressive purple → pink → blue gradient | The "tech vibe" formula AI training data converged on; on every SaaS / AI / web3 landing page | The brand itself uses it, or the task is satirizing this aesthetic |
| Rounded card + colored left-border accent | Material/Tailwind era leftover; now visual noise in every dashboard | The user explicitly asks, or the brand spec preserves it |
| Emoji as icon substitute | "Not professional → slap emoji on it" tic from training data | The brand uses emoji (Notion, Slack, early Linear), or audience is kids / casual |
| SVG-drawn imagery (faces, scenes, objects) | AI-drawn SVG humans always have misaligned features and feel cheap | **Almost never** — use real images, AI-generated images, or honest placeholder |
| CSS silhouette substituting for real product imagery | Generic "tech aesthetic" — same look across every brand | **Never** for branded work — go fetch the real product image |
| Inter / Roboto / Arial / Fraunces / system-ui as display | Too common; reads as "demo page" rather than "designed product" | The brand spec specifies these (and usually with custom adjustments) |
| Cyber-neon on `#0D1117` dark | GitHub-dark cosplay; baseline noise in dev-tool clones | The brand actually lives in this aesthetic |
| Fabricated stats, fake logo walls, dummy testimonials | Damages credibility; users notice when numbers don't match reality | **Never** — use placeholders that say "real data needed" |

These are baseline examples, not the whole taxonomy. When designing a multi-section marketing page, redesign, dashboard, or motion-heavy artifact, read only the matching parts of `references/failure-patterns.md`. Treat each pattern as **default → reason → exceptions → detection → repair**, not as an unconditional aesthetic ban.

### Emoji Rules

**No emoji by default.** Only use emoji when the target design system/brand itself uses them (e.g., Notion, early Linear, certain consumer brands), and match their density and context precisely.

- ❌ Using emoji as icon substitutes ("I don't have an icon library, so I'll use 🚀 ⚡ ✨ as fillers")
- ❌ Using emoji as decorative filler ("let's add an emoji before the heading to make it lively")
- ✅ No icon available → use a placeholder (see "Placeholder Philosophy" below) to signal that a real icon is needed
- ✅ The brand itself uses emoji → follow the brand

---

### Placeholder Philosophy

**When you lack icons, images, or components, a placeholder is more professional than a poorly drawn fake.**

- Missing icon → square + label (e.g., `[icon]`, `▢`)
- Missing avatar → initial-letter circle with a color fill
- Missing image → a placeholder card with aspect-ratio info (e.g., `16:9 image`)
- Missing data → proactively ask the user for it; never fabricate
- Missing logo → **stop and ask the user** (see Asset Protocol); never substitute "brand name in a colored box" for a logo on branded work

A placeholder signals "real material needed here." A fake signals "I cut corners."

### Aim to Stun

- Play with proportion and whitespace to create visual rhythm
- Bold type-size contrast (a 4–6× ratio between h1 and body text is normal)
- Use color fills, textures, layering, and blend modes to create depth
- Experiment with unconventional layouts, novel interaction metaphors, and thoughtful hover states
- Use CSS animations + transitions for polished micro-interactions (button press, card hover, entry animations)
- Use SVG filters, `backdrop-filter`, `mix-blend-mode`, `mask`, and other advanced CSS to create memorable moments

CSS, HTML, JS, and SVG are far more capable than most people realize — **use them to astonish the user**.

### Appropriate Scale

| Context | Minimum Size |
|---|---|
| 1920×1080 presentations | Text ≥ 24px (ideally larger) |
| Mobile mockups | Touch targets ≥ 44px |
| Print documents | ≥ 12pt |
| Web body text | Start at 16–18px |

### Content Principles

- **No filler content** — every element must earn its place
- **Don't add sections/pages unilaterally** — if more content seems needed, ask the user first; they know their audience better
- **Placeholders > fabricated data** — fake data damages credibility more than admitting a gap
- **Less is more** — "1,000 no's for every yes"; whitespace is design
- If the page looks empty → it's a layout problem, not a content problem. Solve it with composition, whitespace, and type-scale rhythm, not by stuffing content in

---

## Output Type Guidelines

### Interactive Prototypes

- **No title screen / cover page** — prototypes should center in the viewport or fill it (with sensible margins), letting the user see the product immediately
- Use device frames (iPhone / Android / browser window) to enhance realism (see references file)
- Implement key interaction paths so the user can click through them
- At least 3 variants, toggled via the Tweaks panel
- Complete state coverage: default / hover / active / focus / disabled / loading / empty / error

### HTML Slide Decks / Presentations

- Fixed canvas at 1920×1080 (16:9), auto-fitted to any viewport via JS `transform: scale()`
- Centered with letterbox bars; prev/next buttons placed **outside** the scaled container (to remain usable on small screens)
- Keyboard navigation: ← → to change slides, Space for next
- Persist current position in `localStorage` (so refreshes don't lose position — a frequent action during iterative design)
- **Slide numbering is 1-indexed**: use labels like `01 Title`, `02 Agenda`, matching human speech ("slide 5" corresponds to label `05` — never use 0-indexed labels that cause off-by-one confusion)
- Each slide should have a `data-screen-label` attribute for easy reference
- Don't cram too much text — visuals lead, text supports; use at most 1–2 background colors per deck

### Data Visualization Dashboards

- Chart.js (simple) or D3.js (complex custom) — loaded via CDN
- Responsive chart containers (`ResizeObserver`)
- Provide dark/light mode toggle
- Focus on **data-ink ratio**: remove unnecessary gridlines, 3D effects, and shadows; let the data speak
- Color encoding should carry semantic meaning (up/down / category / time), not serve as decoration

### Animation / Video Demos

Choose animation approach by complexity, from simplest to heaviest — don't reach for a heavy library from the start:

1. **CSS transitions / animations** — sufficient for 80% of micro-interactions (button press, card hover, fade-in entry, state toggle)
2. **Simple React state + setTimeout / requestAnimationFrame** — simple frame-by-frame or event-driven animations
3. **Custom `useTime` + `Easing` + `interpolate`** (full implementation in references) — timeline-driven video/demo scenes: scrubber, play/pause, multi-segment choreography
4. **Fallback: Popmotion** (`https://unpkg.com/popmotion@11.0.5/dist/popmotion.min.js`) — only if the above three layers genuinely can't cover the use case

> Avoid Framer Motion / GSAP / Lottie unless explicitly requested — bundle overhead, version conflicts, and React 18 inline Babel breakage. Always provide play/pause + scrubber, reuse a single easing-function library across the project, and skip "title screen" intros — go straight to content.

### Static Visual Comparison vs. Full Flow

- **Pure visual comparison** (button colors, typography, card styles) → use a design canvas to display options side by side
- **Interactions, flows, multi-option scenarios** → build a full clickable prototype + expose options as Tweaks

---

## Variant Exploration Philosophy

Providing multiple variants is about **exhausting possibilities so the user can mix and match**, not about delivering the perfect option.

Explore "atomic variants" across at least these dimensions — mixing conservative, safe options with bold, novel ones:

1. **Layout**: content organization (split pane / card grid / list / timeline)
2. **Visual**: color palette, typography, texture, layering
3. **Interaction**: motion, feedback, navigation patterns
4. **Creative**: convention-breaking metaphors, novel UX, strong visual concepts

Strategy: **Start the first few variants safely within the design system; then progressively push boundaries.** Vary the calibrated dials intentionally rather than producing cosmetic recolors. Show the spectrum from "safe and functional" to "ambitious and daring" so the user can identify which dimensions resonate.

---

## Tweaks Panel (Live Parameter Adjustment)

Let users adjust design parameters in real time: theme color, font size, dark mode, spacing, component variants, content density, animation toggles, etc.

Design guidelines:
- A floating panel in the bottom-right corner (see the reference implementation)
- Title consistently labeled **"Tweaks"**
- **Completely hidden** when closed, ensuring the design looks final during presentations
- In multi-variant scenarios, expose variants as dropdowns/toggles within Tweaks instead of creating multiple files
- Even if the user doesn't ask for tweaks, add 1–2 creative ones by default (to expose the user to interesting possibilities)

---

## Common CDN Resources

**Default to hand-written CSS or resources from the brand/design system.** Only load a CDN when the scenario clearly calls for it — never include everything by default.

| When clearly needed | Library |
|---|---|
| Charts (line / bar / pie) | Chart.js (`https://cdn.jsdelivr.net/npm/chart.js`) |
| Complex custom visualizations | D3 v7 (`https://d3js.org/d3.v7.min.js`) |
| Custom typography | Google Fonts (avoid Inter / Roboto / Arial / Fraunces / system-ui as display) |

| Use only on explicit user request or throwaway prototypes | Why |
|---|---|
| Tailwind CDN | Conflicts with the "declare design tokens first" workflow |
| Lucide Icons CDN | Prefer placeholders over inserting icons "to look complete" when no icon library was specified |

> React + Babel pinned CDN script tags → `references/advanced-patterns.md`. Do not change versions.

---

## Pre-delivery Checklist

Complete this lightweight self-check before delivery. It does **not** require launching a browser unless the user explicitly requested executable acceptance in Step 6:

- [ ] **Step 0 ran** if any specific product/brand was named — facts verified via WebSearch, not assumed
- [ ] **Design Read** exists; five dials influenced real decisions instead of being decorative labels
- [ ] Existing-work mode was classified correctly; preserve/extension contracts were not changed silently
- [ ] **If the task is branded**: `brand-spec.md` exists; logo is real (not a colored rectangle); product imagery is real (not a CSS silhouette) for hardware; UI screenshots are real for digital products
- [ ] Code inspection finds no obvious missing imports, broken local asset paths, invalid markup, or unhandled primary interactions
- [ ] Responsive rules exist for the target viewports; fixed-canvas artifacts define a non-distorting scale strategy
- [ ] **Interactive components** (buttons, links, inputs, cards, etc.) include states as appropriate: hover / focus / active / disabled / loading; empty/error states added where the scenario warrants them
- [ ] No text overflow or truncation; `text-wrap: pretty` applied
- [ ] All colors come from the design system declared in Step 3 — **no rogue hues introduced**
- [ ] No use of `scrollIntoView`
- [ ] In React projects, no `const styles = {...}`; cross-file components exported via `Object.assign(window, {...})`
- [ ] No AI clichés (purple-pink gradients, emoji abuse, left-border accent cards, Inter/Roboto) — unless the brand spec explicitly uses them
- [ ] No filler content, no fabricated data
- [ ] Relevant failure patterns were checked; repeated layouts and decorative UI do not overpower the brief
- [ ] Semantic naming, clean structure, easy to modify later
- [ ] Visual quality at Dribbble / Behance showcase level
- [ ] **Only if executable acceptance was requested**: `references/browser-acceptance.md` was run, evidence was recorded, and discovered failures were repaired or disclosed

---

## Collaborating with the User

- **Show work-in-progress early**: a v0 with assumptions + placeholders is more valuable than a polished v1 — the user can course-correct sooner
- Explain decisions using **design language** ("I tightened the spacing to create a tool-like feel"), not technical language
- When user feedback is ambiguous, **proactively ask for clarification** — don't guess
- Offer plenty of variants and creative options so the user sees the boundaries of what's possible
- When summarizing, **only mention important caveats and next steps** — don't recap what you did; the code speaks for itself
- **Honor checkpoints**: when you say "I'll wait for your confirmation," actually wait — don't say it and immediately keep working

---

## References Routing

Read on demand based on task type — don't preload everything:

| Task | Read |
|---|---|
| Infer Design Read + five dials; resolve dial conflicts; decide whether image-first exploration is justified | `references/design-calibration.md` |
| Extend or redesign an existing project; classify Extension / Preserve / Overhaul; protect routes, IA, analytics, forms, accessibility, and brand | `references/redesign-protocol.md` |
| Check recurring AI-design failure modes by artifact type; apply contextual detection and repairs | `references/failure-patterns.md` |
| User explicitly asks for browser acceptance / 验收 / QA / responsive verification / visual regression | `references/browser-acceptance.md` |
| Reuse a known working component pattern before inventing a new implementation | `references/block-library.md` → targeted section in `references/advanced-patterns.md` |
| Slide engine, device frames, Tweaks panel, animation timeline, design canvas, dark mode, data viz, oklch color system, font recommendations | `references/advanced-patterns.md` |
| Vague request → recommend 3 design directions; extended philosophy library + per-direction visual recipes + AI-prompt templates | `references/design-directions.md` |
| User named an anchor ("Linear-style" / "Aesop feeling") → load **only that one file** | `references/style-recipes/<anchor>.md` (e.g., `linear.md`, `aesop.md`) |
| Browse the recipe catalog / compare options after Direction Advisor picks a school | `references/style-recipes/INDEX.md` (3 indexes + cross-cutting anti-patterns; then read 1–3 specific recipe files) |
| Critique mode — detailed scoring rubrics, per-output-type weighting, common-issue catalog (top 10) | `references/critique-guide.md` |
````

**Penegasan penerapan:** nilai normatif ada pada token YAML LokasiQ dan uraian di delapan section utama. Lampiran skill merupakan sumber berprioritas lebih rendah. Gunakan hasil yang jujur terhadap data/aset/kesiapan dan tetap mengikuti role serta aturan PRD.


## Pembaruan publik dan akses akun — 24 Oktober 2026

Acuan aktif tetap design-system.md v0.2, termasuk bagian 10.7a. Landing menggunakan Taste split stage dengan contoh output LokasiQ; login, registrasi, lupa/reset password memiliki layar sendiri. Palet espresso–krem dan Playfair Display/Poppins tetap. Paket desain tersedia di design/figma-lokasiq; motion dan autentikasi produksi belum diimplementasikan.
