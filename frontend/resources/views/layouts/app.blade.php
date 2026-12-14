<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
 <meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
 <title>{{ $title }} — LokasiQ</title>
<meta name="description" content="Riset lokasi coffee shop, perbandingan properti, dan konsultasi yang terarah.">
<meta name="robots" content="noindex,nofollow">
 <link rel="icon" href="{{ asset('assets/icons/map-pin.svg') }}">
<link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
 @if($pageKey === 'home')<link rel="stylesheet" href="{{ asset('assets/css/public/home/index.css') }}">@endif
 @if($role === 'customer')<link rel="stylesheet" href="{{ asset('assets/css/customer/site.css') }}">@endif
 <link rel="stylesheet" href="{{ asset('assets/css/shared/motion.css') }}">
 @if(in_array($pageKey, ['home', 'customer.home']) || in_array($role, ['customer', 'partner']))<link rel="stylesheet" href="{{ asset('assets/css/shared/landing.css') }}">@endif
 <script>try{if(!['home','login','register','forgot','reset'].includes(@json($pageKey)))document.documentElement.dataset.theme=localStorage.getItem('lq-theme')||'light'}catch{}</script>
</head>
<body data-role="{{ $role }}" data-page="{{ $pageKey }}" data-order="{{ $order['id'] }}" class="{{ $role === 'admin' ? 'admin-layout' : '' }} {{ $template === 'auth' ? 'auth-layout' : '' }}">
 <a class="skip-link" href="#main-content">Lewati ke konten</a>
 @if($previewEnabled)
 <aside class="preview-bar" aria-label="Pratinjau pengembangan">
<span>
<span class="preview-dot">
</span>Pratinjau frontend <span class="preview-extra">· Data contoh, bukan transaksi nyata</span>
</span>
<a href="{{ route('demo') }}">Jelajahi role <x-icon name="arrow-up-right" />
</a>
</aside>
 @endif
 @if($pageKey !== 'home' && $template !== 'auth')
  @if($role === 'admin')
   <aside class="sidebar" id="workspace-nav">
<a class="brand inverse" href="{{ route('admin.home') }}">
<x-icon name="map-pin" />Lokasi<span>Q</span>
</a>
<button class="icon-button sidebar-close" data-nav-close type="button" aria-label="Tutup navigasi"><x-icon name="x" /></button><span class="eyebrow sidebar-label">PORTAL OPERASIONAL</span>
<nav aria-label="Navigasi admin">@foreach($navigation as $item)<a href="{{ route($item['name']) }}" @class(['nav-item','active'=> $pageKey===$item['name'] || ($pageKey==='admin.order'&&$item['name']==='admin.orders')]) @if($pageKey===$item['name']) aria-current="page" @endif>
<x-icon :name="$item['icon']" />{{ $item['label'] }}</a>@endforeach</nav>
<div class="sidebar-person">
<span class="avatar">DP</span>
<div>
<strong>{{ $person }}</strong>
<small>Admin pemilik</small>
</div>
<a href="{{ route('home') }}" aria-label="Keluar dari pratinjau">
<x-icon name="log-out" />
</a>
</div>
</aside>
  @endif
  <header class="app-header glass {{ $role==='admin'?'admin-header':'' }} {{ in_array($role, ['customer', 'partner']) || $pageKey==='customer.home' ? 'lq-landing-header' : '' }}">
   @if($role!=='admin')<a class="brand {{ in_array($role, ['customer', 'partner']) || $pageKey==='customer.home' ? 'lq-landing-brand' : '' }}" href="{{ route($role === 'public' ? 'home' : $role.'.home') }}">
<x-icon name="map-pin" />Lokasi<span>Q</span>
</a>@endif
   <button class="icon-button mobile-menu {{ in_array($role, ['customer', 'partner']) || $pageKey==='customer.home' ? 'lq-landing-toggle' : '' }}" type="button" data-nav-toggle aria-controls="{{ $role==='admin'?'workspace-nav':'web-nav' }}" aria-expanded="false" aria-label="Buka navigasi">
