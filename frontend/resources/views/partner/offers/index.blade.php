@extends('layouts.app')
@section('description', 'Pelajari cakupan dan tenggat. Akses data tugas mengikuti penerimaan.')
@section('content')
<div class="split">
<article class="panel glass stack">
<div class="panel-head">
<h2>Ruang Seduh</h2>
<x-badge tone="warning" data-offer-status>Menunggu respons</x-badge>
</div>
<p>#LKQ-2026-101 · pratinjau terbatas sebelum menerima</p>
<dl class="detail-list">
<div>
<dt>Konsep</dt>
<dd>Dine-in specialty</dd>
</div>
<div>
<dt>Cakupan</dt>
<dd>Tebet & Bintaro</dd>
</div>
<div>
<dt>Ruang lingkup</dt>
<dd>Review 2–3 properti, metode, laporan, konsultasi 30 menit</dd>
</div>
<div>
<dt>Tenggat laporan</dt>
<dd>28 Okt 2026, 17.00 WIB</dd>
</div>
<div>
<dt>Batas respons contoh</dt>
<dd>26 Okt 2026, 18.00 WIB</dd>
</div>
</dl>
<div class="actions" data-offer-actions>
<button class="button primary" data-offer="accept">Terima penugasan <x-icon name="check" />
</button>
<button class="button subtle" data-offer="decline">Tolak tawaran</button>
</div>
<div class="notice success" data-offer-accepted hidden>
<div>Penugasan diterima pada simulasi ini. <a class="text-link" href="{{ route('partner.analysis',['order'=>101]) }}">Buka penugasan</a>
</div>
</div>
</article>
<aside class="panel stack">
<h3>Penerimaan bersifat eksklusif</h3>
<p class="small">Tawaran yang kedaluwarsa atau dialihkan tidak dapat diambil kembali. Penolakan tidak memperpanjang tenggat pelanggan.</p>
<p class="small">Fixture frontend dapat direset melalui halaman pratinjau role.</p>
</aside>
</div>
@endsection
