> **Arsip prompt bertahap.** Acuan terbaru untuk satu kali prompt seluruh 35 halaman adalah [LokasiQ-Figma-Make-Master-Prompt.md](LokasiQ-Figma-Make-Master-Prompt.md). Font/tema terbaru mengikuti master prompt dan design-system.md.

# LokasiQ — Prompt Figma Make: Aplikasi Setelah Login

**Revisi:** 19 Oktober 2026. **Acuan produk:** PRD aktif revisi 0.5. Menggantikan arahan paket Make sebelumnya yang terlalu menonjolkan landing/pemasaran. Fokus dokumen ini adalah UI/UX aplikasi operasional berdasarkan use case setelah pelanggan, admin, atau mitra login. Cakupan bisnis dan aturan dalam PRD tetap sama; halaman publik dan autentikasi dikeluarkan dari iterasi desain ini.

## Cara memakai

Tempel **Prompt 0** ke file Figma Make yang hasilnya ingin diperbaiki. Prompt pertama langsung membangun dashboard pelanggan beserta layar kerja, bukan design system, landing atau launcher. Lanjutkan **Prompt 1–6** per kelompok use case di file yang sama. Periksa hasil setiap tahap sebelum meneruskan. Akun customer/admin/mitra adalah sesi contoh berbeda; kontrol pratinjau terpisah dari navigasi produk.

Arahan visual: lime `#C6F35B`, charcoal `#18211D`, putih hangat `#F7F8F2`. Glassmorphism menjadi material aksen topbar/panel peta. Dashboard menggunakan sidebar, breadcrumb, tabel, form, status, tab dan tindakan operasional. Foto coffee shop besar yang sebelumnya diminta untuk hero publik tidak digunakan di workspace setelah login; thumbnail hanya muncul saat relevan dengan properti.

Seluruh isi dan angka adalah fixture berlabel data contoh. Harga jasa tetap belum ditetapkan. Prototipe memperagakan UI dan alur; backend, keamanan server, pembayaran dan persistensi produksi tetap pekerjaan implementasi Laravel sesuai PRD. Tidak ada prototipe Figma yang dibuat atau diperbaiki langsung oleh dokumen ini.

## Prompt 0 — perbaiki arah dan bangun workspace pelanggan

