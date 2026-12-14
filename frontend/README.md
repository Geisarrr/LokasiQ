# Frontend LokasiQ

Frontend lokal Laravel 13 + Blade untuk desain final Roundor/Poppins dan Warm Liquid Glass. Acuan visual: `../DESIGN.md`. Backend layanan produksi belum terhubung.

## Menjalankan

Dari root proyek:

```sh
npm run frontend:build
npm run frontend:dev
```

Landing: http://127.0.0.1:8790/  
Jelajahi role: http://127.0.0.1:8790/demo

Alternatif dari folder `frontend/`:

```sh
php artisan frontend:build
php artisan serve --host=127.0.0.1 --port=8790
```

Composer dependency sudah dikunci di `composer.lock`. Pada checkout baru, jalankan `composer run setup` dari folder ini. `.env` lokal tidak disertakan ke version control. Preview role hanya aktif pada local/testing dengan `FRONTEND_PREVIEW=true` dan tetap ditolak pada environment production.

## Struktur role → halaman

```text
frontend/
  resources/
    views/
      public/home/index.blade.php
      public/login/index.blade.php
      customer/orders/index.blade.php
      customer/brief/index.blade.php
      partner/assignments/index.blade.php
      partner/analysis/index.blade.php
      admin/payments/index.blade.php
      admin/orders/index.blade.php
      components/                 komponen bersama
      layouts/app.blade.php       shell menurut role
    js/
      public/home/index.js
      customer/brief/index.js
      partner/analysis/index.js
      admin/payments/index.js
      shared/                     state, dialog, form, interaksi
      shared/motion.js            hover kaca, reveal, transisi tab/filter
      shared/landing-navigation.js navbar landing lengkap → ringkas saat scroll
      shared/landing-motion.js    intro, parallax ringan, reveal bertahap
      app.js                      bootstrap dan pemuat halaman
    css/
      shared/tokens.css           warna, tema, font
      shared/motion.css           gerak elegan lintas role
      shared/landing.css          navbar dan gerak dua beranda
      public/home/index.css       desain landing yang disetujui
      app.css                     komponen dan responsive shell
  config/frontend.php             katalog 44 route halaman
  app/Support/PreviewData.php      fixture lintas role
  app/Http/Controllers/FrontendController.php
  public/assets/                  keluaran CSS/JS dan aset lokal
  tests/Feature/FrontendPreviewTest.php
```

Edit sumber di `resources/`, kemudian jalankan `php artisan frontend:build`. Perintah ini menyalin aset modular ke `public/assets/` tanpa memerlukan Node dependency tambahan. Gunakan named routes di Blade. Jangan edit file keluaran sebagai sumber utama.

## Perilaku dan batas

- 8 halaman publik/akun, 18 pelanggan, 12 admin, dan 6 mitra. Mitra menggunakan navigasi atas dan footer; admin menggunakan sidebar operasional.
- Layout pelanggan mengikuti 13 tampilan dalam `Untitled (1).zip`: beranda/katalog koridor, pesanan, detail audit, peta terbuka/terkunci, laporan komparasi, pilihan ruko, pusat garansi/refund, kalender, pengganti, ruang sesi, contoh notulensi, dan thread klarifikasi. Warna, Roundor/Poppins, dan material tetap mengikuti `../DESIGN.md` final. Gambar referensi hasil ekstraksi ada di `../work/customer-reference/`.
- Halaman lanjutan pelanggan berada di folder `property`, `replacement`, `session`, `summary`, dan `messages`. Buka dari laporan, pusat layanan, dan kalender. Varian peta terkunci dapat ditinjau di `/pelanggan/area?order=104`; contoh laporan terbit memakai pesanan `103`.
- Draf, pilihan area, profil, pesan, usulan, dan state simulasi tersimpan dalam localStorage browser dengan key `lokasiq-frontend-preview-v1`.
- Form akun memvalidasi input dan menjelaskan backend belum terhubung. Tidak ada akun produksi yang dibuat, tidak ada pemilih role pada form login, dan password tidak disimpan dalam localStorage.
- Jalur role merupakan alat review dengan data contoh, bukan implementasi autentikasi atau Policies. Pengujian pembatasan fixture tidak membuktikan keamanan produk produksi.
- Harga resmi belum ditetapkan, sehingga tombol pembayaran tetap disabled. Refund dan penerbitan hanya simulasi UI, tidak memanggil gateway atau mengirim email.
- Editor bobot memblokir publikasi jika total bukan 100% atau review terbaru belum dikonfirmasi. Validasi bisnis produksi harus dipindahkan ke server sebelum peluncuran.
- Percakapan pelanggan–admin dan catatan internal admin–mitra memakai key dan komponen terpisah.
- Peta eksternal OpenStreetMap dimuat hanya ketika tombol peta ditekan; daftar area tetap tersedia tanpa peta. Zona dan data rekomendasi adalah contoh.
- Tombol cetak/simpan PDF menggunakan dialog cetak browser untuk snapshot yang terlihat, bukan generator PDF server.
- Kalender menyimpan usulan per pesanan tanpa mengubah jadwal terkonfirmasi. Ruang sesi dapat mengunduh berkas kalender `.ics`; tautan pertemuan nyata belum tersedia. Notulensi ditandai sebagai contoh format karena sesi fixture belum berlangsung. Bukti klaim hanya dicatat nama/tipe/ukurannya; berkas tidak diunggah atau dikirim.
- Roundor dari ZIP bertanda NonCommercial. Heading menggunakan grafis hasil render yang aksesibel melalui nama heading; font binernya tidak disajikan sebagai web font. Poppins dilayani lokal dengan lisensi OFL.
- Aset Figma sudah diunduh lokal. Tidak ada URL aset Figma sementara pada runtime.
- Gradasi bergerak masih menjadi eksperimen terpisah; frontend mengikuti baseline final yang disetujui.
- Animasi memakai karakter halus dan elegan: CTA naik 2 px dan skala 1,015 saat hover, sorotan kaca mengikuti kursor, kartu interaktif naik 4 px, tekanan tombol skala 0,98, serta reveal section satu kali saat scroll. Tab/filter, dialog, dan toast mendapat transisi singkat. Efek pointer dibatasi pada perangkat dengan hover; `prefers-reduced-motion` menonaktifkan gerak tambahan dan seluruh konten tetap terlihat saat dicetak atau difokuskan dengan keyboard. Tidak menambah dependency animasi.
- Landing publik dan beranda pelanggan mengadaptasi pola interaksi [BEM FILKOM](https://bemfilkom.ub.ac.id/): navbar fixed dengan logo/aksi yang menyisih saat scroll, menu tengah melebar hingga sekitar 720 px (780 px saat ringkas), teks desktop 13 px, dropdown mobile, intro hero bertahap, parallax foto ringan, dan reveal kartu berurutan. Logo, foto, warna, tipografi, serta konten tetap memakai elemen LokasiQ. Navigasi halaman pelanggan lainnya mempertahankan shell operasionalnya.

## Pemeriksaan

```sh
php artisan test --compact --filter=FrontendPreviewTest
php artisan view:cache
php artisan frontend:build
```

Feature tests memeriksa render semua route, pembatasan preview pada production, akses fixture lintas role, laporan terbit vs draf, checkout yang diblokir, serta form akun yang tidak membuat sesi autentikasi. Pemeriksaan browser mencakup alur dan viewport perwakilan; tidak menggantikan audit aksesibilitas, pengujian perangkat penuh, atau verifikasi backend.
