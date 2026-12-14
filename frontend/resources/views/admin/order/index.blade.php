@extends('layouts.app')
@section('description', 'Koordinasikan area, verifikasi, penugasan, dan komunikasi.')
@section('content')
<div class="dark-panel">
<x-badge :tone="$order['tone']">{{ $order['status'] }}</x-badge>
<h2>{{ $order['name'] }} · #LKQ-2026-{{ $order['id'] }}</h2>
<p>{{ $order['concept'] }} · {{ $order['city'] }} · Tenggat original {{ $order['deadline'] }}</p>
</div>
<div data-tab-group>
<div class="tabs" role="tablist" aria-label="Workspace pesanan admin">@foreach(['brief'=>'Kebutuhan','area'=>'Area','properti'=>'Properti','mitra'=>'Penugasan','pelanggan'=>'Pelanggan','internal'=>'Internal'] as $key=>$label)<button id="adm-{{ $key }}" role="tab" aria-controls="adm-panel-{{ $key }}" aria-selected="{{ $loop->first?'true':'false' }}">{{ $label }}</button>@endforeach</div>
<section id="adm-panel-brief" role="tabpanel" aria-labelledby="adm-brief">
<div class="panel stack">
<h2>Snapshot kebutuhan</h2>
<dl class="detail-list">
<div>
<dt>Anggaran sewa</dt>
<dd>Rp{{ number_format($order['budget'],0,',','.') }} / tahun</dd>
</div>
<div>
<dt>Luas minimum</dt>
<dd>{{ $order['size'] }} m²</dd>
</div>
<div>
<dt>Pembayaran</dt>
<dd>{{ $order['payment'] }}</dd>
</div>
<div>
<dt>Mitra</dt>
<dd>{{ $order['partner'] }}</dd>
</div>
</dl>
<div class="notice info">Perubahan kebutuhan dan tenggat memerlukan keputusan eksplisit pelanggan. Snapshot lama tetap tercatat.</div>
</div>
</section>
<section id="adm-panel-area" role="tabpanel" aria-labelledby="adm-area" hidden>
<div class="grid-3">@foreach($areas as $a)<div class="panel stack">
<h3>{{ $a['name'] }}</h3>
<p class="small">{{ $a['description'] }}</p>
<span class="caption">{{ $a['source'] }}</span>
<button class="button" data-catalog-action="Review rekomendasi area" data-name="{{ $a['name'] }}">Tinjau alasan</button>
</div>@endforeach</div>
<div class="notice info" style="margin-top:22px">Pelanggan memilih area. Admin tidak memilihkannya sepihak.</div>
<div class="notice success" data-catalog-result hidden>
</div>
</section>
<section id="adm-panel-properti" role="tabpanel" aria-labelledby="adm-properti" hidden>
<div class="stack">@foreach($properties as $p)<div class="panel">
<div class="panel-head">
<h3>{{ $p['name'] }}</h3>
<x-badge tone="success">{{ $p['status'] }}</x-badge>
</div>
<p class="small muted">{{ $p['source'] }} · 1 unit fisik</p>
<button class="button" data-catalog-action="Catat verifikasi properti" data-name="{{ $p['name'] }}" style="margin-top:18px">Catat verifikasi</button>
</div>@endforeach<div class="notice success" data-catalog-result hidden>
</div>
</div>
</section>
<section id="adm-panel-mitra" role="tabpanel" aria-labelledby="adm-mitra" hidden>
<div class="panel stack">
<h2>Penawaran mitra</h2>
<p>Raka Pradana · Dine-in dan takeaway · tersedia.</p>
<button class="button" data-catalog-action="Tawarkan penugasan Ruang Seduh" data-name="Raka Pradana">Tinjau penawaran</button>
<div class="notice info">Mitra perlu menerima tawaran. Satu penugasan aktif per pesanan; admin memantau hasil dan eskalasi.</div>
<div class="notice success" data-catalog-result hidden>
</div>
</div>
</section>
<section id="adm-panel-pelanggan" role="tabpanel" aria-labelledby="adm-pelanggan" hidden>
<x-chat role="admin" />
</section>
<section id="adm-panel-internal" role="tabpanel" aria-labelledby="adm-internal" hidden>
<x-chat audience="admin-partner" role="admin" />
</section>
</div>
@endsection
