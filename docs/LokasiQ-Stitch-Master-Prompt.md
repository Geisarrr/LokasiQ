Buat satu proyek desain web LokasiQ yang lengkap dalam satu canvas Stitch: 35 halaman utama yang dijelaskan di bawah, meliputi publik/akses akun, pelanggan, admin, dan mitra. Ini satu brief utuh untuk langsung menghasilkan seluruh desain, bukan permintaan membuat daftar rencana atau menulis prompt lanjutan. Kerjakan berurutan dalam proyek yang sama sampai seluruh halaman selesai. Tampilkan setiap halaman sebagai desain tersendiri dengan nama ID dan judul yang jelas. Hubungkan alur melalui prototype/navigation jika didukung lingkungan Stitch.

# 1. Tujuan produk dan bentuk hasil

LokasiQ membantu calon pemilik coffee shop pertama menemukan area dan membandingkan properti sewa di Jabodetabek. Pengguna menyusun kebutuhan, membeli layanan, memilih area yang direkomendasikan, menerima perbandingan 2–3 properti terverifikasi jarak jauh beserta laporan, lalu berkonsultasi 30 menit bersama mitra.

Hasil yang diminta adalah desain UI high fidelity untuk layanan web yang bisa ditinjau dan dikembangkan. Bahasa antarmuka: Bahasa Indonesia. Bangun isi halaman sebenarnya: form, tabel, pilihan area, detail properti, laporan, percakapan, jadwal, serta tindakan sesuai role. Detail data contoh dan aturan bisnis sudah diberikan; gunakan untuk mengisi desain dengan kepadatan yang masuk akal.

Jumlah halaman utama: 8 publik/akses akun + 9 pelanggan + 12 admin + 6 mitra = 35. Langkah wizard, tab, modal, drawer, tema dan variasi status merupakan state dari halaman induk, bukan pengganti halaman utama yang belum dibuat. Selain 35 halaman utama, wujudkan layar lanjutan pada 32 jalur alternatif ALT-01–ALT-32 dan audit seluruh 42 AC di bagian 9A–9B; setiap jalur dapat memerlukan beberapa frame lintas role.

Bila proyek sudah berisi desain dari ZIP LokasiQ espresso–krem, lanjutkan proyek tersebut: gunakan identitasnya, rapikan konsistensi, lalu lengkapi semua halaman. Dokumen ini memuat seluruh konteks yang diperlukan meskipun lampiran lain tidak tersedia.

# 2. Identitas visual yang dikunci

Arah visual: espresso–krem, editorial yang hangat, tenang, presisi dan berkelas. Judul menggunakan Playfair Display; seluruh teks isi, angka, label, navigasi, tabel dan tombol menggunakan Poppins. Gunakan keluarga font asli dan bobot yang sesuai.

Warna merek:
- Espresso utama #231815: identitas, sidebar, teks kuat dan primary action tema terang.
- Espresso card #36241C: lapisan panel gelap.
- Warm cocoa #4A3528: kedalaman panel dan pressed state.
- Karamel #A67C52: aksen hemat untuk indikator terpilih dan skor; bukan warna universal untuk semua ikon.
- Beige #DFD7CB: bidang sekunder, divider, chip dan primary action tema gelap.
- Krem #F7F4EF: kanvas terang.
- Putih #FFFFFF: form, tabel, card dan laporan terang.

Token semantik Light / Dark:
- Canvas: #F7F4EF / #19120F.
- Surface: #FFFFFF / #231815.
- Subtle: #F1EBE3 / #36241C.
- Raised: #FFFFFF / #4A3528.
- Hover: #EFE7DB / #49362B.
- Selected: #F3E5D6 / #5A412D, selalu disertai penanda pilihan.
- Teks utama: #231815 / #F7F4EF.
- Teks sekunder: #665449 / #DFD7CB.
- Metadata: #715E52 / #C5B3A6.
- Link/focus: #795332 / #DFD7CB.
- Border dekoratif: #DFD7CB / #634C3E.
- Border kontrol: #8F7B6C / #A68F7A.
- Primary: #231815 dengan teks #FFFFFF pada terang; #DFD7CB dengan teks #231815 pada gelap.
- Primary hover: #36241C / #EFE7DB. Pressed: #4A3528 / #CDBEAD.
- Sidebar pada kedua tema: #231815; teks #F7F4EF; metadata #C5B3A6; active #DFD7CB dengan teks #231815.

Status Light teks/latar, lalu Dark teks/latar:
- Sukses: #2D5A3F/#EAF1EB; #A9D7B6/#203B2A.
- Peringatan: #885014/#FFF1DA; #F1C98A/#49341E.
- Gagal/destruktif: #8C2D2B/#FAECE8; #F3B0AA/#4B2623.
- Informasi/proses normal: #3A5A6D/#EBF1F4; #B7D3E1/#243741.
- Netral: #665449/#F1EBE3; #DFD7CB/#49362B.

Target kontras teks normal 4.5:1, teks besar dan kontrol penting 3:1. Teks kecil pada karamel menggunakan espresso; teks kecil karamel di atas putih dan teks putih kecil di atas karamel tidak menjadi pola default. Beri label pada status sehingga tidak bergantung warna saja.

Tipografi dan komponen:
- Judul workspace: Playfair Display 600, 32/40 desktop dan 28/36 mobile.
- Judul section: Playfair Display 600, 24/32.
- Judul publik: Playfair Display 600/700, sekitar 56–64 px desktop dan 36–40 px mobile, maksimal dua baris.
- Isi publik 16–18 px; isi workspace/tabel 14–16 px; caption 12 px; label form Poppins 14 Medium.
- Ikon outline konsisten seperti Lucide, 20 px default, tanpa emoji pengganti ikon.
- Input minimal 44 px; form akun dapat 52 px. Label di atas, hint/satuan di bawah, error dekat field. Pilihan konsep berupa radio; pilihan beberapa area berupa checkbox.
- Primary publik berbentuk pill; kontrol workspace radius 12 px; panel/card 16 px; modal 24 px. Gunakan spacing dasar 4 px dengan ritme 8 px, gap umum 16–24 px.
- Logo pin lokasi sederhana + wordmark LokasiQ. Pertahankan ejaan dan simbol yang sama di semua role. Artwork ini dapat berupa identitas prototype yang rapi.
- Tema Terang, Gelap, Ikuti perangkat. Tema tidak menghapus isian, filter, tab, pilihan atau modal. Print/PDF selalu terang dan solid.

Adaptasi Taste:
- Landing memakai komposisi split stage: cerita dan aksi di satu sisi, contoh output LokasiQ di sisi lain. Di desktop stage contoh hasil dapat sticky; di mobile susun ulang agar judul, penjelasan dan CTA tetap mudah ditemukan.
- Ide utamanya: lembar perbandingan properti LokasiQ menjadi materi visual untuk cerita sebelum menyewa kedai pertama. Gunakan cuplikan UI yang benar-benar kamu bangun: pilihan area, perbandingan, konsultasi dan ringkasan pesanan.
- Landing memiliki satu CTA utama konsisten: “Buat rencana”. Sediakan tautan sekunder “Lihat contoh laporan”. Section membawa klaim dan bukti yang jelas, dengan komposisi berbeda: split, indeks output, bidang proses, daftar komponen paket, FAQ berupa teks baca.
- Publik/akun memakai bidang solid dan tipografi jelas. Glassmorphism sangat terbatas boleh pada topbar workspace/kontrol peta jika membantu, dengan surface sekitar 92% dan blur 12 px. Form, harga, tabel dan laporan tetap solid.
- Workspace berfokus pada tugas: sidebar/topbar, progres, data, tenggat dan next action. Pilih tabel atau daftar saat itu lebih jelas daripada menambah kartu/grafik.
- Gunakan data kecil dan jujur. Tidak ada testimoni, jumlah pelanggan, pertumbuhan, foto listing nyata, atau statistik pasar yang dikarang. Foto atmosfer jika digunakan harus relevan, tidak dianggap sebagai listing terverifikasi.

# 3. Alur layanan dan otoritas

Alur utama:
Pengunjung → daftar/masuk → brief lengkap → tinjau paket dan ketentuan → pembayaran terverifikasi → admin mengirim rekomendasi area → pelanggan memilih area → admin mencari dan memverifikasi properti → mitra yang menerima tugas meninjau bukti dan menetapkan bobot → mitra menerbitkan laporan → admin mengoordinasikan konsultasi → konsultasi dan dukungan sesuai hak pesanan.

Tepat satu role per akun:
- Pelanggan: hanya brief, pesanan, pembayaran, percakapan, laporan dan hak layanan milik sendiri. Boleh memiliki beberapa pesanan aktif; satu konsep per pesanan.
- Admin pemilik: katalog, paket, kapasitas, pencarian/verifikasi listing, review/pengiriman area, penawaran tugas, koordinasi konsultasi, dukungan dan persetujuan refund.
- Mitra: hanya tawaran terbatas miliknya, lalu konteks penugasan yang diterima dan masih aktif. Meninjau bukti, bobot, analisis, penerbitan dan konsultasi. Tidak melihat transaksi paket atau percakapan pelanggan–admin.

Registrasi publik hanya pelanggan. Mitra diundang admin. Login menentukan role berdasarkan akun; tidak ada dropdown pemilih role pada form login/registrasi produk. Jika menyediakan sesi contoh untuk review, tempatkan di panel terpisah di luar navigasi produk.

