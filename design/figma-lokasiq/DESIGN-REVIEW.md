# Catatan penerapan Taste dan review

Skill yang diminta pengguna: [design-taste-frontend](https://github.com/Leonxlnx/taste-skill/blob/main/skills/taste-skill/SKILL.md). Sumber dibaca pada 24 Oktober 2026, disimpan lokal di `work/taste-skill-reference` pada proyek. Tidak dipasang global dan tidak menjalankan skrip instalasi.

## Brief, materi, dan argumen

Pembaca utama adalah calon pemilik coffee shop pertama. Aksi utama halaman publik: buat akun dan mulai menyusun kebutuhan. Materi khusus produk: Jabodetabek; takeaway/dine-in; satu konsep per brief; sewa tahunan terpisah dari modal; pilihan area oleh pelanggan; minimum 2 dan maksimal 3 properti total; verifikasi jarak jauh; bobot khusus pesanan; laporan berversi; konsultasi 30 menit; dukungan pengganti bersyarat 7 hari; persetujuan refund oleh admin.

Argumen halaman:

- Kamu perlu melihat pilihan sebelum menyewa → cuplikan perbandingan dengan harga sewa, luas, verifikasi dan skor.
- Hasil dapat dipahami sebelum membuat akun → indeks output area, laporan dan konsultasi menaut ke layar desainnya.
- Pelanggan tetap menentukan area → urutan kebutuhan, pilihan, laporan dan diskusi.
- Paket harus jelas → komponen layanan dan harga belum ditetapkan, tanpa angka harga palsu.
- Batas layanan perlu dipahami → FAQ langsung tentang survei, skor, minimum dan wilayah.

Kalimat ide: **Laporan pembanding dua sampai tiga unit LokasiQ menjadi lembar hasil yang tetap berada di sisi cerita pembuka coffee shop pertamanya.** Ide berangkat dari output dan batas layanan; tidak diklaim sebagai konsep yang unik dari semua kompetitor.

## Arah yang benar-benar diundi

- Public: **The split stage**, seed **2056721237**, `keep palette,type`.
- Hero diundi ulang **sekali**: versi awal memerlukan motif stripe dari ruangan/kemasan yang tidak dimiliki produk. Hasil redraw **Menu column, sticky photograph**, dengan slot foto memakai output UI sesuai aturan software pada skill. Tidak memakai foto atmosfer acak.
- App: **Accent ladder**, seed **1409104513**, palet dan type tetap. Prinsip materi produk, status jujur, akses per role, panel tenang dan tindakan dekat konteks dipakai. Shell workspace dan ukuran sentuh dari design system dipertahankan; paket tidak diklaim patuh seluruh angka median app-study. Sidebar espresso pada tema terang adalah adaptasi identitas workspace yang sudah ditetapkan pada dokumen lokal.

Pilihan pengunjung: tombol Takeaway/Dine-in pada `PUB01`/`PUB01D` berpindah frame contoh; tautan output membuka frame area/laporan/konsultasi. Ini prototype layar, bukan simulasi perhitungan data baru.

## Adaptasi untuk hasil Figma

Hasil yang diminta adalah paket Figma. Komposisi desktop, mobile 390px dan tablet 768px disediakan sebagai frame terpisah; bukan breakpoint layout otomatis. Sticky stage dan crossfade dari sheet adalah catatan untuk implementasi web berikutnya. Tidak menambahkan video atau animasi dekoratif pada desain statis untuk mengejar motion floor. Tidak menjalankan inspector yang membuka browser melalui jalur selain alat browser sesi ini; tidak mengklaim hasil `0 FAIL` inspector.

Empat atau lebih materi visual pada landing/akun berasal dari cuplikan desain laporan, pilihan area, konsultasi dan dashboard LokasiQ. Cuplikan tersebut adalah output desain sendiri dengan data contoh, bukan screenshot aplikasi produksi. Tidak ada aset pihak ketiga selain font dengan lisensi OFL. Seluruh sumber foto generik dari sheet tidak digunakan.

## Review render

ROUND 1
Seen in one second: judul tentang lokasi kedai pertama dan lembar perbandingan properti.
Idea (one sentence): laporan pembanding menjadi pasangan visual cerita sebelum menyewa.
Live thing: pindah contoh konsep dan membuka output melalui koneksi antarframe.
Layout words by section: hero=split stage / output=index / process=full field / package=menu / faq=reading columns.
Scores: design 7.0 · usability 7.5 · creativity 6.5 · content 8.0 → overall 7.15.
Caps applied: artefak statis; tidak ada klaim skor penjurian eksternal, produksi berjalan, atau kepatuhan inspector penuh.
Top three problems (most visible first), each with the screenshot it shows in and the fix:
1. Preview raster awal memakai fallback sans untuk heading pada `P03`. Render ulang melalui outline font asli untuk PNG; teks Figma tetap native.
2. Layar akun ponsel memiliki ruang sisa terlalu panjang. Tinggi frame login/lupa password dipendekkan dan tautan beranda dinaikkan.
3. Hero berpotensi berbenturan dengan baris frame berikutnya pada canvas Figma. Penempatan baris diubah memakai tinggi frame maksimum per baris.

ROUND 2
Seen in one second: lokasi kedai pertama, diikuti contoh perbandingan yang dapat ditinjau.
Idea (one sentence): sama; ide tetap menjelaskan output konkret layanan.
Live thing: koneksi prototype konsep dan output; operasi layanan tetap ilustratif.
Layout words by section: hero=split / output=index / process=field / package=menu / faq=reading.
Scores: design 7.0 · usability 8.0 · creativity 6.5 · content 8.0 → overall 7.3.
Caps applied: belum dijalankan di Figma atau dinilai melalui inspector web Taste; skor adalah review internal artefak.
Top three problems (most visible first), each with the screenshot it shows in and the fix:
1. Cuplikan laporan pada hero berukuran kecil untuk dibaca rinci; tautan `Lihat contoh laporan` membuka frame ukuran penuh.
2. Peta dan properti masih ilustratif; label contoh dipertahankan dan data aktual menjadi pekerjaan implementasi.
3. Belum ada pembuktian runtime Figma; importer diuji pada model API dan panduan impor pertama menjelaskan batas ini.

## Materi contoh yang perlu diganti

Nama Nara Aditya/Dimas Pratama/Raka Pradana dan pelanggan/mitra lain; nama rencana Ruang Seduh/Kopi Sela dan pesanan contoh; seluruh listing, koordinat ilustratif, nilai sewa dan skor; harga komponen/refund simulasi; tanggal/tenggat contoh; sumber dan bukti listing; kontak email `.test`; tautan pertemuan; redaksi kebijakan privasi dan password final. Harga paket belum ditetapkan dipertahankan sampai ada keputusan bisnis.
