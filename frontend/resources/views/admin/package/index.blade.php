@extends('layouts.app')
@section('description', 'Satu paket dengan komponen harga dan versi yang jelas.')
@section('content')
@if($role==='public')<div class="page-heading">
<div>
<span class="eyebrow">SATU RENCANA, SATU LAYANAN</span>
<x-page-title :page-key="$pageKey" :title="$title" />
<p class="page-description">Pahami area, bandingkan properti, dan diskusikan pilihan Anda.</p>
</div>
</div>@endif<div class="split">
<div class="stack">
<div class="dark-panel">
<span class="eyebrow">PAKET RISET LOKASI COFFEE SHOP</span>
<h2>Dasar yang jelas untuk langkah pertama.</h2>
<p>Minimum 2 dan maksimum 3 properti total, satu laporan, dan konsultasi 30 menit.</p>
<div class="hero-meta">
<div>
<small>CAKUPAN</small>
<strong>Jabodetabek</strong>
</div>
<div>
<small>VERIFIKASI</small>
<strong>Jarak jauh</strong>
</div>
<div>
<small>TARGET LAPORAN</small>
<strong>2–3 hari kerja*</strong>
</div>
</div>
</div>
<div class="panel" id="area">
<h3>Analisis area</h3>
<p class="small" style="margin-top:12px">Rekomendasi area disiapkan setelah pembayaran sah. Pelanggan menentukan pilihannya dari rekomendasi yang ditinjau admin.</p>
</div>
<div class="panel" id="properti">
<h3>Perbandingan properti</h3>
<p class="small" style="margin-top:12px">Tinjau sewa, ukuran, kebutuhan wajib, sumber dan waktu verifikasi. Listing aktif tidak otomatis berarti unit tersedia.</p>
</div>
<div class="panel" id="konsultasi">
<h3>Konsultasi 30 menit</h3>
<p class="small" style="margin-top:12px">Bahas hasil laporan bersama mitra. Jadwal dikonfirmasi admin setelah kesepakatan kedua pihak.</p>
</div>
<p class="caption">*Target dihitung sejak pembayaran terverifikasi dan brief lengkap. Ketentuan layanan tetap berlaku. Skor kesesuaian bukan jaminan keberhasilan usaha.</p>
</div>
<aside class="panel glass stack">
<h2>Rincian layanan</h2>
<dl class="detail-list">
<div>
<dt>Pencarian & verifikasi</dt>
<dd>Belum ditetapkan</dd>
</div>
<div>
<dt>Analisis & laporan</dt>
<dd>Belum ditetapkan</dd>
</div>
<div>
<dt>Konsultasi</dt>
<dd>Belum ditetapkan</dd>
</div>
<div>
<dt>Total jasa</dt>
<dd>Belum ditetapkan</dd>
</div>
</dl>
<div class="notice warning">Harga dan kesiapan layanan perlu ditetapkan sebelum pembayaran diaktifkan. Biaya jasa terpisah dari sewa properti.</div>@if($role==='admin')<button class="button" data-catalog-action="Simpan draf paket">Sunting draf paket</button>
<button class="button primary" disabled>Publikasikan paket</button>@else<a class="button primary" href="{{ route('register') }}">Mulai dari rencana Anda <x-icon name="arrow-right" />
</a>@endif<div class="notice success" data-catalog-result hidden>
</div>
</aside>
</div>
@endsection
