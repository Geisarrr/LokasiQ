@extends('layouts.app')
@section('description', 'Tinjau kesiapan data dan lanjutkan analisis pada tugas aktif.')
@section('content')
<div class="notice info" style="margin-bottom:22px">
<x-icon name="shield-check" />
<div>Hanya penugasan milik {{ $person }} yang ditampilkan. Akses operasional mitra dicabut saat penugasan berakhir.</div>
</div>
<x-order-table :orders="!empty($usingRealDatabase) ? $orders : array_intersect_key($orders, array_flip([102, 103]))" role="partner" />
@endsection
