# LokasiQ — Kelengkapan Figma admin, mitra, dan dialog

Tanggal: 25 Oktober 2026.

File tujuan: https://www.figma.com/design/C3E9YvfYuzu6jWR4feK4fQ/Untitled?node-id=0-1

## Status aktual

Canvas sudah diperbarui melalui koneksi `figma-b`. Tersedia 22 tampilan admin, 12 tampilan mitra berbentuk website, 102 dialog desktop serta adaptasi mobile/tablet untuk 34 tampilan operasional dan 103 sumber popup/menu. Tautan native prototype sudah disambungkan. Ringkasan hasil dan batas pengujian: `docs/LokasiQ-Figma-Progress-2026-10-25.md`.

Daftar di bawah adalah baseline cakupan. Sebutan dashboard mitra lama telah digantikan keputusan pengguna: navigasi atas, halaman web dan footer, tanpa sidebar dashboard. Pengguna memilih pemeriksaan native Figma; mode Present belum diuji.

## Acuan dan cara melanjutkan

- PRD aktif: `docs/LokasiQ-PRD-v0.2.md`, revisi internal 0.6.
- Fondasi visual: `docs/design-system.md`, espresso, krem, Playfair Display dan Poppins.
- Rincian layar dan jalur alternatif: `docs/LokasiQ-Stitch-Master-Prompt.md`, terutama bagian 7–9B.
- Saat alat tersedia, baca struktur dan screenshot file terlebih dahulu; identifikasi layar yang sudah ada sebelum menambahkan. Gunakan komponen, ukuran, pola navigasi dan tokens file bila sesuai keputusan pengguna.
- Buat tambahan pada ruang/page yang jelas tanpa menimpa desain lama. Beri nama frame dan state konsisten serta sambungkan aksi ke halaman/dialog tujuan dengan konteks pesanan yang sama.
- Pilih dialog untuk konfirmasi singkat, drawer untuk pemeriksaan bukti/detail, halaman untuk pekerjaan panjang, dan toast untuk hasil singkat. Jangan menjadikan seluruh kondisi sebuah popup.
- Periksa struktur editable, font, reflow/overflow, state dan koneksi prototype. Simulasi desain tidak membuktikan backend atau pembayaran berjalan.

## Halaman admin — baseline 12

| ID | Halaman | Pekerjaan utama |
| --- | --- | --- |
| ADM-01 | Dashboard operasional | Antrean keputusan, SLA, kendala data, tawaran dan konsultasi. |
| ADM-02 | Manajemen pesanan | Pencarian, filter, urutan, pagination dan akses workspace. |
| ADM-03 | Workspace pesanan | Brief, area, verifikasi properti, penugasan, dua kanal percakapan dan audit. |
| ADM-04 | Katalog area | Tambah/edit zona, sumber, cakupan, status dan kesegaran. |
| ADM-05 | Katalog properti | Unit/listing, deduplikasi dan drawer verifikasi per pesanan. |
| ADM-06 | Manajemen mitra | Undangan, kompetensi, kapasitas, tawaran, pencabutan dan penggantian. |
| ADM-07 | Manajemen paket | Tiga komponen harga, versi/kebijakan, validasi dan publikasi. |
| ADM-08 | Pembayaran/refund | Transaksi, pemeriksaan refund, persetujuan, rekonsiliasi dan audit. |
| ADM-09 | Manajemen konsultasi | Usulan, kesepakatan, konfirmasi, reschedule dan catatan kehadiran. |
| ADM-10 | Permintaan layanan | Koreksi, perubahan kebutuhan, pengganti, pembatalan dan tindak lanjut. |
| ADM-11 | Pengaturan operasional | Kapasitas, kalender, respons tawaran, pengingat dan audit konfigurasi. |
| ADM-12 | Profil/keamanan | Profil, kontak, sesi, password dan tema. |

## Halaman mitra — baseline 6

