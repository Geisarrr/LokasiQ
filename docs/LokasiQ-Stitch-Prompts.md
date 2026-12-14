# LokasiQ — Prompt Stitch: Konteks Sistem dan Seluruh Use Case

> Untuk satu prompt Stitch yang langsung mencakup seluruh 35 halaman dengan identitas terbaru, gunakan [LokasiQ-Stitch-Master-Prompt.md](LokasiQ-Stitch-Master-Prompt.md). Versi TXT identik tersedia untuk sekali salin.


> Pembaruan 24 Oktober 2026: identitas terbaru adalah espresso–krem, Playfair Display/Poppins sesuai `design-system.md` v0.2 dan PRD revisi 0.6. Palet lime/Charoe dalam prompt historis di bawah telah digantikan. Paket desain Figma terbaru tersedia di `design/figma-lokasiq`; gunakan itu untuk review saat ini.


**Revisi:** 19 Oktober 2026. **Acuan:** PRD aktif 0.5 (24 UC, 31 FR, 42 AC) dan `docs/design-system.md` versi 0.1. Paket ini menggantikan prompt Stitch lama yang masih memakai Manrope dan terlalu memusatkan perhatian pada landing page. Ini brief untuk menghasilkan UI/UX; belum berarti layar sudah dibuat/diuji di Stitch.

## Cara memakai

1. Gunakan satu proyek Stitch. Jika mendukung lampiran, sertakan PRD dan design-system.md; jika tidak, Prompt 0 sudah memuat konteks, otoritas, alur, aturan bisnis serta token visual yang diperlukan.
2. Kirim **Prompt 0 terlebih dahulu** agar Stitch memahami sistem. Setelah ringkasannya cocok, kirim **Prompt 1**, yang langsung membuat workspace pelanggan setelah login.
3. Lanjutkan **Prompt 2–16** per kelompok layar. Prompt 16 membuat halaman publik/landing secara terpisah; halaman itu tidak menggantikan dashboard. Akhiri **Prompt 17** untuk memeriksa seluruh cakupan dan state.
4. Tuntaskan inventaris kelompok yang sedang dikerjakan sebelum lanjut. Jika ada yang terlewat, sebut screen ID dan minta kelanjutannya. Jangan menempel seluruh paket sekaligus. Tidak diasumsikan ada kuota layar khusus Stitch.
5. Tiap layar utama harus tersedia desktop/mobile dan Light/Dark. State kecil dapat memakai varian/drawer, bukan harus satu halaman mandiri. Hubungan layar tetap dinyatakan meskipun prototyping interaktif tidak tersedia.

**Prioritas:** aturan produk dari PRD, visual dari design system, kemudian prompt tahap. Struktur menu/screen ID di sini adalah usulan presentasi untuk memenuhi UC, bukan keputusan baru mengubah flow. Semua data fiktif berlabel dan harga jasa belum ditetapkan.

**Glassmorphism tetap wajib:** classy, terarah dan terbaca. Charoe Heritage Type untuk headline, Poppins untuk UI, lime–charcoal–putih hangat, tema terang–gelap. Jangan menghidupkan kembali Manrope, hero foto di dashboard, role switch pelanggan, atau pricing tier langganan dari prompt lama.

## Prompt 0 — konteks sistem, alur, role dan design system

```text
Kamu adalah product designer yang menyusun UI/UX lengkap aplikasi web LokasiQ. Baca konteks berikut terlebih dahulu. Ini konteks sistem dan aturan desain untuk semua tahap berikutnya, bukan permintaan membuat halaman promosi.

1. APA ITU LOKASIQ
LokasiQ adalah web service riset lokasi usaha berbayar bagi calon pemilik coffee shop pertama di Jabodetabek. Produk membantu menerjemahkan kebutuhan usaha menjadi rekomendasi zona komersial dan perbandingan properti sewa yang bisa ditindaklanjuti pelanggan saat survei.

Satu pesanan untuk satu konsep: takeaway atau dine-in. Paket berisi maksimal tiga unit properti total, minimum dua terverifikasi yang memenuhi seluruh kriteria wajib, laporan web/PDF dan konsultasi mitra 30 menit. Area dapat lintas kota di Jabodetabek dan lintas kelurahan; satu area adalah zona komersial terkurasi, bukan selalu kelurahan. Satu customer dapat mempunyai beberapa pesanan dengan brief, uang, tenggat, laporan, percakapan dan hak layanan yang terpisah.

LokasiQ melakukan verifikasi jarak jauh melalui sumber listing/agen/pemilik. Survei fisik, negosiasi dan transaksi sewa dilakukan pelanggan sendiri. Skor adalah kesesuaian dengan brief, bukan probabilitas sukses, prediksi omzet atau pengukuran pengunjung langsung. Produk tidak menyediakan reservasi properti, langganan, portal agen atau rekomendasi AI instan.

2. ROLE DAN OTORITAS
- Pelanggan: membuat akun, menyimpan kebutuhan, membeli layanan, memilih rekomendasi area yang sudah dikirim, memantau proses, berkomunikasi dengan admin, membaca laporan, mengajukan jadwal konsultasi/koreksi/pembatalan/refund/pengganti sesuai ketentuan.
- Admin pemilik: satu pengelola operasional. Mengelola katalog, harga/komponen/kapasitas, akun mitra, review dan pengiriman area, pencarian/verifikasi listing, offer/reassignment mitra, koordinasi konsultasi dan persetujuan refund. Admin tidak menerbitkan laporan final atau menyetujui pilihan/tenggat atas nama customer.
- Mitra: menerima/menolak offer, meninjau bukti yang disiapkan admin, meminta perbaikan, menentukan bobot khusus pesanan, meninjau analisis, menerbitkan langsung setelah validasi sah dan memberi konsultasi. Mitra tidak approve refund, tidak mengelola harga paket, dan tidak membaca chat customer–admin.
- Sistem/pembayaran adalah aktor pendukung, bukan role akun tambahan. Sistem menghitung dan memvalidasi; rekomendasi area dikirim admin, report diterbitkan mitra, refund dieksekusi setelah persetujuan admin.

Tepat satu role per akun. Registrasi publik hanya customer; mitra diundang admin. Role switch bukan fitur pelanggan. Jika membutuhkan pratinjau berbagai role, tempatkan navigasi review di luar layar produk dan gunakan sesi akun contoh berbeda. Izin frontend dalam prototype tidak dianggap implementasi keamanan server.

3. ALUR LAYANAN YANG WAJIB DIPERTAHANKAN
Login → brief lengkap dan tersimpan → review paket/ketentuan → pembayaran terverifikasi → sistem menyiapkan kandidat zona → admin meninjau/mengirim → customer memilih area → admin mencari/verifikasi properti → mitra menerima tugas dan mereview data/bobot → validasi dan publikasi laporan oleh mitra → customer membaca/membandingkan → admin mengoordinasikan konsultasi customer–mitra → dukungan sesuai hak.

Offer mitra dapat berlangsung paralel dengan persiapan area. Sistem menawarkan ulang secara berurutan jika ditolak/expired; hanya satu mitra aktif per order, admin menangani eskalasi. Menunggu customer/mitra tidak otomatis menghentikan tenggat. Laporan ditargetkan 2–3 hari kerja setelah brief lengkap dan payment terverifikasi; pemilihan area termasuk di dalam tenggat itu. Konsultasi sesudah laporan. Jam operasional rinci masih konfigurasi usulan, jangan mengarang deadline kebijakan baru.

Pengerjaan order, payment, refund, offer, report, konsultasi dan support mempunyai status terpisah. Report terbit tidak otomatis berarti konsultasi selesai atau hak support habis.

4. DATA, SKOR DAN PRIVASI
Katalog unit properti dapat dipakai lintas order; verifikasi tetap dibuat untuk setiap order. Satu ruko/unit dengan beberapa iklan tetap satu kandidat. Mitra memakai indikator/bobot konsisten pada semua kandidat, total 100%. Semua kriteria wajib harus lolos dengan bukti. Nilai belum diketahui bukan nol; jika data penilaian yang diperlukan tidak lengkap/sebanding, skor total/ranking tidak diterbitkan. Skor tinggi tidak menutupi hard filter yang gagal.

Indikator memuat sumber, waktu, satuan, radius dan keterbatasan. Radius 500 m/1 km adalah jarak garis lurus, bukan rute atau waktu tempuh. Peta punya alternatif daftar. Laporan versi lama dan PDF memakai snapshot yang sama, tidak berubah karena katalog diperbarui. Review perlu diulang bila input berubah.

Customer hanya melihat order sendiri dan report yang sudah terbit. Dua kanal percakapan berbeda: customer–admin dan admin–mitra. Attachment mengikuti audience. Kontak agen/pemilik hanya dibagikan jika diizinkan atau melalui tautan listing.

5. HARGA DAN HAK LAYANAN
Harga jasa belum ditentukan. Gunakan [Harga paket], [Pencarian properti], [Analisis/laporan], [Konsultasi] atau “Belum ditetapkan”, bukan Rp0 atau angka seolah harga final. Checkout tidak aktif jika harga/kesiapan/kapasitas belum memenuhi syarat. Untuk melihat flow berbayar, gunakan fixture pesanan yang sudah berada pada state tersebut, berlabel data contoh.

Refund: sistem menghitung kelayakan/nominal, admin memeriksa dan menyetujui, lalu penyedia memproses. Status eligible/approved bukan dana sudah masuk. Total refund tidak melampaui dana diterima; nominal komponen berasal dari checkout, bukan katalog terbaru. Dana dengan hasil refund belum pasti tidak dialokasikan ulang.
- Tidak memilih area tepat waktu atau gagal minimum dua tanpa perubahan kebutuhan yang disetujui: refund penuh sesuai ketentuan.
- Report terlambat: customer memilih refund penuh atau tenggat baru; tidak diperpanjang sepihak.
- Batal sukarela sebelum pencarian dimulai: refund penuh; setelahnya admin menghitung komponen yang belum dikerjakan berdasarkan catatan kerja, tanpa prorata rekaan.
- Properti tersedia turun kurang dari dua dalam tujuh hari kalender sejak report pertama: satu upaya pencarian pengganti. Klaim ditolak tidak menghabiskan hak; hak dipakai ketika upaya valid benar-benar dimulai. Gagal memulihkan minimum dua: refund komponen pencarian.
- Koreksi fakta/ketidaksesuaian brief termasuk paket dan tidak memakai hak pengganti. Perubahan preferensi diproses terpisah dengan persetujuan.
- Konsultasi: satu reschedule dengan pemberitahuan minimal 24 jam; satu pengecualian gratis untuk customer terlambat/no-show, kuotanya terpisah. Kuota dipakai saat jadwal pengganti terkonfirmasi. Partner batal/no-show: jadwal baru atau refund konsultasi, tanpa mengurangi kuota customer. Tidak mengarang sanksi untuk no-show berulang.

6. DESIGN SYSTEM — CLASSY GLASSMORPHISM
Logo: wordmark LokasiQ + simbol lokasi sederhana. Bukan logo/merek aplikasi musik.
Headline: Charoe Typeface dari Heritage Type, Medium 500 / Regular 400. Body, form, tabel, navigasi, tombol, label dan angka: Poppins 400/500/600. Charoe bukan Charoe Grown. Periksa ketersediaan font; bila Charoe tidak tersedia, jelaskan keterbatasan dan tandai fallback pada catatan review, jangan mengklaim font sudah cocok atau mengganti pilihan diam-diam. Charoe mempunyai karakter unicase; copy dan accessible name tetap benar.

Ukuran: page title Charoe 32/40 desktop dan 28/36 mobile; section utama 24/32; panel kecil Poppins 18/28; body 16/24; tabel 14/22; label 14/20; caption 12/18 untuk metadata sekunder. Bukan headline marketing raksasa pada dashboard.

Warna merek: lime #C6F35B sebagai aksen/CTA hemat, charcoal #18211D, putih hangat #F7F8F2. Lime memakai teks charcoal; bukan teks lime di atas putih. Dua tema Light/Dark memakai token semantik di bawah. Pemilih Terang/Gelap/Ikuti perangkat tidak menghapus draf atau pilihan. Sidebar charcoal pada kedua tema.

TOKEN WARNA DARI DESIGN SYSTEM
| Token | Terang | Gelap | Penggunaan |
| --- | --- | --- | --- |
| `bg.canvas` | `#F7F8F2` | `#101612` | Latar halaman kerja. |
| `bg.surface` | `#FFFFFF` | `#18211D` | Card, form dan tabel. |
| `bg.subtle` | `#F0F2EA` | `#202B24` | Header tabel dan kelompok sekunder. |
| `bg.raised` | `#FFFFFF` | `#243128` | Menu, modal dan drawer. |
| `bg.hover` | `#EEF1E8` | `#29382E` | Hover item interaktif. |
| `bg.selected` | `#EDF7D9` | `#2C3B20` | Baris/kartu dipilih, disertai tanda pilihan. |
| `text.primary` | `#18211D` | `#F7F8F2` | Judul, label dan isi utama. |
| `text.secondary` | `#4F5E55` | `#C0CBC1` | Keterangan pendukung. |
| `text.muted` | `#5B6A60` | `#9CAC9F` | Metadata, placeholder dan caption. |
| `text.link` | `#426619` | `#C6F35B` | Tautan, dengan underline pada hover/focus atau di dalam paragraf. |
| `border.subtle` | `#DDE3DA` | `#35443B` | Divider dekoratif dan batas card. |
| `border.control` | `#7B897E` | `#819487` | Batas kontrol yang perlu dikenali. |
| `action.primary.bg` | `#C6F35B` | `#C6F35B` | Primary button dan checkbox/radio terpilih. |
| `action.primary.hover` | `#B6E346` | `#B6E346` | Primary hover. |
| `action.primary.pressed` | `#A6D330` | `#A6D330` | Primary pressed. |
| `action.primary.fg` | `#18211D` | `#18211D` | Teks/ikon pada primary. |
| `action.danger.bg` | `#B42318` | `#FFB4A8` | Tombol aksi berakibat membatalkan/mencabut, bila perlu penekanan kuat. |
| `action.danger.hover` | `#941B12` | `#FFA596` | Danger hover. |
| `action.danger.pressed` | `#7D180F` | `#F78F7E` | Danger pressed. |
| `action.danger.fg` | `#FFFFFF` | `#3C211D` | Teks/ikon pada danger. |
| `focus.ring` | `#426619` | `#C6F35B` | Outline keyboard 2 px, offset 2 px dengan warna surface. |
| `sidebar.bg` | `#18211D` | `#18211D` | Sidebar pada kedua tema. |
| `sidebar.fg` | `#F7F8F2` | `#F7F8F2` | Teks sidebar. |
| `sidebar.muted` | `#B2BFB5` | `#B2BFB5` | Metadata akun/kelompok. |
| `sidebar.hover` | `#26372B` | `#26372B` | Hover navigasi sidebar. |
| `sidebar.active.bg` | `#C6F35B` | `#C6F35B` | Item aktif, dengan label dan indikator aktif. |
| `sidebar.active.fg` | `#18211D` | `#18211D` | Teks/ikon item aktif. |

