# LokasiQ — Satu Prompt Figma Make untuk 35 Halaman

> Untuk satu prompt Stitch yang langsung mencakup seluruh 35 halaman dengan identitas terbaru, gunakan [LokasiQ-Stitch-Master-Prompt.md](LokasiQ-Stitch-Master-Prompt.md). Versi TXT identik tersedia untuk sekali salin.


> Pembaruan 24 Oktober 2026: identitas terbaru adalah espresso–krem, Playfair Display/Poppins sesuai `design-system.md` v0.2 dan PRD revisi 0.6. Palet lime/Charoe dalam prompt historis di bawah telah digantikan. Paket desain Figma terbaru tersedia di `design/figma-lokasiq`; gunakan itu untuk review saat ini.


**Acuan:** PRD aktif revisi 0.5, design system v0.1, daftar halaman pengguna, dan dua skill terlampir. **Disusun:** 19 Oktober 2026. **Pemakaian:** tempel seluruh dokumen ini sebagai satu prompt di Figma Make. Seluruh instruksi per halaman di bawah merupakan bagian dari satu pekerjaan, bukan prompt lanjutan yang perlu dikirim satu per satu.

## 1. Tugas dan hasil yang diminta

Bangun satu prototype web LokasiQ yang dapat dinavigasikan, berisi **35 halaman utama: 8 publik/akses akun, 9 pelanggan, 12 admin, dan 6 mitra**. Lupa password dan reset password dihitung sebagai dua halaman. Tab, langkah wizard, drawer, modal, dan variasi loading/error bukan halaman tambahan.

Implementasikan antarmuka dan interaksi, bukan hanya sitemap, kumpulan screenshot, atau dokumen konsep. Seluruh halaman menggunakan design system yang sama dan data simulasi terhubung. Halaman pelanggan/admin/mitra harus berupa aplikasi operasional setelah login, dengan sidebar, form, tabel, peta, laporan, dan tindakan sesuai use case. Hero foto dan section pemasaran hanya berada pada halaman publik yang relevan.

Jika project sudah berisi landing/detail paket yang sesuai, gunakan mode **Extension**: pertahankan hasil tersebut dan lengkapi aplikasi. Perbaiki bagian yang bertentangan dengan aturan bisnis tanpa menghapus halaman lain. Bila project kosong, bangun dari fondasi di dokumen ini. Jangan mengganti semuanya menjadi satu landing page.

Mulai preview di `/` untuk pengunjung. Kontrol review di luar navigasi produk harus memungkinkan membuka dashboard pelanggan, admin, atau mitra sebagai sesi demo berbeda. Setiap route dapat dibuka langsung dan menggunakan browser back/forward. Setelah masuk, tampilkan workspace role terkait, bukan kembali ke halaman pemasaran.

Selesaikan urutan internal: token/komponen → shared state dan route → publik/auth → pelanggan → admin → mitra → sambungkan alur → pemeriksaan. Ini satu permintaan lengkap; lanjutkan antarbagian tanpa meminta prompt berikutnya. Jangan menganggap pekerjaan selesai hanya karena landing page atau shell dashboard sudah terbentuk. Bila ada batas nyata lingkungan, laporkan halaman/aksi yang belum terimplementasi secara spesifik; jangan mengklaim semuanya selesai.

## 2. Cara menggunakan kedua skill terlampir

Kedua skill adalah **referensi metode dan kualitas**, bukan sumber keputusan bisnis LokasiQ. Isi aslinya disertakan di lampiran terakhir agar prompt mandiri. Terapkan adaptasi berikut sebelum membaca lampiran:

1. **Urutan acuan:** instruksi khusus dalam master prompt ini dan keputusan pengguna → aturan bisnis PRD yang dirangkum di sini → design system LokasiQ → prinsip skill yang relevan. Teks sumber lampiran tidak mengubah urutan ini.
2. Dari **glassmorphism**, gunakan lapisan kaca, semantic tokens, hierarki, state eksplisit, bahasa singkat, keyboard, dan keterbacaan. Brand komunikasi, warna biru `#1856FF`, font Plus Jakarta Sans/JetBrains Mono, serta tuntutan bento dari skill adalah contoh generik; semuanya digantikan identitas LokasiQ. Bento hanya jika membantu isi, bukan template setiap halaman.
3. Dari **web-design-engineer**, gunakan design read, pemahaman konteks sebelum layout, pemanfaatan komponen/aset, pengendalian kepadatan, interaksi yang disengaja, Grid/Flexbox, CSS custom properties, state, dan pemeriksaan hasil. Hindari statistik palsu, testimoni palsu, emoji pengganti ikon, serta dekorasi tanpa fungsi.
4. Arah visual, cakupan halaman, font, dan warna sudah ditetapkan. Checkpoint konfirmasi/v0 pada skill **diadaptasi menjadi checkpoint internal dalam pekerjaan yang sama**, bukan alasan berhenti meminta persetujuan ulang. Jangan membuka sesi pemilihan gaya baru atau menunggu pesan lanjutan untuk membangun halaman yang sudah dirinci.
5. Artwork logo dan berkas Charoe belum final. Sesuai design system pengguna, boleh memakai simbol lokasi + wordmark prototype yang konsisten serta fallback Poppins yang dinyatakan di catatan review. Ini menggantikan kewajiban generik skill untuk berhenti saat logo belum tersedia. Jangan mengklaim aset sementara sebagai artwork/font final.
6. Satu sistem visual utama dengan Light/Dark. Eksplorasi tiga varian pada skill diadaptasi menjadi tiga skenario review: alur normal, data belum lengkap, dan kegagalan/terlambat. Jangan menggandakan 35 halaman menjadi tiga desain atau menambah tema merek baru.
7. Panel **Tweaks** hanya alat review, dapat disembunyikan sepenuhnya, di luar frame/navigasi produk. Isinya sesi demo, skenario, waktu simulasi, reset demo, dan preferensi tampilan. Tidak mengubah role akun asli atau memberi jalan pintas publik menuju kewenangan admin.
8. Gunakan runtime/build system yang disediakan Figma Make. Aturan React+Babel CDN, `window` exports, script tags tanpa module, atau larangan nama variabel yang khusus global inline tidak wajib pada project module/bundler. Pakai import/export normal dan dependensi yang tersedia; jangan memasang ulang stack hanya untuk meniru contoh skill. Hindari `scrollIntoView` yang mengganggu parent iframe; gunakan anchor dengan offset/scroll container yang sesuai.
9. File `references/...` milik paket skill tidak ikut dilampirkan. Semua keputusan yang dibutuhkan sudah dirangkum di sini; jangan mengaku membaca referensi yang tidak tersedia atau berhenti karena file tersebut tidak ada. Instruksi slides/video/CDN chart berlaku hanya jika relevan; proyek ini adalah aplikasi web.
10. QA dalam dokumen ini adalah kriteria implementasi dan skenario review. Klaim pemeriksaan browser hanya jika benar-benar dijalankan. Pisahkan hasil inspeksi kode, uji interaksi, dan pekerjaan yang belum dapat diverifikasi.

**Design read:** prototype layanan riset lokasi untuk entrepreneur pemula; bahasa visual editorial yang tenang pada publik dan antarmuka alat kerja pada workspace. Variasi visual 3/10, motion 2/10, kepadatan pelanggan 4/10, kepadatan admin/mitra 6/10, ketergantungan aset 4/10, konsistensi merek 9/10. Angka ini pedoman komposisi, bukan metrik produk. Publik menjelaskan nilai, pelanggan menuntun keputusan, admin mengelola operasi, mitra meninjau bukti. Rancang untuk jarak baca ponsel/laptop, bukan presentasi proyektor. Pastikan konten muat sebelum menambah card/grafik.

## 3. Konteks sistem LokasiQ

LokasiQ adalah layanan web berbayar bagi calon pemilik **coffee shop pertama** untuk menemukan area dan membandingkan **properti sewa di Jabodetabek**. Konsep takeaway dan dine-in dilayani dengan kriteria berbeda; **satu konsep per pesanan**. Satu pelanggan dapat memiliki beberapa pesanan aktif, dengan brief, pembayaran, laporan, percakapan, tenggat, dan hak layanan masing-masing.

Nilai layanan: menghemat waktu riset dan memberikan alasan perbandingan yang dapat ditelusuri, melalui data spasial, zona terkurasi, kurasi listing, verifikasi jarak jauh, dan peninjauan manusia. LokasiQ bukan sistem booking/sewa properti, marketplace agen, atau prediktor omzet.

Alur utama: akun → brief lengkap → tinjau paket/komponen/ketentuan → pembayaran terverifikasi → kandidat area disusun sistem → admin meninjau dan mengirim → pelanggan memilih area → admin mencari/verifikasi properti → mitra menerima tugas, meninjau data, menetapkan bobot dan menyusun analisis → mitra menerbitkan laporan → admin mengoordinasikan konsultasi → dukungan sesuai hak pesanan.

### 3.1 Aturan bisnis yang harus tetap benar

