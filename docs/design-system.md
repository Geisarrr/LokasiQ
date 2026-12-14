# LokasiQ — Design System

> **Acuan visual final — 26 Oktober 2026:** pengguna menyetujui landing **Roundor + Warm Liquid Glass**. Lihat [DESIGN.md](../DESIGN.md) untuk spesifikasi final, pratinjau yang disimpan, serta aset referensi. Roundor menggantikan Playfair Display pada headline/judul section utama; Poppins tetap untuk isi dan kontrol. Aturan kaca pada dokumen final menggantikan ketentuan kaca terbatas di bawah. Rincian operasional dokumen ini tetap dipakai sepanjang sesuai dengan acuan final dan PRD.

**Versi:** 0.2  
**Tanggal:** 24 Oktober 2026  
**Cakupan:** aplikasi web pelanggan, admin, dan mitra; form akun/login; desktop dan mobile.  
**Acuan produk:** PRD aktif revisi 0.6. Dokumen ini mengatur fondasi dan komponen; urutan flow, struktur menu final, serta otorisasi tetap mengikuti PRD dan pembahasan flow berikutnya.

**Keputusan pengguna:** gaya classy; wordmark LokasiQ dengan simbol lokasi sederhana; tema terang dan gelap; Playfair Display untuk headline; Poppins untuk teks isi; palet espresso `#231815`, krem `#F7F4EF`, beige `#DFD7CB` dan aksen karamel `#A67C52`.

**Status:** baseline spesifikasi desain. Fondasi sudah diterapkan pada tambahan native Figma: 20 component master/variant, 71 variables dan 7 text styles. Struktur dan render perwakilan diperiksa pada 25 Oktober 2026; lihat `LokasiQ-Figma-Progress-2026-10-25.md`. Belum merupakan komponen aplikasi produksi. Ukuran, radius, token turunan dan pilihan ikon adalah keputusan pelaksanaan versi awal. Font Playfair Display dan Poppins beserta lisensi OFL tersedia dalam paket `design/figma-lokasiq/fonts`; artwork logo produksi final belum tersedia di repositori.

**Karakter visual:** tenang, presisi, berkelas dan mudah digunakan untuk bekerja. Headline berkarakter, isi terbaca, ruang antarelemen teratur, aksen karamel hemat, garis tipis dan material kaca lembut. Terapkan pada dashboard, formulir, tabel, peta serta laporan. Hero foto, slogan, kartu promosi dan headline besar pemasaran tidak menjadi pola workspace setelah login.

**Urutan acuan:** keputusan terbaru pengguna → aturan bisnis PRD → design system ini untuk visual/komponen → prompt desain lama. Penyebutan Manrope/Inter sebagai font utama dalam prompt lama telah digantikan oleh Playfair Display/Poppins; pilihan Charoe dan lime sebelumnya digantikan keputusan pengguna 24 Oktober 2026. Dokumen ini tidak menambah role, mengubah hak refund, atau menetapkan ulang flow yang masih akan dibahas.

## 1. Logo dan identitas aplikasi

### 1.1 Identitas

| Elemen | Ketentuan |
| --- | --- |
| Nama | `LokasiQ`; ejaan ini dipertahankan dalam teks, judul browser dan accessible name. |
| Logo utama | Simbol lokasi minimal di kiri + wordmark di kanan, susunan horizontal. |
| Simbol | Siluet pin lokasi sederhana dengan ruang negatif di tengah; satu warna, tanpa detail peta/cangkir kecil. Logo tidak menandakan lokasi properti terpilih atau status sukses. |
| Wordmark | Usulan awal Playfair Display SemiBold, kerning ditinjau manual. Bentuk glyph final mengikuti hasil peninjauan font, bukan logo yang dianggap sudah selesai. |
| Bentuk ringkas | Simbol saja untuk sidebar ringkas/favicon, dengan accessible name `LokasiQ`. |
| Artwork produksi | SVG final satu warna dan versi inverse setelah bentuk disetujui; gunakan berkas yang sama, bukan mengetik ulang logo dengan font berbeda. Belum dibuat oleh dokumen ini. |

### 1.2 Ukuran dan penempatan

- Susunan standar: simbol 28 px, jarak ke wordmark 8 px, tinggi visual wordmark sekitar 24 px. Batas minimum susunan lengkap: tinggi 24 px dan lebar sekitar 120 px, disesuaikan proporsi artwork final tanpa meregangkan.
- Clear space minimal setengah lebar simbol pada semua sisi. Jarak tepi sidebar mengikuti padding shell, minimal 16 px.
- Pada latar terang: espresso untuk wordmark dan simbol. Pada sidebar/tema gelap: putih hangat untuk wordmark, beige atau putih hangat untuk simbol.
- Pada bidang beige: gunakan espresso. Hindari wordmark beige di atas putih karena kontras rendah.
- Jangan memberi gradient, glow, bayangan tebal, distorsi, atau menempelkan badge status pada logo. Logo tetap sama untuk semua role.
- Logo yang menjadi tautan ke dashboard mempunyai focus ring dan nama tujuan yang jelas. Simbol dekoratif di dalam logo tidak dibaca ulang oleh screen reader.

## 2. Color palette dan tema

### 2.1 Warna merek

| Token | Nilai | Penggunaan |
| --- | --- | --- |
| `brand.espresso-deep` | `#231815` | Identitas, teks kuat, sidebar dan primary action pada tema terang. |
| `brand.espresso-card` | `#36241C` | Panel gelap dan lapisan sekunder. |
| `brand.warm-cocoa` | `#4A3528` | Kedalaman panel dan interaksi. |
| `brand.caramel-ochre` | `#A67C52` | Aksen visual, outline aktif dan penekanan; bukan warna teks kecil di atas putih. |
| `brand.soft-beige` | `#DFD7CB` | Border dekoratif, chip dan primary action pada tema gelap. |
| `brand.warm-canvas` | `#F7F4EF` | Kanvas terang dan teks pada bidang espresso. |
| `brand.pure-white` | `#FFFFFF` | Surface form, tabel dan laporan terang. |

Warna merek bukan kode keberhasilan. Tindakan `Pilih area` dan status `Pembayaran berhasil` memakai fungsi warna berbeda.

### 2.2 Token semantik terang–gelap

Gunakan token berdasarkan fungsi. Komponen membaca nama token yang sama pada kedua tema; jangan melakukan inverse warna secara otomatis.

