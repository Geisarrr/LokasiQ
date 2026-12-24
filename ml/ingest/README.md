# Pengambilan data LokasiQ

Satu skrip untuk satu sumber. Semua dijalankan dari folder `ml/`.

```sh
pip install -r ingest/requirements.txt
```

| Skrip | Perintah | API key | Hasil di `data/features/` |
| --- | --- | --- | --- |
| OpenStreetMap | `python -m ingest.osm` | Tidak | `osm.csv`, `cafes_osm.csv` |
| WorldPop | `python -m ingest.worldpop` | Tidak | `worldpop.csv` |
| GTFS Transjakarta | `python -m ingest.gtfs` | Tidak | `gtfs.csv` |
| Overture Places | `python -m ingest.overture` | Tidak | `overture.csv`, `cafes_overture.csv` |
| InaRISK BNPB | `python -m ingest.inarisk` | Tidak | `inarisk.csv` |
| BPS WebAPI | `python -m ingest.bps --help` | `BPS_API_KEY` | `bps.csv` |

Coba satu zona dulu: `python -m ingest.osm --only jaksel-tebet-barat`

API key diisi lewat terminal dan jangan disimpan di repo:

```sh
export BPS_API_KEY="..."
```

## Jeda, limit, dan melanjutkan

Tekan `Ctrl+C` untuk menjeda. Untuk melanjutkan, **jalankan perintah yang sama persis**; `--only` atau `--period` yang berbeda dianggap pekerjaan lain.

| Skrip | Dilanjutkan dari |
| --- | --- |
| `osm`, `inarisk` | Zona yang belum selesai; hasil tersimpan per zona |
| `worldpop`, `gtfs` | Byte terakhir unduhan, bila server mendukungnya; kalau tidak, unduhan diulang |
| `overture` | Pembacaan S3 diulang bila terputus di tengah; hasil yang sudah selesai dibaca dipakai lagi |
| `bps vars`, `bps periods` | Halaman terakhir, selama belum lewat 1 hari |
| `bps domains`, `bps data` | Hanya satu permintaan, jadi diulang |

- **Kena limit:** skrip menunggu sesuai permintaan server lalu mencoba lagi. Bila tetap ditolak atau jedanya lebih dari 2 menit, skrip berhenti dengan kode keluar 75 dan progresnya tersimpan.
- **Zona gagal** tidak ditandai selesai, jadi hanya zona itu yang diulang. Tiga zona gagal berturut-turut menghentikan skrip.
- **Mulai dari awal:** tambahkan `--restart` (tidak ada di `worldpop` dan `gtfs`; di sana pakai `--refresh` untuk mengunduh ulang). Setelah semua zona selesai, catatan progres dihapus otomatis.
- Jangan mengedit `cafes_osm.csv` saat `osm` sedang berjalan karena berkasnya ditulis setiap zona. Jeda dulu.

Catatan progres ada di `data/raw/state/`.

## Aturan hasil

- Sel kosong berarti **tidak diketahui**, bukan nol.
- Satu baris = satu zona per `period` (YYYY-MM). Menjalankan ulang pada bulan yang sama memperbarui baris itu; bulan lain tidak berubah.
- Daftar zona dibaca dari `data/jabodetabek_areas.csv` dan tidak pernah diubah.
- Unduhan mentah masuk ke `data/raw/`, yang diabaikan Git.

## Catatan per sumber

- **OSM:** isi `concept`, `price_class`, dan `checked_at` langsung di `cafes_osm.csv`; ketiganya tidak ditimpa saat skrip dijalankan ulang. Hitungan dikosongkan bila kurang dari 10 tempat terpetakan dalam 1 km. Jarak dihitung ke titik tengah bangunan atau taman.
- **WorldPop:** estimasi penduduk yang tinggal, bukan orang yang lewat.
- **GTFS:** hanya Transjakarta, sehingga jarak untuk Bogor atau Bekasi bisa sangat jauh. Stasiun kereta berasal dari OSM.
- **Overture:** jangan dijumlahkan dengan OSM karena kafe yang sama bisa muncul di keduanya.
- **InaRISK:** indeks bahaya 0–1 pada raster 100 m, bukan riwayat banjir per alamat.
- **BPS:** cari kode wilayah, variabel, dan periode lebih dulu. Angkanya berlaku untuk wilayah, bukan satu zona.

## Atribusi

Tampilkan "© OpenStreetMap contributors", `"Layanan ini menggunakan API Badan Pusat Statistik (BPS)."`, serta sebutkan WorldPop, Overture Maps, BNPB, dan PT Transportasi Jakarta bila datanya dipakai dalam laporan.
