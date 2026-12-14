@extends('layouts.app')
@section('content')
<article class="legal-page">
<span class="eyebrow">INFORMASI LAYANAN</span>
<x-page-title :page-key="$pageKey" :title="$title" />
<div class="notice info" style="margin:25px 0">Draf konten produk untuk review frontend; redaksi kebijakan belum final.</div>
<section>
<h2>Data yang digunakan</h2>
<p>Akun, kebutuhan kedai, pesanan, bukti, percakapan, laporan, serta jadwal digunakan dalam konteks layanan terkait.</p>
</section>
<section>
<h2>Akses berdasarkan role</h2>
<p>Pelanggan mengakses pesanannya sendiri. Mitra mengakses penugasan aktifnya. Percakapan pelanggan–admin dipisahkan dari catatan internal admin–mitra.</p>
</section>
<section>
<h2>Kontak dan sumber properti</h2>
<p>Kontak properti dibagikan sesuai izin sumber. Bukti dan sumber harus dicatat bersama waktu pembaruan.</p>
</section>
<section>
<h2>Pratinjau frontend</h2>
<p>Versi ini memakai data contoh. Draf dan perubahan UI dapat disimpan dalam browser ini. Form login tidak membuat sesi autentikasi produksi.</p>
</section>
<section>
<h2>Ketentuan yang belum final</h2>
<p>Masa penyimpanan, saluran permintaan data, dan kebijakan operasional final akan ditetapkan sebelum peluncuran. Tidak ada sertifikasi atau masa simpan yang diklaim oleh pratinjau ini.</p>
</section>
</article>
@endsection
