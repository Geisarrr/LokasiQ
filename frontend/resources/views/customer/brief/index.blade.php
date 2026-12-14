@extends('layouts.app')
@section('description', 'Satu konsep untuk satu pesanan. Draf tersimpan di browser ini.')
@section('content')
<form class="stack" data-brief novalidate>
<div class="panel">
<ol class="stepper">@foreach(['Konsep & target','Kebutuhan ruang','Tinjauan'] as $step)<li data-step="{{ $loop->iteration }}" data-step-label>{{ $step }}</li>@endforeach</ol>
</div>
<section class="panel stack" data-step-panel>
<h2>Konsep kedai Anda</h2>
<div class="form-grid">
<div class="field full">
<label for="plan">Nama rencana</label>
<input id="plan" name="plan" required maxlength="80" placeholder="Contoh: Kopi Halaman">
</div>
<div class="field">
<label for="concept">Konsep kedai</label>
<select id="concept" name="concept" required>
<option>Dine-in specialty</option>
<option>Takeaway</option>
</select>
</div>
<div class="field">
<label for="target">Target pelanggan</label>
<input id="target" name="target" required placeholder="Contoh: pekerja muda dan warga sekitar">
</div>
</div>
</section>
<section class="panel stack" data-step-panel hidden>
<h2>Kebutuhan ruang dan cakupan</h2>
<div class="form-grid">
<div class="field">
<label for="budget">Sewa maksimal per tahun (Rp)</label>
<input id="budget" name="budget" type="number" required min="1000000" step="1000000" placeholder="180000000">
<small>Anggaran sewa berbeda dari modal usaha dan biaya jasa.</small>
</div>
<div class="field">
<label for="size">Luas minimum (m²)</label>
<input id="size" name="size" type="number" required min="1" placeholder="80">
</div>
<div class="field">
<label for="power">Listrik minimum (VA)</label>
<input id="power" name="power" type="number" required min="450" step="50" value="5500">
</div>
<div class="field">
<label for="city">Cakupan kota</label>
<select id="city" name="city">
<option>Jakarta Selatan</option>
<option>Jakarta Pusat</option>
<option>Jakarta Barat</option>
<option>Jakarta Timur</option>
<option>Jakarta Utara</option>
<option>Bogor</option>
<option>Depok</option>
<option>Tangerang</option>
<option>Tangerang Selatan</option>
<option>Bekasi</option>
<option>Lintas kota Jabodetabek</option>
</select>
</div>
<div class="field full">
<label for="mandatory">Kebutuhan wajib</label>
<textarea id="mandatory" name="mandatory" required placeholder="Contoh: air bersih dan penggunaan untuk F&B diperbolehkan">
</textarea>
</div>
<div class="field full">
<label for="preferences">Preferensi tambahan</label>
<textarea id="preferences" name="preferences" placeholder="Contoh: cahaya alami dan ruang parkir">
</textarea>
</div>
</div>
</section>
<section class="panel stack" data-step-panel hidden>
<h2>Tinjau sebelum melanjutkan</h2>
<div class="notice info" data-brief-summary>
</div>
<p>Area spesifik akan dipilih setelah pembayaran sah dan rekomendasi ditinjau admin.</p>
</section>
<div class="actions">
<button class="button subtle" data-prev type="button">Kembali</button>
<button class="button" data-save-draft type="button">Simpan draf</button>
<button class="button primary" data-next type="submit">Lanjutkan</button>
</div>
</form>
@endsection
