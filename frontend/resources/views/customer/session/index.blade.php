@extends('layouts.app')
@section('hide-page-heading', 'true')
@section('content')
<x-customer-context :order="$order" current="Ruang sesi terjadwal" />
<x-customer-heading :page-key="$pageKey" :title="$title" kicker="RUANG SESI KONSULTASI & TAUTAN TATAP MUKA" description="Satu konteks untuk jadwal, laporan, agenda, dan koordinasi sebelum diskusi bersama mitra analis.">
<a class="button" href="{{ route('customer.messages',['order'=>$order['id']]) }}">
<x-icon name="messages-square" /> Hubungi admin</a>
</x-customer-heading>
@if($order['id']!==103)<div class="empty-state">
<h2>Sesi belum terkonfirmasi</h2>
<p>Jadwal mengikuti laporan dan kesepakatan pelanggan–mitra.</p>
<a class="button" href="{{ route('customer.consultation',['order'=>$order['id']]) }}">Tinjau jadwal</a>
</div>
@else
<section class="cx-dark">
<div class="cx-section-head">
<div>
<span class="eyebrow">JADWAL TERKONFIRMASI · FIXTURE CONTOH</span>
<h2>27 Oktober 2026 · 10.00–10.30 WIB</h2>
</div>
<x-badge tone="success">30 menit</x-badge>
</div>
<div class="cx-two">
<div>
<span class="eyebrow">HITUNG MUNDUR MENUJU SESI CONTOH</span>
<div class="cx-countdown" data-session-countdown data-start="2026-10-27T10:00:00+07:00">
<div>
<strong data-unit="days">00</strong>
<small>HARI</small>
</div>
<div>
<strong data-unit="hours">00</strong>
<small>JAM</small>
</div>
<div>
<strong data-unit="minutes">00</strong>
<small>MENIT</small>
</div>
<div>
<strong data-unit="seconds">00</strong>
<small>DETIK</small>
</div>
</div>
<p class="small" data-countdown-status>Waktu mengikuti jadwal contoh.</p>
</div>
<div class="cx-inset" style="background:rgb(0 0 0 / .15)">
<span class="eyebrow">TAUTAN SESI PRIVAT</span>
<h3 class="cx-spacer">Belum tersedia pada demo</h3>
<p class="small cx-spacer">Tautan pertemuan aktual akan diberikan sesuai akses dan jadwal yang dikonfirmasi.</p>
</div>
</div>
<div class="actions cx-spacer">
<button class="button primary" disabled>
<x-icon name="external-link" /> Tautan pertemuan belum tersedia</button>
<button class="button primary" data-download-calendar>
<x-icon name="calendar-days" /> Simpan jadwal .ics</button>
<a class="button primary" href="{{ route('customer.consultation',['order'=>103]) }}">Usulkan jadwal ulang</a>
</div>
</section>
<div class="cx-two cx-section">
<div class="cx-stack">
<section class="panel">
<h2>Berkas riset untuk sesi ini</h2>
<div class="cx-file-row">
<x-icon name="file-text" />
<div>
<strong>Laporan riset & komparasi V1</strong>
<small>#LKQ-2026-103 · {{ count($properties) }} kandidat contoh</small>
</div>
<a class="button" href="{{ route('customer.report',['order'=>103,'version'=>1]) }}">Buka laporan</a>
</div>
<div class="cx-file-row">
<x-icon name="clipboard-list" />
<div>
<strong>Checklist survei mandiri</strong>
<small>Utilitas, akses, peruntukan, dan kontrak</small>
</div>
<a class="button" href="{{ route('customer.property',['order'=>103]) }}">Buka panduan</a>
</div>
</section>
<section class="panel">
<h2>3 fokus utama bahasan sesi</h2>
<div class="cx-info-rows">@foreach([['01','Validasi kebutuhan operasional','Periksa kapasitas utilitas terhadap peralatan dan jam operasional kedai.'],['02','Tinjau tradeoff kandidat','Bahas alasan penilaian, bukti, biaya, dan keterbatasan informasi.'],['03','Persiapan survei & negosiasi','Susun pertanyaan, dokumen, dan kondisi yang perlu diperiksa sebelum menyewa.']] as [$n,$label,$text])<div>
<span class="eyebrow">{{ $n }} · AGENDA</span>
<h3>{{ $label }}</h3>
<p>{{ $text }}</p>
</div>@endforeach</div>
</section>
<section class="panel">
<h2>Catatan khusus terdaftar</h2>
<p class="cx-prose cx-spacer" data-saved-agenda>Belum ada catatan tambahan pada browser ini.</p>
<a class="text-link cx-spacer" style="display:block" href="{{ route('customer.consultation',['order'=>103]) }}">Sunting usulan & agenda <x-icon name="pencil-line" />
</a>
</section>
</div>
<aside class="cx-stack">
<section class="panel glass">
<span class="eyebrow">MITRA SESI KONSULTASI ANDA</span>
<div class="cx-consultant">
<span class="avatar">RP</span>
<div>
<h3>{{ $order['partner'] }}</h3>
<p>Mitra analis pada pesanan ini</p>
</div>
</div>
<p class="cx-prose">Sesi membahas laporan milik pesanan yang sama. Pertanyaan dan perubahan dicatat melalui koordinasi admin.</p>
</section>
<section class="panel">
<h2>Kebijakan reschedule mandiri</h2>
<x-badge>Hak biasa belum terpakai · contoh</x-badge>
<p class="cx-prose cx-spacer">Satu kali dengan pemberitahuan minimal 24 jam. Usulan belum mengubah jadwal terkonfirmasi atau menghabiskan hak.</p>
<a class="button cx-spacer" href="{{ route('customer.consultation',['order'=>103]) }}">Ajukan usulan jadwal ulang</a>
</section>
<section class="panel">
<h2>Perlindungan layanan konsultasi</h2>
<div class="cx-info-rows">
<div>
<h3>Perubahan dari pihak mitra</h3>
<p>Jadwal baru tanpa biaya atau refund komponen konsultasi; hak pelanggan tetap utuh.</p>
</div>
<div>
<h3>Terlambat / tidak hadir pelanggan</h3>
<p>Satu pengecualian sesi pengganti per pesanan, terpisah dari hak reschedule biasa.</p>
</div>
</div>
<a class="text-link cx-spacer" style="display:block" href="{{ route('customer.support',['order'=>103]) }}">Periksa hak layanan</a>
</section>
</aside>
</div>
<div class="panel glass cx-selection cx-section">
<div>
<span class="eyebrow">SETELAH SESI SELESAI</span>
<h2>Ringkasan hasil & langkah tindak lanjut</h2>
<p>Sesi contoh belum berlangsung. Anda dapat meninjau contoh format notulensi.</p>
</div>
<a class="button" href="{{ route('customer.summary',['order'=>103]) }}">Lihat contoh format notulensi</a>
</div>
@endif
@endsection
