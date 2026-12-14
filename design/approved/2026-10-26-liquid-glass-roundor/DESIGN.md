---
name: LokasiQ
version: "1.0"
status: approved-visual-baseline
approved_on: "2026-10-26"
direction: Warm Liquid Glass
heading_font: Roundor
body_font: Poppins
canonical_document: DESIGN.md
approved_preview: design/approved/2026-10-26-liquid-glass-roundor/preview.fragment.html
---

# LokasiQ — Desain Final

Pengguna menyetujui visualisasi landing **Roundor + Warm Liquid Glass** pada 26 Oktober 2026 dan meminta menyimpannya sebagai `DESIGN.md` final. Dokumen ini menetapkan acuan visual untuk pekerjaan LokasiQ berikutnya.

**Karakter:** hangat, tenang, membulat, berlapis, dengan kaca yang terlihat jelas dan bergerak halus. Espresso–krem tetap menjadi identitas utama; foto kafe memberi konteks dan latar untuk efek optik.

**Cakupan persetujuan:** tampilan landing pada visualisasi yang disimpan, pilihan font header, foto referensi, material kaca, dan karakter gerak. Penerapan ke halaman pelanggan, mitra, admin, serta seluruh canvas Figma mengikuti bahasa visual ini melalui adaptasi sesuai tugasnya. Persetujuan visual bukan bukti bahwa semua halaman sudah diperbarui atau bahwa fungsi aplikasi sudah berjalan.

## 1. Sumber acuan dan prioritas

1. Keputusan terbaru pengguna menentukan arah visual.
2. PRD aktif menentukan alur, kewenangan role, status layanan, dan aturan bisnis.
3. `DESIGN.md` ini menentukan identitas, komposisi, material, dan gerak yang disetujui.
4. `docs/design-system.md` menyuplai detail operasional yang masih sesuai dengan dokumen ini.
5. Lampiran dan eksperimen lama merupakan referensi historis.

Roundor menggantikan Playfair Display untuk headline dan judul section utama. Poppins tetap dipakai untuk isi dan kontrol. Ketentuan kaca terbatas versi lama digantikan oleh sistem material pada bagian 4. Arah Agentic oranye dan JetBrains Mono yang pernah dibatalkan tidak menjadi acuan.

Dokumen ini tidak mengubah stack Laravel, aturan bisnis, hak refund, atau cakupan layanan. Metrik, klaim ROI, kepastian legalitas, dan janji hasil dalam screenshot referensi tidak otomatis menjadi klaim produk.

## 2. Baseline visual yang disimpan

Seluruh berkas berikut berada di `design/approved/2026-10-26-liquid-glass-roundor/`:

| Berkas | Fungsi |
| --- | --- |
| `preview.fragment.html` | Salinan persis visualisasi yang disetujui, termasuk foto, grafis judul, material, dan interaksi lokal. |
| `preview.html` | Versi mandiri untuk membuka ulang pratinjau di browser. |
| `assets/landing-layout-reference.png` | Screenshot landing yang diberikan pengguna sebagai acuan susunan halaman. |
| `assets/cafe-reference.png` | Foto kafe kedua dari pengguna; acuan foto pada visualisasi final. |
| `assets/roundornoncommercial.zip` | Arsip font asli yang diberikan pengguna, disimpan tanpa perubahan. |
| `assets/font-license.txt` | Lisensi yang menyertai font. |
| `manifest.json` | Ukuran dan SHA-256 berkas baseline untuk pemeriksaan keutuhan. |
| `DESIGN.md` | Salinan spesifikasi pada saat baseline ini disetujui. |

SHA-256 `preview.fragment.html` yang disetujui:

```text
f3e4f76eb959f4662b0addb53f55bee0cb2f4ca334d4a880ab4779ece7ea730c
```

Dokumen sebelumnya diarsipkan di `docs/archive/DESIGN-before-liquid-glass-roundor-2026-10-26.md`. Salinan baseline ini disimpan sebagai pembanding untuk perubahan berikutnya; pembaruan desain harus dapat dibedakan dari versi yang telah disetujui.

## 3. Identitas visual

### Warna

