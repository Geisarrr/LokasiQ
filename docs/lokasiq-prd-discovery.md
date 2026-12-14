# LokasiQ — Catatan discovery PRD

Status: discovery; belum menjadi PRD yang disepakati.

## Keputusan dari percakapan

- Nama kerja: LokasiQ.
- Jenis usaha: coffee shop / kopi takeaway.
- Wilayah yang diminta: Jabodetabek.
- Tujuan produk: layanan komersial; bukan orientasi pengabdian masyarakat.
- Proyek juga ditujukan untuk portofolio pembuat.
- Pengguna sebelumnya menerima usulan maksimal tiga kandidat, radius 500 m / 1 km, sumber OpenStreetMap, data survei manual, jarak garis lurus, perbandingan dan unduhan laporan.
- Usulan awal tidak mencakup prediksi omzet, data pengunjung langsung, jaminan keberhasilan, pemeriksaan legalitas, atau transaksi sewa.
- Pengguna meminta penyusunan PRD melalui pertanyaan bertahap sebelum melanjutkan pembangunan.

## Fakta dan batasan yang perlu dibawa ke PRD

- Ada pesaing langsung: GEO MAPID, Bvarta LOKASI Intelligence, Telkomsel SiteSense, dan Cityplan.
- Pembeda LokasiQ dan kesediaan membayar belum divalidasi.
- Lokasi tempat yang terpetakan tidak sama dengan estimasi permintaan atau jumlah pengunjung.
- Hasil kosong tidak membuktikan ketiadaan pesaing atau fasilitas.
- Kelengkapan OpenStreetMap berbeda antarwilayah dan kategori.
- Radius harus didefinisikan sebagai jarak garis lurus; bukan waktu tempuh.
- Skor berbobot, jika digunakan, adalah indikator berdasarkan asumsi dan bukan probabilitas keberhasilan.
- Data publik tidak menyediakan harga sewa properti, kondisi ruko, maupun data margin setiap usaha.
- Data terbuka dan layanan API/peta merupakan dua hal berbeda; biaya dan batas pemanfaatan penyedia harus masuk rencana teknis.

## Putaran 1 — jawaban pengguna

1. Pembeli utama: calon pemilik yang membuka coffee shop pertama.
2. Hasil utama: gabungan pemahaman potensi pasar/persaingan dan penemuan rekomendasi lokasi baru.
3. Prioritas tahap pertama: produk bisnis yang segera diuji dengan pelanggan berbayar.

Implikasi: penemuan kandidat baru kini diminta pengguna, menggantikan pengecualian tersebut pada usulan awal. Batas tiga kandidat dapat dipertahankan untuk tahap perbandingan, tetapi bentuk dan cakupan pencarian kandidat perlu ditetapkan.

## Putaran 2 — jawaban pengguna

1. Objek rekomendasi: area potensial sekaligus daftar properti yang tersedia.
2. Konsep coffee shop: takeaway dan dine-in dengan kriteria analisis berbeda.
3. Penyampaian hasil berbayar: laporan disertai sesi konsultasi dengan pengelola LokasiQ.

Implikasi: layanan memiliki komponen operasional manusia. Klaim ketersediaan listing memerlukan sumber dan waktu verifikasi, bukan hanya data POI. Definisi lingkup dan pelaksana konsultasi perlu diputuskan. Sewa/properti adalah objek rekomendasi; pengguna belum meminta fasilitas transaksi sewa atau perantara transaksi.

## Putaran 3 — jawaban pengguna

1. Akses listing: belum punya; mulai dengan kurasi manual dan verifikasi sumber listing.
2. Pelaksana konsultasi: mitra berpengalaman dalam bisnis coffee shop atau properti.
3. Target uji berbayar: dalam 2–3 bulan.

Implikasi: MVP perlu alur pengelola untuk kurasi dan verifikasi, pengiriman laporan, serta penjadwalan konsultasi. Kemitraan dan tersedianya listing terverifikasi merupakan prasyarat operasional uji berbayar, bukan kemampuan yang sudah tersedia. Anggaran dan biaya per pesanan perlu dipisahkan.

## Putaran 4 — jawaban pengguna

