# LokasiQ — Paket desain Figma

Identitas: espresso–krem, Playfair Display untuk judul, Poppins untuk isi. Disiapkan 24 Oktober 2026 berdasarkan PRD revisi 0.6, design system v0.2, ZIP pengguna, dan skill Taste.

Paket berisi **69 frame**: 35 halaman utama (9 pelanggan, 12 admin, 6 mitra, 8 publik/akun) serta 34 frame tambahan untuk langkah brief, percakapan, keputusan, validasi, dark, mobile, tablet, variasi landing, state akun, dan fondasi desain.

## Mulai dari Figma

1. Ekstrak seluruh ZIP. Gunakan **Figma Design desktop**, lalu buat file desain kosong bernama **LokasiQ — Espresso UI**.
2. Buka folder `fonts`. Jika keluarga font belum tersedia di Figma, instal Playfair Display dan Poppins, lalu buka ulang Figma. Lisensi OFL ikut disertakan.
3. Di Figma pilih **Plugins → Development → Import plugin from manifest…**, lalu pilih `figma-plugin/manifest.json` dari paket ini.
4. Jalankan **Plugins → Development → LokasiQ — Espresso UI**. Tunggu pesan selesai.
5. Hasilnya ada di dua halaman: **00 · LokasiQ / Fondasi** dan **01 · LokasiQ / UI & Prototype**. Halaman kedua memiliki bagian Pelanggan, Admin, Mitra, Publik & akun, serta varian/state. Semua tujuan prototype ditempatkan pada halaman yang sama.
6. Pilih frame `PUB01` untuk landing, `PUB04` untuk login, `PUB03` untuk registrasi, atau `PUB05` untuk lupa password. Gunakan Present untuk mengikuti tautan layar.
7. Setelah desain muncul, simpan melalui Figma. Bila membutuhkan berkas `.fig`, gunakan menu Figma **File → Save local copy…**.

Manifest menggunakan penanda pengembangan lokal, bukan ID plugin yang dipublikasikan. Jika Figma meminta ID yang dibuat akunmu: gunakan **Plugins → Development → New plugin**, pilih plugin **Run once** untuk Figma Design; pertahankan ID manifest yang dihasilkan Figma, salin `code.js` paket ini ke folder plugin tersebut, dan pastikan field manifest `main` adalah `code.js`, `api` adalah `1.0.0`, `editorType` adalah `["figma"]`, serta `documentAccess` adalah `dynamic-page`. Ini jalur alternatif tanpa mengunggah plugin ke Community. [Referensi manifest Figma](https://developers.figma.com/docs/plugins/manifest/).

## Pratinjau tanpa Figma

Buka `preview.html` untuk galeri seluruh frame. Semua font berada dalam paket; tidak memerlukan akun atau koneksi eksternal. Jika browser membatasi font pada berkas lokal, gunakan PNG di folder `previews` atau buka galeri melalui server lokal. SVG di folder `screens` juga dapat dibaca satu per satu. Pengimpor Figma adalah jalur utama untuk mempertahankan teks native dan komponen.

## Apa yang dapat diedit

- Frame, teks native Playfair Display/Poppins, warna, outline ikon dan elemen peta/properti ilustratif.
- Master Button/Badge dan instance-nya. Komponen kontrol menggunakan Auto Layout horizontal; keseluruhan layar memakai komposisi tetap, dengan frame mobile/tablet terpisah.
- Paint styles dan text styles lokal disertakan sebagai katalog; tidak semua layer memiliki binding ke style. Palet terstruktur juga ada di `design-data.json`.
- Cuplikan antarmuka pada landing/akun dibuat dari salinan frame desain yang dipotong. Isi di dalam crop tetap dapat diedit pada Figma.
- Tautan navigasi prototype antarframe; ini tidak menjalankan pembayaran, autentikasi, pengiriman email, persistensi data, atau validasi server.

## Isi dan batas data

Semua pelanggan, mitra, properti, listing, skor, waktu operasional, dan status pada desain adalah **contoh**. Peta adalah ilustrasi, bukan hasil provider geospasial. Harga paket publik tetap **Belum ditetapkan**; nominal refund Rp1.500.000/Rp300.000 hanyalah contoh pada layar admin dan harus diganti dengan snapshot pembelian nyata. Kontak `@contoh.test` bukan kontak operasional. Tidak ada foto properti, testimoni, atau statistik pelanggan yang diklaim nyata.

Cakupan utama mengikuti PRD: login sebelum brief; satu konsep per pesanan; pilihan area setelah pembayaran; 2–3 properti total; verifikasi jarak jauh; skor berbobot khusus pesanan; mitra menerbitkan setelah validasi; konsultasi 30 menit; refund dengan persetujuan admin; pengganti bersyarat dalam 7 hari. Catatan internal dan percakapan pelanggan dibedakan pada desain. Otorisasi dan aturan transaksi produksi tetap perlu dibangun pada backend.

## Pemeriksaan yang benar-benar dilakukan

- Audit 73 pasangan warna solid: lulus; rincian `contrast-audit.json`.
- Pemeriksaan lebar teks berdasarkan metrik font asli, batas frame dan target tautan: `layout-audit.json`.
- Importer dieksekusi dalam model struktur Figma API: `importer-audit.json`. Pemeriksaan mencakup teks editable, komponen, link tujuan pada halaman yang sama, dan penanganan font hilang sebelum perubahan dokumen.
- Pratinjau SVG dibuka di browser dan PNG font asli ditinjau. Pemeriksaan ini **bukan eksekusi langsung di Figma**. Kompatibilitas manifest, font pada akun pengguna, rendering native dan interaksi Present masih perlu dikonfirmasi saat impor pertama.
- Pemeriksaan otomatis browser milik Taste tidak dijalankan; artefak utamanya adalah desain Figma, bukan halaman DOM produksi. Arah desain, adaptasi, dan tinjauan ada di `DESIGN-REVIEW.md`.

PRD dan design system terbaru disertakan pada folder `docs`. ZIP referensi asli tetap disimpan terpisah di proyek dan tidak ditimpa.
