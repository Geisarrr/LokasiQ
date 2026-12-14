@extends('layouts.app')
@section('hide-page-heading', 'true')
@section('content')
<x-customer-context :order="$order" current="Garansi & pengajuan refund" />
<x-customer-heading :page-key="$pageKey" :title="$title" kicker="PUSAT GARANSI TRANSPARAN & PENGAJUAN REFUND" description="Tinjau hak layanan dan ajukan peninjauan sesuai tahap pekerjaan. Status permintaan ditampilkan terpisah dari persetujuan dan pencairan.">
<x-badge :tone="$order['tone']">#LKQ-2026-{{ $order['id'] }}</x-badge>
</x-customer-heading>
<section>
<div class="cx-section-head">
<div>
<span class="eyebrow">RINCIAN KOMPONEN PESANAN</span>
<h2>Nilai layanan mengikuti snapshot pembelian.</h2>
</div>
<p class="small">Harga resmi belum ditetapkan. Demo tidak menghitung atau menjanjikan nilai pengembalian dana.</p>
</div>
<div class="cx-steps">@foreach([['01','Pencarian & verifikasi properti','Kesesuaian kandidat dan bukti per unit fisik.'],['02','Analisis & laporan komparasi','Metode, bobot, serta alasan penilaian tiap kandidat.'],['03','Konsultasi ahli 30 menit','Diskusi atas laporan dan langkah tindak lanjut.']] as [$n,$label,$text])<article class="panel glass">
<span class="eyebrow">KOMPONEN {{ $n }}</span>
<h3>{{ $label }}</h3>
<p>{{ $text }}</p>
<div class="cx-inset">
<span class="caption">NILAI KOMPONEN</span>
<strong>Belum ditetapkan</strong>
</div>
</article>@endforeach</div>
</section>
<section class="cx-section">
<div class="cx-section-head">
<div>
<span class="eyebrow">KEBIJAKAN HAK KLIEN</span>
<h2>Matriks kompensasi & kelayakan layanan</h2>
</div>
</div>
<div class="cx-policy-grid">
@foreach([['Laporan melewati tenggat','Pelanggan memilih refund penuh atau menyetujui tenggat baru. Tenggat tidak diperpanjang otomatis.'],['Minimum kandidat tidak terpenuhi','Minimum 2 unit fisik sesuai kriteria wajib dan batas sewa menjadi acuan pemenuhan.'],['Pencarian pengganti gagal','Refund komponen pencarian mengikuti nilai yang disepakati saat pembelian.'],['Mitra batal / tidak hadir','Pilih jadwal baru tanpa biaya atau refund komponen konsultasi. Hak reschedule pelanggan tetap utuh.'],['Pembatalan oleh pelanggan','Peninjauan memperhatikan komponen pekerjaan yang telah dimulai serta snapshot pesanan.'],['Koreksi informasi faktual','Koreksi bukti dan informasi dipisahkan dari perubahan kebutuhan dan hak pencarian pengganti.']] as [$label,$text])<article class="panel">
<span class="eyebrow">{{ sprintf('%02d',$loop->iteration) }} · HAK LAYANAN</span>
<h3>{{ $label }}</h3>
<p>{{ $text }}</p>
</article>@endforeach
</div>
</section>
<form class="panel cx-form" data-service-form data-service-kind="Peninjauan pembatalan dan refund">
<span class="eyebrow">FORMULIR PENGAJUAN MANDIRI</span>
<h2 class="cx-spacer">Pengajuan peninjauan pengembalian dana</h2>
<div class="cx-two cx-spacer">
<div>
<div class="field">
<label for="refund-reason">Alasan pengajuan *</label>
<select id="refund-reason" name="reason" required>
<option value="">Pilih skenario sesuai kondisi</option>
<option>Laporan melewati tenggat</option>
<option>Minimum kandidat tidak terpenuhi</option>
<option>Pencarian pengganti gagal</option>
<option>Mitra membatalkan / tidak hadir</option>
<option>Pembatalan oleh pelanggan</option>
</select>
</div>
<div class="cx-inset cx-spacer">
<span class="eyebrow">ESTIMASI PENGEMBALIAN</span>
<strong>Menunggu peninjauan & nilai komponen</strong>
<p>Tidak ada nominal atau pencairan otomatis dari pratinjau ini.</p>
</div>
<div class="field">
<label for="refund-note">Kronologi atau catatan tambahan *</label>
<textarea id="refund-note" name="note" rows="4" required maxlength="2000" placeholder="Jelaskan kejadian dan konteks pesanan…">
</textarea>
</div>
</div>
<aside class="cx-inset">
<h3>Proses pengajuan</h3>
<div class="cx-info-rows">
<div>
<h3>1 · Catat permintaan</h3>
<p>Alasan dan kronologi dikaitkan dengan pesanan.</p>
</div>
<div>
<h3>2 · Tinjau kelayakan</h3>
<p>Keputusan mengikuti kondisi serta pekerjaan yang telah dimulai.</p>
</div>
<div>
<h3>3 · Proses melalui penyedia</h3>
<p>Persetujuan dan status pencairan ditampilkan terpisah.</p>
</div>
</div>
<p class="caption cx-spacer">Tidak perlu memasukkan nomor rekening atau data pembayaran pada demo.</p>
</aside>
</div>
<div class="actions">
<button class="button primary">Ajukan peninjauan contoh <x-icon name="send" />
</button>
<a class="button" href="{{ route('customer.messages',['order'=>$order['id']]) }}">Hubungi admin</a>
</div>
<div class="notice info" data-service-result role="status" hidden>
</div>
</form>
<div class="cx-two equal cx-section">
<article class="panel">
<h2>Koreksi fakta & perubahan kebutuhan</h2>
<p class="cx-prose cx-spacer">Perubahan kebutuhan memerlukan persetujuan. Koreksi fakta tidak mengurangi kuota pencarian pengganti.</p>
<div class="actions cx-spacer">
<button class="button" data-request="Ajukan koreksi fakta" @disabled($order['id']!==103)>Ajukan koreksi</button>
<button class="button" data-request="Usulkan perubahan kebutuhan">Usulkan perubahan</button>
</div>
</article>
<article class="panel glass">
<h2>Hak pencarian pengganti ruko</h2>
<p class="cx-prose cx-spacer">Satu upaya dalam 7 hari kalender setelah laporan pertama jika kandidat tersedia tersisa kurang dari 2.</p>
<a class="button cx-spacer" href="{{ route('customer.replacement',['order'=>$order['id']]) }}">Periksa hak & formulir pengganti <x-icon name="arrow-right" />
</a>
</article>
</div>
<section class="cx-section">
<div class="cx-section-head">
<h2>Riwayat permintaan pada browser ini</h2>
</div>
<div class="stack" data-request-history>
</div>
</section>
<section class="cx-dark cx-cta cx-section">
<div>
<span class="eyebrow">TRANSPARANSI DALAM SETIAP TAHAP</span>
<h2>Keputusan layanan punya konteks yang bisa ditinjau.</h2>
<p>Gunakan saluran resmi untuk menjaga keterkaitan bukti, pertanyaan, dan pesanan.</p>
</div>
<div class="cx-photo" style="max-width:300px">
<img src="{{ asset('assets/images/cafe.jpg') }}" alt="Referensi suasana kafe">
<span>Foto inspirasi dari Anda</span>
</div>
</section>
@endsection
