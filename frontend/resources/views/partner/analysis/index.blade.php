@extends('layouts.app')
@section('description', 'Tinjau bukti, jelaskan metode, dan validasi laporan sebelum terbit.')
@section('content')
<div class="notice info" style="margin-bottom:22px">
<x-icon name="shield-check" />
<div>
<strong>{{ $order['name'] }} · #LKQ-2026-{{ $order['id'] }}</strong>Data contoh: dua unit terkonfirmasi. Tinjau bukti dan gerbang kriteria wajib sebelum menerbitkan.</div>
</div>
<div data-tab-group>
<div class="tabs" role="tablist" aria-label="Workspace analisis">@foreach(['kandidat'=>'Kandidat & bukti','bobot'=>'Bobot & metode','laporan'=>'Laporan','internal'=>'Catatan internal'] as $key=>$label)<button id="analysis-{{ $key }}" role="tab" aria-controls="analysis-panel-{{ $key }}" aria-selected="{{ $loop->first?'true':'false' }}">{{ $label }}</button>@endforeach</div>
<section id="analysis-panel-kandidat" role="tabpanel" aria-labelledby="analysis-kandidat">
<div class="table-wrap">
<table class="data-table">
<thead>
<tr>
<th>Kandidat</th>
<th>Sewa / luas</th>
<th>Kriteria wajib</th>
<th>Verifikasi</th>
<th>Bukti</th>
</tr>
</thead>
<tbody>@foreach($properties as $p)<tr>
<td>
<strong>{{ $p['name'] }}</strong>
<small>1 unit fisik</small>
</td>
<td>Rp{{ number_format($p['rent'],0,',','.') }} / tahun<small>{{ $p['size'] }} m²</small>
</td>
<td>
<x-badge tone="success">Lolos · contoh</x-badge>
</td>
<td>{{ $p['source'] }}</td>
<td>
<button class="button small" data-info="Bukti {{ $p['id'] }}" data-description="Verifikasi jarak jauh dan bukti kriteria wajib pada fixture ini dinyatakan lengkap. Sumber produksi belum terhubung.">Lihat bukti</button>
</td>
</tr>@endforeach</tbody>
</table>
</div>
<div class="panel stack" style="margin-top:22px">
<h3>Brief yang menjadi acuan</h3>
<p>Konsep {{ $order['concept'] }} · anggaran Rp{{ number_format($order['budget'],0,',','.') }}/tahun · minimum {{ $order['size'] }} m².</p>
<button class="button" data-request="Minta perbaikan data kandidat">Minta perbaikan data</button>
</div>
</section>
<section id="analysis-panel-bobot" role="tabpanel" aria-labelledby="analysis-bobot" hidden>
<div class="split">
<div class="panel">
<h2>Bobot indikator</h2>@foreach(['Kesesuaian akses','Konteks lingkungan','Kelayakan biaya','Kesiapan operasional'] as $i=>$label)<label class="weight-row">
<span>{{ $label }}</span>
<input type="number" data-weight min="0" max="100" step="1" value="{{ [40,30,20,10][$i] }}" aria-label="Bobot {{ $label }} dalam persen">
</label>@endforeach<div class="weight-total">
<span>Total bobot</span>
<span data-weight-total>100%</span>
</div>
<div class="field" style="margin-top:24px">
<label for="method">Alasan metode</label>
<textarea id="method">Prioritaskan akses dan konteks lingkungan sesuai kebutuhan kedai. Arah dan normalisasi sama untuk setiap kandidat.</textarea>
</div>
<button class="button primary" data-save-weights style="margin-top:20px">Simpan bobot</button>
</div>
<div class="stack">
<div class="notice success" data-weight-validation>
</div>
<div class="panel">
<h3>Gerbang kelayakan</h3>
<p class="small" style="margin-top:12px">Unknown tidak dianggap lolos. Budget, luas, dan kebutuhan wajib tidak dapat diganti oleh skor tinggi.</p>
</div>
</div>
</div>
</section>
<section id="analysis-panel-laporan" role="tabpanel" aria-labelledby="analysis-laporan" hidden>
<div class="panel stack">
<h2>Tinjauan hasil contoh</h2>
<div class="table-wrap">
<table class="data-table">
<thead>
<tr>
<th>Kandidat</th>
<th>Nilai normalisasi</th>
<th>Skor tertimbang</th>
</tr>
</thead>
<tbody>@foreach($properties as $p)<tr data-score-values="{{ json_encode($p['values']) }}">
<td>{{ $p['name'] }}</td>
<td>{{ implode(' / ', $p['values']) }}</td>
<td data-calculated-score>{{ $p['score'] }} / 100</td>
</tr>@endforeach</tbody>
</table>
</div>
<label class="check">
<input name="reviewed" type="checkbox">
<span>Saya telah meninjau bukti dan konfigurasi terbaru. Perubahan bobot memerlukan review ulang.</span>
</label>
<button class="button primary" data-publish>Terbitkan laporan contoh <x-icon name="file-text" />
</button>
<div class="notice success" data-publish-result hidden>Laporan contoh versi 1 ditandai terbit. Tidak ada email atau laporan produksi yang dikirim.</div>
</div>
</section>
<section id="analysis-panel-internal" role="tabpanel" aria-labelledby="analysis-internal" hidden>
<x-chat audience="admin-partner" role="partner" />
</section>
</div>
@endsection