1. **Role:** tepat satu role per akun: customer, admin, partner. Registrasi publik hanya customer; admin mengundang mitra. Tidak ada role agen/staf keuangan pada MVP.
2. **Akses:** pelanggan hanya pesanan sendiri; mitra hanya tawaran terbatas miliknya atau konteks penugasan yang diterima dan masih aktif. Admin menangani seluruh operasi. Guard juga berlaku pada URL langsung, berkas, ekspor dan tindakan, bukan hanya menu yang disembunyikan. Prototype memperagakan batas ini; otorisasi server tetap pekerjaan produksi.
3. **Paket:** maksimal 3 properti **total per pesanan**, minimum 2 unit fisik berbeda yang terverifikasi dan memenuhi semua kriteria wajib; satu laporan dan konsultasi 30 menit. Properti ketiga tidak wajib jika dua kandidat sah sudah tersedia.
4. **Area:** zona komersial terkurasi dengan batas sendiri, dapat lintas kelurahan/kota. Sistem menyarankan, admin meninjau/mengirim, pelanggan memilih setelah pembayaran. Kandidat internal belum terlihat pelanggan. Maksimum 3 area adalah konfigurasi awal yang diusulkan, bukan keputusan final; bila dipakai pada demo beri catatan konfigurasi.
5. **Properti:** bedakan unit fisik dengan iklan/listing. Beberapa listing unit sama tidak dihitung sebagai beberapa properti. Katalog bersama boleh dipakai lintas pesanan, tetapi verifikasi harus baru dan spesifik per pesanan. Zona bertumpang tindih tidak menggandakan kandidat.
6. **Verifikasi:** listing aktif saja belum membuktikan tersedia. Status ditemukan, belum terkonfirmasi, tersedia terkonfirmasi, tidak tersedia, kedaluwarsa dibedakan; simpan sumber, metode, pihak yang menjawab, waktu, dan bukti. Verifikasi hanya jarak jauh, bukan kepastian legalitas/kondisi fisik.
7. **Kriteria wajib:** semua harus memiliki bukti lolos. Unknown bukan lolos atau nol. Sewa di atas budget tidak dapat dikompensasi skor tinggi. Budget sewa tahunan berbeda dari modal usaha dan harga jasa.
8. **Skor:** mitra menentukan indikator, arah, ambang/metode, bobot, dan alasan per pesanan; bobot total 100%, tidak negatif, metode sama untuk seluruh kandidat. Nilai hilang/tidak sebanding memblokir total/ranking. Radius 500 m/1 km adalah garis lurus, bukan rute atau waktu tempuh. Skor bukan persentase peluang sukses.
9. **Penerbit:** mitra dengan penugasan aktif menerbitkan langsung setelah semua validasi terpenuhi, tanpa persetujuan akhir admin. Admin mempersiapkan bukti dan memantau; tidak memiliki tombol terbit sebagai penerbit final. Perubahan input setelah review membuat review perlu diulang.
10. **Versi:** brief yang dibeli, harga/kebijakan, bukti, analisis, laporan, dan isi PDF memiliki snapshot/versi. Katalog baru tidak mengubah laporan lama. Web/PDF versi sama memuat snapshot sama. Kontak sumber dibagikan hanya jika diizinkan; bukti internal tidak otomatis masuk laporan.
11. **Percakapan:** thread pelanggan–admin terpisah dari internal admin–mitra, termasuk composer dan lampiran. Mitra tidak membaca thread pelanggan atau pembayaran paket; budget sewa tetap boleh terlihat sebagai kebutuhan analisis. Pencabutan penugasan mencabut akses operasional, bukan menghapus atribusi historis.
12. **SLA:** target laporan 2–3 hari kerja sejak pembayaran sah dan brief lengkap; pemilihan area termasuk di dalamnya, tanpa pause otomatis saat menunggu pelanggan/mitra. Konsultasi setelah laporan. Tampilkan tenggat konkret WIB dan tenggat awal. Usulan jam kerja 09–17, batas area 4/8 jam, batas respons tawaran, atau target pengganti belum janji final; jadikan konfigurasi demo, bukan klaim publik yang sudah tervalidasi.
13. **Mitra:** admin menawarkan, mitra menerima/menolak. Ditolak/kedaluwarsa memicu tawaran berurutan ke mitra tersedia berikutnya, satu tawaran pending/satu penugasan aktif per pesanan. Eskalasi admin bila habis. Tawaran lama tidak bisa merebut tugas; SLA tetap berjalan.
14. **Harga:** harga paket dan jasa mitra belum ditetapkan. Publik default `Belum ditetapkan`, bukan Rp0. Komponen pencarian/verifikasi, analisis/laporan, konsultasi harus terlihat sebelum pembayaran, jumlahnya sama dengan total, dan disalin ke pesanan. Checkout diblokir jika harga/komponen atau kapasitas/layanan belum siap.
15. **Pembayaran:** status menunggu/berhasil terverifikasi/gagal/kedaluwarsa terpisah dari pengerjaan. Redirect browser bukan bukti settlement. Callback ulang tidak menggandakan pesanan atau awal SLA. Kelebihan pembayaran masuk rekonsiliasi, tidak membuat layanan/SLA baru.
16. **Refund penuh:** bila minimum gagal dan perubahan brief tidak disetujui, layanan tidak dapat dipenuhi, atau pilihan area tidak masuk tepat waktu setelah tenggat/pengingat layak. Admin tidak memilihkan area sepihak. Jika laporan terlambat, pelanggan memilih refund penuh atau tenggat baru; belum memilih berarti belum ada perpanjangan otomatis.
17. **Refund proses:** sistem menghitung kelayakan/nominal, admin memeriksa/menyetujui, baru penyedia pembayaran memproses. Layak/disetujui bukan dana diterima. Nominal mengikuti snapshot pembelian, tidak melebihi dana diterima/alokasi komponen setelah refund sebelumnya. Hasil provider belum pasti ditahan untuk rekonsiliasi, bukan dikirim ulang sembarangan. Jangan mengarang waktu pencairan.
18. **Pembatalan sukarela:** sebelum pencarian properti benar-benar mulai, refund penuh. Sesudahnya, admin menghitung komponen belum dikerjakan dari log aktual dan rincian pembelian, tanpa backdate atau potongan/prorata rekaan. Hak refund kegagalan layanan tetap berlaku.
19. **Pengganti:** satu kali pencarian jika tersedia tersisa kurang dari 2 dalam 7 hari kalender sejak laporan pertama. Hak terpakai saat pencarian layak benar-benar dimulai, bukan klik pengajuan/penolakan. Kriteria tidak dilonggarkan tanpa persetujuan. Jika gagal kembali ke minimum 2, refund komponen pencarian. Koreksi/revisi tidak mereset jendela tujuh hari.
20. **Koreksi:** fakta atau ketidaksesuaian brief termasuk layanan dan tidak memakai hak pengganti. Perubahan preferensi/konsep/budget/area dibahas terpisah, dengan persetujuan ruang lingkup/biaya/tenggat sebelum kerja tambahan. Kegagalan pemenuhan yang ditemukan saat koreksi tidak boleh ditutupi publikasi sukses.
21. **Konsultasi:** admin mengatur berdasarkan kesepakatan pelanggan–mitra. Usulan/slot dipilih belum terkonfirmasi; 30 menit, tautan privat, ringkasan. Sesi selesai memerlukan bukti pelaksanaan, bukan sekadar waktu berlalu.
22. **Kuota konsultasi:** satu reschedule biasa dengan pemberitahuan minimal 24 jam, terpakai setelah jadwal pengganti dikonfirmasi. Terpisah satu pengecualian gratis pelanggan terlambat/no-show. Mitra batal/no-show memberi pilihan jadwal baru gratis atau refund konsultasi tanpa mengurangi kuota pelanggan. Ketidakhadiran pelanggan berulang setelah kuota habis masih perlu kebijakan; jangan mengarang penalti.
23. **Status terpisah:** pengerjaan, pembayaran/refund, tawaran, laporan, konsultasi, dukungan punya status masing-masing. Laporan terbit tidak berarti konsultasi selesai; refund konsultasi tidak menghapus laporan. Penutupan administratif tidak menghapus hak dukungan aktif.
24. **Batas:** survei fisik, legalitas/kepemilikan, perizinan, negosiasi/transaksi sewa, prediksi laba, pengunjung real-time, dan konsultasi tanpa batas berada di luar MVP. Data tidak lengkap harus dijelaskan, bukan dikarang sebagai rekomendasi aktual.

## 4. Design system LokasiQ yang harus dipakai

### 4.1 Identitas dan typography

Gaya classy: tenang, presisi, ruang teratur, aksen lime hemat, garis tipis, material kaca lembut. Logo horizontal: simbol pin sederhana satu warna + wordmark `LokasiQ`, gap 8 px, simbol sekitar 28 px. Pada terang charcoal, pada gelap wordmark putih hangat dengan simbol lime/putih. Clear space minimal setengah lebar simbol. Tidak ada glow/gradient/distorsi logo. Simbol dekoratif tidak dibaca dua kali screen reader.

Font headline **Charoe Typeface dari Heritage Type**, Regular 400/Medium 500. Font UI/body **Poppins** 400/500/600. Charoe bukan Charoe Grown; glyph unicase/kerning perlu diperiksa dengan berkas asli. Belum ada berkas font/artwork final; pakai aset asli jika tersedia, atau fallback Poppins yang dicatat pada review. Jangan membuat URL `@font-face` palsu atau memakai faux bold. Logo prototype belum artwork produksi.

| Fungsi | Font/bobot | Desktop | Mobile |
| --- | --- | --- | --- |
| Judul halaman | Charoe 500 | 32/40 px | 28/36 px |
| Judul section | Charoe 400 | 24/32 px | 24/32 px |
| Judul panel/card | Poppins 600 | 18/28 px | 18/28 px |
| Isi | Poppins 400 | 16/24 px | 16/24 px |
| Isi ringkas/tabel | Poppins 400 | 14/22 px | 14/22 px |
| Label/nav/button | Poppins 500 | 14/20 px | 14/20 px |
| Caption | Poppins 400 | 12/18 px | 12/18 px |
| Metric tugas | Poppins 600 | 28/36 px | 24/32 px |

Satu H1 per halaman, heading semantik berurutan, paragraf sekitar 60–75 karakter. Angka/uang/waktu memakai Poppins; sejajarkan kolom. Format contoh `Rp120.000.000 / tahun`, `40 m²`, `30 menit`, `19 Okt 2026, 14.00 WIB`. Tabular numerals hanya jika font mendukung. Nilai belum diketahui `Belum tersedia`, harga belum final `Belum ditetapkan`.

### 4.2 Warna dan tema

Primitive merek: lime `#C6F35B`, charcoal `#18211D`, warm white `#F7F8F2`. Gunakan semantic tokens berikut, bukan mengganti warna satu per satu per halaman.

