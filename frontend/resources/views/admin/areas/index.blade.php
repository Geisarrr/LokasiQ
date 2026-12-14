@extends('layouts.app')
@section('description', 'Kelola zona, konteks, sumber, dan waktu pembaruan.')
@section('action')
<button class="button primary" data-catalog-action="Tambah area">
<x-icon name="plus" /> Tambah area</button>
@endsection
@section('content')
<div data-filter-list>
<div class="toolbar">
<label class="search-field">
<x-icon name="search" />
<input data-search type="search" placeholder="Cari zona atau kota" aria-label="Cari area">
</label>
</div>
<div class="table-wrap">
<table class="data-table">
<thead>
<tr>
<th>Area / kota</th>
<th>Konteks</th>
<th>Sumber terakhir</th>
<th>Status</th>
<th>Tindakan</th>
</tr>
</thead>
<tbody>@foreach($areas as $a)<tr data-filter-row>
<td>
<strong>{{ $a['name'] }}</strong>
<small>{{ $a['city'] }}</small>
</td>
<td>{{ $a['context'] }}</td>
<td>{{ $a['source'] }}</td>
<td>
<x-badge :tone="$loop->last?'neutral':'success'">{{ $loop->last?'Draf':'Aktif' }}</x-badge>
</td>
<td>
<button class="button small" data-catalog-action="Edit area" data-name="{{ $a['name'] }}">Edit area</button>
</td>
</tr>@endforeach</tbody>
</table>
</div>
<div class="empty-state" data-filter-empty hidden>
<h3>Area tidak ditemukan</h3>
<button class="button" data-reset-filter>Reset pencarian</button>
</div>
<div class="pagination">
<span data-filter-count>
</span>
</div>
</div>
<div class="notice info" style="margin-top:22px">Zona dapat melintasi batas administratif. Mengedit katalog tidak mengubah snapshot pesanan atau laporan lama.</div>
<div class="notice success" data-catalog-result hidden style="margin-top:20px">
</div>
@endsection
