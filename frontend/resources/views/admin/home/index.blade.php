@extends('layouts.app')
@section('description', 'Prioritaskan pesanan, draf rekomendasi ML, tenggat SLA, dan keputusan operasional.')
@section('action')
<a class="button primary" href="{{ route('admin.orders') }}">Lihat seluruh pesanan</a>
@endsection
@section('content')
@php
    $orderCollection = collect($orders);
    $awaitingArea = $orderCollection->filter(fn ($o) => ($o['status_value'] ?? '') === 'awaiting_area_choice' || str_contains(strtolower($o['status']), 'pilihan area'));
    $publishedOrders = $orderCollection->filter(fn ($o) => ($o['stage'] ?? 0) >= 4);
    $confirmedSessions = collect($sessions)->filter(fn ($s) => str_contains(strtolower($s['status']), 'terkonfirmasi'));
    $firstActionOrder = $awaitingArea->first() ?? $orderCollection->first();
    $nextSession = $confirmedSessions->first() ?? collect($sessions)->first();
@endphp
<div class="grid-4 mobile-pair">
    <article class="metric">
        <span>Pesanan dipantau</span>
        <strong>{{ $orderCollection->count() }}</strong>
        <small>{{ !empty($usingRealDatabase) ? 'Tercatat di database aktif' : 'Seluruh pesanan contoh' }}</small>
    </article>
    <article class="metric">
        <span>Menunggu pilihan area</span>
        <strong>{{ $awaitingArea->count() }}</strong>
        <small>{{ $awaitingArea->first()['name'] ?? 'Semua sudah terpilih' }}</small>
    </article>
    <article class="metric">
        <span>Laporan resmi terbit</span>
        <strong>{{ $publishedOrders->count() }}</strong>
        <small>Snapshot immutable aktif</small>
    </article>
    <article class="metric">
        <span>Konsultasi terkonfirmasi</span>
        <strong>{{ $confirmedSessions->count() }}</strong>
        <small>{{ $nextSession ? $nextSession['name'].' · '.$nextSession['date'] : 'Belum ada jadwal' }}</small>
    </article>
</div>

@if($firstActionOrder)
<div class="notice warning" style="margin-top:24px">
    <x-icon name="triangle-alert" />
    <div>
        <strong>Tindak lanjut operasional tersedia</strong>
        Pantau pesanan <strong>{{ $firstActionOrder['name'] }}</strong> ({{ $firstActionOrder['status'] }}) atau tinjau permintaan dukungan &amp; refund aktif.
        <div class="actions">
            <a class="button small" href="{{ route('admin.order', ['order' => $firstActionOrder['id']]) }}">Buka workspace pesanan</a>
            <a class="button small" href="{{ route('admin.requests') }}">Tinjau permintaan</a>
        </div>
    </div>
</div>
@endif

<div class="section-title">
    <h2>Prioritas operasional</h2>
    <span class="caption"><span class="lq-live-dot"></span>{{ !empty($usingRealDatabase) ? 'Live Database · Spatial ML v2.1-t4 Ready' : 'Mode Pratinjau' }}</span>
</div>
<x-order-table :orders="$orders" role="admin" />

<div class="grid-2" style="margin-top:25px">
    <div class="panel">
        <span class="eyebrow">AGENDA KONSULTASI</span>
        <h3 style="margin-top:6px">Sesi berikutnya</h3>
        @if($nextSession)
            <p class="small muted" style="margin:12px 0 18px">{{ $nextSession['date'] }} · {{ $nextSession['time'] }}<br>{{ $nextSession['name'] }} · Mitra {{ $nextSession['partner'] }}</p>
        @else
            <p class="small muted" style="margin:12px 0 18px">Belum ada sesi konsultasi terjadwal dalam waktu dekat.</p>
        @endif
        <a class="button" href="{{ route('admin.consultations') }}">Buka manajemen konsultasi</a>
    </div>
    <div class="panel">
        <span class="eyebrow">MESIN OTOMASI &amp; ML</span>
        <h3 style="margin-top:6px">Kesiapan sistem pilot</h3>
        <ul class="timeline" style="margin-top:16px">
            <li>
                <strong>Spatial ML Service (v2.1-t4)</strong>
                <small>Endpoint draf shortlist <code>/admin/pesanan/{order}/area/draf-ml</code> aktif</small>
            </li>
            <li>
                <strong>Scheduler &amp; Queue Tahap 8</strong>
                <small>Auto-reoffer mitra (5 mnt), deadline area AC-09 (10 mnt), monitor SLA (15 mnt)</small>
            </li>
        </ul>
    </div>
</div>
@endsection
