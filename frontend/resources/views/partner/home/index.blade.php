@extends('layouts.app')
@section('description', 'Tawaran baru, penugasan aktif, dan sesi konsultasi milik Anda.')
@section('action')
<a class="button primary" href="{{ route('partner.offers') }}">Tinjau tawaran</a>
@endsection
@section('content')
<div class="dark-panel">
<x-badge tone="warning">Tawaran baru · data contoh</x-badge>
<h2>Satu penugasan untuk keahlian Anda.</h2>
<p>Ruang Seduh membutuhkan tinjauan lokasi untuk konsep dine-in di Tebet dan Bintaro. Pelajari cakupan sebelum menerima.</p>
<div class="hero-meta">
<div>
<small>KONSEP</small>
<strong>Dine-in specialty</strong>
</div>
<div>
<small>HASIL LAYANAN</small>
<strong>Laporan + konsultasi 30 menit</strong>
</div>
<div>
<small>TENGGAT LAPORAN</small>
<strong>28 Okt 2026, 17.00 WIB</strong>
</div>
</div>
<div class="actions">
<a class="button" href="{{ route('partner.offers') }}">Pelajari penugasan <x-icon name="arrow-right" />
</a>
</div>
</div>
<div class="section-title">
<h2>Lanjutkan pekerjaan Anda</h2>
<a class="text-link" href="{{ route('partner.assignments') }}">Semua penugasan</a>
</div>
<div class="grid-2">@foreach([102,103] as $id)<article class="panel glass order-card">
<span class="caption">#LKQ-2026-{{ $id }}</span>
<h3>{{ $orders[$id]['name'] }}</h3>
<x-badge :tone="$orders[$id]['tone']">{{ $orders[$id]['status'] }}</x-badge>
<p class="small muted">{{ $orders[$id]['deadline'] }}</p>
<a class="button primary" href="{{ route('partner.analysis',['order'=>$id]) }}">{{ $id===103?'Tinjau laporan':'Lanjutkan analisis' }} <x-icon name="arrow-right" />
</a>
</article>@endforeach</div>
<div class="section-title">
<h2>Agenda berikutnya</h2>
</div>
<x-session-list :sessions="$sessions" role="partner" />
@endsection
