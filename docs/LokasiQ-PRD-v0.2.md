# LokasiQ — Product Requirements Document

**Versi:** 0.7  
**Tanggal:** 24 Desember 2026 — Asia/Jakarta  
**Status:** draf acuan desain dan implementasi, berdasarkan 49 jawaban discovery serta pilihan teknologi PHP/Laravel. Flow, use case, pembagian hak akses, serta ERD 37 tabel bisnis sudah dirinci; konfigurasi operasional, validasi bisnis, dan prasyarat peluncuran tetap ditandai. File aktif diperbarui langsung tanpa membuat salinan versi baru.  
**Pemilik produk:** pendiri LokasiQ.  
**Target:** uji dengan pelanggan berbayar dalam 2–3 bulan.

Dokumen ini membedakan **keputusan pengguna**, **usulan pelaksanaan**, dan **hipotesis yang perlu diuji**. Versi ini belum menyatakan bahwa permintaan pasar, kualitas skor, kapasitas layanan, dan harga telah tervalidasi.

## 1. Ringkasan produk

LokasiQ adalah layanan web berbayar yang membantu calon pemilik coffee shop pertama menemukan area, memilih area yang ingin ditelusuri, dan memperoleh perbandingan 2–3 properti sewa di Jabodetabek. Layanan mencakup laporan dengan skor berbobot yang ditetapkan mitra per pesanan serta konsultasi 30 menit setelah laporan tersedia.

Produk menggabungkan pengolahan data geospasial, kurasi listing, verifikasi jarak jauh, dan peninjauan manusia. Nilai yang dijual adalah penghematan waktu riset dan perbandingan yang dapat ditelusuri sumbernya.

**Pernyataan kebutuhan pengguna:** “Saya ingin membuka coffee shop pertama. Bantu saya memahami area yang sesuai dengan konsep dan anggaran saya, lalu beri pilihan properti yang masih tersedia beserta alasan perbandingannya sebelum saya survei dan bernegosiasi.”

Hasil analisis merupakan bahan penyaringan dan survei. Skor menunjukkan kesesuaian dengan kriteria pesanan; angka 80/100 tidak berarti peluang keberhasilan usaha sebesar 80%.

## 2. Keputusan yang sudah ditetapkan

| Aspek | Keputusan pengguna |
| --- | --- |
| Pengguna utama | Calon pemilik yang membuka coffee shop pertama. |
| Konsep usaha | Takeaway dan dine-in; kriteria analisis harus berbeda. |
| Wilayah | Jabodetabek; kandidat dalam satu pesanan dapat lintas kota. |
| Penemuan area | LokasiQ menyarankan area dari profil kebutuhan; pelanggan memilih sebelum pencarian properti. |
| Paket awal | Maksimal 3 properti total dari area pilihan pelanggan, satu laporan, satu konsultasi 30 menit. |
| Minimum pemenuhan | Sedikitnya 2 properti terverifikasi yang memenuhi seluruh kriteria wajib. |
| Sumber properti | Kurasi manual dan verifikasi sumber listing; akses listing belum dimiliki. |
| Cakupan verifikasi | Jarak jauh melalui sumber listing atau agen/pemilik. Survei fisik dilakukan pelanggan. |
| Penilaian | Skor berbobot; indikator, bobot, sumber, dan asumsi terlihat. |
| Penentu bobot | Mitra menetapkan bobot khusus untuk setiap pesanan. |
| Konsultasi | Mitra yang berpengalaman dalam bisnis coffee shop atau properti. Mitra belum direkrut. |
| Pembayaran | Pelanggan membayar paket di awal. |
| Harga | Ditetapkan setelah biaya kerja dan jasa mitra diketahui. |
| Tenggat | Pemilihan area dan laporan termasuk dalam 2–3 hari kerja setelah pembayaran dan kebutuhan lengkap. |
| Konsultasi dan tenggat | Laporan harus siap dalam tenggat tersebut; konsultasi dijadwalkan sesudahnya. |
| Kegagalan pemenuhan | Refund penuh bila minimum tidak tercapai dan pelanggan tidak menyetujui perubahan kebutuhan. |
| Pelanggan tidak memilih area | Refund penuh bila pilihan tidak masuk tepat waktu. Tidak memilihkan area tanpa persetujuan. |
| Dukungan ketersediaan | Satu kali pencarian pengganti dalam 7 hari kalender setelah laporan jika tersisa kurang dari 2 properti. |
| Keterlambatan laporan | Pelanggan memilih refund penuh atau tenggat baru yang disepakati; tenggat tidak diperpanjang sepihak. |
| Pengganti gagal | Refund komponen pencarian properti; nominal komponen dijelaskan sebelum pembelian. |
| Penjadwalan ulang konsultasi | Satu kali dengan pemberitahuan minimal 24 jam sebelum sesi. |
| Anggaran alat | Maksimal Rp500.000/bulan untuk hosting, data, dan alat; biaya tenaga kerja serta jasa mitra terpisah. |
| Prioritas | Pengujian bisnis dengan pelanggan berbayar. |
| Role internal | Satu admin pemilik; tidak ada pemisahan owner/staf operasional pada MVP. |
| Role akun | Tepat satu role per akun untuk MVP: customer, admin, atau partner. |
| Pesanan pelanggan | Boleh beberapa pesanan aktif per pelanggan; setiap pesanan memiliki satu konsep, brief, pembayaran dan laporan sendiri, dengan batas kapasitas layanan. |
| Area rekomendasi | Zona komersial yang dikurasi dengan batas sendiri, dapat melintasi kelurahan. |
| Katalog properti | Bersama lintas pesanan; setiap pesanan tetap membutuhkan verifikasi ulang dan snapshot laporan sendiri. |
| Kontak properti | Laporan memuat kontak yang diizinkan dibagikan atau tautan listing agar pelanggan dapat menghubungi langsung. |
| Akses awal pelanggan | Wajib login sebelum mengisi kebutuhan; draf tersimpan di akun. |
| Tanggung jawab mitra | Review data, bobot khusus pesanan, analisis, penerbitan laporan, dan konsultasi; pencarian/verifikasi listing oleh admin. |
| Penugasan | Admin menawarkan; mitra menerima/menolak. Sistem menawarkan ulang ke mitra tersedia jika ditolak/tidak merespons; admin memantau. |
| Pengiriman area | Kandidat disusun sistem dari katalog dan profil, ditinjau admin, lalu dikirim. |
| Penerbitan laporan | Mitra yang menerima penugasan menerbitkan langsung setelah seluruh validasi sistem lulus. |
| Percakapan | Thread pelanggan–admin terpisah dari catatan internal admin–mitra. |
| Koreksi paket | Koreksi fakta atau ketidaksesuaian brief; perubahan preferensi diproses terpisah. |
| Jadwal konsultasi | Diatur admin setelah koordinasi pelanggan dan mitra. |
| Otoritas refund | Sistem menghitung kelayakan/nominal; admin menyetujui sebelum permintaan dikirim ke gateway. |
| Pembatalan sukarela | Refund penuh sebelum pencarian; setelah pencarian, refund komponen yang belum dikerjakan menurut perhitungan admin. |
| Pelanggan tidak hadir/perubahan kurang dari 24 jam | Ditawarkan satu sesi pengganti gratis, maksimal satu pengecualian per pesanan. |
| Mitra membatalkan/tidak hadir | Pelanggan memilih jadwal baru tanpa biaya atau refund komponen konsultasi; hak reschedule pelanggan tetap utuh. |

### 2.1 Identitas visual dan hasil desain — keputusan 24 Oktober 2026

Pengguna memilih melanjutkan acuan visual `stitch_lokasiq_design_system.zip`: **espresso–krem**, **Playfair Display untuk judul**, serta **Poppins untuk isi dan UI**. Keputusan ini menggantikan arahan Charoe/lime sebelumnya. Detail komponen dan token tema terang/gelap mengikuti `docs/design-system.md` versi 0.2.

| Unsur | Acuan terbaru |
| --- | --- |
| Espresso utama | `#231815`; identitas, sidebar dan primary pada tema terang. |
| Panel espresso / cocoa | `#36241C` / `#4A3528`. |
| Krem / beige / putih | `#F7F4EF` / `#DFD7CB` / `#FFFFFF`. |
| Karamel | `#A67C52`; aksen terukur, dengan pasangan teks yang diperiksa kontrasnya. |
| Tipografi | Playfair Display 600/700 untuk judul; Poppins 400/500/600 untuk isi, angka, label, navigasi dan tabel. |
| Tahap hasil | UI ditinjau di **file Figma baru** terlebih dahulu; seluruh role pelanggan, admin dan mitra. |
| Status implementasi | Pemilihan Figma adalah media review desain; tidak mengubah rekomendasi stack produksi Laravel atau menyatakan backend sudah tersedia. |

Pada 24 Oktober 2026 pengguna juga meminta skill Taste untuk penyusunan UI; landing page, login, registrasi, dan lupa password harus disertakan. Arah komposisi dan adaptasinya dijelaskan di design system bagian 10.7a.

ZIP adalah referensi visual, bukan perubahan aturan bisnis. Hindari klaim audit fisik/legalitas, prediksi ROI, jumlah listing aktual, jaminan presisi 100%, atau isochrone/waktu tempuh yang muncul pada contoh ZIP. Gunakan verifikasi jarak jauh dan radius garis lurus 500 m/1 km sesuai PRD. Harga belum ditetapkan tetap ditampilkan jujur. Pelanggan wajib login sebelum brief; workspace berfokus tugas tanpa hero pemasaran.

### 2.2 Eksplorasi titik peta oleh pelanggan — keputusan 24 Desember 2026

Pengguna memutuskan bahwa **pelanggan boleh memilih titik mana pun di peta Jabodetabek dan langsung melihat skor eksplorasi** sebagai indikasi awal. Laporan resmi tetap dibuat mitra dan melalui alur review admin seperti semula.

| Aspek | Keputusan |
| --- | --- |
| Siapa | Pelanggan yang sudah login (tidak wajib memiliki pesanan aktif). Admin dan mitra dapat memakai fitur yang sama sebagai alat bantu internal. |
| Masukan | Satu titik (latitude, longitude) di dalam cakupan Jabodetabek dan konsep (takeaway atau dine-in). |
| Keluaran | Skor indikatif 0–100, tipe kawasan, alasan positif/negatif per kriteria, komponen yang tidak diketahui, alternatif sel terdekat dengan skor lebih tinggi, versi model, waktu data, dan atribusi sumber. |
| Metode | Model hybrid berbasis grid heksagon H3 yang dihitung offline: sinyal permintaan dari PU learning, skor berbobot multikriteria per konsep, serta label tipe kawasan dari clustering. Dilayani oleh layanan ML terpisah (FastAPI) dan dipanggil Laravel. |
| Status hukum skor | **Indikatif, bukan laporan.** Tidak memuat properti, tidak menggantikan bobot mitra, tidak masuk snapshot laporan, dan tidak memengaruhi status pesanan. |

Keputusan ini **mengubah** sebagian makna FR-04: kandidat area pada pesanan tetap ditinjau admin sebelum dikirim, tetapi skor eksplorasi titik peta boleh dilihat pelanggan tanpa review admin karena tidak berstatus rekomendasi pesanan. Batas makna skor wajib ditampilkan setiap kali skor muncul.

## 3. Masalah dan konteks pasar

### Hipotesis masalah

- Pemula kesulitan menerjemahkan konsep coffee shop menjadi kriteria area dan properti.
- Informasi pasar, listing, sewa, fasilitas, serta hasil survei tersebar di banyak tempat.
- Listing yang tampak sesuai belum tentu masih tersedia atau memenuhi kebutuhan operasional.
- Pemula membutuhkan penjelasan untuk memahami tradeoff biaya, target pasar, dan kondisi lokasi.
- Mereka bersedia membayar riset yang menghasilkan kandidat yang dapat ditindaklanjuti.

Hipotesis ini perlu diuji melalui wawancara, simulasi pemesanan, dan penjualan pilot. Percakapan discovery menetapkan arah produk, bukan membuktikan kebutuhan pasar.

### Kompetitor yang telah ditemukan

| Produk | Irisan dengan LokasiQ |
| --- | --- |
| GEO MAPID | Site selection, site analysis, POI, demografi, dan pembobotan kriteria. |
| Bvarta LOKASI Intelligence | Analisis area, profil lokasi, data mobilitas, serta pemilihan lokasi ekspansi. |
| Telkomsel SiteSense | Analisis lokasi berbasis data telko, demografi, mobilitas, dan segmentasi pasar. |
| Cityplan | Pemilihan lokasi cabang, pemetaan kompetitor, dan cakupan pasar. |

**Hipotesis pembeda:** paket untuk pembuka coffee shop pertama yang menghubungkan profil kebutuhan → area pilihan → listing yang diperiksa → perbandingan transparan → konsultasi. Belum diklaim bahwa kompetitor tidak menyediakan alur serupa atau bahwa LokasiQ lebih murah/lebih akurat.

## 4. Sasaran, ukuran keberhasilan, dan cakupan

### Sasaran MVP

1. Memungkinkan pelanggan membeli satu paket dan mengikuti proses sampai laporan, konsultasi, atau refund selesai.
2. Menghasilkan 2–3 kandidat yang dapat ditelusuri sumber dan verifikasinya.
3. Menunjukkan alasan rekomendasi serta batas data kepada pemula.
4. Mengukur biaya dan kapasitas layanan sebelum memperbesar penjualan.

### Target pilot — usulan untuk ditinjau

| Ukuran | Definisi/target awal |
| --- | --- |
| Pelanggan berbayar | 5 pesanan pertama dalam 4 minggu sejak penjualan dibuka. Ini target eksperimen. |
| Kepatuhan tenggat | Setiap pesanan yang dipenuhi menerima laporan paling lambat batas yang ditampilkan saat membeli. Pelanggaran tetap dicatat walau dana kemudian dikembalikan. |
| Kelengkapan pemenuhan | Setiap pesanan yang ditandai terpenuhi memiliki minimal 2 properti lolos kriteria wajib. |
| Ketertelusuran | Semua listing dan indikator penilaian mempunyai sumber serta waktu pengambilan/verifikasi. |
| Kegunaan | Catat apakah pelanggan dapat memilih kandidat untuk survei; jangan menyamakan survei atau sewa dengan keberhasilan bisnis. |
| Kepuasan | Catat penilaian setelah konsultasi dan alasan ketidakpuasan; ukuran sampel pilot tidak dipakai untuk klaim pasar luas. |
| Ekonomi pesanan | Hitung pendapatan setelah biaya pembayaran, kurasi, mitra, alat, dukungan, dan refund. Waktu pendiri tetap dinilai sebagai biaya. |

### P0 — wajib sebelum pilot berbayar

- Profil kebutuhan, pembayaran, status pesanan, rekomendasi area, pilihan pelanggan.
- Kurasi dan verifikasi listing; pemeriksaan kriteria wajib.
- Analisis radius 500 m dan 1 km dengan jarak garis lurus.
- Skor khusus pesanan, penjelasan, laporan web dan PDF.
- Pengelolaan konsultasi, refund, dan satu kali pencarian pengganti.
- Akses pelanggan dan pengelola, pemisahan data antar pelanggan, serta catatan perubahan.

### P1 — setelah pipeline ML tervalidasi

- Eksplorasi titik peta dengan skor indikatif untuk pelanggan (bagian 2.2, FR-32). Fitur ini boleh diluncurkan setelah pilot dimulai dan tidak menjadi syarat penjualan paket.

### Di luar MVP

- Prediksi omzet/laba, pengukuran pengunjung langsung, dan jaminan kesuksesan.
- Inventaris lengkap semua properti di Jabodetabek, atau rekomendasi resmi (terverifikasi mitra) untuk setiap titik. Skor eksplorasi titik peta pada FR-32 bersifat indikatif dan bukan rekomendasi resmi.
- Pengukuran waktu tempuh, rute kendaraan, atau aksesibilitas aktual hanya dari jarak garis lurus.
- Scraping sumber yang tidak mengizinkan pemanfaatan datanya.
- Pemeriksaan legalitas, status kepemilikan, kelayakan struktur, serta pengurusan izin.
- Transaksi sewa, negosiasi sebagai perwakilan pelanggan, atau reservasi properti.
- Survei fisik, konsultasi tanpa batas, atau perubahan kebutuhan tanpa batas.
- Langganan, marketplace agen, aplikasi native, dan dukungan kategori usaha lain.

## 5. Flow sistem, role, dan use case

Bagian ini memuat 15 keputusan discovery lanjutan mengenai role dan alur layanan. Nama status serta pengelompokan use case adalah rancangan implementasi dari keputusan tersebut. Detail konfigurasi waktu dan kapasitas tetap harus diuji sebelum peluncuran.

### 5.1 Aktor dan batas tanggung jawab

