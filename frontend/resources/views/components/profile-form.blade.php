@props(['person','role'])
<div class="split">
<form class="panel stack" data-profile>
<div class="panel-head">
<h2>Informasi akun</h2>
<span class="avatar">{{ $role==='partner'?'RP':($role==='admin'?'DP':'NA') }}</span>
</div>
<div class="field">
<label for="profile-name">Nama lengkap</label>
<input id="profile-name" name="name" required value="{{ $person }}" maxlength="80">
</div>
<div class="field">
<label for="profile-email">Email</label>
<input id="profile-email" name="email" type="email" required value="{{ $role }}@lokasiq.test">
</div>
<div class="field">
<label for="profile-role">Role akun</label>
<input id="profile-role" value="{{ $role==='partner'?'Mitra analis':($role==='admin'?'Admin pemilik':'Pelanggan') }}" readonly>
<small>Role tidak dapat diubah melalui profil.</small>
</div>@if($role==='partner')<div class="field">
<label for="availability">Tawaran baru</label>
<select id="availability" name="availability">
<option>Tersedia</option>
<option>Tidak tersedia sementara</option>
</select>
<small>Perubahan tidak menghapus tanggung jawab pada penugasan aktif.</small>
</div>
<div class="field">
<label for="competency">Kompetensi</label>
<select id="competency" name="competency">
<option>Dine-in dan takeaway</option>Dine-in</option>
<option>Takeaway</option>
</select>
</div>@endif<button class="button primary" type="submit">Simpan perubahan <x-icon name="check" />
</button>
</form>
<aside class="stack">
<div class="panel">
<h3>Keamanan akun</h3>
<p class="small muted" style="margin:12px 0 18px">Pengaturan keamanan akan dihubungkan ke autentikasi Laravel.</p>
<button class="button" data-change-password>Ubah kata sandi <x-icon name="lock-keyhole" />
</button>
</div>
<div class="panel glass">
<h3>Tampilan yang nyaman</h3>
<p class="small muted" style="margin:12px 0 18px">Tema tersimpan di perangkat ini dan tidak menghapus draf Anda.</p>
<button class="button" data-theme-toggle>Ganti tema <x-icon name="sun-moon" />
</button>
</div>
</aside>
</div>
