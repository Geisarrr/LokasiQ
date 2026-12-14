@extends('layouts.app')
@section('hide-page-heading', 'true')
@section('content')
<x-customer-context :order="$order" current="Peta & area rekomendasi" />
<x-customer-heading :page-key="$pageKey" :title="$title" kicker="EKSPLORASI KORIDOR & PEMILIHAN AREA" description="Tinjau karakter koridor Jabodetabek, lalu pilih hingga 3 area sesuai kebutuhan kedai pada pesanan contoh.">
<x-badge :tone="$order['payment']==='Terverifikasi'?'success':'warning'">{{ $order['payment']==='Terverifikasi'?'Rekomendasi tersedia':'Akses rekomendasi terkunci' }}</x-badge>
</x-customer-heading>
@if($order['payment']==='Terverifikasi')
<form class="panel glass cx-map-filters" data-corridor-filter>
<div>
<label for="area-search" class="sr-only">Cari nama koridor</label>
<input id="area-search" name="search" placeholder="Cari koridor, jalan, atau kawasan…" type="search">
</div>
<div>
<label for="area-city" class="sr-only">Kota</label>
<select id="area-city" name="city">
<option value="all">Seluruh Jabodetabek</option>
<option>Jakarta Selatan</option>
<option>Tangerang Selatan</option>
<option>Depok</option>
</select>
</div>
<button class="button" type="reset">
<x-icon name="refresh-cw" /> Reset filter</button>
</form>
@endif
<x-customer-map :locked="$order['payment']!=='Terverifikasi'" />
@if($order['payment']==='Terverifikasi')
<div class="caption cx-spacer">Ilustrasi zona untuk review UI. Peta geografis dapat dibuka terpisah; tidak ada data sensor, traffic langsung, atau heatmap terverifikasi.</div>
<section class="panel glass cx-selection">
<div>
<span class="eyebrow">KERANJANG EVALUASI ANDA</span>
<h2>@if($order['id']===101)<span data-area-count>0 area dipilih</span> · maksimal 3 koridor @else Area mengikuti snapshot laporan @endif</h2>
<p>Pilihan menjadi acuan pencarian pada simulasi pesanan #LKQ-2026-{{ $order['id'] }}.</p>
</div>@if($order['id']===101)<button class="button primary" data-confirm-areas>Konfirmasi pilihan <x-icon name="arrow-right" />
</button>@else<a class="button" href="{{ route('customer.order',['order'=>$order['id']]) }}">Lihat snapshot pesanan</a>@endif</section>
<div class="notice success cx-spacer" data-area-result hidden>
</div>
<section class="cx-section">
<div class="cx-section-head">
<div>
<span class="eyebrow">KORIDOR REKOMENDASI · CONTOH</span>
<h2>Tinjau konteks sebelum memilih.</h2>
</div>
<span class="caption">{{ count($areas) }} area contoh</span>
</div>
<div data-corridor-list>
<x-customer-area-cards :areas="$areas" :selectable="$order['id']===101" />
</div>
<div class="empty-state" data-corridor-empty hidden>
<h3>Area tidak ditemukan.</h3>
<p>Coba nama atau kota lainnya.</p>
</div>
</section>
<div class="map-panel cx-spacer" style="min-height:150px">
<div class="map-fallback">
<h3>Peta geografis eksternal</h3>
<p class="small muted">Daftar dan ilustrasi tetap tersedia tanpa peta eksternal.</p>
<button class="button" data-open-map>Muat OpenStreetMap <x-icon name="external-link" />
</button>
</div>
</div>
@else
<section class="cx-section">
<div class="cx-section-head">
<div>
<span class="eyebrow">AKSES SESUAI TAHAP PESANAN</span>
<h2>Mengapa rekomendasi belum terbuka?</h2>
</div>
</div>
<div class="cx-steps">@foreach([['01','Lengkapi kebutuhan','Konsep, area target, kriteria wajib, dan batas sewa menjadi acuan.'],['02','Tinjau rincian layanan','Harga dan pembayaran perlu tersedia serta terverifikasi terlebih dahulu.'],['03','Pilih rekomendasi area','Area dibuka untuk pesanan yang memenuhi tahap layanan.']] as [$n,$label,$text])<article class="panel glass">
<span class="eyebrow">{{ $n }}</span>
<h3>{{ $label }}</h3>
<p>{{ $text }}</p>
</article>@endforeach</div>
</section>
@endif
<section class="panel glass cx-two equal cx-section" style="padding:30px;align-items:center">
<div>
<span class="eyebrow">KONTEKS SEBELUM KEPUTUSAN</span>
<h2 class="cx-spacer">Mengapa pemilihan koridor menentukan kebutuhan ruang Anda?</h2>
<p class="cx-prose cx-spacer">Format kedai, akses pelanggan, daya listrik, sumber air, dan biaya sewa saling berkaitan. Tinjau bukti per kandidat sebelum menyimpulkan kecocokan sebuah lokasi.</p>
<div class="cx-mini-metrics">
<div>
<small>ACUAN</small>
<strong>Brief Anda</strong>
</div>
<div>
<small>METODE</small>
<strong>Perbandingan terbuka</strong>
</div>
</div>
</div>
<div class="cx-photo">
<img src="{{ asset('assets/images/cafe.jpg') }}" alt="Referensi suasana kafe kayu dengan tanaman">
<span>Foto inspirasi dari Anda · bukan listing properti</span>
</div>
</section>
<x-customer-benefits />
@endsection
