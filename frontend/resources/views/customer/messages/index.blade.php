@extends('layouts.app')
@section('hide-page-heading', 'true')
@section('content')
<x-customer-context :order="$order" current="Percakapan & klarifikasi resmi" />
<header class="panel glass" style="padding:38px">
<x-customer-heading :page-key="$pageKey" :title="$title" kicker="KANAL PELANGGAN–ADMIN · TERPISAH DARI CATATAN INTERNAL MITRA" description="Sampaikan pertanyaan progres, verifikasi spesifikasi, serta koreksi faktual pada satu konteks pesanan.">
<x-badge tone="info">Pratinjau percakapan lokal</x-badge>
</x-customer-heading>
</header>
<div class="cx-two reverse cx-section">
<aside class="cx-stack">
<section class="panel">
<span class="eyebrow">PESANAN TERKAIT</span>
<h2 class="cx-spacer">{{ $order['name'] }}</h2>
<p class="cx-prose">{{ $order['area'] }} · {{ $order['concept'] }}</p>
<div class="cx-inset cx-spacer">
<strong>{{ $order['status'] }}</strong>
<p>Tenggat asli: {{ $order['deadline'] }}</p>
</div>
<div class="cx-info-rows">
<div>
<h3>Koreksi informasi faktual</h3>
<p>Luasan, sumber, status bukti, atau informasi kandidat.</p>
<button class="button cx-spacer" data-request="Ajukan koreksi fakta" @disabled($order['id']!==103)>Ajukan koreksi</button>
</div>
<div>
<h3>Klarifikasi kebutuhan operasional</h3>
<p>Uraikan konteks listrik, air, akses, dan konsep kedai.</p>
</div>
</div>
</section>
<section class="panel">
<h2>Berkas terkait pesanan</h2>
<div class="cx-file-row">
<x-icon name="file-text" />
<div>
<strong>Laporan riset versi 1</strong>
<small>{{ $order['id']===103?'Tersedia pada contoh':'Belum diterbitkan' }}</small>
</div>
<a class="button" href="{{ route('customer.report',['order'=>$order['id'],'version'=>1]) }}">Tinjau</a>
</div>
<div class="cx-file-row">
<x-icon name="clipboard-list" />
<div>
<strong>Parameter brief pesanan</strong>
<small>Kebutuhan yang menjadi acuan</small>
</div>
<a class="button" href="{{ route('customer.order',['order'=>$order['id']]) }}">Buka</a>
</div>
</section>
<section class="cx-dark">
<span class="eyebrow">KOORDINASI OPERASIONAL</span>
<h2>Pertanyaan tetap terhubung ke pesanan.</h2>
<p class="small">Pesan di pratinjau hanya tersimpan pada browser ini. Tidak ada admin yang menerima pesan atau status dibaca secara langsung.</p>
</section>
</aside>
<section class="cx-stack cx-chat-page">
<div class="notice info">
<x-icon name="shield-check" />
<div>Saluran pelanggan–admin terpisah dari catatan internal admin–mitra. Perubahan brief memerlukan persetujuan, bukan langsung berlaku dari pesan.</div>
</div>
<x-chat role="customer" />
<div class="panel">
<h3>Perlu melampirkan bukti?</h3>
<p class="cx-prose cx-spacer">Gunakan formulir layanan untuk mencatat konteks dan metadata bukti. Berkas tidak diunggah pada demo.</p>
<a class="button cx-spacer" href="{{ route('customer.support',['order'=>$order['id']]) }}">Buka pusat layanan</a>
</div>
</section>
</div>
@endsection