Aturan bisnis wajib:
1. Login sebelum mengisi brief. Draf tersimpan per akun.
2. Brief berisi konsep takeaway atau dine-in, kota/cakupan Jabodetabek, sewa tahunan, ukuran, target pelanggan, kebutuhan wajib dan preferensi. Sewa berbeda dari modal usaha dan harga jasa.
3. Satu paket memuat minimum 2 dan maksimal 3 properti total, satu laporan dan konsultasi 30 menit. Dua properti yang sah cukup; properti ketiga tidak wajib.
4. Pelanggan memilih area setelah pembayaran sah dan rekomendasi ditinjau/dikirim admin. Area adalah zona komersial terkurasi, dapat lintas kelurahan/kota. Batas maksimum 3 area merupakan konfigurasi awal demo, beri keterangan bila digunakan.
5. Target laporan 2–3 hari kerja sejak pembayaran terverifikasi dan kebutuhan lengkap. Pemilihan area termasuk di dalamnya; menunggu pelanggan/mitra tidak otomatis menghentikan tenggat. Tampilkan tanggal/jam konkret WIB.
6. Katalog properti bersama membedakan satu unit fisik dengan beberapa iklannya. Unit yang sama tidak dihitung dua kali. Setiap pesanan membutuhkan verifikasi sendiri; laporan menyimpan snapshot.
7. Verifikasi jarak jauh: status ditemukan, belum terkonfirmasi, tersedia terkonfirmasi, tidak tersedia, kedaluwarsa. Listing aktif belum membuktikan tersedia. Catat sumber, pihak yang mengonfirmasi, waktu, metode, bukti dan izin berbagi kontak. Survei fisik/legalitas/negosiasi dilakukan pelanggan.
8. Semua kriteria wajib harus memiliki bukti lolos. Unknown tidak dianggap lolos. Budget atau luas yang gagal tidak dapat diganti dengan skor tinggi.
9. Analisis radius 500 m dan 1 km adalah jarak garis lurus, bukan rute atau waktu tempuh. Sumber dan keterbatasan harus terlihat. Data POI kosong tidak membuktikan tidak ada pesaing.
10. Mitra menentukan indikator, arah, normalisasi, ambang, bobot dan alasan per pesanan. Bobot nonnegatif total 100%, metode sama untuk semua kandidat. Skor = jumlah(bobot/100 × nilai indikator). Data wajib hilang/tidak sebanding memblokir ranking dan publikasi. Skor bukan peluang sukses atau prediksi omzet.
11. Admin menawarkan tugas; mitra menerima/menolak. Penolakan/kedaluwarsa memicu penawaran berurutan ke mitra tersedia berikutnya, satu mitra aktif per pesanan. Admin memantau eskalasi; SLA pelanggan tetap berjalan.
12. Mitra aktif menerbitkan laporan langsung setelah validasi data, minimum kandidat, bobot dan review versi terkini lulus. Tidak ada persetujuan akhir admin. Perubahan input mengharuskan review ulang. Koreksi/pengganti menjadi versi baru, tidak menimpa versi lama.
13. Thread pelanggan–admin terpisah dari catatan internal admin–mitra, termasuk lampiran dan draft pesan. Pencabutan tugas mencabut akses operasional mitra lama.
14. Harga jasa belum ditetapkan. Halaman publik dan checkout default menulis “Belum ditetapkan”; pembelian diblokir jika harga/komponen atau layanan belum siap. Rincian pencarian/verifikasi, analisis/laporan, konsultasi dan total harus terlihat sebelum pembelian.
15. Pembayaran pending/gagal tidak memulai pengerjaan. Redirect bukan konfirmasi. Pembayaran/refund, pengerjaan, laporan, konsultasi dan dukungan mempunyai status terpisah.
16. Refund penuh bila minimum tidak tercapai tanpa perubahan kebutuhan disetujui, layanan gagal, atau area tidak dipilih tepat waktu sesuai ketentuan. Admin tidak memilihkan area sepihak.
17. Laporan terlambat: pelanggan memilih refund penuh atau tenggat baru. Belum memilih berarti belum ada perpanjangan. Tenggat awal tetap tercatat.
18. Pembatalan sukarela sebelum pencarian benar-benar dimulai: refund penuh. Sesudah mulai: komponen belum dikerjakan menurut snapshot pembelian dan log kerja, bukan harga katalog baru atau catatan yang dimundurkan waktunya.
19. Sistem menghitung kelayakan dan nominal refund; admin menyetujui sebelum penyedia memproses. Layak/disetujui tidak berarti dana sudah diterima. Gagal/hasil provider belum pasti memerlukan tindak lanjut. Hindari pengembalian ganda; total tidak melebihi pembayaran/alokasi komponen.
20. Satu kali pencarian pengganti dalam 7 hari kalender sejak laporan pertama jika tersedia tersisa kurang dari 2. Hak baru terpakai saat pencarian sah benar-benar dimulai. Jika gagal mengembalikan minimum, refund komponen pencarian. Koreksi fakta tidak mengurangi kuota pengganti; revisi tidak mereset jendela dukungan.
21. Pelanggan/mitra mengusulkan waktu; admin mencatat kesepakatan dan mengonfirmasi. Usulan slot bukan jadwal terkonfirmasi. Lewatnya waktu bukan bukti sesi terlaksana.
22. Pelanggan memiliki satu reschedule dengan pemberitahuan minimal 24 jam. Hak dipakai ketika jadwal baru terkonfirmasi. Pengecualian satu sesi pengganti gratis untuk late/no-show pelanggan adalah kuota terpisah. Pembatalan/no-show mitra memberi pilihan jadwal baru gratis atau refund konsultasi tanpa mengurangi hak pelanggan.

# 4. Shell, navigasi dan data contoh bersama

Publik: logo, tautan cara kerja/contoh hasil/paket/FAQ, Masuk, CTA Buat rencana. Setelah login tampilkan workspace role terkait.

Pelanggan: Dashboard, Pesanan saya, Laporan, Konsultasi; profil/pengaturan dan bantuan di bagian akun. “Buat rencana” membuka brief baru. Detail laporan/konsultasi tetap merujuk nomor pesanan.

Admin: Ringkasan, Pesanan, Katalog area, Properti, Mitra, Paket layanan, Pembayaran & refund, Konsultasi, Permintaan layanan; pengaturan operasional dan profil.

Mitra: Dashboard, Tawaran tugas, Penugasan saya, Konsultasi; profil/ketersediaan. Editor analisis dibuka dari penugasan.

Sidebar desktop sekitar 240 px. Di tablet/ponsel berubah menjadi drawer; konten menggunakan lebar yang tersedia. Topbar memuat breadcrumb/nama konteks, akses tema, notifikasi relevan dan akun. Navigasi aktif terlihat konsisten.

Gunakan fixture yang sama di seluruh halaman:
- Nara Aditya = pelanggan; Dimas Pratama = admin; Raka Pradana = mitra. Nama, kontak dan data seluruhnya fiktif.
- LQ-1024 “Ruang Seduh”: dine-in, kebutuhan lengkap, pembayaran contoh terverifikasi, menunggu pilihan area. Sewa maksimal Rp180.000.000/tahun, luas minimum 80 m², listrik minimum 5.500 VA, air bersih dan penggunaan F&B dikonfirmasi; target pekerja muda/warga sekitar. Pilihan area 26 Okt 2026, 17.00 WIB; tenggat laporan 28 Okt 2026, 17.00 WIB.
- LQ-1018 “Kopi Sela”: takeaway, laporan versi 1 terbit 23 Okt 2026, konsultasi 27 Okt 2026 10.00–10.30 WIB. Anggaran maksimal Rp150.000.000/tahun, luas minimum 40 m².
- Draf “Kopi Halaman”: belum dibayar, dapat dilanjutkan. Tambahkan pesanan pending, terlambat, dan minimum gagal untuk state pengecualian.
- Area contoh: Koridor Tebet, Bintaro Sektor 7, Koridor Cipete. Batas zona dan sumber adalah ilustratif; labeli jelas.
- Laporan Kopi Sela: Ruko Sektor 7 Rp120.000.000/tahun, 52 m²; Unit Boulevard Rp138.000.000/tahun, 60 m²; Ruko Pondok Aren Rp114.000.000/tahun, 48 m². Sumber dan verifikasi contoh 23 Okt 2026. Kontak memakai placeholder .test atau tautan listing contoh berlabel.
- Bobot contoh: target 35%, akses 30%, biaya 20%, persaingan 15%. Nilai indikator A: 88/84/80/80 → 84,0; B: 82/80/74/84 → 80,2; C: 76/78/82/70 → 76,9. Jika menampilkan skor bulat: 84/80/77. Jelaskan pembulatan dan normalisasi contoh.
- Untuk checkout/refund varian simulasi saja, gunakan snapshot historis pencarian Rp750.000 + analisis Rp450.000 + konsultasi Rp300.000 = Rp1.500.000. Tulis “Nominal simulasi — bukan harga resmi”. Default publik tetap belum ditetapkan. Simulasi bukan pembayaran nyata.

Tampilkan “Data contoh — bukan rekomendasi aktual” secara ringkas pada desain demo; jangan menjadikan fixture sebagai klaim layanan aktif. Jumlah ringkasan harus cocok dengan daftar. Uang IDR, satuan m²/m/km, tanggal Indonesia dan WIB konsisten. Missing “Belum tersedia”, bukan nol.

# 5. Seluruh halaman publik dan akses akun — 8

## PUB-01 — Landing page | /
Judul hero “Lokasi untuk kedai pertamamu”. Penjelasan: riset properti sewa untuk coffee shop pertama di Jabodetabek dengan perbandingan dan konsultasi. Split stage berisi contoh output yang dibangun dari desain laporan. CTA Buat rencana → PUB-03; Masuk → PUB-04. Pilihan Takeaway/Dine-in mengganti konteks contoh. Lanjutkan dengan indeks output area/perbandingan/konsultasi, urutan kebutuhan–area–laporan–diskusi, daftar komponen satu paket, FAQ dan footer ketentuan/privasi. FAQ menjelaskan verifikasi jarak jauh, minimum properti, target waktu, makna skor, refund dan pengganti. Harga belum ditetapkan. Public hero tidak dipindahkan ke dashboard.