```text
Perbaiki UI/UX LokasiQ pada file Figma Make ini menjadi aplikasi web operasional setelah login. Titik masuk langsung ke /app/dashboard dengan akun pelanggan fiktif sudah masuk. Fokus pada layar dan interaksi per use case, bukan halaman pemasaran.

CAKUPAN ITERASI PERTAMA
Implementasikan workspace pelanggan terlebih dahulu. Admin dan mitra ditambahkan melalui prompt lanjutan pada aplikasi yang sama. Gunakan komponen/state yang masih sesuai dari hasil sebelumnya, lalu ubah struktur navigasi dan halaman awalnya.

KONTEKS PRODUK
LokasiQ membantu pembuka coffee shop pertama di Jabodetabek mengelola permintaan riset lokasi: isi brief → pembayaran → rekomendasi area ditinjau admin → pelanggan memilih area → pencarian properti → review/publikasi mitra → laporan 2–3 properti → konsultasi 30 menit. Satu pesanan satu konsep takeaway atau dine-in. Semua contoh adalah data fiktif untuk prototype.

BENTUK APLIKASI
- Sidebar tetap sekitar 240 px di desktop: Dashboard, Pesanan Saya, Laporan, Konsultasi, Bantuan, Pengaturan; wordmark LokasiQ di atas dan profil akun di bawah.
- Topbar ringkas sekitar 64 px: breadcrumb, notifikasi dan avatar. Nama pengguna “Nadia Putri”, role “Pelanggan”, sudah login.
- Workspace terang, tabel dan form jelas, filter, tab, drawer detail dan tombol tindakan kontekstual. Judul halaman sekitar 24–28 px. Hindari ruang kosong berlebihan.
- Tidak ada landing page, hero foto besar, slogan promosi, section fitur/benefit, testimoni, tabel paket pemasaran, navbar marketing atau CTA “Mulai Sekarang”. Foto properti hanya thumbnail pada konteks kandidat/laporan.

LAYAR YANG HARUS TERBANGUN DAN DAPAT DIKLIK
1. Dashboard: ringkasan tugas pengguna, daftar pesanan aktif, panel “Perlu Tindakan” dan jadwal konsultasi. Fokus pada “Pilih area untuk #LQ-0261”, bukan grafik penjualan. Angka ringkasan dihitung dari data contoh.
2. Pesanan Saya: tabel dengan ID, nama rencana, konsep, area/cakupan, tahap layanan, batas waktu WIB dan tindakan. Search serta filter status berfungsi. Tombol “Buat Rencana Baru” membuka form kebutuhan.
3. Detail Pesanan: breadcrumb, status, deadline dan next action; tab Ringkasan, Kebutuhan, Area, Progres dan Pesan. Brief setelah bayar read-only; komunikasi hanya pelanggan–admin.
4. Pilih Area: peta ilustratif dan daftar zona bersinkron, alasan rekomendasi, sumber/keterbatasan, checkbox pilihan dan konfirmasi. Beri label data contoh. Pilihan disimpan ke pesanan yang sama.
5. Laporan: perbandingan 2–3 unit properti berbeda, harga sewa/tahun, luas, verifikasi dan skor kesesuaian jika lengkap. Detail skor dan riwayat versi dapat dibuka; data hilang tidak dijadikan nol. Kontak sumber hanya bila diizinkan. Tindakan: Baca Laporan, Konsultasi, Ajukan Koreksi.

ISI CONTOH
#LQ-0261 “Kopi Sudut”, takeaway, sudah bayar, menunggu pilihan area.
#LQ-0254 “Ruang Kopi”, dine-in, laporan sudah terbit, konsultasi menunggu koordinasi.
#LQ-0264 “Kopi Jalan”, takeaway, pembayaran masih menunggu.
Data tiap pesanan harus sama di dashboard, tabel dan detail. Jangan membuka laporan pada pesanan yang belum mempunyai laporan terbit.

VISUAL
Lime #C6F35B untuk tombol utama/selection, charcoal #18211D untuk sidebar/teks, putih hangat #F7F8F2 untuk workspace. Gunakan font Manrope atau sans-serif serupa, body 14–16 px, radius kartu 12–16 px. Glassmorphism halus hanya pada topbar/panel peta; tabel, input dan isi laporan solid. Terjemahkan kesan kaca repo Glassy Music ke material panel, bukan layout pemutar musik. Teks, badge status dan ikon harus mudah dibaca.

INTERAKSI DAN BATAS
Bangun frontend interaktif dengan mock state bersama, bukan gambar dashboard statis. Gunakan form berlabel, validasi, empty/loading/error state dan layout mobile dengan sidebar drawer. Harga jasa belum ditetapkan: placeholder dan checkout nonaktif bila belum tersedia; tidak perlu memulai dari halaman pembelian. Akun tetap satu role. Pengujian akun admin/mitra nanti memakai tautan “Pratinjau Demo” yang terpisah dari navigasi produk, bukan role switch pelanggan. Tidak perlu backend, pembayaran nyata atau migrasi Laravel.

HASIL ITERASI INI
Ketika preview dibuka, langsung terlihat dashboard pelanggan yang sudah login dan memiliki data pesanan. Prioritaskan lima layar kerja di atas beserta navigasinya. Jangan memulai dengan halaman design system atau launcher demo. Setelah selesai, jelaskan route dan aksi yang sudah berfungsi.
```

## Prompt 1 — pelanggan: kebutuhan, pembayaran dan pelacakan pesanan

