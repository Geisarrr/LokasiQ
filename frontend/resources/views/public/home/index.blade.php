@extends('layouts.app')
@section('content')
<div id="lq-roundor" aria-label="Landing LokasiQ">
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
   <section class="r-portal" id="r-home" data-portal data-word="LokasiQ" data-letter="6" data-length="2.5" data-ground="#f7f4ef" data-ink="#231815" data-accent="#a67c52" data-weight="600" aria-label="LokasiQ — Riset lokasi untuk kedai kopi">
    <div class="r-portal-stage">
     <img class="r-portal-photo" data-portal-photo src="/assets/images/cafe.jpg" alt="Interior kafe dengan pencahayaan alami, furnitur kayu hangat, dan tanaman hijau" decoding="sync">
     <canvas class="r-portal-canvas" data-portal-canvas aria-hidden="true"></canvas>
     <h1 class="r-sr">LokasiQ — Langkah pertama kedai Anda, dimulai dari lokasi yang tepat.</h1>
     <p class="r-portal-hint" data-portal-hint aria-hidden="true">Scroll</p>
     <div class="r-portal-outro" data-portal-outro data-arrived="false">
      <div class="r-portal-outro-inner">
       <span class="r-portal-overline">RISET LOKASI COFFEE SHOP · JABODETABEK</span>
       <h2>Langkah pertama kedai Anda,<br>dimulai dari lokasi yang tepat.</h2>
       <p>Kenali area, bandingkan kandidat properti terverifikasi, dan diskusikan pilihan lokasi sebelum Anda survei.</p>
       <div class="r-portal-actions">
        <button class="r-portal-cta cursor-interaction" data-go="/daftar" type="button">Mulai riset<x-icon name="arrow-right" /></button>
        <a class="r-portal-secondary cursor-interaction" href="#r-services">Lihat layanan</a>
       </div>
      </div>
     </div>
    </div>
   </section>
   <div class="r-content-shell">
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
<img src="/assets/images/cafe.jpg" alt="Interior kafe sebagai inspirasi suasana ruang" loading="lazy">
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
  <span class="r-sr" data-live aria-live="polite">
</span>
 </div>
</div>

@endsection