## PUB-02 — Detail paket | /paket
Isi satu paket, minimum 2/maksimum 3 properti total, satu laporan web/PDF, konsultasi 30 menit, rincian tiga komponen dan total belum ditetapkan. Terangkan sewa terpisah dari biaya jasa, alur sesudah bayar, target laporan dan ketentuan refund/pengganti/reschedule. CTA pengunjung ke daftar; pelanggan ke brief. Desain default belum dapat membayar dan varian simulasi yang diberi label, tanpa tier/diskon rekaan.

## PUB-03 — Registrasi pelanggan | /daftar
Nama, email, kata sandi, konfirmasi kata sandi; tampil/sembunyi password; bantuan yang jelas; persetujuan ketentuan tidak prechecked; tautan privasi dan masuk. Default, field invalid, mismatch, submitting, error koneksi dan berhasil. Registrasi hanya pelanggan. Desktop form fokus dengan konteks contoh output; ponsel satu kolom dengan form diutamakan.

## PUB-04 — Login | /masuk
Email, kata sandi, tampil/sembunyi, Masuk, Lupa kata sandi, Buat akun. Tanpa pemilih role. Sesi yang valid menuju dashboard sesuai akun; returnTo hanya konteks yang diizinkan. State kredensial salah memakai pesan “Email atau kata sandi belum sesuai. Coba lagi.”, loading, jaringan gagal dan sesi habis.

## PUB-05 — Lupa password | /lupa-password
Email, Kirim tautan reset, kembali masuk. State email invalid, loading, gagal/retry, permintaan diterima dan kirim ulang. Pesan generik: “Jika email ini terdaftar, tautan pemulihan akan dikirim. Periksa kotak masuk dan folder spam.” Jangan membocorkan ada/tidaknya akun atau mengklaim email nyata terkirim pada simulasi.

## PUB-06 — Reset password | /reset-password?token=:token
Password baru dan konfirmasi, visibilitas, bantuan dan Simpan kata sandi. State token valid, kedaluwarsa/tidak sah dengan minta tautan baru, mismatch, submitting dan berhasil menuju login. Jangan menampilkan token rahasia sebagai dekorasi.

## PUB-07 — Ketentuan layanan/refund | /ketentuan
Halaman baca yang terstruktur: cakupan, minimum/maksimum, target laporan, pembayaran, pembatalan, refund, pengganti 7 hari, dua hak jadwal ulang terpisah, batas verifikasi dan tugas survei pelanggan. Heading, anchor, tanggal versi kebijakan, tautan kembali konteks sebelumnya. Redaksi contoh ditandai belum legal final.

## PUB-08 — Privasi | /privasi
Data akun/brief/transaksi/percakapan/laporan, tujuan pemakaian, akses menurut role, pemisahan kanal, izin berbagi kontak listing, penyimpanan dan saluran permintaan data yang belum final. Layout baca, heading dan tautan legal konsisten. Hindari mengarang masa simpan, sertifikasi atau kontak perusahaan.

# 6. Seluruh halaman pelanggan — 9

## CUS-01 — Dashboard pelanggan | /pelanggan
Menjawab “Apa tindakan berikutnya untuk rencanaku?”. Ringkasan pesanan aktif/laporan/draf dari data yang sama, panel perlu tindakan memilih area Ruang Seduh dengan deadline, daftar pesanan dan konsultasi berikutnya. CTA Buat rencana. Tautan langsung memilih area, melanjutkan draf, membaca laporan. Empty pertama, loading dan error yang menjaga shell.

## CUS-02 — Pesanan saya | /pelanggan/pesanan
Search, filter tahap/konsep, sort, jumlah hasil, daftar/tabel nama/nomor, konsep, tahap pengerjaan, tenggat dan next action. Status pembayaran/laporan/konsultasi tidak dilebur. Tiga contoh pesanan dan draf dapat dibuka. Empty filter berbeda dari akun belum punya pesanan. Mobile berupa list dengan tindakan tetap terlihat.

## CUS-03 — Buat/edit brief | /pelanggan/brief/baru dan /pelanggan/brief/:briefId/edit
Wizard tiga langkah dalam satu halaman: konsep/nama/target; sewa tahunan/luas/listrik/kebutuhan wajib dan opsional; cakupan kota/tinjauan. Pilihan takeaway/dine-in mengubah konteks kebutuhan. Draf tersimpan, kembali/lanjut mempertahankan isian, ringkasan langkah akhir, validasi setelah blur/submit. Kota hanya Jabodetabek dan boleh lintas kota. Area spesifik belum dipilih pada tahap ini. Setelah pembayaran, ubah kebutuhan melalui permintaan persetujuan, tidak menimpa snapshot.

## CUS-04 — Checkout | /pelanggan/checkout/:briefId
Ringkasan brief read-only, paket dan komponen/total, kebijakan, persetujuan, status kapasitas dan kesiapan. Default semua nominal jasa “Belum ditetapkan” dengan alasan pembayaran diblokir. Sediakan varian Harga simulasi berlabel untuk meninjau alur, tanpa mengubah harga publik. Tampilkan kesalahan brief belum lengkap, kapasitas penuh, harga berubah sebelum checkout dan percobaan ulang yang menjaga data.

## CUS-05 — Status pembayaran | /pelanggan/pesanan/:orderId/pembayaran
Nomor pesanan, rincian pembayaran, status pending/terverifikasi/gagal/kedaluwarsa, langkah berikutnya dan riwayat. Pending belum memulai SLA; verified menampilkan awal pengerjaan/deadline. Pembayaran tambahan memerlukan rekonsiliasi, tidak memulai pesanan baru. UI tidak memberi hasil sukses hanya karena kembali dari penyedia pembayaran.

## CUS-06 — Detail pesanan | /pelanggan/pesanan/:orderId
Satu workspace bertab Ringkasan, Area, Percakapan, Hak layanan. Header identitas, konsep, tenggat original dan tindakan. Timeline tahap/waktu/pelaku. Tab Area: 2–3 kartu zona dengan alasan/sumber/keterbatasan, checkbox/pin sinkron, jumlah terpilih, deadline dan dialog Konfirmasi pilihan. Percakapan pelanggan–admin memakai composer dan lampiran audience jelas. Hak layanan menampilkan koreksi, pengganti, pembatalan/refund dan pilihan saat terlambat, dengan syarat/kuota/status permintaan. Ketika laporan belum terbit, tidak ada akses draf internal. Peta gagal tetap menyisakan daftar.

## CUS-07 — Laporan/perbandingan | /pelanggan/pesanan/:orderId/laporan/:version
Versi/tanggal/penerbit, ringkasan kebutuhan dan area, 2–3 properti, peta bernomor, skor, alasan/tradeoff. Tabel kriteria per baris dan kandidat per kolom, sewa/luas, kriteria wajib/bukti, indikator mentah dan nilai normalisasi, bobot/formula/sumber/asumsi/radius. Drawer detail berisi verifikasi jarak jauh/waktu/metode/kontak yang diizinkan atau link listing. Unknown tidak diubah nol. Laporan lama tetap tersedia sebagai snapshot. Unduh PDF versi sama, Ajukan koreksi fakta, Lihat konsultasi. Sertakan batas data dan checklist survei.

## CUS-08 — Detail konsultasi | /pelanggan/pesanan/:orderId/konsultasi
Pesanan/laporan terkait, mitra, durasi 30 menit, WIB, usulan/konfirmasi jadwal, tautan pertemuan hanya jika tersedia, agenda/ringkasan. Usulkan waktu, setujui usulan, minta reschedule. Tampilkan hak reschedule ≥24 jam, pengecualian late/no-show pelanggan, serta kasus pembatalan mitra secara terpisah. Usulan belum konfirmasi; hak belum terpakai sebelum jadwal baru terkonfirmasi. Jika mitra membatalkan, tampilkan pilihan jadwal baru/refund komponen.

## CUS-09 — Profil/pengaturan | /pelanggan/profil
Nama, email, kontak opsional, keamanan/password dan tema. Role read-only. Field berlabel, simpan/dirty state, sukses/error yang mempertahankan isian. Pergantian tema tidak menghapus draf/filter. Logout mengakhiri sesi. Tidak ada peningkatan role sendiri.

# 7. Seluruh halaman admin — 12

## ADM-01 — Dashboard operasional | /admin
Ringkasan antrean, perlu keputusan, verifikasi belum lengkap, penawaran mitra, tenggat area/laporan dan konsultasi. Prioritaskan pesanan terlambat/terhambat dengan aksi menuju objek. Tabel ringkas dan tindak lanjut; tidak memerlukan grafik pendapatan dekoratif. Angka berasal dari fixture yang konsisten; tampilkan eskalasi mitra tidak tersedia dan refund perlu perhatian.

## ADM-02 — Manajemen pesanan | /admin/pesanan
Search/filter/sort dan pagination/rentang hasil untuk daftar penuh. Nomor/nama pelanggan, konsep, tahap, pembayaran, tenggat dan mitra. Aksi Buka workspace. Filter overdue, perlu area, perlu verifikasi, review, terbit, pembatalan/refund. Empty filter, loading dan akses tidak sah.

## ADM-03 — Workspace pesanan | /admin/pesanan/:orderId
Tab brief/snapshot, area, properti/verifikasi, penugasan, pelanggan, internal, aktivitas. Header tenggat original tetap terlihat. Susun/review/kirim area dengan sumber dan alasan; pelanggan tetap menentukan pilihan. Catat mulai pencarian ketika kerja aktual dimulai. Pantau tawaran/penawaran ulang, bukti kandidat, kelengkapan untuk mitra. Dua thread memiliki audience dan composer terpisah. Draf laporan hanya dapat dipantau; tidak ada tombol Terbitkan sebagai admin. Perubahan kebutuhan/tenggat memerlukan keputusan eksplisit pelanggan.

## ADM-04 — Katalog area | /admin/area
Daftar/peta zona komersial, kota/cakupan, batas geometri, sumber, konteks takeaway/dine-in, kesegaran dan status aktif/draf. Form tambah/edit dan validasi sumber/batas. Zona dapat lintas batas administratif. Mengubah katalog tidak mengubah snapshot pesanan/laporan lama.