```text
Lanjutkan aplikasi LokasiQ setelah login yang sudah dibuat. Pertahankan sidebar, topbar, palet lime–charcoal dan mock state. Tetap fokus pada use case pelanggan, tanpa menambahkan halaman pemasaran.

USE CASE
UC-P01: halaman Pengaturan/Profil milik akun yang sudah masuk. Login/registrasi tidak perlu menjadi layar awal.
UC-P02: “Buat Rencana Baru” membuka wizard kebutuhan: satu konsep takeaway/dine-in, target pelanggan, kota yang diizinkan dalam Jabodetabek, budget sewa/tahun, luas, fasilitas wajib dan preferensi. Draf dapat disimpan/dilanjutkan; review dapat kembali mengedit step terkait. Customer belum perlu mengetahui zona spesifik.
UC-P03: dari brief lengkap, buka ringkasan pembelian dalam app dengan komponen pencarian, analisis/laporan dan konsultasi. Ini transaksi pesanan, bukan halaman paket marketing. Harga jasa belum disepakati: pakai placeholder. Checkout diblokir saat harga belum tersedia atau kapasitas penuh. Fixture berbayar tersedia untuk meninjau flow berikutnya; tidak ada transaksi nyata. Status payment pending/sukses terverifikasi/gagal terpisah dari status pengerjaan. Redirect saja tidak membuktikan settlement.
UC-P04: rekomendasi zona terlihat setelah bayar dan setelah dikirim admin. Peta ilustratif dan daftar memiliki pilihan sinkron, alasan, sumber dan keterbatasan. Zona komersial dapat lintas kelurahan/kota; jumlah area mengikuti konfigurasi, usulan awal maksimum tiga, bukan ketentuan final. Konfirmasi pilihan menyimpan pesanan dan next action.
UC-P05: detail order menampilkan deadline memilih area dan deadline laporan dalam WIB, timeline serta chat pelanggan–admin dengan pending/gagal/retry. Jangan membuka catatan internal mitra.

ATURAN
Satu pelanggan dapat punya banyak pesanan yang independen. Pembayaran sebelum pemilihan area; pemilihan area tetap termasuk tenggat laporan 2–3 hari kerja. Waktu tidak otomatis pause karena menunggu pelanggan. Brief setelah bayar menjadi read-only dengan aksi “Ajukan Perubahan”. Jangan memindahkan budget atau pesan antar pesanan.

INTERAKSI
Filter dan pencarian benar-benar mengubah tabel, formulir menolak kebutuhan wajib kosong, tombol simpan mengubah mock state dan menampilkan hasil sebenarnya. Gunakan fixture untuk gagal simpan/pending payment/deadline lewat tanpa menunggu waktu nyata. Click ulang tidak membuat draf/pesanan/pesan duplikat. Harga kosong tidak diproses sebagai nol. Pembayaran contoh dipilih melalui alat preview demo; pelanggan tidak diberi tombol “Ubah Pembayaran Menjadi Sukses”.

HASIL
Form brief, review pembelian, status payment dan detail pesanan benar-benar tersambung dengan Dashboard/Pesanan Saya. Buat desktop dan mobile; semua contoh berlabel “Data contoh”.
```

## Prompt 2 — pelanggan: laporan, konsultasi dan bantuan