| Aktor | Tanggung jawab | Batas akses |
| --- | --- | --- |
| **Pelanggan** | Login, menyimpan brief, membeli paket, memilih area, memberikan klarifikasi, membaca laporan, meminta koreksi/pengganti/refund, dan mengikuti konsultasi. | Hanya data serta pesanan sendiri. Tidak melihat draf analisis, catatan internal, atau pesanan pelanggan lain. |
| **Admin pemilik** | Satu pengelola internal untuk katalog, paket, kapasitas, peninjauan area, pencarian dan verifikasi listing, penugasan, koordinasi konsultasi, dukungan, serta persetujuan refund. | Dapat mengakses operasional seluruh pesanan. Penerbitan laporan tetap menjadi tindakan mitra yang menerima tugas dan lolos validasi sistem. |
| **Mitra** | Menerima/menolak penugasan, meninjau data, meminta perbaikan, menetapkan bobot, menyusun dan menyetujui analisis, menerbitkan laporan, serta memberikan konsultasi. | Hanya konteks yang diperlukan pada penugasan yang diterima. Tidak mencari/verifikasi listing sebagai tanggung jawab utama, tidak membaca thread pelanggan–admin, dan tidak menyetujui refund. |
| **Sistem** | Memvalidasi data, menyusun kandidat area, menghitung indikator/skor, menawarkan ulang penugasan, menjalankan pengingat, menghitung kelayakan/nominal refund, dan mencatat kejadian. | Otomasi menerapkan aturan dan hak akses. Refund dikirim ke gateway setelah persetujuan admin; rekomendasi area dikirim setelah review admin; laporan terbit melalui tindakan mitra. |
| **Penyedia pembayaran** | Memproses pembayaran/refund dan menyampaikan status melalui integrasi terverifikasi. | Aktor eksternal, bukan akun pengguna LokasiQ. |

Pengunjung tanpa akun boleh membaca informasi publik dan paket. Sebelum mengisi kebutuhan, pengguna wajib login/registrasi sebagai pelanggan. Akun mitra dibuat atau diundang admin; pengguna tidak dapat menaikkan role sendiri melalui form registrasi.

### 5.2 Matriks hak akses

“Pesanan sendiri” berarti pelanggan adalah pemiliknya. “Penugasan aktif” berarti mitra telah menerima dan penugasannya belum dicabut; pratinjau tawaran hanya berisi konsep, area/cakupan, ringkasan tugas, dan tenggat yang diperlukan untuk memutuskan menerima.

| Tindakan/data | Pelanggan | Admin pemilik | Mitra |
| --- | --- | --- | --- |
| Membuat/menyimpan draf brief | Milik sendiri | Membaca untuk dukungan sesuai kebutuhan | Tidak |
| Mengubah brief setelah pembayaran | Mengajukan; tidak menimpa brief yang disepakati | Mencatat perubahan setelah disepakati | Mengusulkan melalui catatan internal |
| Mengelola paket, katalog, dan akun mitra | Tidak | Ya | Tidak |
| Membayar/melihat transaksi paket | Pesanan sendiri | Seluruh transaksi terkait layanan | Tidak |
| Meninjau/mengirim rekomendasi area | Membaca hasil yang dikirim | Ya | Membaca konteks pada penugasan aktif |
| Melihat skor eksplorasi titik peta (indikatif) | Ya, setelah login | Ya | Ya |
| Memilih area | Pesanan sendiri | Membaca; tidak memilihkan sepihak | Membaca pada penugasan aktif |
| Mencari/verifikasi/mengubah listing | Tidak | Ya | Membaca bukti dan meminta perbaikan |
| Menerima/menolak tawaran tugas | Tidak | Membuat/memantau penawaran | Tawaran untuk dirinya |
| Mengatur bobot dan menyetujui analisis | Membaca hasil final | Membaca dan menindaklanjuti kekurangan data | Penugasan aktif |
| Menerbitkan laporan final/koreksi | Tidak | Tidak sebagai penerbit final | Penugasan aktif; validasi wajib lulus |
| Membaca/mengunduh laporan | Versi yang sudah terbit pada pesanan sendiri | Ya | Sesuai penugasan dan kebutuhan layanan |
| Percakapan pelanggan–admin | Pesanan sendiri | Ya | Tidak |
| Catatan internal admin–mitra | Tidak | Ya | Penugasan aktif |
| Menetapkan jadwal konsultasi | Mengusulkan/menyetujui waktu | Mengatur setelah koordinasi | Mengonfirmasi ketersediaan |
| Meminta koreksi/pengganti/refund | Pesanan sendiri | Memeriksa/memproses | Memberikan masukan teknis bila diperlukan |
| Menyetujui refund dan mengirim ke gateway | Tidak | Ya, setelah pemeriksaan | Tidak |

Mitra tidak memperoleh akses ke rincian pembayaran pelanggan, informasi pribadi yang tidak diperlukan, atau seluruh daftar pesanan. Budget sewa pada brief tetap dapat dilihat karena diperlukan untuk analisis; budget sewa berbeda dari pembayaran paket. Jika tugas dicabut, akses operasional lama dicabut tanpa menghapus atribusi dan audit laporan yang telah dibuat.

### 5.3 Flow utama dari pelanggan sampai konsultasi

| Tahap | Pelanggan | Admin pemilik | Mitra dan sistem |
| --- | --- | --- | --- |
| 1. Akun dan brief | Login sebelum mengisi; menyimpan draf, konsep takeaway/dine-in, budget dan kriteria wajib. | Menangani pertanyaan pelanggan jika diperlukan. | Sistem memvalidasi kelengkapan; pembayaran belum boleh dilanjutkan jika data wajib kosong. |
| 2. Pembayaran | Memeriksa rincian paket dan membayar. | Memantau pesanan baru serta kapasitas. | Sistem memverifikasi pembayaran di server, menyimpan brief/harga/kebijakan, dan menghitung tenggat. |
| 3. Kandidat area | Menunggu rekomendasi dan melihat tenggat pilihan. | Meninjau kandidat hasil sistem, alasan dan sumber, kemudian mengirim. | Sistem menyusun kandidat dari katalog dan profil kebutuhan. Penawaran tugas mitra dapat berjalan paralel dengan persiapan area. |
| 4. Pilihan area | Memilih area sebelum batas yang ditampilkan. | Mengingatkan atau menjawab klarifikasi; tidak mengubah pilihan sepihak. | Sistem menyimpan pilihan. Jika tidak dipilih tepat waktu, tandai refund penuh untuk persetujuan admin. |
| 5. Penelusuran properti | Melihat progres dan menjawab klarifikasi di thread pelanggan–admin. | Mencatat mulai pencarian, mencari listing, memverifikasi jarak jauh, dan melengkapi bukti. | Mitra menerima atau menolak tawaran. Sistem mencari mitra berikutnya jika tawaran ditolak/kedaluwarsa. |
| 6. Peninjauan dan skor | Menunggu laporan; draf internal belum terlihat. | Menyerahkan data siap review dan memperbaiki kekurangan yang diminta mitra. | Mitra meninjau, menetapkan bobot khusus pesanan sebelum skor final, dan menulis alasan. Sistem menghitung skor yang dapat ditelusuri. |
| 7. Penerbitan | Menerima notifikasi, membaca tabel/peta/penjelasan, dan mengunduh PDF. | Memantau hasil; tidak menjadi gerbang persetujuan tambahan untuk penerbitan. | Mitra menerbitkan langsung jika data, bobot, dan minimal 2 properti lolos seluruh validasi sistem. |
| 8. Koreksi | Meminta koreksi fakta atau ketidaksesuaian brief jika ada. | Memeriksa bukti dan memperbaiki data yang menjadi tanggung jawabnya. | Mitra meninjau ulang dampak analisis dan menerbitkan versi koreksi jika diperlukan. |
| 9. Konsultasi | Berkoordinasi tentang waktu dan mengikuti sesi 30 menit. | Mengatur jadwal setelah koordinasi kedua pihak; mencatat konfirmasi dan tindak lanjut. | Mitra mengonfirmasi waktu, memberikan sesi dan ringkasan. Sistem mengirim pengingat serta menyimpan hak reschedule. |
| 10. Dukungan | Melakukan survei sendiri dan mengajukan pengganti bila memenuhi syarat. | Memverifikasi klaim, melakukan satu kali pencarian pengganti, dan memproses refund bila perlu. | Mitra meninjau perubahan laporan; sistem menghitung kelayakan dukungan dan menyimpan audit. |

```mermaid
flowchart TD
    A["Pelanggan login dan melengkapi brief"] --> B["Pelanggan membayar"]
    B --> C{"Pembayaran terverifikasi?"}
    C -->|Belum| D["Tampilkan pending atau gagal"]
    C -->|Ya| E["Sistem menyusun kandidat area"]
    C -->|Ya| M["Admin menawarkan tugas ke mitra"]
    E --> F["Admin meninjau dan mengirim area"]
    F --> G{"Pelanggan memilih tepat waktu?"}
    G -->|Tidak| R["Sistem mengusulkan refund; admin menyetujui"]
    G -->|Ya| H["Admin mencari dan memverifikasi properti"]
    M --> N["Mitra menerima; jika ditolak sistem menawarkan ulang"]
    H --> I{"Data siap dan mitra sudah menerima?"}
    N --> I
    I -->|Ya| J["Mitra meninjau, menetapkan bobot, dan menyusun analisis"]
    J --> K{"Syarat penerbitan terpenuhi?"}
    K -->|Belum| L["Admin melengkapi data sesuai catatan mitra"]
    L --> J
    K -->|Ya| O["Mitra menerbitkan laporan"]
    O --> P["Admin mengoordinasikan jadwal konsultasi"]
    P --> Q["Pelanggan dan mitra mengikuti konsultasi"]
```

Diagram menunjukkan jalur utama. Loop perbaikan, penawaran mitra, dan klarifikasi tetap mengikuti tenggat; bila layanan tidak dapat dipenuhi atau terlambat, jalur refund/keputusan pelanggan berlaku. Tidak ada waktu tunggu mitra yang otomatis menghentikan SLA.

### 5.4 Penugasan mitra dan eskalasi

1. Admin menawarkan pesanan kepada mitra dari daftar yang dikelolanya. Sistem menyimpan waktu tawaran, batas respons, dan ringkasan yang boleh dibaca.
2. Mitra menerima atau menolak melalui akun sendiri. Penolakan dan kedaluwarsa dicatat pada tawaran, bukan menggagalkan seluruh pesanan secara otomatis.
3. Jika ditolak atau kedaluwarsa, sistem menawarkan secara berurutan kepada mitra lain yang memenuhi ketersediaan, kompetensi konsep, serta kapasitas yang dikonfigurasi. Admin mendapat notifikasi dan dapat memantau.
4. Sistem memastikan satu mitra aktif yang menerima tugas per pesanan pada MVP. Penerimaan tawaran lama/kedaluwarsa dan penerimaan bersamaan tidak boleh merebut tugas yang sudah diterima pihak lain.
5. Jika tidak ada kandidat yang tersedia, sistem mengeskalasi ke admin; tidak menetapkan mitra yang tidak tersedia atau mengulang penawaran tanpa batas. Admin menindaklanjuti sesuai tenggat, termasuk jalur kegagalan/refund yang berlaku.
6. Jika penugasan yang sudah diterima perlu diganti, admin mencatat alasan dan mencabut penugasan lama. Penawaran berikutnya tetap memerlukan penerimaan; audit peninjauan sebelumnya dipertahankan.

**Konfigurasi yang masih perlu ditetapkan sebelum pilot:** batas respons tawaran, definisi slot/ketersediaan mitra, kapasitas tugas, dan urutan kandidat. Nilai waktunya tidak boleh mengambil seluruh sisa SLA; harus diuji pada simulasi layanan.

### 5.5 Percakapan, koreksi, dan perubahan kebutuhan

- **Thread pelanggan–admin:** klarifikasi kebutuhan, pertanyaan progres, permintaan koreksi, dukungan, pilihan refund/tenggat baru, dan koordinasi konsultasi. Mitra tidak membaca thread ini.
- **Catatan internal admin–mitra:** bukti penelitian, isu data, permintaan perbaikan, alasan bobot, serta catatan peninjauan. Pelanggan tidak membaca catatan ini.
- Admin meneruskan kebutuhan yang relevan ke konteks penugasan atau ringkasan terstruktur, bukan membuka seluruh riwayat percakapan pelanggan.
- Pesan dan lampiran disimpan dengan penulis, waktu, jenis kanal, serta izin per pesanan. Mengetahui URL/ID lampiran tidak memberikan akses.
- Koreksi fakta/ketidaksesuaian brief termasuk paket. Permintaan dicatat → admin memeriksa → data diperbaiki bila terbukti → mitra meninjau dampaknya → mitra menerbitkan versi koreksi. Ini tidak memakai hak satu kali pencarian pengganti.
- Perubahan konsep, budget, area, atau preferensi setelah pembayaran diproses terpisah melalui admin. Biaya, ruang lingkup dan dampak tenggat dijelaskan dan disepakati sebelum kerja tambahan; brief awal tidak ditimpa diam-diam.
- Perubahan data/bobot setelah review membuat review terkait perlu diulang. Laporan lama tetap tersimpan, sedangkan penerbitan koreksi memerlukan validasi ulang oleh mitra.

### 5.6 Use case menurut role

| ID | Role | Use case | Prasyarat dan hasil utama |
| --- | --- | --- | --- |
| UC-P01 | Pelanggan | Registrasi/login dan mengelola profil | Setelah login, pelanggan dapat memulai draf miliknya. Registrasi publik hanya membuat role pelanggan. |
| UC-P02 | Pelanggan | Mengisi dan menyimpan draf brief | Draf dapat dilanjutkan di akun; brief lengkap dan versi yang dibeli tersimpan. |
| UC-P03 | Pelanggan | Membeli paket dan memantau pembayaran | Rincian harga/ketentuan terlihat; hanya pembayaran terverifikasi memulai pengerjaan. |
| UC-P04 | Pelanggan | Memilih area rekomendasi | Hanya rekomendasi yang sudah dikirim admin terlihat; pilihan tersimpan sebelum tenggat. |
| UC-P05 | Pelanggan | Mengirim klarifikasi dan memantau pesanan | Thread milik sendiri; melihat progres, tenggat, dan tindakan yang diperlukan. |
| UC-P06 | Pelanggan | Membaca/mengunduh laporan dan meminta koreksi | Hanya versi terbit; koreksi merujuk fakta atau brief yang disepakati. |
| UC-P07 | Pelanggan | Mengusulkan waktu, mengonfirmasi dan mengikuti konsultasi | Jadwal diatur admin setelah koordinasi; hak reschedule dan pengecualian tercatat. |
| UC-P08 | Pelanggan | Meminta pembatalan/refund atau memilih tenggat baru | Permintaan diverifikasi; sistem menghitung nominal dan admin menyetujui refund sebelum gateway. |
| UC-P09 | Pelanggan | Meminta pencarian pengganti | Masih dalam 7 hari, tersisa kurang dari 2, dan hak belum dipakai; kriteria awal menjadi acuan. |
| UC-P10 | Pelanggan | Mengeksplorasi titik di peta dan melihat skor indikatif | Login; titik dalam Jabodetabek; skor, alasan, komponen tidak diketahui, alternatif terdekat dan batas makna skor tampil. Tidak membuat pesanan atau rekomendasi resmi. |
| UC-A01 | Admin | Mengelola paket, katalog area, kapasitas dan akun mitra | Tindakan hanya admin; perubahan katalog tidak mengubah snapshot pesanan lama. |
| UC-A02 | Admin | Memantau pesanan, SLA dan tindak lanjut pelanggan | Melihat antrean, pembayaran, batas pilihan, kendala, dan kasus yang perlu keputusan. |
| UC-A03 | Admin | Meninjau/mengirim rekomendasi area | Kandidat sistem ditinjau sumber dan alasannya sebelum pelanggan diberi akses. |
| UC-A04 | Admin | Menawarkan/mengganti penugasan dan memantau penawaran ulang | Mitra tetap wajib menerima; penugasan lama dan eskalasi dapat ditelusuri. |
| UC-A05 | Admin | Mencari, memverifikasi dan menyerahkan data properti | Mulai kerja dan sumber tercatat; 2–3 kandidat lolos brief disiapkan untuk mitra. |
| UC-A06 | Admin | Menjawab thread pelanggan dan catatan internal | Memisahkan kanal dan meneruskan hanya konteks yang diperlukan mitra. |
| UC-A07 | Admin | Memeriksa/menyetujui refund dan pembatalan | Bukti, tahap kerja, nominal komponen dan pembayaran dicek; eksekusi tidak mendahului persetujuan. |
| UC-A08 | Admin | Mengatur konsultasi, reschedule dan kasus tidak hadir | Kesepakatan kedua pihak dicatat; hak pelanggan dan sebab perubahan dibedakan. |
| UC-A09 | Admin | Menangani koreksi serta pencarian pengganti | Bukti diperbaiki dan dikirim kembali untuk review; admin tidak menerbitkan laporan teknis sendiri. |
| UC-M01 | Mitra | Meninjau dan menerima/menolak tawaran | Sebelum menerima hanya pratinjau terbatas; setelah menerima akses sesuai penugasan. |
| UC-M02 | Mitra | Meninjau data dan meminta perbaikan | Menandai bukti/indikator kurang lengkap melalui kanal internal; tidak meloloskan data tidak diketahui. |
| UC-M03 | Mitra | Menetapkan bobot dan menyusun analisis | Konfigurasi konsisten pada kandidat pesanan, berjumlah 100%, dan alasan tersimpan. |
| UC-M04 | Mitra | Menyetujui dan menerbitkan laporan | Penugasan aktif dan seluruh validasi lulus; tidak memerlukan persetujuan akhir admin. |
| UC-M05 | Mitra | Meninjau serta menerbitkan laporan koreksi/pengganti | Versi baru ditelusuri; versi lama tidak dihapus atau ditimpa. |
| UC-M06 | Mitra | Mengonfirmasi jadwal, memberi konsultasi dan ringkasan | Hanya pesanan yang ditugaskan; admin mengoordinasikan jadwal dan kasus kegagalan sesi. |

