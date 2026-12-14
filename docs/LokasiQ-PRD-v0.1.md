# LokasiQ — Product Requirements Document

**Versi:** 0.1  
**Tanggal:** 18 Oktober 2026 — Asia/Jakarta  
**Status:** draf untuk peninjauan, berdasarkan 25 jawaban discovery.  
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
| Anggaran alat | Maksimal Rp500.000/bulan untuk hosting, data, dan alat; biaya tenaga kerja serta jasa mitra terpisah. |
| Prioritas | Pengujian bisnis dengan pelanggan berbayar. |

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

### Di luar MVP

- Prediksi omzet/laba, pengukuran pengunjung langsung, dan jaminan kesuksesan.
- Inventaris lengkap semua properti di Jabodetabek atau rekomendasi setiap titik secara menyeluruh.
- Pengukuran waktu tempuh, rute kendaraan, atau aksesibilitas aktual hanya dari jarak garis lurus.
- Scraping sumber yang tidak mengizinkan pemanfaatan datanya.
- Pemeriksaan legalitas, status kepemilikan, kelayakan struktur, serta pengurusan izin.
- Transaksi sewa, negosiasi sebagai perwakilan pelanggan, atau reservasi properti.
- Survei fisik, konsultasi tanpa batas, atau perubahan kebutuhan tanpa batas.
- Langganan, marketplace agen, aplikasi native, dan dukungan kategori usaha lain.

## 5. Alur pelanggan dan pengelola

| Tahap | Pelanggan | Sistem/pengelola |
| --- | --- | --- |
| 1. Memahami paket | Melihat isi, harga final, minimum hasil, batas data, tenggat, refund, dan ketentuan pemilihan area. | Menampilkan hanya paket yang siap dijual sesuai kapasitas. |
| 2. Mengisi kebutuhan | Menentukan konsep, target pelanggan, batas anggaran sewa, ukuran, lokasi yang dihindari, dan kebutuhan wajib. | Memvalidasi brief; konflik seperti luas/budget kosong harus diselesaikan. |
| 3. Membayar | Membayar satu paket setelah brief lengkap. | Mengonfirmasi transaksi dari penyedia pembayaran; menetapkan tenggat dan penanggung jawab. |
| 4. Memilih area | Meninjau rekomendasi area lalu memilih sesuai batas paket. | Menyusun area dari profil kebutuhan dan katalog yang ditinjau, menjelaskan indikator serta batasnya. Mengirim pengingat dan batas pilihan. |
| 5. Menunggu pencarian | Melihat progres dan dapat menjawab klarifikasi. | Mencari listing dalam area terpilih, memverifikasi jarak jauh, menolak kandidat yang gagal kebutuhan wajib, dan menyimpan bukti. |
| 6. Menerima laporan | Membandingkan kandidat, membaca sumber, mengunduh PDF. | Mitra menyetujui bobot, skor dan alasan; menerbitkan laporan sebelum tenggat. |
| 7. Berkonsultasi | Memilih jadwal, mengikuti sesi 30 menit, kemudian mengatur survei sendiri. | Menyediakan jadwal mitra, mencatat sesi terlaksana, serta mengirim ringkasan. |
| 8. Meminta pengganti | Melaporkan properti tidak tersedia dalam jendela dukungan. | Memeriksa sisa kandidat, kelayakan permintaan, dan mencatat satu kali pencarian pengganti. |
| Jalur gagal | Mendapat penjelasan kegagalan dan status refund. | Mengembalikan dana bila tidak memilih area tepat waktu atau pemenuhan minimum gagal. |

**Keputusan pelanggan harus eksplisit:** pengelola tidak mengganti area, menaikkan anggaran, mengurangi luas minimum, atau mengubah konsep tanpa persetujuan yang dicatat.

## 6. Persyaratan fungsional

Semua persyaratan berikut adalah P0 kecuali disebut lain. Rincian pelaksanaan merupakan usulan untuk ditinjau sebelum baseline v1.0.