<x-icon name="menu" />
</button>
   @if($role==='admin')<span class="breadcrumbs">Workspace <span>/</span> Admin</span>@else<nav id="web-nav" class="web-nav {{ in_array($role, ['customer', 'partner']) || $pageKey==='customer.home' ? 'lq-landing-menu' : '' }}" aria-label="Navigasi {{ $role }}">@foreach($navigation as $item)<a href="{{ route($item['name']) }}" @class(['nav-item','active'=>$pageKey===$item['name']]) @if($pageKey===$item['name']) aria-current="page" @endif>{{ $item['label'] }}</a>@endforeach</nav>@endif
   <div class="header-actions {{ in_array($role, ['customer', 'partner']) || $pageKey==='customer.home' ? 'lq-landing-actions' : '' }}">@if($role==='public')<a class="button subtle" href="{{ route('login') }}">Masuk</a>
<a class="button primary" href="{{ route('register') }}">Mulai riset <x-icon name="arrow-up-right" />
</a>@else<button class="icon-button" data-theme-toggle aria-label="Ganti tema">
<x-icon name="sun-moon" />
</button>
<button class="icon-button" data-action="notifications" aria-label="Notifikasi">
<x-icon name="bell" />
<span class="notification-dot">
</span>
</button>
<a class="avatar" href="{{ route($role.'.profile') }}" aria-label="Profil {{ $person }}">{{ $role==='admin'?'DP':($role==='partner'?'RP':'NA') }}</a>@endif</div>
  </header>
 @endif
 <main id="main-content" class="{{ $pageKey === 'home' ? 'landing-container' : ($template==='auth'?'auth-container':'workspace') }}">
  @if($role!=='public' && !View::hasSection('hide-page-heading'))<div class="page-heading">
<div>
<div class="eyebrow">{{ $role==='admin'?'OPERASIONAL':($role==='partner'?'PORTAL MITRA':'RENCANA KEDAI ANDA') }} <span class="eyebrow-line">
</span> LOKASIQ</div>
<x-page-title :page-key="$pageKey" :title="$title" />
<p class="page-description">@yield('description', 'Informasi yang jelas untuk langkah berikutnya.')</p>
</div>
<div class="heading-action">@yield('action')</div>
</div>@endif
  @yield('content')
 </main>
 @if($pageKey!=='home'&&$template!=='auth')<footer class="app-footer {{ $role==='partner'?'partner-footer':'' }}">
<div>
<a class="brand" href="{{ route('home') }}">Lokasi<span>Q</span>
</a>
<p>Riset lokasi. Keputusan terarah.</p>
</div>
<div class="footer-links">
<a href="{{ route('terms') }}">Ketentuan layanan</a>
<a href="{{ route('privacy') }}">Privasi</a>@if($previewEnabled)<a href="{{ route('demo') }}">Pratinjau role</a>@endif</div>
<small>© 2026 LokasiQ · Data contoh</small>
</footer>@endif
 <dialog class="action-dialog glass" id="action-dialog" aria-labelledby="dialog-title">
<form method="dialog">
<button class="icon-button dialog-close" aria-label="Tutup dialog">
<x-icon name="x" />
</button>
</form>
<span class="eyebrow" id="dialog-kicker">LOKASIQ</span>
<h2 id="dialog-title">
</h2>
<p id="dialog-description">
</p>
<div id="dialog-fields">
</div>
<div class="dialog-actions">
<button class="button subtle" data-dialog-cancel type="button">Batal</button>
<button class="button primary" data-dialog-confirm type="button">Konfirmasi</button>
</div>
</dialog>
 <div class="toast" role="status" aria-live="polite" hidden>
<x-icon name="circle-check" />
<span>
</span>
</div>
 <script type="module" src="{{ asset('assets/js/app.js') }}">
</script>
 @if($pageKey==='home')<script type="module" src="{{ asset('assets/js/public/home/index.js') }}">
</script>@endif
</body>
</html>