Pembayaran, autentikasi, dan pengiriman email merupakan layanan pendukung use case, bukan role bisnis tambahan. Tidak ada akun agen properti atau staf keuangan terpisah pada MVP.

### 5.7 Status dan transisi yang perlu dipisahkan

Nama di bawah adalah rancangan awal, bukan batasan penamaan kode. Status terpisah mencegah pembayaran/refund atau hak dukungan mengubah makna status laporan.

| Objek | Status utama yang direncanakan | Aturan transisi |
| --- | --- | --- |
| Pengerjaan pesanan | Draf → menunggu pembayaran → menyiapkan area → menunggu pilihan → pencarian properti → review → laporan terbit; alternatif dibatalkan/tidak dapat dipenuhi. | Awal pencarian dicatat eksplisit ketika kerja benar-benar dimulai; bukan sekadar saat antrean terbentuk. Review memerlukan data siap dan mitra menerima. |
| Tawaran mitra | Ditawarkan → diterima / ditolak / kedaluwarsa; penugasan diterima dapat dicabut atau selesai. | Penawaran ulang otomatis hanya untuk mitra lain yang tersedia; satu penerimaan aktif per pesanan. |
| Pembayaran/refund | Pembayaran pending/berhasil/gagal; refund diusulkan → menunggu persetujuan → disetujui → diminta ke gateway → berhasil/gagal. | Status gateway tidak dibuat dari redirect browser; refund yang layak belum berarti sudah dikirim atau diterima. |
| Laporan | Draf → perlu perbaikan / siap diterbitkan → terbit; koreksi menjadi versi baru. | Perubahan input membatalkan kesiapan review terkait; mitra melakukan penerbitan. |
| Konsultasi | Menunggu koordinasi → diusulkan → terkonfirmasi → selesai; alternatif perlu jadwal ulang, pelanggan tidak hadir, mitra membatalkan/tidak hadir, atau komponen direfund. | Admin mengonfirmasi kesepakatan; lewatnya waktu sesi saja tidak membuktikan konsultasi terlaksana. |
| Dukungan pengganti | Belum diminta → diminta → diverifikasi → pencarian → terpenuhi / gagal; alternatif tidak memenuhi syarat. | Jendela 7 hari dan satu pencarian tidak disamakan dengan koreksi fakta. |

Laporan terbit tidak otomatis berarti konsultasi selesai. Refund komponen konsultasi tidak membatalkan laporan yang sudah diberikan. Penutupan administrasi pesanan tidak boleh menghapus jendela dukungan atau permintaan yang masih berlangsung.

### 5.8 Jalur pengecualian dan penanggung jawab

| Kejadian | Tindakan pelanggan | Sistem dan admin | Peran mitra |
| --- | --- | --- | --- |
| Area tidak dipilih tepat waktu | Menerima penjelasan/status refund. | Sistem menandai refund penuh; admin memeriksa dan menyetujui eksekusi. | Tidak memilihkan area sepihak. |
| Mitra menolak/tawaran kedaluwarsa | Tetap melihat tenggat pesanan. | Sistem menawarkan ke mitra tersedia berikutnya; eskalasi ke admin jika tidak ada. | Menerima/menolak tawaran miliknya; tawaran lama tidak dapat diterima kembali setelah tidak berlaku. |
| Data belum layak/minimum belum terpenuhi | Menyetujui perubahan kebutuhan bila berkenan atau memakai hak refund yang berlaku. | Admin melengkapi data; bila gagal memenuhi janji, proses refund sesuai kebijakan. | Meminta perbaikan dan menolak penerbitan yang tidak layak. |
| Laporan terlambat | Memilih refund penuh atau tenggat baru. | Sistem menandai keterlambatan; admin menindaklanjuti pilihan tanpa menghapus tenggat awal. | Tidak memperpanjang sepihak. |
| Pembatalan sukarela sebelum pencarian | Mengajukan pembatalan. | Admin memeriksa log mulai kerja; refund penuh disetujui bila pencarian belum dimulai. | Tugas terkait dihentikan/dicabut sesuai keputusan. |
| Pembatalan sukarela setelah pencarian | Melihat rincian komponen dan keputusan. | Admin menghitung refund komponen yang belum dikerjakan berdasarkan harga dan bukti kerja; hak refund kegagalan layanan tetap berlaku. | Menyampaikan status pekerjaan, tidak menetapkan refund. |
| Pelanggan tidak hadir/perubahan kurang dari 24 jam | Mendapat tawaran satu sesi pengganti tanpa biaya jika pengecualian belum digunakan. | Admin mencatat sebab, pemakaian pengecualian dan jadwal pengganti. | Mengonfirmasi ketersediaan sesi pengganti. |
| Mitra membatalkan/tidak hadir | Memilih jadwal baru tanpa biaya atau refund komponen konsultasi. | Admin mengoordinasikan pengganti atau menyetujui refund komponen; hak reschedule pelanggan tetap utuh. | Memberi informasi pembatalan; perubahan dari pihak mitra tidak dibebankan sebagai kesalahan pelanggan. |
| Pengganti properti gagal | Melihat keputusan serta status refund komponen pencarian. | Sistem menghitung nominal dari pesanan; admin memeriksa dan menyetujui. | Menyampaikan hasil review dan bukti kegagalan jika diperlukan. |

**Keputusan pelanggan harus eksplisit:** pengelola tidak mengganti area, menaikkan anggaran, mengurangi luas minimum, mengubah konsep, atau menyepakati tenggat baru atas nama pelanggan. Semua aksi yang memengaruhi hak, biaya, dan hasil dicatat di pesanan.

## 6. Persyaratan fungsional

Semua persyaratan berikut adalah P0 kecuali disebut lain. Rincian pelaksanaan merupakan usulan untuk ditinjau sebelum baseline v1.0.

| ID | Kebutuhan dan kriteria penerimaan |
| --- | --- |
| FR-01 | **Brief terstruktur.** Wajib: satu konsep per pesanan (takeaway atau dine-in), cakupan geografis, anggaran sewa tahunan, kebutuhan ukuran, target pelanggan, dan kebutuhan wajib. Pelanggan dapat menandai kebutuhan opsional. Anggaran sewa dipisahkan dari total modal usaha. |
| FR-02 | **Batas geografis.** Kota yang dipilih harus berada dalam cakupan Jabodetabek. Satu pesanan boleh memilih area lintas kota. Sistem menampilkan cakupan data yang benar-benar didukung. |
| FR-03 | **Pembayaran.** Pesanan dibayar hanya setelah status terverifikasi di server. Callback berulang tidak membuat pembayaran/pesanan ganda. Pembayaran gagal/pending tidak memulai pengerjaan. |
| FR-04 | **Rekomendasi area.** Sistem menyusun kandidat dari katalog dan profil kebutuhan; admin meninjau lalu mengirim. Area berupa zona komersial terkurasi yang dapat melintasi kelurahan, memiliki batas, indikator, alasan, sumber, dan keterbatasan. Kandidat internal tidak terlihat pelanggan sebelum dikirim. Kelurahan tidak disamakan dengan satu titik properti. |
| FR-05 | **Pilihan area.** Pelanggan dapat memilih maksimal 3 area per pesanan sebagai usulan batas awal. Pilihan, waktu, dan versi brief tersimpan. Pembatasan hanya jumlah area; kota dapat berbeda. |
| FR-06 | **Listing.** Catat nama/identitas, koordinat beserta tingkat kepastiannya, sumber, harga dan periode sewa, luas, informasi kontak sumber yang diizinkan, serta waktu verifikasi. Kandidat duplikat disatukan. |
| FR-07 | **Verifikasi.** Status dibedakan: ditemukan, belum terkonfirmasi, terkonfirmasi tersedia, tidak tersedia, dan kedaluwarsa. Sumber yang sekadar memperlihatkan listing aktif tidak dianggap konfirmasi aktual dari pihak listing. |
| FR-08 | **Kriteria wajib.** Properti lolos hanya jika seluruh kebutuhan wajib memiliki bukti pendukung. Nilai belum diketahui bukan nilai lolos. Harga sewa di luar anggaran tidak dapat diloloskan dengan skor tinggi. |
| FR-09 | **Analisis spasial.** Pengelola/pelanggan dapat melihat hasil pada radius 500 m dan 1 km; radius penilaian utama ditetapkan sebelum perhitungan. Objek dan metode jarak terlihat. |
| FR-10 | **Skor pesanan.** Mitra menetapkan indikator, bobot, arah pengaruh, ambang, dan alasan sebelum skor final dihitung. Bobot berjumlah 100%; satu template/versi dipakai konsisten pada seluruh kandidat pesanan. |
| FR-11 | **Penerbitan oleh mitra.** Mitra dengan penugasan aktif yang sudah diterima dapat menerbitkan langsung, tanpa persetujuan akhir admin. Sistem mensyaratkan 2–3 properti lolos kriteria wajib, bukti verifikasi, indikator sebanding, bobot sah, serta review yang cocok dengan versi data terkini. Kegagalan pemenuhan tidak boleh ditandai sebagai laporan terpenuhi. |
| FR-12 | **Status dan tenggat.** Pelanggan melihat tahap saat ini, batas memilih area, batas laporan, serta kendala yang membutuhkan tindakan. Sistem tidak mengklaim tenggat dipenuhi hanya karena draf internal dibuat. |
| FR-13 | **Konsultasi.** Jadwal merujuk pada mitra dan laporan pesanan. Durasi 30 menit. Pelanggan mempunyai hak satu kali penjadwalan ulang jika pemberitahuan diterima minimal 24 jam sebelum jadwal saat ini. Hak baru terpakai saat perubahan jadwal terkonfirmasi; kegagalan penjadwalan tidak menghabiskan hak. Pelanggan hanya mengakses tautan dan ringkasan miliknya. |
| FR-14 | **Refund.** Sistem menandai kelayakan dan menghitung nominal penuh/komponen, lalu admin memeriksa dan menyetujui sebelum permintaan dikirim ke gateway. Catat alasan, bukti, nilai komponen, pemberi persetujuan, referensi dan hasil aktual. Total refund tidak melebihi pembayaran; proses berulang tidak membuat refund ganda. Status kelayakan/persetujuan tidak sama dengan dana sudah diterima. |
| FR-15 | **Pengganti.** Satu kali pencarian pengganti dapat diminta dalam 7 hari kalender setelah laporan jika tersisa kurang dari 2 kandidat tersedia. Permintaan dan pemakaian hak tercatat; kriteria/area awal tetap berlaku kecuali ada kesepakatan. Jika pencarian tersebut gagal mengembalikan minimum 2, refund komponen pencarian properti diproses berdasarkan nilai yang disepakati saat membeli. |
| FR-16 | **Pengelolaan.** Satu admin pemilik mengatur paket/katalog/kapasitas, menawarkan atau mencabut penugasan, meninjau area, mencari/verifikasi listing, mengoordinasikan konsultasi, dan menyetujui refund. Admin mempersiapkan bukti dan memantau laporan; penerbitan final/koreksi dilakukan mitra sesuai FR-11. |
| FR-17 | **Riwayat.** Pembaruan brief, bobot, listing, status, pembayaran, dan laporan memiliki pelaku, waktu, serta versi. Laporan lama tidak diam-diam berubah mengikuti data baru. |
| FR-18 | **Rincian paket.** Sebelum membayar, pelanggan melihat total serta nominal tiap komponen, termasuk pencarian properti dan konsultasi, beserta ketentuan refund/pembatalan. Harga dan kebijakan disalin ke pesanan. Komponen memiliki catatan mulai/selesai untuk perhitungan pembatalan; perubahan katalog berikutnya tidak mengubah hak pesanan lama. |
| FR-19 | **Pilihan saat terlambat.** Jika laporan melewati tenggat yang dijanjikan, pelanggan mendapat pilihan refund penuh atau persetujuan tenggat baru. Tenggat asli, keterlambatan, pilihan, dan waktu persetujuan tetap tercatat. Bila pelanggan belum memilih, status menunggu keputusan; tidak ada perpanjangan otomatis. |
| FR-20 | **Akun dan draf.** Login wajib sebelum brief; draf disimpan per akun. Setiap akun hanya mempunyai satu role. Registrasi publik tidak dapat memilih atau menaikkan role admin/mitra. |
| FR-21 | **Penawaran mitra.** Admin menawarkan penugasan dan mitra menerima/menolak. Penolakan/kedaluwarsa memicu penawaran berurutan ke mitra tersedia berikutnya; admin menerima eskalasi bila tidak ada. Penguncian mencegah penerimaan ganda dan tawaran kedaluwarsa tidak dapat diaktifkan ulang. SLA pelanggan tetap berjalan. |
| FR-22 | **Percakapan terpisah.** Ada thread pelanggan–admin dan catatan internal admin–mitra dengan pemeriksaan izin server termasuk lampiran. Mitra hanya melihat konteks penugasan yang diperlukan setelah menerima. |
| FR-23 | **Koreksi laporan.** Pelanggan dapat mengajukan koreksi fakta/ketidaksesuaian brief. Admin memperbaiki bukti, mitra mereview dan menerbitkan versi koreksi. Koreksi tidak memakai hak pengganti properti. Perubahan preferensi diproses terpisah dengan persetujuan ruang lingkup/biaya. |
| FR-24 | **Koordinasi konsultasi.** Admin mengatur jadwal berdasarkan kesepakatan pelanggan–mitra. Usulan waktu tidak otomatis terkonfirmasi; jadwal, konfirmasi, ringkasan, serta sebab perubahan tersimpan. |
| FR-25 | **Pembatalan sukarela.** Pelanggan dapat mengajukan pembatalan. Sebelum pencarian benar-benar dimulai: refund penuh. Setelahnya: admin menghitung komponen yang belum dikerjakan menurut snapshot harga dan bukti kerja. Aturan ini tidak mengurangi refund akibat kegagalan layanan. |
| FR-26 | **Pengecualian konsultasi.** Ketidakhadiran pelanggan/perubahan di bawah 24 jam mendapat tawaran satu sesi pengganti gratis, maksimal satu pengecualian per pesanan. Jika mitra membatalkan/tidak hadir, pelanggan memilih jadwal baru atau refund komponen konsultasi; hak reschedule pelanggan tetap utuh. |
| FR-27 | **Cakupan hak akses.** Izin membaca, mengubah, menerbitkan, mengekspor dan mengakses lampiran berlaku per role serta pesanan/penugasan. Mencabut penugasan mencabut akses operasional tanpa menghapus atribusi historis. |
| FR-28 | **Status terpisah.** Pengerjaan, tawaran mitra, laporan, pembayaran/refund, konsultasi dan dukungan memiliki status terpisah serta transisi tervalidasi. Laporan terbit tidak otomatis menyelesaikan konsultasi atau menghapus dukungan pengganti. |
| FR-29 | **Pesanan mandiri.** Satu pelanggan dapat memiliki beberapa pesanan aktif. Setiap pesanan mempunyai satu brief dan konsep, pembayaran, tenggat, laporan, percakapan serta hak layanan sendiri; kapasitas global tetap diperiksa. |
| FR-30 | **Katalog dan deduplikasi.** Satu unit fisik dapat memiliki banyak listing dan digunakan pada beberapa pesanan. Setiap pesanan membutuhkan verifikasi sendiri; satu unit tidak dapat dihitung dua kali untuk minimum pemenuhan. Snapshot lama tetap tersimpan. |
| FR-31 | **Kontak untuk survei.** Laporan hanya memuat kontak agen/pemilik yang diizinkan dibagikan atau tautan sumber listing. Pelanggan mengatur survei/negosiasi langsung; bukti kontak internal tidak otomatis dapat diakses pelanggan. |
| FR-32 | **Eksplorasi titik peta (P1).** Pelanggan yang login dapat memilih satu titik dan konsep lalu menerima skor indikatif 0–100, tipe kawasan, alasan per kriteria, komponen tidak diketahui, maksimal 3 alternatif sel terdekat yang skornya lebih tinggi, versi model, waktu data dan atribusi sumber (termasuk *"Layanan ini menggunakan API Badan Pusat Statistik (BPS)."*). Titik di luar Jabodetabek ditolak dengan pesan jelas. Skor dihitung dari grid H3 offline, nilai tidak diketahui tetap tidak diketahui (bukan nol), tidak ada klaim omzet/ROI, dan permintaan dibatasi laju per akun. Jika layanan ML tidak tersedia, sistem menampilkan pesan gagal tanpa skor palsu. Skor eksplorasi tidak disimpan sebagai snapshot laporan dan tidak menggantikan rekomendasi FR-04. |

### Isi minimum laporan

1. Konsep, profil kebutuhan, kriteria wajib, area terpilih, serta tanggal laporan.
2. Ringkasan rekomendasi dengan tradeoff setiap kandidat.
3. Peta 2–3 properti, koordinat, sumber listing, waktu dan metode verifikasi.
4. Harga sewa dengan periode/satuan yang konsisten; biaya tambahan yang diketahui ditampilkan terpisah.
5. Indikator sekitar dalam radius penilaian, data mentah, dan sumber.
6. Bobot, rumus, skor komponen, skor total, serta alasan mitra.
7. Kebutuhan wajib yang sudah diperiksa dan informasi yang masih harus diperiksa saat survei.
8. Batas data, estimasi yang dipakai, dan daftar langkah survei berikutnya.
9. Cara menjadwalkan konsultasi serta ketentuan permintaan pengganti.

## 7. Data, rekomendasi area, dan penilaian

### Sumber dan batas pemanfaatan