| Token | Nilai | Penggunaan |
| --- | --- | --- |
| `brand.espresso` | `#231815` | Teks utama, tombol utama, footer/section gelap. |
| `brand.espresso-secondary` | `#36241C` | Kedalaman tombol dan panel gelap. |
| `brand.warm-cocoa` | `#4A3528` | Permukaan pendukung gelap. |
| `brand.cream` | `#F7F4EF` | Kanvas utama, tint kaca, teks pada espresso. |
| `brand.beige` | `#DFD7CB` | Garis, permukaan sekunder, pemisah. |
| `brand.caramel` | `#A67C52` | Aksen terukur, kata penekanan, ikon dekoratif. |
| `surface.warm` | `#F3E9DB` | Section inspirasi properti. |
| `surface.white` | `#FFFFFF` | Sorotan tepi dan area baca. |
| `text.secondary` | `#665449` | Deskripsi dan informasi pendukung. |
| `text.accent` | `#795332` | Label aksen dan fokus pada latar terang. |

Karamel tidak menggantikan warna semantik sukses, peringatan, gagal, atau informasi. Pertahankan teks/ikon yang menjelaskan status.

Tema terang pada visualisasi adalah acuan final yang ditinjau. Pasangan tema gelap operasional lama tetap tersedia sebagai dasar adaptasi; versi gelap dari landing final belum ditinjau sebagai desain yang setara.

### Tipografi

| Elemen | Font | Ketentuan |
| --- | --- | --- |
| Hero dan judul section utama | **Roundor**, berkas `RoundorNonCommercial.otf`, Regular | Karakter kapital membulat, garis bersih, ruang napas cukup. Gunakan bobot asli; jangan membuat faux bold. |
| Judul card, dialog, dan panel operasional | **Poppins** Medium/SemiBold | Tetap ringkas dan mudah dibaca. |
| Isi, tombol, navigasi, field, angka, tabel | **Poppins** Regular/Medium/SemiBold | Tidak diganti dengan font display. |
| Logo | Wordmark/simbol LokasiQ yang disepakati | Pergantian font heading tidak otomatis mengganti artwork logo. |

Hero mengikuti pemenggalan tiga baris visualisasi: `ESPRESSO YOUR` / `COFFEE SHOP` / `SUCCESS.` Kata terakhir memakai karamel. Pertahankan proporsi dan pemenggalannya saat mencocokkan baseline.

Ukuran teks operasional tetap mengacu pada kebutuhan baca: body 16/24 px, teks padat 14/22 px, label 14/20 px, caption 12/18 px. Ukuran pada pratinjau landing merupakan acuan komposisi, bukan alasan mengecilkan tabel dan input di seluruh aplikasi.

**Kesiapan font:** ZIP yang diberikan bertanda NonCommercial. Pratinjau menyimpan judul sebagai grafis transparan hasil render Roundor dengan nama heading yang tetap tersedia bagi teknologi bantu; biner font tidak ditanamkan ke HTML. Penggunaan font native untuk website publik/komersial memerlukan lisensi yang sesuai. Jangan menyebut judul grafis ini sebagai teks native Figma atau font web yang sudah siap produksi.

## 4. Material Warm Liquid Glass

Kaca harus memiliki tint hangat, latar yang terlihat melalui material, pembiasan di tepi, sorotan arah cahaya, dan bayangan lembut. Siluet membulat serta pemisahan lapisan lebih penting daripada kilau yang berlebihan.

| Keluarga | Penggunaan | Perilaku |
| --- | --- | --- |
| Glass chrome | Navigasi, pill aktif, filter, kontrol mengambang | Ringan, tepi jelas, perpindahan pilihan halus. |
| Glass panel | Ringkasan di atas foto, dialog, drawer, menu akun | Lebih padat; teks dan tindakan tetap tajam. |
| Reading surface | Tabel, laporan, percakapan, bukti, nominal, form panjang | Cukup opak untuk membaca dan memeriksa data. |
| Espresso surface | CTA, kartu penekanan, section gelap | Gelap hangat, highlight tipis, teks krem. |

### Nilai acuan dari visualisasi yang disetujui