```text
Lanjutkan workspace pelanggan LokasiQ. Gunakan data dan navigasi yang sama. Tambahkan halaman kerja berikut dengan tindakan dan state, bukan section promosi.

UC-P06 — LAPORAN DAN KOREKSI
Halaman Laporan Saya berisi daftar laporan terbit, bukan galeri publik. Detail memakai peta/daftar dan tabel perbandingan 2–3 unit sewa berbeda, harga per tahun, luas, mandatory checks, sumber dan waktu verifikasi jarak jauh. Detail “Mengapa skor ini?” memperlihatkan bobot total 100%, nilai mentah, sumber, asumsi dan radius 500 m/1 km garis lurus. Skor kesesuaian bukan peluang sukses atau prediksi omzet. Nilai hilang tetap tidak tersedia dan dapat memblokir skor total.
Gunakan properti fiktif berlabel data contoh. Satu unit dengan tiga iklan tetap satu kandidat. Kontak agen/pemilik hanya ditampilkan jika diizinkan atau melalui tautan listing. Pelanggan mengatur survei fisik sendiri; tidak ada reservasi sewa. Riwayat versi dapat dibaca tanpa mengubah snapshot lama. Tindakan print/PDF tidak boleh mengklaim file telah diunduh bila hanya membuka preview cetak.
Form Ajukan Koreksi merujuk fakta/ketidaksesuaian brief. Perubahan preferensi ditinjau terpisah; koreksi tidak memakai hak pengganti.

UC-P07 — KONSULTASI
Daftar konsultasi menampilkan pesanan, mitra, durasi 30 menit, waktu WIB dan status. Detail memungkinkan usulan waktu/persetujuan, akses jadwal terkonfirmasi dan ringkasan. Admin mengatur setelah koordinasi; memilih slot belum berarti terkonfirmasi. Tampilkan satu hak reschedule minimal 24 jam dan satu pengecualian pelanggan terlambat/no-show sebagai dua kuota terpisah. Kuota baru terpakai saat pengganti terkonfirmasi. Mitra batal/no-show memberi pilihan jadwal baru atau refund komponen konsultasi, tanpa mengurangi kuota customer. No-show berulang setelah kuota habis diarahkan ke admin, tanpa mengarang sanksi baru.

UC-P08 — PEMBATALAN/REFUND/TENGGAT
Halaman Bantuan berisi tiket milik pelanggan dengan tipe, order, progres, alasan dan langkah berikutnya. Pembatalan sukarela sebelum pencarian dimulai memperoleh refund penuh; sesudahnya admin menghitung komponen yang belum dikerjakan menurut checkout/log kerja. Laporan terlambat memberi pilihan refund penuh atau tenggat baru yang disetujui customer; tidak ada perpanjangan otomatis. Bedakan refund diminta, ditinjau/disetujui admin, diproses penyedia dan berhasil/gagal. Kelayakan belum berarti dana masuk. Nominal yang belum tersedia tetap placeholder, bukan nol atau harga rekaan.

UC-P09 — PENGGANTI
Satu upaya pencarian pengganti dapat diminta dalam tujuh hari kalender dari laporan pertama bila tersedia kurang dari dua kandidat. Klaim belum layak/ditolak tidak menghabiskan hak; admin mencatat kapan upaya benar-benar dimulai. Jika upaya gagal memulihkan minimal dua, refund komponen pencarian berlaku. Koreksi/versi baru tidak memulai ulang jendela dukungan.

HASIL
Semua halaman terhubung ke pesanan yang tepat, dengan modal/drawer singkat, validasi, loading/empty/error, dan versi mobile. Jangan membuat kartu landing, statistik keberhasilan bisnis atau testimonial.
```

## Prompt 3 — admin: antrean operasional dan pengelolaan data