| Sumber | Pemanfaatan | Batas |
| --- | --- | --- |
| OpenStreetMap | POI, geometri jalan/area, dan jarak. | Tidak menjamin kelengkapan atau kondisi terkini setiap tempat; tidak menyatakan jumlah pengunjung atau permintaan aktual. |
| Statistik publik yang sesuai | Konteks populasi/ekonomi pada tingkat wilayah yang diterbitkan. | Data tingkat kota/provinsi tidak boleh dipresentasikan seolah menggambarkan satu ruko atau radius 500 m. |
| Listing yang diizinkan dan agen/pemilik | Kandidat properti, harga, kondisi yang dinyatakan, serta konfirmasi ketersediaan. | Tidak ada basis data properti yang diasumsikan lengkap. Catatan sumber, izin pemanfaatan, dan waktu wajib disimpan. |
| Pelanggan | Konsep, target, budget, preferensi, dan informasi survei. | Merupakan kebutuhan/input pengguna, bukan fakta pasar yang telah diverifikasi. |
| Mitra | Interpretasi, bobot, peninjauan bukti, dan konsultasi. | Pendapat dan asumsi harus dipisahkan dari data teramati. |

Listing boleh dinyatakan **terkonfirmasi tersedia** apabila ada jawaban pihak listing yang dapat dicatat; bila konfirmasi tidak diperoleh, status tetap belum terkonfirmasi dan kandidat tidak dihitung untuk minimum pemenuhan. Verifikasi ini hanya menyatakan informasi yang diberikan pihak sumber pada waktunya; bukan pemeriksaan kepemilikan, legalitas, atau kondisi fisik.

**Usulan kesegaran:** konfirmasi ketersediaan diulang dalam 24 jam sebelum laporan diterbitkan. Harga, tanggal, dan sumber konfirmasi ikut tercatat. Bila koordinat hanya perkiraan, indikator disajikan sebagai perkiraan dan perlu ditinjau sebelum lolos.

### Penemuan area

- MVP memakai katalog area yang dikurasi dan mencakup pilihan lintas Jabodetabek, dengan batas area serta sumber yang jelas.
- Profil kebutuhan menyaring area yang tidak memenuhi batasan pengguna.
- Sistem menyusun kandidat dari katalog dan profil kebutuhan. Admin meninjau indikator, alasan dan sumber, lalu mengirimkan rekomendasi kepada pelanggan.
- Pelanggan memilih area sebelum listing ditelusuri; tidak diasumsikan semua titik atau properti di Jabodetabek telah diperiksa.
- Bila bukti untuk suatu area tidak memadai, tampilkan kebutuhan riset tambahan; jangan menampilkan angka potensi pasar rekaan.

### Kerangka kriteria per konsep — usulan awal, bukan bobot final

| Kelompok | Takeaway | Dine-in |
| --- | --- | --- |
| Target pelanggan | Kedekatan dengan kantor, transit, pendidikan, atau aktivitas yang sesuai profil. | Kesesuaian lingkungan dengan pelanggan yang ditargetkan, pendidikan/perkantoran/aktivitas relevan. |
| Akses operasional | Akses singgah dan pickup berdasarkan bukti atau konfirmasi. | Akses, parkir, luas, dan kapasitas duduk berdasarkan bukti atau konfirmasi. |
| Biaya properti | Sewa terhadap anggaran dan biaya awal yang diketahui. | Sewa, ukuran, serta kebutuhan penyesuaian ruang yang diketahui. |
| Persaingan | Usaha sejenis yang terpetakan dan catatan hasil verifikasi. | Usaha sejenis, konsep yang teramati, serta alasan interpretasi mitra. |
| Kebutuhan wajib | Luas, listrik/air, kondisi dan izin penggunaan yang dinyatakan pihak listing jika dipersyaratkan pelanggan. | Luas dan kebutuhan operasional sesuai brief, termasuk listrik/air bila wajib. |

Kedekatan ke kampus atau kantor adalah indikator konteks. Banyaknya pesaing tidak otomatis buruk dan sedikitnya pesaing tidak otomatis baik; arah pengaruh ditetapkan mitra beserta alasannya.

### Rumus dan transparansi

Untuk properti yang lolos kriteria wajib:

`Skor total = Σ (bobot indikator / 100 × skor indikator)`

- Skor indikator menggunakan skala 0–100 dengan aturan konversi yang terdokumentasi.
- Bobot khusus pesanan berjumlah 100 dan tidak negatif; indikator pembanding harus konsisten antar kandidat.
- Nilai yang tidak diketahui ditampilkan sebagai tidak tersedia, bukan diubah menjadi nol.
- Skor total/ranking tidak diterbitkan bila komponen wajib penilaian tidak tersedia atau tidak sebanding. Peninjau harus melengkapi bukti, meminta persetujuan perubahan metode yang berlaku pada semua kandidat, atau menyatakan kegagalan pemenuhan.
- Pembobotan dan normalisasi tidak diubah semata-mata untuk membuat kandidat tertentu menjadi peringkat pertama. Perubahan harus berversi dan memiliki alasan.
- Jumlah objek terpetakan tidak ditampilkan sebagai persentase kelengkapan dunia nyata. Data kosong menimbulkan peringatan untuk verifikasi.
- Ikatan skor ditampilkan sebagai setara; alasan pemilihan tetap dijelaskan.

## 8. Janji layanan, refund, dan pengganti

### SLA yang disepakati

Pemilihan area berlangsung setelah pembayaran. Waktu memilih area termasuk dalam target 2–3 hari kerja; jam tidak otomatis dihentikan ketika menunggu pelanggan. Konsultasi berlangsung setelah laporan tersedia. Kebutuhan harus sudah lengkap saat proses dimulai.

### Jadwal operasional — usulan yang perlu diuji

- Jam layanan: Senin–Jumat, 09.00–17.00 WIB, dengan kalender libur yang dikelola.
- SLA laporan maksimum 24 jam kerja; target 16–24 jam kerja sejak pembayaran terverifikasi dan brief lengkap.
- Rekomendasi area: paling lambat 4 jam kerja sejak awal proses.
- Batas pilihan pelanggan: 8 jam kerja sejak awal proses; pelanggan mendapat paling sedikit 4 jam kerja untuk meninjau rekomendasi yang dikirim tepat waktu.
- Halaman pesanan menampilkan tanggal/jam konkret untuk memilih area dan menerima laporan.
- Bila LokasiQ terlambat memberikan rekomendasi, pengelola tidak menimpakan tenggat yang tidak layak kepada pelanggan; catat kegagalan operasional dan tawarkan penyelesaian/refund.
- Bila pelanggan tidak memilih area hingga tenggat yang telah diinformasikan dan diingatkan, proses dihentikan dan refund penuh dimulai.
- Waktu ini harus diuji melalui simulasi penuh sebelum dipakai sebagai janji publik; tidak boleh mengiklankan SLA yang belum dapat dipenuhi kapasitas mitra.

### Refund

Refund penuh dipicu ketika: pelanggan tidak memilih area tepat waktu; minimum 2 properti sesuai kriteria tidak tercapai dan perubahan kebutuhan tidak disetujui; atau layanan tidak dapat diselesaikan. Sistem menandai kasus dan menghitung nominal, kemudian admin memeriksa serta menyetujui sebelum permintaan dikirim ke penyedia pembayaran. Hak refund yang memenuhi ketentuan tidak boleh diubah nominalnya secara sewenang-wenang; penolakan klaim harus disertai bukti/alasan yang dapat ditindaklanjuti.

**Jika laporan terlambat melewati batas 3 hari kerja, pelanggan memilih refund penuh atau tenggat baru yang disepakati.** Tidak ada perpanjangan otomatis dan penerimaan tenggat baru tidak menghapus catatan keterlambatan. Jika pelanggan belum memilih, pengelola menindaklanjuti dengan status menunggu keputusan pelanggan.

**Jika satu kali pencarian pengganti gagal mengembalikan minimum 2 properti tersedia, pelanggan memperoleh refund komponen pencarian properti.** Nilai rupiahnya harus terlihat sebelum pembelian dan tersimpan pada pesanan. Pemicu refund sebagian ini tidak mengurangi hak refund penuh atas kegagalan pemenuhan awal.

Untuk refund penuh, pelanggan menerima kembali seluruh nilai paket yang dibayar. Untuk refund komponen, dasar nominal adalah komponen terkait yang tercantum saat pembelian, termasuk pencarian properti atau konsultasi sesuai pemicunya. Biaya pemrosesan yang tidak dikembalikan penyedia menjadi biaya bisnis. Sistem membedakan refund diminta, diproses, berhasil, dan gagal. Estimasi dana masuk mengikuti informasi penyedia pembayaran yang dipilih. Refund yang saling beririsan direkonsiliasi terhadap dana yang sudah dikembalikan; jumlah akhir tidak boleh melebihi pembayaran awal.

Ketidaksetujuan terhadap peringkat atau usaha yang kemudian kurang berhasil tidak dengan sendirinya berarti kebutuhan awal gagal. Pengelola harus menilai kesesuaian dengan kriteria yang disepakati dan ketentuan yang ditampilkan saat membeli.

### Pembatalan atas keinginan pelanggan

Kebijakan ini berlaku ketika layanan masih memenuhi janji; hak refund kegagalan layanan tetap diutamakan sesuai kondisi yang disepakati.

- **Sebelum pencarian properti dimulai:** pelanggan mendapat refund penuh walaupun tahap rekomendasi area sudah dikerjakan.
- **Setelah pencarian dimulai:** admin menghitung refund untuk komponen yang belum dikerjakan berdasarkan rincian harga saat membeli dan catatan pekerjaan.
- Awal pencarian dan awal/selesai tiap komponen dicatat ketika pekerjaan sebenarnya berlangsung. Admin tidak boleh membuat catatan mulai secara mundur hanya untuk mengurangi refund.
- Dalam rancangan awal, “belum dikerjakan” berarti komponen belum dimulai. Komponen yang sudah dimulai tidak otomatis diprorata berdasarkan persentase perkiraan; aturan komponen harus ditampilkan sebelum pembelian. Ini rincian pelaksanaan yang perlu ditinjau sebelum penjualan.
- Pelanggan melihat alasan dan perhitungan. Persetujuan admin tetap diperlukan sebelum gateway memproses refund.

### Pencarian pengganti

- Hak: satu kali pencarian bila jumlah kandidat tersedia turun menjadi kurang dari 2 dalam 7 hari kalender sejak laporan diberikan.
- Hak dihitung dari upaya pencarian yang ditugaskan dan dicatat, bukan setiap klik tombol pelanggan.
- Kebutuhan wajib awal tidak dilonggarkan tanpa persetujuan.
- **Usulan:** pencarian pengganti selesai dalam 2–3 hari kerja setelah permintaan yang memenuhi syarat diterima, dan hanya mencari jumlah yang diperlukan untuk kembali ke minimum 2.
- Jika pencarian pengganti gagal, refund komponen pencarian properti sesuai nilai pesanan diproses. Tidak ada pencarian berulang tanpa batas.

### Penjadwalan ulang konsultasi

Admin mengatur jadwal setelah koordinasi pelanggan dan mitra; jadwal terkonfirmasi hanya setelah kesepakatan kedua pihak dicatat.

- Pelanggan dapat menjadwalkan ulang satu kali dengan pemberitahuan minimal 24 jam sebelum sesi. Hak baru terpakai saat perubahan terkonfirmasi.
- Jika pelanggan tidak hadir atau meminta perubahan kurang dari 24 jam sebelum sesi, admin menawarkan satu sesi pengganti tanpa biaya. Maksimal satu pengecualian per pesanan.
- Kuota pengecualian terlambat/tidak hadir dicatat terpisah dari hak satu kali reschedule dengan pemberitahuan minimal 24 jam. Kegagalan menjadwalkan tidak menghabiskan kuota.
- Jika mitra membatalkan atau tidak hadir, pelanggan memilih jadwal baru tanpa biaya atau refund komponen konsultasi. Hak penjadwalan ulang pelanggan tetap utuh; refund memakai nominal konsultasi yang tersimpan saat pembelian dan memerlukan persetujuan admin.
- Admin mencatat sebab, waktu pemberitahuan, persetujuan waktu pengganti, kehadiran dan ringkasan. Waktu sesi berlalu tidak otomatis berarti layanan telah diberikan.
- Untuk kejadian pelanggan yang berulang setelah kuota pengecualian habis, tidak ada sesi gratis tambahan otomatis; penanganan akhir/no-show berulang masih perlu ditetapkan sebagai ketentuan sebelum penjualan.

## 9. Model bisnis, biaya, dan operasi manusia

Satu paket dibayar per pesanan. Harga final belum ditetapkan. Jangan menampilkan harga contoh sebagai harga yang dapat dibeli sebelum struktur biaya dan mitra siap.

Harga paket harus mempunyai rincian yang konsisten dengan kebijakan refund: pencarian properti dan konsultasi masing-masing memiliki nominal tersendiri; komponen lain, seperti analisis/laporan, dijelaskan agar jumlah seluruh komponen cocok dengan total. Nominal ditetapkan dari perhitungan biaya sebelum penjualan. Snapshot rincian di checkout menjadi dasar refund dan tidak dapat diubah sepihak setelah pembayaran.

Perhitungan biaya mencakup waktu kurasi, komunikasi verifikasi, analisis, peninjauan, konsultasi 30 menit, satu pengecualian sesi pelanggan bila terjadi, administrasi, penyedia pembayaran, alokasi alat, dukungan pengganti, pembatalan, serta pesanan yang direfund. Refund menghapus pendapatan sementara sebagian pekerjaan mungkin sudah dilakukan.

### Anggaran alat — alokasi awal yang diusulkan

| Komponen | Batas alokasi bulanan awal |
| --- | --- |
| Hosting, database, dan penyimpanan | Rp200.000 |
| Data/peta/geocoding | Rp150.000 |
| Notifikasi, pemantauan, dan cadangan | Rp150.000 |
| Total batas alat | **Rp500.000** |

Angka ini adalah batas perencanaan, bukan kutipan harga vendor. Biaya gateway per transaksi, tenaga kerja, dan jasa mitra diperhitungkan per pesanan secara terpisah. Kuota harus dimonitor; jangan mengasumsikan semua infrastruktur gratis atau tanpa batas. Penyedia final dipilih setelah estimasi penggunaan diperiksa.

### Peran operasional

| Peran | Tanggung jawab |
| --- | --- |
| Admin pemilik | Satu pengelola untuk brief, review area, kapasitas, pencarian/verifikasi listing, penawaran mitra, koordinasi jadwal, persetujuan refund dan dukungan. |
| Mitra peninjau/konsultan | Menerima/menolak tugas, meninjau bukti, menetapkan bobot, menyusun analisis, menerbitkan laporan yang lolos validasi, dan memberikan konsultasi. |
| Pelanggan | Menyampaikan kebutuhan, memilih area tepat waktu, membaca batas data, dan melakukan survei fisik. |

Kapasitas pesanan mengikuti waktu mitra yang benar-benar tersedia. **Usulan pilot:** maksimal 2 pesanan aktif bersamaan sampai waktu kerja terukur. Ketika kapasitas penuh, sistem menawarkan daftar tunggu tanpa menerima pembayaran baru.

Mitra harus direkrut, menyepakati biaya, jadwal, kompetensi, batas jasa, serta penanganan konflik kepentingan sebelum checkout diaktifkan. Komisi dari agen/pemilik tidak menjadi asumsi pendapatan MVP; hubungan komersial terhadap listing harus diungkap dan tidak boleh diam-diam mengubah skor.

## 10. Data aplikasi dan persyaratan nonfungsional

### 10.1 Keputusan dasar ERD

Rancangan ini adalah **model logis database PostgreSQL + PostGIS untuk MVP Laravel**, belum berupa migration atau database yang sudah dijalankan. Nama tabel menggunakan `snake_case`. ERD dibagi menjadi enam modul agar terbaca; tabel yang muncul kembali pada diagram lain adalah tabel yang sama.

Enam keputusan tambahan pengguna:

1. Satu akun mempunyai tepat satu role: `customer`, `admin`, atau `partner`.
2. Katalog properti digunakan bersama; kandidat tetap diverifikasi ulang untuk setiap pesanan.
3. Area adalah zona komersial yang dikurasi, dapat melintasi kelurahan, dengan batas peta sendiri.
4. Satu pesanan melayani satu konsep: `takeaway` atau `dine_in`.
5. Satu pelanggan boleh mempunyai beberapa pesanan aktif; setiap pesanan mempunyai brief, pembayaran, dan laporan sendiri. Batas kapasitas layanan tetap berlaku.
6. Laporan dapat memuat kontak agen/pemilik yang diizinkan dibagikan atau tautan listing untuk survei dan negosiasi langsung oleh pelanggan.

**Konvensi:** `PK` adalah primary key, `FK` adalah foreign key, `UK` adalah unique key. Notasi `||` berarti tepat satu, `o|` nol atau satu, dan `o{` nol atau banyak. Setiap tabel mempunyai `id bigint` sebagai PK, kecuali `partner_profiles` yang memakai `user_id` sebagai PK sekaligus FK. Kolom FK wajib kecuali ditandai opsional pada kamus data. Semua waktu memakai `timestamptz`, ditulis sebagai waktu UTC dan ditampilkan dalam WIB. Tabel mutable mempunyai `created_at` dan `updated_at`; tabel riwayat/snapshot mempunyai waktu pencatatan dan tidak ditimpa.