STATUS
| Status | Teks/ikon terang | Latar terang | Teks/ikon gelap | Latar gelap |
| --- | --- | --- | --- | --- |
| `success` | `#166534` | `#EAF5EC` | `#9DE0B1` | `#193426` |
| `warning` | `#854D0E` | `#FFF4D8` | `#F6D588` | `#392D16` |
| `danger` | `#B42318` | `#FDECE9` | `#FFB4A8` | `#3C211D` |
| `info` | `#1D4ED8` | `#EDF2FF` | `#AFCAFF` | `#1C2C46` |
| `neutral` | `#4F5E55` | `#EEF1EC` | `#C0CBC1` | `#29352D` |

GLASSMORPHISM WAJIB TERLIHAT, TERARAH DAN CLASSY
Gunakan frosted glass dengan backdrop blur sekitar 12 px, tint sesuai tema, border 1 px, pantulan tepi atas tipis dan shadow lembut pada topbar, toolbar/panel peta serta panel ringkasan terpilih. Light glass memakai putih sekitar 92%; dark glass charcoal sekitar 92%, bukan fill transparan tanpa lapisan. Efek kaca dibaca dari backdrop dan kedalaman, bukan glow neon. Jangan menurunkan kontras untuk memaksakan transparansi.

Form/input, tabel, angka skor/harga, teks panjang, dialog keputusan dan isi report solid/hampir solid. Jangan memakai blur pada teks atau membuat seluruh halaman kaca. Pada workspace setelah login tidak ada hero foto, slogan, testimoni, pricing tier atau galeri komersial. Hero foto coffee shop hanya untuk halaman publik yang diminta terpisah pada tahap akhir.

Radius: input/button 10 px, card 12 px, overlay 16 px. Spacing skala 4/8 dengan gap 16/24 dan padding halaman 32 desktop / 16 mobile. Ikon Lucide outline, stroke 2 px, ukuran utama 20 px. Button 44 px, control berlabel, focus 2 px + offset 2 px. Sidebar sekitar 240 px, topbar min. 64 px. Di bawah 1024 px sidebar menjadi drawer; bottom navigation bukan default.

Kontras normal minimal 4.5:1, teks besar 3:1, informasi kontrol penting 3:1 terhadap latar relevan; periksa komposit kaca sebenarnya. Status selalu teks/ikon, bukan warna saja. Semua layar tersedia desktop 1440 dan mobile 390, diperiksa juga 360; tablet 768 beradaptasi. Print/PDF terang dan solid meskipun tema layar gelap.

7. DATA CONTOH DAN KONSISTENSI
Gunakan fixture fiktif berlabel “Data contoh — bukan rekomendasi aktual”. Customer Nadia Putri, admin Geisar (akun contoh), mitra Dimas (akun contoh). Semua kontak dan properti fiktif, bukan orang/listing nyata.
- #LQ-0261 Kopi Sudut — takeaway, brief lengkap, sudah bayar, menunggu pilihan area dari admin.
- #LQ-0254 Ruang Kopi — dine-in, report terbit, konsultasi menunggu koordinasi.
- #LQ-0264 Kopi Jalan — takeaway, menunggu pembayaran.
Gunakan ID, konsep, nama, sumber dan status yang sama saat objek muncul di role lain. Variasi skenario diberi nama jelas, bukan mencampur state dalam satu screenshot. Waktu ditampilkan WIB; tanggal contoh dan tenggat harus konsisten dan berlabel ilustratif. Jangan menampilkan fake testimonial, rating, pelanggan, prediksi atau “data realtime” tanpa dasar.

8. HASIL YANG DIHARAPKAN
UI/UX per use case: layar masuk, input/tindakan, hasil, state gagal/kosong/loading, dan tujuan berikutnya. Gunakan komponen reusable, label Bahasa Indonesia jelas, tabel/form/peta/detail yang benar-benar menyampaikan tugas. Jika koneksi prototype didukung, tautkan CTA ke layar tujuan; bila belum, catat koneksinya. Jangan mengklaim backend/auth/payment/file download sudah terintegrasi.

Ada 24 use case: UC-P01–P09, UC-A01–A09 dan UC-M01–M06. Semua harus mempunyai layar/section yang dapat diidentifikasi; tidak cukup hanya disebut dalam paragraf atau satu dashboard generik. Daftar layar per tahap pada prompt berikut adalah usulan desain untuk merepresentasikan use case PRD, bukan keputusan baru mengubah flow/otoritas.

TUGAS PROMPT 0
Pahami konteks ini dulu. Jawab ringkasan sistem, tiga role dan batas akses, alur utama, arah glassmorphism dan rencana kelompok layar. Catat pertanyaan/keterbatasan aset yang nyata. Jangan membangun seluruh UI atau landing pada tahap konteks. Setelah itu tunggu Prompt 1 yang langsung meminta workspace pelanggan setelah login.
```

## Prompt 1 — Workspace pelanggan dan pusat tindakan

```text
Lanjutkan desain LokasiQ dalam proyek Stitch yang sama, dengan konteks Prompt 0 dan design system yang sama. Buat UI/UX untuk kelompok berikut, bukan ringkasan tulisan saja. Gunakan ID layar untuk menandai hasil; seluruh isi antarmuka berbahasa Indonesia.

CAKUPAN USE CASE: UC-P05

BUAT DAHULU
C-01 Dashboard pelanggan sudah login: sidebar Dashboard/Pesanan/Laporan/Konsultasi/Bantuan/Pengaturan, topbar kaca, profil Nadia Putri dan pemilih tema. Tampilkan pesanan aktif, panel Perlu Tindakan, deadline WIB serta konsultasi terdekat. Angka ringkasan berasal dari fixture, bukan grafik bisnis dekoratif.
C-02 Pesanan Saya: tabel ID/nama/konsep/tahap/deadline/next action dengan pencarian, filter, pagination dan empty-filter. Tombol Buat Rencana Baru mengarah wizard, bukan penjualan paket.
C-03 Detail Pesanan: breadcrumb, ID, ringkasan brief, status per objek, deadline, timeline dan next action. Panel/tabs untuk kebutuhan, area, progres, pesan dan laporan sesuai state; bukan semuanya selalu tersedia.

