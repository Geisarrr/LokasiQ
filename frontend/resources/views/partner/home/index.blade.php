@extends('layouts.app')
@section('description', 'Tawaran baru, penugasan aktif, dan sesi konsultasi 30 menit milik Anda.')
@section('action')
<a class="button primary" href="{{ route('partner.offers') }}">Tinjau tawaran</a>
@endsection
@section('content')
@php
    $partnerOrders = !empty($usingRealDatabase)
        ? $orders
        : array_intersect_key($orders, array_flip([102, 103]));
    $spotlight = collect($partnerOrders)->first();
@endphp
<div class="dark-panel">
    <x-badge tone="warning">{{ !empty($usingRealDatabase) ? 'Penugasan Aktif · Database' : 'Tawaran baru · data contoh' }}</x-badge>
    <h2>{{ $spotlight ? $spotlight['name'].' — '.$spotlight['status'].'.' : 'Belum ada penugasan aktif saat ini.' }}</h2>
    <p>{{ $spotlight ? 'Konsep '.$spotlight['concept'].' di '.$spotlight['city'].'. Tinjau bukti verifikasi, bobot kriteria 100%, dan terbitkan laporan langsung.' : 'Saat Admin mengirimkan tawaran penugasan baru, pratinjau terbatas akan muncul di menu Tawaran.' }}</p>
    @if($spotlight)
    <div class="hero-meta">
        <div>
            <small>KONSEP</small>
            <strong>{{ $spotlight['concept'] }}</strong>
        </div>
        <div>
            <small>HASIL LAYANAN</small>
            <strong>Laporan resmi + konsultasi 30 menit</strong>
        </div>
        <div>
            <small>TENGGAT LAPORAN</small>
            <strong>{{ $spotlight['deadline'] }}</strong>
        </div>
    </div>
    <div class="actions">
        <a class="button" href="{{ route('partner.analysis', ['order' => $spotlight['id']]) }}">Buka ruang analisis <x-icon name="arrow-right" /></a>
    </div>
    @else
    <div class="actions">
        <a class="button" href="{{ route('partner.offers') }}">Cek daftar tawaran <x-icon name="arrow-right" /></a>
    </div>
    @endif
</div>

<div class="section-title">
    <h2>Lanjutkan pekerjaan Anda</h2>
    <a class="text-link" href="{{ route('partner.assignments') }}">Semua penugasan</a>
</div>

@if(count($partnerOrders) > 0)
<div class="grid-2">
    @foreach($partnerOrders as $id => $item)
    <article class="panel glass order-card">
        <span class="caption">{{ $item['public_number'] ?? '#LKQ-2026-'.$id }}</span>
        <h3>{{ $item['name'] }}</h3>
        <x-badge :tone="$item['tone']">{{ $item['status'] }}</x-badge>
        <p class="small muted">{{ $item['city'] }} · {{ $item['deadline'] }}</p>
        <a class="button primary" href="{{ route('partner.analysis', ['order' => $id]) }}">{{ ($item['stage'] ?? 0) >= 4 ? 'Tinjau laporan' : 'Lanjutkan analisis' }} <x-icon name="arrow-right" /></a>
    </article>
    @endforeach
</div>
@else
<div class="empty-state">
    <h3>Belum ada penugasan aktif</h3>
    <p>Periksa halaman Tawaran untuk menerima penugasan riset lokasi baru.</p>
</div>
@endif

<div class="section-title">
    <h2>Agenda berikutnya</h2>
</div>
<x-session-list :sessions="$sessions" role="partner" />
@endsection