| Token | Terang | Gelap | Penggunaan |
| --- | --- | --- | --- |
| `bg.canvas` | `#F7F4EF` | `#19120F` | Latar halaman kerja. |
| `bg.surface` | `#FFFFFF` | `#231815` | Card, form dan tabel. |
| `bg.subtle` | `#F1EBE3` | `#36241C` | Header tabel dan kelompok sekunder. |
| `bg.raised` | `#FFFFFF` | `#4A3528` | Menu, modal dan drawer. |
| `bg.hover` | `#EFE7DB` | `#49362B` | Hover item interaktif. |
| `bg.selected` | `#F3E5D6` | `#5A412D` | Baris/kartu dipilih, disertai tanda pilihan. |
| `text.primary` | `#231815` | `#F7F4EF` | Judul, label dan isi utama. |
| `text.secondary` | `#665449` | `#DFD7CB` | Keterangan pendukung. |
| `text.muted` | `#715E52` | `#C5B3A6` | Metadata, placeholder dan caption. |
| `text.link` | `#795332` | `#DFD7CB` | Tautan, dengan underline pada hover/focus atau di dalam paragraf. |
| `border.subtle` | `#DFD7CB` | `#634C3E` | Divider dekoratif dan batas card. |
| `border.control` | `#8F7B6C` | `#A68F7A` | Batas kontrol yang perlu dikenali. |
| `action.primary.bg` | `#231815` | `#DFD7CB` | Primary button dan checkbox/radio terpilih. |
| `action.primary.hover` | `#36241C` | `#EFE7DB` | Primary hover. |
| `action.primary.pressed` | `#4A3528` | `#CDBEAD` | Primary pressed. |
| `action.primary.fg` | `#FFFFFF` | `#231815` | Teks/ikon pada primary. |
| `action.danger.bg` | `#8C2D2B` | `#F3B0AA` | Tombol aksi berakibat membatalkan/mencabut, bila perlu penekanan kuat. |
| `action.danger.hover` | `#772422` | `#F6C5BF` | Danger hover. |
| `action.danger.pressed` | `#641D1C` | `#E99B94` | Danger pressed. |
| `action.danger.fg` | `#FFFFFF` | `#4B2623` | Teks/ikon pada danger. |
| `focus.ring` | `#795332` | `#DFD7CB` | Outline keyboard 2 px, offset 2 px dengan warna surface. |
| `sidebar.bg` | `#231815` | `#231815` | Sidebar pada kedua tema. |
| `sidebar.fg` | `#F7F4EF` | `#F7F4EF` | Teks sidebar. |
| `sidebar.muted` | `#C5B3A6` | `#C5B3A6` | Metadata akun/kelompok. |
| `sidebar.hover` | `#36241C` | `#36241C` | Hover navigasi sidebar. |
| `sidebar.active.bg` | `#DFD7CB` | `#DFD7CB` | Item aktif, dengan label dan indikator aktif. |
| `sidebar.active.fg` | `#231815` | `#231815` | Teks/ikon item aktif. |

`border.subtle` bukan batas tunggal untuk input yang harus dapat dikenali. Gunakan `border.control`, termasuk pada checkbox/radio belum dipilih. Pada primary espresso gunakan ikon putih; pada fill beige/karamel gunakan espresso agar bentuknya tetap jelas.

### 2.3 Warna status

| Status | Teks/ikon terang | Latar terang | Teks/ikon gelap | Latar gelap |
| --- | --- | --- | --- | --- |
| `success` | `#2D5A3F` | `#EAF1EB` | `#A9D7B6` | `#203B2A` |
| `warning` | `#885014` | `#FFF1DA` | `#F1C98A` | `#49341E` |
| `danger` | `#8C2D2B` | `#FAECE8` | `#F3B0AA` | `#4B2623` |
| `info` | `#3A5A6D` | `#EBF1F4` | `#B7D3E1` | `#243741` |
| `neutral` | `#665449` | `#F1EBE3` | `#DFD7CB` | `#49362B` |

Setiap badge/alert memakai teks dan bila berguna ikon; warna tidak menjadi satu-satunya pembeda. Peringatan tidak dipakai sekadar karena pengguna menunggu proses yang normal; lihat pemetaan status pada bagian 8.

### 2.4 Perilaku tema

- Sediakan pemilih `Terang`, `Gelap`, `Ikuti perangkat` pada pengaturan tampilan. `Ikuti perangkat` adalah aturan pemilihan salah satu dari dua tema, bukan tema ketiga.
- Kunjungan pertama mengikuti perangkat; pilihan eksplisit pengguna disimpan dan menang atas perubahan perangkat sampai pengguna kembali memilih `Ikuti perangkat`.
- Tema berlaku sama pada pelanggan/admin/mitra; role hanya memengaruhi isi dan izin. Pergantian tema tidak menghapus draf, filter, pilihan peta, posisi fokus atau state modal.
- Terapkan tema sebelum paint awal untuk mengurangi kilatan. Hormati preferensi saat halaman dibuka ulang; sediakan pilihan yang dapat dijalankan keyboard.
- Grafik/pin memakai warna tema serta label/nomor. Bila basemap hanya tersedia dalam tema terang, pertahankan basemap asli dan kontrol kontras dengan pemisah yang jelas; jangan menggelapkan tile menggunakan filter CSS yang menghilangkan label/atribusi.
- PDF dan print menggunakan versi terang dengan permukaan solid, terlepas dari tema layar.

### 2.5 Kontras dan batas verifikasi