Kolom diagram menonjolkan kunci relasi. Kamus data menjelaskan atribut penting lainnya; kolom autentikasi/framework standar tidak digambar satu per satu. Nilai uang menggunakan `bigint` rupiah, bukan floating point; bobot/skor menggunakan `numeric`. Data inti yang perlu FK, keunikan, filter, atau perhitungan refund disimpan sebagai kolom/relasi. `jsonb` dipakai untuk brief terstruktur dan snapshot bukti/hasil yang berversi, dengan skema serta validasi server.

### 10.2 Modul akun, brief, dan pesanan

```mermaid
erDiagram
    users ||--o| partner_profiles : memiliki
    users ||--o{ briefs : menyusun
    briefs ||--o{ brief_versions : mempunyai
    briefs ||--o| orders : dipesan
    users ||--o{ orders : membeli
    brief_versions ||--o{ orders : menjadi_acuan
    orders ||--o{ order_changes : mencatat_perubahan
    brief_versions ||--o{ order_changes : menjadi_brief_baru

    users {
        bigint id PK
        string email UK
        string role
        string status
    }
    partner_profiles {
        bigint user_id PK,FK
        boolean accepting_offers
        int max_active_orders
    }
    briefs {
        bigint id PK
        bigint customer_id FK
        jsonb draft_payload
    }
    brief_versions {
        bigint id PK
        bigint brief_id FK
        int version
        string concept
        jsonb requirements
    }
    orders {
        bigint id PK
        bigint customer_id FK
        bigint brief_id FK,UK
        bigint initial_brief_version_id FK
        bigint current_brief_version_id FK
        bigint package_id FK
        bigint total_price_idr
        string public_number UK
    }
    order_changes {
        bigint id PK
        bigint order_id FK
        bigint proposed_by FK
        bigint accepted_by FK
        bigint new_brief_version_id FK
        string status
    }
```

| Tabel | Atribut dan aturan penting |
| --- | --- |
| `users` | Nama, email unik tanpa membedakan huruf besar/kecil, password hash, role tunggal, status aktif/nonaktif dan waktu verifikasi email. Registrasi publik selalu menghasilkan customer; hanya admin dapat mengundang/mengaktifkan partner. Satu admin aktif untuk MVP. |
| `partner_profiles` | Satu profil per akun partner: ringkasan kompetensi, konsep yang dilayani, status menerima tawaran, kapasitas aktif. Bukan akun agen/pemilik listing. |
| `briefs` | Milik satu customer. `draft_payload` menyimpan formulir yang belum lengkap; satu brief dipakai untuk paling banyak satu pesanan. Rencana usaha/pembelian baru memakai brief baru, termasuk ketika menyalin brief lama. |
| `brief_versions` | Versi kebutuhan lengkap yang immutable: satu konsep, target pelanggan, rentang sewa dengan satuan, luas, fasilitas wajib, preferensi, wilayah yang diizinkan, `schema_version`, `submitted_at`. Unik `(brief_id, version)`. Kriteria wajib dan preferensi dibedakan jelas dalam payload. |
| `orders` | Nomor publik, pemilik, brief awal dan brief berlaku, paket asal, `total_price_idr`, currency IDR, `status`, `paid_at`, `sla_started_at`, `area_choice_due_at`, `original_report_due_at`, `current_report_due_at`, `first_report_published_at`, `replacement_window_ends_at`, serta `analysis_input_revision`. Snapshot ketentuan checkout dan kalender/SLA disimpan di `terms_snapshot`; perubahan katalog atau kalender tidak menghitung ulang janji lama secara diam-diam. |
| `order_changes` | Proposal perubahan scope/brief/tenggat, alasan, nilai sebelum/sesudah, waktu usulan, status, serta persetujuan customer (`accepted_by` dan `accepted_at` boleh kosong sebelum disetujui). `new_brief_version_id` opsional untuk perubahan tenggat saja. Tenggat baru hanya berlaku setelah persetujuan; tenggat awal tetap tersimpan. |

Relasi ke brief awal dan brief berlaku pada diagram diringkas sebagai `menjadi_acuan`. Keduanya harus berasal dari `orders.brief_id`, dan pemilik brief harus sama dengan customer pesanan. Versi baru tidak mengubah snapshot kebutuhan pada laporan lama. Pesanan draf dapat dibuat setelah brief lengkap dan sebelum checkout; setiap awal SLA hanya tercatat sekali setelah prasyarat pembayaran dan kelengkapan terpenuhi.

Perubahan berbayar di luar paket diproses terpisah melalui penawaran/pesanan baru yang disetujui pelanggan untuk MVP. ERD tidak menambahkan biaya baru ke pesanan yang sudah dibayar tanpa persetujuan atau membuat sistem add-on otomatis.

### 10.3 Modul paket, pembayaran, dan refund

```mermaid
erDiagram
    packages ||--|{ package_components : merinci
    packages ||--o{ orders : dipilih
    orders ||--|{ order_components : mengunci_harga
    package_components ||--o{ order_components : disalin_dari
    order_components ||--o{ work_events : mencatat_kerja
    users ||--o{ work_events : melakukan
    orders ||--o{ payments : mencoba_bayar
    payments ||--o{ payment_events : menerima_event
    payments ||--o{ refunds : menjadi_sumber_dana
    users o|--o{ refunds : menyetujui
    refunds ||--|{ refund_items : mengalokasikan
    order_components ||--o{ refund_items : dikembalikan
    refunds o|--o{ payment_events : terkait_refund
    support_requests o|--o{ refunds : mendasari

    packages {
        bigint id PK
        string code UK
        string status
    }
    package_components {
        bigint id PK
        bigint package_id FK
        string code
        bigint price_idr
    }
    order_components {
        bigint id PK
        bigint order_id FK
        bigint package_component_id FK
        string code
        bigint price_idr
    }
    work_events {
        bigint id PK
        bigint order_component_id FK
        bigint actor_id FK
        string event_type
        datetime recorded_at
    }
    payments {
        bigint id PK
        bigint order_id FK
        string merchant_reference UK
        string provider_reference
        bigint amount_idr
        string status
    }
    payment_events {
        bigint id PK
        bigint payment_id FK
        bigint refund_id FK
        string deduplication_key UK
        string processing_status
    }
    refunds {
        bigint id PK
        bigint payment_id FK
        bigint support_request_id FK
        bigint approved_by FK
        string idempotency_key UK
        bigint amount_idr
        string status
    }
    refund_items {
        bigint id PK
        bigint refund_id FK
        bigint order_component_id FK
        bigint amount_idr
    }
```

| Tabel | Atribut dan aturan penting |
| --- | --- |
| `packages` | Katalog paket: nama, status penjualan, ketentuan layanan. Perubahan paket hanya memengaruhi checkout baru. |
| `package_components` | Rincian katalog dengan kode stabil seperti `property_search`, `analysis_report`, `consultation`; unik `(package_id, code)`. Harga rupiah per komponen belum ditentukan. |
| `order_components` | Salinan nama, kode, harga, cakupan dan aturan komponen saat checkout. Unik `(order_id, code)`; `package_component_id` dipertahankan sebagai asal. Jumlah harga sama dengan `orders.total_price_idr` dan total dalam `terms_snapshot`. Nominal ini menjadi dasar refund, bukan harga katalog terkini. |
| `work_events` | Log append-only `started`/`completed`/koreksi catatan per komponen, pelaku, waktu aktual dilaporkan dan waktu server mencatat, alasan. Awal pencarian ditandai pada komponen `property_search`. Catatan tidak diedit mundur; koreksi berupa event baru dan diaudit. |
| `payments` | Banyak percobaan bayar per order; provider, referensi merchant unik, referensi provider unik dalam provider, jumlah/currency, status, waktu kedaluwarsa/settlement. Kolom `allocated_at` menandai pembayaran sah paket; hanya satu payment per order boleh mempunyai nilai ini. Pembayaran sukses tambahan yang terlanjur diterima dicatat sebagai dana berlebih untuk rekonsiliasi/refund, bukan diabaikan atau memulai layanan kedua. |
| `payment_events` | Inbox event pembayaran/refund: payment wajib, refund opsional, jenis event, waktu diterima/provider, payload terbatas, hasil verifikasi dan pemrosesan. Kunci deduplikasi dibentuk dari identitas event stabil provider atau identitas transaksi+jenis/status sesuai kontrak adapter; pemeriksaan signature dilakukan sebelum event dipercaya. Callback berulang tidak menggandakan tindakan. |
| `refunds` | Satu kasus pengembalian dari satu payment: pemicu, dasar perhitungan/snapshot kelayakan, nominal, status, `approved_by/at`, referensi provider, kunci idempoten, waktu permintaan/hasil dan kesalahan terakhir. `support_request_id` opsional karena pemicu SLA dapat berasal dari sistem. Persetujuan dan hasil gateway adalah kejadian berbeda. |
| `refund_items` | Alokasi refund ke komponen pesanan. Unik `(refund_id, order_component_id)`. Refund penuh juga dipecah ke seluruh komponen; refund lanjutan hanya atas sisa dana yang belum dikembalikan/dipesan refund lain. |

Status payment tidak diganti menjadi `refunded` untuk menghilangkan riwayat settlement. Saldo refund dihitung dari pembayaran dan alokasinya. Kegagalan kirim dengan hasil gateway belum diketahui tetap menahan reservasi dana sampai direkonsiliasi; retry menggunakan identitas refund yang sama.

### 10.4 Modul zona, properti, sumber, dan verifikasi

```mermaid
erDiagram
    areas ||--|{ area_versions : mempunyai_batas_versi
    orders ||--o{ order_areas : menerima_rekomendasi
    area_versions ||--o{ order_areas : menjadi_acuan
    properties ||--o{ property_listings : diiklankan
    data_sources ||--o{ property_listings : menjadi_sumber
    orders ||--o{ order_properties : meneliti
    properties ||--o{ order_properties : menjadi_kandidat
    order_areas ||--o{ order_properties : menjadi_zona_utama
    order_properties ||--o{ property_verifications : diverifikasi_ulang
    property_listings ||--o{ property_verifications : dikonfirmasi_melalui
    users ||--o{ property_verifications : memverifikasi

    areas {
        bigint id PK
        string name
        string status
    }
    area_versions {
        bigint id PK
        bigint area_id FK
        int version
        geometry boundary
        jsonb context_snapshot
    }
    order_areas {
        bigint id PK
        bigint order_id FK
        bigint area_version_id FK
        int recommendation_round
        datetime selected_at
    }
    properties {
        bigint id PK
        string canonical_code UK
        geography location
        string unit_reference
    }
    data_sources {
        bigint id PK
        string name
        string source_type
        string usage_policy_url
    }
    property_listings {
        bigint id PK
        bigint property_id FK
        bigint data_source_id FK
        string external_reference
        string source_url
    }
    order_properties {
        bigint id PK
        bigint order_id FK
        bigint property_id FK
        bigint order_area_id FK
        bigint replacement_search_id FK
        string research_status
    }
    property_verifications {
        bigint id PK
        bigint order_property_id FK
        bigint property_listing_id FK
        bigint verified_by FK
        string availability
        datetime verified_at
    }
```

| Tabel | Atribut dan aturan penting |
| --- | --- |
| `areas` | Identitas zona komersial terkurasi dan status aktif/arsip. Tidak dibatasi satu kelurahan dan tidak mewakili seluruh pasar Jabodetabek. |
| `area_versions` | Batas `geometry(MultiPolygon,4326)`, nama/konteks yang dibekukan, sumber, tanggal data, batas pemanfaatan, alasan kurasi. Unik `(area_id, version)`; perubahan batas membuat versi baru. Statistik tingkat kota tetap diberi label tingkat kota. |
| `order_areas` | Kandidat area per putaran rekomendasi: snapshot alasan/indikator, status draft/sent/selected/rejected/superseded, admin peninjau/pengirim, `sent_at`, pemilih customer dan `selected_at`. Unik `(order_id, recommendation_round, area_version_id)`; satu putaran aktif, pilihan lama tidak dihapus. Lokasi diproses hanya dari area yang disetujui pada scope berlaku. |
| `properties` | Identitas **unit fisik yang dapat disewa**, alamat dan referensi unit/lantai, titik `geography(Point,4326)`, tingkat ketepatan koordinat, status katalog. Dua unit berbeda dalam satu gedung boleh menjadi dua properti; iklan berbeda untuk unit yang sama tidak boleh menjadi properti baru. Deduplikasi ditinjau admin, bukan hanya mencocokkan koordinat. |
| `data_sources` | Identitas sumber listing/dataset/API beserta URL, atribusi, jenis, catatan izin/cache dan tanggal pemeriksaan ketentuan. Tidak menyimpan API key atau menyiratkan izin scraping. Identitas, atribusi dan versi sumber juga disalin ke snapshot indikator; ID sumber pada JSON hanya untuk penelusuran, bukan FK relasional. Sumber yang sudah dipakai diarsipkan, bukan dihapus. |
| `property_listings` | Banyak iklan/sumber untuk satu unit: URL, ID eksternal, pihak kontak, kanal kontak, informasi yang dinyatakan dan waktu terakhir dilihat. Simpan izin membagikan kontak (`contact_share_allowed`, sumber/waktu izin). Kontak internal tidak otomatis ikut laporan. ID eksternal unik dalam sumber bila tersedia. |
| `order_properties` | Kandidat kerja per pesanan, unik `(order_id, property_id)`, zona utama yang dipilih, tahap riset dan alasan ditolak. `replacement_search_id` opsional untuk kandidat baru dari pencarian pengganti. Kandidat riset boleh lebih dari tiga; batas tiga berlaku pada pilihan properti yang dimuat dalam laporan pemenuhan awal. |
| `property_verifications` | Bukti append-only untuk kandidat pesanan dan listing terkait: hasil konfirmasi ketersediaan, harga/satuan dan nilai tahunan pembanding beserta aturan konversi, luas/fasilitas/kriteria wajib, waktu/metode, pihak yang menjawab, verifikator admin, catatan keterbatasan, snapshot alamat/koordinat serta status izin kontak. Bukti yang belum terkonfirmasi tidak memenuhi minimum. Listing yang dirujuk harus milik properti yang sama dengan kandidat. |

Zona dapat bertumpang tindih. MVP memakai satu **zona utama** pada kandidat agar antarmuka sederhana, tetapi tidak menggandakan properti saat titik berada di dua zona. Batas zona untuk pesanan mengikuti `area_versions` yang dipilih, bukan bentuk katalog terbaru. Setiap pesanan baru membutuhkan baris verifikasi sendiri, meskipun properti pernah dikonfirmasi pada pesanan lain. Bukti untuk satu pesanan tidak membuka brief atau kontak pelanggannya ke pesanan lain.

### 10.5 Modul penugasan, analisis, dan laporan

```mermaid
erDiagram
    orders ||--o{ partner_offers : menawarkan_tugas
    users ||--o{ partner_offers : menerima_tawaran
    partner_offers ||--o| partner_assignments : menghasilkan
    orders ||--o{ partner_assignments : menyimpan_riwayat
    users ||--o{ partner_assignments : ditugaskan
    partner_assignments ||--o{ analyses : mengerjakan
    orders ||--o{ analyses : dianalisis
    brief_versions ||--o{ analyses : memakai_brief
    analyses ||--|{ analysis_criteria : memakai_bobot
    analyses ||--o{ candidate_assessments : membandingkan
    order_properties ||--o{ candidate_assessments : dinilai
    property_verifications ||--o{ candidate_assessments : menjadi_bukti
    analyses ||--o| reports : diterbitkan
    reports ||--|{ report_properties : memuat
    candidate_assessments ||--o| report_properties : dibekukan

    partner_offers {
        bigint id PK
        bigint order_id FK
        bigint partner_id FK
        string status
        datetime expires_at
    }
    partner_assignments {
        bigint id PK
        bigint order_id FK
        bigint partner_id FK
        bigint partner_offer_id FK,UK
        string status
    }
    analyses {
        bigint id PK
        bigint order_id FK
        bigint assignment_id FK
        bigint brief_version_id FK
        int version
        int input_revision
    }
    analysis_criteria {
        bigint id PK
        bigint analysis_id FK
        string code
        decimal weight_percent
    }
    candidate_assessments {
        bigint id PK
        bigint analysis_id FK
        bigint order_property_id FK
        bigint verification_id FK
        boolean mandatory_pass
        decimal total_score
    }
    reports {
        bigint id PK
        bigint analysis_id FK,UK
        datetime published_at
        jsonb snapshot
    }
    report_properties {
        bigint id PK
        bigint report_id FK
        bigint candidate_assessment_id FK,UK
        int display_order
    }
```

