@extends('layouts.app')
@section('content')
<div id="lq-roundor" aria-label="Landing LokasiQ dengan Roundor dan Liquid Glass">
 <div class="r-page">
  <header class="r-header lq-landing-header">
   <a class="r-logo lq-landing-brand" href="#r-home" aria-label="LokasiQ · kembali ke beranda">
<x-icon name="map-pin" />Lokasi<span>Q</span>
</a>
   <button class="icon-button lq-landing-toggle" type="button" data-landing-toggle aria-controls="landing-navigation" aria-expanded="false" aria-label="Buka navigasi"><x-icon name="menu" /></button>
   <nav id="landing-navigation" class="r-navigation r-glass lq-landing-menu" aria-label="Navigasi utama">
<span class="r-nav-pill" aria-hidden="true">
</span>
<a href="#r-home" class="cursor-interaction" aria-current="page">Beranda</a>
<a href="#r-services" class="cursor-interaction">Layanan</a>
<a href="#r-area" class="cursor-interaction">Katalog area</a>
<a href="#r-about" class="cursor-interaction">Tentang kami</a>
<a href="{{ route('login') }}" class="lq-mobile-login">Masuk ke akun</a>
</nav>
   <div class="r-header-actions lq-landing-actions"><a class="r-login-link" href="/masuk">Masuk</a>
<button class="r-primary r-start cursor-interaction" data-go="/daftar" type="button">Mulai riset<x-icon name="arrow-up-right" />
</button>
</div>
  </header>
  <div class="landing-main">
   <section class="r-hero" id="r-home">
    <div class="r-hero-copy">
<div class="r-overline">
<span>
</span>RISET LOKASI UNTUK KEDAI KOPI</div>
     <h1 aria-label="Espresso your coffee shop success.">
<span class="r-title-line"><img src="/assets/images/hero-a.png" alt="" aria-hidden="true"></span>
<span class="r-title-line"><img src="/assets/images/hero-b.png" alt="" aria-hidden="true"></span>
<span class="r-title-line"><img src="/assets/images/hero-c.png" alt="" aria-hidden="true"></span>
</h1>
     <p class="r-lead">Langkah pertama kedai Anda,<br>dimulai dari lokasi yang tepat.</p>
     <p class="r-body">Kenali area, bandingkan kandidat properti, dan diskusikan pilihan lokasi untuk rencana coffee shop Anda di Jabodetabek.</p>
     <div class="r-hero-note">
<span class="r-small-line">
</span>Data yang dipahami. Keputusan yang terarah.</div>
    </div>
    <div class="r-photo-scene" aria-label="Foto referensi interior kafe dengan panel kaca interaktif">
     <img class="r-main-photo" src="/assets/images/cafe.jpg" alt="Interior kafe dengan furnitur kayu, tanaman hijau, dan atap kaca" decoding="sync">
     <canvas class="r-optics" aria-hidden="true">
</canvas>
<div class="r-photo-shade" aria-hidden="true">
</div>
     <div class="r-photo-top">
<span class="r-photo-tag r-glass">
<x-icon name="coffee" />Ruang untuk bertumbuh</span>
<button class="r-motion r-glass cursor-interaction" data-motion type="button" aria-pressed="true" aria-label="Nonaktifkan respons gerak kaca">
<x-icon name="sparkles" />
</button>
</div>
     <div class="r-lens r-glass">
<div class="r-lens-overline">
<span class="r-status-dot">
</span>INSPIRASI RUANG</div>
<h2>Temukan ruang<br>untuk cerita Anda.</h2>
<div class="r-lens-bottom">
<span>
<x-icon name="leaf" />Hangat. Terbuka. Berkarakter.</span>
<button class="r-round-btn cursor-interaction" data-modal="photo" type="button" aria-label="Lihat inspirasi ruang">
<x-icon name="arrow-up-right" />
</button>
</div>
</div>
     <span class="r-photo-credit">Foto referensi dari Anda</span>
    </div>
    <form class="r-search r-glass" aria-label="Pratinjau pencarian lokasi">
<label>
<x-icon name="map-pin" />
<span>
<span class="r-field-label">TARGET WILAYAH</span>
<select name="area" aria-label="Target wilayah">
<option>Tebet & sekitarnya</option><option>Jakarta Selatan</option><option>Depok</option><option>Tangerang</option>
</select>
</span>
</label>
<span class="r-search-divider">
</span>
<label>
<x-icon name="store" />
<span>
<span class="r-field-label">KONSEP KEDAI</span>
<select name="concept" aria-label="Konsep kedai">
<option>Dine-in specialty</option><option>Coffee to go</option><option>Roastery & coffee shop</option>
</select>
</span>
</label>
<button class="r-primary cursor-interaction" type="submit">Cari lokasi<x-icon name="arrow-right" />
</button>
</form>
   </section>
   <div class="r-marquee">
<span>LOKASI YANG DIPAHAMI</span>
<x-icon name="asterisk" />
<span>RUANG UNTUK IDE ANDA</span>
<x-icon name="asterisk" />
<span>KEPUTUSAN YANG TERARAH</span>
</div>
   <section class="r-services" id="r-services">
