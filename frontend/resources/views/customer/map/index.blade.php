@extends('layouts.app')
@section('hide-page-heading', 'true')
@section('content')
<x-customer-context :order="$order" current="Peta & area rekomendasi" />
<x-customer-heading :page-key="$pageKey" :title="$title" kicker="JABODETABEK SPATIAL CARTOGRAPHY · PRD v0.7 FR-32" description="Klik titik mana saja di peta Jabodetabek untuk melihat skor indikatif ML secara langsung, atau pilih hingga 3 koridor rekomendasi resmi untuk pesanan Anda.">
<x-badge :tone="$order['payment']==='Terverifikasi'?'success':'warning'">{{ $order['payment']==='Terverifikasi'?'Rekomendasi tersedia':'Akses rekomendasi terkunci' }}</x-badge>
</x-customer-heading>

<section class="ml-studio" data-ml-explorer data-endpoint="{{ route('customer.map.explore-point') }}" data-csrf="{{ csrf_token() }}">
    <div class="ml-map-card">
        <div class="ml-map-toolbar">
            <div>
                <span class="eyebrow">PETA INTERAKTIF ML · v2.1-t4</span>
                <div class="small muted">Klik langsung di peta untuk menilai lokasi (radius 1 km) · <strong>Skor indikatif, bukan laporan resmi</strong></div>
            </div>
            <div class="ml-concept-switch" role="group" aria-label="Pilih konsep kedai kopi">
                <button type="button" class="ml-concept-btn" data-ml-concept="takeaway" aria-pressed="true">Takeaway</button>
                <button type="button" class="ml-concept-btn" data-ml-concept="dine_in" aria-pressed="false">Dine-In</button>
            </div>
        </div>

        <div class="ml-presets" aria-label="Contoh lokasi cepat Jabodetabek">
            <button class="ml-preset-pill" type="button" data-ml-preset="-6.2442,106.7995">Blok M · Jaksel</button>
            <button class="ml-preset-pill" type="button" data-ml-preset="-6.2896,106.9842">Galaxy · Bekasi</button>
            <button class="ml-preset-pill" type="button" data-ml-preset="-6.2790,106.7190">Bintaro · Tangsel</button>
            <button class="ml-preset-pill" type="button" data-ml-preset="-6.2320,106.8110">Senopati · Jaksel</button>
            <button class="ml-preset-pill" type="button" data-ml-preset="-6.3680,106.8340">Margonda · Depok</button>
            <button class="ml-preset-pill" type="button" data-ml-preset="-6.0910,106.7420">PIK Golf Island</button>
            <button class="ml-preset-pill ml-preset-pill--test" type="button" data-ml-preset="-6.9175,107.6191">Bandung (Uji Luar Cakupan)</button>
        </div>

        <div class="ml-map-viewport">
            <div id="lq-leaflet-map" aria-label="Peta interaktif Jabodetabek"></div>
            <div class="ml-map-hint" data-ml-map-hint>Klik titik mana saja di peta Jabodetabek untuk cek skor</div>
        </div>

        <form class="ml-coord-bar" data-ml-form>
            <input type="hidden" name="concept" value="takeaway">
            <div>
                <label for="ml-lat">Latitude</label>
                <input id="ml-lat" name="lat" type="number" step="0.0001" value="-6.2442" required>
            </div>
            <div>
                <label for="ml-lng">Longitude</label>
                <input id="ml-lng" name="lng" type="number" step="0.0001" value="106.7995" required>
            </div>
            <button class="button primary" type="submit" data-ml-submit>Analisis Titik</button>
        </form>
    </div>

    <aside class="ml-inspector" aria-live="polite">
        <div data-ml-status class="small muted">
            <div class="ml-skeleton" style="height:108px;margin-bottom:12px"></div>
            <div class="ml-skeleton" style="height:64px;margin-bottom:12px"></div>
            <div class="ml-skeleton" style="height:140px"></div>
            <p class="small muted" style="margin-top:10px">Memuat analisis spasial indikatif dari layanan ML LokasiQ…</p>
        </div>
        <div data-ml-error class="notice danger" hidden></div>
        <div data-ml-result hidden></div>
    </aside>
