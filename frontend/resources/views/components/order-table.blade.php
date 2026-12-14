@props(['orders','role'])
<div data-filter-list>
<div class="toolbar">
<label class="search-field">
<x-icon name="search" />
<input data-search type="search" placeholder="Cari nomor atau nama rencana" aria-label="Cari pesanan">
</label>
<select data-status-filter aria-label="Filter status">
<option value="">Semua status</option>@foreach(collect($orders)->pluck('status')->unique() as $status)<option>{{ $status }}</option>@endforeach</select>
</div>
<div class="table-wrap">
<table class="data-table">
<thead>
<tr>
<th>Pesanan / konsep</th>
<th>Wilayah</th>
<th>Tahap layanan</th>
<th>Tenggat</th>
<th>Tindakan</th>
</tr>
</thead>
<tbody>@foreach($orders as $row)<tr data-filter-row data-status="{{ $row['status'] }}">
<td>
<strong>#LKQ-2026-{{ $row['id'] }}</strong>
<small>{{ $row['name'] }} · {{ $row['concept'] }}</small>
</td>
<td>{{ $row['city'] }}</td>
<td>
<x-badge :tone="$row['tone']">{{ $row['status'] }}</x-badge>
<small>Pembayaran: {{ $row['payment'] }}</small>
</td>
<td>{{ $row['deadline'] }}</td>
<td>
<a class="button small" href="{{ route($role==='partner'?'partner.analysis':$role.'.order',['order'=>$row['id']]) }}">Buka pesanan <x-icon name="arrow-up-right" />
</a>
</td>
</tr>@endforeach</tbody>
</table>
</div>
<div class="empty-state" data-filter-empty hidden>
<x-icon name="search" />
<h3>Tidak ada pesanan yang cocok</h3>
<p>Coba kata kunci atau status yang berbeda.</p>
<button class="button" data-reset-filter>Reset filter</button>
</div>
<div class="pagination">
<span data-filter-count>
</span>
<span>Seluruh data ditampilkan</span>
</div>
</div>