1. Cakupan: langsung membandingkan lokasi lintas seluruh Jabodetabek dalam satu pesanan.
2. Status mitra: belum ada; perlu mencari dan merekrut sebelum uji berbayar.
3. Anggaran bulanan alat/data/hosting: maksimal Rp500.000, di luar jasa mitra per pesanan.

Implikasi: jangan mengubah cakupan yang dipilih menjadi satu kota. Perbandingan lintas Jabodetabek tidak boleh diartikan sebagai data semua properti yang lengkap atau pencarian menyeluruh. Batas jumlah keluaran, kelengkapan data, dan kapasitas kurasi harus jelas. Biaya tenaga kerja pendiri dan mitra harus dihitung terpisah dari biaya alat; premium footfall bukan prasyarat MVP.

## Putaran 5 — jawaban pengguna

1. Harga: ditentukan setelah biaya kerja dan jasa mitra diketahui; tidak menetapkan harga final atau harga pasar rekaan.
2. Waktu pengerjaan: 2–3 hari kerja setelah kebutuhan lengkap dan pembayaran diterima.
3. Pembelian: pelanggan langsung membayar paket; pengembalian dana jika kebutuhan tidak dapat dipenuhi.

Implikasi: perlu definisi minimum keluaran, cakupan verifikasi, titik mulai/akhir SLA, penanganan informasi belum lengkap, dan kebijakan refund. Penawaran berbayar belum boleh aktif sebelum harga, mitra, kapasitas, dan prosedur refund siap. Kecepatan layanan perlu diuji melalui simulasi pesanan penuh.

## Putaran 6 — jawaban pengguna

1. Isi paket: maksimal 3 properti dari area pilihan pelanggan, laporan, serta konsultasi 30 menit. Jumlah properti total per pesanan.
2. Verifikasi: jarak jauh dengan sumber listing atau agen/pemilik; survei fisik dilakukan pelanggan.
3. SLA: laporan siap dalam 2–3 hari kerja; konsultasi dijadwalkan setelah laporan tersedia.

Implikasi: konsultasi dan survei fisik tidak termasuk akhir SLA laporan. Tujuan awal penemuan area baru perlu diselaraskan dengan paket yang kini mengacu pada area pilihan pelanggan. Minimum properti yang wajib tersedia belum diputuskan; 'maksimal 3' tidak otomatis berarti minimum 3.

## Putaran 7 — jawaban pengguna

1. LokasiQ menyarankan area dari profil kebutuhan; pelanggan memilih sebelum pencarian properti.
2. Minimum 2 properti terverifikasi sesuai kriteria wajib. Bila tidak tercapai dan perubahan kebutuhan tidak disetujui, refund penuh.
3. Skor berbobot dengan rincian indikator dan asumsi yang terlihat.

## Putaran 8 — jawaban pengguna

1. Pemilihan area setelah membayar; pemilihan dan laporan tetap termasuk tenggat 2–3 hari kerja.
2. Mitra menentukan bobot khusus untuk setiap pesanan.
3. Satu kali pencarian pengganti dalam 7 hari kalender setelah laporan bila hasil tersisa kurang dari 2 properti.

## Klarifikasi tunggal — jawaban pengguna

Bila pelanggan tidak memilih area tepat waktu, dana dikembalikan penuh. Jangan memilihkan area secara sepihak dan jangan mengubah aturan menjadi penghentian jam SLA tanpa kesepakatan baru.

## Draf review

Draf v0.1 tersimpan di docs/LokasiQ-PRD-v0.1.md. Berisi 25 jawaban pengguna, persyaratan fungsional FR-01–FR-17, penerimaan AC-01–AC-15, operasi layanan, biaya, jadwal, dan launch gate. Usulan jam layanan, deadline rinci, target pilot, alokasi biaya alat, serta kapasitas masih ditandai sebagai usulan.

## Putaran 9 — jawaban pengguna

1. Jika laporan terlambat melampaui 3 hari kerja, pelanggan memilih refund penuh atau tenggat baru yang disepakati.
2. Jika satu kali pencarian pengganti gagal mengembalikan minimal 2 properti, pelanggan mendapat refund komponen pencarian properti; nominal dijelaskan dalam paket sebelum membeli.
3. Konsultasi dapat dijadwalkan ulang satu kali dengan pemberitahuan minimal 24 jam sebelum sesi.