| Tabel | Atribut dan aturan penting |
| --- | --- |
| `partner_offers` | Penerima, urutan, pengusul admin/sistem, waktu ditawarkan/kedaluwarsa/direspons dan status. Maksimal satu tawaran berstatus offered per order; urutan penawaran hanya metadata operasional, bukan kewenangan melihat seluruh pesanan. |
| `partner_assignments` | Satu penugasan dari satu tawaran diterima; waktu mulai/akhir, status active/revoked/completed dan alasan pergantian. Maksimal satu penugasan active per order. Riwayat penugasan tidak dihapus saat mitra diganti. Penugasan tidak otomatis completed ketika laporan terbit; akses untuk konsultasi/support yang masih menjadi tugasnya tetap memerlukan penugasan aktif. |
| `analyses` | Unik `(order_id, version)`, assignment pelaksana, brief berlaku, `input_revision`, status draft/needs_fix/approved/published, metode/schema version, catatan/asumsi, review pelaku/waktu dan digest input. Analisis baru dibuat untuk koreksi laporan atau hasil pengganti; analisis yang sudah diterbitkan tidak diedit. |
| `analysis_criteria` | Kriteria dan bobot khusus versi analisis: kode, label, satuan, arah pengaruh, aturan normalisasi, radius bila relevan, sumber/metode yang dibutuhkan, alasan mitra dan penanda wajib. Unik `(analysis_id, code)`. Bobot seluruh baris harus berjumlah 100 ketika review/publikasi. |
| `candidate_assessments` | Unik `(analysis_id, order_property_id)`. Verifikasi pesanan yang dirujuk, hasil cek kriteria wajib, skor total nullable, serta `indicator_snapshot` berisi kode kriteria, nilai mentah, satuan, skor normalisasi nullable, sumber/waktu/radius/tingkat wilayah, bukti dan keterbatasan. Semua kandidat memakai himpunan kriteria yang sama dari `analysis_criteria`. Rincian ini berupa snapshot terstruktur, bukan tabel POI global yang diasumsikan lengkap. |
| `reports` | Satu publikasi immutable untuk satu analisis, nomor versi mengikuti `analyses.version` sehingga unik dalam order (gap diperbolehkan), penerbit dari assignment, `published_at`, alasan revisi, jenis initial/correction/replacement, hash dan `snapshot` isi laporan final. Order dan penulis diperoleh lewat analisis/assignment, sehingga tidak ada FK ganda yang dapat menunjuk pesanan berbeda. PDF dibangun dari snapshot yang sama. |
| `report_properties` | Daftar kandidat yang benar-benar disajikan dalam versi laporan: urutan tampilan, peringkat yang boleh seri, snapshot properti/harga/verifikasi/kontak yang diizinkan, serta `is_fulfillment_candidate`. Unik `(report_id, display_order)`. Hanya kandidat lolos yang dihitung untuk minimum pemenuhan; rincian kandidat gagal tetap di analisis internal. |

Publikasi awal memuat 2–3 **unit fisik berbeda** yang terverifikasi dan memenuhi kebutuhan wajib. Laporan pengganti/koreksi memuat daftar kandidat berlaku yang jelas, termasuk yang masih tersedia dari versi sebelumnya; riwayat properti lama tetap tersimpan. Jika koreksi faktual menemukan kegagalan pemenuhan, simpan analisis koreksi dan sampaikan fakta/keterbatasannya kepada pelanggan melalui permintaan layanan/percakapan, lalu jalankan penanganan kegagalan sesuai ketentuan. Jangan menerbitkan laporan sebagai hasil terpenuhi ketika minimum atau validasi lain gagal. Versi pemenuhan koreksi/pengganti tetap membutuhkan 2–3 kandidat yang lolos, dan laporan lama tidak ditimpa.

Perubahan brief berlaku, pilihan zona, bukti verifikasi, atau input penilaian menaikkan `orders.analysis_input_revision`. Publikasi memeriksa ulang revision, assignment aktif, bobot, kelengkapan/kesebandingan indikator, dan kesegaran konfirmasi. Pemeriksaan serta pencatatan publikasi berlangsung dalam transaksi yang sama. Review lama tidak berlaku untuk input baru. Koreksi maupun versi pengganti tidak mengatur ulang tanggal laporan pertama atau jendela dukungan tujuh hari.

### 10.6 Modul konsultasi dan permintaan layanan

```mermaid
erDiagram
    orders ||--o| consultations : memiliki_hak
    order_components ||--o| consultations : mendasari_biaya
    consultations ||--o{ consultation_appointments : menjadwalkan
    partner_assignments ||--o{ consultation_appointments : melaksanakan
    users ||--o{ consultation_appointments : mengoordinasikan
    orders ||--o{ support_requests : menerima
    users o|--o{ support_requests : mengajukan
    reports o|--o{ support_requests : menjadi_acuan
    consultation_appointments o|--o{ support_requests : menjadi_acuan
    support_requests ||--o| replacement_searches : ditindaklanjuti
    orders ||--o| replacement_searches : membatasi_satu_upaya
    replacement_searches o|--o{ order_properties : menemukan

    consultations {
        bigint id PK
        bigint order_id FK,UK
        bigint order_component_id FK,UK
        string status
        int duration_minutes
    }
    consultation_appointments {
        bigint id PK
        bigint consultation_id FK
        bigint assignment_id FK
        bigint scheduled_by FK
        bigint replaces_appointment_id FK
        string reason
        datetime starts_at
    }
    support_requests {
        bigint id PK
        bigint order_id FK
        bigint requested_by FK
        bigint report_id FK
        bigint appointment_id FK
        string type
        string status
    }
    replacement_searches {
        bigint id PK
        bigint order_id FK,UK
        bigint support_request_id FK,UK
        string status
        datetime started_at
    }
```

| Tabel | Atribut dan aturan penting |
| --- | --- |
| `consultations` | Hak satu konsultasi 30 menit per order, komponen harga terkait, status pemenuhan. Dibuat setelah pembayaran sah; belum perlu mempunyai jadwal. Status completed memerlukan bukti sesi dilakukan, bukan sekadar waktu berlalu. |
| `consultation_appointments` | Riwayat usulan/sesi dan penggantinya: assignment mitra, admin pengatur, mulai/selesai, kanal/tautan privat, waktu konfirmasi kesepakatan customer dan partner, `confirmed_at`, status/kehadiran dan ringkasan. `replaces_appointment_id` opsional pada sesi pertama, harus dari konsultasi yang sama. `reason`: initial/standard_reschedule/customer_exception/partner_failure. Usulan dapat direvisi sebelum konfirmasi; setelah konfirmasi, perubahan jadwal membuat baris baru. |
| `support_requests` | Jenis correction/replacement/cancellation/reschedule/partner_failure/late_delivery; status, uraian, waktu, bukti, kelayakan, penyelesaian dan keputusan pelanggan. `requested_by` opsional untuk kejadian sistem; `report_id`/`appointment_id` opsional sesuai konteks dan harus dari order sama. Klaim pengganti yang ditolak tetap dicatat tanpa menghabiskan hak pencarian. |
| `replacement_searches` | Maksimal satu **upaya pencarian pengganti yang benar-benar dimulai** per order: klaim dasar, laporan acuan melalui klaim, snapshot kandidat tersedia dan bukti saat penilaian, waktu mulai/tenggat/selesai, status dan hasil. Baris dibuat ketika admin memulai upaya yang layak, bukan ketika customer menekan tombol. Kegagalan menghasilkan kelayakan refund komponen pencarian. |

Kuota reschedule tidak disatukan dalam satu penghitung. Baris appointment yang pernah dikonfirmasi dengan `reason=standard_reschedule` menghabiskan satu hak biasa; `reason=customer_exception` menghabiskan satu pengecualian. Batasi masing-masing maksimal satu per consultation menggunakan keunikan bersyarat atas `confirmed_at IS NOT NULL`, dan jangan mengosongkan waktu konfirmasi ketika sesi dibatalkan. Penggantian akibat partner memakai `reason=partner_failure` sehingga tidak memakan kuota customer. Pengajuan yang belum dikonfirmasi tidak menghabiskan hak. Batas pemberitahuan minimal 24 jam memakai waktu pengajuan di server terhadap jadwal terkonfirmasi sebelumnya.

### 10.7 Modul percakapan, berkas privat, dan audit

```mermaid
erDiagram
    orders ||--o{ conversations : memisahkan_kanal
    conversations ||--o{ messages : memuat
    users ||--o{ messages : menulis
    orders ||--o{ private_files : membatasi_akses
    messages o|--o{ private_files : melampirkan
    property_verifications o|--o{ private_files : membuktikan
    reports o|--o{ private_files : menyimpan_pdf_aset
    orders o|--o{ audit_events : memiliki_jejak
    users o|--o{ audit_events : melakukan

    conversations {
        bigint id PK
        bigint order_id FK
        string channel
    }
    messages {
        bigint id PK
        bigint conversation_id FK
        bigint sender_id FK
        text body
    }
    private_files {
        bigint id PK
        bigint order_id FK
        bigint uploaded_by FK
        bigint message_id FK
        bigint verification_id FK
        bigint report_id FK
        string storage_key UK
    }
    audit_events {
        bigint id PK
        bigint order_id FK
        bigint actor_id FK
        string event_type
        string correlation_id
    }
```

| Tabel | Atribut dan aturan penting |
| --- | --- |
| `conversations` | Tepat dua kanal yang disediakan per order: `customer_admin` dan `admin_partner`, unik `(order_id, channel)`. Tidak ada keanggotaan bebas yang bisa ditambahkan customer. |
| `messages` | Penulis, isi, waktu server, serta informasi koreksi/moderasi bila diperlukan. Akses mengikuti kanal dan penugasan aktif. Akun partner lama tetap tercatat sebagai penulis namun kehilangan akses operasional setelah pencabutan tugas. |
| `private_files` | Metadata berkas, storage key privat, MIME/ukuran/hash, uploader opsional untuk hasil sistem dan order wajib. Tepat satu pemilik: message, verification, atau report; FK lain kosong. Aturan `CHECK` memastikan tepat satu pemilik; FK memastikan pemilik ada, dan pemeriksaan order memastikan satu cakupan. Berkas bukti pesan/verifikasi tidak boleh dibuka lewat endpoint laporan. PDF/aset report hanya memakai materi yang boleh dibagikan. |
| `audit_events` | Log append-only: order opsional untuk perubahan katalog/global, actor opsional untuk sistem, jenis kejadian, identitas objek, waktu server, correlation ID, alasan dan perubahan yang sudah disaring dari data sensitif. Referensi objek di metadata dipakai untuk penelusuran, bukan menggantikan FK pada transaksi inti. |

Tidak diperlukan akun atau portal agen/pemilik properti pada MVP. Tidak ada tabel organisasi, dompet, komisi, pembagian payout otomatis, chat realtime, atau langganan karena belum termasuk produk yang disepakati. Tabel teknis Laravel seperti sessions, password reset tokens, jobs, failed jobs, cache dan notifications ditambahkan saat implementasi; tidak dihitung sebagai entitas bisnis ERD ini.

### 10.8 Integritas relasi, indeks, dan transaksi wajib

**Integritas di database**

- Semua FK inti menggunakan `RESTRICT`/`NO ACTION` untuk penghapusan data yang sudah menjadi bukti pesanan. Arsip/nonaktifkan akun/katalog alih-alih menghapus riwayat berantai. Penghapusan/anonymisasi data pribadi mengikuti kebijakan retensi yang masih harus ditetapkan, termasuk backup dan berkas; role nonaktif bukan pengganti kebijakan tersebut.
- Keunikan gabungan: `(brief_id, version)`, `(area_id, version)`, `(order_id, property_id)`, `(order_id, channel)`, `(analysis_id, code)`, `(analysis_id, order_property_id)`, `(refund_id, order_component_id)`. Nomor publik order, referensi merchant, storage key dan kunci idempoten juga unik. `reports` menggunakan nomor versi analisis, bukan penghitung versi terpisah yang dapat bertabrakan.
- Keunikan bersyarat: satu admin aktif; satu partner offer offered, assignment active, dan payment dengan `allocated_at IS NOT NULL` per order; satu jadwal consultation terkonfirmasi yang masih aktif; masing-masing satu penggunaan hak standard_reschedule dan customer_exception. Predicate kuota mempertahankan baris yang pernah dikonfirmasi meskipun status sesinya kemudian berubah. Unique biasa pada `replacement_searches.order_id` membatasi satu upaya pengganti.
- `CHECK` per baris: harga/nominal/bobot tidak negatif, amount refund item positif, score 0–100 atau NULL, role/concept/channel/status dalam daftar sah, selesai jadwal setelah mulai, dan tepat satu pemilik berkas. `total_score=NULL` berarti belum dapat dihitung, bukan nol. Harga nol hanya jika sengaja disetujui pada rancangan paket; tidak berarti harga final telah ditetapkan. Payment yang dapat diproses harus bernominal positif.
- FK biasa tidak cukup untuk memastikan semua objek berasal dari order yang sama. Gunakan FK gabungan dengan key unik pasangan yang diperlukan untuk `orders(brief_id, initial_brief_version_id)` dan `orders(brief_id, current_brief_version_id)` ke `brief_versions(brief_id, id)`, serta `order_properties(order_id, order_area_id)` ke `order_areas(order_id, id)`. Pola yang sama dapat dipakai pada relasi yang memang menyimpan kedua kolom. Untuk rantai lintas tabel yang tidak dapat diikat langsung tanpa menduplikasi kolom, gunakan constraint trigger pada database dan validasi service dalam transaksi. Contoh wajib: verification harus menunjuk listing dari properti kandidat; report hanya memuat assessment analisisnya; refund item hanya ke komponen order dari payment terkait; attachment tidak berpindah order. Role pelaku juga diperiksa server/trigger yang relevan; keberadaan FK ke users tidak otomatis membuktikan role atau izin.

**Indeks dan geospasial**

- Indeks B-tree pada FK yang dipakai join, `orders(customer_id, created_at)`, `orders(status, current_report_due_at)`, `partner_offers(status, expires_at)`, `partner_assignments(partner_id, status)`, `property_verifications(order_property_id, verified_at)`, `messages(conversation_id, created_at, id)`, serta `audit_events(order_id, created_at)`.
- Indeks GiST pada `properties.location` dan `area_versions.boundary`. Titik dalam zona diperiksa dengan batas versi pesanan; jarak radius 500 m/1 km memakai `geography` dalam meter, bukan selisih derajat. Koordinat/batas disimpan SRID 4326 dengan urutan longitude, latitude.
- Riwayat event provider diindeks menurut payment/refund dan waktu; deduplication key mempunyai indeks unik. Token penyedia, password dan isi sensitif tidak masuk indeks/log pencarian umum.

**Transaksi dan aturan lintas baris**

1. **Checkout:** kunci snapshot brief, paket, komponen harga dan ketentuan; validasi jumlah komponen dan kapasitas sebelum membuat payment. Perubahan katalog bersamaan tidak mencampur dua harga dalam satu order.
2. **Settlement:** kunci order/payment, cocokkan jumlah/currency/provider/reference dan status tepercaya; tandai satu pembayaran teralokasi. Tetapkan awal SLA/hak konsultasi tepat sekali. Payment terlambat setelah order berhenti atau payment kedua masuk ke rekonsiliasi, tidak mengaktifkan order otomatis.
3. **Penerimaan mitra:** kunci order, tawaran dan kapasitas akun mitra; pastikan offered/belum kedaluwarsa, tidak ada assignment aktif dan kapasitas masih ada; catat accepted+assignment secara atomik. Tawaran ulang hanya dibuat setelah tawaran sebelumnya selesai/kedaluwarsa dan syarat diperiksa lagi.
4. **Penerbitan:** kunci order dan versi analisis; pastikan mitra adalah assignment aktif, review/input terbaru, bobot total 100, nilai yang diperlukan tersedia, serta 2–3 properti berbeda yang lolos dan terverifikasi. Simpan report+report_properties+snapshot secara atomik. `first_report_published_at` dan jendela tujuh hari ditetapkan sekali pada laporan pemenuhan awal. Generasi PDF dapat diantrekan dengan retry tanpa menggandakan publikasi.
5. **Refund:** kunci payment beserta reservasi refund dan komponen terkait. Jumlah item harus sama dengan nominal refund; total berhasil **ditambah refund yang masih mereservasi dana** tidak boleh melebihi payment maupun sisa alokasi tiap komponen. Refund penuh setelah refund sebagian hanya mengembalikan sisanya. Sistem menghitung kelayakan, admin menyetujui, kemudian job mengirim gateway memakai kunci idempoten yang sama. Kesalahan dengan hasil belum pasti harus direkonsiliasi sebelum reservasi dilepas.
6. **Konsultasi/pengganti:** kunci entitlement/order ketika mengonfirmasi perubahan jadwal atau memulai replacement_search. Periksa kuota, batas waktu, persetujuan, dan kondisi kelayakan terbaru; percobaan bersamaan tidak menghabiskan dua hak atau menciptakan dua upaya.

Jumlah bobot, batas jumlah kandidat, konsistensi role, dan saldo refund adalah aturan lintas baris/tabel; jangan diklaim cukup dilindungi `CHECK` sederhana. Terapkan pada service Laravel dengan transaksi/penguncian, ditambah constraint/trigger untuk invariant inti. Job dikirim setelah commit; tindakan yang wajib terkirim memakai baris pending yang dapat diambil ulang oleh scheduler bila antrean gagal. Pemanggilan gateway/jaringan dilakukan di luar transaksi database panjang, lalu hasil direkonsiliasi secara idempoten.

### 10.9 Batas rancangan dan langkah implementasi

ERD memuat **37 tabel bisnis**. Pemisahan snapshot, log, dan status mengikuti kebutuhan laporan berversi, bukti kerja, refund komponen serta hak layanan yang sudah disepakati. Tidak semua tabel harus dikembangkan bersamaan: urutan migration dapat mengikuti akun/brief/paket/pesanan → katalog/area/verifikasi → penugasan/analisis/laporan → pembayaran/refund dan layanan lanjutan, dengan integrasi pembayaran sandbox sejak alur checkout tersedia.

Nama provider, harga, detail indikator/normalisasi, tenggat operasional, retensi serta kebijakan no-show berulang tetap mengikuti keputusan terbuka bagian 14. Nilai tersebut menjadi konfigurasi dan snapshot ketentuan; jangan ditanam sebagai asumsi harga atau janji operasional dalam migration. Tidak ada perubahan pada schema starter `db/schema.ts` dalam revisi dokumentasi ini. Tahap berikutnya adalah menyusun migration Laravel, Policies, dan pengujian invariant berdasarkan ERD setelah fondasi Laravel disiapkan.