| ID | Kebutuhan dan kriteria penerimaan |
| --- | --- |
| FR-01 | **Brief terstruktur.** Wajib: konsep, cakupan geografis, anggaran sewa tahunan, kebutuhan ukuran, target pelanggan, dan kebutuhan wajib. Pelanggan dapat menandai kebutuhan opsional. Anggaran sewa dipisahkan dari total modal usaha. |
| FR-02 | **Batas geografis.** Kota yang dipilih harus berada dalam cakupan Jabodetabek. Satu pesanan boleh memilih area lintas kota. Sistem menampilkan cakupan data yang benar-benar didukung. |
| FR-03 | **Pembayaran.** Pesanan dibayar hanya setelah status terverifikasi di server. Callback berulang tidak membuat pembayaran/pesanan ganda. Pembayaran gagal/pending tidak memulai pengerjaan. |
| FR-04 | **Rekomendasi area.** Area mempunyai identitas/batas yang jelas, indikator yang relevan dengan konsep, alasan rekomendasi, sumber, dan batas data. Kelurahan/batas area tidak boleh disamakan dengan satu titik properti. |
| FR-05 | **Pilihan area.** Pelanggan dapat memilih maksimal 3 area per pesanan sebagai usulan batas awal. Pilihan, waktu, dan versi brief tersimpan. Pembatasan hanya jumlah area; kota dapat berbeda. |
| FR-06 | **Listing.** Catat nama/identitas, koordinat beserta tingkat kepastiannya, sumber, harga dan periode sewa, luas, informasi kontak sumber yang diizinkan, serta waktu verifikasi. Kandidat duplikat disatukan. |
| FR-07 | **Verifikasi.** Status dibedakan: ditemukan, belum terkonfirmasi, terkonfirmasi tersedia, tidak tersedia, dan kedaluwarsa. Sumber yang sekadar memperlihatkan listing aktif tidak dianggap konfirmasi aktual dari pihak listing. |
| FR-08 | **Kriteria wajib.** Properti lolos hanya jika seluruh kebutuhan wajib memiliki bukti pendukung. Nilai belum diketahui bukan nilai lolos. Harga sewa di luar anggaran tidak dapat diloloskan dengan skor tinggi. |
| FR-09 | **Analisis spasial.** Pengelola/pelanggan dapat melihat hasil pada radius 500 m dan 1 km; radius penilaian utama ditetapkan sebelum perhitungan. Objek dan metode jarak terlihat. |
| FR-10 | **Skor pesanan.** Mitra menetapkan indikator, bobot, arah pengaruh, ambang, dan alasan sebelum skor final dihitung. Bobot berjumlah 100%; satu template/versi dipakai konsisten pada seluruh kandidat pesanan. |
| FR-11 | **Persetujuan laporan.** Laporan hanya diterbitkan jika minimal 2 dan maksimal 3 properti memenuhi kriteria wajib, data skor dapat dibandingkan, serta peninjau menyetujui. Kegagalan pemenuhan tetap dapat menghasilkan catatan internal, bukan laporan terpenuhi. |
| FR-12 | **Status dan tenggat.** Pelanggan melihat tahap saat ini, batas memilih area, batas laporan, serta kendala yang membutuhkan tindakan. Sistem tidak mengklaim tenggat dipenuhi hanya karena draf internal dibuat. |
| FR-13 | **Konsultasi.** Jadwal harus merujuk pada mitra dan laporan pesanan tersebut. Pelanggan hanya dapat mengakses tautan serta ringkasan sesi miliknya. Durasi paket 30 menit. |
| FR-14 | **Refund.** Catat alasan, nilai penuh, persetujuan pengelola, referensi penyedia pembayaran, dan hasil aktual. Permintaan refund tidak langsung ditampilkan sebagai dana sudah diterima. |
| FR-15 | **Pengganti.** Satu kali pencarian pengganti dapat diminta dalam 7 hari kalender setelah laporan jika tersisa kurang dari 2 kandidat yang tersedia. Permintaan dan pemakaian hak tercatat; kriteria/area awal tetap berlaku kecuali ada kesepakatan. |
| FR-16 | **Pengelolaan.** Pengelola dapat menugaskan mitra, mengatur kapasitas pesanan, memasukkan listing/bukti, meninjau sumber, memproses refund, dan menerbitkan versi laporan. |
| FR-17 | **Riwayat.** Pembaruan brief, bobot, listing, status, pembayaran, dan laporan memiliki pelaku, waktu, serta versi. Laporan lama tidak diam-diam berubah mengikuti data baru. |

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
- Mitra meninjau kandidat area dan alasan berdasarkan indikator yang tersedia.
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

