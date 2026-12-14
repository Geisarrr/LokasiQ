@extends('layouts.app')
@section('hide-page-heading', 'true')
@section('content')
<x-customer-context :order="$order" current="Konfirmasi pilihan ruko" />
@if($order['id']!==103)<div class="empty-state">
<h1>Pilihan ruko belum tersedia</h1>
<p>Halaman ini mengikuti laporan yang telah diterbitkan untuk pesanan Anda.</p>
<a class="button" href="{{ route('customer.order',['order'=>$order['id']]) }}">Kembali ke pesanan</a>
</div>
@else
<x-customer-heading :page-key="$pageKey" :title="$title" kicker="KONFIRMASI PEMILIHAN & PANDUAN SURVEI" description="Tinjau kandidat, simpan pilihan utama, dan siapkan pertanyaan sebelum mengunjungi lokasi.">
<button class="button" data-print>
<x-icon name="printer" /> Cetak ringkasan</button>
</x-customer-heading>
<section class="panel glass cx-selection">
<div>
<x-badge tone="success">KANDIDAT {{ $property['id'] }} · DATA CONTOH</x-badge>
<h2>{{ $property['name'] }}</h2>
<p>Pilihan tidak berarti pemesanan atau kontrak sewa. Ketersediaan wajib diperiksa kembali.</p>
</div>
<button class="button primary" data-property-select="{{ $property['id'] }}" data-property-name="{{ $property['name'] }}">Simpan pilihan utama <x-icon name="check" />
</button>
</section>
<div class="notice success cx-spacer" data-property-result hidden>
</div>
<div class="cx-two cx-section">
<div class="cx-stack">
<article class="panel">
<div class="cx-photo">
<img src="{{ asset('assets/images/cafe.jpg') }}" alt="Foto inspirasi kafe, bukan dokumentasi properti">
<span>Foto inspirasi · unit aktual belum memiliki foto pada demo</span>
</div>
<h2 class="cx-spacer">Spesifikasi kritis kelayakan kedai</h2>
<div class="cx-mini-metrics">
<div>
<small>SEWA / TAHUN</small>
<strong>Rp{{ number_format($property['rent'],0,',','.') }}</strong>
</div>
<div>
<small>SKOR KESESUAIAN CONTOH</small>
<strong>{{ $property['score'] }} / 100</strong>
</div>
<div>
<small>DAYA LISTRIK</small>
<strong>{{ $property['power'] }}</strong>
</div>
<div>
<small>LUAS BANGUNAN</small>
<strong>{{ $property['size'] }} m²</strong>
</div>
</div>
<div class="cx-inset cx-spacer">
<strong>Kesesuaian untuk {{ $order['concept'] }}</strong>
<p>Gunakan data contoh sebagai panduan membaca kebutuhan. Pastikan kapasitas peralatan, kualitas air, akses, dan kondisi ruang melalui survei aktual.</p>
</div>
<p class="caption cx-spacer">{{ $property['source'] }}</p>
</article>
<article class="panel">
<span class="eyebrow">BERKAS & KONTAK PEMILIK</span>
<h2 class="cx-spacer">Periksa sumber sebelum bertindak.</h2>
<p class="cx-prose cx-spacer">Dokumen kepemilikan, kontak pemilik, dan peruntukan belum tersedia pada demo. Jangan menyimpulkan kepastian legalitas dari foto atau skor.</p>
<div class="cx-two equal cx-spacer">
<div class="cx-inset">
<x-icon name="user-round" />
<strong>Kontak pemilik</strong>
<p>Belum tersedia untuk dibagikan.</p>
</div>
<div class="cx-inset">
<x-icon name="shield-check" />
<strong>Dokumen sumber</strong>
<p>Menunggu integrasi bukti aktual.</p>
</div>
</div>
<a class="button cx-spacer" href="{{ route('customer.messages',['order'=>103]) }}">Minta klarifikasi bukti <x-icon name="arrow-right" />
</a>
</article>
</div>
<aside class="cx-stack">
<div class="panel">
<span class="eyebrow">PANDUAN KLIEN</span>
<h2 class="cx-spacer">4 langkah tindak lanjut</h2>
<div class="cx-info-rows">
<div>
<h3>01 · Siapkan checklist survei</h3>
<p>Uji utilitas, periksa akses, dan dokumentasikan kondisi.</p>
<button class="button cx-spacer" data-print>
<x-icon name="printer" /> Cetak panduan</button>
</div>
<div>
<h3>02 · Bahas bersama analis</h3>
<p>Tinjau tradeoff pada sesi konsultasi 30 menit.</p>
<a class="button cx-spacer" href="{{ route('customer.consultation',['order'=>103]) }}">Buka jadwal konsultasi</a>
</div>
<div>
<h3>03 · Tinjau syarat kontrak</h3>
<p>Konfirmasi masa renovasi, biaya tambahan, dan persetujuan pemilik.</p>
</div>
<div>
<h3>04 · Periksa hak dukungan</h3>
<p>Hak pencarian pengganti mengikuti ketersediaan kandidat dan jendela 7 hari dari laporan pertama.</p>
<a class="text-link" href="{{ route('customer.replacement',['order'=>103]) }}">Tinjau hak pengganti</a>
</div>
</div>
</div>
<div class="panel">
<h3>Bandingkan kandidat lainnya</h3>@foreach($properties as $unit)<a class="cx-file-row" href="{{ route('customer.property',['order'=>103,'unit'=>$unit['id']]) }}">
<x-icon name="building-2" />
<div>
<strong>{{ $unit['name'] }}</strong>
<small>{{ $unit['score'] }} / 100 · {{ $unit['size'] }} m²</small>
</div>
<x-icon name="arrow-right" />
</a>@endforeach</div>
</aside>
</div>
<section class="panel cx-form">
<div class="cx-section-head">
<div>
<span class="eyebrow">PERSIAPAN KOMUNIKASI</span>
<h2>Template pesan untuk kunjungan lokasi</h2>
</div>
<button class="button" data-copy-template>
<x-icon name="clipboard-list" /> Salin template</button>
</div>
<div class="cx-inset" data-message-template>Selamat siang, saya sedang meninjau {{ $property['name'] }} untuk rencana kedai {{ $order['name'] }}. Apakah unit masih tersedia dan dapat dikunjungi? Saya ingin mengonfirmasi sumber air, daya listrik, penggunaan untuk F&B, syarat sewa, serta kebutuhan renovasi. Mohon informasi jadwal kunjungan yang memungkinkan. Terima kasih.</div>
<p class="caption cx-spacer">Template disalin untuk Anda tinjau. Demo tidak mengirim pesan kepada pihak lain.</p>
</section>
@endif
@endsection