```text
Tambahkan workspace ADMIN setelah login ke prototipe LokasiQ yang sama. Akses awal /admin/dashboard dengan akun admin fiktif sudah masuk. Pratinjau role dipisahkan dari menu pelanggan. Pertahankan komponen data, tabel, drawer/form, charcoal sidebar, lime action dan workspace terang. Jangan membuat landing admin.

NAVIGASI
Dashboard, Pesanan, Area, Properti, Mitra, Konsultasi, Dukungan & Refund, Paket/Kapasitas, Aktivitas. Topbar memiliki breadcrumb, notifikasi dan profil Admin. Default dashboard berisi antrean “Perlu Dikerjakan”, deadline dan next action; jumlah ringkasan dihitung dari fixture, tanpa grafik penjualan dekoratif.

UC-A01 — MASTER DATA
Tabel zona dengan versi batas, sumber, status dan aksi edit/arsip. Zona komersial bisa lintas kelurahan. Tabel unit properti dengan banyak listing, sumber, koordinat/ketepatan, harga sewa tahunan, luas/fasilitas dan izin berbagi kontak. Tabel mitra beserta kompetensi, konsep, ketersediaan/kapasitas dan undangan akun. Harga paket/nominal komponen masih placeholder; perubahan katalog tidak menulis ulang order lama. Tidak diperlukan akun agen properti.

UC-A02 — PESANAN DAN SLA
Tabel filter/search berisi ID, customer, konsep, tahap pengerjaan, deadline WIB, partner dan prioritas tindakan. Detail tab: Kebutuhan, Area, Kandidat, Penugasan, Percakapan, Pembayaran/Dukungan dan Aktivitas. Status payment/report/consultation/support tetap terpisah. Log mulai/selesai kerja dicatat ketika action terjadi, tidak bisa diubah mundur untuk mengurangi refund.

UC-A03 — REVIEW AREA
Panel kandidat zona hasil sistem dengan peta ilustratif, bukti/indikator, alasan dan preview customer. Admin meninjau lalu “Kirim Rekomendasi”; pilihan akhir tetap customer. Sebelum dikirim, kandidat internal tidak terlihat di akun pelanggan.

UC-A04 — PENUGASAN
Tawarkan ke mitra, pantau diterima/ditolak/kedaluwarsa; satu penugasan aktif per pesanan. Penolakan/expiry menawarkan berurutan ke mitra lain yang tersedia, atau eskalasi bila tidak ada. Tenggat customer tidak pause. Pencabutan tugas memerlukan alasan dan mencabut akses mock, sambil mempertahankan histori/atribusi laporan.

UC-A05 — KANDIDAT DAN VERIFIKASI
Kelola kandidat per order dan form verifikasi jarak jauh: pihak sumber, waktu, metode, harga, mandatory checks, bukti, status belum terkonfirmasi/tersedia/tidak tersedia. Iklan aktif saja bukan konfirmasi. Properti lama tetap perlu verifikasi untuk order baru. Canonical unit yang sama tidak boleh dihitung dua kali. Admin menyerahkan data untuk review; tidak mempunyai tombol menerbitkan laporan final.

UC-A06 — KOMUNIKASI
Dua kanal jelas: “Percakapan Pelanggan” dan “Catatan Internal Mitra”, dengan audience label dan attachment sesuai kanal. Draft pesan tidak terbawa diam-diam saat pindah audience. Customer tidak membuka internal; partner tidak membaca chat pelanggan.

HASIL
Aksi mock admin memperbarui pesanan yang sama pada tampilan customer/partner. Filter, drawer edit, review rekomendasi dan penawaran benar-benar berjalan. Lengkapi no data, bukti kurang, partner tak tersedia, expired dan konflik data. Sidebar mobile berupa drawer; desktop tetap padat dan mudah dipindai.
```

## Prompt 4 — admin: refund, konsultasi dan tindak lanjut