## ADM-05 — Katalog properti | /admin/properti
Tabel unit fisik dan listing terkait, pencarian/duplikasi, harga/periode/luas/koordinat/kepastian, sumber dan kontak/izin berbagi. Drawer verifikasi per pesanan: ketersediaan, pihak yang menjawab, waktu/metode/bukti, kriteria wajib, unknown/failed/passed. Dedup beberapa iklan satu unit. Status tersedia pada pesanan lama tidak otomatis meloloskan pesanan baru. Serahkan data ke mitra hanya jika persyaratan siap.

## ADM-06 — Manajemen mitra | /admin/mitra
Mitra, kompetensi takeaway/dine-in, ketersediaan, kapasitas, penugasan/tawaran. Undang mitra; tawarkan, pantau, cabut/ganti dengan alasan. Mitra tetap wajib menerima. Tampilkan penawaran berurutan, expired/ditolak, eskalasi tidak ada mitra dan satu penugasan aktif. Detail pratinjau sebelum penerimaan tidak membocorkan data pelanggan yang tidak diperlukan.

## ADM-07 — Manajemen paket | /admin/paket
Satu paket dengan nominal tiga komponen, total, versi, kebijakan, kesiapan kapasitas dan draft/published. Default harga belum ditetapkan, Publikasikan diblokir dengan alasan. Validasi nominal komponen dan penjumlahan. Perubahan membuat versi baru; pembelian lama memakai snapshot. Tidak menambahkan tier/subscription yang tidak diminta.

## ADM-08 — Pembayaran/refund | /admin/pembayaran-refund
Tab pembayaran, refund, rekonsiliasi. Tabel status aktual dan detail transaksi. Pemeriksaan refund memuat alasan/bukti, tahap kerja, snapshot komponen, nominal diusulkan, refund sebelumnya, saldo/alokasi dan audit. Dialog Setujui refund dengan konsekuensi; sesudahnya status diproses penyedia, bukan langsung dana diterima. State ditolak dengan alasan, gagal, hasil belum pasti, retry aman/rekonsiliasi. Nominal simulasi jelas berlabel.

## ADM-09 — Manajemen konsultasi | /admin/konsultasi
Daftar/jadwal sesi, pelanggan, mitra, laporan, usulan/ketersediaan, WIB dan status. Admin mencatat kesepakatan sebelum konfirmasi, mengelola reschedule dan penyebab perubahan, memisahkan kuota pelanggan/pengecualian/pembatalan mitra, mencatat terlaksana/no-show. Pilihan refund konsultasi bila mitra membatalkan tetap melalui alur refund.

## ADM-10 — Permintaan layanan | /admin/permintaan-layanan
Antrean koreksi fakta, perubahan kebutuhan, pengganti, pembatalan dan kasus konsultasi. Detail memuat bukti, dasar kelayakan, tenggat/jendela, kuota, tahap kerja dan riwayat. Koreksi bukti dikirim ke mitra untuk versi baru; pengganti diverifikasi sebelum pencarian memakai hak. Perubahan preferensi dipisahkan dari koreksi. Kegagalan pengganti memicu usulan refund komponen, bukan menutup kasus tanpa tindak lanjut.

## ADM-11 — Pengaturan operasional | /admin/pengaturan-operasional
Kapasitas, jam/hari kerja, kalender libur, batas respons mitra, konfigurasi tenggat area, kesegaran verifikasi dan pengingat. Nilai yang belum final disebut konfigurasi/usulan demo. Validasi kapasitas dan waktu; audit perubahan. Konfigurasi baru tidak diam-diam mengubah janji/hak pesanan lama. Tidak membuat pause SLA saat menunggu pelanggan/mitra.

## ADM-12 — Profil/keamanan admin | /admin/profil
Profil pemilik, kontak, keamanan, sesi dan tema. Role admin read-only. Simpan/validasi/error/dirty state konsisten. Pemisahan halaman profil dengan pengaturan operasional jelas.

# 8. Seluruh halaman mitra — 6

## PAR-01 — Dashboard mitra | /mitra
Ringkasan tawaran baru, penugasan perlu review, tenggat dan konsultasi berikutnya. Satu tawaran untuk Ruang Seduh dengan Tinjau tawaran; daftar Sela Kedua siap review dan Kopi Sela menunggu konsultasi. Hanya konteks tugas sendiri; tidak ada transaksi paket, antrean semua pelanggan atau thread pelanggan–admin.

## PAR-02 — Tawaran penugasan | /mitra/tawaran
Daftar/tawaran detail dengan konsep, cakupan, ringkasan ruang lingkup, deadline dan batas respons. Terima atau Tolak dengan konfirmasi/alasan. Tampilkan state expired, sudah dialihkan, penolakan, penerimaan konflik. Sebelum menerima hanya pratinjau terbatas; setelah menerima akses penugasan aktif terbuka. Penolakan tidak memperpanjang deadline pelanggan.

## PAR-03 — Pesanan ditugaskan | /mitra/penugasan
Daftar tugas aktif/riwayat, konsep/cakupan, kesiapan data, tahap analisis, deadline dan next action. Buka analisis atau konsultasi. Tugas dicabut menampilkan akses tidak lagi tersedia, tanpa menghapus atribusi laporan yang sudah terbit. Identitas/tindakan tetap terbaca pada mobile.

## PAR-04 — Workspace analisis | /mitra/penugasan/:assignmentId
Tab brief/kandidat/bukti, bobot/metode, laporan, catatan internal, versi/aktivitas. Review 2–3 kandidat, minta perbaikan bukti ke admin. Editor indikator, arah, normalisasi, ambang, bobot dan alasan; total bobot terlihat serta validasi 100%/nonnegatif. Tabel nilai mentah/normalisasi/skor konsisten antar kandidat, radius 500 m/1 km. Validasi kriteria wajib/verifikasi/indikator/review terbaru ditampilkan sebelum dialog terbit. State bobot 110%, hanya satu kandidat sah, unknown dan review basi memblokir penerbitan. Mitra menerbitkan langsung saat sah. Koreksi/pengganti menghasilkan versi baru dengan alasan dan tautan versi lama.

## PAR-05 — Konsultasi mitra | /mitra/konsultasi
Jadwal/usulan, pesanan/laporan yang ditugaskan, WIB, konfirmasi ketersediaan, tautan sesi dan agenda. Admin mengonfirmasi kesepakatan kedua pihak. Mitra mencatat ringkasan dan status terlaksana; pembatalan diberi alasan dan diteruskan ke admin. Tidak menetapkan atau menyetujui refund sendiri.

## PAR-06 — Profil/ketersediaan | /mitra/profil
Profil, kompetensi takeaway/dine-in, ketersediaan, kapasitas yang sesuai kewenangan, keamanan dan tema. Perubahan ketersediaan memengaruhi tawaran baru tanpa menghapus tanggung jawab tugas aktif. Batas waktu dan alasan ketidaktersediaan jelas. Role read-only; tidak ada akses seluruh pesanan.

# 9. State, modal dan perilaku yang wajib tergambar

Tambahkan variasi penting pada halaman induknya dan beri nama yang mudah ditemukan:
- Akun: default, invalid, kredensial salah, lupa password diterima generik, token reset kedaluwarsa, sesi habis, akses ditolak.
- Data: loading, akun kosong, hasil filter kosong, error jaringan dengan Retry; pertahankan data/isian yang masih aman. Peta gagal tidak menghilangkan daftar atau laporan.
- Brief: draft tersimpan, field wajib kosong, konsep berubah, budget/ukuran invalid, read-only setelah dibeli.
- Checkout: harga belum ditetapkan, kapasitas penuh, varian simulasi siap ditinjau, pembayaran pending/gagal/expired/verified.
- Area: belum dipilih, beberapa dipilih, konfirmasi, sudah tersimpan, tenggat terlewat tanpa pilihan sepihak.
- Laporan: belum terbit, terbit v1, koreksi v2, unknown, hanya satu kandidat lolos, bobot tidak sah, review perlu diulang, PDF versi sama.
- Penugasan: ditawarkan, diterima, ditolak, kedaluwarsa/dialihkan, semua mitra tidak tersedia, dicabut.
- Percakapan: dua audience berbeda, draft, mengirim, gagal kirim/retry, lampiran dengan hak akses jelas.
- Konsultasi: menunggu koordinasi, diusulkan, terkonfirmasi, selesai, reschedule ≥24 jam, pengecualian terlambat/no-show, mitra membatalkan dan pilihan jadwal baru/refund.
- Layanan: koreksi fakta, permintaan pengganti layak/tidak layak/hak sudah terpakai, pengganti gagal dan refund komponen.
- Refund: diusulkan, menunggu persetujuan, disetujui, diproses penyedia, berhasil, gagal/belum pasti; riwayat nominal dan dasar keputusan.
- Keterlambatan: tenggat original, usulan tenggat baru, tombol pelanggan “Ajukan refund penuh” atau “Setujui tenggat baru”, belum memilih tanpa perpanjangan otomatis.

Modal/dialog: konfirmasi area, menerima/menolak tugas, mencabut tugas, mengirim rekomendasi, terbitkan laporan, ajukan koreksi/pengganti/pembatalan, setujui refund, usulkan/konfirmasi jadwal. Setiap dialog memiliki objek/konsekuensi jelas, aksi spesifik dan Batal. Focus, Escape dan kembali ke pemicu dirancang; dialog panjang dapat scroll.

Jika prototype interaktif tersedia, tautan/tombol harus membuka halaman/state tujuan yang relevan dan menjaga konteks pesanan. Simulasikan perubahan antarrole dari data yang sama. Jika lingkungan hanya menghasilkan desain statis, tampilkan state before/after dan koneksi tujuan; jangan memberi klaim backend, email, pembayaran atau PDF nyata sudah berfungsi.