| Properti | Nilai baseline |
| --- | --- |
| Tint kaca | Krem `#F7F4EF`. |
| Kepadatan kaca umum/panel foto | **64%** pada state awal yang disetujui. |
| Kaca pencarian | 65%, background blur 20 px. |
| Kartu layanan terang | 57%, blur mengikuti material dasar 14 px. |
| Label di atas foto | 72%, background blur 11 px. |
| Dialog | 90%, background blur 26 px. |
| CSS fallback panel foto | Tint 64%, background blur 10 px. |
| Border kaca | Putih 1 px, sekitar 72–80%; disesuaikan konteks. |
| Tepi dalam | Highlight putih di atas, sorotan samping tipis, bayangan hangat halus di bawah. |
| Shadow panel foto | Offset 0/16 px, blur 35 px, hitam sekitar 18%. |
| Radius panel foto | 24 px. |
| Radius wadah foto | 28 px. |
| Radius pencarian/kartu layanan | 22 px. |
| Radius dialog | 27 px. |
| Radius navigasi/tombol publik | Pill. |

Angka ini adalah parameter hasil desain LokasiQ, bukan preset resmi Liquid Glass Studio. Kalibrasi terhadap latar nyata; kepadatan 64% tidak dengan sendirinya menjamin kontras.

### Efek optik pada foto