```text
Lanjutkan workspace admin LokasiQ; tidak perlu mengulang shell atau menambahkan halaman pemasaran.

UC-A07 — REFUND DAN PEMBATALAN
Tabel kasus berisi order, pemicu, nominal/komponen, hasil eligibility, tahap persetujuan, status provider dan next action. Drawer pemeriksaan menampilkan payment awal, rincian harga checkout, log kerja, refund sebelumnya, reservasi dana dan sisa alokasi. Sistem mengusulkan perhitungan; admin menyetujui sebelum request provider.
Refund penuh setelah sebagian hanya mengembalikan sisa. Klik berulang/retry tidak membuat refund baru, total tidak melampaui payment/sisa komponen. Hasil provider belum pasti masuk rekonsiliasi dan reservasi tidak dilepas otomatis. Bila nominal belum dikonfigurasi, tampilkan placeholder dan blokir aksi nominal. Harga uji hanya jika evaluator mengisi konfigurasi simulasi dengan label jelas, bukan harga jual final. Refund konsultasi tidak menghapus report.

UC-A08 — PENJADWALAN KONSULTASI
Tabel/kalender kerja: usulan, kesepakatan customer/partner, jadwal terkonfirmasi, hadir/selesai, batal/no-show. Admin mengonfirmasi setelah kesepakatan; waktu yang lewat tidak otomatis completed. Kuota reschedule biasa ≥24 jam dan pengecualian customer dipisahkan; kegagalan mitra tidak memakai keduanya. Catat alasan, waktu pemberitahuan, sesi pengganti dan ringkasan.

UC-A09 — KOREKSI DAN PENGGANTI
Tiket koreksi menautkan brief/laporan versi terkait; perbaiki bukti dan kirim kembali ke mitra untuk review/publikasi. Tidak ada aksi admin menerbitkan report. Klaim pengganti diperiksa menurut laporan pertama, jendela tujuh hari dan kandidat tersedia kurang dari dua. Klik “Mulai Pencarian Pengganti” memakai satu upaya setelah valid; pengajuan/klik ulang tidak menggandakan hak. Gagal memulihkan minimum dua memunculkan kasus refund komponen pencarian.

TENGGAT DAN AUDIT
Jika terlambat, admin mengusulkan tenggat baru dan menunggu keputusan customer atau refund penuh; tidak menerima atas nama customer. Activity panel mencatat waktu, pelaku, perubahan dan persetujuan dari aksi mock yang benar terjadi. Ringkasan paket/kesiapan checkout adalah form konfigurasi internal, bukan halaman penawaran berlangganan.

HASIL
Kasus yang diajukan customer muncul dalam antrean admin; status dan hak tetap konsisten di kedua role. Gunakan detail drawer, tabel dengan filter, dialog tindakan berisi akibat/nominal, status pending/error dan retry. Tidak ada pembayaran nyata atau request gateway.
```

## Prompt 5 — mitra: review, analisis dan penerbitan

```text
Tambahkan workspace MITRA setelah login pada prototipe LokasiQ yang sama. Route awal /mitra/dashboard dengan akun mitra fiktif sudah masuk. Gunakan app shell yang konsisten, bukan landing atau portofolio konsultan.

NAVIGASI
Dashboard, Tawaran Tugas, Penugasan Aktif, Analisis & Laporan, Konsultasi, Ketersediaan. Dashboard berisi pekerjaan review, deadline dan konsultasi terdekat. Harga paket, refund, chat pelanggan dan seluruh order yang tidak ditugaskan tidak terlihat.

UC-M01 — TAWARAN
Tabel/kartu tugas berisi konsep, cakupan, lingkup tugas, deadline dan expiry. Sebelum menerima hanya preview minimum. Terima/Tolak memperbarui offer yang sama dari admin. Offer kedaluwarsa, kapasitas penuh atau sudah selesai tidak bisa diterima. Satu partner aktif per order.

UC-M02 — REVIEW BUKTI
Detail assignment berisi kebutuhan relevan termasuk budget sewa, zona customer, kandidat, mandatory checks, verifikasi dan sumber. Budget sewa berbeda dari harga jasa. Mitra menandai bukti kurang dan mengirim catatan internal ke admin; pencarian/verifikasi primer dilakukan admin.

UC-M03 — EDITOR BOBOT
Tabel kriteria: indikator, bobot angka, satuan/radius, arah pengaruh, aturan normalisasi, sumber dan alasan. Total live harus 100%; konfigurasi konsisten antar kandidat. Tampilkan data mentah, skor komponen dan total dari satu perhitungan demo yang transparan. Input belum diketahui tetap kosong/null dan bisa memblokir total. Kriteria wajib yang gagal tidak bisa ditutupi skor tinggi.

UC-M04 — REVIEW DAN TERBITKAN
Split view data kandidat/preview report dan checklist validasi: assignment aktif, 2–3 unit berbeda lolos, tersedia terkonfirmasi, data sebanding, bobot 100%, serta review sesuai versi input terbaru. Tombol “Terbitkan Laporan” milik mitra, tanpa persetujuan admin tambahan. Perubahan data setelah review menginvalidasi kesiapan. Publikasi membuat snapshot sekali dan menampilkan hasil di akun customer terkait; double click tidak membuat dua versi.

UC-M05 — VERSI KOREKSI/PENGGANTI
Perlihatkan alasan revisi, perbedaan bukti dan preview versi baru. Versi lama tetap terbaca. Koreksi tidak memakai hak pengganti; versi baru tidak mengulang tanggal awal laporan/jendela support. Hasil yang gagal syarat tidak ditandai fulfilled.

UC-M06 — KONSULTASI
Konfirmasi ketersediaan kepada admin, agenda sesi 30 menit, tautan privat, kehadiran dan ringkasan. Admin mengoordinasikan waktu final. Partner batal/no-show memberi alasan agar customer memilih jadwal baru/refund komponen melalui admin.

HASIL
Alur admin menawarkan → partner menerima → review/bobot → publish → customer melihat laporan bekerja melalui mock state yang sama. Tugas dicabut menghilangkan akses operasional, histori atribusi tetap disimpan. Sediakan validasi, loading/empty/error dan layout mobile. UI berisi tabel/editor/checklist kerja, bukan kartu jasa atau CTA merekrut mitra.
```

