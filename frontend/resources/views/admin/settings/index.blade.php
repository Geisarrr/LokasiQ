@extends('layouts.app')
@section('description', 'Konfigurasi waktu dan kapasitas; dampak pada pesanan lama harus eksplisit.')
@section('content')
<form class="panel stack" data-local-form>
<div class="form-grid">
<div class="field">
<label for="capacity">Kapasitas pesanan baru</label>
<input id="capacity" name="capacity" type="number" min="0" max="100" required value="5">
<small>Konfigurasi contoh, belum ketetapan operasional.</small>
</div>
<div class="field">
<label for="response">Batas respons mitra (jam)</label>
<input id="response" name="response" type="number" min="1" max="72" required value="4">
</div>
<div class="field">
<label for="open">Jam buka WIB</label>
<input id="open" name="open" type="time" required value="08:30">
</div>
<div class="field">
<label for="close">Jam tutup WIB</label>
<input id="close" name="close" type="time" required value="18:00">
</div>
</div>
<div class="notice info">Perubahan konfigurasi baru tidak mengubah janji, hak, atau tenggat pesanan lama secara otomatis.</div>
<button class="button primary">Simpan konfigurasi contoh</button>
</form>
@endsection
