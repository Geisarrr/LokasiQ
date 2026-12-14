@extends('layouts.app')
@section('hide-page-heading', 'true')
@section('content')
<h1 class="sr-only">Detail & audit pesanan {{ $order['name'] }}</h1>
<x-customer-context :order="$order" current="Detail & audit pesanan" />
@php($progressStage = $order['stage'] === 2 ? 1 : $order['stage'])
<div class="panel glass cx-progress">
<ol>@foreach(['Brief & pembayaran','Pilihan area','Verifikasi kandidat','Analisis & review','Laporan & konsultasi'] as $step)<li @class(['done'=>$loop->index < $progressStage]) @if($loop->index === $progressStage) aria-current="step" @endif>
<span>{{ $loop->index < $progressStage?'✓':$loop->iteration }}</span>{{ $step }}</li>@endforeach</ol>
<p>
<strong>Status pengerjaan:</strong> {{ $order['status'] }} · Tenggat asli: {{ $order['deadline'] }}</p>
</div>
<section class="cx-dark">
<div class="cx-section-head">
<div>
<x-badge :tone="$order['tone']">{{ $order['status'] }}</x-badge>
<h2>{{ $order['concept'] }} · {{ $order['name'] }}</h2>
<p>Riset lokasi yang mengacu pada kebutuhan operasional, lingkungan, dan batas sewa tahunan Anda.</p>
</div>
<div class="cx-inset" style="background:rgb(247 244 239 / .08);min-width:210px">
<span class="caption">TENGGAT LAPORAN</span>
<strong>{{ $order['deadline'] }}</strong>
<small>Tenggat tidak berubah otomatis.</small>
</div>
</div>
<div class="hero-meta">
<div>
<small>NOMOR PESANAN</small>
<strong>#LKQ-2026-{{ $order['id'] }}</strong>
</div>
<div>
<small>MITRA ANALIS</small>
<strong>{{ $order['partner'] }}</strong>
</div>
<div>
<small>CAKUPAN WILAYAH</small>
<strong>{{ $order['area'] }}</strong>
</div>
<div>
<small>PEMBAYARAN</small>
<strong>{{ $order['payment'] }}</strong>
</div>
</div>
</section>
<div data-tab-group class="cx-section">
    <div class="tabs" role="tablist" aria-label="Bagian pesanan">@foreach(['ringkasan'=>'1. Ringkasan & parameter brief','area'=>'2. Klaster wilayah','audit'=>'3. Rincian audit teknis','layanan'=>'4. Pembayaran & perlindungan','percakapan'=>'5. Klarifikasi'] as $key=>$label)<button id="tab-{{ $key }}" role="tab" data-tab="{{ $key }}" aria-controls="panel-{{ $key }}" aria-selected="{{ $loop->first?'true':'false' }}">{{ $label }}</button>@endforeach</div>
    <section id="panel-ringkasan" role="tabpanel" aria-labelledby="tab-ringkasan">
<div class="cx-two equal">
<article class="panel">
<span class="eyebrow">KEBUTUHAN YANG MENJADI ACUAN</span>
<h2 class="cx-spacer">Parameter rencana kedai</h2>
<dl class="detail-list">
<div>
<dt>Konsep</dt>
<dd>{{ $order['concept'] }}</dd>
</div>
<div>
<dt>Sewa maksimal</dt>
<dd>Rp{{ number_format($order['budget'],0,',','.') }} / tahun</dd>
</div>
<div>
<dt>Luas minimum</dt>
<dd>{{ $order['size'] }} m²</dd>
</div>
<div>
<dt>Kriteria wajib</dt>
<dd>Air bersih, daya listrik, akses, peruntukan F&B</dd>
</div>
</dl>
</article>
<article class="panel glass">
<span class="eyebrow">RIWAYAT PEKERJAAN</span>
<h2 class="cx-spacer">Aktivitas pesanan</h2>
<ul class="timeline cx-spacer">
<li>
<strong>Kebutuhan tersimpan</strong>
<small>Snapshot contoh pesanan</small>
</li>
<li>
<strong>{{ $order['payment'] }}</strong>
<small>Verifikasi terpisah dari pengisian brief</small>
</li>
<li>
<strong>{{ $order['status'] }}</strong>
<small>Tindakan selanjutnya mengikuti tahap pesanan</small>
</li>
</ul>
</article>
</div>
</section>
    <section id="panel-area" role="tabpanel" aria-labelledby="tab-area" hidden>@if($order['id']===101)<x-area-picker :areas="$areas" />@else<div class="panel stack">
<h2>{{ $order['stage']===0?'Rekomendasi belum tersedia':'Area pada snapshot laporan' }}</h2>
<p>{{ $order['stage']===0?'Lengkapi kebutuhan dan tunggu verifikasi pembayaran terlebih dahulu.':$order['area'] }}</p>
<a class="button" href="{{ route('customer.map',['order'=>$order['id']]) }}">Buka peta & area</a>
</div>@endif</section>
    <section id="panel-audit" role="tabpanel" aria-labelledby="tab-audit" hidden>