### 10.10 Kebutuhan teknis produk

- Semua otorisasi diperiksa di server. Pelanggan hanya melihat pesanan miliknya; mitra hanya melihat penugasan yang diizinkan.
- Penyimpanan pesanan dan laporan bertahan lintas perangkat; browser storage saja tidak cukup.
- Kunci layanan tidak berada dalam kode klien. Bukti kontak atau data pribadi yang tidak diperlukan pelanggan tidak dimasukkan ke laporan publik.
- Transaksi, callback, penerbitan laporan, refund, dan permintaan pengganti harus aman terhadap pengulangan permintaan.
- Data di-cache sesuai ketentuan penyedia. Kegagalan API ditampilkan; tidak diganti dengan angka simulasi yang diberi label data nyata.
- Sistem mempunyai cadangan data dan prosedur pemulihan yang diuji sebelum menerima pesanan.
- Antarmuka utama dapat digunakan di ponsel dan desktop. Form memiliki label, validasi yang jelas, navigasi keyboard, dan status yang tidak hanya dibedakan lewat warna.
- Laporan web dan PDF menggunakan snapshot/versi yang sama, termasuk bobot, hasil, sumber, dan waktu verifikasi.
- Pengumpulan data kontak dibatasi pada kebutuhan layanan. Kebijakan retensi, penghapusan, akses mitra, dan pencadangan ditetapkan sebelum peluncuran. Usulan awal: profil dan laporan 12 bulan, bukti verifikasi internal 90 hari, dengan penyesuaian kebutuhan pembukuan serta perselisihan; bukan kesimpulan kewajiban hukum.
- Log analitik menghindari kontak/isi brief sensitif. Ukuran utama: tahap funnel, waktu proses, jam kerja manusia, pemenuhan minimum, refund, konsultasi, dan permintaan pengganti.

Rekomendasi framework, database, antarmuka, dan arsitektur ditetapkan pada bagian 11. Penyedia hosting, layanan tile/geocoding, serta aktivasi dan metode pembayaran final masih perlu diperiksa sebelum peluncuran. Sumber kode awal Vinext/React belum mengimplementasikan arsitektur Laravel yang direkomendasikan.

## 11. Tech stack dan arsitektur yang direkomendasikan

### Dasar pemilihan

Pendiri menyatakan paling menguasai **PHP dan Laravel**. Pilihan stack mengutamakan kemampuan tersebut, target pilot 2–3 bulan, alur operasional manusia, kebutuhan analisis lokasi, dan anggaran alat maksimal Rp500.000/bulan. Bagian ini menetapkan rekomendasi teknis untuk implementasi berikutnya; kompatibilitas paket harus dibuktikan saat setup dan dikunci dalam lockfile.

Arsitektur MVP adalah **satu aplikasi Laravel dengan modul bisnis terpisah**. Portal pelanggan, panel pengelola/mitra, endpoint JSON, webhook, dan pekerjaan latar belakang menggunakan logika bisnis serta database yang sama. Satu repositori dan satu jalur deployment menjaga perubahan pesanan, pembayaran, skor, dan laporan tetap konsisten.

### Komponen stack

| Lapisan | Pilihan | Penggunaan dalam LokasiQ |
| --- | --- | --- |
| Bahasa dan framework | **PHP 8.4 + Laravel 13** | Validasi kebutuhan, pesanan, pembayaran/refund, rekomendasi, penilaian, laporan, dan konsultasi. Laravel 13 mendukung PHP 8.3–8.5 menurut dokumentasi yang diperiksa. |
| Portal pelanggan | **Blade + Livewire 4 + Alpine.js** | Form bertahap, status pesanan, pemilihan area, tabel perbandingan, dan interaksi ringan. JavaScript dipakai khusus interaksi peta. |
| Styling dan build aset | **Tailwind CSS 4 + Vite** | Tampilan responsif dengan komponen yang dipilih dari paket yang sesuai anggaran/lisensi. Node.js LTS diperlukan saat build aset. |
| Panel pengelola dan mitra | **Filament 5** | Kurasi listing, bukti verifikasi, tugas mitra, bobot pesanan, persetujuan laporan, konsultasi, dan refund. |
| Database | **PostgreSQL + PostGIS** | Relasi pesanan/transaksi, data koordinat/geometri, pencarian radius, batas area, dan snapshot indikator. Versi PostgreSQL/PostGIS dipilih dari pasangan stabil yang kompatibel saat setup. |
| Akses database | **Eloquent + migration Laravel** | Data transaksi dan relasi. Fungsi spasial dipanggil melalui query berparameter yang diuji. |
| Autentikasi dan izin | **Starter kit resmi Laravel/Fortify + session + Policies/Gates** | Login, verifikasi email, reset password, dan pembatasan peran pelanggan/pengelola/mitra. Semua pengecekan izin tetap di server. |
| Peta | **Leaflet + data OpenStreetMap** | Pin properti, radius 500 m/1 km, dan layer area/POI. Penyedia tile dan geocoding dipilih terpisah sesuai ketentuan serta kuota. |
| Integrasi data | **Laravel HTTP Client + job impor + cache** | Mengambil data yang diizinkan, menyimpan sumber/waktu, dan menghindari permintaan berulang untuk setiap pembukaan peta. |
| Pembayaran | **Midtrans sebagai kandidat utama, melalui adapter aplikasi** | Checkout, verifikasi status, webhook, refund penuh dan komponen. Aktivasi merchant, metode pembayaran, dan dukungan refund yang diperlukan wajib diuji sebelum dipilih final. |
| Antrean dan waktu | **Laravel Queue dengan database driver + Scheduler** | Pengolahan data, PDF, notifikasi, pengingat pilihan area, pemantauan tenggat, dan pekerjaan pengganti. Worker dijalankan sebagai proses terkelola. |
| PDF | **barryvdh/laravel-dompdf** | Laporan tabel dan ringkasan dari snapshot yang sama dengan laporan web. Peta interaktif tetap di web; kebutuhan gambar peta dalam PDF memerlukan aset statis yang boleh digunakan dan penanganan terpisah. |
| File | **Laravel Filesystem, private storage** | PDF, bukti verifikasi, dan lampiran. Download melewati otorisasi atau tautan sementara; berkas sensitif tidak diletakkan di direktori publik. |
| Notifikasi | **Laravel Mail/Notifications melalui penyedia email transaksional** | Konfirmasi pembayaran, kebutuhan tindakan pelanggan, laporan tersedia, konsultasi, serta status refund. Penyedia final mengikuti kuota dan biaya. |
| Pengujian | **Pest + fasilitas HTTP/database test Laravel; Laravel Dusk untuk alur browser kritis** | Perhitungan spasial/skor, pemenuhan minimum, izin akses, pembayaran berulang, refund, tenggat, dan penjadwalan ulang. |
| Deployment | **VPS Linux + Nginx + PHP-FPM + PostgreSQL/PostGIS** | Satu lingkungan produksi untuk pilot. Worker queue dikelola Supervisor/systemd dan Scheduler dipicu cron. Backup disimpan di lokasi terpisah. |

Laravel, Livewire, dan Filament dipilih dari rilis stabil yang kompatibel; uji instalasi, migration, autentikasi, panel, dan PDF dilakukan sebelum mengunci versi. Dokumentasi Filament 5 menyatakan integrasi Livewire 4. Keputusan versi bukan izin memperbarui seluruh dependency secara otomatis setelah produksi berjalan.

### Arsitektur dan pembagian modul

```text
Browser pelanggan / pengelola / mitra
                  |
          Nginx + HTTPS
                  |
             Laravel
    |-------------|----------------|
Blade/Livewire  Filament       API JSON / webhook
    |-------------|----------------|
          Logika bisnis bersama
                  |
       PostgreSQL + PostGIS
                  |
       Antrean pekerjaan di database
                  |
       Worker Laravel + Scheduler
           |         |         |
     impor data   PDF/email   integrasi pembayaran
```

Pembagian modul yang direkomendasikan:

- **Identity:** pengguna, peran, dan izin akses per pesanan/penugasan.
- **Orders:** brief berversi, rincian harga saat pembelian, status, tenggat, dan riwayat.
- **Areas & Properties:** katalog area, pilihan pelanggan, listing, sumber, dan verifikasi.
- **Analysis:** indikator, bobot pesanan, rumus berversi, snapshot, dan alasan mitra.
- **Reports:** peninjauan, penerbitan, PDF, dan akses laporan.
- **Payments:** adapter gateway, webhook, rekonsiliasi status, serta refund penuh/komponen.
- **Consultations:** jadwal, sesi, penjadwalan ulang, dan ringkasan.
- **Support:** pengingat, permintaan pengganti, serta tindak lanjut kegagalan layanan.
- **Exploration (P1):** proxy Laravel ke layanan ML FastAPI terpisah untuk skor eksplorasi titik peta; batas laju, timeout, pesan gagal, dan tampilan batas makna skor. Model dan grid H3 dilatih offline di folder `ml/` dengan versi yang tercatat.

Controller, komponen Livewire, dan aksi Filament memanggil layanan bisnis yang sama agar aturan minimum properti, refund, dan skor tidak berbeda antar antarmuka. Endpoint JSON disiapkan pada kebutuhan integrasi/peta/webhook; aplikasi browser menggunakan session. Token API/Sanctum ditambahkan bila ada konsumen API eksternal yang benar-benar membutuhkan akses.

### Implementasi spasial dan skor

- Koordinat disimpan dengan SRID yang jelas; untuk perhitungan radius berbasis meter, gunakan kolom **geography(Point, 4326)** dan indeks spasial yang sesuai.
- Pencarian dalam 500 m/1 km menggunakan **ST_DWithin**. Query dan indeks harus memakai tipe/geometri yang konsisten. Urutan koordinat longitude–latitude diuji untuk mencegah lokasi terbalik.
- Leaflet bertanggung jawab pada visualisasi. Perhitungan yang menjadi dasar laporan dilakukan di server/database supaya hasil web dan PDF konsisten.
- Logika skor ditempatkan dalam layanan PHP yang dapat diuji, dengan input indikator serta konfigurasi bobot dari mitra. Nilai yang tidak diketahui tetap ditangani sesuai aturan bagian 7.
- Rekam sumber, waktu, versi formula, bobot, data masukan, dan hasil. Perubahan konfigurasi tidak menulis ulang laporan yang sudah diberikan.
- PostgreSQL dipilih karena menggabungkan data transaksi dan operasi spasial dalam satu penyimpanan. PostGIS mendukung query radius dengan satuan meter pada tipe geography.

### Pekerjaan latar belakang dan transaksi

- Antrean database cukup untuk hipotesis volume pilot. Volume, waktu tunggu, dan beban database diukur sebelum menambah Redis atau layanan antrean lain.
- Status dan deadline disimpan di database; Scheduler memeriksa pekerjaan jatuh tempo secara berkala. Timer browser bukan sumber kebenaran tenggat.
- Proses berulang menggunakan idempotency dan batas unik untuk mencegah pembayaran, penerbitan, notifikasi, dan refund ganda. Perubahan transaksi memakai transaksi database dan penguncian yang sesuai.
- Queue hanya memulai pekerjaan yang bergantung pada transaksi setelah commit. Kegagalan job mempunyai retry terbatas, catatan, dan tindak lanjut pengelola.
- Jam kejadian disimpan dalam UTC dan ditampilkan dalam **Asia/Jakarta**. Perhitungan jam kerja mengikuti kalender operasional, bukan sekadar menambah 72 jam kalender.
- Refund penuh/komponen tidak diasumsikan tersedia untuk semua metode pembayaran. Metode yang dibuka di checkout harus mendukung kebijakan layanan atau mempunyai prosedur pengembalian alternatif yang diuji dan dijelaskan sebelum membeli.

### Infrastruktur dan batas anggaran

Target awal adalah satu VPS dengan PostgreSQL/PostGIS, aplikasi, dan queue worker, disertai backup di lokasi berbeda serta notifikasi kegagalan. Pemakaian managed database dapat dipertimbangkan jika total biaya dan tanggung jawab operasional lebih sesuai. Estimasi kapasitas harus diuji; belum ada ukuran server yang dianggap pasti cukup.

Alokasi maksimal tetap mengikuti bagian 9: hosting/database/storage Rp200.000, data/peta Rp150.000, dan notifikasi/pemantauan/cadangan Rp150.000 per bulan. Angka ini **batas perencanaan**, bukan jaminan harga vendor atau kapasitas. Jika harga VPS dan backup yang layak melampaui alokasi komponen, alokasi internal harus disesuaikan dengan tetap menjaga total Rp500.000; perubahan total memerlukan keputusan anggaran baru.

Persyaratan operasi mencakup pembaruan sistem, HTTPS, pembatasan akses database, backup otomatis di luar VPS utama, serta uji pemulihan. Pemeliharaan dan pemantauan worker merupakan tanggung jawab pengelola. Hosting dipilih setelah biaya aktual, dukungan PostGIS, backup, dan kebutuhan proses background diperiksa.

Data OpenStreetMap berlisensi terbuka, tetapi layanan tile, geocoding, dan endpoint Overpass memiliki kebijakan penggunaan sendiri. Jangan menganggap endpoint publik gratis sebagai infrastruktur produksi tanpa batas. Cache, kuota, pembatasan permintaan, dan sumber alternatif dirancang sebelum checkout aktif.

### Penyesuaian terhadap kode awal

Repositori saat ini masih memakai starter **Vinext/React**. Implementasi Laravel memerlukan penyesuaian fondasi proyek dan struktur folder; PRD, catatan discovery, dan aset yang masih relevan dipertahankan. Pekerjaan pada versi PRD ini hanya mendokumentasikan stack; migrasi kode belum dilakukan.

Manifest Sites yang lama dipertahankan sebagai identitas hasil persiapan awal. Manifest tersebut tidak membuktikan bahwa lingkungan itu menyediakan runtime PHP, PHP-FPM, atau PostGIS. Rencana deployment Laravel di bagian ini menggunakan hosting yang memenuhi kebutuhan tersebut; konfigurasi deployment starter lama harus dievaluasi ketika implementasi dimulai.

## 12. Skenario penerimaan dan kegagalan