Target teks normal minimal **4.5:1**, teks besar minimal **3:1**, serta informasi visual penting pada kontrol/indikator minimal **3:1** terhadap latar yang relevan. Teks besar mengacu pada sekitar 24 CSS px reguler atau 18.67 CSS px bold, bukan sekadar elemen bernama heading. Untuk Playfair Display pada ukuran kecil/dekoratif, tetap pilih bobot yang terbaca dan target kontras lebih kuat. [W3C: kontras teks](https://www.w3.org/WAI/WCAG22/Understanding/contrast-minimum.html), [kontras nonteks](https://www.w3.org/WAI/WCAG22/Understanding/non-text-contrast.html).

Pemeriksaan numerik warna solid dicatat di bagian 10.9. Rasio tidak membuktikan aksesibilitas seluruh halaman; komposit kaca, foto, state hover, outline, glyph font dan interaksi harus diperiksa pada hasil render. Pemakaian transparansi pada tabel/form tidak boleh mengurangi keterbacaan. Placeholder bukan pengganti label.

## 3. Typography

### 3.1 Keluarga font

| Fungsi | Font | Bobot awal | Aturan |
| --- | --- | --- | --- |
| Headline halaman dan bagian utama | **Playfair Display** | SemiBold 600 / Bold 700 | Judul singkat dengan line-height lapang; tidak dipakai sebagai font tabel/input. |
| Isi, label, tabel, navigasi, tombol, judul card kecil | **Poppins** | Regular 400, Medium 500, SemiBold 600 | Konsisten pada kedua tema dan semua role. |
| Wordmark | Playfair Display SemiBold sebagai usulan artwork | 600 | Peninjauan kerning/glyph manual sebelum artwork final. |
| Fallback sementara | `Georgia, serif` untuk heading; `system-ui, sans-serif` untuk body | Sesuai kebutuhan | Nyatakan bila font utama belum termuat. |

Playfair Display mengikuti ZIP yang dikonfirmasi pengguna pada 24 Oktober 2026. Periksa ejaan `LokasiQ`, angka dan tanda baca pada render nyata. Judul workspace memakai sentence case; tracking lebar dan uppercase hanya untuk label pendek atau materi publik bila terbaca. Poppins tetap dipakai pada angka, form, tabel dan navigasi. Jangan faux bold.

### 3.2 Skala teks

Ukuran ditulis `font-size / line-height`, dalam px sebagai referensi desain; implementasi menggunakan rem dan tetap dapat diperbesar pengguna.

| Token | Font/bobot | Desktop | Mobile | Pemakaian |
| --- | --- | --- | --- | --- |
| `type.page-title` | Playfair Display SemiBold 600 | 32 / 40 | 28 / 36 | Judul halaman kerja, umumnya satu H1. |
| `type.section-title` | Playfair Display SemiBold 600 | 24 / 32 | 24 / 32 | Bagian utama seperti Perbandingan Properti. |
| `type.panel-title` | Poppins SemiBold 600 | 18 / 28 | 18 / 28 | Modal, card dan drawer kecil; tetap heading semantik yang sesuai. |
| `type.body` | Poppins Regular 400 | 16 / 24 | 16 / 24 | Isi utama, paragraf dan pesan. |
| `type.body-sm` | Poppins Regular 400 | 14 / 22 | 14 / 22 | Tabel, deskripsi padat dan metadata penting. |
| `type.label` | Poppins Medium 500 | 14 / 20 | 14 / 20 | Label form, tab, navigasi dan tombol. |
| `type.caption` | Poppins Regular 400 | 12 / 18 | 12 / 18 | Keterangan sekunder yang tidak menjadi satu-satunya sumber informasi penting. |
| `type.metric` | Poppins SemiBold 600 | 28 / 36 | 24 / 32 | Angka ringkasan tugas/skor, dengan label/satuan. |

- Tracking default 0; page title dapat memakai `-0.01em` setelah ditinjau. Jangan memberi letter-spacing besar pada body/tabel atau memakai thin weight untuk teks informasi.
- Judul halaman maksimal dua baris; teks tidak dipotong untuk menyembunyikan identitas pesanan. Panjang paragraf nyaman sekitar 60–75 karakter, bukan seluruh lebar dashboard.
- ID, uang, waktu, luas dan bobot memakai Poppins. Gunakan tabular numerals **jika tersedia pada font yang dimuat**; jika tidak, sejajarkan dengan kolom/aturan tata letak, jangan mengklaim fitur font tersedia.
- Format: `Rp168.000.000 / tahun`, `40 m²`, `500 m`, `1 km`, `30 menit`, `19 Okt 2026, 14.00 WIB`. Input angka dan tampilan terformat dipisahkan agar editing tidak membingungkan.
- Harga jasa belum ditetapkan tampil `Belum ditetapkan` atau placeholder desain, bukan `Rp0`. Skor/data belum tersedia ditulis `Belum tersedia`, bukan angka nol.

### 3.3 Kesiapan font

Playfair Display dan Poppins dipilih mengikuti ZIP. Pada Figma gunakan keluarga asli yang tersedia di editor. Untuk web, sediakan berkas font yang sah atau sumber resmi, pastikan metadata family/weight, dan gunakan font-display swap. Jangan mengklaim font sudah termuat sebelum render diperiksa. Font asli dan lisensi tersedia pada `design/figma-lokasiq/fonts`. Artwork logo final tetap belum tersedia.

## 4. Iconography

### 4.1 Gaya dan ukuran

Gunakan **Lucide outline** sebagai keluarga ikon UI yang diusulkan, tersedia sebagai SVG dan dapat dipakai lintas frontend. Detail kemampuan pustaka mengikuti [dokumentasi Lucide](https://lucide.dev/guide/). Nama ikon disesuaikan dengan versi terpasang; makna dan gayanya harus tetap sama.

| Ukuran | Pemakaian |
| --- | --- |
| 16 px | Inline pada badge/metadata bila diperlukan. |
| 20 px | Tombol, input, nav dan aksi baris; ukuran utama. |
| 24 px | Ikon section/empty state kecil dan kontrol penting. |
| 32 px | Ilustrasi sederhana empty state; bukan pengganti judul. |

Stroke standar 2 px pada grid 24, ujung membulat, satu warna melalui `currentColor`. Jangan mencampur emoji, ikon filled dan outline sebagai sistem navigasi. Ikon informatif mengikuti token teks/status, bukan dekorasi beige pada setiap baris.

### 4.2 Pemetaan makna

| Makna | Bentuk/nama acuan |
| --- | --- |
| Dashboard | LayoutDashboard |
| Pesanan | ClipboardList |
| Area/peta | Map / MapPin |
| Properti | Building2 |
| Laporan | FileText |
| Konsultasi/jadwal | CalendarDays |
| Percakapan | MessageSquare |
| Mitra/penugasan | Users |
| Pembayaran/refund | CreditCard / RotateCcw, selalu disertai label konteks |
| Koreksi/edit | Pencil |
| Sumber/tautan luar | ExternalLink |
| Theme | Sun / Moon |
| Berhasil/peringatan/gagal | CircleCheck / TriangleAlert / CircleX |
| Proses | LoaderCircle; label proses tetap ada |

Ikon dekoratif di samping label tidak dibaca ulang. Tombol berikon saja wajib memiliki accessible name, tooltip yang juga muncul saat focus, dan target sentuh minimal 44 × 44 px. Ikon `X` harus menyebut `Tutup dialog` atau konteksnya, bukan hanya `X`. Simbol logo merupakan identitas tersendiri, bukan ikon status pin peta.

## 5. Button

### 5.1 Varian

| Varian | Tampilan | Contoh penggunaan |
| --- | --- | --- |
| Primary | Espresso + putih pada terang; beige + espresso pada gelap. Tanpa glow. | Simpan Kebutuhan, Konfirmasi Pilihan, Terbitkan Laporan. |
| Secondary | Surface + teks utama + border control. | Kembali, Lihat Detail, Pratinjau. |
| Tertiary/ghost | Tanpa border/fill default; teks utama, bg hover ketika interaktif. | Tutup panel, aksi sekunder ringan. |
| Link | Token link dan underline yang jelas dalam konten teks. | Lihat sumber, Baca ketentuan. |
| Danger | Token action danger; dapat memakai versi teks/outline bila aksinya sekunder. | Cabut Penugasan, Batalkan Pesanan setelah konfirmasi. |
| Icon button | Ukuran visual 36–44 px, hit area minimal 44 × 44 px. | Buka filter, Unduh, Tutup. |

Satu primary dominan per area tugas. Persetujuan refund dapat memakai primary karena merupakan persetujuan prosedural, dengan ringkasan nominal/konsekuensi sebelum eksekusi; merah tidak dipakai untuk semua transaksi keuangan. Menavigasi ke halaman memakai link; mengirim form atau mengubah state memakai button.

### 5.2 Ukuran

| Ukuran | Tinggi visual | Padding horizontal | Teks | Ikon/gap |
| --- | --- | --- | --- | --- |
| Small | 36 px | 12 px | 14 / 20, 500 | 16 px / 8 px |
| Default | 44 px | 16 px | 14 / 20, 500 | 20 px / 8 px |
| Large | 48 px | 20 px | 16 / 24, 500 | 20 px / 8 px |

Radius 12 px untuk kontrol; primary/secondary boleh pill mengikuti ZIP. Small hanya untuk desktop padat dengan hit area minimal 44 px yang tidak bertumpang tindih; mobile memakai tinggi minimal 44 px. Label tidak memakai uppercase berjarak lebar. Label menjelaskan aksi: `Kirim Rekomendasi`, bukan `OK` untuk tindakan penting.

### 5.3 State

| State | Ketentuan |
| --- | --- |
| Default | Warna/token varian; tujuan aksi dapat dipahami. |
| Hover | Primary memakai primary.hover; secondary/ghost memakai bg.hover. Tidak ada scaling/bounce. |
| Focus-visible | Outline 2 px + offset 2 px, terlihat di kedua tema dan tidak terpotong container. |
| Pressed | Primary memakai primary.pressed; varian lain mendapat tint lebih kuat. |
| Loading | Lebar tetap, spinner + label seperti `Menyimpan…`; cegah pengiriman ganda dan umumkan status. |
| Disabled | Bg.subtle + text.muted, tidak seluruh grup diturunkan opacity; sertakan alasan di dekat kontrol bila syarat belum terpenuhi. |
| Success/error | Umpan balik pada form/alert terkait; button tidak menjadi satu-satunya tempat melihat hasil. |

Jangan memberi toast `Berhasil` bila aksi tidak terjadi. Izin yang tidak dimiliki role tidak cukup dilindungi button disabled; tindakan harus diotorisasi server, dan tampilannya mengikuti konteks (disembunyikan atau dijelaskan).

## 6. Form input

### 6.1 Anatomi dan ukuran bersama

Susunan: **label → kontrol → bantuan/satuan → pesan error**. Label Poppins 14/20 Medium, gap label–kontrol 8 px, kontrol–bantuan 6 px, gap antarfield 20–24 px. Tandai `Wajib` atau `Opsional` secara konsisten; jangan mengandalkan bintang/warna saja.

- Text input/select visual tinggi 44 px, padding horizontal 12 px, radius 12 px, teks 16/24 untuk menghindari kebutuhan teks kecil pada mobile. Textarea minimal 120 px dan dapat bertambah tinggi.
- Bg.surface + text.primary + border.control. Hover mempertahankan batas jelas. Focus menambah ring tanpa mengubah ukuran. Error memakai border status danger dan pesan teks; focus ring tetap dapat terlihat.
- Read-only masih terbaca/dapat dipilih dan menjelaskan alasan terkunci. Disabled hanya ketika interaksi memang tidak tersedia, disertai penjelasan; keduanya bukan state yang sama.
- Validasi setelah field pernah disentuh/blur atau submit; jangan menampilkan error sejak field kosong pertama kali dibuka. Error server mempertahankan isian; ringkasan error mengarah ke field bermasalah.
- Nama atribut/implementasi aksesibilitas: label terhubung ke input, hint/error melalui described-by, invalid ditandai, error tidak diumumkan setiap ketukan.

### 6.2 Jenis kontrol yang digunakan

| Kontrol | Ketentuan | Contoh LokasiQ |
| --- | --- | --- |
| Text/email/password | Ikon opsional; password dapat diperlihatkan dengan nama aksi `Tampilkan/Sembunyikan kata sandi`. Paste/password manager tetap bekerja. | Akun dan login, judul rencana. |
| Textarea | Counter hanya bila ada batas aktual; bantuan menjelaskan isi yang diperlukan. | Klarifikasi/koreksi, alasan penolakan dan catatan internal. |
| Currency/number | Prefix `Rp` dan satuan selalu terlihat; format tampilan tidak mengubah nilai mentah menjadi ambigu. Tidak ada spinner kecil sebagai satu-satunya cara editing. | Sewa per tahun, luas m², bobot %. |
| Select | Single choice sederhana; placeholder bukan nilai yang sudah dipilih. | Konsep, tipe sumber, status filter. |
| Searchable select | Untuk katalog panjang; dukung search, empty, loading dan retry; pilihan tidak hilang bila query berubah. | Kota/area/mitra. |
| Checkbox | Banyak pilihan independen; ukuran glyph 20 px di target klik min. 44 px; label juga dapat diklik. | Area pilihan, kriteria, persetujuan ketentuan. |
| Radio | Pilih tepat satu dari kelompok; label lengkap dengan penjelasan singkat. | Takeaway/dine-in, pilihan refund atau tenggat baru. |
| Toggle | Hanya preferensi on/off yang langsung dan dapat dibalik. Selalu mempunyai label dan status. | Terima tawaran mitra; bukan persetujuan refund/publikasi. |
| Date/time picker | Input manual + kalender yang dapat dioperasikan keyboard, format lokal, waktu WIB dan alasan slot tidak tersedia. | Usulan konsultasi dan tenggat baru. Memilih slot belum berarti jadwal terkonfirmasi. |
| File attachment | Nama, tipe, ukuran, proses upload, hapus/retry dan audience terlihat. Jenis/ukuran maksimum mengikuti konfigurasi aktual, bukan angka rekaan dalam UI. | Bukti verifikasi/koreksi dan pesan. |
| Filter/search | Placeholder spesifik, clear action, jumlah filter aktif, reset; filter tidak mengubah data sumber. | Pesanan, properti, tawaran dan kasus refund. |

### 6.3 Pola khusus LokasiQ

- **Wajib vs preferensi:** gunakan label pilihan yang menjelaskan dampak; jangan menyamakan preferensi dengan hard filter. Perubahan setelah bayar memakai permintaan perubahan, bukan edit diam-diam.
- **Bobot:** input angka dan total live; `Total 100%` disertai teks. Total tidak sah/data wajib kurang menampilkan alasan publikasi diblokir, bukan hanya button abu-abu.
- **Draf:** tampilkan `Menyimpan…`, `Draf tersimpan`, atau `Gagal menyimpan — Coba lagi`. Waktu simpan yang sebenarnya tidak digantikan klaim otomatis.
- **Login:** email, password, bantuan kesalahan, tautan reset dan tombol Masuk memakai komponen di atas; error autentikasi dapat berbunyi `Email atau kata sandi belum sesuai. Coba lagi.` Tema dan font sama dengan workspace, tanpa hero pemasaran.
- **Persetujuan penting:** checkbox/radio + ringkasan konsekuensi dan tindakan eksplisit. Toggle bukan pola untuk menyetujui nominal refund atau tenggat pelanggan.

## 7. Navigation

### 7.1 Shell aplikasi

| Bagian | Ukuran awal | Aturan |
| --- | --- | --- |
| Sidebar desktop | Lebar 240 px; ringkas 72 px bila perlu | Identitas, kelompok menu, current page dan profil. Bg.sidebar pada kedua tema. |
| Topbar | Tinggi min. 64 px | Breadcrumb/judul konteks, notifikasi, profil/pengaturan tema; bukan navbar marketing. |
| Item sidebar | Tinggi min. 44 px; gap ikon–label 12 px | Label Poppins 14/20 Medium; active memakai warna dan aria-current/indikator. |
| Breadcrumb | 14/20 | Tampilkan induk dan objek saat ini; objek panjang wrap/ellipsis dengan nama lengkap tetap dapat diakses. |
| Tabs | Tinggi min. 44 px; underline 2 px pada aktif | Untuk panel dalam halaman; active bukan hanya warna. Arrow-key navigation sesuai pola tab. |
| Stepper | Teks tahap + nomor/status | Untuk wizard brief, dapat kembali ke tahap yang tersedia tanpa hilang data. Bukan representasi palsu proses backend. |

Sidebar menunjukkan menu sesuai izin. Makna, urutan menu dan landing route final ditentukan pada pembahasan flow; contoh `Pesanan`, `Laporan`, `Konsultasi` bukan keputusan baru bahwa semua harus menjadi halaman/menu terpisah. Role terlihat pada profil; pelanggan tidak mempunyai role switch produk. Pratinjau role saat prototyping berada di luar navigasi produk.

### 7.2 Responsif dan interaksi

- Di bawah lebar 1024 px, sidebar menjadi drawer, bukan panel yang menyisakan ruang kerja sempit. Pemicu min. 44 px dengan label. Drawer dapat ditutup Escape/tombol, mengelola fokus, dan mengembalikannya ke pemicu.
- Bottom navigation bukan default versi awal; gunakan drawer pada mobile untuk konsistensi. Jika kelak ditambahkan, maksimal empat tujuan utama setelah flow mobile disepakati; jangan menjalankan dua navigasi utama yang saling menduplikasi.
- Tab yang panjang dapat scroll lokal dengan indikator, bukan mengecilkan teks. Pergantian tab mempertahankan isian/draf atau memberi peringatan kehilangan perubahan yang nyata.
- Unsaved changes hanya memunculkan dialog bila ada perubahan yang belum disimpan. Halaman sebelumnya tetap dapat dicapai; browser back/forward tidak kehilangan konteks pesanan.
- Aksi peta mempunyai padanan daftar. Penanda terpilih dan fokus keyboard dibedakan agar pengguna tahu mana yang sedang dipilih dan mana yang sedang difokuskan.

## 8. Komponen informasi

### 8.1 Card, list, avatar

| Komponen | Ukuran/anatomi | Aturan |
| --- | --- | --- |
| Card informasi | Surface, border subtle 1 px, radius 12 px, padding 20–24 px | Judul, isi, metadata, aksi terpisah. Bukan seluruh card berisi tombol bersarang yang membingungkan. |
| Card pesanan | ID, nama rencana, konsep, tahap, deadline WIB, next action | Nilai konsisten dengan detail order. Tidak memakai foto hero. |
| Card properti | Thumbnail bila ada, nama unit, sewa/tahun, luas, verifikasi, kesesuaian, aksi detail/pilih | Properti sama dari beberapa iklan tetap satu unit. Placeholder foto tidak menyiratkan foto lokasi nyata. |
| Card area | Nama zona, alasan, sumber/keterbatasan, ringkasan indikator, pilihan | Kartu pilihan multi memakai checkbox; satu pilihan memakai radio. Selection state sinkron dengan peta. |
| Metric ringkas | Poppins metric + label + konteks | Angka berasal dari data tugas, bukan grafik pendapatan/testimoni dekoratif. |
| List | Judul, metadata, status, aksi; divider subtle | Minimal target baris interaktif 44 px, padding nyaman; informasi panjang dapat wrap. |
| Avatar | 32 px default, 40 px profil, 24 px tabel | Inisial jika foto tidak tersedia; role berupa teks terpisah, bukan mengandalkan warna avatar. |

### 8.2 Badge status dan bahasa status

Badge Poppins 12/18 Medium, min. tinggi visual 24 px, padding horizontal 8 px, gap ikon 4 px, radius pill. Badge informatif tidak terlihat seperti tombol. Bila interaktif, gunakan chip/filter dengan semantik dan hit area tersendiri.

| Objek | Status contoh dari PRD | Tone |
| --- | --- | --- |
| Pesanan | Draf | Neutral |
| Pesanan | Menunggu pilihan area | Warning bila perlu tindakan customer, dengan tombol tindakan terpisah |
| Pesanan | Menyiapkan area / Pencarian properti / Review mitra | Info; normal sedang diproses |
| Pesanan | Laporan terbit | Info pada ringkasan pengerjaan; bukan klaim seluruh hak layanan selesai |
| Payment | Menunggu pembayaran | Warning bila perlu tindakan, info bila menunggu pemeriksaan normal |
| Payment | Pembayaran berhasil terverifikasi / Gagal | Success / Danger |
| Listing | Belum terkonfirmasi / Tersedia terkonfirmasi / Tidak tersedia | Warning / Success / Neutral, dengan waktu verifikasi; bukan jaminan kondisi fisik |
| Tawaran mitra | Ditawarkan / Diterima / Ditolak atau kedaluwarsa | Info / Success / Neutral; warning hanya bila perlu tindakan/eskalasi |
| Laporan | Draf / Perlu perbaikan / Terbit | Neutral / Warning / Success pada objek publikasi |
| Konsultasi | Menunggu koordinasi / Diusulkan / Terkonfirmasi / Selesai | Info / Info / Success / Success, label membedakan jadwal dengan sesi terlaksana |
| Refund | Menunggu persetujuan / Diproses penyedia / Berhasil / Perlu tindak lanjut | Warning / Info / Success / Danger |
| Dukungan | Diajukan / Diverifikasi / Pencarian / Terpenuhi / Tidak memenuhi syarat | Info / Info / Info / Success / Neutral dengan alasan |
| Deadline | Terlewat dan perlu keputusan | Danger + tanggal asli + langkah berikutnya |

Nama akhir mengikuti state domain PRD, bukan warna. Refund disetujui tidak sama dengan uang masuk; report terbit tidak sama dengan consultation selesai. Bila satu order memuat beberapa objek, tampilkan status masing-masing dengan label `Pembayaran`, `Laporan`, `Konsultasi`; jangan merangkum semuanya dalam badge `Selesai`.

### 8.3 Tabel dan perbandingan

- Header Poppins 14/20 Medium, body 14/22; padding sel horizontal 16 px, tinggi baris minimum 56 px nyaman / 48 px padat. Tinggi dapat bertambah untuk wrap. Mobile memakai density nyaman dan target kontrol min. 44 px.
- Judul halaman, pencarian/filter, jumlah hasil, tabel dan pagination memiliki urutan yang konsisten. Sorting menampilkan arah dan accessible state; pagination menyebut halaman/rentang yang benar.
- ID/nama rata kiri, angka/uang rata kanan, status rata kiri. Header menyebut satuan; total tidak mencampur harga sewa bulanan dan tahunan.
- Hover bg.hover, selected bg.selected + checkbox/penanda; selection bukan satu-satunya cara membuka detail. Aksi baris penting punya label; menu tambahan tidak menyembunyikan aksi yang paling sering dipakai.
- Loading mempertahankan geometri kolom; empty tidak dicampur dengan error. `Tidak ada hasil filter` menawarkan Reset Filter, berbeda dengan `Belum ada pesanan` yang menawarkan membuat kebutuhan.
- Mobile: kolom prioritas ID/nama, status dan next action tetap terlihat. Gunakan list/card alternatif atau scroll horizontal lokal dengan petunjuk; halaman keseluruhan tidak boleh melebar.
- Perbandingan properti memakai indikator/kriteria pada baris dan 2–3 kandidat pada kolom; cell berisi nilai + satuan, status data atau alasan. Missing ditulis `Belum tersedia`; skor seri tetap setara. Jangan memakai heatmap warna sebagai satu-satunya penjelasan.

### 8.4 Peta, timeline, percakapan dan berkas

| Pola | Ketentuan khusus |
| --- | --- |
| Pin kandidat | Nomor dan nama yang sesuai kartu; warna aktif espresso/karamel dengan label yang kontras dan outline. Selected, focus dan status ketersediaan dibedakan melalui bentuk/label, bukan hanya warna. |
| Zona/radius | Zona terkurasi dibedakan dari batas administratif. Radius 500 m/1 km adalah garis lurus, bukan rute/waktu tempuh. Legenda dan atribusi sumber tetap terlihat. |
| Panel peta | Header/toolbar boleh kaca; kontrol berkontras solid. Daftar alternatif dan pesan gagal peta selalu tersedia. |
| Timeline | Waktu WIB, pelaku, tahap, hasil/aksi berikutnya. Progress bar tidak memakai persentase jika tidak ada dasar kuantitatif. Tenggat awal tidak hilang saat tenggat baru disepakati. |
| Chat/komentar | Avatar/penulis, audience, waktu, isi dan status kirim. Composer customer–admin terpisah dari internal admin–mitra; draft/lampiran tidak berpindah kanal diam-diam. |
| Lampiran | Nama, metadata, audience, akses dan proses download/upload. URL berkas tetap diotorisasi server. Preview internal tidak otomatis menjadi isi PDF pelanggan. |
| Snapshot laporan | Label versi, tanggal publikasi, alasan revisi, sumber/asumsi. Data katalog terbaru tidak menulis ulang versi lama. PDF solid mempertahankan versi yang sama. |

## 9. Feedback pengguna

### 9.1 Alert, notifikasi dan toast

| Pola | Anatomi dan perilaku |
| --- | --- |
| Inline field error | Pesan konkret setelah kontrol; sebut apa yang perlu diperbaiki, pertahankan input. |
| Alert halaman/panel | Ikon, judul singkat, penjelasan, tindakan bila ada. Menggunakan pasangan status; tidak menghilang otomatis untuk masalah yang belum selesai. |
| Toast | Hasil aksi singkat seperti `Draf tersimpan`; awal 5 detik, pause saat focus/hover. Informasi penting juga tersedia di halaman/riwayat. Bukan satu-satunya pesan error atau bukti refund. |
| Notifikasi dalam aplikasi | Judul aksi, order terkait, waktu, status baca; membuka objek yang diizinkan. Tidak mengandung data sensitif yang tidak perlu bagi penerima. |

Status normal diumumkan dengan pola status live yang tidak menginterupsi berlebihan. Gunakan pengumuman mendesak hanya untuk error yang memerlukan perhatian segera; jangan membaca ulang semua tabel ketika satu angka berubah.

### 9.2 Modal dan drawer

- Modal untuk keputusan terfokus: judul jelas, alasan, konsekuensi, primary spesifik dan batal yang mudah ditemukan. Lebar awal 480 px, sampai 640 px untuk pemeriksaan rincian; max-height viewport dikurangi 48 px dan scroll pada isi.
- Drawer desktop 480–640 px untuk detail/verifikasi tanpa kehilangan daftar. Pada mobile gunakan panel penuh dengan tombol tutup jelas. Form panjang lebih sesuai halaman/detail penuh daripada dialog yang bertumpuk.
- Saat dibuka fokus masuk ke judul/elemen aman, tetap di dialog, Escape/tutup tersedia bila aman, lalu kembali ke pemicu. Klik backdrop tidak membuang form berubah tanpa penjelasan. Dialog berisiko tinggi tidak otomatis memfokuskan tombol destructive.
- Konfirmasi menerbitkan: versi, jumlah kandidat, hasil validasi dan konsekuensi. Konfirmasi refund: order, dasar, komponen/nominal, riwayat/alokasi dan tindakan `Setujui Refund`. Menyetujui belum berarti provider selesai.
- Alasan button diblokir berada dalam dialog/halaman, bukan hanya tooltip. Konfirmasi tidak menyetujui hak atau tenggat atas nama customer.

### 9.3 Loading, empty dan error

| State | Pemakaian | Teks/tindakan contoh |
| --- | --- | --- |
| Loading awal | Skeleton sesuai struktur konten, tidak menggeser halaman | `Memuat pesanan…` |
| Aksi berlangsung | Spinner kecil, label spesifik, cegah duplicate submit | `Mengirim rekomendasi…` |
| Empty pertama | Ikon sederhana, judul, alasan, satu tindakan relevan | `Belum ada rencana lokasi` → `Buat Rencana Baru` |
| Empty filter | Hasil kosong dari pencarian/filter, bukan database kosong | `Tidak ada pesanan yang cocok` → `Reset Filter` |
| Error jaringan | Data/isian yang ada tetap terlihat bila aman | `Pesanan belum berhasil dimuat. Coba lagi.` |
| Sebagian layanan gagal | Bagian lain tetap dapat dipakai | `Peta belum tersedia. Gunakan daftar area.` |
| Akses ditolak | Jelaskan batas akses tanpa membocorkan data objek | `Kamu tidak memiliki akses ke pesanan ini.` → `Kembali ke Pesanan` |
| Sesi habis | Arahkan masuk kembali dan lindungi data akun | `Sesi berakhir. Masuk kembali untuk melanjutkan.` |
| Konflik/perubahan data | Hindari menimpa versi yang lebih baru | `Data telah diperbarui. Tinjau perubahan sebelum melanjutkan.` |
| Refund bermasalah | Status aktual dan tindak lanjut, bukan pesan uang kembali | `Pengembalian dana perlu ditindaklanjuti admin.` |

### 9.4 Prinsip copy dan state layanan

- Bahasa Indonesia jelas dan sopan, nama aksi menggunakan kata kerja. Gunakan `Kamu` dalam bantuan umum bila perlu; label operasional ringkas tetap netral. Hindari janji sukses usaha.
- Jelaskan `Verifikasi jarak jauh`, `Skor kesesuaian`, `Data belum tersedia`, `Menunggu persetujuan admin`; jangan menggantinya dengan klaim kepastian yang lebih kuat.
- Draf/fixture diberi label `Data contoh — bukan rekomendasi aktual` pada prototype. Jangan menyisipkan label debug/ID database ke UI produksi kecuali membantu pelacakan order.
- Hak reschedule biasa, pengecualian pelanggan dan satu upaya pengganti properti merupakan tiga hal berbeda; komponen kuota harus menyebut jenis, sisa hak, syarat dan batas waktunya.
- Pilihan/konfirmasi customer harus eksplisit; tema visual tidak mengubah kebijakan atau otoritas role.

## 10. Layout dan ukuran

### 10.1 Spacing, grid dan density

| Token | Nilai | Pemakaian umum |
| --- | --- | --- |
| `space.1` | 4 px | Gap ikon kecil/metadata. |
| `space.2` | 8 px | Gap label/kontrol dan ikon/tombol. |
| `space.3` | 12 px | Padding kecil dan jarak elemen terkait. |
| `space.4` | 16 px | Padding mobile dan gap grid minimum. |
| `space.5` | 20 px | Padding card ringkas/field group. |
| `space.6` | 24 px | Padding card standar, jarak field/section terkait. |
| `space.8` | 32 px | Margin halaman desktop dan jarak antarsection. |
| `space.10` | 40 px | Ruang pemisah kelompok besar bila diperlukan. |
| `space.12` | 48 px | Pemisah utama, bukan padding setiap card. |

Grid dasar 4 px dengan ritme utama 8 px. Pelanggan menggunakan density nyaman, admin/mitra dapat memakai tabel padat; keluarga font, radius, status dan makna komponen tetap sama. Kepadatan tidak boleh mengurangi target sentuh atau menyembunyikan isi penting.

| Viewport | Susunan | Padding halaman / gap |
| --- | --- | --- |
| 360–767 px | Satu kolom, sidebar drawer | 16 px / 16 px |
| 768–1023 px | Satu/dua kolom sesuai konten, sidebar drawer | 24 px / 24 px |
| ≥1024 px | Sidebar + workspace; grid sampai 12 kolom | 32 px / 24 px |

Periksa 360, 390, 768 dan 1440 px. Breakpoint bukan deteksi perangkat; konten menentukan kapan harus wrap. Form satu kolom umumnya max-width 720 px, area baca sekitar 760 px, laporan/tabel dapat lebih lebar sampai 1440 px area konten. Hindari fixed height untuk card/body yang membuat teks terpotong. Perbesaran teks/zoom tidak menghilangkan kontrol penting.

### 10.2 Radius dan stroke

| Token | Nilai | Pemakaian |
| --- | --- | --- |
| `radius.sm` | 6 px | Detail/segmented item kecil. |
| `radius.control` | 12 px | Input dan button. |
| `radius.card` | 16 px | Card, panel dan tabel dibungkus panel. |
| `radius.overlay` | 24 px | Modal, drawer mengambang dan popover besar. |
| `radius.pill` | 999 px | Badge/filter chip, bukan semua tombol. |
| `stroke.default` | 1 px | Border kontrol/card; kontras mengikuti fungsi. |
| `stroke.focus` | 2 px | Focus ring dengan offset 2 px. |

### 10.3 Elevation, glassmorphism dan motion

| Material | Terang | Gelap | Pemakaian |
| --- | --- | --- | --- |
| Surface solid | bg.surface | bg.surface | Semua form, tabel dan isi report. |
| Glass terbatas | Putih 92%, blur 12 px | Espresso 92%, blur 12 px | Topbar dan panel kontrol peta dengan backdrop terkendali. |
| Shadow card opsional | `0 2px 8px rgba(35,24,21,.04)` | Umumnya tanpa shadow, border subtil | Card yang perlu pemisahan ringan. |
| Shadow overlay | `0 12px 32px rgba(35,24,21,.12)` | `0 12px 32px rgba(0,0,0,.32)` + border | Menu/modal/drawer. |
| Backdrop modal | Espresso 40% | Hitam 56% | Memisahkan tugas modal; isi dialog tetap solid. |

Glass tidak diletakkan di atas foto/peta detail tanpa pemeriksaan komposit. Bila blur tidak didukung atau mengurangi keterbacaan/performa, gunakan bg.surface solid. Tidak ada glass pada sel tabel, input berisi data sensitif, atau isi PDF. Hindari neon glow, gradasi dekoratif besar, shader dan foto latar workspace.

Motion awal: hover/focus 120 ms, modal/drawer 180 ms, ease-out. Hormati reduced motion dengan menghilangkan transform dan shimmer yang tidak perlu. Loading tetap punya teks yang dapat dipahami tanpa animasi.

### 10.4 Layer

Urutan layer: konten 0 → sticky header tabel 10 → sidebar/topbar 20 → dropdown/popover 30 → backdrop dialog 40 → dialog/drawer modal 50 → menu yang dimiliki dialog 60 → toast 70. Jangan menyelesaikan benturan dengan z-index acak. Popover dalam dialog harus tetap menjadi bagian interaksi dialog; toast tidak menutup aksi utama atau mengambil fokus.

### 10.5 Contoh komposisi komponen

| Konteks | Komponen yang digunakan | Batas |
| --- | --- | --- |
| Login | Identitas ringkas, judul Playfair Display, input email/password Poppins, helper/error, primary Masuk, link reset | Satu form jelas; tidak membutuhkan foto hero. |
| Brief kebutuhan | Stepper, label/satuan, radio konsep, currency, checkbox wajib/preferensi, save state | Pilihan dan nilai milik satu draf; bukan halaman promosi. |
| Pilihan area | Card selectable, pin/legenda, sumber, deadline, primary konfirmasi | Daftar alternatif tetap tersedia; batas/flow sesuai PRD. |
| Verifikasi admin | Tabel kandidat, drawer form, status bukti, attachment, timeline | Pencatatan per order; status sumber tidak disamakan dengan kepastian fisik. |
| Editor mitra | Tabel kriteria, number input, total bobot, alert validasi, preview, konfirmasi terbit | Role mitra aktif dan syarat publikasi diperiksa sistem. |
| Refund | Badge status terpisah, rincian komponen, alasan, modal persetujuan, activity | Harga checkout dan saldo yang sah; tidak memakai nominal nol untuk nilai belum diketahui. |

Ini resep komponen, bukan keputusan urutan layar baru. Flow yang sebelumnya dinilai belum jelas tetap dibahas terpisah setelah fondasi desain disepakati.

### 10.6 Penamaan token dan komponen

- Struktur token: primitive `brand.*` → semantic `bg.*`, `text.*`, `action.*`, `status.*` → component alias bila perlu. Satu token = satu fungsi; jangan memakai warna sukses sebagai selected state hanya karena keduanya hijau.
- Dalam Figma: collection warna memiliki mode `Light` dan `Dark`; typography sebagai text styles dengan nama seperti `Type/Page Title` dan `Type/Body`. Ini acuan penamaan, belum membuat library Figma.
- Dalam CSS: semantic `bg.canvas` dapat menjadi `--bg-canvas`; theme melalui atribut seperti `data-theme="light|dark"`. Heading memakai alias `--font-headline: "Playfair Display", Georgia, serif`, body `--font-body: "Poppins", system-ui, sans-serif`. Alias ini tidak memuat font dengan sendirinya.
- Komponen: `Button`, `FormField`, `TextInput`, `Select`, `Checkbox`, `RadioGroup`, `ThemeControl`, `AppShell`, `Tabs`, `StatusBadge`, `DataTable`, `PropertyCard`, `AreaCard`, `Alert`, `Dialog`, `Drawer`, `EmptyState`.
- Properti varian berdasarkan fungsi: button `variant/size/state`, field `state/required/readOnly`, badge `tone/label`, table `density/selection/loading`. Tema datang dari token, bukan salinan komponen yang tidak sinkron.
- Implementasi Laravel/Livewire/Filament dan prototype Make mengikuti kontrak visual yang sama; jangan mengganti stack produksi hanya untuk meniru design system.

### 10.7 Syarat penerimaan komponen

1. Memakai token tema dan font yang benar, dengan fallback yang dinyatakan saat aset belum tersedia.
2. Mempunyai default, hover, focus, pressed, disabled/loading/error/selected sesuai relevansi; tidak semua komponen harus memiliki semua state.
3. Dapat digunakan dengan keyboard dan pembesaran, dengan nama/label yang jelas serta pesan status yang sesuai.
4. Teks panjang, data kosong, angka besar, error jaringan, dan contoh izin ditolak tidak merusak layout.
5. Light/dark, reduced motion dan fallback tanpa blur tetap terbaca; perubahan tema mempertahankan draf/state.
6. Angka, status, kuota dan aksi mengikuti objek/otoritas PRD. UI tidak mengklaim pekerjaan selesai hanya karena animasi/toast selesai.
7. Tidak ada klaim implementasi/pengujian visual font atau artwork final sebelum benar-benar dilakukan.

### 10.7a Halaman publik dan akun — adaptasi Taste

Pengguna meminta penerapan `design-taste-frontend` dari `https://github.com/Leonxlnx/taste-skill` pada 24 Oktober 2026. Paket UI tetap ditinjau di Figma; skill tidak mengubah PRD atau stack produksi.

- Landing memakai arah **The split stage**: pembacaan dan contoh hasil berdampingan di desktop; komposisi disusun ulang pada tablet/ponsel. Hero judul singkat, Playfair Display 64 px desktop / 38 px ponsel, maksimal dua baris. Isi publik 16–17 px dan teks pendukung minimal 13 px.
- Palet dan font tetap espresso–krem, Playfair Display/Poppins (`keep palette,type`). Contoh output LokasiQ menjadi materi visual; tidak membuat testimoni, statistik pengguna, foto properti aktual atau klaim data operasional rekaan.
- Satu CTA utama `Buat rencana`, secondary berupa tautan. Navigasi berupa wordmark, tautan ringkas dan akses akun. Tombol publik pill, tinggi minimal 44 px. Form solid berlabel, body 16 px, ukuran input 52 px pada desain publik.
- Login, registrasi pelanggan, lupa password, dan reset password memiliki layar sendiri. Sediakan contoh error login dan permintaan reset terkirim. Pesan reset tidak mengungkap apakah email memiliki akun.
- Ubah layar contoh melalui tautan prototype. Gerak crossfade/sticky dari skill adalah arahan implementasi web berikutnya; paket Figma statis tidak diklaim sebagai implementasi animasi atau autentikasi.
- Workspace pelanggan/admin/mitra tetap memakai kontrak operasional dan token bagian sebelumnya. Ketentuan global skill yang mengganti identitas terpilih tidak mengalahkan keputusan pengguna. Pemeriksaan browser skill yang menjalankan browser di luar alat yang tersedia tidak diklaim sudah dijalankan.

### 10.8 Keputusan pelaksanaan dan pekerjaan tersisa

| Sudah ditetapkan pengguna | Usulan baseline v0.2 | Masih perlu diperiksa pada hasil nyata |
| --- | --- | --- |
| Classy, logo simbol lokasi + wordmark, dua tema, Playfair Display/Poppins, palet merek | Token turunan, ukuran/type scale, radius, Lucide outline, density nyaman/padat, sidebar/drawer dan glass terbatas | Aset font dan embedding, glyph/kerning wordmark, artwork logo, visual font pada layar kecil, komposit glass, interaksi keyboard, hasil library/komponen actual |

Tidak ada daftar menu/flow baru, harga paket baru, SLA baru atau kebijakan layanan baru yang disetujui lewat dokumen ini. Konfigurasi operasional yang belum final tetap merujuk PRD.

### 10.9 Hasil pemeriksaan warna solid

Nilai palet versi 0.2 diperiksa ulang oleh `tools/check_design_contrast.py`; hasil tersimpan di `design/figma-lokasiq/contrast-audit.json`. Pemeriksaan lama 19 Oktober 2026 berlaku untuk palet lama dan tidak menjadi bukti bagi revisi ini. Target: teks normal 4.5:1, kontrol/focus 3:1. Aksen karamel `#A67C52` tidak dipakai sebagai teks kecil di atas putih atau dengan teks putih kecil; gunakan espresso di atas karamel, atau token text.link untuk teks pada putih.

Pemeriksaan angka tidak mencakup komposit kaca/foto, glyph, interaksi keyboard atau aksesibilitas seluruh layar. Divider dekoratif tidak dinilai sebagai batas kontrol.

### 10.10 Referensi

- [Playfair Display — Google Fonts](https://fonts.google.com/specimen/Playfair+Display): keluarga heading sesuai pilihan ZIP.
- Referensi pengguna: `work/stitch-reference/DESIGN.md`, `code.html`, dan `screen.png`, diekstrak dari ZIP asli tanpa mengubahnya.
- [Poppins — Google Fonts](https://fonts.google.com/specimen/Poppins), [berkas keluarga pada Google Fonts](https://github.com/google/fonts/tree/main/ofl/poppins).
- [Lucide — panduan resmi](https://lucide.dev/guide/): keluarga ikon yang diusulkan.
- [W3C — Contrast Minimum](https://www.w3.org/WAI/WCAG22/Understanding/contrast-minimum.html) dan [Non-text Contrast](https://www.w3.org/WAI/WCAG22/Understanding/non-text-contrast.html): dasar ambang kontras pada bagian 2.5.
- PRD proyek: `docs/LokasiQ-PRD-v0.2.md`, terutama hak akses, functional requirements, status dan snapshot laporan. Referensi material kaca sebelumnya: [Glassy Music](https://github.com/NanKillBro/glassy-music-nankill); pemakaiannya dibatasi menjadi aksen workspace.

**Catatan versi v0.1:** fondasi awal berdasarkan konfirmasi logo, dua tema, Charoe Heritage Type dan Poppins. Pembaruan berikutnya dilakukan pada file ini dengan catatan perubahan; keputusan visual dapat diperbaiki setelah render tanpa mengubah kebijakan bisnis diam-diam.


**Catatan versi v0.2 — 24 Oktober 2026:** pengguna memilih gaya ZIP espresso–krem, Playfair Display/Poppins, untuk pelanggan, admin dan mitra; tinjauan UI diarahkan ke file Figma baru. Palet, tema, primary action, tipografi dan radius diselaraskan. Isi ZIP menjadi acuan visual; klaim audit fisik, ROI, isochrone, skor kelengkapan brief dan jaminan hasil dalam ZIP tidak menggantikan PRD. Glass tetap terbatas pada shell/peta. Artwork logo pin + wordmark dipertahankan sebagai baseline; tidak menganggap glyph cangkir ZIP sebagai perubahan logo yang sudah dikonfirmasi.
