@extends('layouts.app')
@section('description', 'Prioritaskan pesanan, tenggat, dan keputusan yang diperlukan.')
@section('action')
<a class="button primary" href="{{ route('admin.orders') }}">Lihat seluruh pesanan</a>
@endsection
@section('content')
<div class="grid-4 mobile-pair">
<article class="metric">
<span>Pesanan dipantau</span>
<strong>{{ count($orders) }}</strong>
<small>Seluruh pesanan contoh</small>
</article>
<article class="metric">
<span>Perlu keputusan</span>
<strong>2</strong>
<small>Refund dan penugasan</small>
</article>
<article class="metric">
<span>Perlu pilihan area</span>
<strong>1</strong>
<small>Ruang Seduh</small>
</article>
<article class="metric">
<span>Konsultasi terkonfirmasi</span>
<strong>1</strong>
<small>Kopi Sela · 27 Oktober</small>
</article>
</div>
<div class="notice warning" style="margin-top:24px">
<x-icon name="triangle-alert" />
<div>
<strong>Dua hal memerlukan keputusan</strong>Periksa permintaan refund Ruang Pagi dan penawaran penugasan Ruang Seduh.<div class="actions">
<a class="button small" href="{{ route('admin.requests') }}">Tinjau permintaan</a>
<a class="button small" href="{{ route('admin.order',['order'=>101]) }}">Buka penugasan</a>
</div>
</div>
</div>
<div class="section-title">
<h2>Prioritas operasional</h2>
</div>
<x-order-table :orders="$orders" role="admin" />
<div class="grid-2" style="margin-top:25px">
<div class="panel">
<h3>Agenda berikutnya</h3>
<p class="small muted" style="margin:15px 0">27 Okt · 10.00–10.30 WIB<br>Kopi Sela · Raka Pradana</p>
<a class="button" href="{{ route('admin.consultations') }}">Buka konsultasi</a>
</div>
<div class="panel">
<h3>Aktivitas terbaru</h3>
<ul class="timeline" style="margin-top:20px">
<li>
<strong>Bukti kandidat diperbarui</strong>
<small>Data contoh · 09.42 WIB</small>
</li>
<li>
<strong>Refund RF-105 menunggu persetujuan</strong>
<small>Data contoh · 09.12 WIB</small>
</li>
</ul>
</div>
</div>
@endsection
