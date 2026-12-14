@extends('layouts.app')
@section('description', 'Koreksi, perubahan kebutuhan, pengganti, dan penjadwalan.')
@section('content')
<div class="panel stack">
<h2>Ruang Pagi · minimum properti tidak terpenuhi</h2>
<x-badge tone="warning">Perlu keputusan</x-badge>
<p>Kandidat yang sah belum memenuhi minimum layanan. Tinjau dasar refund dan snapshot pembelian sebelum mengambil keputusan.</p>
<a class="button primary" href="{{ route('admin.payments') }}">Periksa refund <x-icon name="arrow-right" />
</a>
</div>
<div class="section-title">
<h2>Permintaan baru pada pratinjau ini</h2>
</div>
<div class="stack" data-request-history>
</div>
@endsection