ALUR
Masuk sebagai customer → C-01 → klik #LQ-0261 pada tabel/Perlu Tindakan → C-03 → Pilih Area (C-10, tahap berikutnya). Klik #LQ-0254 → Baca Laporan (C-12). #LQ-0264 menawarkan Lihat Pembayaran (C-08), tidak membuka report.

STATE
Belum ada pesanan, hasil filter kosong, loading, gagal muat/retry, beberapa pesanan dengan konsep berbeda, akses ditolak ke order lain. Buat default dashboard setelah login sebagai hasil pertama, tanpa landing, hero atau halaman specimen design system.

KETENTUAN OUTPUT
Lengkapi layar/panel yang disebut, modal/state penting, entry dan koneksi tujuan. Pertahankan ID/order dan data yang konsisten lintas role. Desktop 1440 + mobile 390, Light + Dark, komponen reusable dari DS. Topbar/panel peta memakai glassmorphism classy, teks/form/tabel/report solid. Tampilkan loading/empty/error, validasi dan alasan aksi terblokir sesuai relevansi. Bila font Charoe belum tersedia, laporkan pada catatan review. Sebut screen ID yang sudah dibuat dan yang masih kurang; jangan mengklaim seluruh sistem selesai setelah satu dashboard.

```

Skenario PRD terkait: AC-12, AC-35.

## Prompt 2 — Akun, autentikasi, profil dan pengaturan

```text
Lanjutkan desain LokasiQ dalam proyek Stitch yang sama, dengan konteks Prompt 0 dan design system yang sama. Buat UI/UX untuk kelompok berikut, bukan ringkasan tulisan saja. Gunakan ID layar untuk menandai hasil; seluruh isi antarmuka berbahasa Indonesia.

CAKUPAN USE CASE: UC-P01

LAYAR
G-01 Masuk: email/password, show password, tautan reset, submit, error generik yang jelas. Tidak ada pilihan role untuk menaikkan izin.
G-02 Registrasi Customer: field minimum yang diperlukan, validasi dan state berhasil/perlu verifikasi.
G-03 Pemulihan Akun: request reset, cek email simulasi, reset dan hasil; state link tidak valid/kedaluwarsa. Jangan mengklaim email nyata dikirim oleh desain.
C-04 Profil/Pengaturan: nama/email, perubahan yang memerlukan verifikasi sesuai implementasi, tema Terang/Gelap/Ikuti perangkat dan keluar akun. Jangan menambahkan field pribadi yang tidak dibutuhkan.

ALUR
Pengunjung atau sesi habis → G-01 → jika belum akun G-02 → verifikasi yang diperlukan → C-01. Sudah masuk → profil → C-04 → simpan → kembali halaman asal. Setelah logout/sesi habis, konten privat tidak tampil. Undangan partner dari admin memakai login yang sama dengan role terdaftar, bukan registrasi mitra publik.

STATE
Default/filled/focus/error/submitting, password salah, email tidak valid, profil read-only saat proses, save gagal dengan isian tetap, sesi habis dan pemulihan draft milik akun yang benar. Auth screen adalah form aplikasi yang ringkas, tidak membutuhkan hero pemasaran.

KETENTUAN OUTPUT
Lengkapi layar/panel yang disebut, modal/state penting, entry dan koneksi tujuan. Pertahankan ID/order dan data yang konsisten lintas role. Desktop 1440 + mobile 390, Light + Dark, komponen reusable dari DS. Topbar/panel peta memakai glassmorphism classy, teks/form/tabel/report solid. Tampilkan loading/empty/error, validasi dan alasan aksi terblokir sesuai relevansi. Bila font Charoe belum tersedia, laporkan pada catatan review. Sebut screen ID yang sudah dibuat dan yang masih kurang; jangan mengklaim seluruh sistem selesai setelah satu dashboard.

```

Skenario PRD terkait: AC-21.

## Prompt 3 — Brief kebutuhan dan draf

```text
Lanjutkan desain LokasiQ dalam proyek Stitch yang sama, dengan konteks Prompt 0 dan design system yang sama. Buat UI/UX untuk kelompok berikut, bukan ringkasan tulisan saja. Gunakan ID layar untuk menandai hasil; seluruh isi antarmuka berbahasa Indonesia.

CAKUPAN USE CASE: UC-P02

LAYAR
C-05 Wizard Kebutuhan, satu layar dengan state tiap langkah:
1 Konsep: tepat satu takeaway atau dine-in.
2 Target pelanggan, kota/cakupan Jabodetabek dan preferensi geografis; boleh belum tahu zona.
3 Budget sewa tahunan (bukan total modal), luas dan kebutuhan operasional sesuai konsep.
4 Kriteria Wajib versus Preferensi, misalnya fasilitas/akses; dampaknya dijelaskan.
C-06 Review Brief: nilai yang diisi, edit per bagian, label versi/draft dan Lanjut ke Ringkasan Pesanan. Tambahkan daftar draft untuk melanjutkan rencana tersimpan.

ALUR
C-01/C-02 → Buat Rencana Baru → C-05 → Simpan Draf atau lanjut → C-06 → checkout C-07. Sebelum mengisi harus login; belum ada pemilihan zona hasil rekomendasi pada tahap ini. Pilihan zona dilakukan sesudah bayar.

STATE
Kosong/tersimpan/memuat/gagal simpan, langkah belum lengkap, angka tidak valid, satuan sewa terlihat, edit review, kebutuhan berubah setelah pembayaran diarahkan Ajukan Perubahan dan tidak menimpa brief. Tampilkan status Draf tersimpan secara jujur. Form mobile satu kolom, stepper terbaca; mitra yang menentukan bobot, bukan pelanggan.

KETENTUAN OUTPUT
Lengkapi layar/panel yang disebut, modal/state penting, entry dan koneksi tujuan. Pertahankan ID/order dan data yang konsisten lintas role. Desktop 1440 + mobile 390, Light + Dark, komponen reusable dari DS. Topbar/panel peta memakai glassmorphism classy, teks/form/tabel/report solid. Tampilkan loading/empty/error, validasi dan alasan aksi terblokir sesuai relevansi. Bila font Charoe belum tersedia, laporkan pada catatan review. Sebut screen ID yang sudah dibuat dan yang masih kurang; jangan mengklaim seluruh sistem selesai setelah satu dashboard.

```

Skenario PRD terkait: AC-01, AC-02, AC-35.

## Prompt 4 — Pembelian layanan dan status pembayaran

```text
Lanjutkan desain LokasiQ dalam proyek Stitch yang sama, dengan konteks Prompt 0 dan design system yang sama. Buat UI/UX untuk kelompok berikut, bukan ringkasan tulisan saja. Gunakan ID layar untuk menandai hasil; seluruh isi antarmuka berbahasa Indonesia.

CAKUPAN USE CASE: UC-P03

LAYAR
C-07 Ringkasan Pembelian dalam aplikasi: konsep dan brief lengkap, satu paket, maksimal tiga properti total/minimum dua, report dan konsultasi 30 menit; total serta komponen pencarian/analisis/konsultasi, cakupan dan ketentuan refund/pembatalan, persetujuan sebelum bayar. Ini checkout order, bukan pricing page tiga tier.
C-08 Status Pembayaran: menunggu instruksi pembayaran, sedang diperiksa, berhasil terverifikasi, gagal/kedaluwarsa; referensi dan next action sesuai hasil.
C-09 Layanan Belum Dapat Dibeli: harga belum ditetapkan/kapasitas penuh/kesiapan belum lengkap, alasan dan daftar tunggu/simpan draft. Jangan membuat pembayaran aktif jika harga belum ada.

ALUR
C-06 → C-07 → konfirmasi ketentuan/harga yang sah → C-08 → hanya setelah status server terverifikasi: C-03 menyiapkan rekomendasi area. Pending/gagal tidak memulai kerja. Untuk prototype tampilkan fixture sudah bayar agar flow lain dapat dilihat tanpa mengarang harga final.

STATE
Harga placeholder bukan Rp0, perubahan katalog tidak mengubah order lama, proses submit ganda diblokir, redirect sukses belum berarti settled, pembayaran sukses tambahan/terlambat ditandai perlu rekonsiliasi tanpa membuat order/SLA baru. Hak refund/perhitungan aktual adalah backend; desain menunjukkan status dan pesan yang tepat.

KETENTUAN OUTPUT
Lengkapi layar/panel yang disebut, modal/state penting, entry dan koneksi tujuan. Pertahankan ID/order dan data yang konsisten lintas role. Desktop 1440 + mobile 390, Light + Dark, komponen reusable dari DS. Topbar/panel peta memakai glassmorphism classy, teks/form/tabel/report solid. Tampilkan loading/empty/error, validasi dan alasan aksi terblokir sesuai relevansi. Bila font Charoe belum tersedia, laporkan pada catatan review. Sebut screen ID yang sudah dibuat dan yang masih kurang; jangan mengklaim seluruh sistem selesai setelah satu dashboard.

```

Skenario PRD terkait: AC-03, AC-19, AC-20, AC-35, AC-42.

## Prompt 5 — Pemilihan area, progres dan klarifikasi

```text
Lanjutkan desain LokasiQ dalam proyek Stitch yang sama, dengan konteks Prompt 0 dan design system yang sama. Buat UI/UX untuk kelompok berikut, bukan ringkasan tulisan saja. Gunakan ID layar untuk menandai hasil; seluruh isi antarmuka berbahasa Indonesia.

CAKUPAN USE CASE: UC-P04, UC-P05

LAYAR
C-10 Rekomendasi/Pilih Area: tampil hanya setelah admin mengirim. Peta zona komersial + daftar kandidat yang sinkron, kota, alasan, indikator/sumber/tanggal, keterbatasan dan checkbox pilihan. Batas jumlah area berupa konfigurasi; maksimal tiga area masih usulan, jangan jadikan ketentuan final baru. Modal review pilihan → konfirmasi.
C-11 Percakapan Customer–Admin pada order: penulis, waktu, audience, teks/lampiran sesuai izin, composer dan status kirim/retry.
Lengkapi panel Progres C-03: tahap menyiapkan area, menunggu pilihan, pencarian dan review, deadline asli dan aksi yang diperlukan.

