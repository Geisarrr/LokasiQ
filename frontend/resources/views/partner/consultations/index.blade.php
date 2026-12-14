@extends('layouts.app')
@section('description', 'Koordinasikan sesi dan perubahan jadwal dengan konteks yang jelas.')
@section('content')
<x-session-list :sessions="$sessions" :role="$role" />
<div class="notice info" style="margin-top:22px">Konfirmasi admin mengikuti kesepakatan kedua pihak. Usulan baru belum memakai hak reschedule pelanggan.</div>
@endsection
