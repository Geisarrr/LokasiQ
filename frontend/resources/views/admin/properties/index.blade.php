@extends('layouts.app')
@section('description', 'Unit fisik, iklan sumber, dan verifikasi dalam konteks pesanan.')
@section('action')
<button class="button primary" data-catalog-action="Tambah properti">
<x-icon name="plus" /> Tambah properti</button>
@endsection
@section('content')
<div class="table-wrap">
<table class="data-table">
<thead>
<tr>
<th>Unit fisik</th>
<th>Sewa / tahun</th>
<th>Luas / daya</th>
<th>Status</th>
<th>Tindakan</th>
</tr>
</thead>
<tbody>@foreach($properties as $p)<tr>
<td>
<strong>{{ $p['name'] }}</strong>
<small>{{ $p['area'] }} · {{ $p['id'] }}</small>
</td>
<td>Rp{{ number_format($p['rent'],0,',','.') }}</td>
<td>{{ $p['size'] }} m²<small>{{ $p['power'] }}</small>
</td>
<td>
<x-badge tone="success">{{ $p['status'] }}</x-badge>
</td>
<td>
<button class="button small" data-catalog-action="Edit unit dan sumber" data-name="{{ $p['name'] }}">Edit unit</button>
</td>
</tr>@endforeach</tbody>
</table>
</div>
<div class="notice info" style="margin-top:22px">Satu unit fisik dapat memiliki beberapa iklan. Ketersediaan dan kriteria wajib diperiksa ulang per pesanan.</div>
<div class="notice success" data-catalog-result hidden style="margin-top:20px">
</div>
@endsection