## Draf terbaru

docs/LokasiQ-PRD-v0.2.md memuat 28 jawaban, 19 persyaratan fungsional, dan 20 skenario penerimaan. Penambahan kebijakan tercermin pada tabel keputusan, FR-13–FR-15/FR-18–FR-19, refund, penjadwalan ulang, rincian model harga, serta AC-16–AC-20. Versi 0.1 tetap menjadi riwayat. Tidak menganggap harga, mitra, sumber listing, metode skor rinci, serta ketentuan operasional yang ditandai sebagai usulan sudah tersedia/disepakati.

## Hal yang perlu diputuskan setelah putaran 1

- Pengguna pertama yang bisa diwawancarai dan akses ke data survei mereka.
- Definisi keputusan yang dibantu dan keunggulan dibanding survei manual atau produk pesaing.
- Data wajib, opsional, dan perlakuan ketika data tidak tersedia.
- Pemakaian skor, bobot, biaya, dan simulasi titik impas.
- Alur penyimpanan, akun, laporan, serta kebutuhan kolaborasi.
- Model pembayaran dan titik pembatasan fitur pada MVP bila pengujian berbayar dipilih.
- Batas wilayah tahap pertama dan contoh kandidat yang digunakan.
- Target waktu, tim, stack/preferensi teknis, serta anggaran data/hosting.
- Kriteria penerimaan fungsi dan ukuran keberhasilan uji pengguna.

## Struktur PRD yang direncanakan

1. Ringkasan produk dan status asumsi.
2. Masalah, bukti, dan konteks kompetisi.
3. Persona dan pekerjaan yang ingin diselesaikan.
4. Sasaran, ukuran keberhasilan, dan hal di luar cakupan.
5. Alur pengguna dan kebutuhan fungsional yang diprioritaskan.
6. Kontrak data, metode analisis, batasan, dan transparansi.
7. Persyaratan nonfungsional dan pengelolaan data pengguna.
8. Model bisnis dan rancangan validasi.
9. Kriteria penerimaan serta skenario kegagalan.
10. Tahapan rilis, ketergantungan, risiko, dan pertanyaan terbuka.


## Tech stack — 18 Oktober 2026

Pengguna menyatakan paling menguasai PHP/Laravel dan meminta tech stack ditambahkan ke PRD. Revisi tech stack pada file aktif docs/LokasiQ-PRD-v0.2.md menambahkan rekomendasi Laravel 13/PHP 8.4, Blade/Livewire/Alpine/Tailwind, Filament 5, PostgreSQL/PostGIS, Leaflet, queue database dan scheduler, Dompdf, integrasi Midtrans yang masih memerlukan pemeriksaan metode refund, pengujian, serta rencana VPS. Provider, kompatibilitas paket saat instalasi, dan biaya aktual tetap harus diverifikasi. Kode Vinext awal belum dimigrasikan.


## Pemeliharaan PRD

Pengguna meminta pembaruan dilakukan pada file PRD yang sudah ada. Isi revisi tech stack digabung ke docs/LokasiQ-PRD-v0.2.md dan salinan docs/LokasiQ-PRD-v0.3.md dihapus. Nomor revisi di dalam dokumen dapat berubah tanpa membuat file PRD baru.


## Discovery flow dan use case per role — 18 Oktober 2026

Pengguna meminta pembahasan flow sistem dan use case menurut role, dengan pertanyaan bertahap. Hasil akhirnya akan diperbarui pada file PRD aktif yang sama.

Alur yang sudah ditetapkan PRD: brief lengkap → pembayaran terverifikasi → rekomendasi area → pilihan pelanggan dalam tenggat → pencarian/verifikasi properti → bobot dan peninjauan mitra → laporan 2–3 hari kerja → konsultasi 30 menit → dukungan pengganti/refund sesuai kondisi.

Putaran pertama, jawaban pengguna:
1. Satu admin pemilik menangani operasional, penugasan mitra, dan refund.
2. Mitra meninjau data, menentukan bobot, menyetujui analisis, dan memberikan konsultasi. Pencarian dan verifikasi listing dilakukan pengelola.
3. Mitra boleh langsung menerbitkan laporan setelah semua persyaratan sistem terpenuhi. Tidak ada persetujuan admin tambahan sebagai syarat penerbitan.