| ID | Skenario dan hasil yang diwajibkan |
| --- | --- |
| AC-01 | Pelanggan takeaway memilih area di dua kota berbeda di Jabodetabek. Pesanan diterima dalam satu paket, maksimal 3 properti total. |
| AC-02 | Pelanggan dine-in menetapkan luas dan budget wajib. Properti gagal salah satu batas tersebut tidak dihitung sebagai pemenuhan meski skor lainnya tinggi. |
| AC-03 | Callback pembayaran diterima dua kali. Hanya satu pembayaran, pesanan, dan awal SLA yang dibuat. |
| AC-04 | Tidak ada konfirmasi dari pihak listing. Kandidat tetap belum terkonfirmasi dan tidak dihitung ke minimum 2. |
| AC-05 | Area tidak memiliki data POI yang memadai. Sistem menunjukkan keterbatasan, tidak menyimpulkan area bebas pesaing, dan tidak mengarang skor komponen. |
| AC-06 | Mitra mencoba bobot total 110%, nilai negatif, atau formula berbeda antar kandidat. Penerbitan ditolak dengan penjelasan yang dapat diperbaiki. |
| AC-07 | Terdapat dua properti lolos dan terkonfirmasi dengan indikator sebanding. Laporan boleh diterbitkan; properti ketiga tidak wajib ditambahkan. |
| AC-08 | Hanya satu properti lolos hingga batas pengerjaan. Tanpa persetujuan perubahan kebutuhan, pesanan tidak ditandai terpenuhi dan refund penuh diproses. |
| AC-09 | Pelanggan tidak memilih area tepat waktu setelah pemberitahuan/pengingat. Tidak ada area yang dipilihkan; pelanggan mendapat refund penuh. |
| AC-10 | Sesudah laporan, jumlah properti tersedia turun menjadi satu dalam 7 hari. Pelanggan dapat memakai hak satu kali pencarian pengganti. |
| AC-11 | Permintaan pengganti kedua atau di luar jendela dukungan. Sistem menjelaskan batas paket dan menyimpan riwayat, tanpa menghabiskan hak lain secara diam-diam. |
| AC-12 | Pelanggan mencoba URL laporan orang lain. Akses ditolak, termasuk PDF dan lampirannya. |
| AC-13 | Skor/bukti diperbarui setelah laporan diberikan. Versi lama tetap dapat ditelusuri; pelanggan diberi versi baru beserta alasan perubahan. |
| AC-14 | Layanan peta tidak merespons. Tabel dan laporan tersimpan tetap dapat dibaca, dan kegagalan peta dijelaskan. |
| AC-15 | Refund API gagal. Status tetap menunggu/bermasalah, pengelola mendapat tugas tindak lanjut, dan pelanggan tidak diberi klaim dana telah masuk. |
| AC-16 | Laporan terlambat. Pelanggan dapat memilih refund penuh atau tenggat baru. Pilihan belum diberikan berarti tidak ada perpanjangan otomatis; catatan tenggat awal tetap ada. |
| AC-17 | Pencarian pengganti gagal. Refund komponen dihitung dari snapshot rincian harga saat pembelian, bukan harga katalog terbaru. |
| AC-18 | Pelanggan meminta penjadwalan ulang tepat 24 jam sebelum sesi dan hak belum digunakan. Permintaan memenuhi batas waktu dan hak baru terpakai ketika jadwal baru terkonfirmasi. Permintaan di bawah 24 jam ditandai perlu penanganan sesuai kebijakan. |
| AC-19 | Permintaan refund yang sama diproses dua kali atau bersamaan dengan refund komponen. Tidak ada pengembalian ganda dan jumlah total tidak melebihi dana awal. |
| AC-20 | Pengelola mengubah rincian harga paket setelah pesanan dibayar. Pesanan lama tetap menggunakan rincian dan kebijakan yang disetujui saat checkout. |
| AC-21 | Pengguna belum login mencoba mengisi brief atau pengguna pelanggan mengirim role=admin/mitra. Brief memerlukan login dan role tidak dapat dinaikkan lewat input publik. |
| AC-22 | Mitra menolak/tawaran kedaluwarsa. Sistem menawarkan ke mitra tersedia berikutnya tanpa mengubah tenggat pelanggan; jika semua tidak tersedia, admin mendapat eskalasi. |
| AC-23 | Dua penerimaan penugasan datang bersamaan atau penerimaan datang dari tawaran lama. Hanya satu mitra aktif yang menerima; permintaan tidak sah ditolak dan dicatat. |
| AC-24 | Mitra mencoba membuka thread pelanggan–admin atau pelanggan membuka catatan internal/lampirannya. Akses ditolak pada server, termasuk URL langsung dan ekspor. |
| AC-25 | Mitra aktif menerbitkan laporan dengan seluruh syarat sah. Laporan terbit tanpa persetujuan admin tambahan. Admin atau mitra yang belum menerima tugas tidak dapat mengambil tindakan penerbitan tersebut. |
| AC-26 | Data/bobot diubah setelah review. Penerbitan berdasarkan review lama ditolak sampai versi terbaru diperiksa, dan laporan lama tetap tersimpan. |
| AC-27 | Pelanggan meminta koreksi fakta sesuai brief. Admin memperbaiki bukti dan mitra menerbitkan versi koreksi; hak satu kali pengganti properti tidak berkurang. Perubahan preferensi tidak diam-diam dianggap koreksi gratis. |
| AC-28 | Pelanggan membatalkan sebelum pencarian benar-benar dimulai. Refund penuh dihitung. Setelah mulai, admin memakai rincian komponen belum dikerjakan dan log kerja, bukan harga katalog terbaru atau status yang diubah mundur. |
| AC-29 | Pelanggan tidak hadir/perubahan di bawah 24 jam dan pengecualian belum terpakai. Admin menawarkan satu sesi pengganti gratis; kuota pengecualian tidak dapat digunakan dua kali. |
| AC-30 | Mitra membatalkan/tidak hadir. Pelanggan dapat memilih jadwal baru gratis atau refund komponen konsultasi; kuota reschedule pelanggan tidak berkurang. Laporan properti yang sudah diberikan tidak otomatis dibatalkan. |
| AC-31 | Sistem menandai refund layak. Tidak ada permintaan ke gateway sebelum persetujuan admin; setelah disetujui, pemrosesan ulang tidak mengirim refund ganda. |
| AC-32 | Pelanggan atau mitra mengusulkan waktu konsultasi. Status tetap usulan sampai admin mencatat kesepakatan; tidak ada konfirmasi otomatis hanya karena slot dipilih. |
| AC-33 | Admin mencabut penugasan. Mitra lama kehilangan akses operasional pesanan/lampiran, sementara atribusi laporan dan audit tindakannya tetap tersimpan. |
| AC-34 | Pelanggan masih mempunyai hak reschedule minimal 24 jam dan kuota pengecualian terlambat. Pemakaian satu jenis kuota tidak secara otomatis menghabiskan jenis lainnya; perubahan akibat mitra tidak dibebankan sebagai penggunaan hak pelanggan. |
| AC-35 | Satu pelanggan membuat dua pesanan aktif dengan konsep berbeda. Brief, pembayaran, tenggat, laporan, percakapan dan kuotanya terpisah; pesanan kedua tetap ditolak checkout bila kapasitas layanan penuh. |
| AC-36 | Satu unit ruko memiliki tiga iklan dari agen berbeda dan berada pada dua zona yang bertumpang tindih. Unit tetap dihitung sebagai satu kandidat; dua unit sewa berbeda pada gedung sama dapat dicatat terpisah. |
| AC-37 | Properti pernah terverifikasi pada pesanan A lalu dipakai pada pesanan B. Pesanan B tidak otomatis lolos minimum sampai mempunyai verifikasi sendiri; riwayat pesanan A tidak terbuka kepada pelanggan B. |
| AC-38 | Admin mengubah batas zona, listing, harga atau kontak katalog setelah laporan terbit. Laporan web/PDF lama tetap memakai snapshot yang sama dan kontak internal yang tidak diizinkan tidak ikut diekspor. |
| AC-39 | Input mencoba menautkan pilihan area, bukti verifikasi, assessment laporan, berkas atau komponen refund dari pesanan lain. Penyimpanan ditolak, termasuk melalui job/admin panel; FK biasa yang hanya membuktikan keberadaan ID tidak dianggap cukup. |
| AC-40 | Dua refund komponen bersamaan atau refund penuh setelah sebagian sukses diminta. Reservasi dan alokasi diperiksa dalam transaksi; total pengembalian tidak melebihi dana diterima maupun alokasi komponen. Hasil gateway yang belum pasti tidak melepas reservasi otomatis. |
| AC-41 | Konfirmasi reschedule atau awal pencarian pengganti dikirim bersamaan dua kali. Hanya satu penggunaan hak/upaya dicatat; usulan/permintaan yang ditolak tidak menghabiskan kuota. |
| AC-42 | Laporan koreksi/pengganti diterbitkan atau pembayaran sukses tambahan masuk. Jendela dukungan dan awal SLA tidak diulang; dana tambahan masuk rekonsiliasi tanpa membuat pemenuhan paket atau layanan baru. |
| AC-43 | Pelanggan login memilih titik di Jakarta Selatan dengan konsep takeaway, lalu titik yang sama dengan konsep dine-in. Kedua respons menampilkan skor indikatif dengan bobot konsep yang berbeda, alasan, komponen tidak diketahui, versi model, atribusi BPS dan label "indikatif, bukan laporan"; tidak ada pesanan, rekomendasi area, atau snapshot laporan yang tercipta. |
| AC-44 | Pelanggan memilih titik di luar Jabodetabek, atau layanan ML sedang mati. Sistem menolak titik di luar cakupan dengan pesan jelas, atau menampilkan pesan gagal tanpa skor; tidak ada skor nol/default yang ditampilkan sebagai hasil. |

## 13. Rencana 2–3 bulan dan syarat peluncuran

Tahapan berikut adalah usulan, dihitung sejak pekerjaan dimulai setelah baseline PRD ditinjau. Urutannya dapat berjalan beriringan bila tidak saling bergantung.

| Minggu | Hasil yang dituju |
| --- | --- |
| 1–2 | Wawancara calon pelanggan; rekrut calon mitra; cek sumber listing dan data lintas Jabodetabek; tetapkan kebutuhan wajib, metode area/skor, serta biaya kerja. |
| 3–4 | Prototipe brief, pemesanan, rekomendasi/pilihan area, dan alur pengelola. Buat laporan contoh dari data nyata yang dapat ditelusuri. |
| 5–6 | Implementasi penyimpanan, pembayaran sandbox, kurasi/verifikasi, perhitungan dan laporan web/PDF. |
| 7–8 | Konsultasi, refund, pengganti, otorisasi, dan pengujian alur gagal. Jalankan simulasi layanan dengan mitra. |
| 9–12 | Perbaikan hasil simulasi, penetapan harga, pembukaan pilot berbayar terbatas, dan evaluasi biaya serta kegunaan laporan. |

### Syarat sebelum menerima pembayaran nyata

1. Mitra sudah tersedia, biaya/jadwal disepakati, dan ada penanggung jawab tiap pesanan.
2. Ada sumber listing yang boleh digunakan dan dapat dikonfirmasi; cakupan pilot lintas Jabodetabek sudah diuji.
3. Harga final menghitung biaya kerja, konsultasi, alat, refund, dan pengganti.
4. Metode indikator, normalisasi, peninjauan, dan bobot khusus pesanan telah dicoba pada kandidat nyata.
5. Sedikitnya 3 simulasi penuh mencakup jalur sukses dan gagal; hasil waktu memperlihatkan janji 2–3 hari dapat dipenuhi.
6. Ketentuan tenggat pilihan area, keterlambatan, konsultasi, pengganti gagal, dan pembatalan sudah ditetapkan dan terlihat sebelum membeli.
7. Pembayaran serta refund berhasil diuji; cadangan dana untuk refund tersedia.
8. Akses antar pengguna, backup/pemulihan, dan konsistensi laporan sudah diperiksa.

Jika salah satu syarat inti belum siap, pengumpulan minat dapat dibuka melalui daftar tunggu; checkout tetap dinonaktifkan.

## 14. Risiko dan keputusan yang masih terbuka

| Risiko | Respons dalam desain |
| --- | --- |
| Listing tidak tersedia atau informasinya tidak akurat | Konfirmasi jarak jauh, waktu verifikasi terlihat, minimum 2 kandidat, refund/pengganti, dan survei fisik oleh pelanggan. |
| Data antar kota tidak sebanding | Metadata tingkat wilayah/tahun, metode yang sama antar kandidat, serta penundaan skor bila komponen tidak memadai. |
| Mitra belum direkrut | Jadikan kemitraan sebagai prasyarat penjualan, bukan pekerjaan setelah checkout aktif. |
| SLA terlalu singkat untuk cakupan luas | Simulasi penuh, kapasitas terbatas, batas pilihan area yang terlihat, dan pengukuran waktu manusia. |
| Skor memberi kesan kepastian berlebihan | Tampilkan bukti, formula, asumsi, komponen tidak diketahui, dan batas makna skor. |
| Skor eksplorasi titik peta dianggap sebagai laporan resmi atau jaminan | Label "indikatif, bukan laporan" pada setiap skor, tanpa properti dan klaim omzet, ajakan membeli paket untuk analisis terverifikasi, serta evaluasi model memakai validasi silang spasial sebelum P1 dibuka. |
| Lisensi data untuk penggunaan komersial | Data BPS untuk produksi berbayar memerlukan izin/kerja sama BPS; sumber yang melarang penyimpanan atau pelatihan ML (mis. TomTom) tidak dipakai. Atribusi sumber selalu ditampilkan. |
| Biaya pengganti/refund menghapus margin | Catat biaya per tahap, masukkan risiko ke harga, dan evaluasi sebelum memperbesar volume. |
| Permintaan pasar belum terbukti | Pilot berbayar dan wawancara berbasis hasil; hindari klaim validasi dari jumlah kunjungan website. |

**Belum ditetapkan dan harus ditutup sebelum penjualan:** harga total dan nominal komponen pencarian/konsultasi/analisis; nama/biaya/ketersediaan mitra; sumber listing yang benar-benar dapat digunakan; konversi indikator ke skor; tenggat operasional rinci dan SLA pengganti; batas respons/kapasitas/urutan penawaran mitra; rincian tahap kerja komponen untuk pembatalan, penanganan no-show pelanggan berulang setelah pengecualian habis, dan batas penjadwalan konsultasi; penyedia pembayaran/peta/hosting; retensi dan kapasitas awal. Kebijakan inti pembatalan, satu pengecualian konsultasi dan kegagalan mitra sudah diputuskan dan tidak lagi dianggap pertanyaan terbuka.

Kebutuhan inti produk sudah cukup terdefinisi untuk desain alur dan rancangan teknis. Poin di atas adalah pekerjaan penetapan operasi, metode, atau pengadaan sebelum penjualan; bukan bukti bahwa kesiapan bisnis sudah tercapai.

Usulan pada dokumen ini boleh direvisi berdasarkan simulasi dan review. Keputusan pengguna pada bagian 2 tidak diubah tanpa dicatat sebagai revisi produk.

## 15. Referensi

Referensi berikut mendukung konteks kompetitor dan kemampuan/ketentuan sumber data; tidak membuktikan permintaan pasar LokasiQ. Ditinjau dalam percakapan pada 18 Oktober 2026.

- [GEO MAPID — MCDA untuk lokasi cabang](https://mapid.co.id/mapid-learning/non-spatial-practicioner/multi-criteria).
- [Bvarta — LOKASI Intelligence](https://bvarta.com/products-services/lokasi-intelligence/).
- [Telkomsel — SiteSense](https://www.telkomsel.com/enterprise/product-list-business-application-and-solution/sitesense).
- [Cityplan — portfolio dan store expansion](https://cityplan.id/portfolio/).
- [OpenStreetMap — copyright dan lisensi](https://www.openstreetmap.org/copyright).
- [Overpass API — dokumentasi dan kebijakan instance](https://wiki.openstreetmap.org/wiki/Overpass_API).
- [Nominatim — usage policy](https://operations.osmfoundation.org/policies/nominatim/).
- [Midtrans — Payment Link API](https://docs.midtrans.com/docs/payment-link-via-api), sebagai contoh kemampuan integrasi, bukan pemilihan vendor final.


### Referensi teknis untuk bagian 11

- [Laravel 13 — rilis dan dukungan PHP](https://laravel.com/framework/docs/13.x/releases).
- [Laravel — starter kits dan autentikasi](https://laravel.com/framework/docs/starter-kits).
- [Filament 5 — instalasi](https://filamentphp.com/docs/5.x/introduction/installation) dan [pengumuman integrasi Livewire 4](https://filamentphp.com/insights/danharrin-filament-v5-blueprint).
- [Laravel — queues](https://laravel.com/framework/docs/13.x/queues) dan [scheduling](https://laravel.com/framework/docs/13.x/scheduling).
- [PostGIS — ST_DWithin](https://postgis.net/docs/manual-3.5/en/ST_DWithin.html).
- [Leaflet — dokumentasi proyek](https://leafletjs.com/).
- [laravel-dompdf — repositori paket](https://github.com/barryvdh/laravel-dompdf).
- [Midtrans — refund](https://docs.midtrans.com/docs/refund).

## 16. Catatan versi

**v0.1 — 18 Oktober 2026:** draf pertama berdasarkan discovery pengguna. Fokus produk adalah jasa riset berbantuan web untuk pembuka coffee shop pertama, mencakup penemuan area, 2–3 properti terverifikasi, skor khusus pesanan, laporan, konsultasi, refund, dan pengganti terbatas. Harga, mitra, kesiapan sumber data, serta beberapa ketentuan pelaksanaan masih perlu ditutup.


**v0.2 — 18 Oktober 2026:** memasukkan tiga keputusan tambahan pengguna: pilihan refund penuh atau tenggat baru saat laporan terlambat, refund komponen pencarian properti jika pengganti gagal, serta satu kali penjadwalan ulang konsultasi dengan pemberitahuan minimal 24 jam. Rincian harga berversi ditambahkan sebagai kebutuhan checkout. Dokumen memuat 19 kebutuhan fungsional dan 20 skenario penerimaan.


**v0.3 — 18 Oktober 2026:** menambahkan rekomendasi Laravel/PHP sesuai pengalaman pendiri, Livewire/Blade, Filament, PostgreSQL/PostGIS, Leaflet, integrasi pembayaran, antrean, PDF, pengujian, arsitektur modul, serta rencana deployment dan batas biaya. Menjelaskan bahwa kode starter Vinext/React belum dimigrasikan dan penyedia runtime PHP masih perlu dipilih. Kebutuhan fungsional tetap 19 dan skenario penerimaan tetap 20.


**v0.4 — 18 Oktober 2026, pembaruan langsung file aktif:** memasukkan 15 jawaban lanjutan tentang role dan flow. Bagian 5 memuat matriks akses, flow utama, penugasan otomatis berurutan, dua kanal percakapan, 24 use case, status terpisah dan jalur pengecualian. Memperjelas login sebelum brief, penerbitan langsung oleh mitra, refund dengan persetujuan admin, pembatalan sukarela, serta konsultasi pengganti. Dokumen kini memuat 28 kebutuhan fungsional dan 34 skenario penerimaan.


**v0.5 — 18 Oktober 2026, pembaruan langsung file aktif:** memasukkan enam jawaban ERD (total 49 jawaban). Bagian 10 memuat enam diagram Mermaid, 37 tabel bisnis, kamus data, kunci/relasi, snapshot, indeks dan invariant transaksi. Memperjelas role tunggal, beberapa pesanan per pelanggan, satu konsep per pesanan, zona komersial, katalog bersama dengan verifikasi ulang serta kontak listing yang boleh dibagikan. Dokumen kini memuat 31 kebutuhan fungsional dan 42 skenario penerimaan. ERD belum diimplementasikan menjadi migration/database; file PRD baru tidak dibuat.


**v0.6 — 24 Oktober 2026, pembaruan langsung file aktif:** menetapkan identitas visual espresso–krem dari ZIP pengguna, Playfair Display/Poppins dan review di file Figma baru untuk seluruh role. Menambah bagian 2.1 tanpa mengubah 31 FR, 24 UC, 42 AC, kebijakan layanan atau rekomendasi stack produksi.


**v0.7 — 24 Desember 2026, pembaruan langsung file aktif:** keputusan pengguna bahwa pelanggan boleh mengeksplorasi titik mana pun di peta dan melihat skor indikatif, sementara laporan resmi tetap melalui mitra dan review admin. Menambah bagian 2.2, prioritas P1, UC-P10, FR-32, AC-43–AC-44, baris matriks akses, modul Exploration, dan dua risiko baru. Total menjadi 32 FR, 25 UC, 44 AC; ERD tetap 37 tabel bisnis karena skor eksplorasi tidak disimpan sebagai data bisnis.
