@extends('layouts.app')
@section('description', 'Tawaran, kompetensi, dan kapasitas untuk penugasan yang tepat.')
@section('action')
<button class="button primary" data-catalog-action="Undang mitra">Undang mitra <x-icon name="mail" />
</button>
@endsection
@section('content')
<div class="grid-2">@foreach(['Raka Pradana','Nisa Putri'] as $name)<article class="panel glass stack">
<div class="panel-head">
<h2>{{ $name }}</h2>
<x-badge tone="success">Tersedia</x-badge>
</div>
<p class="small">Kompetensi: dine-in dan takeaway.</p>
<dl class="detail-list">
<div>
<dt>Kapasitas contoh</dt>
<dd>3 penugasan</dd>
</div>
<div>
<dt>Penugasan aktif</dt>
<dd>{{ $loop->first?'2':'1' }}</dd>
</div>
</dl>
<button class="button" data-catalog-action="Kelola mitra" data-name="{{ $name }}">Tinjau mitra</button>
</article>@endforeach</div>
<div class="notice success" data-catalog-result hidden style="margin-top:20px">
</div>
@endsection