Implikasi pembaruan PRD nanti: FR-16 dan tabel alur harus menjelaskan otoritas penerbitan mitra; admin mempersiapkan data tetapi tidak boleh melewati validasi wajib atau menggantikan review mitra secara diam-diam.

Bagian yang perlu diperjelas berikutnya: kapan pelanggan login, alur penugasan/penolakan mitra, klarifikasi dan perubahan kebutuhan, tindakan pelanggan pada laporan, jadwal dan komunikasi, otoritas refund, serta state pesanan dan jalur kegagalan. Kebijakan inti yang sudah disepakati tidak diulang sebagai keputusan baru kecuali ada konflik.


Putaran kedua flow, jawaban pengguna:
1. Pelanggan wajib membuat akun/login sebelum mengisi kebutuhan agar draf tersimpan di akun.
2. Admin menawarkan penugasan; mitra wajib menerima atau menolak.
3. Klarifikasi dan pembahasan dilakukan dalam website melalui percakapan/komentar per pesanan.

Implikasi: perlu draf brief tersimpan, status tawaran mitra terpisah dari status pesanan, serta percakapan bersistem izin per pesanan. Waktu menunggu mitra tidak secara otomatis memperpanjang SLA yang sudah disepakati.


Putaran ketiga flow, jawaban pengguna:
1. Sistem menyusun kandidat area dari katalog dan profil kebutuhan; admin meninjau lalu mengirimkan kepada pelanggan.
2. Revisi paket mencakup koreksi data atau ketidaksesuaian dengan brief yang disepakati. Perubahan preferensi diproses terpisah.
3. Admin mengatur jadwal konsultasi setelah berkoordinasi dengan pelanggan dan mitra.

Implikasi: rekomendasi area tidak langsung dipublikasikan tanpa review admin. Koreksi faktual tidak diperlakukan sebagai pemakaian hak pencarian pengganti. Jadwal konsultasi tidak otomatis terkonfirmasi dari pilihan slot pelanggan.


Putaran keempat flow, jawaban pengguna:
1. Sistem otomatis menawarkan tugas ke mitra lain yang tersedia bila mitra menolak/tidak merespons; admin tetap memantau dan SLA pelanggan tetap berjalan.
2. Sistem menandai kelayakan dan menghitung nominal refund; admin menyetujui sebelum permintaan dikirim ke penyedia pembayaran.
3. Percakapan pelanggan–admin dipisahkan dari catatan internal admin–mitra. Mitra hanya melihat kebutuhan yang diperlukan.

Implikasi: perlu antrean tawaran berurutan, status penerimaan/penolakan/kedaluwarsa, penguncian agar hanya satu mitra menerima penugasan aktif, eskalasi admin bila tidak ada mitra, dua kanal komentar dengan izin server, dan audit persetujuan refund.


Putaran kelima flow, jawaban pengguna:
1. Pembatalan sukarela: sebelum pencarian properti dimulai refund penuh; sesudahnya admin menghitung komponen yang belum dikerjakan. Hak refund kegagalan layanan tidak berubah.
2. Jika pelanggan tidak hadir atau meminta perubahan kurang dari 24 jam, admin menawarkan satu sesi pengganti tanpa biaya, maksimal satu pengecualian per pesanan.
3. Jika mitra membatalkan/tidak hadir, pelanggan memilih jadwal baru tanpa biaya atau refund komponen konsultasi; hak penjadwalan ulang pelanggan tetap utuh.


Hasil flow telah digabung langsung ke docs/LokasiQ-PRD-v0.2.md (revisi internal 0.4). Bagian 5 memuat tiga role bisnis, matriks akses, diagram alur utama, penugasan ulang, dua kanal percakapan, 24 use case, status objek terpisah dan exception flow. Kebijakan, 28 FR, dan 34 AC sudah diselaraskan. Detail konfigurasi waktu respons mitra, kapasitas, deadline operasional, serta no-show berulang setelah pengecualian habis tetap ditandai untuk ditetapkan sebelum penjualan; tidak dianggap telah disetujui secara tersirat.


## Discovery ERD — 18 Oktober 2026

