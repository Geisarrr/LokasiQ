@extends('layouts.app')
@section('hide-page-heading', 'true')
@section('content')
<x-customer-heading :page-key="$pageKey" :title="$title" kicker="PELACAK PROGRES RISET & RIWAYAT PESANAN" description="Kelola seluruh pesanan riset, pantau tahap pekerjaan, dan akses laporan komparasi Anda.">
<a class="button primary" href="{{ route('customer.brief') }}">
<x-icon name="plus" /> Rencana baru</a>
</x-customer-heading>
<div class="cx-order-filters glass" aria-label="Filter status pesanan">@foreach(['all'=>'Semua pesanan','waiting'=>'Menunggu tindakan','progress'=>'Sedang diproses','published'=>'Laporan terbit'] as $value=>$label)<button type="button" data-customer-filter="{{ $value }}" aria-pressed="{{ $loop->first?'true':'false' }}">{{ $label }}</button>@endforeach</div>
<div class="cx-card-grid" data-customer-orders>
@foreach($orders as $row)
<article class="panel glass cx-order-card" data-customer-order data-status="{{ $row['id']===103?'published':($row['stage']<=2?'waiting':'progress') }}">
    <div class="card-top">
<span class="caption">#LKQ-2026-{{ $row['id'] }}</span>
<x-badge :tone="$row['tone']">{{ $row['status'] }}</x-badge>
</div>
    <h2>{{ $row['concept'] }} · {{ $row['name'] }}</h2>
<p class="small muted">
<x-icon name="map-pin" /> {{ $row['area'] }} · {{ $row['city'] }}</p>
    <div class="cx-chips">
<span>Luas ≥ {{ $row['size'] }} m²</span>
<span>Sewa ≤ Rp{{ number_format($row['budget']/1000000,0,',','.') }} jt / tahun</span>
<span>{{ $row['payment'] }}</span>
</div>
    <div class="cx-card-foot">
<span class="small muted">{{ $row['stage']===0?'Lengkapi kebutuhan Anda':($row['id']===103?'Laporan versi 1 tersedia':'Menunggu pilihan area Anda') }}</span>
<a class="text-link" href="{{ route('customer.order', ['order'=>$row['id']]) }}">Lihat pesanan <x-icon name="arrow-right" />
</a>
</div>
</article>
@endforeach
</div>
<div class="empty-state" data-customer-filter-empty hidden>
<x-icon name="search" />
<h3>Belum ada pesanan pada tahap ini.</h3>
<button class="button" data-customer-filter="all" aria-pressed="false">Tampilkan semua pesanan</button>
</div>
<section class="cx-section">
<div class="cx-section-head">
<div>
<span class="eyebrow">AREA & FOKUS RISET CONTOH</span>
<h2>2 klaster untuk ditinjau lebih lanjut</h2>
</div>
<a class="text-link" href="{{ route('customer.map') }}">Tinjau pilihan area <x-icon name="arrow-right" />
</a>
</div>
<div class="cx-two equal">@foreach(array_slice($areas,0,2) as $area)<article class="panel glass cx-stack">
<x-badge>AREA PRIORITAS {{ $loop->iteration }}</x-badge>
<h2>{{ $area['name'] }}</h2>
<p class="small muted">{{ $area['context'] }}</p>
<x-customer-map compact />
<div class="cx-mini-metrics">
<div>
<small>KAWASAN</small>
<strong>{{ $area['city'] }}</strong>
</div>
<div>
<small>STATUS</small>
<strong>Menunggu pilihan</strong>
</div>
<div>
<small>ACUAN</small>
<strong>Kriteria brief</strong>
</div>
<div>
<small>BUKTI</small>
<strong>Kurasi contoh</strong>
</div>
</div>
</article>@endforeach</div>
</section>
<section class="cx-section">
<div class="cx-section-head">
<div>
<span class="eyebrow">KOMUNIKASI DUA ARAH · RUANG SEDUH</span>
<h2>Thread klarifikasi & catatan khusus</h2>
</div>
<a class="text-link" href="{{ route('customer.messages',['order'=>101]) }}">Buka saluran pesanan <x-icon name="arrow-up-right" />
</a>
</div>
<x-chat role="customer" />
</section>
@endsection