ALUR
Payment sah → C-03 menunggu rekomendasi → admin kirim → customer mendapat tindakan Pilih Area → C-10 → pilih/review/konfirmasi → C-03 pencarian properti. Customer bertanya melalui C-11; admin tidak memilihkan atau memperpanjang tenggat sepihak.

STATE
Kandidat internal belum dikirim, bukti area kurang, lokasi lintas kota, peta gagal dengan daftar tetap usable, pilihan belum ada/tersimpan, deadline lewat setelah pemberitahuan menuju hak refund, kirim pesan pending/gagal. Jangan pause timer layanan otomatis; gunakan tanggal/jam WIB konkret. Kanal internal admin–mitra sama sekali tidak muncul pada customer.

KETENTUAN OUTPUT
Lengkapi layar/panel yang disebut, modal/state penting, entry dan koneksi tujuan. Pertahankan ID/order dan data yang konsisten lintas role. Desktop 1440 + mobile 390, Light + Dark, komponen reusable dari DS. Topbar/panel peta memakai glassmorphism classy, teks/form/tabel/report solid. Tampilkan loading/empty/error, validasi dan alasan aksi terblokir sesuai relevansi. Bila font Charoe belum tersedia, laporkan pada catatan review. Sebut screen ID yang sudah dibuat dan yang masih kurang; jangan mengklaim seluruh sistem selesai setelah satu dashboard.

```

Skenario PRD terkait: AC-01, AC-05, AC-09, AC-14, AC-24.

## Prompt 6 — Laporan, properti, versi, PDF dan koreksi

```text
Lanjutkan desain LokasiQ dalam proyek Stitch yang sama, dengan konteks Prompt 0 dan design system yang sama. Buat UI/UX untuk kelompok berikut, bukan ringkasan tulisan saja. Gunakan ID layar untuk menandai hasil; seluruh isi antarmuka berbahasa Indonesia.

CAKUPAN USE CASE: UC-P06

LAYAR
C-12 Daftar/Detail Laporan Terbit: order/konsep/versi/tanggal, ringkasan 2–3 unit berbeda, map/list dan perbandingan harga sewa/tahun, luas, verifikasi, mandatory checks, skor kesesuaian jika sah, alasan/tradeoff. Minimal dua cukup; properti ketiga tidak wajib.
C-13 Detail Properti dan Penjelasan Skor: bukti/sumber/waktu, fasilitas, kontak yang boleh dibagikan atau tautan listing; panel bobot, nilai mentah, normalisasi, radius garis lurus 500 m/1 km dan batas data. Skor tidak menutupi hard filter; nilai kosong tidak menjadi nol dan dapat memblokir ranking.
C-14 Riwayat Versi dan Preview Cetak/PDF: pilih versi, tanggal, alasan koreksi, materi web/PDF yang sama. Print solid terang; jika hanya preview jangan menyebut file berhasil diunduh.
C-15 Ajukan Koreksi: fakta/ketidaksesuaian brief, bagian laporan, uraian dan bukti. Perubahan preferensi ditinjau terpisah; koreksi tidak memakai hak pengganti.

ALUR
Notifikasi laporan terbit/C-03 → C-12 → bandingkan/buka C-13 → survei diatur customer. C-12 → C-14 atau C-15 → tiket → admin memperbaiki bukti → mitra menerbitkan revisi → versi baru C-12/C-14.

STATE
Belum terbit/tidak berizin, data/score belum tersedia, tie score, satu unit tiga iklan tetap satu, peta gagal, PDF loading/gagal, kontak tidak boleh dibagikan, data katalog berubah tetapi snapshot lama tetap. Gunakan contoh properti berlabel fiktif; tidak ada tombol booking/bayar sewa.

KETENTUAN OUTPUT
Lengkapi layar/panel yang disebut, modal/state penting, entry dan koneksi tujuan. Pertahankan ID/order dan data yang konsisten lintas role. Desktop 1440 + mobile 390, Light + Dark, komponen reusable dari DS. Topbar/panel peta memakai glassmorphism classy, teks/form/tabel/report solid. Tampilkan loading/empty/error, validasi dan alasan aksi terblokir sesuai relevansi. Bila font Charoe belum tersedia, laporkan pada catatan review. Sebut screen ID yang sudah dibuat dan yang masih kurang; jangan mengklaim seluruh sistem selesai setelah satu dashboard.

```

Skenario PRD terkait: AC-02, AC-04, AC-05, AC-06, AC-07, AC-08, AC-12, AC-13, AC-14, AC-26, AC-27, AC-36, AC-38.

## Prompt 7 — Konsultasi pelanggan dan hak jadwal ulang

```text
Lanjutkan desain LokasiQ dalam proyek Stitch yang sama, dengan konteks Prompt 0 dan design system yang sama. Buat UI/UX untuk kelompok berikut, bukan ringkasan tulisan saja. Gunakan ID layar untuk menandai hasil; seluruh isi antarmuka berbahasa Indonesia.

CAKUPAN USE CASE: UC-P07

LAYAR
C-16 Daftar/Detail Konsultasi: order, mitra, report terkait, durasi 30 menit, WIB, status dan ringkasan. Tautan sesi privat hanya pada order sendiri.
C-17 Usulan dan Konfirmasi Waktu: pilihan waktu/alternatif, status koordinasi admin, persetujuan kedua pihak; slot yang dipilih belum otomatis confirmed.
C-18 Perubahan Jadwal/No-show: alasan, waktu pemberitahuan, jadwal sebelumnya/baru dan ringkasan hak. Tampilkan dua kuota terpisah: satu reschedule biasa ≥24 jam; satu pengecualian customer terlambat/<24 jam/no-show.

ALUR
Report terbit → Ajukan Waktu pada C-16 → C-17 → admin koordinasi customer/mitra → jadwal terkonfirmasi → sesi terlaksana dan ringkasan. Usulan ulang baru memakai hak saat pengganti terkonfirmasi. Jika mitra batal/no-show, customer memilih jadwal baru gratis atau refund komponen konsultasi; kuota customer tetap utuh.

STATE
Menunggu koordinasi, usulan/confirmed, permintaan reschedule tepat 24 jam dan kurang dari 24 jam, pengecualian habis, partner failure, customer no-show, sesi selesai dengan bukti, belum ada ringkasan. Waktu berlalu tidak otomatis selesai. No-show berulang sesudah pengecualian habis diarahkan admin tanpa sanksi rekaan. Jangan membuat sistem booking konsultasi otomatis yang melewati koordinasi admin.

KETENTUAN OUTPUT
Lengkapi layar/panel yang disebut, modal/state penting, entry dan koneksi tujuan. Pertahankan ID/order dan data yang konsisten lintas role. Desktop 1440 + mobile 390, Light + Dark, komponen reusable dari DS. Topbar/panel peta memakai glassmorphism classy, teks/form/tabel/report solid. Tampilkan loading/empty/error, validasi dan alasan aksi terblokir sesuai relevansi. Bila font Charoe belum tersedia, laporkan pada catatan review. Sebut screen ID yang sudah dibuat dan yang masih kurang; jangan mengklaim seluruh sistem selesai setelah satu dashboard.

```

Skenario PRD terkait: AC-18, AC-29, AC-30, AC-32, AC-34, AC-41.

## Prompt 8 — Pembatalan, refund, tenggat dan pencarian pengganti

```text
Lanjutkan desain LokasiQ dalam proyek Stitch yang sama, dengan konteks Prompt 0 dan design system yang sama. Buat UI/UX untuk kelompok berikut, bukan ringkasan tulisan saja. Gunakan ID layar untuk menandai hasil; seluruh isi antarmuka berbahasa Indonesia.

CAKUPAN USE CASE: UC-P08, UC-P09

LAYAR
C-19 Pusat Bantuan/Tiket Saya: tiket per order dengan tipe, alasan, state, tanggal dan next action.
C-20 Pembatalan/Refund: kebutuhan/versi ketentuan, tahap kerja, alasan dan komponen. Sebelum pencarian benar-benar mulai: penuh; sesudahnya admin menilai komponen yang belum dikerjakan. Tampilkan perhitungan jika tersedia, bukan persentase prorata rekaan.
C-21 Laporan Terlambat: deadline asli/keterlambatan, pilihan refund penuh atau tenggat baru yang disetujui customer, konsekuensi dan konfirmasi. Menunggu keputusan bukan perpanjangan otomatis.
C-22 Pengganti Properti: jumlah tersedia saat laporan/kini, bukti, batas tujuh hari dari laporan pertama dan kelayakan; ajukan → diverifikasi → upaya dimulai → hasil.
C-23 Detail Refund: pemicu, nominal komponen dari checkout, status diperiksa/disetujui admin, provider processing, berhasil/gagal/perlu tindak lanjut; histori dan alasan jelas.

ALUR
C-03/C-12 → C-19 → tipe kasus → C-20/21/22 → request → admin memeriksa → hasil ke C-19/C-23. Pengganti satu upaya bila tersedia <2 dalam tujuh hari; klaim ditolak tidak menghabiskan hak. Jika upaya gagal memulihkan minimal dua, refund komponen pencarian. Perubahan versi report tidak mereset support window.

STATE
Eligible/tidak eligible dengan alasan, menunggu persetujuan, jadwal/tenggat belum disetujui, request berulang, kuota pengganti habis, di luar window, hasil provider belum pasti/gagal. Harga kosong tetap placeholder. Full refund setelah sebagian berarti hanya sisa; dukungan awal gagal minimum tetap mempertahankan hak penuh yang berlaku. Refund konsultasi tidak menghapus report.

KETENTUAN OUTPUT
Lengkapi layar/panel yang disebut, modal/state penting, entry dan koneksi tujuan. Pertahankan ID/order dan data yang konsisten lintas role. Desktop 1440 + mobile 390, Light + Dark, komponen reusable dari DS. Topbar/panel peta memakai glassmorphism classy, teks/form/tabel/report solid. Tampilkan loading/empty/error, validasi dan alasan aksi terblokir sesuai relevansi. Bila font Charoe belum tersedia, laporkan pada catatan review. Sebut screen ID yang sudah dibuat dan yang masih kurang; jangan mengklaim seluruh sistem selesai setelah satu dashboard.

```

Skenario PRD terkait: AC-08, AC-09, AC-10, AC-11, AC-15, AC-16, AC-17, AC-19, AC-28, AC-31, AC-40, AC-41, AC-42.

## Prompt 9 — Admin: katalog, akun mitra, paket dan kapasitas

```text
Lanjutkan desain LokasiQ dalam proyek Stitch yang sama, dengan konteks Prompt 0 dan design system yang sama. Buat UI/UX untuk kelompok berikut, bukan ringkasan tulisan saja. Gunakan ID layar untuk menandai hasil; seluruh isi antarmuka berbahasa Indonesia.