| Token | Light | Dark |
| --- | --- | --- |
| bg.canvas | #F7F8F2 | #101612 |
| bg.surface | #FFFFFF | #18211D |
| bg.subtle | #F0F2EA | #202B24 |
| bg.raised | #FFFFFF | #243128 |
| bg.hover | #EEF1E8 | #29382E |
| bg.selected | #EDF7D9 | #2C3B20 |
| text.primary | #18211D | #F7F8F2 |
| text.secondary | #4F5E55 | #C0CBC1 |
| text.muted | #5B6A60 | #9CAC9F |
| text.link | #426619 | #C6F35B |
| border.subtle | #DDE3DA | #35443B |
| border.control | #7B897E | #819487 |
| action.primary.bg | #C6F35B | #C6F35B |
| action.primary.hover | #B6E346 | #B6E346 |
| action.primary.pressed | #A6D330 | #A6D330 |
| action.primary.fg | #18211D | #18211D |
| action.danger.bg | #B42318 | #FFB4A8 |
| action.danger.hover | #941B12 | #FFA596 |
| action.danger.pressed | #7D180F | #F78F7E |
| action.danger.fg | #FFFFFF | #3C211D |
| focus.ring | #426619 | #C6F35B |
| sidebar.bg | #18211D | #18211D |
| sidebar.fg | #F7F8F2 | #F7F8F2 |
| sidebar.muted | #B2BFB5 | #B2BFB5 |
| sidebar.hover | #26372B | #26372B |
| sidebar.active.bg | #C6F35B | #C6F35B |
| sidebar.active.fg | #18211D | #18211D |

| Status | Light fg / bg | Dark fg / bg |
| --- | --- | --- |
| Success | #166534 / #EAF5EC | #9DE0B1 / #193426 |
| Warning | #854D0E / #FFF4D8 | #F6D588 / #392D16 |
| Danger | #B42318 / #FDECE9 | #FFB4A8 / #3C211D |
| Info | #1D4ED8 / #EDF2FF | #AFCAFF / #1C2C46 |
| Neutral | #4F5E55 / #EEF1EC | #C0CBC1 / #29352D |

Lime menandakan aksi/pilihan, bukan selalu keberhasilan. Status menyertakan teks/ikon. `border.control` untuk input; divider subtle tidak cukup sebagai batas kontrol. Pilihan tema `Terang`, `Gelap`, `Ikuti perangkat`; kunjungan pertama mengikuti perangkat, pilihan eksplisit disimpan, tema diterapkan sebelum paint. Pergantian tema tidak mereset form, pilihan peta, tab, fokus, atau dialog. Print/PDF selalu terang dan solid.

### 4.3 Komponen, layout dan material

- **Ikon:** Lucide outline, stroke 2 px; 20 px default, 16 inline, 24 section. Icon button memiliki accessible name, focus, dan hit area 44 × 44 px. Avatar boleh inisial; tidak ada emoji pengganti ikon.
- **Button:** primary lime/charcoal, secondary surface + border.control, ghost/link untuk aksi ringan, danger untuk tindakan pembatalan/pencabutan yang perlu penekanan. Normal tinggi 44 px, large 48 px; small 36 visual hanya desktop dengan hit area 44. Radius 10 px. Satu primary dominan per area tugas. Default/hover/focus/pressed/loading/disabled sesuai relevansi; loading menjaga lebar dan mencegah submit ganda, alasan blokir dekat tombol.
- **Form:** label di atas → kontrol → hint/satuan → error. Input tinggi 44 px, font 16, padding 12, radius 10; gap field 20–24. Validasi setelah blur/submit, bukan error sejak terbuka. Pertahankan isian saat gagal; summary error menaut ke field. Read-only berbeda dari disabled. Password dapat diperlihatkan, paste/password manager tetap bekerja. Wajib/preferensi jelas; toggle bukan persetujuan keuangan. Lampiran menyebut audience, proses, retry, dan batas dari konfigurasi, bukan angka rekaan.
- **Shell:** sidebar desktop 240 px dan topbar minimal 64 px. Di bawah 1024 px sidebar menjadi drawer dengan focus management; tidak ada bottom nav tambahan sebagai default. Navbar publik berbeda dari topbar workspace. Breadcrumb, nama objek, status, tenggat, dan next action membantu orientasi. Menu sesuai route di bawah; tab/drawer tidak menambah menu utama.
- **Tabel:** Poppins 14/22, row nyaman minimal 56 px/padat 48, padding sel 16. Search/filter/sort/pagination nyata, angka rata kanan dan satuan jelas. Mobile card/list atau scroll lokal dengan petunjuk; halaman tidak melebar. Loading/empty/error/no-filter-results dibedakan. Perbandingan: indikator pada baris, 2–3 kandidat pada kolom, missing bukan nol.
- **Peta:** zona terkurasi dibedakan dari batas administratif; pin bernomor sinkron kartu; selected tidak hanya warna. Legenda, sumber dan atribusi tetap terlihat bila memakai provider. Radius garis lurus 500 m/1 km. Map error tidak menghilangkan daftar alternatif. Jangan menggelapkan tile dengan filter yang merusak label. Peta boleh ilustratif berlabel bila data/provider belum tersedia.
- **Feedback:** inline error/alert untuk hal yang perlu tindakan; toast singkat bukan satu-satunya bukti. Modal terfokus sekitar 480–640 px, isi solid dan scroll, focus trap/Escape aman/fokus kembali. Drawer detail 480–640 desktop, panel penuh mobile. Konfirmasi refund memuat nominal/dasar; konfirmasi terbit memuat validasi/versi. Klik backdrop tidak membuang perubahan tanpa peringatan.
- **Spacing/radius:** grid 4 px, ritme utama 8; padding 16 mobile/24 tablet/32 desktop, gap 16–24. Radius detail 6, control 10, card 12, overlay 16, pill untuk badge. Form sekitar max 720 px, baca 760, laporan dapat lebih lebar. Jangan fixed height yang memotong teks.
- **Glassmorphism:** terlihat pada navbar/hero publik, topbar, header ringkasan melayang, dan kontrol peta. White 92% Light atau charcoal 92% Dark, blur 12 px, border tipis, shadow kecil. Konten form, harga, tabel, laporan dan PDF solid. Gunakan backdrop terkendali dan overlay foto; cek komposit. Tanpa dukungan blur gunakan surface solid. Tidak ada neon/glow/shader atau foto besar di workspace.
- **Elevation/motion:** card opsional `0 2px 8px rgba(24,33,29,.04)`; overlay Light `0 12px 32px rgba(24,33,29,.12)`, Dark hitam .32 + border. Hover/focus 120 ms, dialog 180 ms ease-out; reduced motion mematikan transform/shimmer tak perlu. Layer konten → sticky table → shell → popover → backdrop → dialog → menu dialog → toast, tanpa z-index acak.
- **Aksesibilitas:** target teks normal 4.5:1, besar 3:1, kontrol penting 3:1; keyboard, label, live status terukur, focus terlihat. Komposit kaca/foto perlu pemeriksaan sendiri. Uji perbesaran dan lebar 360/390/768/1440. Jangan mengklaim seluruh aksesibilitas lulus hanya karena token solid sudah dihitung.
- **Copy:** Bahasa Indonesia jelas, sopan, kata kerja spesifik. `Verifikasi jarak jauh`, `Skor kesesuaian`, `Menunggu persetujuan admin` tepat makna. Jangan mengganti status gateway dengan pesan keberhasilan palsu. Debug/ID database dan kontrol review tidak memenuhi UI produk.

## 5. Arsitektur prototype dan data bersama

Gunakan satu source of truth/state store terpusat dengan mock service untuk akun/sesi, brief/versi, pesanan, area, properti/listing/verifikasi, penawaran/assignment, analisis/criteria, laporan/versi, pembayaran/refund, konsultasi, support, percakapan/berkas, dan audit. Ini mengikuti domain ERD 37 tabel PRD tanpa perlu membuat backend/database pada tahap UI. React/module yang dipakai Make adalah media prototype; stack produksi tetap Laravel/PHP, Livewire/Blade, Filament, PostgreSQL/PostGIS dan Leaflet. Tidak perlu migrasi atau layanan eksternal nyata untuk menjalankan demo.

Mutasi harus memperbarui halaman terkait: area yang dikirim admin muncul di pesanan pelanggan; pilihan pelanggan terlihat admin/mitra; tawaran yang diterima muncul sebagai assignment; laporan yang diterbitkan mitra muncul pada pelanggan; usulan konsultasi terlihat admin/mitra; refund disetujui masih berbeda dari hasil provider. Tidak ada copy data per halaman yang saling berbeda, toast tanpa mutasi, atau tombol utama tanpa aksi.

Simpan nominal IDR sebagai bilangan bulat dan timestamp sebagai ISO/UTC, lalu tampilkan waktu dalam WIB. Bedakan hari kerja menurut kalender konfigurasi, tujuh hari kalender dukungan, dan batas pemberitahuan 24 jam. Gunakan satu jam simulasi bersama untuk eligibility/deadline di semua role; jangan menghitung ulang awal SLA atau jendela dukungan setiap kali halaman dibuka.

Route auth memvalidasi role dan pemilik/assignment. URL terlarang memperlihatkan state akses ditolak dalam shell yang sesuai tanpa membocorkan data. Jangan hanya menyembunyikan tombol. Demo guards bukan pengganti keamanan server produksi. Pesan, evidence dan berkas harus tetap terikat ke order dan kanal yang sama. Simpan preferensi/draf simulasi lokal seperlunya, bukan password/token pembayaran/rahasia. Tandai bahwa penyimpanan dan autentikasi masih simulasi.

### 5.1 Fixture dan skenario review

