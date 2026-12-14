@extends('layouts.app')
@section('description', 'Pantau tahap layanan, penanggung jawab, dan tenggat setiap pesanan.')
@section('content')
<x-order-table :orders="$orders" role="admin" />
@endsection