CAKUPAN USE CASE: UC-A01

LAYAR
A-01 Dashboard Admin: antrean tugas/deadline/eskalasi dan ringkasan berbasis fixture. Shell admin dengan kelompok Pesanan, Katalog, Mitra, Konsultasi, Dukungan/Refund, Pengaturan; usulan navigasi ini bukan perubahan role.
A-02 Katalog Area: list/form nama zona, batas, sumber/konteks/atribusi, versi dan aktif/arsip. Perubahan bentuk membuat versi baru.
A-03 Katalog Properti & Listing: identitas unit fisik, koordinat/ketepatan, banyak sumber URL/kontak, harga/satuan/luas/fasilitas, izin membagikan kontak dan pemeriksaan duplikat. Unit berbeda di gedung yang sama dapat berbeda.
A-04 Akun Mitra: undangan, profil/konsep/kompetensi, status aktif, ketersediaan dan kapasitas; bukan pendaftaran publik/promosi jasa.
A-05 Paket/Kapasitas: satu katalog paket dengan total dan komponen pencarian/analisis/konsultasi, ketentuan versi, kesiapan jual dan batas antrean. Harga belum disepakati tetap placeholder. Akun admin hanya satu pemilik.

ALUR
Admin masuk → A-01 → katalog/list → tambah/edit → review/simpan → list berubah untuk penggunaan baru. Menonaktifkan/arsip tidak menghapus bukti order/report lama. Akun mitra diundang → status undangan terlihat → partner masuk sebagai role terdaftar. Harga/kesiapan/capacity belum sah memblokir checkout customer.

STATE
Empty/search/no results/loading/error/conflict, data wajib kurang, sumber belum boleh dipakai, kontak privat, dugaan duplikat dan arsip. Tidak ada angka bisnis/testimoni palsu. Buat per-subhalaman secara berurutan jika seluruh kelompok belum selesai; jangan mengganti form yang belum dibuat dengan satu card ringkasan generik.

KETENTUAN OUTPUT
Lengkapi layar/panel yang disebut, modal/state penting, entry dan koneksi tujuan. Pertahankan ID/order dan data yang konsisten lintas role. Desktop 1440 + mobile 390, Light + Dark, komponen reusable dari DS. Topbar/panel peta memakai glassmorphism classy, teks/form/tabel/report solid. Tampilkan loading/empty/error, validasi dan alasan aksi terblokir sesuai relevansi. Bila font Charoe belum tersedia, laporkan pada catatan review. Sebut screen ID yang sudah dibuat dan yang masih kurang; jangan mengklaim seluruh sistem selesai setelah satu dashboard.

```

Skenario PRD terkait: AC-20, AC-21, AC-35, AC-36, AC-38.

## Prompt 10 — Admin: order, review area, penugasan dan verifikasi

```text
Lanjutkan desain LokasiQ dalam proyek Stitch yang sama, dengan konteks Prompt 0 dan design system yang sama. Buat UI/UX untuk kelompok berikut, bukan ringkasan tulisan saja. Gunakan ID layar untuk menandai hasil; seluruh isi antarmuka berbahasa Indonesia.

CAKUPAN USE CASE: UC-A02, UC-A03, UC-A04, UC-A05

LAYAR
A-06 Daftar/Detail Order Operasional: filter tahap/deadline/partner, brief snapshot, price/work logs, status per objek, timeline, kendala dan next action. Catat awal/selesai komponen ketika kerja sebenarnya dimulai, bukan backdate untuk mengurangi refund.
A-07 Review/Kirim Area: kandidat sistem, bukti/indikator/sumber/keterbatasan, peta, alasan dan preview customer. “Kirim Rekomendasi” setelah review; admin tidak memilihkan area final.
A-08 Offer/Penugasan: pilih partner qualified/tersedia, preview cakupan tugas/deadline/expiry, status accepted/declined/expired/revoked, antrean tawaran berurutan dan eskalasi. Hanya satu assignment aktif; yang lama tetap ada sebagai histori.
A-09 Kandidat & Verifikasi Order: pilih unit katalog → listing sumber → form konfirmasi per order: pihak yang menjawab, waktu/metode, tersedia/belum terkonfirmasi/tidak tersedia, harga, mandatory checks dan bukti privat. Verifikasi order A tidak meloloskan order B otomatis.

ALUR
Paid order A-06 → A-07 kirim → customer memilih → catat awal pencarian A-06 → A-09 cari/konfirmasi → data siap review. A-08 offer berjalan paralel sesuai kesiapan; reject/expire menawarkan partner berikutnya tanpa pause SLA. Data siap diserahkan ke mitra; admin tidak punya tombol publish report.

STATE
Customer belum memilih/tenggat lewat, rekomendasi terlambat, partner tak tersedia atau offer lama diterima, hanya satu kandidat lolos, bukti sumber kurang, verifikasi kedaluwarsa menurut konfigurasi, unit duplikat, data berubah dan assignment dicabut. Pencabutan mencabut akses operasional partner, bukan menghapus atribusi. Otorisasi dan concurrency nyata adalah backend; desain menyediakan button/pesan/state yang benar.

KETENTUAN OUTPUT
Lengkapi layar/panel yang disebut, modal/state penting, entry dan koneksi tujuan. Pertahankan ID/order dan data yang konsisten lintas role. Desktop 1440 + mobile 390, Light + Dark, komponen reusable dari DS. Topbar/panel peta memakai glassmorphism classy, teks/form/tabel/report solid. Tampilkan loading/empty/error, validasi dan alasan aksi terblokir sesuai relevansi. Bila font Charoe belum tersedia, laporkan pada catatan review. Sebut screen ID yang sudah dibuat dan yang masih kurang; jangan mengklaim seluruh sistem selesai setelah satu dashboard.

```

Skenario PRD terkait: AC-01, AC-02, AC-04, AC-05, AC-08, AC-09, AC-16, AC-22, AC-23, AC-28, AC-33, AC-36, AC-37, AC-39.

## Prompt 11 — Admin: dua kanal percakapan dan pemeriksaan refund

```text
Lanjutkan desain LokasiQ dalam proyek Stitch yang sama, dengan konteks Prompt 0 dan design system yang sama. Buat UI/UX untuk kelompok berikut, bukan ringkasan tulisan saja. Gunakan ID layar untuk menandai hasil; seluruh isi antarmuka berbahasa Indonesia.

CAKUPAN USE CASE: UC-A06, UC-A07

LAYAR
A-10 Percakapan Order: “Customer–Admin” terpisah dari “Internal Admin–Mitra”, audience badge selalu terlihat, penulis/waktu/attachment/status kirim. Draft pesan/lampiran tidak terbawa diam-diam saat pindah kanal. Mitra tidak membaca kanal customer dan customer tidak membaca internal.
A-11 Antrean Refund/Pembatalan: filter pemicu/status/order, nominal/komponen atau placeholder, hasil eligibility dan prioritas tindakan.
A-12 Pemeriksaan/Persetujuan Refund: payment asal, komponen checkout yang terkunci, bukti/log kerja, nominal usulan, refund sebelumnya, reservasi yang belum selesai, saldo/alokasi tersisa, alasan, persetujuan admin dan status provider.

ALUR
Request/sistem menandai eligible → A-11 → A-12 admin periksa → konfirmasi persetujuan dengan nominal/konsekuensi → request provider → hasil. Request tidak dikirim sebelum approval. Pengembalian penuh setelah sebagian hanya mengembalikan sisa. Provider belum pasti masuk rekonsiliasi; retry memakai identitas refund sama.

STATE
Menunggu data/approval, nominal belum diketahui sehingga aksi terblokir, approved, provider pending, gagal/hasil belum pasti, berhasil, duplicate request atau saldo sudah dialokasikan. Jangan menampilkan uang masuk hanya karena admin menyetujui. Perhitungan yang sah bukan harga katalog terkini. Surat/pesan sistem tidak mengubah hak customer tanpa persetujuan. Gunakan layout tabel/drawer review, bukan dashboard keuangan komersial generik.

KETENTUAN OUTPUT
Lengkapi layar/panel yang disebut, modal/state penting, entry dan koneksi tujuan. Pertahankan ID/order dan data yang konsisten lintas role. Desktop 1440 + mobile 390, Light + Dark, komponen reusable dari DS. Topbar/panel peta memakai glassmorphism classy, teks/form/tabel/report solid. Tampilkan loading/empty/error, validasi dan alasan aksi terblokir sesuai relevansi. Bila font Charoe belum tersedia, laporkan pada catatan review. Sebut screen ID yang sudah dibuat dan yang masih kurang; jangan mengklaim seluruh sistem selesai setelah satu dashboard.

```

Skenario PRD terkait: AC-15, AC-19, AC-24, AC-28, AC-31, AC-39, AC-40.

## Prompt 12 — Admin: konsultasi, koreksi dan pencarian pengganti

```text
Lanjutkan desain LokasiQ dalam proyek Stitch yang sama, dengan konteks Prompt 0 dan design system yang sama. Buat UI/UX untuk kelompok berikut, bukan ringkasan tulisan saja. Gunakan ID layar untuk menandai hasil; seluruh isi antarmuka berbahasa Indonesia.

CAKUPAN USE CASE: UC-A08, UC-A09

LAYAR
A-13 Koordinasi Konsultasi: list/kalender agenda dengan order/customer/partner dan WIB; detail usulan, persetujuan kedua pihak, confirmed, reschedule, hadir/selesai, partner/customer no-show dan ringkasan. Tampilkan hak biasa/pengecualian terpisah dan sebab perubahan.
A-14 Tindak Lanjut Koreksi: tiket, versi report/brief acuan, fakta yang dipersoalkan, bukti lama/baru, permintaan perbaikan, kirim ke partner untuk review ulang. Admin tidak menerbitkan report sendiri.
A-15 Kelayakan/Upaya Pengganti: laporan pertama, batas tujuh hari, jumlah tersedia/bukti, kriteria awal, hasil klaim dan action Mulai Pencarian Pengganti. Upaya baru dicatat saat benar-benar ditugaskan/dimulai; kandidat tambahan dan progres dapat ditelusuri.