<div class="r-section-head">
<div>
<span class="r-overline">DARI RENCANA KE PILIHAN</span>
<h2 aria-label="Tiga pilar riset lokasi">
<img class="r-heading-img" src="/assets/images/pillars.png" alt="" aria-hidden="true">
</h2>
</div>
<p>Riset yang membantu Anda memahami<br>pilihan, pertimbangan, dan langkah berikutnya.</p>
</div>
    <div class="r-service-grid">
<button class="r-service r-glass cursor-interaction" type="button" data-go="/paket#area">
<span class="r-service-icon">
<x-icon name="scan-search" />
</span>
<span class="r-service-kicker">PAHAMI KAWASANNYA</span>
<h3>Analisis area</h3>
<p>Kenali karakter kawasan dan bandingkan kandidat berdasarkan kebutuhan kedai Anda.</p>
<span class="r-service-foot">Lihat layanan<x-icon name="arrow-up-right" />
</span>
</button>
<button class="r-service r-glass cursor-interaction" type="button" data-go="/paket#properti">
<span class="r-service-icon">
<x-icon name="building-2" />
</span>
<span class="r-service-kicker">TINJAU PILIHANNYA</span>
<h3>Perbandingan properti</h3>
<p>Susun pertimbangan biaya sewa, informasi properti, dan bukti yang tersedia.</p>
<span class="r-service-foot">Lihat layanan<x-icon name="arrow-up-right" />
</span>
</button>
<button class="r-service r-service-dark cursor-interaction" type="button" data-go="/paket#konsultasi">
<span class="r-service-icon">
<x-icon name="messages-square" />
</span>
<span class="r-service-kicker">DISKUSIKAN LANGKAHNYA</span>
<h3>Konsultasi pilihan</h3>
<p>Bahas hasil riset, tanyakan pertimbangan, dan pahami tindakan berikutnya.</p>
<span class="r-service-foot">Lihat layanan<x-icon name="arrow-up-right" />
</span>
</button>
</div>
   </section>
   <section class="r-feature-wrap" id="r-area">
<div class="r-feature r-glass">
<div class="r-feature-photo">
<img data-same-photo alt="Interior kafe sebagai inspirasi suasana ruang" loading="lazy">
<span class="r-inspiration r-glass">Inspirasi ruang · Foto referensi</span>
</div>
<div class="r-feature-copy">
<span class="r-overline">RUANG & KARAKTER</span>
<h2 aria-label="Ruang untuk ide Anda.">
<img class="r-heading-img" src="/assets/images/space.png" alt="" aria-hidden="true">
</h2>
<p>Suasana yang terasa tepat adalah awal. Lengkapi dengan pertimbangan lokasi yang sesuai kebutuhan usaha Anda.</p>
<div class="r-feature-tags">
<span>
<x-icon name="sun" />Cahaya alami</span>
<span>
<x-icon name="armchair" />Area duduk terbuka</span>
<span>
<x-icon name="leaf" />Nuansa hangat</span>
</div>
<button class="r-primary cursor-interaction" data-go="/daftar" type="button">Mulai dari kebutuhan Anda<x-icon name="arrow-right" />
</button>
</div>
</div>
</section>
   <section class="r-about" id="r-about">
<div class="r-about-copy">
<span class="r-overline">RENCANA ANDA, TITIK MULAINYA</span>
<h2 aria-label="Sudah punya lokasi?">
<img class="r-heading-img" src="/assets/images/cta.png" alt="" aria-hidden="true">
</h2>
<p>Ceritakan area atau properti incaran Anda.<br>Mulai dengan brief kebutuhan yang jelas.</p>
</div>
<button class="r-cta-glass r-glass cursor-interaction" data-go="/daftar" type="button">Ceritakan rencana Anda<x-icon name="arrow-up-right" />
</button>
</section>
  </div>
  <footer class="r-footer">
<div>
<a class="r-logo" href="#r-home">
<x-icon name="map-pin" />Lokasi<span>Q</span>
</a>
<p>Riset lokasi. Keputusan terarah.</p>
</div>
<span>Pratinjau desain · Foto referensi</span>
<div class="r-footer-links">
<a href="#r-services">Layanan</a>
<a href="#r-area">Inspirasi ruang</a>
</div>
</footer>
  <div class="r-modal-layer" hidden>
<div class="r-scrim" data-close>
</div>
<section class="r-dialog r-glass" role="dialog" aria-modal="true" aria-labelledby="r-dialog-title">
<div class="r-dialog-top">
<span class="r-overline">LOKASIQ / PRATINJAU</span>
<button class="r-close cursor-interaction" data-close type="button" aria-label="Tutup dialog">
<x-icon name="x" />
</button>
</div>
<h2 id="r-dialog-title">Mulai dengan rencana Anda.</h2>
<p data-dialog-copy>Kenali kebutuhan kedai sebelum memilih lokasi.</p>
<div class="r-dialog-context">
<x-icon name="map-pin" />
<span data-context>Tebet & sekitarnya · Dine-in specialty</span>
</div>
<label class="r-dialog-label" for="r-plan">Catatan rencana</label>
<textarea id="r-plan" rows="3" placeholder="Contoh: kedai dengan area duduk dan cahaya alami…">
</textarea>
<p class="r-dialog-hint">Contoh interaksi desain. Isian tetap di pratinjau ini.</p>
<button class="r-primary cursor-interaction" data-close type="button">Kembali ke halaman<x-icon name="arrow-right" />
</button>
</section>
</div>
  <span class="r-sr" data-live aria-live="polite">
</span>
 </div>
</div>

@endsection