Refund penuh dipicu ketika: pelanggan tidak memilih area tepat waktu; minimum 2 properti sesuai kriteria tidak tercapai dan perubahan kebutuhan tidak disetujui; atau layanan tidak dapat diselesaikan. **Usulan tambahan:** kegagalan LokasiQ memenuhi tenggat memberi pilihan refund penuh kepada pelanggan. Ketentuan tambahan ini belum merupakan jawaban pengguna.

Harga dan alur harus memungkinkan pelanggan menerima kembali seluruh nilai paket yang dibayar; biaya pemrosesan yang tidak dikembalikan penyedia menjadi biaya bisnis. Sistem membedakan refund diminta, diproses, berhasil, dan gagal. Estimasi dana masuk mengikuti informasi penyedia pembayaran yang dipilih.

Ketidaksetujuan terhadap peringkat atau usaha yang kemudian kurang berhasil tidak dengan sendirinya berarti kebutuhan awal gagal. Pengelola harus menilai kesesuaian dengan kriteria yang disepakati dan ketentuan yang ditampilkan saat membeli.

### Pencarian pengganti

- Hak: satu kali pencarian bila jumlah kandidat tersedia turun menjadi kurang dari 2 dalam 7 hari kalender sejak laporan diberikan.
- Hak dihitung dari upaya pencarian yang ditugaskan dan dicatat, bukan setiap klik tombol pelanggan.
- Kebutuhan wajib awal tidak dilonggarkan tanpa persetujuan.
- **Usulan:** pencarian pengganti selesai dalam 2–3 hari kerja setelah permintaan yang memenuhi syarat diterima, dan hanya mencari jumlah yang diperlukan untuk kembali ke minimum 2.
- **Belum diputuskan:** penyelesaian bila pencarian pengganti juga gagal. Harus disepakati sebelum penjualan dibuka; hindari menjanjikan refund parsial atau pencarian tanpa batas yang belum ditetapkan.

## 9. Model bisnis, biaya, dan operasi manusia

Satu paket dibayar per pesanan. Harga final belum ditetapkan. Jangan menampilkan harga contoh sebagai harga yang dapat dibeli sebelum struktur biaya dan mitra siap.

Perhitungan biaya mencakup waktu kurasi, komunikasi verifikasi, analisis, peninjauan, konsultasi 30 menit, administrasi, penyedia pembayaran, alokasi alat, dukungan pengganti, serta pesanan yang direfund. Refund menghapus pendapatan sementara sebagian pekerjaan mungkin sudah dilakukan.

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
| Pengelola | Kelengkapan brief, kapasitas, koordinasi, kurasi, penanganan refund dan dukungan. |
| Mitra peninjau/konsultan | Menentukan bobot, meninjau bukti dan rekomendasi, menyetujui laporan, serta konsultasi. |
| Pelanggan | Menyampaikan kebutuhan, memilih area tepat waktu, membaca batas data, dan melakukan survei fisik. |

Kapasitas pesanan mengikuti waktu mitra yang benar-benar tersedia. **Usulan pilot:** maksimal 2 pesanan aktif bersamaan sampai waktu kerja terukur. Ketika kapasitas penuh, sistem menawarkan daftar tunggu tanpa menerima pembayaran baru.

Mitra harus direkrut, menyepakati biaya, jadwal, kompetensi, batas jasa, serta penanganan konflik kepentingan sebelum checkout diaktifkan. Komisi dari agen/pemilik tidak menjadi asumsi pendapatan MVP; hubungan komersial terhadap listing harus diungkap dan tidak boleh diam-diam mengubah skor.

## 10. Data aplikasi dan persyaratan nonfungsional

### Entitas inti

Pengguna/peran; profil kebutuhan berversi; pesanan; pembayaran/refund; rekomendasi/pilihan area; properti; riwayat verifikasi; snapshot indikator; template bobot pesanan; laporan berversi; konsultasi; permintaan pengganti; log kejadian.