Putaran pertama ERD, jawaban pengguna:
1. Satu role per akun untuk MVP.
2. Katalog properti bersama, dapat digunakan di beberapa pesanan; setiap pesanan tetap diverifikasi ulang. Laporan mempertahankan snapshot saat diterbitkan.
3. Area berupa zona komersial yang dikurasi, dapat melintasi batas kelurahan, seperti kawasan sekitar stasiun atau koridor jalan.

Implikasi desain: role tunggal pada akun; identitas fisik properti terpisah dari kandidat per pesanan dan riwayat verifikasinya; zona mempunyai batas geospasial tersendiri dan tidak disamakan dengan kelurahan. ERD belum difinalkan; pembaruan akhir tetap ke PRD aktif.


Putaran kedua ERD, jawaban pengguna:
1. Satu konsep per pesanan: takeaway atau dine-in.
2. Pelanggan boleh mempunyai beberapa pesanan aktif; brief, pembayaran, dan laporan terpisah per pesanan, dengan batas kapasitas layanan tetap berlaku.
3. Laporan memuat kontak agen/pemilik yang diizinkan dibagikan atau tautan listing; pelanggan menghubungi langsung untuk survei/negosiasi.

Keputusan teknis desain: satu unit fisik properti dipisahkan dari banyak sumber listing agar tidak dihitung ganda. Seluruh enam jawaban ERD menjadi dasar pembaruan PRD, total discovery menjadi 49 jawaban.


ERD telah digabung ke PRD aktif docs/LokasiQ-PRD-v0.2.md sebagai revisi internal 0.5. Bagian 10 memuat enam diagram Mermaid dan 37 tabel bisnis: akun/brief/pesanan; paket/pembayaran/refund; zona/properti/verifikasi; penugasan/analisis/laporan; konsultasi/support; percakapan/berkas/audit. Termasuk PK/FK/unique, kamus data, snapshot immutable, indeks spasial, batas refund dan aturan concurrency. PRD diselaraskan menjadi 31 FR dan 42 AC. Ini rancangan logis, belum migration/database Laravel. Keputusan operasi/harga/provider yang sebelumnya terbuka tetap terbuka. Tidak dibuat file PRD baru.


## Discovery visual dan prompt Stitch — 18 Oktober 2026

Pengguna meminta prompt UI/UX seluruh MVP dari PRD, bertahap untuk landing/pelanggan/admin/mitra, dengan glassmorphism terarah. Pilihan visual final: lime #C6F35B, charcoal #18211D, putih hangat #F7F8F2; hero foto coffee shop perkotaan dengan panel kaca peta/perbandingan. Referensi awal Dribbble Nixtio Lodge Booking ditinjau melalui deskripsi halaman (pratinjau penuh belum berhasil ditinjau). Pengguna menambahkan repo NanKillBro/glassy-music-nankill; README, stylesheet dan dua screenshot demo (2.webp, 6.webp) sudah dibaca/dilihat langsung, tanpa menjalankan repo.

Paket siap salin disimpan di docs/LokasiQ-Stitch-Prompts.md: Prompt 0–9 mencakup fondasi visual, publik, akun/brief, checkout/progres/zona, laporan/perbandingan, konsultasi/support, admin operasi, admin layanan, mitra, dan audit responsif/state. Warna/font/material adalah arahan desain, tidak mengubah harga atau kebijakan produk dalam PRD. UI belum digenerasikan di Stitch.


## Adaptasi prompt untuk Figma Make — 18 Oktober 2026

Pengguna meminta prompt Figma Make dengan ketentuan sama seperti paket Stitch. Paket docs/LokasiQ-Figma-Make-Prompts.md berisi Prompt 0–9 dengan seluruh role, palet dan referensi yang sama. Ditambahkan instruksi preview interaktif, komponen reusable, mock state bersama, validasi form, navigasi, snapshot, launcher akun/skenario demo terpisah dari produk, jam demo, guidelines dan pemeriksaan lintas flow. Harga belum ditetapkan tetap placeholder; angka uji hanya melalui konfigurasi simulasi evaluator. Panduan resmi Figma Make/guidelines ditinjau. Tidak membuat file di Figma, tidak mengubah PRD atau paket Stitch, dan tidak mengimplementasikan/memigrasikan aplikasi Laravel.