## Prompt 6 — audit use case dan konsistensi lintas role

```text
Audit dan lengkapi prototipe LokasiQ sebagai aplikasi setelah login. Pertahankan keputusan visual dan seluruh halaman kerja yang telah dibuat. Root langsung membuka dashboard pelanggan; pratinjau admin/mitra memakai akun contoh terpisah dan alat preview kecil, bukan tombol berganti role dalam menu pelanggan. Tidak perlu membuat login, landing, hero atau halaman promosi pada iterasi ini.

WALKTHROUGH
1. Customer membuka Dashboard → Pesanan Saya → detail order → memilih area dari rekomendasi yang dikirim admin.
2. Admin membuka order yang sama → memverifikasi kandidat → menawarkan ke partner.
3. Partner menerima → review bukti → bobot 100% → publikasi jika semua valid.
4. Customer membuka report terbit → membandingkan → mengajukan jadwal konsultasi/koreksi/support.
5. Admin mengoordinasikan, mencatat persetujuan dan menindaklanjuti sesuai hak; status terbaca konsisten oleh role terkait.
Semua data fiktif dan state terkait adalah simulasi, bukan bukti integrasi backend produksi.

PENGECEKAN
- Dashboard/tabel/detail memakai ID dan nilai yang sama; angka ringkasan bukan dekorasi.
- Customer dengan dua pesanan tidak mencampurkan brief, chat, payment, report atau hak. URL order customer lain ditolak dalam mock guard.
- Payment sebelum pilihan area; pending payment tidak memulai layanan. Satu konsep per pesanan.
- Satu unit tiga iklan tetap satu kandidat; minimum dua dan maksimum tiga properti berbeda untuk laporan pemenuhan.
- Bobot 99/101 atau mandatory check gagal memblokir publikasi. Data kurang tidak menjadi nol, skor tinggi tidak melewati hard filter.
- Admin tidak publish laporan; partner tidak approve refund atau membaca chat customer.
- Input berubah setelah review memerlukan review ulang; report lama tidak berubah.
- Tenggat WIB tidak pause atau diperpanjang sepihak. Gunakan jam simulasi terpisah dari jam perangkat untuk mencoba keterlambatan.
- Reschedule tepat 24 jam memenuhi syarat biasa; <24 jam masuk pengecualian. Kuota terpisah, partner failure tidak menguranginya.
- Satu upaya pengganti dalam tujuh hari bila tersedia <2; klaim ditolak tidak memakai hak. Report versi baru tidak mereset jendela.
- Refund eligible/approved/processing/success/error dibedakan. Harga kosong bukan nol; dana yang sudah dialokasikan tidak dipakai dua kali.
- Tombol/filter/form benar-benar menjalankan aksi, tidak sekadar toast sukses. File PDF hanya dinyatakan siap jika ada hasil; print preview diberi nama yang tepat.

VISUAL DAN RESPONSIF
Periksa 1440, 768, 390 dan 360 px. Sidebar menjadi drawer, tab/tabel tetap terjangkau, halaman tidak scroll horizontal. Tabel lokal boleh scroll dengan petunjuk/alternatif kartu. Teks normal memiliki kontras memadai pada kaca sebenarnya, form berlabel, focus jelas, error dekat field, status icon+teks, tombol sentuh 44 px. Peta punya daftar alternatif; modal dapat dioperasikan keyboard. Gunakan body 14–16 px dan judul halaman wajar; tidak ada hero foto/slogan/headline promosi di dashboard.

HASIL
Sampaikan route per role, use case yang sudah dicakup, cara mencoba fixture, interaksi yang benar-benar berfungsi dan hal yang belum dibuat. Perbaiki error preview jika ditemukan. Jangan mengklaim pengujian atau integrasi nyata yang belum dijalankan. Hasil harus terasa seperti web app manajemen layanan yang sudah digunakan pelanggan dan pengelola.
```

