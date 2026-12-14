@props(['audience'=>'customer-admin','role'])
<div class="panel" data-chat="{{ $audience }}">
<div class="panel-head">
<div>
<h3>{{ $audience==='admin-partner'?'Catatan internal admin–mitra':'Percakapan pelanggan–admin' }}</h3>
<span class="caption">{{ $audience==='admin-partner'?'Hanya untuk koordinasi tugas mitra aktif.':'Klarifikasi kebutuhan dan tindak lanjut pesanan.' }}</span>
</div>
<x-icon name="shield-check" />
</div>
<div class="message-thread" data-message-thread>
<div class="message">
<small>{{ $audience==='admin-partner'?'Dimas · Admin':'Dimas · Admin' }} · data contoh</small>
<p>{{ $audience==='admin-partner'?'Bukti kandidat telah diperbarui. Mohon tinjau kembali sebelum menghitung dan menerbitkan laporan.':'Halo Nara, rekomendasi area untuk rencana kedai Anda sudah tersedia. Silakan tinjau alasan pemilihan dan konfirmasikan area.' }}</p>
</div>
</div>
<form class="message-form" data-message-form>
<label class="sr-only" for="message-{{ $audience }}">Pesan {{ $audience==='admin-partner'?'internal':'ke admin' }}</label>
<textarea id="message-{{ $audience }}" required maxlength="2000" placeholder="Tulis pesan sesuai konteks pesanan…">
</textarea>
<button class="button primary">Kirim <x-icon name="send" />
</button>
</form>
<p class="caption" style="margin-top:12px">Pesan contoh tersimpan di browser ini. Tidak dikirim kepada orang lain.</p>
</div>