</section>

@if($order['payment']==='Terverifikasi')
<section class="panel glass cx-selection">
    <div>
        <span class="eyebrow">KERANJANG EVALUASI PESANAN RESMI</span>
        <h2>@if($order['id']===101 || ($order['status_value'] ?? '')==='awaiting_area_choice')<span data-area-count>0 area dipilih</span> · maksimal 3 koridor @else Area mengikuti snapshot laporan @endif</h2>
        <p>Pilihan koridor Anda menjadi acuan pencarian &amp; verifikasi properti fisik pada pesanan {{ $order['public_number'] ?? '#LKQ-2026-'.$order['id'] }}.</p>
    </div>
    @if($order['id']===101 || ($order['status_value'] ?? '')==='awaiting_area_choice')
        <button class="button primary" data-confirm-areas>Konfirmasi pilihan <x-icon name="arrow-right" /></button>
    @else
        <a class="button" href="{{ route('customer.order',['order'=>$order['id']]) }}">Lihat snapshot pesanan</a>
    @endif
</section>
<div class="notice success cx-spacer" data-area-result hidden></div>

<form class="panel glass cx-map-filters cx-spacer" data-corridor-filter>
    <div>
        <label for="area-search" class="sr-only">Cari nama koridor</label>
        <input id="area-search" name="search" placeholder="Cari koridor rekomendasi resmi…" type="search">
    </div>
    <div>
        <label for="area-city" class="sr-only">Kota</label>
        <select id="area-city" name="city">
            <option value="all">Seluruh Jabodetabek</option>
            <option>Jakarta Selatan</option>
            <option>Jakarta Pusat</option>
            <option>Tangerang Selatan</option>
            <option>Kota Tangerang Selatan</option>
            <option>Depok</option>
            <option>Kota Bekasi</option>
        </select>
    </div>
    <button class="button" type="reset"><x-icon name="refresh-cw" /> Reset filter</button>
</form>

<section class="cx-section">
    <div class="cx-section-head">
        <div>
            <span class="eyebrow">KORIDOR REKOMENDASI TERKURASI</span>
            <h2>Tinjau konteks resmi sebelum memilih.</h2>
        </div>
        <span class="caption">{{ count($areas) }} area terkurasi</span>
    </div>
    <div data-corridor-list>
        <x-customer-area-cards :areas="$areas" :selectable="$order['id']===101 || ($order['status_value'] ?? '')==='awaiting_area_choice'" />
    </div>
    <div class="empty-state" data-corridor-empty hidden>
        <h3>Area tidak ditemukan.</h3>
        <p>Coba kata kunci koridor atau kota Jabodetabek lainnya.</p>
    </div>
</section>
@else
<section class="cx-section">
    <div class="cx-section-head">
        <div>
            <span class="eyebrow">AKSES REKOMENDASI RESMI SESUAI TAHAP PESANAN</span>
            <h2>Eksplorasi peta sudah aktif — rekomendasi resmi terbuka setelah pembayaran.</h2>
        </div>
    </div>
    <div class="cx-steps">@foreach([['01','Eksplorasi mandiri (Aktif)','Gunakan peta ML di atas untuk melihat skor indikatif awal di seluruh Jabodetabek.'],['02','Lengkapi brief & pembayaran','Tentukan konsep, batas sewa, dan kriteria wajib agar tim memverifikasi unit ruko nyata.'],['03','Pilih rekomendasi resmi','Setelah pembayaran terverifikasi, Admin mengirim shortlist terkurasi untuk Anda pilih.']] as [$n,$label,$text])<article class="panel glass">
        <span class="eyebrow">{{ $n }}</span>
        <h3>{{ $label }}</h3>
        <p>{{ $text }}</p>
    </article>@endforeach</div>
</section>
@endif

<x-customer-benefits />
@endsection
