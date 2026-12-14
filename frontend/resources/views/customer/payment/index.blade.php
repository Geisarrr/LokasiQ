@extends('layouts.app')
@section('description', 'Status pembayaran dipisahkan dari tahap pengerjaan.')
@section('content')
<div class="panel glass stack" style="max-width:740px;margin:auto">
<x-badge :tone="$order['payment']==='Terverifikasi'?'success':'warning'">{{ $order['payment'] }} · data contoh</x-badge>
<h2>{{ $order['name'] }}</h2>
<p>#LKQ-2026-{{ $order['id'] }}</p>
<dl class="detail-list">
<div>
<dt>Status pembayaran</dt>
<dd>{{ $order['payment'] }}</dd>
</div>
<div>
<dt>Tenggat layanan</dt>
<dd>{{ $order['deadline'] }}</dd>
</div>
<div>
<dt>Harga publik saat ini</dt>
<dd>Belum ditetapkan</dd>
</div>
</dl>
<div class="notice info">Status di atas adalah fixture historis untuk review. Kembali dari penyedia pembayaran bukan bukti settlement. Gateway belum terhubung.</div>
<a class="button primary" href="{{ route('customer.order',['order'=>$order['id']]) }}">Kembali ke pesanan <x-icon name="arrow-right" />
</a>
</div>
@endsection
