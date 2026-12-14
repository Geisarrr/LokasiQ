@extends('layouts.app')
@section('hide-page-heading', 'true')
@section('content')
<x-customer-context :order="$order" current="Jadwal konsultasi" />
<x-customer-heading :page-key="$pageKey" :title="$title" kicker="JADWALKAN KONSULTASI AHLI 30 MENIT" description="Diskusikan rekomendasi, kebutuhan operasional, dan pertimbangan survei. Usulan Anda berlaku setelah kesepakatan pelanggan, mitra, dan koordinasi admin.">
<a class="button" href="{{ route('customer.session',['order'=>$order['id']]) }}">Lihat ruang sesi <x-icon name="arrow-right" />
</a>
</x-customer-heading>
@if($order['id']!==103)<div class="empty-state">
<x-icon name="calendar-days" />
<h2>Menunggu laporan & koordinasi</h2>
<p>Kalender konsultasi tersedia setelah laporan pesanan terbit.</p>
<a class="button" href="{{ route('customer.order',['order'=>$order['id']]) }}">Kembali ke pesanan</a>
</div>
@else
<form data-consultation-form>
<div class="cx-two">
<div class="cx-stack">
<section class="panel glass cx-calendar">
<div class="cx-calendar-head">
<h2>1. Pilih tanggal sesi</h2>
<div class="actions">
<button class="icon-button" type="button" data-calendar-prev aria-label="Bulan sebelumnya">
<x-icon name="arrow-left" />
</button>
<strong data-calendar-month>Oktober 2026</strong>
<button class="icon-button" type="button" data-calendar-next aria-label="Bulan berikutnya">
<x-icon name="arrow-right" />
</button>
</div>
</div>
<div class="cx-calendar-grid" aria-label="Kalender usulan tanggal" data-calendar-grid>
</div>
<p class="caption cx-spacer">Zona waktu: WIB (Jakarta / UTC+7). Kalender menunjukkan slot contoh untuk pengajuan, bukan ketersediaan langsung.</p>
<input type="hidden" name="date" value="2026-10-27" required>
</section>
<section class="panel">
<h2>2. Pilih jam sesi (WIB)</h2>
<p class="caption cx-spacer">Durasi 30 menit · semua jam di bawah merupakan contoh.</p>
<div class="cx-time-grid">@foreach(['09:30'=>'09.30–10.00 WIB','10:00'=>'10.00–10.30 WIB','14:00'=>'14.00–14.30 WIB','15:30'=>'15.30–16.00 WIB'] as $value=>$label)<button class="cx-time" type="button" data-session-time="{{ $value }}" aria-pressed="{{ $value==='10:00'?'true':'false' }}" @disabled($value==='14:00')>
<strong>{{ $label }}</strong>
<small>{{ $value==='14:00'?'Tidak tersedia pada contoh':'Pilih sebagai usulan' }}</small>
</button>@endforeach</div>
<input type="hidden" name="time" value="10:00" required>
</section>
<section class="panel">
<h2>3. Topik atau catatan tambahan</h2>
<p class="cx-prose cx-spacer">Sebutkan fokus pembahasan agar konteks tercatat bersama usulan.</p>
<div class="field cx-spacer">
<label class="sr-only" for="session-note">Agenda konsultasi</label>
<textarea id="session-note" name="note" rows="5" maxlength="2000" placeholder="Misalnya: kapasitas listrik, kebutuhan renovasi, atau tradeoff biaya sewa…">
</textarea>
</div>
</section>
</div>
<aside class="cx-stack">
<section class="panel glass">
<span class="eyebrow">MITRA ANALIS PESANAN ANDA</span>
<div class="cx-consultant">
<span class="avatar">RP</span>
<div>
<h3>{{ $order['partner'] }}</h3>
<p>Mitra analis · profil contoh</p>
</div>
</div>
<h3>Fokus pembahasan</h3>
<div class="cx-info-rows">
<div>
<h3>Kebutuhan operasional</h3>
<p>Listrik, air, akses, dan kondisi fisik.</p>
</div>
<div>
<h3>Matriks perbandingan</h3>
<p>Alasan skor dan tradeoff antar kandidat.</p>
</div>
<div>
<h3>Langkah survei</h3>
<p>Bukti dan pertanyaan sebelum keputusan sewa.</p>
</div>
</div>
</section>
<section class="cx-dark">
<span class="eyebrow">RINGKASAN USULAN</span>
<h2>Sesi konsultasi Anda</h2>
<dl class="cx-summary-rows">
<div>
<dt>Pesanan</dt>
<dd>{{ $order['name'] }}</dd>
</div>
<div>
<dt>Tanggal usulan</dt>
<dd data-session-date-label>27 Oktober 2026</dd>
</div>
<div>
<dt>Waktu / durasi</dt>
<dd data-session-time-label>10.00 WIB · 30 menit</dd>
</div>
<div>
<dt>Kanal</dt>
<dd>Menunggu tautan privat</dd>
</div>
<div>
<dt>Jadwal terkonfirmasi contoh</dt>
<dd>27 Okt 2026 · 10.00 WIB</dd>
</div>
</dl>
<p class="small">Satu reschedule biasa dengan pemberitahuan minimal 24 jam. Hak terpakai setelah jadwal baru terkonfirmasi, bukan saat usulan dikirim.</p>
<button class="button primary block cx-spacer" type="submit">Simpan usulan waktu <x-icon name="arrow-right" />
</button>
<div class="notice info cx-spacer" data-consultation-result role="status" hidden>
</div>
<a class="text-link cx-spacer" style="display:block;color:#dfd7cb" href="{{ route('customer.messages',['order'=>103]) }}">Koordinasikan dengan admin</a>
</section>
</aside>
</div>
</form>
@endif
@endsection