# 9A. Katalog wajib layar lanjutan dan jalur alternatif

Daftar state pada bagian 9 harus diwujudkan menjadi layar/frame yang dapat ditinjau. Gunakan 32 paket alur ALT-01–ALT-32 berikut, dengan label actor dan halaman induk. Setiap paket dapat memuat beberapa state/layar; **32 alur bukan berarti hanya 32 frame**. Halaman utama tetap 35. Layar lanjutan ini menambah cakupan, tidak menggantikan halaman utama.

Untuk setiap paket, tampilkan: pemicu → layar awal → form/keputusan → konfirmasi/hasil → tracking/tindak lanjut → layar tujuan akhir. Beri nama state tambahan `ALT-xx / role / langkah / status`, sertakan nomor pesanan, versi dan next action. Pertahankan keterhubungan hasil keputusan pada role terkait. Jika actor berganti, buat frame untuk masing-masing actor yang memang perlu bertindak atau membaca hasil.

Pilihan bentuk UI: error field tetap inline; konfirmasi singkat boleh modal; proses yang memuat riwayat, bukti, perhitungan, hak layanan atau beberapa keputusan memakai detail page/tab/view penuh yang dapat dibuka lagi. Jangan mereduksi refund, koreksi, pengganti, sengketa jadwal atau keputusan keterlambatan menjadi satu toast. Jangan membuat route global baru untuk setiap status; gunakan route halaman induk dan state/tab/objek permintaan yang relevan.

## ALT-01 — Akun tidak berhasil masuk/terdaftar
Induk: PUB-03, PUB-04.
Pemicu: Email tidak valid, password tidak cocok, persetujuan belum diberikan, kredensial salah atau jaringan gagal.
Layar lanjutan: Form invalid dengan error per field → submitting → kredensial/koneksi gagal → form siap diperbaiki atau berhasil ke dashboard sesuai role.
Tindakan, hasil dan batas: Fokuskan field bermasalah, pertahankan isian nonrahasia, sediakan Coba lagi/Lupa kata sandi. Persetujuan tidak dipilih otomatis; publik hanya membuat pelanggan. Kesalahan tidak membuka role lain.

## ALT-02 — Pemulihan password sampai selesai
Induk: PUB-05, PUB-06, PUB-04.
Pemicu: Pengguna lupa password atau membuka token reset yang kedaluwarsa/tidak valid.
Layar lanjutan: Form permintaan reset → permintaan diterima dengan pesan generik → form password baru dengan token valid atau halaman tautan tidak berlaku → password berhasil diubah → kembali login.
Tindakan, hasil dan batas: Token tidak sah mempunyai Minta tautan baru. Password mismatch tetap pada form dengan error. Pesan permintaan sama untuk email terdaftar/tidak terdaftar. Pada demo, jelaskan pengiriman simulasi; tidak mengarang email sudah terkirim.

## ALT-03 — Sesi habis dan akses objek ditolak
Induk: PUB-04, CUS-06, CUS-07, ADM-03, PAR-04.
Pemicu: Sesi habis, URL pesanan/laporan orang lain dibuka, atau mitra mencoba data di luar penugasan.
Layar lanjutan: Sesi berakhir dengan Masuk kembali → login → kembali ke tujuan yang masih diizinkan; atau Akses ditolak → dashboard role yang sah.
Tindakan, hasil dan batas: State penolakan tidak memuat nama, isi, PDF atau lampiran milik pihak lain. Hak baca/unduh dijelaskan tanpa membocorkan objek. Draft aman dapat dilanjutkan setelah sesi dipulihkan; jangan memberi akses hanya karena URL diketahui.

## ALT-04 — Brief invalid, draft gagal disimpan dan perubahan konsep
Induk: CUS-03, CUS-02.
Pemicu: Kebutuhan wajib kosong, angka budget/luas invalid, simpan draft gagal, atau pengguna mengganti takeaway/dine-in.
Layar lanjutan: Langkah wizard dengan error → draft belum tersimpan/retry → draft tersimpan → ringkasan siap ditinjau.
Tindakan, hasil dan batas: Pertahankan input saat gagal. Perubahan konsep menampilkan dampak pada field yang relevan sebelum data dihapus. Beri tindakan Perbaiki kebutuhan/Simpan ulang/Kembali. Brief yang sudah dibeli diarahkan ke permintaan perubahan, bukan ditimpa.

## ALT-05 — Checkout diblokir atau rincian berubah
Induk: CUS-04, ADM-07, ADM-11.
Pemicu: Harga/komponen belum ditetapkan, kapasitas penuh, brief belum lengkap, atau katalog harga berubah sebelum pembayaran.
Layar lanjutan: Checkout belum siap dengan alasan spesifik → kembali lengkapi brief atau tinjau rincian terbaru → persetujuan eksplisit → checkout siap pada varian simulasi.
Tindakan, hasil dan batas: Buat varian terpisah Harga belum ditetapkan, Kapasitas penuh dan Rincian diperbarui. Menolak pesanan baru tidak mengubah pesanan aktif lainnya. Tidak menambah biaya tanpa persetujuan dan tidak menampilkan Rp0 sebagai harga yang belum ada.

## ALT-06 — Pembayaran pending, gagal, expired dan terverifikasi
Induk: CUS-05, CUS-06, ADM-08.
Pemicu: Penyedia belum mengonfirmasi, pembayaran gagal/kedaluwarsa, atau pembayaran sah diterima.
Layar lanjutan: Pending/belum memulai SLA → status gagal atau expired dengan tindak lanjut → status berhasil terverifikasi → detail pesanan menyiapkan area dengan deadline konkret.
Tindakan, hasil dan batas: Retry mengacu ke pesanan yang sama dan keadaan terbaru, bukan membuat order diam-diam. Kembali dari provider belum menjadi bukti settlement. Screen pending mempunyai Cek status/Kembali ke pesanan; error menyediakan bantuan, tanpa klaim pembayaran sukses.

## ALT-07 — Pembayaran ganda, callback ulang dan rekonsiliasi
Induk: CUS-05, ADM-08.
Pemicu: Event pembayaran berulang atau pembayaran tambahan masuk pada pesanan yang sudah terbayar.
Layar lanjutan: Pelanggan melihat satu pembayaran/order sah dan status dana tambahan diperiksa bila relevan → admin melihat detail rekonsiliasi dengan referensi, jumlah dan hasil → riwayat penyelesaian.
Tindakan, hasil dan batas: Awal SLA tidak diulang. UI tidak menghitung dua paket atau membuat pesanan baru. Rekonsiliasi yang belum pasti tetap pending dan memerlukan admin; jangan menjanjikan refund otomatis yang tidak ada aturannya.

## ALT-08 — Konfirmasi area dan kegagalan peta
Induk: CUS-06, ADM-03.
Pemicu: Pelanggan memilih rekomendasi yang sudah dikirim, atau peta tidak tersedia.
Layar lanjutan: Daftar/pin dengan pilihan → dialog ringkasan zona terpilih → hasil pilihan tersimpan → timeline pencarian; saat peta gagal tetap ada daftar dan status pilihan.
Tindakan, hasil dan batas: Dialog memuat jumlah/nama zona, kota dan kriteria brief yang tetap berlaku. Tombol Simpan pilihan aktif setelah syarat cukup. Gagal simpan menjaga pilihan. Area lintas kota diperbolehkan dalam cakupan; tidak ada admin memilihkan atas nama pelanggan.

## ALT-09 — Tenggat area habis tanpa pilihan
Induk: CUS-06, ADM-03, ADM-08.
Pemicu: Pilihan area tidak masuk sampai batas yang telah diinformasikan dan diingatkan secara layak.
Layar lanjutan: Pelanggan: batas pilihan terlewat, proses tidak dilanjutkan → status refund penuh menunggu persetujuan → pelacakan refund; admin: bukti pengiriman/pengingat/tenggat → pemeriksaan refund.
Tindakan, hasil dan batas: Sediakan Lihat rincian refund dan Hubungi admin. Tidak ada tombol memilih area setelah proses dihentikan tanpa keputusan baru yang sah. Tidak ada pilihan otomatis atau pause SLA. Bila rekomendasi dari admin terlambat, tampilkan kegagalan operasional, bukan menyalahkan pelanggan.

## ALT-10 — Minimum properti gagal dan usulan perubahan kebutuhan
Induk: CUS-06, ADM-03, ADM-10, PAR-04.
Pemicu: Hanya satu kandidat memenuhi semua kriteria atau data tidak dapat dilengkapi sampai batas pemenuhan.
Layar lanjutan: Admin mencatat kendala/bukti → pelanggan meninjau perubahan brief yang diusulkan atau memilih tidak menyetujui → jika setuju ada versi brief/kesepakatan tercatat dan proses yang sah; jika tidak, refund penuh → admin memeriksa dan menyetujui.
Tindakan, hasil dan batas: Tampilkan kriteria awal versus usulan, dampak ruang lingkup/biaya/tenggat yang memang telah disepakati, tombol Setujui perubahan dan Tetap pada kebutuhan awal. Tidak menaikkan budget atau menurunkan minimum sepihak. Tidak menerbitkan laporan terpenuhi dengan satu kandidat.

## ALT-11 — Laporan terlambat: keputusan sampai tindak lanjut
Induk: CUS-06, ADM-03, ADM-08, PAR-04.
Pemicu: Tenggat laporan yang dijanjikan terlewat.
Layar lanjutan: Layar keputusan pelanggan dengan tenggat original, usulan baru dan alasan → pilih refund penuh atau setujui tenggat baru → konfirmasi pilihan → tracking refund atau detail pesanan dengan kedua tenggat dan audit persetujuan.
Tindakan, hasil dan batas: Buat varian Belum memilih, Memilih refund dan Tenggat baru disetujui. Selama belum ada keputusan, tampilkan Menunggu keputusan pelanggan. Menyetujui tenggat baru tidak menghapus catatan keterlambatan; pekerjaan mitra tidak otomatis memperpanjang tenggat.

