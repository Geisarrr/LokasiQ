@extends('layouts.app')
@section('content')
<div class="auth-backdrop" aria-hidden="true">
</div>
<header class="auth-top">
<a href="{{ route('home') }}">
<x-icon name="arrow-left" /> KEMBALI</a>
<span>LOKASIQ / AKSES AKUN</span>
<x-icon name="coffee" />
</header>
<div class="auth-stage">
<section class="auth-card">
<x-page-title :page-key="$pageKey" :title="$title" />
<p>Mulai dengan akun pelanggan untuk menyusun rencana lokasi.</p>
@if(session('status'))<div class="notice info" style="margin-top:18px" role="status">{{ session('status') }}</div>@endif
<form data-auth-form novalidate method="post" action="{{ route('register.store') }}">
@csrf
<div class="field">
<label for="name">Nama lengkap</label>
<input id="name" name="name" autocomplete="name" required maxlength="80" value="{{ old('name') }}" @if($errors->has('name')) aria-invalid="true" @endif placeholder="Nama Anda">
<span class="field-error" data-error-for="name">@error('name'){{ $message }}@enderror</span>
</div>
<div class="field">
<label for="email">Alamat email</label>
<input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}" @if($errors->has('email')) aria-invalid="true" @endif placeholder="nama@email.com">
<span class="field-error" data-error-for="email">@error('email'){{ $message }}@enderror</span>
</div>
<div class="field">
<label for="password">Kata sandi</label>
<div class="password-wrap">
<input id="password" name="password" type="password" autocomplete="new-password" required minlength="8" @if($errors->has('password')) aria-invalid="true" @endif placeholder="Minimal 8 karakter">
<button class="password-toggle" type="button" data-password-toggle="password" aria-label="Tampilkan kata sandi">
<x-icon name="eye" />
</button>
</div>
<span class="field-error" data-error-for="password">@error('password'){{ $message }}@enderror</span>
</div>
<div class="field">
<label for="password_confirmation">Konfirmasi kata sandi</label>
<div class="password-wrap">
<input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required minlength="8" placeholder="Ulangi kata sandi">
<button class="password-toggle" type="button" data-password-toggle="password_confirmation" aria-label="Tampilkan konfirmasi kata sandi">
<x-icon name="eye" />
</button>
</div>
<span class="field-error" data-error-for="password_confirmation"></span>
</div>
<label class="check">
<input name="terms" type="checkbox" value="1" required @checked(old('terms'))>
<span>Saya memahami <a class="text-link" href="{{ route('terms') }}">ketentuan layanan</a> dan <a class="text-link" href="{{ route('privacy') }}">privasi</a>.</span>
</label>
<span class="field-error" data-error-for="terms">@error('terms'){{ $message }}@enderror</span>
<div class="notice info" data-form-status role="status" hidden>
</div>
<button class="button primary block" type="submit">Buat akun pelanggan<x-icon name="arrow-right" />
</button>
</form>
<p class="auth-extra">Sudah memiliki akun? <a class="text-link" href="{{ route('login') }}">Masuk</a>
</p>@if($previewEnabled)<div class="auth-demo">
<p>Untuk review UI, buka akun contoh:</p>
<a href="{{ route('customer.home') }}">Pelanggan</a>
<a href="{{ route('partner.home') }}">Mitra</a>
<a href="{{ route('admin.home') }}">Admin</a>
</div>@endif</section>
<aside class="auth-quote">
<span class="eyebrow" style="color:#dfd7cb">DARI RENCANA KE PILIHAN</span>
<img src="{{ asset('assets/images/hero-a.png') }}" alt="Espresso your">
<img src="{{ asset('assets/images/hero-b.png') }}" alt="Coffee shop">
<img src="{{ asset('assets/images/hero-c.png') }}" alt="Success">
<p>Riset lokasi untuk kedai pertama Anda. Mulai dengan kebutuhan yang jelas, lanjutkan dengan pertimbangan yang terarah.</p>
</aside>
</div>
<footer class="auth-legal">
<span>© 2026 LokasiQ</span>
<div class="actions">
<a href="{{ route('privacy') }}">Privasi</a>
<a href="{{ route('terms') }}">Ketentuan layanan</a>
</div>
</footer>
@endsection
