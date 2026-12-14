@extends('layouts.app')
@section('description', 'Laporan yang sudah diterbitkan untuk rencana Anda.')
@section('content')
<div class="panel glass stack">
<div class="panel-head">
<div>
<x-badge tone="success">Terbit · versi 1</x-badge>
<h2 style="margin-top:15px">Kopi Sela</h2>
</div>
<x-icon name="file-text" />
</div>
<p>23 Oktober 2026 · 2 kandidat properti · Raka Pradana</p>
<a class="button primary" href="{{ route('customer.report',['order'=>103,'version'=>1]) }}">Baca laporan <x-icon name="arrow-right" />
</a>
</div>
<div class="notice info" style="margin-top:22px">Laporan pesanan lain akan muncul setelah diterbitkan. Revisi menyimpan versi sebelumnya sebagai snapshot.</div>
@endsection
