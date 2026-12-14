@extends('layouts.app')
@section('content')
<article class="legal-page">
<span class="eyebrow">INFORMASI LAYANAN</span>
<x-page-title :page-key="$pageKey" :title="$title" />
<div class="notice info" style="margin:25px 0">Draf konten produk untuk review frontend; redaksi kebijakan belum final.</div>
<section>
<h2>Cakupan layanan</h2>
<p>Riset lokasi untuk coffee shop pertama di Jabodetabek. Satu paket mencakup 2–3 properti total, laporan, dan konsultasi 30 menit.</p>
</section>
<section>
<h2>Verifikasi dan batas data</h2>
<p>Verifikasi dilakukan jarak jauh berdasarkan sumber dan bukti yang dicatat. Survei fisik, pemeriksaan legal, dan negosiasi dilakukan pelanggan. Skor bukan prediksi omzet atau peluang sukses.</p>
</section>
<section>
<h2>Pembayaran dan tenggat</h2>
<p>Pengerjaan dimulai setelah pembayaran terverifikasi dan kebutuhan lengkap. Target laporan 2–3 hari kerja mengikuti ketentuan pesanan. Harga jasa belum ditetapkan.</p>
</section>
<section>
<h2>Pembatalan dan refund</h2>
<p>Kelayakan serta nominal mengikuti snapshot pembelian dan pekerjaan yang telah dimulai. Refund perlu persetujuan admin dan status penyedia; disetujui belum berarti dana diterima.</p>
</section>
<section>
<h2>Koreksi, pengganti, dan jadwal</h2>
<p>Koreksi fakta dipisahkan dari perubahan preferensi. Pengganti tersedia satu kali dalam 7 hari kalender dari laporan pertama bila kandidat tersedia tersisa kurang dari dua. Hak reschedule biasa dan pengecualian pelanggan dicatat terpisah.</p>
</section>
</article>
@endsection
