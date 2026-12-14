@extends('layouts.app')
@section('description', 'Periksa alasan, snapshot komponen, dan status penyedia secara terpisah.')
@section('content')
<div class="notice warning" style="margin-bottom:22px">Nominal di bawah adalah simulasi historis, bukan harga resmi atau transaksi nyata.</div>
<div class="table-wrap">
<table class="data-table">
<thead>
<tr>
<th>Permintaan</th>
<th>Dasar refund</th>
<th>Nominal simulasi</th>
<th>Status</th>
<th>Tindakan</th>
</tr>
</thead>
<tbody>
<tr>
<td>
<strong>RF-105 · Ruang Pagi</strong>
<small>#LKQ-2026-105</small>
</td>
<td>Minimum tidak terpenuhi</td>
<td>Rp1.500.000</td>
<td>
<x-badge tone="warning" data-refund-status>Perlu persetujuan</x-badge>
</td>
<td>
<button class="button small" data-approve-refund>Periksa & setujui</button>
</td>
</tr>
<tr>
<td>
<strong>RF-103 · Kopi Sela</strong>
<small>Kasus alternatif contoh</small>
</td>
<td>Pembatalan mitra</td>
<td>Rp300.000</td>
<td>
<x-badge tone="info">Diproses penyedia</x-badge>
</td>
<td>
<button class="button small" data-info="Status pengembalian dana" data-description="Persetujuan tercatat, hasil penyedia masih diproses. Belum ada klaim dana diterima.">Lihat status</button>
</td>
</tr>
</tbody>
</table>
</div>
<div class="panel stack" style="margin-top:24px">
<h2>Dasar pemeriksaan RF-105</h2>
<dl class="detail-list">
<div>
<dt>Snapshot pencarian</dt>
<dd>Rp750.000</dd>
</div>
<div>
<dt>Analisis / laporan</dt>
<dd>Rp450.000</dd>
</div>
<div>
<dt>Konsultasi</dt>
<dd>Rp300.000</dd>
</div>
<div>
<dt>Refund sebelumnya</dt>
<dd>Rp0 pada simulasi</dd>
</div>
</dl>
<p class="small">Kelayakan dan saldo akan dihitung server saat backend terhubung. Persetujuan admin mendahului permintaan ke penyedia.</p>
<div class="notice info" data-refund-detail hidden>Persetujuan contoh tersimpan. Tahap selanjutnya adalah pemrosesan penyedia, bukan penetapan dana sudah diterima.</div>
</div>
@endsection