| ID | Halaman | Pekerjaan utama |
| --- | --- | --- |
| PAR-01 | Beranda website mitra | Tawaran baru, review, tenggat dan konsultasi berikutnya. |
| PAR-02 | Tawaran penugasan | Pratinjau terbatas, batas respons, menerima/menolak dan hasilnya. |
| PAR-03 | Pesanan ditugaskan | Tugas aktif/riwayat, kesiapan data dan tindakan selanjutnya. |
| PAR-04 | Workspace analisis | Bukti, bobot/metode, skor, laporan, catatan internal dan versi. |
| PAR-05 | Konsultasi mitra | Ketersediaan, jadwal, agenda, tautan sesi, ringkasan dan pembatalan. |
| PAR-06 | Profil/ketersediaan | Kompetensi, ketersediaan, kapasitas sesuai kewenangan dan keamanan. |

## Dialog, drawer dan kondisi lanjutan

| Kelompok | Rancangan yang perlu dicocokkan dengan isi file |
| --- | --- |
| Area | Drawer detail sumber; konfirmasi mengirim rekomendasi admin; konfirmasi pilihan pelanggan; pilihan tersimpan; tenggat pilihan habis; fallback daftar ketika peta gagal. |
| Properti | Tambah/edit; verifikasi lengkap/unknown/gagal; peringatan unit duplikat; permintaan verifikasi ulang; konfirmasi mulai pencarian; serah data ke mitra; kelengkapan belum cukup. |
| Mitra | Undang dan hasil undangan; detail tawaran; konfirmasi menawarkan, menerima, menolak; tawaran expired/dialihkan; konflik penerimaan; tidak ada mitra tersedia; pencabutan dengan alasan; akses tugas dicabut. |
| Analisis/laporan | Minta perbaikan bukti; bobot bukan 100%; kandidat valid kurang dari dua; review basi; konfirmasi terbit versi pertama; hasil terbit; koreksi versi baru; riwayat dan perbandingan versi. |
| Refund | Drawer dasar keputusan, bukti dan komponen; persetujuan/penolakan; diproses penyedia; berhasil; gagal; hasil belum pasti; rekonsiliasi/retry aman dan konflik nominal. |
| Permintaan pelanggan | Ajukan koreksi fakta; perubahan kebutuhan dengan dampak biaya/tenggat; pembatalan; pengganti layak/tidak layak/hak terpakai; pengganti gagal dan refund komponen; keterlambatan dengan pilihan refund penuh/tenggat baru. |
| Konsultasi | Usulan waktu; konfirmasi ketersediaan; kesepakatan admin; jadwal ulang; perubahan kurang 24 jam; no-show pertama/berulang; mitra membatalkan/tidak hadir; pilihan jadwal baru/refund; catatan selesai dan ringkasan. |
| Paket/pengaturan | Perubahan belum disimpan; validasi nominal/kapasitas/waktu; harga belum ditetapkan; konfirmasi publikasi versi paket; perubahan berhasil/gagal. |
| Umum | Loading; data awal kosong; hasil filter kosong; jaringan gagal/retry; pesan/lampiran gagal; konflik data; sesi habis; akses ditolak; konfirmasi keluar. |

Setiap dialog menyebut objek pesanan/penugasan, akibat tindakan, tombol aksi spesifik dan Batal. Rancang close/Escape, fokus kembali ke pemicu, kondisi sedang diproses, gagal dan hasil sukses. Form yang gagal mempertahankan input yang masih aman.

## Batas alur yang wajib dipertahankan

- Admin meninjau area, mencari/verifikasi properti, mengoordinasikan konsultasi dan menyetujui refund. Admin tidak menerbitkan laporan final.
- Mitra hanya memperoleh akses tugas setelah menerima dan selama penugasan aktif. Pratinjau tawaran tidak membuka rincian pembayaran atau thread pelanggan–admin.
- Mitra menerbitkan langsung setelah validasi lulus: minimum dua properti valid, bobot 100%, bukti lengkap dan review terkini. Tidak ada gerbang persetujuan akhir admin tambahan.
- Refund layak/disetujui/diproses/berhasil adalah kondisi berbeda. Nominal mengikuti snapshot pesanan dan riwayat refund, bukan angka hardcoded yang dianggap transaksi nyata.
- Laporan lama tetap tersimpan saat koreksi. Koreksi fakta tidak menggunakan hak pencarian pengganti.
- Pilihan area, perubahan brief dan tenggat baru memerlukan keputusan pelanggan. Tidak ada perpanjangan SLA otomatis ketika menunggu mitra.
- Pisahkan thread pelanggan–admin dan catatan internal admin–mitra, termasuk composer serta audience-nya.
