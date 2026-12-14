@extends('layouts.app')
@section('hide-page-heading', 'true')
@section('content')
<section class="cx-hero">
    <img src="{{ asset('assets/images/cafe.jpg') }}" alt="" aria-hidden="true">
    <div class="cx-hero-copy">
        <span class="eyebrow">JABODETABEK · RISET LOKASI COFFEE SHOP</span>
        <x-page-title :page-key="$pageKey" :title="$title" />
        <p>Kenali area, bandingkan kandidat ruko, dan diskusikan kebutuhan kedai pertama Anda. Setiap pilihan dimulai dari konteks yang jelas.</p>
        <div class="actions">
<a class="button primary" href="{{ route('customer.brief') }}">Mulai riset lokasi <x-icon name="arrow-right" />
</a>
<a class="button" href="{{ route('customer.report', ['order'=>103,'version'=>1]) }}">
<x-icon name="file-text" /> Lihat contoh laporan</a>
</div>
        <div class="cx-hero-metrics">
<div>
<strong>3</strong>
<small>Koridor contoh</small>
</div>
<div>
<strong>2</strong>
<small>Kandidat per laporan contoh</small>
</div>
<div>
<strong>30 menit</strong>
<small>Diskusi bersama analis</small>
</div>
</div>
    </div>
</section>
<form class="cx-search glass" action="{{ route('customer.map') }}" method="get">
    <div>
<label for="cx-city">KOTA / KAWASAN</label>
<select id="cx-city" name="city">
<option value="all">Seluruh Jabodetabek</option>
<option>Jakarta Selatan</option>
<option>Tangerang Selatan</option>
<option>Depok</option>
</select>
</div>
    <div>
<label for="cx-concept">FORMAT KEDAI</label>
<select id="cx-concept" name="concept">
<option>Dine-in specialty</option>
<option>Takeaway</option>
<option>Micro roastery</option>
</select>
</div>
    <div>
<label for="cx-budget">TARGET SEWA / TAHUN</label>
<select id="cx-budget" name="budget">
<option value="180">Hingga Rp180 juta</option>
<option value="150">Hingga Rp150 juta</option>
<option value="250">Hingga Rp250 juta</option>
</select>
</div>
    <button class="button primary">Eksplorasi koridor <x-icon name="arrow-up-right" />
</button>
</form>
<section class="cx-section">
    <div class="cx-section-head">
<div>
<span class="eyebrow">TRANSPARANSI DATA & PERTIMBANGAN</span>
<h2>3 langkah menemukan ruang yang sesuai.</h2>
</div>
<p class="small">Kebutuhan menjadi acuan. Bukti dan keterbatasan tetap terlihat di setiap tahap.</p>
</div>
    <div class="cx-steps">
        @foreach([['clipboard-list','Brief & kebutuhan spesifik','Ceritakan konsep, kebutuhan operasional, anggaran sewa, serta karakter pelanggan kedai Anda.',['Konsep dan kriteria wajib','Batas sewa dan luas minimum']],['scan-search','Pencarian & verifikasi kandidat','Tinjau konteks koridor dan bukti tiap unit fisik sebelum membandingkan pilihan.',['Sumber serta waktu konfirmasi','Listrik, air, akses, dan peruntukan']],['file-text','Laporan & diskusi 1-on-1','Baca perbandingan berbobot dan bahas pertimbangan keputusan bersama mitra analis.',['Metode dan nilai indikator terbuka','Sesi konsultasi 30 menit']]] as [$icon,$label,$description,$points])
        <article class="panel glass">
<span class="cx-feature-icon">
<x-icon :name="$icon" />
</span>
<h3>{{ $label }}</h3>
<p>{{ $description }}</p>
<ul>@foreach($points as $point)<li>{{ $point }}</li>@endforeach</ul>
</article>
        @endforeach
    </div>
</section>
<section class="cx-section">
<div class="cx-section-head">
<div>
<span class="eyebrow">KATALOG INTELIJEN · DATA CONTOH</span>
<h2>Koridor rekomendasi Jabodetabek</h2>
</div>
<a class="text-link" href="{{ route('customer.map') }}">Eksplorasi seluruh area <x-icon name="arrow-right" />
</a>
</div>
<x-customer-area-cards :areas="$areas" />
</section>
<section class="cx-section cx-dark cx-cta">
<div>
<span class="eyebrow">STATUS RISET AKTIF ANDA</span>
<h2>Ruang Seduh: pilih area untuk langkah berikutnya.</h2>
<p>Rekomendasi area contoh telah disiapkan. Pilihan Anda menjadi acuan pencarian dan verifikasi kandidat properti.</p>
</div>
<div class="actions">
<a class="button primary" href="{{ route('customer.order', ['order'=>101]) }}">Buka pesanan aktif <x-icon name="arrow-right" />
</a>
<a class="button primary" href="{{ route('customer.consultation', ['order'=>103]) }}">Pilih waktu konsultasi</a>
</div>
</section>
<x-customer-benefits />
@endsection