<p class="notice info">Ringkasan audit ditampilkan di bawah. Status merupakan fixture, bukan verifikasi properti nyata.</p>
</section>
    <section id="panel-layanan" role="tabpanel" aria-labelledby="tab-layanan" hidden>
<a class="button" href="{{ route('customer.payment',['order'=>$order['id']]) }}">Buka rincian pembayaran</a>
<a class="button" href="{{ route('customer.support',['order'=>$order['id']]) }}">Pusat garansi & layanan</a>
</section>
    <section id="panel-percakapan" role="tabpanel" aria-labelledby="tab-percakapan" hidden>
<x-chat role="customer" />
</section>
</div>
<section class="panel cx-audit">
<div class="cx-section-head">
<div>
<span class="eyebrow">LEMBAR AUDIT & SUMBER BUKTI</span>
<h2>Status parameter verifikasi fisik ruko</h2>
</div>
<x-badge :tone="$order['id']===103?'success':'neutral'">{{ $order['id']===103?'Snapshot laporan terbit':'Belum dirilis' }}</x-badge>
</div>
<div class="table-wrap">
<table class="data-table">
<thead>
<tr>
<th>Parameter audit</th>
<th>Acuan kebutuhan</th>@foreach($properties as $unit)<th>{{ $unit['name'] }}</th>@endforeach<th>Tindak lanjut</th>
</tr>
</thead>
<tbody>
@foreach([['Peruntukan & persetujuan pemilik','Penggunaan F&B sesuai kebutuhan','Tinjau bukti peruntukan'],['Daya listrik','Sesuai peralatan dan beban puncak','Ukur ulang saat survei'],['Jalur exhaust & sirkulasi','Sesuai format kedai','Konfirmasi izin pemilik'],['Air bersih & saluran','Sumber dan pembuangan memadai','Uji debit dan kondisi'],['Akses & parkir','Sesuai operasional pelanggan','Periksa jam operasional'],['Biaya sewa & syarat kontrak','Dalam batas brief','Negosiasi langsung dengan pemilik']] as [$label,$need,$follow])<tr>
<td>{{ $label }}</td>
<td>{{ $need }}</td>@foreach($properties as $unit)<td>@if($order['id']===103)<x-badge tone="success">Contoh: ditinjau</x-badge>
<small>{{ $label==='Daya listrik'?$unit['power']:'Lihat catatan sumber' }}</small>@else<x-badge>Belum diterbitkan</x-badge>@endif</td>@endforeach<td>{{ $follow }}</td>
</tr>@endforeach
</tbody>
</table>
</div>
<p class="caption cx-spacer">Daftar ini adalah ringkasan UI. Bukti dan hasil verifikasi aktual akan disediakan oleh layanan backend.</p>
</section>
<div class="cx-two equal cx-section">
<article class="panel cx-stack">
<span class="eyebrow">RINCIAN PEMBAYARAN TRANSPARAN</span>
<h2>Komponen layanan pesanan</h2>
<dl class="detail-list">
<div>
<dt>Pencarian & verifikasi properti</dt>
<dd>Belum ditetapkan</dd>
</div>
<div>
<dt>Analisis & laporan</dt>
<dd>Belum ditetapkan</dd>
</div>
<div>
<dt>Konsultasi 30 menit</dt>
<dd>Belum ditetapkan</dd>
</div>
<div>
<dt>Status contoh</dt>
<dd>{{ $order['payment'] }}</dd>
</div>
</dl>
<a class="button" href="{{ route('customer.payment',['order'=>$order['id']]) }}">Tinjau pembayaran</a>
</article>
<article class="panel glass">
<span class="eyebrow">GARANSI HAK & PERLINDUNGAN KLIEN</span>
<h2 class="cx-spacer">Hak layanan tetap terlihat.</h2>
<div class="cx-info-rows">
<div>
<h3>Minimum 2 unit fisik sesuai kriteria</h3>
<p>Pemenuhan dihitung per unit, dengan bukti per pesanan.</p>
</div>
<div>
<h3>1× pencarian pengganti</h3>
<p>Dalam 7 hari kalender dari laporan pertama jika tersisa kurang dari 2 kandidat tersedia.</p>
</div>
<div>
<h3>Fleksibilitas konsultasi</h3>
<p>Satu reschedule biasa dengan pemberitahuan minimal 24 jam; perubahan berlaku setelah kesepakatan.</p>
</div>
</div>
</article>
</div>
<section class="cx-dark cx-cta cx-section">
<div>
<span class="eyebrow">KLARIFIKASI SESUAI KONTEKS</span>
<h2>Butuh penjelasan sebelum menentukan langkah berikutnya?</h2>
<p>Sampaikan catatan melalui saluran pelanggan–admin untuk pesanan ini.</p>
</div>
<div class="actions">
<a class="button primary" href="{{ route('customer.messages',['order'=>$order['id']]) }}">Buka thread klarifikasi</a>@if($order['id']===103)<a class="button primary" href="{{ route('customer.report',['order'=>$order['id'],'version'=>1]) }}">Buka laporan versi 1</a>@elseif($order['stage']===0)<a class="button primary" href="{{ route('customer.brief') }}">Lanjutkan draf</a>@endif</div>
</section>
@endsection