## ALT-12 — Pembatalan sukarela sebelum/sesudah pencarian
Induk: CUS-06, ADM-03, ADM-08, ADM-10.
Pemicu: Pelanggan meminta membatalkan pesanan yang masih memenuhi layanan.
Layar lanjutan: Form alasan pembatalan → pemeriksaan status kerja → ringkasan perhitungan → permintaan diterima → persetujuan admin → tracking refund/keputusan beralasan.
Tindakan, hasil dan batas: Buat dua varian detail: Sebelum pencarian, refund penuh; Setelah pencarian, rincian komponen belum dimulai dari snapshot dan log aktual. Tampilkan harga pembelian, tahap kerja, nominal dan dasar. Hak kegagalan layanan tetap berlaku. Tidak menghitung prorata, penalti atau biaya baru tanpa aturan.

## ALT-13 — Pemeriksaan dan persetujuan refund oleh admin
Induk: ADM-08, CUS-06, CUS-05.
Pemicu: Sistem menandai refund layak atau admin menerima permintaan dengan bukti.
Layar lanjutan: Antrean refund → detail alasan/bukti/snapshot/alokasi/refund sebelumnya → dialog persetujuan spesifik → disetujui/diajukan ke provider; bila tidak layak, keputusan dengan dasar dan bukti → tampilan pelanggan yang sesuai.
Tindakan, hasil dan batas: Tampilkan jumlah pembayaran, komponen, nominal diminta, pengembalian terdahulu dan sisa yang boleh dikembalikan. Sebelum persetujuan tidak ada request gateway. Persetujuan admin tidak menampilkan Dana sudah masuk. Penolakan hak yang sah tidak dibuat sewenang-wenang.

## ALT-14 — Tracking refund, provider gagal dan konflik jumlah
Induk: CUS-06, ADM-08.
Pemicu: Refund disetujui, provider pending/berhasil/gagal, hasil belum pasti, atau permintaan nominal tumpang tindih.
Layar lanjutan: Pelanggan: menunggu persetujuan → diproses penyedia → berhasil atau perlu tindak lanjut; admin: detail referensi/alokasi → rekonsiliasi/retry yang aman → riwayat hasil.
Tindakan, hasil dan batas: Buat state Pending provider, Berhasil dengan referensi, Gagal dan Hasil belum pasti. Tidak mengarang estimasi dana masuk. Permintaan ganda tidak mengurangi saldo dua kali; nominal melebihi saldo/alokasi diblokir dengan penjelasan. Status provider belum pasti tidak memberi tombol kirim ulang refund tanpa pemeriksaan.

## ALT-15 — Koreksi fakta laporan dan versi baru
Induk: CUS-07, CUS-06, ADM-10, ADM-05, PAR-04.
Pemicu: Pelanggan menemukan salah fakta atau ketidaksesuaian terhadap brief yang disepakati.
Layar lanjutan: Form koreksi memilih unit/field/versi dan bukti → permintaan diterima → admin memeriksa dan memperbaiki bukti → mitra meninjau dampak → laporan v2 diterbitkan → pelanggan melihat ringkasan perubahan serta v1.
Tindakan, hasil dan batas: Berikan status dan percakapan per permintaan, bukan hanya toast. Tampilkan alasan koreksi/riwayat penerbit. Hak satu pencarian pengganti tidak berkurang; jendela dukungan tetap dihitung dari laporan pertama. Jika bukan koreksi, alihkan ke pemeriksaan perubahan preferensi dengan penjelasan.

## ALT-16 — Perubahan preferensi sesudah pembelian
Induk: CUS-03, CUS-06, ADM-10, ADM-03.
Pemicu: Pelanggan ingin konsep, kota, budget atau kriteria baru yang bukan perbaikan fakta.
Layar lanjutan: Permintaan perubahan → perbandingan brief original/usulan → admin meninjau ruang lingkup → pelanggan menyetujui atau menolak kesepakatan → versi/kegiatan tercatat.
Tindakan, hasil dan batas: Jangan menyebut perubahan ini koreksi gratis otomatis. Jangan mengarang tarif revisi. Jika biaya/tenggat belum disepakati, tampilkan Menunggu kesepakatan dan jangan terapkan perubahan. Menolak usulan mempertahankan brief original dan hak yang masih berlaku.

## ALT-17 — Pengganti properti: permintaan yang layak
Induk: CUS-07, CUS-06, ADM-10, ADM-05.
Pemicu: Dalam 7 hari kalender sejak laporan pertama, tersedia tersisa kurang dari 2 dan satu hak pencarian belum digunakan.
Layar lanjutan: Panel hak menunjukkan tanggal awal/akhir dan sisa hak → form properti yang tidak tersedia/bukti → permintaan diterima → admin memverifikasi → status pencarian dimulai dengan log penggunaan hak.
Tindakan, hasil dan batas: Pelanggan melihat unit yang berubah, jumlah tersedia saat ini dan kriteria original yang tetap berlaku. Mengirim permintaan tidak otomatis menghabiskan hak; hak terpakai ketika upaya sah benar-benar dimulai. Permintaan duplikat menuju kasus yang sama.

## ALT-18 — Pengganti tidak layak atau kuota sudah dipakai
Induk: CUS-06, ADM-10.
Pemicu: Permintaan di luar 7 hari, masih ada minimal 2 unit tersedia, atau upaya pengganti sudah dipakai.
Layar lanjutan: Ringkasan kelayakan dengan alasan/tanggal/jumlah/hak → permintaan tidak memenuhi syarat yang dapat ditinjau → kembali ke laporan atau Hubungi admin.
Tindakan, hasil dan batas: Tampilkan alasan spesifik untuk setiap varian; tidak ada tombol pencarian baru yang aktif saat tidak sah. Riwayat permintaan dipertahankan. Penolakan tidak menghabiskan hak reschedule konsultasi, koreksi, atau pengecualian no-show.

## ALT-19 — Pengganti terpenuhi atau gagal lalu refund komponen
Induk: CUS-06, CUS-07, ADM-10, ADM-08, PAR-04.
Pemicu: Satu upaya pengganti yang sah selesai.
Layar lanjutan: Tracking pencarian → jika kembali minimum 2: mitra meninjau dan menerbitkan versi pengganti, pelanggan melihat perubahan; jika gagal: bukti hasil → refund komponen pencarian dari snapshot → persetujuan admin → tracking provider.
Tindakan, hasil dan batas: Dua hasil harus mempunyai screen akhir yang berbeda. Pertahankan versi lama dan tanggal awal dukungan. Gagal pengganti tidak membuat refund penuh baru tanpa dasar; nominal memakai komponen pembelian. Hak refund kegagalan pemenuhan awal tidak dikurangi.

## ALT-20 — Usulan konsultasi sampai jadwal terkonfirmasi
Induk: CUS-08, ADM-09, PAR-05.
Pemicu: Laporan terbit dan pelanggan/mitra mengusulkan waktu.
Layar lanjutan: Pelanggan mengirim usulan → menunggu koordinasi → mitra memberi ketersediaan → admin melihat persetujuan kedua pihak → konfirmasi jadwal → pelanggan/mitra melihat WIB, 30 menit, laporan dan tautan sesi.
Tindakan, hasil dan batas: Usulan yang ditolak atau slot tidak cocok kembali ke koordinasi, tanpa mengurangi hak reschedule. Pisahkan layar Usulan diterima dari Jadwal terkonfirmasi. Hindari booking otomatis hanya karena pelanggan memilih slot.

## ALT-21 — Reschedule minimal 24 jam
Induk: CUS-08, ADM-09, PAR-05.
Pemicu: Jadwal sudah terkonfirmasi; pelanggan memberi pemberitahuan minimal 24 jam dan hak reguler masih tersedia.
Layar lanjutan: Form alasan/waktu baru dengan jadwal original dan batas pemberitahuan → permintaan diterima → koordinasi → jadwal baru terkonfirmasi → hak reguler berubah menjadi terpakai satu kali.
Tindakan, hasil dan batas: Tampilkan state tepat 24 jam memenuhi syarat, belum dikonfirmasi belum terpakai, dan gagal koordinasi menjaga kuota. Kuota pengecualian late/no-show tetap terpisah. Jangan memotong hak ketika pengguna hanya membuka atau membatalkan form.

## ALT-22 — Perubahan kurang 24 jam/no-show pelanggan pertama
Induk: CUS-08, ADM-09, PAR-05.
Pemicu: Pelanggan terlambat meminta perubahan atau tidak hadir; pengecualian satu sesi gratis belum dipakai.
Layar lanjutan: Admin mencatat sebab → pelanggan menerima penawaran satu sesi pengganti gratis → usulkan waktu → kedua pihak berkoordinasi → admin mengonfirmasi → kuota pengecualian baru terpakai.
Tindakan, hasil dan batas: Panel menampilkan kuota reguler dan pengecualian secara terpisah. Jangan otomatis membebankan biaya, menyita hak lain atau menandai konsultasi selesai. Mengajukan permintaan yang belum disetujui tidak menghabiskan dua kuota sekaligus.

## ALT-23 — No-show berulang atau pengecualian habis
Induk: CUS-08, ADM-09.
Pemicu: Kasus late/no-show pelanggan berulang setelah pengecualian gratis telah digunakan.
Layar lanjutan: Detail konsultasi dengan riwayat/kuota → Perlu keputusan admin sesuai kebijakan → percakapan/koordinasi dan keputusan yang benar-benar disepakati.
Tindakan, hasil dan batas: PRD belum menetapkan konsekuensi kasus ini. Tampilkan status menunggu penanganan dan alasan, tanpa mengarang biaya, larangan permanen, refund baru, sesi gratis tambahan atau penutupan otomatis. Ini adalah layar penanganan untuk kebijakan yang belum final.