ALUR
Customer usul waktu → A-13 koordinasi partner → catat kedua persetujuan → confirmed → sesi/kehadiran/ringkasan; perubahan mengikuti sebab dan kuota. Customer koreksi → A-14 perbaiki bukti → partner review/publikasi revisi. Klaim pengganti → A-15 validasi → satu upaya → berhasil kembali ≥2 dengan review/report yang sesuai, atau gagal → A-12 refund pencarian.

STATE
Usulan belum disepakati, partner batal/no-show memberi pilihan customer jadwal baru/refund konsultasi, kuota customer terpisah, no-show berulang perlu admin, klaim ditolak tanpa memakai hak, upaya sudah digunakan, di luar window, pengganti gagal. Catatan kerja tidak mengubah brief/area/deadline tanpa persetujuan; koreksi tidak diperlakukan sebagai penggunaan upaya pengganti.

KETENTUAN OUTPUT
Lengkapi layar/panel yang disebut, modal/state penting, entry dan koneksi tujuan. Pertahankan ID/order dan data yang konsisten lintas role. Desktop 1440 + mobile 390, Light + Dark, komponen reusable dari DS. Topbar/panel peta memakai glassmorphism classy, teks/form/tabel/report solid. Tampilkan loading/empty/error, validasi dan alasan aksi terblokir sesuai relevansi. Bila font Charoe belum tersedia, laporkan pada catatan review. Sebut screen ID yang sudah dibuat dan yang masih kurang; jangan mengklaim seluruh sistem selesai setelah satu dashboard.

```

Skenario PRD terkait: AC-10, AC-11, AC-17, AC-18, AC-27, AC-29, AC-30, AC-32, AC-34, AC-41.

## Prompt 13 — Mitra: tawaran tugas, akses penugasan dan review bukti

```text
Lanjutkan desain LokasiQ dalam proyek Stitch yang sama, dengan konteks Prompt 0 dan design system yang sama. Buat UI/UX untuk kelompok berikut, bukan ringkasan tulisan saja. Gunakan ID layar untuk menandai hasil; seluruh isi antarmuka berbahasa Indonesia.

CAKUPAN USE CASE: UC-M01, UC-M02

LAYAR
M-01 Dashboard/Tawaran Mitra: hanya tawaran untuk akun ini, konsep, cakupan, tugas, deadline, expiry dan Terima/Tolak. Sebelum accepted hanya preview minimum.
M-02 Penugasan Aktif: list tugas yang diterima dan next action review/konsultasi, tanpa order lain atau harga paket customer.
M-03 Detail/Review Bukti: kebutuhan relevan termasuk budget sewa (bukan pembayaran jasa), zona pilihan customer, kandidat, mandatory checks, sumber/waktu verifikasi, keterbatasan dan Catatan Internal kepada admin.

ALUR
Admin offer A-08 → M-01 lihat preview → terima valid → M-02/M-03 → data lengkap menuju editor analisis M-04. Jika belum lengkap, tulis permintaan perbaikan internal → admin A-09/A-10 → bukti baru → review lagi. Reject/expiry memicu antrean berikut, bukan memperpanjang SLA.

STATE
Belum ada offer, offer expired/ditolak/sudah dialihkan, acceptance bersamaan dengan tugas lain, assignment dicabut, dokumen internal tanpa izin, bukti kurang/telah berubah. Partner tidak mencari/verifikasi listing sebagai pekerjaan utama, tidak approve refund dan tidak mengakses chat customer. Tampilan adalah workspace tugas dengan tabel/checklist, bukan profil jasa konsultan atau marketplace.

KETENTUAN OUTPUT
Lengkapi layar/panel yang disebut, modal/state penting, entry dan koneksi tujuan. Pertahankan ID/order dan data yang konsisten lintas role. Desktop 1440 + mobile 390, Light + Dark, komponen reusable dari DS. Topbar/panel peta memakai glassmorphism classy, teks/form/tabel/report solid. Tampilkan loading/empty/error, validasi dan alasan aksi terblokir sesuai relevansi. Bila font Charoe belum tersedia, laporkan pada catatan review. Sebut screen ID yang sudah dibuat dan yang masih kurang; jangan mengklaim seluruh sistem selesai setelah satu dashboard.

```

Skenario PRD terkait: AC-22, AC-23, AC-24, AC-33.

## Prompt 14 — Mitra: bobot, publikasi dan versi laporan

```text
Lanjutkan desain LokasiQ dalam proyek Stitch yang sama, dengan konteks Prompt 0 dan design system yang sama. Buat UI/UX untuk kelompok berikut, bukan ringkasan tulisan saja. Gunakan ID layar untuk menandai hasil; seluruh isi antarmuka berbahasa Indonesia.

CAKUPAN USE CASE: UC-M03, UC-M04, UC-M05

LAYAR
M-04 Editor Analisis: tabel indikator, bobot input numerik, satuan/radius, arah pengaruh, ambang/normalisasi, alasan/sumber; total bobot live. Rincian kandidat memuat nilai mentah, skor komponen, skor total yang dapat dijelaskan dan asumsi.
M-05 Review/Preview/Publikasi: checklist assignment aktif, 2–3 canonical units berbeda, mandatory checks lolos, tersedia terkonfirmasi, indikator sebanding/lengkap, bobot total 100%, review sesuai input versi terbaru. Preview mengikuti format report customer/PDF. Tombol Terbitkan Laporan hanya partner; tidak ada tahap approval admin tambahan.
M-06 Koreksi/Pengganti dan Versi: laporan lama, alasan/bukti perubahan, input baru, preview revisi dan publikasi versi baru setelah validasi. Riwayat tetap terbaca, report lama tidak ditimpa.

ALUR
M-03 bukti siap → M-04 bobot/metode → hitung/tinjau → M-05 review → konfirmasi publish → customer mendapat C-12 versi yang sama. Koreksi/pengganti dari A-14/A-15 → M-06 → review → versi baru. Bila data berubah setelah review, readiness lama dibatalkan dan pemeriksaan ulang diperlukan.

STATE
Total 99/100/101, bobot negatif, komponen wajib belum ada, indikator antar unit tidak sebanding, hard filter gagal meski skor tinggi, dua unit sudah cukup, skor seri, unit duplikat, review outdated, assignment revoked, publish pending/gagal/retry dan versi terbit. Tindakan berulang tidak membuat versi ganda. Jangan mereset tanggal report pertama atau jendela support tujuh hari. Tidak ada prediksi omzet, klaim trafik atau “AI menemukan lokasi terbaik”.

KETENTUAN OUTPUT
Lengkapi layar/panel yang disebut, modal/state penting, entry dan koneksi tujuan. Pertahankan ID/order dan data yang konsisten lintas role. Desktop 1440 + mobile 390, Light + Dark, komponen reusable dari DS. Topbar/panel peta memakai glassmorphism classy, teks/form/tabel/report solid. Tampilkan loading/empty/error, validasi dan alasan aksi terblokir sesuai relevansi. Bila font Charoe belum tersedia, laporkan pada catatan review. Sebut screen ID yang sudah dibuat dan yang masih kurang; jangan mengklaim seluruh sistem selesai setelah satu dashboard.

```

Skenario PRD terkait: AC-02, AC-04, AC-05, AC-06, AC-07, AC-08, AC-13, AC-25, AC-26, AC-27, AC-36, AC-38, AC-42.

## Prompt 15 — Mitra: ketersediaan dan pelaksanaan konsultasi

```text
Lanjutkan desain LokasiQ dalam proyek Stitch yang sama, dengan konteks Prompt 0 dan design system yang sama. Buat UI/UX untuk kelompok berikut, bukan ringkasan tulisan saja. Gunakan ID layar untuk menandai hasil; seluruh isi antarmuka berbahasa Indonesia.

CAKUPAN USE CASE: UC-M06

LAYAR
M-07 Agenda/Detail Konsultasi: pesanan/report yang ditugaskan, waktu WIB, 30 menit, status koordinasi/confirmed, tautan privat, penanggung jawab dan ringkasan. Partner mengonfirmasi ketersediaan, bukan otomatis mengunci jadwal customer.
M-08 Pelaksanaan/Perubahan Sesi: catatan konfirmasi, hadir/tidak hadir, batal dengan alasan, hasil sesi dan ringkasan untuk customer melalui prosedur layanan. Pengaturan menerima tawaran/ketersediaan dapat menjadi panel kecil pada profil tugas; tidak mengubah penugasan lama secara diam-diam.

ALUR
Admin A-13 koordinasi → partner M-07 mengonfirmasi → admin mencatat kesepakatan kedua pihak → confirmed → M-08 sesi terlaksana/ringkasan → C-16. Partner batal/no-show memberi customer pilihan jadwal baru atau refund konsultasi lewat admin, tidak langsung memotong kuota customer.

STATE
Usulan belum confirmed, partner berhalangan, perubahan belum disepakati, customer no-show, sesi selesai/ringkasan belum ada, revoked access. Lewat waktu bukan bukti layanan selesai. Tidak ada halaman pembayaran jasa pelanggan/approve refund pada partner.

KETENTUAN OUTPUT
Lengkapi layar/panel yang disebut, modal/state penting, entry dan koneksi tujuan. Pertahankan ID/order dan data yang konsisten lintas role. Desktop 1440 + mobile 390, Light + Dark, komponen reusable dari DS. Topbar/panel peta memakai glassmorphism classy, teks/form/tabel/report solid. Tampilkan loading/empty/error, validasi dan alasan aksi terblokir sesuai relevansi. Bila font Charoe belum tersedia, laporkan pada catatan review. Sebut screen ID yang sudah dibuat dan yang masih kurang; jangan mengklaim seluruh sistem selesai setelah satu dashboard.

```

Skenario PRD terkait: AC-18, AC-29, AC-30, AC-32, AC-34.

## Prompt 16 — Halaman publik dan pintu masuk layanan

```text
Lanjutkan desain LokasiQ dalam proyek Stitch yang sama, dengan konteks Prompt 0 dan design system yang sama. Buat UI/UX untuk kelompok berikut, bukan ringkasan tulisan saja. Gunakan ID layar untuk menandai hasil; seluruh isi antarmuka berbahasa Indonesia.

CAKUPAN USE CASE: Halaman publik pendamping; bukan pengganti 24 UC.