## Koreksi arah UI/UX Make — 19 Oktober 2026

Pengguna menilai hasil sebelumnya terlalu seperti halaman komersial dan mengharapkan UI web service per use case dengan user/admin sudah login. Paket Make aktif ditulis ulang langsung, tanpa file versi baru: tujuh prompt yang dimulai workspace pelanggan berisi sidebar/topbar/tabel/pesanan/perlu tindakan. Prompt lanjutan mencakup use case pelanggan, admin dan mitra, serta tabel pemetaan seluruh 24 UC. Landing, hero foto besar, slogan, testimonial, tabel paket marketing dan launcher awal dikeluarkan dari iterasi ini. Palet lime/charcoal/putih hangat tetap, efek kaca dipakai ringan pada topbar/panel peta dan thumbnail foto hanya pada konteks properti. Ini perubahan arah presentasi/prototipe, bukan perubahan model bisnis, ketentuan pembayaran atau PRD. Prompt revisi belum dijalankan di Figma Make.


## Discovery design system Markdown — 19 Oktober 2026

Pengguna meminta design-system.md dahulu dengan sepuluh kelompok: identitas/logo, warna, tipografi, ikon, button, input, navigasi, informasi (card/badge/tabel/list/avatar), feedback, serta layout/ukuran. Komponen mengikuti kebutuhan PRD dan fokus aplikasi operasional.

Jawaban pengguna: wordmark LokasiQ disertai simbol lokasi sederhana; tema terang dan gelap dapat dipilih; karakter classy, headline font “charoe”, teks “mopints”. Identitas font belum dikunci: ditemukan Charoe Heritage Type dan Charoe Grown ALMR_STD; “mopints” sedang diklarifikasi apakah Poppins atau font lain. Jangan otomatis mengganti pilihan font pengguna menjadi Manrope/Inter. Palet lime #C6F35B, charcoal #18211D, putih hangat #F7F8F2 tetap menjadi dasar dari keputusan sebelumnya. Ukuran/font weights/glyph dan aturan kontras akan dirinci setelah identitas font dipastikan; ini bukan desain flow halaman baru.


Konfirmasi font design system, jawaban pengguna:
1. Headline: Charoe Typeface dari Heritage Type, bukan Charoe Grown.
2. Teks isi: Poppins; ejaan sebelumnya “mopints” telah dikoreksi pengguna.

Design system v0.1 disusun pada docs/design-system.md, 19 Oktober 2026. Sepuluh bagian sesuai struktur pengguna mencakup logo, palet/token dua tema, tipografi, ikon, button, input, navigasi, informasi, feedback dan layout. Nilai turunan/ukuran adalah baseline pelaksanaan, sedangkan font, dua tema dan identitas logo mengikuti konfirmasi pengguna. Pemeriksaan 104 pasangan warna solid lulus ambang masing-masing; ini bukan verifikasi visual glyph/font/komposit atau implementasi komponen. Charoe/Poppins dan artwork logo belum tersedia di repo. PRD/flow tidak ditulis ulang. Design system menjadi acuan visual terbaru, menggantikan font Manrope/Inter pada prompt historis.


## Prompt Stitch lengkap setelah design system — 19 Oktober 2026

Pengguna mengalihkan pekerjaan dari Figma yang terkendala akses ke pembuatan prompt Stitch untuk seluruh use case. Steering eksplisit: letakkan konteks sistem dahulu dan jangan lupakan glassmorphism. File docs/LokasiQ-Stitch-Prompts.md ditulis ulang langsung menjadi Prompt 0–17. Konteks menjelaskan tujuan, role/otoritas, alur berbayar sampai konsultasi/support, data/snapshot, batas layanan, harga belum ditetapkan dan design system lengkap. Prompt 1 langsung workspace customer setelah login; semua UC customer/admin/mitra dicakup bertahap, halaman publik terpisah pada Prompt 16. Ditambahkan pemetaan lengkap 24 UC dan 42 AC, entry/action/result/next step, state alternatif serta Light/Dark dan mobile. Tidak mengubah PRD/design system atau mengklaim UI sudah digenerasikan. Salinan outputs diperbarui dan Prompt 0 diekspor terpisah sebagai teks siap salin.