- Referensi optik tetap [Liquid Glass Studio](https://github.com/iyinchao/liquid-glass-studio). Pratinjau yang disetujui menggunakan shader lokal tersendiri pada foto pengguna.
- Shader membiaskan texture foto di area panel, terutama dekat tepi rounded rectangle. Nilai awal pengaturan pembiasan adalah **1,1** dalam skala pratinjau.
- Zona tepi sekitar 17 CSS px; perpindahan sampel maksimum sekitar 11 px pada nilai awal. Pembesaran lokal, blur beberapa sampel, dan highlight arah cahaya memberi kedalaman.
- Tint, blur, dan pembiasan hanya mengolah latar. Teks, ikon, nominal, dan isi field tetap berupa lapisan yang tajam.
- Renderer ini bekerja pada bidang foto yang diketahui. Ia tidak membiaskan seluruh DOM halaman secara otomatis.
- Jika GPU/WebGL tidak tersedia atau context hilang, gunakan CSS tint/blur; bila blur juga tidak tersedia, gunakan permukaan lebih padat.

## 5. Gerak yang disetujui

Gerak terasa tenang dan mengikuti input, dengan percepatan serta perlambatan lembut. Hindari wobble, distorsi huruf, kilatan, dan animasi terus-menerus tanpa tujuan.

| Interaksi | Acuan |
| --- | --- |
| Pointer di atas foto | Posisi cahaya dan panel mengikuti pointer melalui spring teredam. |
| Perpindahan panel foto | Maksimum sekitar ±3,5 px horizontal dan ±2,5 px vertikal. |
| Pointer meninggalkan foto | Panel dan highlight kembali ke posisi netral dengan halus. |
| Pill navigasi | Transisi 550 ms, `cubic-bezier(.2,.8,.2,1)`. |
| Hover kartu layanan | Terangkat sampai 5 px, transisi sekitar 450 ms. |
| Hover CTA utama | Terangkat sampai 2 px, transisi 300 ms. |
| Dialog | Muncul 400 ms, perpindahan 12 px dan skala awal 0,985. |

Spring pratinjau menggunakan konstanta tarikan 110 dan redaman eksponensial 19 terhadap waktu frame. Angka ini mendokumentasikan hasil, bukan kewajiban memilih pustaka animasi tertentu.

Render berjalan saat diperlukan dan berhenti ketika sudah tenang atau area tidak terlihat. Batas resolusi renderer pratinjau adalah device-pixel-ratio 1,5. Preferensi reduced motion menonaktifkan gerak tambahan; reduced transparency memakai permukaan padat. Kontrol untuk menonaktifkan respons gerak tersedia pada foto.

## 6. Komposisi landing

Urutan dan hubungan antarelemen mengikuti visualisasi final:

1. **Header:** logo kiri, navigasi kaca berbentuk pill, CTA `Mulai riset` di kanan.
2. **Hero split:** headline Roundor serta penjelasan di kiri; foto kafe pengguna di kanan dengan label, kontrol gerak, dan panel kaca mengambang.
3. **Pencarian:** bidang kaca berisi target wilayah, konsep kedai, dan CTA `Cari lokasi`.
4. **Pemisah espresso:** baris identitas teks ringkas, tanpa animasi ticker otomatis.
5. **Tiga layanan:** analisis area, perbandingan properti, konsultasi pilihan; dua kartu terang dan satu kartu espresso.
6. **Inspirasi ruang:** foto dan uraian berdampingan, label foto referensi, karakter ruang, serta CTA.
7. **CTA gelap:** ajakan menceritakan rencana dengan tombol kaca.
8. **Footer:** identitas ringkas, navigasi, dan status pratinjau.

Foto adalah referensi suasana dari pengguna. Lokasi, kepemilikan, ketersediaan sewa, legalitas, footfall, dan kinerja finansial tidak ditetapkan dari foto tersebut.

Pada pratinjau 1024 px, hero memakai dua kolom dengan rasio sekitar 1,16 : 0,94, padding horizontal 40 px, dan gap 30 px. Header memakai padding sekitar 24/30 px. Jangan memaksa ukuran ini ke layar sempit.

Di bawah sekitar 850 px, navigasi pindah ke baris tersendiri. Di bawah sekitar 600 px, hero, pencarian, kartu layanan, dan inspirasi ruang disusun satu kolom. Kontrol tetap dapat disentuh, input mobile berukuran 16 px, dan isi direflow secara native.

## 7. Adaptasi ke halaman lain

| Konteks | Kontrak desain |
| --- | --- |
| Publik dan akun | Pertahankan identitas landing. Login, registrasi, lupa/reset password tetap berupa form dengan label serta state yang jelas. |
| Pelanggan | Navigasi web; tahapan pesanan, kandidat, peta, laporan, percakapan dan konsultasi. Gunakan kaca pada kontrol/ringkasan, permukaan baca pada data. |
| Mitra | Website dengan navigasi atas dan footer; penugasan, analisis, konsultasi. Pertahankan permintaan pengguna agar mitra tidak menjadi dashboard admin. |
| Admin | Dashboard operasional yang mendukung pemeriksaan dan keputusan. Kepadatan data tetap terbaca; material kaca diterapkan sesuai fungsi. |

Header Roundor tidak berarti semua teks menjadi kapital atau display font. Judul card kecil, navigasi, tabel, input, status, dan nominal tetap Poppins.

## 8. Komponen, aksesibilitas, dan data

- Target interaksi minimal 44 px. Ukuran visual ikon dapat lebih kecil selama area sentuh cukup.
- Primary action memakai espresso dengan teks krem/putih; secondary dapat memakai kaca dengan batas yang jelas.
- Bedakan hover, pressed, focus, disabled, loading, error, serta selected sesuai fungsi. Highlight kaca tidak menggantikan focus ring.
- Dialog menampilkan konteks, bisa ditutup, mengembalikan fokus, dan mempertahankan navigasi keyboard.
- Teks normal menargetkan kontras minimal 4,5:1 pada komposit nyata. Periksa latar paling terang, gelap, dan ramai.
- Nominal, tabel, bukti, isi form, dan teks panjang tidak ikut terdistorsi.
- Draf yang gagal tetap menyimpan input yang aman. Hasil belum pasti tidak ditampilkan sebagai sukses atau gagal pasti.
- Foto referensi dan data contoh diberi label pada pratinjau. Label pratinjau dipisahkan dari copy produksi ketika data nyata tersedia.

## 9. Status penerapan dan pemeriksaan

**Sudah disimpan dan disetujui:** visual landing, foto referensi, grafis judul Roundor, Poppins, palet, material dan karakter gerak pada `preview.fragment.html`.

**Pemeriksaan pratinjau:** gambar berhasil dimuat; renderer optik aktif di browser pemeriksaan; lebar 1024 px dan 360 px tidak menunjukkan overflow horizontal pada konten utama; dialog dapat dibuka/ditutup; kontrol respons gerak mengubah state; sintaks JavaScript diperiksa.

**Batas pemeriksaan:** belum merupakan pengujian aksesibilitas menyeluruh, audit kontras seluruh komposit, pengukuran frame rate, pembuktian simulasi fisika optik, atau pengujian lintas perangkat. Seluruh halaman Figma belum dimigrasikan ke baseline ini, dan pratinjau tidak mengirim brief atau menjalankan pencarian/autentikasi produksi.

Untuk pekerjaan berikutnya, gunakan baseline tersimpan sebagai pembanding. Simpan struktur/properti dan pratinjau sebelum perubahan besar, serta laporkan bagian yang benar-benar telah diterapkan dan diuji.