- Sesi fiktif: Nadia Putri (customer), Admin LokasiQ (admin), Dimas Pratama (partner), serta satu customer dan satu partner lain untuk menguji akses/penugasan. Email `pelanggan@example.test`, `admin@example.test`, `mitra@example.test`; detail akses demo berada di panduan/Tweaks, bukan role dropdown pada login produk.
- `LQ-0261 — Kopi Sudut`: takeaway, pembayaran sah, area masih perlu dipilih. `LQ-0254 — Ruang Kopi`: dine-in, laporan terbit, konsultasi belum terkonfirmasi. `LQ-0264 — Kopi Jalan`: takeaway, pembayaran pending. Tambahkan draf dan kasus kegagalan melalui selector skenario, bukan mengganti tiga ID ini diam-diam.
- Semua nama unit/zona, koordinat, sewa, skor, bukti, kontak, tanggal dan sumber ilustratif diberi label **Data contoh — bukan rekomendasi aktual**. Kontak memakai placeholder tanpa data pribadi nyata. Jangan membuat testimoni, statistik pasar, mitra berpengalaman yang diklaim sudah direkrut, atau hasil verifikasi nyata.
- Katalog publik default tidak memiliki harga. Untuk review checkout/refund, sediakan **opsi eksplisit Harga simulasi** di Tweaks: contoh pencarian Rp450.000, analisis/laporan Rp300.000, konsultasi Rp150.000, total Rp900.000. Seluruh konteks yang menampilkan harga tersebut menyebut **Nominal simulasi — bukan harga resmi**. Opsi ini bukan perubahan harga bisnis. Pesanan paid contoh mempunyai snapshot simulasi historis; harga katalog baru tidak mengubahnya. Tidak ada pembayaran nyata.
- Seed dua unit yang lolos, satu unit gagal budget, dan dua listing dari satu unit yang sama untuk memperagakan deduplikasi. Contoh budget sewa Rp150.000.000/tahun; unit A Rp120.000.000/tahun/40 m², unit B Rp138.000.000/tahun/55 m², unit C Rp162.000.000/tahun gagal budget. Seluruhnya fiktif. Kriteria wajib lain harus memiliki bukti contoh sebelum unit dianggap lolos.
- Skor contoh dihitung dari nilai normalisasi ilustratif dan bobot yang terlihat, bukan angka random. Boleh memakai 40/35/25 dan formula jumlah bobot × nilai/100 dengan arah/normalisasi ditulis; jika satu nilai wajib penilaian hilang, jangan tampilkan total/ranking. Fixture bukan metode bisnis tervalidasi.
- Tweaks dapat membekukan/menggeser waktu WIB, menjalankan event provider/expiry/pengingat simulasi, memicu map/network error, dan reset data dengan konfirmasi. Jangan menunggu jam/hari sungguhan untuk mereview hak layanan. Label seluruh event simulasi; kontrol tidak masuk sidebar produk atau hasil print.

## 6. Prompt per halaman — publik dan akses akun (8)

### PUB-01 — Landing page

**Route:** `/`. **Konteks:** pengunjung; pintu masuk ke UC-P01/P02/P03.

- **Tujuan:** menjelaskan layanan dan mengarahkan ke akun sebelum brief. Navbar: logo, Cara kerja `/#cara-kerja`, Contoh hasil `/#contoh-hasil`, Paket `/paket`, FAQ `/#faq`, tema, Masuk `/masuk`, Mulai riset `/daftar`.
- **Komposisi:** hero foto coffee shop urban dengan overlay, headline Charoe **Temukan lokasi untuk langkah usaha pertamamu**, deskripsi konsep/anggaran/Jabodetabek, CTA **Mulai riset lokasi**, sekunder ke contoh. Panel kaca memuat peta dan perbandingan ilustratif berlabel. Mobile panel mengikuti flow, tidak menimpa teks.
- **Section:** cara kerja empat langkah (brief/paket → area ditinjau/dipilih setelah bayar → verifikasi/analisis → laporan/konsultasi), contoh laporan bertab ringkasan/perbandingan, cakupan Jabodetabek dan takeaway/dine-in, satu ringkasan paket, batas verifikasi/survei, FAQ, CTA penutup/footer legal.
- **Aksi/state:** anchor dengan offset navbar, accordion, tab preview, menu mobile, tema berfungsi. FAQ menjawab target 2–3 hari, survei sendiri, pengganti bersyarat dan skor bukan jaminan. Harga default belum ditetapkan; tidak ada testimoni/jumlah pelanggan palsu. Foto gagal memakai placeholder jujur dengan layout tetap.

### PUB-02 — Detail paket

**Route:** `/paket`. **Konteks:** pengunjung/customer; UC-P03.

- **Tujuan:** memahami isi, biaya, waktu dan ketentuan sebelum membeli. Breadcrumb **Beranda / Detail paket**, judul **Pahami pilihan lokasi sebelum membuka coffee shop**. Dua kolom desktop: isi + ringkasan sticky; satu kolom mobile dengan ringkasan dekat atas.
- **Isi:** satu paket, maksimal tiga properti total/minimum dua lolos, area rekomendasi, verifikasi jarak jauh, analisis transparan, web/PDF, konsultasi 30 menit, koreksi dan dukungan bersyarat. Tab takeaway/dine-in hanya mengubah penjelasan, bukan membuat brief. Batas layanan dan tugas survei pelanggan jelas.
- **Harga:** tiga komponen + total, default `Belum ditetapkan`; tanpa Rp0/diskon/tier. Nominal simulasi hanya dari mode review berlabel. Jelaskan nilai pembelian menjadi acuan refund; sewa properti terpisah. Target laporan 2–3 hari dari pembayaran sah + brief lengkap, area termasuk, konsultasi kemudian. Timeline sebelum/sesudah bayar dibedakan.
- **Ketentuan:** ringkasan minimum/refund penuh, keterlambatan, pembatalan, tujuh hari/satu pengganti, koreksi, kuota konsultasi, persetujuan admin/provider; tautan `/ketentuan`. Tidak ada checkbox checkout pada halaman publik.
- **Aksi/state:** guest **Buat akun & siapkan kebutuhan** ke daftar dengan konteks paket; customer ke brief; admin/mitra kembali dashboard sendiri. Skeleton/error/retry/kapasitas tidak siap. Membuat akun tetap boleh; checkout yang belum siap diblokir dengan alasan.

### PUB-03 — Daftar akun pelanggan

**Route:** `/daftar`. **UC:** UC-P01.

- **Tujuan:** membuat akun customer sebelum brief. AuthLayout solid, logo, judul **Mulai rencana coffee shop pertamamu**, nama/email/password/konfirmasi. Kontrol tampil/sembunyi, bantuan aturan password yang benar-benar divalidasi, checkbox ketentuan tidak prechecked, tautan privasi, link masuk.
- **Aksi:** submit membuat akun mock customer dan masuk ke dashboard atau brief sesuai konteks internal yang aman. Pertahankan konteks paket dan isian nonrahasia saat kegagalan. Tautan legal tidak menghilangkan form. Tidak ada pemilih role atau pendaftaran mitra publik.
- **State:** kosong/default, field invalid setelah interaksi, password mismatch, persetujuan belum diberikan, submitting, kegagalan koneksi/pendaftaran dan berhasil. Pesan error dapat ditindaklanjuti tanpa membocorkan data akun lain. Password manager/paste berfungsi; tidak menyimpan password plaintext. Kebijakan panjang password memakai konfigurasi demo yang dijelaskan, bukan keputusan bisnis baru.

### PUB-04 — Login

**Route:** `/masuk`. **UC:** UC-P01 dan akses admin/mitra.

- **Komposisi:** AuthLayout ringkas, judul **Masuk ke LokasiQ**, email/password, tampil/sembunyi, **Masuk**, lupa password, daftar pelanggan. Tanpa foto hero/marketing atau dropdown role. Role ditentukan akun mock setelah validasi, bukan input form.
- **Aksi:** customer ke `/pelanggan` atau brief sendiri dari returnTo allowlist; admin ke `/admin`; partner ke `/mitra`. Semua dashboard lengkap ada dalam scope, sehingga tidak berakhir pada placeholder handoff. ReturnTo lintas role ditolak. Logout menghapus sesi/akses, bukan data pesanan.
- **State:** validasi, loading, kredensial salah **Email atau kata sandi belum sesuai. Coba lagi.**, jaringan gagal, sesi habis, berhasil. Kontrol sesi contoh hanya di Tweaks di luar UI produk. Tidak ada toast sukses sebelum adapter benar-benar memberi hasil.

### PUB-05 — Lupa password

**Route:** `/lupa-password`. **UC:** UC-P01.

- Form email berlabel, judul **Pulihkan akses akun**, deskripsi ringkas, **Kirim tautan pemulihan**, kembali masuk. Kirim ulang disediakan dengan state aktual; tidak ada cooldown angka yang tidak diterapkan.
- Validasi format, loading, error jaringan/retry, dan state permintaan diterima: **Jika email ini terdaftar, tautan pemulihan akan dikirim. Periksa kotak masuk dan folder spam.** Pesan sama untuk akun ada/tidak ada.
- Pengiriman email hanya simulasi; tautan token contoh tersedia melalui alat review, bukan klaim email nyata terkirim. Tetap dapat kembali ke login atau mengubah alamat.

### PUB-06 — Reset password

**Route:** `/reset-password?token=:token`. **UC:** UC-P01.

- Judul **Buat kata sandi baru**, password/konfirmasi, toggle visibility, kriteria yang cocok validasi, tombol simpan. Token contoh memvalidasi lewat adapter mock; jangan menaruh password di URL/log.
- State token memuat, valid, invalid/kedaluwarsa dengan aksi meminta tautan baru; mismatch/aturan tidak terpenuhi, submitting, gagal/retry, sukses. Password reset berhasil mengarahkan **Masuk**, tanpa membuat role berubah. Token terpakai tidak bisa dipakai ulang dalam simulasi. Tidak menandai sesi login berhasil hanya karena reset selesai.

### PUB-07 — Ketentuan layanan dan refund

**Route:** `/ketentuan`. **UC:** UC-P03/P07/P08/P09.

- LegalLayout dengan judul, status **Draf untuk pratinjau**, versi, ringkasan, TOC anchor sticky desktop/expandable mobile, baca nyaman max sekitar 760 px. Gunakan isi aturan 3.1 tanpa mengarang pasal hukum atau janji operasional baru.
- Section: layanan/cakupan; akun dan brief; komponen/pembayaran; target/titik mulai SLA; pilihan area; minimum pemenuhan; pembatalan sukarela; kegagalan/keterlambatan dan pilihan pelanggan; proses refund; satu pengganti/tujuh hari; koreksi vs perubahan scope; konsultasi, reschedule dan pengecualian; batas hasil/verifikasi.
- Jelaskan persetujuan admin bukan dana masuk, refund komponen memakai nilai checkout, kuota konsultasi terpisah dan penyebab mitra tidak mengurangi hak pelanggan. Jam operasi/no-show berulang/retensi yang belum final tetap penanda draf, bukan aturan yang dianggap disepakati. Anchor dari checkout membuka section terkait tanpa mengubah persetujuan. Tidak ada checkbox menerima otomatis saat membaca.

### PUB-08 — Kebijakan privasi

**Route:** `/privasi`. **UC:** UC-P01 dan akses data lintas role.

