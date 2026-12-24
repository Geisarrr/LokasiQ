@extends('layouts.app')
@section('hide-page-heading', 'true')
@section('content')
<x-customer-context :order="$order" current="Laporan & komparasi" />
@if(($order['stage'] ?? 0) < 4)
<div class="empty-state">
<x-icon name="file-text" />
<h1>Laporan belum terbit</h1>
<p>Hasil tersedia setelah data memenuhi syarat dan laporan diterbitkan.</p>
<a class="button" href="{{ route('customer.order',['order'=>$order['id']]) }}">Kembali ke pesanan</a>
</div>
@else
<header class="cx-report-head">
<x-badge tone="success">LAPORAN VERSI {{ $version }} · {{ !empty($order['is_real_db']) ? 'TERVERIFIKASI' : 'DATA CONTOH' }}</x-badge>
<x-page-title :page-key="$pageKey" :title="$title" />
<p>Riset & komparasi {{ count($properties) }} kandidat ruko untuk {{ $order['name'] }}. Tinjau kesesuaian, sumber, dan hal yang masih perlu dikonfirmasi.</p>
<div class="actions no-print">
<button class="button primary" data-print>
<x-icon name="download" /> Cetak / simpan PDF</button>
<a class="button" href="{{ route('customer.consultation',['order'=>$order['id']]) }}">
<x-icon name="calendar-days" /> Jadwalkan konsultasi</a>
</div>
<div class="glass cx-report-meta">
<div>
<small>NOMOR BERKAS</small>
<strong>#LKQ-2026-103 / V1</strong>
</div>
<div>
<small>TANGGAL TERBIT</small>
<strong>23 Oktober 2026</strong>
</div>
<div>
<small>MITRA ANALIS</small>
<strong>{{ $order['partner'] }}</strong>
</div>
<div>
<small>DUKUNGAN KETERSEDIAAN</small>
<strong>7 hari dari laporan pertama</strong>
</div>
</div>
</header>
<div class="cx-report-strip">
<div>
<strong>{{ $properties[0]['name'] }} · skor contoh {{ $properties[0]['score'] }}/100</strong>
<p class="small">Rekomendasi berdasarkan parameter brief dan metode contoh.</p>
</div>
<a class="button" href="{{ route('customer.property',['order'=>103,'unit'=>$properties[0]['id']]) }}">Pilih ruko & buka panduan <x-icon name="arrow-right" />
</a>
</div>
<section>
<div class="cx-section-head">
<div>
<span class="eyebrow">RINGKASAN EKSEKUTIF</span>
<h2>{{ count($properties) }} kandidat dengan pertimbangan berbeda.</h2>
</div>
<p class="small">Skor adalah kesesuaian terhadap kebutuhan. Bukan prediksi omzet atau jaminan keberhasilan.</p>
</div>
<div class="cx-report-candidates">
@foreach($properties as $unit)<article @class(['panel','glass','cx-property','recommended'=>$loop->first])>
<div class="card-top">
<x-badge :tone="$loop->first?'success':'neutral'">{{ $loop->first?'REKOMENDASI UTAMA':'ALTERNATIF' }}</x-badge>
<strong>{{ $unit['score'] }} / 100</strong>
</div>
<div class="cx-photo">
<img src="{{ asset('assets/images/'.'cafe.jpg') }}" alt="Foto inspirasi suasana ruang, bukan foto unit {{ $unit['name'] }}">
<span>Foto inspirasi · bukan dokumentasi unit</span>
</div>
<div>
<span class="eyebrow">KANDIDAT {{ $unit['id'] }}</span>
<h2>{{ $unit['name'] }}</h2>
<p class="small muted">{{ $unit['area'] }}</p>
</div>
<div class="cx-mini-metrics">
<div>
<small>HARGA SEWA / TAHUN</small>
<strong>Rp{{ number_format($unit['rent'],0,',','.') }}</strong>
</div>
<div>
<small>LUAS BANGUNAN</small>
<strong>{{ $unit['size'] }} m²</strong>
</div>
<div>
<small>DAYA LISTRIK</small>
<strong>{{ $unit['power'] }}</strong>
</div>
<div>
<small>KRITERIA WAJIB</small>
<strong>Contoh: ditinjau</strong>
</div>
</div>
<div class="cx-inset">
<strong>{{ $loop->first?'Unggul pada akses dan kesiapan operasional.':'Alternatif dengan karakter biaya dan lingkungan berbeda.' }}</strong>
<p>Periksa bukti, kondisi fisik, peruntukan, dan syarat kontrak saat survei.</p>
</div>
<p class="caption">{{ $unit['source'] }}</p>
<div class="actions">
<a class="button primary" href="{{ route('customer.property',['order'=>103,'unit'=>$unit['id']]) }}">Pilih & lihat panduan <x-icon name="arrow-right" />
</a>
<button class="button" data-info="Bukti {{ $unit['name'] }}" data-description="{{ $unit['source'] }}. Fixture menampilkan kriteria yang ditinjau, bukan sertifikasi legalitas atau hasil survei nyata.">Tinjau bukti</button>
</div>
</article>@endforeach
</div>
</section>
<section class="panel cx-audit cx-section">
<div class="cx-section-head">
<div>
<span class="eyebrow">AUDIT MULTIPARAMETER</span>
<h2>Matriks perbandingan kriteria lokasi</h2>
</div>
<x-badge>Bobot terbuka · total 100%</x-badge>
</div>
<p class="cx-prose">Nilai normalisasi 0–100. Rumus: jumlah (bobot / 100 × nilai indikator). Kriteria wajib diperiksa sebelum ranking.</p>
<div class="table-wrap cx-spacer">
<table class="data-table">
<thead>
<tr>
<th>Indikator & konteks</th>
<th>Bobot</th>@foreach($properties as $unit)<th>{{ $unit['name'] }}</th>@endforeach</tr>
</thead>
<tbody>@foreach(['Akses pelanggan & mobilitas','Konteks lingkungan','Kelayakan biaya sewa','Kesiapan operasional'] as $i=>$label)<tr>
<td>{{ $label }}<small>Nilai contoh untuk peninjauan metode</small>
</td>
<td>{{ [40,30,20,10][$i] }}%</td>@foreach($properties as $unit)<td>
<strong>{{ $unit['values'][$i] }} / 100</strong>
</td>@endforeach</tr>@endforeach<tr>
<td>Skor terbobot komposit</td>
<td>100%</td>@foreach($properties as $unit)<td>
<strong>{{ $unit['score'] }} / 100</strong>
</td>@endforeach</tr>
</tbody>
</table>
</div>
</section>
<section class="cx-section">
<div class="cx-section-head">
<div>
<span class="eyebrow">VISUALISASI SPASIAL</span>
<h2>Konteks koridor & radius lingkungan</h2>
</div>
<p class="small">Zona ilustratif membantu membaca hubungan lokasi; bukan batas area survei terverifikasi.</p>
</div>
<div class="cx-two">
<x-customer-map />
<div class="panel cx-stack">
<h3>Karakter koridor yang perlu ditinjau</h3>
<div class="cx-info-rows">
<div>
<h3>Akses & waktu kunjungan</h3>
<p>Bandingkan kedatangan pelanggan pada jam operasional yang relevan.</p>
</div>
<div>
<h3>Kompetitor & aktivitas sekitar</h3>
<p>Tinjau konsep kedai, kebutuhan pasar, serta keterbatasan bukti.</p>
</div>
<div>
<h3>Operasional & biaya</h3>
<p>Konfirmasi utilitas, syarat sewa, dan kebutuhan renovasi.</p>
</div>
</div>
</div>
</div>
</section>
<section class="cx-section">
<div class="cx-section-head">
<div>
<span class="eyebrow">PANDUAN LAPANGAN</span>
<h2>Persiapan survei & negosiasi mandiri</h2>
</div>
</div>
<div class="cx-two reverse">
<article class="cx-dark">
<span class="eyebrow">KONTAK & BUKTI SUMBER</span>
<h2>Verifikasi sebelum menyewa.</h2>
<p>Kontak pemilik, dokumen legalitas, dan bukti aktual belum dihubungkan pada demo. Foto yang ditampilkan merupakan inspirasi suasana.</p>
<a class="button primary cx-spacer" href="{{ route('customer.messages',['order'=>103]) }}">Minta klarifikasi admin</a>
</article>
<article class="panel">
<h2>Checklist wajib survei fisik</h2>
<div class="cx-review-checklist" data-survey-checklist>@foreach(['Periksa kondisi dan akses pada jam operasional.','Konfirmasi peruntukan serta persetujuan pemilik.','Uji air, saluran, dan kapasitas listrik.','Tinjau sewa, renovasi, dan klausul kontrak.'] as $check)<label>
<input type="checkbox" value="{{ $loop->index }}">
<span>
<strong>{{ $check }}</strong>
<small>Catatan checklist tersimpan pada browser ini.</small>
</span>
</label>@endforeach</div>
</article>
</div>
</section>
<div class="panel glass cx-selection cx-section">
<div>
<h2>Hak dukungan setelah laporan</h2>
<p>Koreksi fakta, pencarian pengganti, dan konsultasi mengikuti ketentuan pesanan.</p>
</div>
<a class="button" href="{{ route('customer.support',['order'=>103]) }}">Syarat & permintaan layanan</a>
</div>
<p class="caption print-only">Snapshot contoh versi 1 · LokasiQ · dicetak dari laporan web yang sama.</p>
@endif
@endsection