## ALT-24 — Mitra membatalkan atau tidak hadir
Induk: CUS-08, ADM-09, PAR-05, ADM-08.
Pemicu: Pembatalan/no-show berasal dari pihak mitra.
Layar lanjutan: Mitra/admin mencatat sebab → pelanggan melihat dua pilihan jadwal baru tanpa biaya atau refund komponen konsultasi → konfirmasi keputusan → koordinasi jadwal baru atau tracking refund.
Tindakan, hasil dan batas: Tampilkan hasil kedua cabang. Hak reschedule reguler maupun pengecualian pelanggan tidak berkurang. Laporan yang sudah diberikan tetap dapat diakses. Mitra tidak menyetujui refund; admin memproses sesuai snapshot pembayaran.

## ALT-25 — Konsultasi selesai dan ringkasan layanan
Induk: CUS-08, ADM-09, PAR-05.
Pemicu: Sesi benar-benar dilaksanakan atau waktu sesi telah lewat tetapi pelaksanaan belum dicatat.
Layar lanjutan: Belum dicatat → mitra menulis ringkasan/agenda tindak lanjut dan mencatat pelaksanaan → admin memantau → pelanggan membaca ringkasan; alternatif waktu lewat tetap Perlu konfirmasi pelaksanaan.
Tindakan, hasil dan batas: Jangan memakai jam kalender sebagai bukti selesai. Ringkasan hanya untuk order yang ditugaskan. Penyelesaian konsultasi tidak menutup dukungan pengganti yang masih berlaku atau menghapus permintaan koreksi/refund aktif.

## ALT-26 — Tawaran ditolak/kedaluwarsa dan ditawarkan ulang
Induk: PAR-02, PAR-01, ADM-06, ADM-03.
Pemicu: Mitra menolak atau tidak merespons sebelum batas tawaran.
Layar lanjutan: Pratinjau tawaran → dialog Tolak dengan alasan atau state Kedaluwarsa → riwayat tawaran → admin melihat urutan penawaran berikutnya dan status mitra yang baru → penerimaan sah membuka penugasan.
Tindakan, hasil dan batas: Mitra lama tidak dapat menerima tawaran yang sudah dialihkan. Pelanggan tetap melihat tahap dan tenggat order yang sama. Sebelum tawaran diterima, ringkasan tidak membuka bukti/private brief penuh.

## ALT-27 — Tidak ada mitra tersedia
Induk: ADM-01, ADM-06, ADM-03, CUS-06.
Pemicu: Urutan penawaran habis atau seluruh mitra tidak tersedia.
Layar lanjutan: Eskalasi pada antrean admin → detail riwayat/ketersediaan/kapasitas → admin menindaklanjuti penawaran yang sah; bila layanan gagal/terlambat, pelanggan masuk ke jalur minimum gagal atau keputusan keterlambatan.
Tindakan, hasil dan batas: Tampilkan bottleneck dan tindak lanjut, bukan status sukses tanpa mitra. Tidak membuat admin menjadi penerbit laporan atau memperpanjang SLA otomatis. Detail pelanggan hanya memuat informasi layanan yang relevan, bukan alasan pribadi internal mitra.

## ALT-28 — Penerimaan konflik dan penugasan dicabut
Induk: PAR-02, PAR-03, PAR-04, ADM-06, ADM-03.
Pemicu: Tawaran lama diterima, dua penerimaan bersamaan, atau admin mencabut tugas dengan alasan.
Layar lanjutan: State tawaran sudah tidak berlaku/penugasan telah diberikan → kembali ke daftar; atau admin konfirmasi pencabutan → mitra lama kehilangan akses operasional → admin menawarkan tugas lain sesuai aturan.
Tindakan, hasil dan batas: Satu mitra aktif saja. Atribusi laporan/audit historis tetap tersimpan. Lampiran internal tidak lagi dapat diunduh oleh mitra yang dicabut. Screen konflik menjelaskan hasil sah dan tidak menyatakan tugas diterima ketika gagal.

## ALT-29 — Kandidat gagal/unknown, duplikat dan verifikasi ulang
Induk: ADM-05, ADM-03, PAR-04.
Pemicu: Budget/luas gagal, konfirmasi belum ada, dua iklan unit yang sama, koordinat belum pasti atau unit katalog dipakai di order lain.
Layar lanjutan: Detail unit dan listing → checklist bukti per pesanan → Gagal atau Belum diketahui dengan alasan → admin melengkapi/mencari kandidat lain → hanya unit sah dihitung pada validasi minimum.
Tindakan, hasil dan batas: Sediakan state Ditemukan, Belum terkonfirmasi, Tersedia terkonfirmasi, Tidak tersedia dan Kedaluwarsa. Dedup dihitung satu unit. Bukti order lain tidak mengesahkan order baru atau membuka identitas customer lain. Katalog berubah tidak menimpa snapshot terbit.

## ALT-30 — Data analisis belum cukup dan publikasi diblokir
Induk: PAR-04, ADM-05, ADM-03.
Pemicu: POI/indikator hilang, metode tidak sebanding, bobot 110%/negatif, kandidat sah kurang dari 2 atau review versi lama.
Layar lanjutan: Validasi gagal dengan daftar masalah spesifik → Minta perbaikan ke admin atau perbaiki bobot/metode → bukti/data versi baru → review ulang → dialog terbit hanya setelah semua syarat sah.
Tindakan, hasil dan batas: Buat setidaknya state bobot tidak sah, bukti wajib unknown, minimum gagal dan data berubah setelah review. Tidak memberi total/ranking bila indikator wajib hilang, tidak menganggap POI kosong bebas pesaing, dan tidak memakai skor tinggi untuk meloloskan kriteria wajib.

## ALT-31 — Penerbitan, koreksi dan snapshot laporan
Induk: PAR-04, CUS-07, ADM-03.
Pemicu: Mitra aktif menerbitkan v1 atau versi koreksi/pengganti setelah validasi sah.
Layar lanjutan: Pratinjau versi/data/validasi → dialog terbit → hasil terbit dengan penerbit/waktu → laporan pelanggan/PDF versi sama; versi berikutnya menampilkan perubahan dan pilihan membuka snapshot lama.
Tindakan, hasil dan batas: Admin hanya memantau dan menindaklanjuti bukti; tidak ada gerbang approval akhir. Dua kandidat sah boleh terbit. Kontak internal yang tidak diizinkan tidak masuk laporan/PDF. Revisi tidak mengulang SLA atau jendela dukungan.

## ALT-32 — Gagal layanan/berkas, konflik data dan konteks lintas pesanan
Induk: CUS-06, CUS-07, ADM-03, ADM-08, PAR-04.
Pemicu: Peta/jaringan/ekspor gagal, pesan/lampiran gagal, data diperbarui pihak lain atau referensi order/kanal tidak cocok.
Layar lanjutan: Error lokal yang menjaga bagian lain → retry dengan state draft/versi yang aman; konflik tampil Tinjau perubahan sebelum menyimpan; akses berkas/salah order ditolak → kembali ke konteks sah.
Tindakan, hasil dan batas: Composer kedua kanal terpisah. Pesan gagal tidak hilang atau terkirim dua kali pada retry. Unduh gagal tidak diberi toast sukses. Jangan membawa lampiran, pilihan area, assessment atau komponen refund milik order lain; backend harus menolak, UI memberi penjelasan tanpa bocor data.

## Contoh hubungan lintas role yang harus terlihat

- Pengganti gagal: CUS-07 laporan → CUS-06 permintaan pengganti → ADM-10 verifikasi/upaya → PAR-04 review hasil → ADM-08 usulan refund komponen → dialog persetujuan → CUS-06 tracking provider/hasil. Kedua akhir “terpenuhi dengan versi baru” dan “gagal lalu refund komponen” harus ada.
- Laporan terlambat: ADM-01/ADM-03 kendala → CUS-06 keputusan pelanggan → “refund penuh” menuju ADM-08 dan tracking pelanggan; “setujui tenggat baru” menuju detail dengan tenggat original dan baru → PAR-04 kerja/review → CUS-07 laporan terbit.
- Koreksi fakta: CUS-07 form → ADM-10 pemeriksaan → ADM-05 bukti diperbaiki → PAR-04 review dan penerbitan v2 → CUS-07 ringkasan perubahan/v1. Kuota pengganti tidak berubah.
- Mitra membatalkan konsultasi: PAR-05 pemberitahuan → ADM-09 koordinasi → CUS-08 keputusan → jadwal baru yang dikonfirmasi atau ADM-08 refund konsultasi → hasil akhir pelanggan. Laporan tetap tersedia dan kuota pelanggan utuh.
- Tawaran ditolak: PAR-02 penolakan → ADM-06 urutan penawaran ulang → PAR-02 milik mitra berikutnya → PAR-03 tugas aktif setelah diterima. Tampilan pelanggan tidak mengganti tenggat tanpa keputusan sah.

# 9B. Pemetaan seluruh 42 skenario penerimaan PRD

Gunakan tabel ini sebagai audit kelengkapan desain, bukan klaim implementasi backend. Skenario transaksi, konkurensi, webhook dan otorisasi server ditunjukkan melalui hasil/status/konflik yang relevan; aturan tersebut tetap memerlukan implementasi dan pengujian server. Jangan membuat UI yang berpura-pura telah membuktikan keamanan atau idempotensi hanya dari satu screenshot.

