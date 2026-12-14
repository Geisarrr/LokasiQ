<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Jelajahi frontend — LokasiQ</title>
<link rel="stylesheet" href="/assets/css/app.css">
</head>
<body data-role="public" data-page="demo">
<main class="demo-stage">
<a class="brand" href="/">Lokasi<span>Q</span>
</a>
<h1>Jelajahi setiap sudut LokasiQ.</h1>
<p>Pratinjau lokal dengan data contoh. Pilihan di bawah adalah alat review; tidak membuat sesi atau hak akses produksi.</p>
<div class="grid-3">@foreach([['customer','Pelanggan','Susun kebutuhan, pilih area, baca laporan, dan koordinasikan konsultasi.','coffee'],['partner','Mitra','Tinjau tawaran, kelola penugasan, metode analisis, dan laporan.','scan-search'],['admin','Admin','Pantau pesanan, katalog, mitra, konsultasi, serta permintaan layanan.','layout-dashboard']] as [$key,$label,$description,$icon])<article class="panel glass demo-role">
<x-icon :name="$icon" />
<h2>{{ $label }}</h2>
<p class="small muted">{{ $description }}</p>
<a class="button primary" href="{{ route($key.'.home') }}">Buka {{ $label }} <x-icon name="arrow-right" />
</a>
</article>@endforeach</div>
<div class="notice info" style="margin-top:28px">Harga resmi belum ditetapkan. Pembayaran, email, autentikasi, dan penerbitan produksi belum terhubung.</div>
<div class="actions" style="margin-top:24px">
<a class="button" href="/">Kembali ke landing</a>
<button class="button subtle" data-reset-preview>Reset data contoh browser</button>
</div>
</main>
<script type="module">import{reset}from'/assets/js/shared/store.js';document.querySelector('[data-reset-preview]').addEventListener('click',()=>{if(confirm('Reset draf dan perubahan contoh yang tersimpan di browser ini?')){reset();location.reload();}});</script>
</body>
</html>