## Pemetaan use case ke layar setelah login

| Use case PRD | Layar / tindakan kerja | Prompt |
| --- | --- | --- |
| UC-P01 | Profil/Pengaturan; login diasumsikan sudah selesai | 1 |
| UC-P02 | Wizard brief, simpan/lanjutkan draf dan review | 1 |
| UC-P03 | Ringkasan transaksi dan status pembayaran per order | 1 |
| UC-P04 | Detail order → Area → konfirmasi pilihan | 0, 1 |
| UC-P05 | Dashboard/Pesanan → progres, deadline dan chat admin | 0, 1 |
| UC-P06 | Laporan terbit, perbandingan, versi, cetak/PDF dan koreksi | 0, 2 |
| UC-P07 | Konsultasi → usulan/konfirmasi/reschedule/ringkasan | 2 |
| UC-P08 | Bantuan → pembatalan/refund/pilihan tenggat | 2 |
| UC-P09 | Bantuan → klaim pengganti dan status upaya | 2 |
| UC-A01 | Area/Properti/Mitra/Paket/Kapasitas | 3, 4 |
| UC-A02 | Dashboard admin dan tabel/detail order/SLA | 3 |
| UC-A03 | Review dan kirim rekomendasi area | 3 |
| UC-A04 | Offer/penugasan, eskalasi dan pencabutan | 3 |
| UC-A05 | Kandidat order, listing sumber dan form verifikasi | 3 |
| UC-A06 | Percakapan customer dan kanal internal terpisah | 3 |
| UC-A07 | Antrean refund/pembatalan, perhitungan dan persetujuan | 4 |
| UC-A08 | Koordinasi jadwal, kehadiran dan pengecualian | 4 |
| UC-A09 | Koreksi bukti, upaya pengganti dan tindak lanjut | 4 |
| UC-M01 | Daftar tawaran dan terima/tolak | 5 |
| UC-M02 | Assignment → kebutuhan/bukti → minta perbaikan | 5 |
| UC-M03 | Editor kriteria/bobot dan perbandingan kandidat | 5 |
| UC-M04 | Review/checklist dan penerbitan | 5 |
| UC-M05 | Koreksi/pengganti dan versi laporan | 5 |
| UC-M06 | Agenda, ketersediaan, kehadiran dan ringkasan sesi | 5 |

Prompt 6 memeriksa seluruh kelompok setelah terbangun. Pemetaan ini menjelaskan cakupan yang diminta, bukan klaim bahwa hasil Figma Make sudah dibuat atau tervalidasi. Paket Stitch tidak ditimpa; PRD dan kebijakan bisnis tidak berubah.
