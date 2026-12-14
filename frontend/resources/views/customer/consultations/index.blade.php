@extends('layouts.app')
@section('description', 'Agenda diskusi untuk laporan yang sudah tersedia.')
@section('content')
<x-session-list :sessions="$sessions" role="customer" />
<div class="notice info" style="margin-top:22px">Usulan slot belum merupakan jadwal terkonfirmasi. Waktu ditampilkan dalam WIB.</div>
@endsection
