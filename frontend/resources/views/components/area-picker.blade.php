@props(['areas'])
<div class="split">
<div class="stack">@foreach($areas as $area)<label class="area-card">
<input type="checkbox" data-area-check value="{{ $area['id'] }}" data-label="{{ $area['name'] }}">
<span class="eyebrow">{{ $area['city'] }}</span>
<h3>{{ $area['name'] }}</h3>
<p>{{ $area['description'] }}</p>
<x-badge>{{ $area['context'] }}</x-badge>
<div class="divider">
</div>
<small>{{ $area['source'] }} · batas zona ilustratif</small>
</label>@endforeach</div>
<div class="stack">
<div class="map-panel">
<div class="map-fallback">
<x-icon name="map" />
<h3>Konteks area di peta</h3>
<p class="small muted">Daftar area tetap dapat digunakan saat peta tidak tersedia.</p>
<button class="button" data-open-map>Muat OpenStreetMap <x-icon name="external-link" />
</button>
<span class="caption">Peta eksternal · koordinat konteks contoh</span>
</div>
</div>
<div class="panel glass">
<h3>Pilihan untuk Ruang Seduh</h3>
<p class="small muted" style="margin:12px 0">Pilih 1–3 area pada konfigurasi contoh. Pilihan dapat melintasi kota di Jabodetabek.</p>
<p data-area-count>0 area dipilih</p>
<button class="button primary block" data-confirm-areas style="margin-top:16px">Konfirmasi pilihan <x-icon name="check" />
</button>
<div class="notice success" data-area-result hidden style="margin-top:16px">
</div>
</div>
</div>
</div>
