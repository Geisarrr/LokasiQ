@extends('layouts.app')
@section('description', 'Rincian kebutuhan dan komponen jasa sebelum pembayaran.')
@section('content')
<div class="split">
<div class="stack">
<div class="panel">
<h2>Ringkasan kebutuhan</h2>
<p class="small muted" style="margin-top:15px" data-checkout-draft>Rencana {{ $order['name'] }} · {{ $order['concept'] }} · {{ $order['city'] }}</p>
<dl class="detail-list">
@if($dbOrder !== null)
<div>
<dt>Nomor pesanan</dt>
<dd>{{ $dbOrder->public_number }}</dd>
</div>
@endif
<div>
<dt>Hasil layanan</dt>
<dd>2–3 properti total</dd>
</div>
<div>
<dt>Laporan</dt>
<dd>Web dan versi cetak</dd>
</div>
<div>
<dt>Konsultasi</dt>
<dd>30 menit</dd>
</div>
<div>
<dt>Verifikasi</dt>
<dd>Jarak jauh</dd>
</div>
</dl>
</div>
<div class="notice info">
<x-icon name="info" />
<div>Survei fisik, legalitas, dan negosiasi tetap dilakukan pelanggan. <a class="text-link" href="{{ route('terms') }}">Baca ketentuan layanan</a>
</div>
</div>
</div>
<aside class="panel glass stack">
<h2>Rincian biaya jasa</h2>
<dl class="detail-list">
@if($dbOrder !== null)
@foreach($dbOrder->components as $component)
<div>
<dt>{{ $component->name }}</dt>
<dd>Rp{{ number_format($component->price_idr, 0, ',', '.') }}</dd>
</div>
@endforeach
<div>
<dt>Total</dt>
<dd>Rp{{ number_format($dbOrder->total_price_idr, 0, ',', '.') }}</dd>
</div>
@else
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
<dt>Total</dt>
<dd>Belum ditetapkan</dd>
</div>
@endif
</dl>
<label class="check">
<input type="checkbox">
<span>Saya telah meninjau kebutuhan dan ketentuan.</span>
</label>
<button class="button primary block" disabled>Pembayaran belum tersedia</button>
<div class="notice warning">Harga resmi dan kesiapan layanan belum ditetapkan. Tidak ada transaksi nyata pada frontend ini.</div>
<a class="text-link" href="{{ route('customer.brief') }}">Kembali ke kebutuhan</a>
</aside>
</div>
@endsection