- LegalLayout yang sama, label draf, TOC dan ringkasan. Uraikan kategori data akun, kebutuhan usaha, pesanan/referensi pembayaran, percakapan, laporan, konsultasi, support dan berkas; tujuan pemakaian serta pembatasan akses.
- Jelaskan pelanggan hanya miliknya, mitra konteks tugas seperlunya, kanal internal terpisah, kontak listing dibagikan bila diizinkan. Bahas preferensi tema/penyimpanan demo dengan jujur; jangan mengklaim cookies/tracker yang tidak digunakan.
- Identitas badan usaha, kontak resmi, vendor final, masa retensi, dan prosedur permintaan data yang belum ditetapkan diberi penanda **Perlu dilengkapi sebelum publikasi**. Tidak ada alamat/email rekaan, sertifikasi atau klaim kepatuhan yang belum diverifikasi. Link kembali dan akses dari form mempertahankan state form.

## 7. Prompt per halaman — pelanggan (9)

Sidebar pelanggan: Dashboard, Pesanan saya, Buat kebutuhan, Profil. Laporan/konsultasi/bantuan dibuka dalam konteks pesanan, bukan membuat menu duplikat atau halaman tambahan. Topbar menampilkan breadcrumb, tema, profil, dan notifikasi relevan yang membuka objek sendiri.

### CUS-01 — Dashboard pelanggan

**Route:** `/pelanggan`. **UC:** UC-P02/P04/P05/P07.

- **Tujuan:** memahami tindakan berikutnya. Tampilkan nama, ringkasan pesanan aktif yang dihitung dari store, draf, panel **Perlu tindakan**, tenggat WIB, dan konsultasi terdekat. Contoh `LQ-0261` perlu pilih area, `LQ-0264` pembayaran pending, `LQ-0254` koordinasi konsultasi.
- **Aksi:** buat rencana, lanjutkan draf, buka detail pesanan, pilih area, lihat laporan hanya jika sudah terbit. Setiap card menuju order tepat. Jangan memakai grafik pendapatan atau statistik usaha yang tidak ada datanya.
- **State:** pelanggan baru empty dengan CTA brief; data memuat/error/retry; laporan belum tersedia tidak bisa dibuka. Pesanan berbeda tidak berbagi brief/kuota. Ada penanda demo yang ringkas, bukan panel debugging besar.

### CUS-02 — Pesanan saya

**Route:** `/pelanggan/pesanan`. **UC:** UC-P02/P03/P05/P06/P07/P08/P09.

- Tabel/list ID, nama rencana, konsep, kota/cakupan, tahap pengerjaan, tenggat, dan next action. Status pembayaran/laporan/konsultasi tidak dilebur menjadi satu `Selesai`. Draf terlihat sebagai jenis/kelompok yang jelas.
- Search nama/ID, filter konsep/tahap/tindakan, sort tenggat, reset filter dan pagination benar-benar bekerja. Klik membuka detail milik sendiri; **Buat kebutuhan** membuka wizard. Laporan/konsultasi dari aksi baris menuju route order terkait.
- Empty pertama berbeda dari hasil filter kosong. Mobile prioritas nama/status/aksi, tidak memadatkan seluruh kolom. Akses order orang lain ditolak, termasuk deep link dari daftar lama.

### CUS-03 — Buat/edit brief

**Route:** `/pelanggan/brief/baru` dan `/pelanggan/brief/:briefId/edit`, satu komponen halaman. **UC:** UC-P02.

- Wizard: (1) nama rencana + satu konsep takeaway/dine-in; (2) target pelanggan + kota Jabodetabek, boleh lintas kota; (3) budget sewa/tahun, luas/kebutuhan ruang; (4) fasilitas/kebutuhan wajib vs preferensi; (5) review. Pengguna belum perlu tahu zona spesifik.
- Unit, periode harga, wajib/opsional jelas. Batas geografis dan angka valid; budget sewa tidak diminta sebagai harga jasa/total modal. Back/edit step mempertahankan input. **Simpan draf**, autosave jika benar-benar ada, lanjutkan, tinjau paket/checkout setelah lengkap.
- Draf hanya milik akun. Brief sudah dibayar read-only dengan **Ajukan perubahan** ke bantuan order, bukan menimpa snapshot. State saving/saved/error dengan retry/waktu nyata; invalid step memandu field. Perubahan belum tersimpan diberi peringatan saat meninggalkan. Tidak ada error merah sejak awal form kosong.

### CUS-04 — Checkout

**Route:** `/pelanggan/checkout/:briefId`. **UC:** UC-P03.

- Ringkasan brief/konsep/cakupan dengan link edit sebelum bayar; isi paket, minimum dua/maksimum tiga total, tiga komponen + total, target/titik mulai SLA, ketentuan refund/pengganti/konsultasi yang dapat dibuka. Checkbox persetujuan pembelian eksplisit dan tidak prechecked.
- Default harga belum tersedia memblokir **Lanjutkan pembayaran** dengan alasan; kapasitas/partner/sumber/konfigurasi layanan yang belum siap juga memblokir. Tidak memperbolehkan membeli dengan total null atau Rp0 sebagai pengganti unknown. Mode harga simulasi eksplisit membuka alur demo, dengan label nominal bukan harga resmi.
- Pada submit sah, buat satu order/payment attempt dan snapshot brief/harga/kebijakan; klik berulang tidak menggandakan. Arah ke status pembayaran, bukan langsung area/laporan. Memulai SLA hanya ketika pembayaran benar-benar terverifikasi. State pricing/capacity changed meminta review ulang sebelum menerima, bukan mengganti total diam-diam.

### CUS-05 — Status pembayaran

**Route:** `/pelanggan/pesanan/:orderId/pembayaran`. **UC:** UC-P03.

- Tampilkan ID order, total/komponen snapshot, metode/instruksi dari mock adapter, referensi, status dan aksi yang sesuai. State pending, menunggu verifikasi, berhasil terverifikasi, gagal, kedaluwarsa, jaringan bermasalah; metode/provider tidak diklaim final bila belum dipilih.
- Pending memberi cek status; gagal/expired dapat mencoba melalui attempt yang valid tanpa membuat layanan baru. Redirect kembali hanya cek status. Tombol simulasi settlement/webhook berada di Tweaks, bukan tombol pelanggan **Saya sudah bayar** yang langsung mengubah menjadi lunas.
- Setelah event verified, awal SLA ditetapkan sekali, order masuk menyiapkan area, **Lihat pesanan** membuka workspace yang sama. Event berulang tidak menggandakan. Refund tampil sebagai objek/status terpisah. Pembayaran sukses tambahan memberi rekonsiliasi, bukan order/SLA baru. Tidak ada pembayaran nyata.

### CUS-06 — Detail pesanan

**Route:** `/pelanggan/pesanan/:orderId`, tab melalui query/fragment. **UC:** UC-P04/P05/P06/P07/P08/P09.

- Header ID/nama/konsep, tahap, tenggat awal/berlaku WIB, next action dan status objek terpisah. Tab **Ringkasan, Kebutuhan, Pilihan area, Percakapan, Laporan, Konsultasi, Bantuan & refund**. Bukan tujuh halaman baru.
- Ringkasan timeline nyata; kebutuhan snapshot + ajukan perubahan. Area hanya yang dikirim admin, peta/list sinkron, alasan/sumber/keterbatasan, checkbox, jumlah pilihan sesuai konfigurasi demo, konfirmasi eksplisit. Area yang belum dikirim tidak muncul. Tidak memilih otomatis saat deadline lewat; tampilkan kasus refund.
- Percakapan hanya customer–admin, timestamp, lampiran, sending/failed/retry tanpa duplikasi. Laporan hanya versi terbit menuju reader; konsultasi menuju detail. Bantuan berisi jenis koreksi, perubahan scope, pembatalan, pengganti, refund dan riwayat masing-masing.
- Form bantuan menyebut fakta/brief/bukti, harga snapshot, alasan, hak/sisa kuota dan tenggat. Saat terlambat pelanggan memilih **Refund penuh** atau **Setujui tenggat baru** dengan tanggal eksplisit; belum memilih tidak mengubah deadline. Pengganti dihitung menurut jendela awal/sisa kandidat dan upaya, bukan klik. Perubahan konsep/budget/area tidak otomatis disetujui atau gratis. Status admin/provider belum selesai tetap terbaca; koreksi tidak menghabiskan pengganti.
- State loading/empty rekomendasi/map gagal/area belum dipilih/permintaan invalid/koneksi gagal/akses ditolak/versi berubah. Semua aksi terkait order yang sama; tidak membuka draf/internal mitra.

### CUS-07 — Laporan dan perbandingan properti

**Route:** `/pelanggan/pesanan/:orderId/laporan/:version`. **UC:** UC-P06/P09.

- Reader laporan terbit: versi/tanggal/alasan revisi, brief/kriteria wajib, ringkasan rekomendasi/tradeoff, peta dua–tiga unit, harga sewa dengan periode sama, luas/fasilitas, waktu/metode verifikasi, indikator/bobot/rumus/nilai, sumber/asumsi, keterbatasan dan checklist survei. Kandidat gagal berada di internal, bukan disajikan sebagai pemenuhan sah.
- Perbandingan, rincian kandidat/score, daftar alternatif peta, riwayat versi, **Unduh PDF**, ajukan koreksi, konsultasi, dan bantuan pengganti. Kontak hanya yang boleh dibagikan atau link sumber; tidak mengekspor evidence internal.
- Versi lama tetap dapat dibuka, dengan penanda ada versi terbaru; katalog berubah tidak menulis ulang. PDF/print memakai snapshot versi aktif yang dibaca dan surface solid. Jika PDF belum berhasil dibuat, tampilkan retry/preview cetak, jangan sukses palsu atau download kosong. Map gagal tidak menghilangkan tabel. Laporan belum terbit/URL order orang lain ditolak; missing data tidak dijadikan nol.

### CUS-08 — Detail konsultasi

**Route:** `/pelanggan/pesanan/:orderId/konsultasi`. **UC:** UC-P07/P08.