| Skenario | Jalur/halaman yang harus diperiksa | Hasil yang terlihat |
| --- | --- | --- |
| AC-01 | CUS-03, CUS-06, ALT-08 | Pilihan lintas kota sah; maksimum 3 properti total per order. |
| AC-02 | ALT-29, ALT-30 | Gagal budget/luas tetap gagal meskipun skor tinggi. |
| AC-03 | ALT-06, ALT-07 | Callback berulang menyisakan satu order/awal SLA; status aktual. |
| AC-04 | ALT-29 | Tidak ada konfirmasi: belum terkonfirmasi dan tidak dihitung minimum. |
| AC-05 | ALT-30 | POI tidak memadai: keterbatasan terlihat, skor tidak dikarang. |
| AC-06 | ALT-30 | Bobot 110%/negatif/metode berbeda: masalah spesifik dan terbit diblokir. |
| AC-07 | ALT-31 | Dua properti sah cukup untuk penerbitan; yang ketiga opsional. |
| AC-08 | ALT-10, ALT-13, ALT-14 | Satu properti sah tanpa perubahan disetujui: gagal minimum lalu refund penuh. |
| AC-09 | ALT-09 | Area melewati batas: tidak dipilih otomatis; alur refund penuh. |
| AC-10 | ALT-17, ALT-19 | Tersedia tinggal satu dalam 7 hari: permintaan/upaya pengganti dapat ditinjau. |
| AC-11 | ALT-18 | Pengganti kedua/di luar jendela: alasan dan riwayat; hak lain utuh. |
| AC-12 | ALT-03, ALT-32 | Laporan/PDF/lampiran pihak lain ditolak tanpa membocorkan objek. |
| AC-13 | ALT-15, ALT-31 | Versi baru dengan perubahan; snapshot lama tetap dapat dibaca. |
| AC-14 | ALT-08, ALT-32 | Peta gagal: daftar dan laporan tetap tersedia. |
| AC-15 | ALT-14 | Provider refund gagal: tindak lanjut; tidak menyebut dana sudah masuk. |
| AC-16 | ALT-11 | Terlambat: pilih refund/tenggat baru; belum memilih tanpa perpanjangan. |
| AC-17 | ALT-19, ALT-13 | Pengganti gagal: refund komponen memakai snapshot pembelian. |
| AC-18 | ALT-21 | Tepat 24 jam sah; hak reschedule dipakai setelah jadwal baru dikonfirmasi. |
| AC-19 | ALT-13, ALT-14 | Refund duplikat/tumpang tindih tidak menampilkan pengembalian ganda. |
| AC-20 | ALT-05, ALT-12, ALT-13 | Harga lama/kebijakan pembelian tetap menjadi dasar hak order lama. |
| AC-21 | ALT-01, ALT-03, CUS-03 | Login sebelum brief; pendaftaran tidak menaikkan role. |
| AC-22 | ALT-26, ALT-27 | Penolakan/expired memicu penawaran berikutnya; SLA tetap, eskalasi jika habis. |
| AC-23 | ALT-28 | Tawaran lama/konflik penerimaan ditolak; satu mitra aktif. |
| AC-24 | ALT-03, ALT-32 | Kanal/lampiran pelanggan dan internal terpisah sesuai izin. |
| AC-25 | ALT-31 | Mitra aktif menerbitkan setelah sah tanpa approval admin tambahan. |
| AC-26 | ALT-30, ALT-31 | Input berubah setelah review: minta review versi terbaru sebelum terbit. |
| AC-27 | ALT-15, ALT-16 | Koreksi fakta berbeda dari perubahan preferensi; kuota pengganti tidak berkurang. |
| AC-28 | ALT-12 | Pembatalan sebelum/sesudah mulai memakai log aktual dan snapshot komponen. |
| AC-29 | ALT-22, ALT-23 | Pengecualian late/no-show satu kali; kasus berulang perlu kebijakan/admin. |
| AC-30 | ALT-24 | Mitra batal/no-show: pilihan jadwal baru/refund konsultasi, kuota pelanggan utuh. |
| AC-31 | ALT-13, ALT-14 | Gateway menunggu approval admin; status proses tidak disamakan dana kembali. |
| AC-32 | ALT-20 | Usulan waktu tetap usulan sampai admin mencatat kesepakatan. |
| AC-33 | ALT-28, ALT-03 | Dicabut: akses operasional berakhir, atribusi/audit historis tetap. |
| AC-34 | ALT-21, ALT-22, ALT-24 | Kuota reguler, pengecualian dan akibat pembatalan mitra dibedakan. |
| AC-35 | CUS-02, ALT-04, ALT-05 | Beberapa order/konsep terpisah; kapasitas checkout global tetap berlaku. |
| AC-36 | ALT-29 | Banyak iklan satu unit tetap satu kandidat; unit berbeda tidak digabung keliru. |
| AC-37 | ALT-29 | Unit katalog untuk order baru membutuhkan verifikasi order baru. |
| AC-38 | ALT-29, ALT-31 | Katalog diperbarui: snapshot lama tetap; kontak internal tidak ikut diekspor. |
| AC-39 | ALT-03, ALT-32 | Referensi objek dari order lain ditolak, tidak ditautkan diam-diam. |
| AC-40 | ALT-13, ALT-14 | Refund komponen bersamaan/hasil belum pasti: saldo dan alokasi aman, perlu rekonsiliasi. |
| AC-41 | ALT-17, ALT-19, ALT-21 | Aksi konfirmasi ganda tidak menampilkan dua pemakaian hak. |
| AC-42 | ALT-07, ALT-15, ALT-19, ALT-31 | Revisi tidak mereset dukungan; pembayaran tambahan tidak mengulang SLA. |

Setiap alur alternatif di inventaris akhir harus menyebut ID ALT, state/frame yang dibuat, actor, halaman asal, tindakan, dan tujuan berikutnya. Gunakan status “belum dibuat” bila layar belum ada. Satu baris checklist atau paragraf aturan saja tidak memenuhi permintaan layar lanjutan. Backend-only diberi catatan implementasi server; bukan halaman palsu yang membocorkan detail internal.

# 10. Responsif, aksesibilitas dan motion

Buat desain desktop 1440 px untuk seluruh 35 halaman utama dan adaptasi mobile 390 px untuk setiap halaman. Periksa susunan tablet 768 px dan lebar minimum 360 px. Semua halaman memakai komponen/tema sama; mobile disusun khusus sesuai tugas, bukan desktop yang diperkecil.

Form satu kolom; tabel diubah menjadi daftar prioritas atau scroll lokal berlabel. Jangan membuat halaman melebar horizontal. Sidebar menjadi drawer. Action penting yang berada di rail desktop pindah dekat awal konten mobile. Laporan perbandingan boleh scroll di dalam container, sementara identitas kandidat dan tindakan tetap dapat dijangkau.

Gunakan dua tema melalui token bersama. Sertakan pratinjau tema gelap minimal pada dashboard pelanggan, detail area, laporan, dashboard admin, editor analisis, login dan konsultasi; warna pada halaman lain mengikuti kontrak token yang sama. Tema mempertahankan makna status.

Target sentuh minimal 44 px, focus terlihat, label input jelas, ikon tombol memiliki accessible name. Status memakai teks/ikon, bukan warna saja. Hormati reduced motion. Hover sekitar 120 ms, overlay 180–200 ms; motion mendukung feedback, tidak menyembunyikan informasi. Crossfade output pada landing opsional jika didukung. PDF dan print solid terang.

# 11. Cara mengerjakan dan kriteria selesai

Laksanakan dalam satu proyek dengan urutan internal ini: fondasi/komponen bersama → delapan publik/akun → sembilan pelanggan → dua belas admin → enam mitra → state pengecualian → adaptasi mobile/tema → audit keseluruhan. Urutan ini adalah tahapan internal dari satu brief, bukan permintaan menunggu prompt berikutnya.

Sebelum selesai, periksa secara nyata pada hasil desain:
1. Semua ID PUB-01–PUB-08, CUS-01–CUS-09, ADM-01–ADM-12, PAR-01–PAR-06 mempunyai halaman lengkap dan berbeda.
2. Landing, login, registrasi dan lupa/reset password tersedia; workspace semua role juga tersedia.
3. Ada entry, tindakan utama, hasil dan langkah berikutnya di setiap halaman; tidak ada halaman “coming soon”, isi lorem ipsum, card kosong atau menu utama tanpa tujuan.
4. Logo, Playfair Display/Poppins, palet, jarak, radius, sidebar, label/tone status dan nama objek konsisten.
5. Brief → checkout → pembayaran → area → pencarian/review → laporan → konsultasi dapat diikuti; exception refund/pengganti/keterlambatan tergambar.
6. Admin tidak menerbitkan laporan; mitra tidak melihat pembayaran/thread pelanggan atau menyetujui refund; pelanggan tidak melihat draf/internal atau data pelanggan lain.
7. Minimum 2/maksimum 3 properti total, deduplikasi, unknown, verifikasi per pesanan, bobot 100%, snapshot/versi dan izin berbagi kontak dipertahankan.
8. Harga publik belum ditetapkan; contoh pembayaran/refund diberi label simulasi; seluruh hitungan dan ringkasan cocok.
9. Usulan jadwal bukan konfirmasi, refund disetujui bukan dana diterima, laporan terbit bukan konsultasi selesai, dan koreksi tidak menghabiskan kuota pengganti.
10. Desktop/mobile terbaca, tidak tumpang tindih atau terpotong, dan tema gelap tetap jelas.
11. Seluruh ALT-01–ALT-32 mempunyai state/layar lanjutan yang dinamai, dengan pemicu, actor, keputusan, hasil dan koneksi akhir; bukan hanya disebut dalam teks.
12. Audit AC-01–AC-42 menyebut desain/state yang mewakilinya dan menandai bagian yang memerlukan pengujian server. Cabang keputusan yang berbeda mempunyai hasil akhir yang sesuai.

Hasil akhir harus berupa halaman UI yang sudah dibuat dan tersusun menurut role, beserta koneksi alur bila didukung. Setelah menghasilkan desain, berikan inventaris singkat ID halaman yang benar-benar selesai dan daftar keterbatasan yang masih nyata. Jika batas sesi atau jumlah output menghentikan proses, pertahankan seluruh hasil, sebutkan ID yang belum dibuat, dan jangan menyatakan 35 halaman lengkap bila belum lengkap.

Mulai menghasilkan desain LokasiQ lengkap sekarang dari brief ini.
