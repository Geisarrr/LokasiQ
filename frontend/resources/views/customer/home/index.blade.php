@extends('layouts.app')
@section('hide-page-heading', 'true')
@section('content')
@php
    $orderList = array_values($orders);
    $activeOrder = collect($orderList)->first(fn ($o) => ($o['stage'] ?? 0) < 4) ?? ($orderList[0] ?? null);
    $publishedOrder = collect($orderList)->first(fn ($o) => ($o['stage'] ?? 0) >= 4) ?? $activeOrder;
@endphp
<section class="cx-hero">
    <img src="{{ asset('assets/images/cafe.jpg') }}" alt="" aria-hidden="true">
    <div class="cx-hero-copy">
        <span class="eyebrow">JABODETABEK · SPATIAL INTELLIGENCE COFFEE SHOP</span>
        <x-page-title :page-key="$pageKey" :title="$title" />
        <p>Uji potensi titik peta Jabodetabek secara langsung dengan model ML spasial kami, lalu lanjutkan ke riset kandidat ruko terverifikasi bersama mitra analis.</p>
        <div class="actions">
            <a class="button primary" href="{{ route('customer.map') }}">Eksplorasi peta ML <x-icon name="arrow-right" /></a>
            @if($publishedOrder)
                <a class="button" href="{{ route('customer.report', ['order' => $publishedOrder['id'], 'version' => 1]) }}">
                    <x-icon name="file-text" /> {{ !empty($usingRealDatabase) ? 'Buka laporan terbaru' : 'Lihat contoh laporan' }}
                </a>
            @else
                <a class="button" href="{{ route('customer.brief') }}"><x-icon name="clipboard-list" /> Mulai brief lokasi</a>
            @endif
        </div>
        <div class="cx-hero-metrics">
            <div>
                <strong>5.815</strong>
                <small>Sel H3 Jabodetabek</small>
            </div>
            <div>
                <strong>42</strong>
                <small>Koridor komersial utama</small>
            </div>
            <div>
                <strong>30 menit</strong>
                <small>Konsultasi 1-on-1 analis</small>
            </div>
        </div>
    </div>
</section>

<form class="cx-search glass" action="{{ route('customer.map') }}" method="get">
    <div>
        <label for="cx-city">KOTA / KAWASAN</label>
        <select id="cx-city" name="city">
            <option value="all">Seluruh Jabodetabek</option>
            <option value="Jakarta Selatan">Jakarta Selatan</option>
            <option value="Tangerang Selatan">Tangerang Selatan</option>
            <option value="Depok">Depok</option>
            <option value="Kota Bekasi">Kota Bekasi</option>
        </select>
    </div>
    <div>
        <label for="cx-concept">FORMAT KEDAI</label>
        <select id="cx-concept" name="concept">
            <option value="takeaway">Takeaway</option>
            <option value="dine_in">Dine-In</option>
        </select>
    </div>
    <div>
        <label for="cx-budget">TARGET SEWA / TAHUN</label>
        <select id="cx-budget" name="budget">
            <option value="150">Hingga Rp150 juta</option>
            <option value="180" selected>Hingga Rp180 juta</option>
            <option value="250">Hingga Rp250 juta</option>
        </select>
    </div>
    <button class="button primary">Cek skor di peta <x-icon name="arrow-up-right" /></button>
</form>

<section class="cx-section">
    <div class="cx-section-head">
        <div>
            <span class="eyebrow">TRANSPARANSI DATA &amp; PERTIMBANGAN</span>
            <h2>3 langkah menemukan ruang yang sesuai.</h2>
        </div>
        <p class="small">Kebutuhan Anda menjadi acuan. Bukti, skor indikatif, dan keterbatasan data selalu terlihat terbuka di setiap tahap.</p>
    </div>
    <div class="cx-steps">
        @foreach([
            ['map', 'Eksplorasi mandiri di peta ML', 'Klik titik mana saja di Jabodetabek untuk membaca skor indikatif Takeaway/Dine-In, faktor pendukung, dan alternatif terdekat.', ['5.815 sel spasial H3 resolusi-8', 'Skor indikatif + atribusi BPS transparan']],
            ['scan-search', 'Verifikasi kandidat ruko nyata', 'Tim LokasiQ mencari dan memverifikasi ketersediaan fisik, daya listrik, sumber air, serta harga sewa tahunan aktual.', ['Sumber & waktu konfirmasi tercatat', 'Kriteria wajib tanpa asumsi tersembunyi']],
            ['file-text', 'Laporan resmi & diskusi 30 menit', 'Baca komparasi berbobot yang dinilai langsung oleh mitra analis, lengkap dengan sesi konsultasi 1-on-1.', ['Snapshot laporan immutable & ekspor cetak', 'Sesi konsultasi terjadwal + ringkasan']]
        ] as [$icon, $label, $description, $points])
        <article class="panel glass">
            <span class="cx-feature-icon"><x-icon :name="$icon" /></span>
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
            <span class="eyebrow">KATALOG KORIDOR · {{ !empty($usingRealDatabase) ? 'DATABASE AKTIF' : 'DATA CONTOH' }}</span>
            <h2>Koridor rekomendasi Jabodetabek</h2>
        </div>
        <a class="text-link" href="{{ route('customer.map') }}">Buka peta interaktif <x-icon name="arrow-right" /></a>
    </div>
    <x-customer-area-cards :areas="array_slice($areas, 0, 3)" />
</section>

@if($activeOrder)
<section class="cx-section cx-dark cx-cta">
    <div>
        <span class="eyebrow">STATUS RISET AKTIF ANDA</span>
        <h2>{{ $activeOrder['name'] }} — {{ $activeOrder['status'] }}.</h2>
        <p>Konsep {{ $activeOrder['concept'] }} · Cakupan {{ $activeOrder['city'] }} · Tenggat {{ $activeOrder['deadline'] }}.</p>
    </div>
    <div class="actions">
        <a class="button primary" href="{{ route('customer.order', ['order' => $activeOrder['id']]) }}">Buka detail pesanan <x-icon name="arrow-right" /></a>
        @if($publishedOrder)
            <a class="button primary" href="{{ route('customer.consultation', ['order' => $publishedOrder['id']]) }}">Jadwal konsultasi</a>
        @endif
    </div>
</section>
@endif
<x-customer-benefits />
@endsection