- Referensi laporan, mitra, durasi 30 menit, status, waktu WIB, usulan waktu, persetujuan pelanggan dan koordinasi admin, tautan sesi hanya jika relevan, ringkasan setelah pelaksanaan. Slot diusulkan tidak langsung confirmed.
- **Usulkan waktu**, konfirmasi usulan, minta reschedule, lapor kendala/no-show melalui form beralasan. Panel hak memisahkan reschedule biasa satu kali/minimal 24 jam dan pengecualian terlambat/no-show satu kali. Pemakaian kuota hanya pada jadwal baru confirmed.
- Jika penyebab mitra, berikan pilihan jadwal baru gratis atau refund komponen konsultasi tanpa mengurangi hak pelanggan. Status refund mengikuti proses; tidak menghapus laporan. State menunggu koordinasi/diusulkan/confirmed/reschedule/perlu tindak lanjut/selesai/komponen direfund. Kalender lewat tidak menandai sesi selesai otomatis. Aksi tidak berlaku memberi alasan, bukan penalti yang belum ditetapkan.

### CUS-09 — Profil dan pengaturan akun

**Route:** `/pelanggan/profil`. **UC:** UC-P01.

- Tab profil, keamanan, tampilan. Nama/email dan data kontak hanya sesuai kebutuhan nyata; perubahan email/sandi memakai validasi dan mock service yang jelas. Role customer read-only, tanpa upgrade role atau preferensi usaha global yang menimpa brief berbeda.
- Tema Light/Dark/Ikuti perangkat, tersimpan; tidak menghilangkan draf/filter. Logout kembali publik dan menutup data privat. State submitting/saved/error, invalid/password mismatch, sesi habis. Tidak ada tombol penghapusan akun dengan konsekuensi/retensi yang belum ditetapkan; privasi memberi status draf prosedurnya.

## 8. Prompt per halaman — admin (12)

Sidebar admin: Dashboard, Pesanan, Area, Properti, Mitra, Paket, Pembayaran & refund, Konsultasi, Permintaan layanan, Pengaturan operasional, Profil. Workspace order dibuka dari daftar/tugas, bukan menu per order. Notifikasi hanya objek relevan.

### ADM-01 — Dashboard operasional

**Route:** `/admin`. **UC:** UC-A02/A03/A04/A05/A07/A08/A09.

- Ringkasan antrean/tenggat: brief paid perlu area, pelanggan perlu diingatkan, properti perlu verifikasi, mitra menolak/tidak tersedia, laporan berisiko terlambat, refund perlu persetujuan, konsultasi perlu koordinasi, support terbuka. Angka dihitung store; tidak ada grafik pendapatan proyeksi atau metrik dekoratif.
- Filter prioritas/tenggat/jenis tugas, daftar aksi menuju workspace/tab tepat. Tampilkan kapasitas dan eskalasi dengan konteks, bukan mengubah SLA. Dapat membuka tugas dan menandai langkah yang benar-benar dikerjakan; status selesai bukan klik kosmetik. Empty/no-result/network error terpisah.

### ADM-02 — Manajemen pesanan

**Route:** `/admin/pesanan`. **UC:** UC-A02.

- Tabel ID/pelanggan/nama/konsep/cakupan, pembayaran, pengerjaan, laporan, mitra aktif, tenggat dan kendala. Search/filter/sort/pagination nyata; indikator terlambat disertai tanggal asli.
- Buka workspace sesuai next action, bukan edit status serampangan dari dropdown. Detail pelanggan secukupnya; batalkan/perubahan/refund menuju proses tervalidasi. Draf/pending belum dianggap kerja paid. State kosong/filter kosong/loading/error; pergantian filter tidak memindahkan context order. Tanggal baru tidak menutupi keterlambatan awal.

### ADM-03 — Workspace pesanan

**Route:** `/admin/pesanan/:orderId`. **UC:** UC-A02/A03/A04/A05/A06/A09.

- Header objek dan tenggat, tab **Ringkasan, Brief, Area, Properti & verifikasi, Penugasan, Analisis & laporan, Percakapan pelanggan, Catatan internal, Aktivitas**. Akses pembayaran/support/konsultasi melalui tautan objek yang sama.
- Area: sistem memberi kandidat internal, admin melihat geometri/alasan/sumber/keterbatasan, memperbaiki lalu **Kirim rekomendasi**; customer baru melihat sesudahnya. Pilihan customer read-only; admin mengusulkan perubahan, bukan memilih sepihak. Pencarian dimulai melalui aksi eksplisit saat kerja aktual, dicatat sekali tanpa backdate.
- Properti: cari katalog/tambah listing, deduplikasi unit, verifikasi khusus order dengan sumber/harga/periode/luas/fasilitas/kriteria wajib/metode/pihak/waktu/bukti/izin kontak. Listing aktif tidak auto-confirm. Kandidat riset boleh lebih dari tiga, shortlist laporan hanya dua–tiga sah. **Serahkan untuk review** jika bukti siap; kekurangan ditindaklanjuti dari mitra.
- Penugasan: pilih mitra sesuai ketersediaan, tawarkan, lihat expired/declined/auto-next/escalation, cabut dengan alasan, tawarkan ulang yang tetap perlu diterima. Satu assignment aktif. Analisis/laporan read-only untuk monitoring; admin tidak menerbitkan final.
- Dua percakapan memiliki audience/composer/lampiran terpisah, konfirmasi saat berganti kanal dengan draft. Aktivitas mencatat pelaku/waktu/versi; brief/biaya/deadline berubah hanya setelah persetujuan. State map gagal, evidence kurang, konflik versi, mitra belum menerima, minimum gagal sampai tenggat, kegagalan kirim, assignment dicabut. Data baru membatalkan review lama tanpa mengubah laporan terbit.

### ADM-04 — Katalog area

**Route:** `/admin/area`. **UC:** UC-A01/A03.

- Tabel + peta zona, nama, kota/cakupan, sumber, kelengkapan indikator, versi, status dukungan data. Search/filter dan detail/editor dalam drawer/panel halaman yang sama.
- Tambah/edit zona komersial dengan batas polygon/multipolygon ilustratif, deskripsi, sumber/waktu/asumsi, indikator dan catatan cakupan. Zona tidak harus sama dengan kelurahan. Peta/list alternatif tersedia; editor geometri boleh sederhana dengan fixture berlabel, tidak berpura-pura geocoding nyata.
- Simpan versi baru dan preview perubahan; tidak mengubah snapshot rekomendasi/laporan lama. Indikator belum tersedia tidak disebut nol pesaing. Arsip/nonaktif untuk rekomendasi baru tidak menghapus riwayat. Validasi sumber/batas dan missing data jelas, tanpa menawarkan cakupan lengkap semua Jabodetabek.

### ADM-05 — Katalog properti

**Route:** `/admin/properti`. **UC:** UC-A01/A05.

- Daftar unit fisik dengan nama/alamat/koordinat dan kepastiannya, luas, rentang informasi sewa/satuan, listing sumber, dan waktu pembaruan. Detail/editor berupa drawer, bukan halaman tambahan wajib.
- Satu unit boleh banyak listing: URL/sumber/agen, harga/periode, kontak internal/izin berbagi, bukti. Fitur tandai/cocokkan duplikat memperlihatkan konsekuensi, jangan menggabungkan unit berbeda di gedung sama. Hubungan zona boleh overlap tanpa menduplikasi unit.
- **Gunakan pada pesanan** membuat kandidat yang perlu verifikasi ulang per order, bukan lolos otomatis dari katalog. Riwayat order lain tidak dibuka ke customer/mitra yang tidak berhak. Perubahan katalog baru tidak memutasi laporan lama. State data tidak pasti/duplicate warning/map gagal/simpan gagal/arsip dengan riwayat dipertahankan.

### ADM-06 — Manajemen mitra

**Route:** `/admin/mitra`. **UC:** UC-A01/A04.

- Daftar partner, kompetensi takeaway/dine-in, status akun, menerima tawaran, ketersediaan/kapasitas, tugas aktif, riwayat tawaran. Search/filter, detail dan undangan di drawer.
- **Undang mitra** membuat akun/invite mock role partner, state pending/diterima/expired/kirim ulang. Penerimaan undangan melalui komponen onboarding token dalam konteks undangan ini, bukan registrasi publik mitra atau halaman utama ke-36. Boleh diperagakan lewat tautan demo yang aman.
- Penawaran tugas tetap melalui order dan wajib diterima; memilih mitra di daftar bukan assignment otomatis. Menonaktifkan/cabut akses meminta alasan dan menampilkan tugas terdampak untuk ditangani. Riwayat penulis tetap tersimpan. Jangan mengarang rating, sertifikasi, biaya mitra atau jumlah partner nyata.

### ADM-07 — Manajemen paket

**Route:** `/admin/paket`. **UC:** UC-A01.

- Satu paket awal dengan tiga komponen harga, deskripsi, hasil/minimum/maksimum, versi ketentuan, status draft/siap sesuai prasyarat. Form harga memvalidasi nilai, total, dan data belum ditetapkan; null tidak dipaksa nol.
- Preview publik/checkout; mode awal harga belum final. Simpan perubahan katalog sebagai versi untuk pembelian baru. Kebijakan pesanan lama tetap snapshot. Jangan menambah tier/langganan atau mengubah hak refund yang sudah disepakati melalui input bebas.
- Siap dijual bergantung harga/komponen lengkap, kapasitas, mitra/sumber/operasional siap. Checklist readiness jujur, bukan tombol mengklaim verifikasi vendor otomatis. State invalid total, belum siap, konflik perubahan, berhasil/gagal simpan. Nominal demo tetap berlabel dan tidak dijadikan harga resmi.

### ADM-08 — Pembayaran dan refund

**Route:** `/admin/pembayaran-refund`. **UC:** UC-A02/A07.

- Tab pembayaran, refund, rekonsiliasi; filter/order search; detail drawer menampilkan payment events, snapshot komponen, dana diterima, refund sukses/pending/reservasi dan sisa alokasi. Bukti bayar bukan manual settlement tanpa adapter.
- Refund: alasan/jenis, bukti dan eligibility, komponen/nominal otomatis, tahap kerja, perhitungan, pelanggan/keputusan, **Setujui refund** dengan konfirmasi. Alasan penolakan harus berbukti, tidak mengurangi hak secara sewenang-wenang. Setelah approve, provider pending/requested/success/failure/unknown dipisahkan; retry/rekonsiliasi sesuai status, bukan kirim ulang membabi buta.
- Simulasikan partial lalu full dan dua request komponen bersamaan: maksimum refund tetap <= dana/alokasi tersisa. Hasil provider belum pasti tidak melepaskan reservasi. Callback ulang idempotent. Catatan persetujuan dan pengiriman terlihat pelanggan dalam bentuk sesuai haknya; detail internal/provider sensitif tidak bocor. Provider belum dipilih berarti mock, tidak mengarang estimasi uang masuk.

