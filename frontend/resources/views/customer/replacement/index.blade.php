@extends('layouts.app')
@section('hide-page-heading', 'true')
@section('content')
<x-customer-context :order="$order" current="Hak pencarian pengganti" />
<x-customer-heading :page-key="$pageKey" :title="$title" kicker="PUSAT KLAIM HAK 1× PENCARIAN PENGGANTI" description="Tinjau syarat dukungan ketersediaan dan laporkan kandidat yang tidak lagi tersedia. Kriteria serta area awal tetap menjadi acuan.">
<x-badge>Pesanan #LKQ-2026-{{ $order['id'] }}</x-badge>
</x-customer-heading>
<div class="cx-two reverse">
<article class="cx-dark">
<span class="eyebrow">KREDIT DUKUNGAN KETERSEDIAAN</span>
<h2 style="font-size:60px">1×</h2>
<h3>Pencarian pengganti per pesanan</h3>
<p class="cx-spacer">Hak belum digunakan pada fixture ini. Kelayakan perlu diperiksa sebelum pencarian dimulai.</p>
<div class="cx-inset cx-spacer" style="background:rgb(247 244 239 / .08)">
<strong>7 hari kalender</strong>
<small>Sejak laporan pertama diberikan, bukan sejak formulir dibuka.</small>
</div>
</article>
<article class="panel glass">
<span class="eyebrow">ATURAN LAYANAN & KETENTUAN</span>
<h2 class="cx-spacer">Kapan hak ini dapat diajukan?</h2>
<div class="cx-mini-metrics">
<div>
<small>SYARAT KETERSEDIAAN</small>
<strong>Tersisa kurang dari 2 kandidat</strong>
</div>
<div>
<small>BATAS PEMAKAIAN</small>
<strong>1 upaya per pesanan</strong>
</div>
<div>
<small>ACUAN PENCARIAN</small>
<strong>Brief & area semula</strong>
</div>
<div>
<small>JIKA PENCARIAN GAGAL</small>
<strong>Peninjauan refund komponen pencarian</strong>
</div>
</div>
<p class="caption cx-spacer">Permintaan yang ditolak tidak menghabiskan hak. Pencarian baru dimulai setelah kelayakan diverifikasi.</p>
</article>
</div>
<form class="panel cx-form" data-service-form data-service-kind="Verifikasi hak pencarian pengganti" data-replacement-form>
<span class="eyebrow">FORMULIR PENGAJUAN TERBIMBING</span>
<h2 class="cx-spacer">Konfigurasi klaim pengganti kandidat</h2>
<p class="cx-prose">Fixture saat ini masih memiliki 2 kandidat tersedia. Formulir mencatat laporan perubahan ketersediaan untuk diverifikasi, tanpa langsung memakai hak.</p>
@if($order['id']===103)
<h3 class="cx-spacer">1. Tandai kandidat yang tidak lagi tersedia *</h3>
<div class="cx-choice-cards">@foreach($properties as $unit)<label>
<input type="checkbox" name="units[]" value="{{ $unit['id'] }}"> Laporkan tidak tersedia<div class="cx-photo">
<img src="{{ asset('assets/images/'.'cafe.jpg') }}" alt="Foto inspirasi, bukan foto {{ $unit['name'] }}">
<span>Foto inspirasi · bukan dokumentasi unit</span>
</div>
<strong>{{ $unit['name'] }}</strong>
<p class="small muted">{{ $unit['id'] }} · Rp{{ number_format($unit['rent'],0,',','.') }} / tahun</p>
</label>@endforeach</div>
<div class="cx-two equal">
<div class="field">
<label for="replacement-reason">2. Alasan utama ketidaktersediaan *</label>
<select id="replacement-reason" name="reason" required>
<option value="">Pilih alasan</option>
<option>Sudah disewa pihak lain</option>
<option>Pemilik menarik unit</option>
<option>Perubahan harga di luar kriteria</option>
<option>Perlu verifikasi ulang</option>
</select>
</div>
<div class="field">
<label for="replacement-note">3. Catatan lapangan *</label>
<textarea id="replacement-note" name="note" required rows="3" maxlength="2000" placeholder="Sebutkan kapan dan bagaimana perubahan dikonfirmasi…">
</textarea>
</div>
</div>
<label class="cx-upload">
<x-icon name="paperclip" />
<strong style="display:block;margin-top:12px">4. Bukti pendukung lapangan *</strong>
<span class="caption">JPG, PNG, atau PDF · maksimal 10 MB · hanya metadata disimpan pada demo</span>
<input type="file" name="evidence" accept="image/png,image/jpeg,application/pdf" required>
</label>
<div class="notice info">Berkas tidak diunggah atau dikirim. Pada demo, hanya nama, tipe, dan ukuran bukti yang dicatat untuk pratinjau.</div>
<div class="actions">
<button class="button primary">Kirim permintaan verifikasi contoh <x-icon name="send" />
</button>
<a class="button" href="{{ route('customer.messages',['order'=>$order['id']]) }}">Klarifikasi kepada admin</a>
</div>
@else<div class="notice info">Laporan pertama belum terbit. Hak pencarian pengganti belum dapat diajukan.</div>
<a class="button cx-spacer" href="{{ route('customer.order',['order'=>$order['id']]) }}">Kembali ke pesanan</a>@endif
<div class="notice info" data-service-result role="status" hidden>
</div>
</form>
<section class="panel glass cx-form">
<span class="eyebrow">ALUR PELACAKAN</span>
<h2 class="cx-spacer">Progres penggantian ruko</h2>
<div class="cx-timeline">@foreach([['01','Pengajuan klien','Alasan dan bukti sesuai kandidat.'],['02','Verifikasi admin','Periksa jendela, kuota, dan ketersediaan.'],['03','Pencarian baru','Mengikuti kriteria dan area awal.'],['04','Penerbitan hasil','Minimum pemenuhan ditinjau kembali.'],['05','Tindak lanjut','Review kandidat atau refund komponen.']] as [$n,$label,$text])<div>
<span>{{ $n }}</span>
<h3>{{ $label }}</h3>
<p>{{ $text }}</p>
</div>@endforeach</div>
<div class="notice info">Belum ada pencarian pengganti yang dimulai pada fixture. Mengisi formulir tidak mengubah status secara otomatis.</div>
</section>
@endsection