KERJAKAN SETELAH WORKSPACE/USE CASE DI ATAS
W-01 Landing page publik dengan navbar identitas/Cara Kerja/Contoh Laporan/Paket/FAQ/Masuk, hero coffee shop perkotaan dan panel kaca cuplikan peta/report. Ini satu-satunya konteks hero pemasaran; jangan mengubah dashboard menjadi landing. Ekstensi judul publik dapat memakai Charoe lebih besar secara proporsional (usulan 48–56 desktop / 32–36 mobile), tidak mengubah page-title workspace.
Isi: siapa yang dilayani (coffee shop pertama takeaway/dine-in di Jabodetabek), alur login/brief → bayar → area → riset/review → report → konsultasi, contoh output yang berlabel, satu paket dengan rincian komponen dan harga belum ditetapkan, FAQ batas verifikasi/support/refund, footer.
W-02 Contoh Laporan publik yang terpisah dari order privat; data fiktif dan keterbatasan jelas.
W-03 Daftar Tunggu/Kesiapan Layanan: bila harga/kapasitas/mitra/sumber belum siap jual, hindari payment aktif dan tawarkan daftar tunggu. Sukses form adalah desain/simulasi, bukan email nyata terkirim.

ALUR
W-01 Mulai Rencana Lokasi → G-01/G-02 → C-05, bukan langsung hasil properti. Masuk → dashboard sesuai role. W-02 tidak membocorkan order nyata. Tidak ada fake customer counts, testimonial, rating, tier langganan atau reservasi sewa. Survei fisik dilakukan customer. Jangan mengiklankan SLA yang belum lolos kesiapan pilot sebagai kepastian tanpa konteks ketentuan.

GLASS
Navbar/panel floating memakai tint, blur, highlight dan outline sesuai DS. Headline di atas foto mempunyai overlay charcoal yang cukup; laporan/form tetap solid. Buat mobile di mana kartu hero turun ke bawah dan CTA tidak menutupi isi. Halaman publik melengkapi produk, bukan menggantikan layar use case.

KETENTUAN OUTPUT
Lengkapi layar/panel yang disebut, modal/state penting, entry dan koneksi tujuan. Pertahankan ID/order dan data yang konsisten lintas role. Desktop 1440 + mobile 390, Light + Dark, komponen reusable dari DS. Topbar/panel peta memakai glassmorphism classy, teks/form/tabel/report solid. Tampilkan loading/empty/error, validasi dan alasan aksi terblokir sesuai relevansi. Bila font Charoe belum tersedia, laporkan pada catatan review. Sebut screen ID yang sudah dibuat dan yang masih kurang; jangan mengklaim seluruh sistem selesai setelah satu dashboard.

```

## Prompt 17 — audit seluruh use case, tema dan flow

```text
Audit seluruh UI/UX LokasiQ yang telah dibuat. Jangan hanya menyatakan selesai; gunakan inventaris layar dan matriks use case untuk menemukan kekurangan, lalu lengkapi yang belum ada tanpa merombak desain yang sudah konsisten.

CAKUPAN
Ada 24 use case PRD: 9 customer, 9 admin, 6 partner. Setiap UC harus menunjuk layar/panel yang nyata dengan entry, tindakan, hasil, next step, state alternatif dan role yang benar. Satu halaman bertab boleh melayani beberapa UC jika tiap tindakan dan state benar-benar didesain. Auth UC-P01 harus mencakup registrasi/login/profil, bukan hanya dashboard. Library/desain komponen saja bukan pemenuhan UC.

WALKTHROUGH LINTAS ROLE
Customer masuk → brief → checkout/payment → admin kirim zona → customer memilih → admin pencarian/verifikasi dan offer → partner accepted/review/bobot/publish → customer report → admin koordinasi consultation → partner/customer sesi → support/refund sesuai hak. Semua memakai ID order yang sama. Tidak ada role yang melewati otoritas PRD.

PERIKSA 42 SKENARIO AC DI CHECKLIST PENDAMPING
Skenario backend seperti callback/concurrency direpresentasikan melalui pending, blocked, duplicate/already processed dan hasil yang jelas; UI prototype tidak membuktikan transaksi database atau keamanan server sudah bekerja. Izin baca/attachment/versi/privacy tetap harus ditampilkan dengan tepat.

KOMPONEN DAN STATE
Semua input/button/tab/tabel/card/map/modal mempunyai state relevan: default, filled, hover/focus, selected, disabled dengan alasan, loading, empty, validation error, server/network error dan success yang benar. Tidak wajib membuat frame terpisah untuk setiap state kecil; gunakan varian/component state atau panel detail yang dapat diinspeksi. Error mempertahankan input. Empty database, hasil filter kosong dan error loading harus berbeda.

RESPONSIF, TEMA DAN GLASSMORPHISM
Semua layar utama mempunyai versi desktop 1440 dan mobile 390, adaptasi 768 dan periksa 360. Jangan mengecilkan kanvas desktop menjadi mobile. Sidebar drawer, isi tidak melebar, modal muat viewport, tabel punya alternatif/scroll lokal berlabel, target sentuh 44 px dan teks tidak hanya muncul saat hover.
Light dan Dark konsisten memakai token DS; menu Terang/Gelap/Ikuti perangkat mempertahankan draft/filter/selection. Pastikan Charoe Heritage Type untuk headline dan Poppins untuk isi/kontrol; jika font tidak termuat, laporkan mismatch/asset need, jangan klaim selesai tipografi.
Kaca harus terbaca sebagai frosted glass: backdrop, tint, blur, border dan highlight terkontrol, bukan transparansi acak atau gradient neon. Terapkan pada navigasi/panel peta sesuai konteks; data/form/report tetap solid. Uji kontras teks pada komposit, focus, keyboard, status label+ikon, fallback solid dan reduced motion.