### ADM-09 — Manajemen konsultasi

**Route:** `/admin/konsultasi`. **UC:** UC-A08.

- Kalender dan list berisi order, laporan, partner, usulan pelanggan/mitra, status kesepakatan, waktu WIB, durasi, serta tindakan. Detail koordinasi berupa drawer/panel, bukan halaman baru wajib.
- Pilih/usulkan waktu, catat konfirmasi kedua pihak lalu **Konfirmasi jadwal**; cek bentrok kapasitas. Tautan sesi/metadata tersimpan privat. Reschedule menyebut penyebab, notice, jenis kuota dan persetujuan jadwal baru sebelum kuota dipakai.
- Catat sesi terlaksana/ringkasan, customer no-show atau partner cancel/no-show; jalankan pilihan jadwal/refund yang sesuai tanpa menghabiskan kuota salah. Kasus berulang yang belum ada kebijakan diberi tindak lanjut, bukan penalti otomatis. Event waktu lewat tidak langsung completed. State pihak belum sepakat, slot konflik, gagal simpan, kuota sudah terpakai dan refund pending.

### ADM-10 — Permintaan layanan

**Route:** `/admin/permintaan-layanan`. **UC:** UC-A07/A09.

- Antrean koreksi, perubahan scope, pembatalan, pengganti, refund/deadline choice; filter status/jenis/deadline, detail bukti/brief/snapshot/percakapan terkait dan activity. Tindakan membuka workspace tab yang relevan tanpa kehilangan context.
- Koreksi: admin memeriksa/perbaiki bukti, mitra review/publikasi versi. Scope: proposal perubahan, biaya/tenggat bila ada, persetujuan customer sebelum menerapkan. Pembatalan: periksa actual work log dan rincian sebelum keputusan refund. Kegagalan/late: simpan pilihan eksplisit customer, tidak memutuskan tenggat atas namanya.
- Pengganti: cek tujuh hari dari laporan pertama, tersedia <2, satu upaya belum dipakai, kriteria awal; **Mulai pencarian pengganti** memakai hak sekali saat sah. Pengajuan ditolak tidak memakai hak. Bila gagal memulihkan dua, usulkan refund komponen pencarian. Bila koreksi mengungkap kegagalan, jalankan penyelesaian bukan laporan pemenuhan palsu. Semua keputusan beralasan dan memperbarui status customer.

### ADM-11 — Pengaturan operasional

**Route:** `/admin/pengaturan-operasional`. **UC:** UC-A01/A02/A04.

- Kelompok kapasitas order/mitra, kalender kerja/libur/WIB, konfigurasi tahapan/pengingat, batas respons tawaran/urutan eligible, parameter batas area demo, readiness penyedia/data. Beri label konfigurasi yang masih usulan.
- Validasi angka dan durasi masuk akal, preview dampak ke order baru, simpan versi dan audit. Jangan menerapkan kalender/tenggat baru secara retroaktif atau mengubah hak paket lama tanpa persetujuan. Kondisi kapasitas penuh memblokir checkout baru, tidak menghapus order aktif.
- Tombol simulasi expiry/scheduler berada di Tweaks, bukan seolah layanan produksi selalu hidup. Tidak menampilkan token API/rahasia provider. State belum dikonfigurasi, invalid, konflik, saved/error. Ini pengaturan sistem, bukan halaman pemasaran biaya hosting.

### ADM-12 — Profil dan keamanan akun admin

**Route:** `/admin/profil`. **UC:** akses admin pemilik.

- Data profil, keamanan, tema, logout memakai komponen akun yang sama. Role admin read-only; tidak menyediakan manajemen banyak owner/staf atau pemilih role.
- Validasi/update mock jujur, state saving/error/success, fokus dan password manager baik. Tema sama dengan aplikasi, logout menghapus sesi akses. Pengaturan operasional tetap di halaman sebelumnya, bukan dicampur dengan profil. Tidak mengarang fitur 2FA/vendor autentikasi yang belum dipilih sebagai sudah aktif.

## 9. Prompt per halaman — mitra (6)

Sidebar mitra: Dashboard, Tawaran, Pesanan ditugaskan, Konsultasi, Profil & ketersediaan. Workspace analisis dibuka dari tugas, bukan daftar order seluruh pelanggan. Tidak ada menu pembayaran/refund, katalog edit, atau thread customer–admin.

### PAR-01 — Dashboard mitra

**Route:** `/mitra`. **UC:** UC-M01/M02/M03/M04/M06.

- Ringkasan tawaran sendiri, assignment aktif, bukti yang perlu direview, revisi, tenggat dan konsultasi terdekat. Angka berasal dari store dan akses partner yang login. Pisahkan tawaran belum diterima dari pekerjaan aktif.
- CTA **Tinjau tawaran**, **Lanjutkan analisis**, **Tinjau perbaikan**, **Konfirmasi jadwal** menuju objek benar. Tidak ada statistik penghasilan/pembayaran paket. Empty state mitra baru tidak menyatakan semua pekerjaan seluruh sistem kosong. Loading/error dan akses dicabut diperagakan.

### PAR-02 — Tawaran penugasan

**Route:** `/mitra/tawaran`. **UC:** UC-M01.

- List/tabel tawaran milik partner; drawer preview terbatas hanya konsep, cakupan, ringkasan tugas dan tenggat yang diperlukan. Sebelum terima tidak membuka brief penuh, identitas customer yang tak perlu, listing internal, chat atau pembayaran.
- **Terima tugas** dan **Tolak** dengan konfirmasi; adapter memeriksa belum expired, kapasitas, satu assignment/order. Terima sah mengaktifkan assignment dan akses workspace; tolak/expired menawarkan ke partner eligible berikutnya dan terlihat admin tanpa pause SLA.
- State pending/accepted/declined/expired, capacity berubah, tawaran sudah diambil, network failed; double click tidak assignment ganda. Tawaran lama tidak dapat diaktifkan ulang. Hanya daftar tawaran sendiri, bukan marketplace tugas terbuka.

### PAR-03 — Pesanan ditugaskan

**Route:** `/mitra/penugasan`. **UC:** UC-M02/M03/M04/M05/M06.

- Daftar penugasan diterima dengan ID/nama rencana secukupnya, konsep, cakupan, kelengkapan data, status analisis, deadline dan next action. Search/filter aktif/revisi/konsultasi; prioritas tenggat.
- Klik membuka workspace assignment. Draf sebelum siap review ditandai menunggu data, bukan publikasi tersedia. Penugasan dicabut tidak lagi membuka data operasional; histori penulis dipertahankan di audit admin/laporan sesuai aturan. State kosong/filter kosong/network error dan pencabutan saat sedang membuka ditangani tanpa bocor data.

### PAR-04 — Workspace analisis

**Route:** `/mitra/penugasan/:assignmentId`. **UC:** UC-M02/M03/M04/M05.

- Header order, konsep, deadline dan assignment; tab **Brief, Data & verifikasi, Kriteria & bobot, Analisis, Pratinjau laporan, Catatan internal, Riwayat versi**. Budget sewa boleh dibaca, pembayaran paket dan thread pelanggan tidak terlihat.
- Data: unit/candidate, sumber/status/waktu/evidence khusus order, hard filters dan nilai unknown. **Minta perbaikan** mengirim catatan internal terstruktur ke admin; partner tidak menyamar sebagai verifikator listing. Kriteria: indikator, arah, metode/ambang, alasan, radius utama, bobot per order. Total live 100%, nilai negatif/tidak sebanding ditolak; satu metode untuk semua kandidat.
- Analisis: tampilkan input, nilai normalisasi, perhitungan transparan, hard-pass terpisah score dan tradeoff. Missing wajib tidak menghasilkan ranking. Data baru/weights berubah menandai review stale. Pratinjau laporan sesuai snapshot customer dan menyaring kontak/lampiran internal.
- **Terbitkan laporan** tersedia hanya assignment aktif diterima, data/review terbaru, 2–3 unit berbeda lolos dengan konfirmasi order sendiri, bobot sah dan nilai sebanding. Modal memuat versi, kandidat, hasil validasi, konsekuensi. Terbit membuat versi immutable/PDF job mock dan notifikasi customer, tanpa approval admin tambahan. Double submit tidak menggandakan.
- Koreksi/pengganti memakai analisis versi baru dengan alasan, tidak menimpa versi lama atau mereset dukungan. Jika minimum gagal, simpan review/kendala dan eskalasi; jangan menerbitkan sebagai fulfilled. Pencabutan tugas langsung menghapus izin aksi/baca operasional, meski UI lama masih terbuka.

### PAR-05 — Konsultasi mitra

**Route:** `/mitra/konsultasi`. **UC:** UC-M06.

- Kalender/list hanya assignment yang relevan, referensi laporan, usulan/jadwal WIB, durasi 30 menit dan status. Detail pada drawer berisi kesepakatan, tautan privat, konteks laporan, ringkasan pelaksanaan.
- Konfirmasi ketersediaan/usulan melalui koordinasi admin, beri alternatif waktu, lapor pembatalan dengan alasan, isi ringkasan sesi yang benar-benar berlangsung. Partner tidak menetapkan jadwal final sepihak atau approve refund.
- Partner cancel/no-show memicu pilihan customer dan task admin, kuota customer tetap utuh. Tidak ada akses chat customer–admin; komunikasi kerja di internal. State belum confirmed/conflict/scheduled/completed/cancelled/error, tanpa auto-complete berdasarkan waktu saja.

### PAR-06 — Profil dan ketersediaan mitra

**Route:** `/mitra/profil`. **UC:** UC-M06 dan kesiapan UC-M01.

- Tab profil profesional/kompetensi, ketersediaan, keamanan, tampilan. Konsep keahlian dan kapasitas sesuai pengaturan admin; bedakan informasi profil dengan kewenangan mengubah limit. Toggle menerima tawaran hanya preferensi on/off yang dapat dibalik.
- Atur waktu tersedia/timezone WIB dan konflik; perubahan memengaruhi eligibilitas tawaran baru, tidak otomatis membatalkan tugas/jadwal confirmed. Tugas berjalan tetap perlu koordinasi admin. Status akun/role read-only dan tidak mengklaim sertifikasi yang tidak ada.
- Tema dan logout sama komponen akun. State validation/saving/saved/error, jadwal overlap, capacity locked oleh admin. Data ketersediaan diperbarui ke daftar mitra/penawaran tanpa membuka pembayaran pelanggan.