### Kebutuhan teknis produk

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

Pilihan framework, gateway, penyedia peta, dan layanan hosting masuk rancangan teknis setelah baseline produk disepakati. Sumber kode awal yang sempat disiapkan belum menentukan keputusan arsitektur PRD.

## 11. Skenario penerimaan dan kegagalan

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

## 12. Rencana 2–3 bulan dan syarat peluncuran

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

## 13. Risiko dan keputusan yang masih terbuka

| Risiko | Respons dalam desain |
| --- | --- |
| Listing tidak tersedia atau informasinya tidak akurat | Konfirmasi jarak jauh, waktu verifikasi terlihat, minimum 2 kandidat, refund/pengganti, dan survei fisik oleh pelanggan. |
| Data antar kota tidak sebanding | Metadata tingkat wilayah/tahun, metode yang sama antar kandidat, serta penundaan skor bila komponen tidak memadai. |
| Mitra belum direkrut | Jadikan kemitraan sebagai prasyarat penjualan, bukan pekerjaan setelah checkout aktif. |
| SLA terlalu singkat untuk cakupan luas | Simulasi penuh, kapasitas terbatas, batas pilihan area yang terlihat, dan pengukuran waktu manusia. |
| Skor memberi kesan kepastian berlebihan | Tampilkan bukti, formula, asumsi, komponen tidak diketahui, dan batas makna skor. |
| Biaya pengganti/refund menghapus margin | Catat biaya per tahap, masukkan risiko ke harga, dan evaluasi sebelum memperbesar volume. |
| Permintaan pasar belum terbukti | Pilot berbayar dan wawancara berbasis hasil; hindari klaim validasi dari jumlah kunjungan website. |

**Belum ditetapkan dan harus ditutup sebelum v1.0/penjualan:** harga final; nama/biaya/ketersediaan mitra; sumber listing yang benar-benar dapat digunakan; konversi indikator ke skor; persetujuan tenggat operasional rinci; kebijakan keterlambatan, pembatalan setelah kerja dimulai, penjadwalan ulang/no-show konsultasi, serta pengganti yang gagal; penyedia pembayaran/peta/hosting; kebijakan retensi dan kapasitas awal.

Usulan pada dokumen ini boleh direvisi berdasarkan simulasi dan review. Keputusan pengguna pada bagian 2 tidak diubah tanpa dicatat sebagai revisi produk.

## 14. Referensi

Referensi berikut mendukung konteks kompetitor dan kemampuan/ketentuan sumber data; tidak membuktikan permintaan pasar LokasiQ. Ditinjau dalam percakapan pada 18 Oktober 2026.

- [GEO MAPID — MCDA untuk lokasi cabang](https://mapid.co.id/mapid-learning/non-spatial-practicioner/multi-criteria).
- [Bvarta — LOKASI Intelligence](https://bvarta.com/products-services/lokasi-intelligence/).
- [Telkomsel — SiteSense](https://www.telkomsel.com/enterprise/product-list-business-application-and-solution/sitesense).
- [Cityplan — portfolio dan store expansion](https://cityplan.id/portfolio/).
- [OpenStreetMap — copyright dan lisensi](https://www.openstreetmap.org/copyright).
- [Overpass API — dokumentasi dan kebijakan instance](https://wiki.openstreetmap.org/wiki/Overpass_API).
- [Nominatim — usage policy](https://operations.osmfoundation.org/policies/nominatim/).
- [Midtrans — Payment Link API](https://docs.midtrans.com/docs/payment-link-via-api), sebagai contoh kemampuan integrasi, bukan pemilihan vendor final.

## 15. Catatan versi

**v0.1 — 18 Oktober 2026:** draf pertama berdasarkan discovery pengguna. Fokus produk adalah jasa riset berbantuan web untuk pembuka coffee shop pertama, mencakup penemuan area, 2–3 properti terverifikasi, skor khusus pesanan, laporan, konsultasi, refund, dan pengganti terbatas. Harga, mitra, kesiapan sumber data, serta beberapa ketentuan pelaksanaan masih perlu ditutup.