HASIL AKHIR
Tampilkan inventaris role → screen ID → UC → state → koneksi tujuan, daftar state/layar yang belum dibuat, dan ringkasan yang sudah diverifikasi secara visual. Jangan menghapus kekurangan dari daftar hanya karena prompt sudah dikirim. Catat keterbatasan hotspot/prototyping jika tool tidak mendukung. Jangan mengklaim fitur backend atau payment nyata tersedia. Halaman publik tetap terpisah dari pengalaman setelah login.
```

## Matriks wajib: 24 use case → UI yang diminta

Inventaris ini adalah checklist hasil Stitch, bukan klaim bahwa layar sudah dihasilkan. Setiap baris harus dapat ditemukan pada layar nyata, termasuk state alternatif yang relevan.

| ID PRD | Role | Use case | Screen ID | Prompt |
| --- | --- | --- | --- | --- |
| UC-P01 | Pelanggan | Registrasi/login dan mengelola profil | G-01–03, C-04 | 2 |
| UC-P02 | Pelanggan | Mengisi dan menyimpan draf brief | C-05–06 | 3 |
| UC-P03 | Pelanggan | Membeli paket dan memantau pembayaran | C-07–09 | 4 |
| UC-P04 | Pelanggan | Memilih area rekomendasi | C-10 | 5 |
| UC-P05 | Pelanggan | Mengirim klarifikasi dan memantau pesanan | C-01–03, C-11 | 1, 5 |
| UC-P06 | Pelanggan | Membaca/mengunduh laporan dan meminta koreksi | C-12–15 | 6 |
| UC-P07 | Pelanggan | Mengusulkan waktu, mengonfirmasi dan mengikuti konsultasi | C-16–18 | 7 |
| UC-P08 | Pelanggan | Meminta pembatalan/refund atau memilih tenggat baru | C-19–21, C-23 | 8 |
| UC-P09 | Pelanggan | Meminta pencarian pengganti | C-19, C-22–23 | 8 |
| UC-A01 | Admin | Mengelola paket, katalog area, kapasitas dan akun mitra | A-02–05 | 9 |
| UC-A02 | Admin | Memantau pesanan, SLA dan tindak lanjut pelanggan | A-01, A-06 | 10 |
| UC-A03 | Admin | Meninjau/mengirim rekomendasi area | A-07 | 10 |
| UC-A04 | Admin | Menawarkan/mengganti penugasan dan memantau penawaran ulang | A-08 | 10 |
| UC-A05 | Admin | Mencari, memverifikasi dan menyerahkan data properti | A-09 | 10 |
| UC-A06 | Admin | Menjawab thread pelanggan dan catatan internal | A-10 | 11 |
| UC-A07 | Admin | Memeriksa/menyetujui refund dan pembatalan | A-11–12 | 11 |
| UC-A08 | Admin | Mengatur konsultasi, reschedule dan kasus tidak hadir | A-13 | 12 |
| UC-A09 | Admin | Menangani koreksi serta pencarian pengganti | A-14–15 | 12 |
| UC-M01 | Mitra | Meninjau dan menerima/menolak tawaran | M-01–02 | 13 |
| UC-M02 | Mitra | Meninjau data dan meminta perbaikan | M-03 | 13 |
| UC-M03 | Mitra | Menetapkan bobot dan menyusun analisis | M-04 | 14 |
| UC-M04 | Mitra | Menyetujui dan menerbitkan laporan | M-05 | 14 |
| UC-M05 | Mitra | Meninjau serta menerbitkan laporan koreksi/pengganti | M-06 | 14 |
| UC-M06 | Mitra | Mengonfirmasi jadwal, memberi konsultasi dan ringkasan | M-07–08 | 15 |

## Checklist pendamping: 42 skenario penerimaan PRD

Gunakan daftar ini saat Prompt 17, bukan sebagai pengganti layar. Untuk skenario transaksi/otorisasi server, desain menunjukkan state/pesan yang diperlukan; kelulusan UI tidak membuktikan backend telah aman atau idempoten.

| ID PRD | Skenario yang harus diperhitungkan desain | Prompt kelompok |
| --- | --- | --- |
| AC-01 | Pelanggan takeaway memilih area di dua kota berbeda di Jabodetabek. Pesanan diterima dalam satu paket, maksimal 3 properti total. | 3, 5, 10 |
| AC-02 | Pelanggan dine-in menetapkan luas dan budget wajib. Properti gagal salah satu batas tersebut tidak dihitung sebagai pemenuhan meski skor lainnya tinggi. | 3, 6, 10, 14 |
| AC-03 | Callback pembayaran diterima dua kali. Hanya satu pembayaran, pesanan, dan awal SLA yang dibuat. | 4 |
| AC-04 | Tidak ada konfirmasi dari pihak listing. Kandidat tetap belum terkonfirmasi dan tidak dihitung ke minimum 2. | 6, 10, 14 |
| AC-05 | Area tidak memiliki data POI yang memadai. Sistem menunjukkan keterbatasan, tidak menyimpulkan area bebas pesaing, dan tidak mengarang skor komponen. | 5, 6, 10, 14 |
| AC-06 | Mitra mencoba bobot total 110%, nilai negatif, atau formula berbeda antar kandidat. Penerbitan ditolak dengan penjelasan yang dapat diperbaiki. | 6, 14 |
| AC-07 | Terdapat dua properti lolos dan terkonfirmasi dengan indikator sebanding. Laporan boleh diterbitkan; properti ketiga tidak wajib ditambahkan. | 6, 14 |
| AC-08 | Hanya satu properti lolos hingga batas pengerjaan. Tanpa persetujuan perubahan kebutuhan, pesanan tidak ditandai terpenuhi dan refund penuh diproses. | 6, 8, 10, 14 |
| AC-09 | Pelanggan tidak memilih area tepat waktu setelah pemberitahuan/pengingat. Tidak ada area yang dipilihkan; pelanggan mendapat refund penuh. | 5, 8, 10 |
| AC-10 | Sesudah laporan, jumlah properti tersedia turun menjadi satu dalam 7 hari. Pelanggan dapat memakai hak satu kali pencarian pengganti. | 8, 12 |
| AC-11 | Permintaan pengganti kedua atau di luar jendela dukungan. Sistem menjelaskan batas paket dan menyimpan riwayat, tanpa menghabiskan hak lain secara diam-diam. | 8, 12 |
| AC-12 | Pelanggan mencoba URL laporan orang lain. Akses ditolak, termasuk PDF dan lampirannya. | 1, 6 |
| AC-13 | Skor/bukti diperbarui setelah laporan diberikan. Versi lama tetap dapat ditelusuri; pelanggan diberi versi baru beserta alasan perubahan. | 6, 14 |
| AC-14 | Layanan peta tidak merespons. Tabel dan laporan tersimpan tetap dapat dibaca, dan kegagalan peta dijelaskan. | 5, 6 |
| AC-15 | Refund API gagal. Status tetap menunggu/bermasalah, pengelola mendapat tugas tindak lanjut, dan pelanggan tidak diberi klaim dana telah masuk. | 8, 11 |
| AC-16 | Laporan terlambat. Pelanggan dapat memilih refund penuh atau tenggat baru. Pilihan belum diberikan berarti tidak ada perpanjangan otomatis; catatan tenggat awal tetap ada. | 8, 10 |
| AC-17 | Pencarian pengganti gagal. Refund komponen dihitung dari snapshot rincian harga saat pembelian, bukan harga katalog terbaru. | 8, 12 |
| AC-18 | Pelanggan meminta penjadwalan ulang tepat 24 jam sebelum sesi dan hak belum digunakan. Permintaan memenuhi batas waktu dan hak baru terpakai ketika jadwal baru terkonfirmasi. Permintaan di bawah 24 jam ditandai perlu penanganan sesuai kebijakan. | 7, 12, 15 |
| AC-19 | Permintaan refund yang sama diproses dua kali atau bersamaan dengan refund komponen. Tidak ada pengembalian ganda dan jumlah total tidak melebihi dana awal. | 4, 8, 11 |
| AC-20 | Pengelola mengubah rincian harga paket setelah pesanan dibayar. Pesanan lama tetap menggunakan rincian dan kebijakan yang disetujui saat checkout. | 4, 9 |
| AC-21 | Pengguna belum login mencoba mengisi brief atau pengguna pelanggan mengirim role=admin/mitra. Brief memerlukan login dan role tidak dapat dinaikkan lewat input publik. | 2, 9 |
| AC-22 | Mitra menolak/tawaran kedaluwarsa. Sistem menawarkan ke mitra tersedia berikutnya tanpa mengubah tenggat pelanggan; jika semua tidak tersedia, admin mendapat eskalasi. | 10, 13 |
| AC-23 | Dua penerimaan penugasan datang bersamaan atau penerimaan datang dari tawaran lama. Hanya satu mitra aktif yang menerima; permintaan tidak sah ditolak dan dicatat. | 10, 13 |
| AC-24 | Mitra mencoba membuka thread pelanggan–admin atau pelanggan membuka catatan internal/lampirannya. Akses ditolak pada server, termasuk URL langsung dan ekspor. | 5, 11, 13 |
| AC-25 | Mitra aktif menerbitkan laporan dengan seluruh syarat sah. Laporan terbit tanpa persetujuan admin tambahan. Admin atau mitra yang belum menerima tugas tidak dapat mengambil tindakan penerbitan tersebut. | 14 |
| AC-26 | Data/bobot diubah setelah review. Penerbitan berdasarkan review lama ditolak sampai versi terbaru diperiksa, dan laporan lama tetap tersimpan. | 6, 14 |
| AC-27 | Pelanggan meminta koreksi fakta sesuai brief. Admin memperbaiki bukti dan mitra menerbitkan versi koreksi; hak satu kali pengganti properti tidak berkurang. Perubahan preferensi tidak diam-diam dianggap koreksi gratis. | 6, 12, 14 |
| AC-28 | Pelanggan membatalkan sebelum pencarian benar-benar dimulai. Refund penuh dihitung. Setelah mulai, admin memakai rincian komponen belum dikerjakan dan log kerja, bukan harga katalog terbaru atau status yang diubah mundur. | 8, 10, 11 |
| AC-29 | Pelanggan tidak hadir/perubahan di bawah 24 jam dan pengecualian belum terpakai. Admin menawarkan satu sesi pengganti gratis; kuota pengecualian tidak dapat digunakan dua kali. | 7, 12, 15 |
| AC-30 | Mitra membatalkan/tidak hadir. Pelanggan dapat memilih jadwal baru gratis atau refund komponen konsultasi; kuota reschedule pelanggan tidak berkurang. Laporan properti yang sudah diberikan tidak otomatis dibatalkan. | 7, 12, 15 |
| AC-31 | Sistem menandai refund layak. Tidak ada permintaan ke gateway sebelum persetujuan admin; setelah disetujui, pemrosesan ulang tidak mengirim refund ganda. | 8, 11 |
| AC-32 | Pelanggan atau mitra mengusulkan waktu konsultasi. Status tetap usulan sampai admin mencatat kesepakatan; tidak ada konfirmasi otomatis hanya karena slot dipilih. | 7, 12, 15 |
| AC-33 | Admin mencabut penugasan. Mitra lama kehilangan akses operasional pesanan/lampiran, sementara atribusi laporan dan audit tindakannya tetap tersimpan. | 10, 13 |
| AC-34 | Pelanggan masih mempunyai hak reschedule minimal 24 jam dan kuota pengecualian terlambat. Pemakaian satu jenis kuota tidak secara otomatis menghabiskan jenis lainnya; perubahan akibat mitra tidak dibebankan sebagai penggunaan hak pelanggan. | 7, 12, 15 |
| AC-35 | Satu pelanggan membuat dua pesanan aktif dengan konsep berbeda. Brief, pembayaran, tenggat, laporan, percakapan dan kuotanya terpisah; pesanan kedua tetap ditolak checkout bila kapasitas layanan penuh. | 1, 3, 4, 9 |
| AC-36 | Satu unit ruko memiliki tiga iklan dari agen berbeda dan berada pada dua zona yang bertumpang tindih. Unit tetap dihitung sebagai satu kandidat; dua unit sewa berbeda pada gedung sama dapat dicatat terpisah. | 6, 9, 10, 14 |
| AC-37 | Properti pernah terverifikasi pada pesanan A lalu dipakai pada pesanan B. Pesanan B tidak otomatis lolos minimum sampai mempunyai verifikasi sendiri; riwayat pesanan A tidak terbuka kepada pelanggan B. | 10 |
| AC-38 | Admin mengubah batas zona, listing, harga atau kontak katalog setelah laporan terbit. Laporan web/PDF lama tetap memakai snapshot yang sama dan kontak internal yang tidak diizinkan tidak ikut diekspor. | 6, 9, 14 |
| AC-39 | Input mencoba menautkan pilihan area, bukti verifikasi, assessment laporan, berkas atau komponen refund dari pesanan lain. Penyimpanan ditolak, termasuk melalui job/admin panel; FK biasa yang hanya membuktikan keberadaan ID tidak dianggap cukup. | 10, 11 |
| AC-40 | Dua refund komponen bersamaan atau refund penuh setelah sebagian sukses diminta. Reservasi dan alokasi diperiksa dalam transaksi; total pengembalian tidak melebihi dana diterima maupun alokasi komponen. Hasil gateway yang belum pasti tidak melepas reservasi otomatis. | 8, 11 |
| AC-41 | Konfirmasi reschedule atau awal pencarian pengganti dikirim bersamaan dua kali. Hanya satu penggunaan hak/upaya dicatat; usulan/permintaan yang ditolak tidak menghabiskan kuota. | 7, 8, 12 |
| AC-42 | Laporan koreksi/pengganti diterbitkan atau pembayaran sukses tambahan masuk. Jendela dukungan dan awal SLA tidak diulang; dana tambahan masuk rekonsiliasi tanpa membuat pemenuhan paket atau layanan baru. | 4, 8, 14 |

## Pemeriksaan sebelum menganggap paket desain selesai

- Seluruh 24 UC mempunyai layar/section dan state yang nyata, termasuk auth/profil, konfigurasi katalog, pencarian/verifikasi, offer/assignment, versi, konsultasi, pembatalan/refund dan pengganti.
- Customer, admin dan mitra memakai objek/order yang sama dalam flow, dengan batas akses yang benar. Rencana/data/uang pelanggan berbeda tidak bercampur.
- Semua layar utama memiliki layout desktop/mobile dan token Light/Dark. Tidak ada elemen hero pemasaran dalam workspace setelah login.
- Charoe/Poppins sesuai sumber, atau keterbatasan font dinyatakan; glassmorphism terlihat dan tetap kontras, dengan fallback solid.
- Price placeholder bukan nol; data/score hilang bukan nol; proposal/approval bukan hasil provider; report terbit bukan seluruh layanan selesai.
- Tautan/prototype yang belum berfungsi disebutkan sebagai belum tersedia. Tidak ada klaim bahwa server, database, payment atau UI di Figma sudah dibuat oleh dokumen prompt ini.

Referensi material: [Glassy Music](https://github.com/NanKillBro/glassy-music-nankill) untuk nuansa frosted glass. Referensi [Nixtio Lodge Booking](https://dribbble.com/shots/27389159-Landing-Page-Design-for-Lodge-Booking) hanya untuk halaman publik, bukan struktur dashboard. Dua screenshot demo Glassy Music sudah ditinjau pada penyusunan sebelumnya; preview lengkap Dribbble belum berhasil ditinjau. Aset visual/font nyata tetap mengikuti kesiapan dan hak pemakaian sumbernya.