## 10. State bersama dan aturan penyelesaian desain

Setiap halaman memiliki default, loading, empty/no results, error/retry, akses ditolak/sesi habis sesuai konteks; setiap komponen memiliki hover/focus/active/disabled/selected/submitting yang relevan. State bukan layar generik sama untuk semua: empty order memberi buat kebutuhan, empty filter memberi reset, map gagal memberi list, refund unknown memberi tindak lanjut. Pesan error mempertahankan data aman dan menjelaskan langkah berikutnya.

Dialog/daya ubah berisiko (refund, cabut tugas, terbit, ganti brief/deadline, mulai pengganti) menampilkan objek, alasan, konsekuensi, dan tombol spesifik. Simpan audit actor/time/versi. Mutasi lintas-order, stale input, duplikasi callback, expiry, dan double click dicegah pada mock service sehingga bisa direview secara nyata, tanpa mengklaim transaksi database produksi.

Gunakan **satu component library**: Logo, PublicHeader/Footer, AuthLayout, LegalLayout, AppShell/Sidebar/Topbar, Breadcrumb, Button, FormField/TextInput/PasswordInput/Select/Checkbox/Radio/DateTime, ThemeControl, Tabs, Stepper, StatusBadge, DataTable, AreaCard, PropertyCard, MapPanel, PriceBreakdown, Timeline, ConversationThread, Attachment, Alert, Dialog/Drawer, Empty/Error/Skeleton. Komponen membaca token tema; Light/Dark bukan dua implementasi yang menyimpang.

## 11. Pemetaan 24 use case ke halaman

| Use case PRD | Halaman yang melayani |
| --- | --- |
| UC-P01 Akun/profil | PUB-03–06, CUS-09 |
| UC-P02 Brief/draf | CUS-01–03 |
| UC-P03 Paket/pembayaran | PUB-02/07, CUS-04/05 |
| UC-P04 Pilih area | CUS-06; persiapan ADM-03/04 |
| UC-P05 Klarifikasi/progres | CUS-01/02/06; ADM-03 |
| UC-P06 Laporan/koreksi | CUS-06/07; ADM-10; PAR-04 |
| UC-P07 Konsultasi | CUS-08; ADM-09; PAR-05 |
| UC-P08 Batal/refund/tenggat | CUS-06/08; ADM-08/10 |
| UC-P09 Pengganti | CUS-06/07; ADM-03/10; PAR-04 |
| UC-A01 Katalog/paket/kapasitas/akun mitra | ADM-04–07/11 |
| UC-A02 Pesanan/SLA | ADM-01–03/08/11 |
| UC-A03 Review/kirim area | ADM-03/04 |
| UC-A04 Penawaran/reassign | ADM-03/06/11; PAR-02 |
| UC-A05 Riset/verifikasi | ADM-03/05 |
| UC-A06 Dua percakapan | ADM-03 |
| UC-A07 Refund/pembatalan | ADM-08/10 |
| UC-A08 Koordinasi konsultasi | ADM-09 |
| UC-A09 Koreksi/pengganti | ADM-03/10 |
| UC-M01 Terima/tolak | PAR-01/02 |
| UC-M02 Review/perbaikan | PAR-03/04 |
| UC-M03 Bobot/analisis | PAR-04 |
| UC-M04 Publikasi | PAR-04 |
| UC-M05 Revisi/pengganti | PAR-04 |
| UC-M06 Ketersediaan/konsultasi/ringkasan | PAR-05/06 |

## 12. Alur review yang harus dapat dicoba

1. **Publik dan akun:** landing → detail paket → daftar customer → brief → simpan draf → logout/login → draf sama. Lupa → tautan demo → reset valid/expired → masuk. Registrasi tidak dapat menjadi admin/partner.
2. **Pembelian:** harga belum final/kapasitas penuh memblokir. Aktifkan nominal simulasi secara eksplisit → checkout dengan persetujuan → pending → event verified dua kali → satu order dan awal SLA. Paid order punya snapshot harga/kebijakan yang tidak berubah ketika katalog diedit.
3. **Area dan riset:** admin meninjau/kirim → customer baru bisa baca/pilih → admin melihat pilihan → mulai pencarian aktual → unit/listing dedup dan verifikasi per order. Data order lain atau hanya listing aktif tidak memenuhi minimum.
4. **Mitra:** tawaran ditolak/expired → otomatis ke partner berikutnya → terima → satu assignment aktif; offer lama/dua accept tidak mengambil alih. Tidak ada partner tersisa memberi eskalasi tanpa pause SLA. Cabut assignment menghentikan akses lama tanpa menghapus penulis historis.
5. **Publikasi:** partner minta perbaikan → admin memperbaiki → bobot invalid/missing/hard-fail memblokir → dua properti sah dan total 100% → partner terbit → customer membaca web/PDF versi sama tanpa approval akhir admin. Perubahan input membutuhkan review ulang.
6. **Koreksi dan pengganti:** koreksi fakta → admin bukti → partner versi baru, old snapshot tetap. Tidak memakai kuota pengganti atau mengulang tujuh hari. Ketersediaan turun <2 dalam jendela → ajukan → admin mulai upaya sekali → hasil/review; gagal memicu refund komponen dari harga checkout.
7. **Refund/late/cancel:** area tidak dipilih/minimum gagal/full cancellation sebelum riset/late customer pilih refund atau deadline baru → eligibility → persetujuan admin → provider pending/fail/unknown/success; tanpa uang masuk palsu atau total refund berlebih. Cancellation setelah mulai memakai log actual, bukan edit waktu mundur.
8. **Konsultasi:** customer/partner usul → admin koordinasi/confirmed → reschedule tepat 24 jam memakai kuota saat confirmed → late exception terpisah → partner cancel tidak mengurangi hak → pilihan sesi baru/refund. Laporan tetap ada ketika konsultasi direfund.
9. **Batas akses:** customer lain membuka report/file, partner membuka thread customer/payment, revoked partner membuka evidence, mutasi referensi lintas-order, semuanya ditolak tanpa kebocoran. Peta gagal tetap ada list/tabel. Tema/device/zoom tidak merusak state/form.

## 13. Pemeriksaan dan laporan hasil

- Hitung **PUB 8 + CUS 9 + ADM 12 + PAR 6 = 35** halaman; modal/tab bukan tambahan. Pastikan tiap halaman memiliki isi sesuai brief, bukan judul placeholder. Semua tujuan internal ada, termasuk detail order/laporan/konsultasi dan route auth.
- Cocokkan 24 UC pada tabel dan 42 skenario PRD pada lampiran QA. Peragakan happy path serta kegagalan penting dengan state nyata. Backend-only guarantees dijelaskan sebagai kontrak produksi dan perilaku mock yang disimulasikan, bukan klaim keamanan/transaksi server sudah diuji.
- Periksa Light/Dark, fallback tanpa blur, panjang teks, loading/error, viewport 360/390/768/1440, keyboard/focus, modal, dan tabel mobile sesuai kemampuan lingkungan. Catat pemeriksaan yang benar-benar dijalankan beserta kekurangan; jangan menyatakan lulus tanpa bukti.
- Hindari halaman admin/mitra berisi slogan, hero foto besar, pricing marketing, atau dekorasi pendapatan. Fokus tugas, bukti, status dan next action; publik tetap menarik dan menampilkan preview produk yang relevan.
- Jaga tidak ada warna/font baru dari default skill. Semantic tokens, Charoe/Poppins, logo sementara yang konsisten, radius, spacing dan glass terarah berlaku di semua halaman. Jangan mengklaim font final termuat bila fallback.
- Setelah membangun, berikan ringkasan **halaman/route yang benar-benar tersedia, aksi yang dapat dicoba, simulasi/konfigurasi yang belum final, aset pending, pemeriksaan yang dilakukan, dan keterbatasan aktual**. Catatan review berada di luar UI produksi. Hasil akhir adalah aplikasi prototype yang dapat diklik; tidak perlu menerbitkan, memproses uang, mengirim email atau memigrasikan Laravel.

## 14. Lampiran QA dari PRD

Daftar berikut adalah acceptance criteria sumber untuk desain dan simulasi. Kehadirannya dalam prompt bukan bukti implementasi atau pengujian sudah lulus. Bagian database/provider/otorisasi produksi tetap perlu implementasi terpisah. Gunakan ID untuk melaporkan cakupan, bukan sebagai teks pada UI pelanggan.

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

## 15. Lampiran skill sumber — referensi lengkap

Kedua blok berikut mempertahankan isi file yang dilampirkan pengguna. Ini **materi sumber**, dengan adaptasi dan batas penerapan eksplisit pada bagian 2. Warna/font generik, checkpoint, referensi yang tidak disertakan, dan petunjuk khusus medium lain di dalamnya tidak menggantikan konteks LokasiQ atau mengubah pekerjaan satu prompt menjadi percakapan bertahap.

### 15.1 Sumber: SKILL.md

SHA-256 sumber: `aa8057f8e81f8dafa63ef80e5dc4870b4b74229c552a4958623da5bf25fb7b76`. Isi berikut dipertahankan lengkap; gunakan dengan adaptasi bagian 2.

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

### 15.2 Sumber: SKILL (1).md

SHA-256 sumber: `00633aa430281e9921c35bb181ab233879d2a21e999d605fc330258a54e26df1`. Isi berikut dipertahankan lengkap; gunakan dengan adaptasi bagian 2.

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


## 16. Penegasan akhir tugas

Terapkan adaptasi bagian 2 pada semua sumber lampiran. Bangun satu aplikasi prototype LokasiQ dengan 35 halaman dan alur role yang terhubung, memakai design system bagian 4 serta aturan bisnis bagian 3. Kerjakan seluruh cakupan yang sudah dijelaskan tanpa menunggu prompt halaman berikutnya. Pertahankan ketidakpastian sebagai label/konfigurasi yang jujur, bukan data/claim bisnis palsu. Laporkan hasil aktual dan bagian yang masih terbatas.
