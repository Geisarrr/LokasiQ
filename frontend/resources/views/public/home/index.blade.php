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
   <section class="r-portal" id="r-home" data-portal data-word="LokasiQ" data-letter="6" data-length="3.2" data-ground="#f7f4ef" data-ink="#231815" data-accent="#a67c52" data-weight="600" aria-label="LokasiQ — Riset lokasi untuk kedai kopi">
    <div class="r-portal-stage">
     <img class="r-portal-photo" data-portal-photo src="/assets/images/cafe.jpg" alt="Interior kafe dengan pencahayaan alami, furnitur kayu hangat, dan tanaman hijau" decoding="sync">
     <div class="r-portal-greeter" data-portal-greeter data-greeting="idle" aria-hidden="true">
      <div class="r-greeter-scene">
       <div class="r-greeter-bubble r-glass">
        <p class="r-greeter-title">Hai! Cari lokasi untuk usaha kamu?</p>
        <p class="r-greeter-sub">Yuk, temukan area &amp; kandidat ruko terbaik di Jabodetabek sebelum Anda survei.</p>
       </div>
       <div class="r-greeter-figure">
        <svg class="r-barista-svg" viewBox="0 0 440 500" preserveAspectRatio="xMidYMax meet" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi barista tersenyum dan melambai">
         <path d="M 262 276 Q 290 288 314 282" stroke="#DFD7CB" stroke-width="44" stroke-linecap="round" />
         <path d="M 262 276 Q 290 288 314 282" stroke="#F7F4EF" stroke-width="39" stroke-linecap="round" />
         <g class="r-barista-arm">
          <path d="M 314 282 Q 332 238 342 192" stroke="#DFD7CB" stroke-width="40" stroke-linecap="round" />
          <path d="M 314 282 Q 332 238 342 192" stroke="#F7F4EF" stroke-width="35" stroke-linecap="round" />
          <path d="M 326 196 L 356 188" stroke="#DFD7CB" stroke-width="3.5" stroke-linecap="round" />
          <path d="M 332 184 C 324 176 320 165 324 157 C 327 151 333 153 336 160 L 338 134 C 338 126 347 126 347 134 L 348 154 L 352 126 C 353 118 362 119 361 127 L 359 154 L 365 132 C 367 125 376 128 373 136 L 368 158 L 376 144 C 380 138 388 142 384 150 L 373 176 C 368 188 357 195 344 193 C 338 192 334 189 332 184 Z" fill="#F1C9A8" stroke="#D5A17B" stroke-width="2.2" stroke-linejoin="round" />
          <path class="r-barista-wave-line" d="M 386 124 C 396 132 400 144 398 156" stroke="#F7F4EF" stroke-width="3.6" stroke-linecap="round" />
          <path class="r-barista-wave-line" d="M 398 116 C 410 126 415 142 412 158" stroke="#F7F4EF" stroke-width="2.8" stroke-linecap="round" opacity="0.7" />
         </g>
         <path d="M 78 500 C 80 356 96 276 136 250 C 152 240 172 236 195 236 C 246 236 280 258 282 308 L 288 500 Z" fill="#F7F4EF" stroke="#DFD7CB" stroke-width="2.5" />
         <path d="M 118 338 L 112 500" stroke="#DFD7CB" stroke-width="2.2" stroke-linecap="round" />
         <path d="M 164 242 Q 195 266 226 242" stroke="#DFD7CB" stroke-width="3" stroke-linecap="round" />
         <path d="M 148 244 L 154 320" stroke="#593B27" stroke-width="14" stroke-linecap="round" />
         <path d="M 242 244 L 236 320" stroke="#593B27" stroke-width="14" stroke-linecap="round" />
         <path d="M 142 298 L 248 298 L 266 500 L 124 500 Z" fill="#8E6440" />
         <path d="M 143 302 L 247 302" stroke="#A67C52" stroke-width="2.5" />
         <path d="M 156 376 L 234 376 L 234 432 C 234 441 227 448 218 448 L 172 448 C 163 448 156 441 156 432 Z" fill="#765031" />
         <path d="M 195 376 L 195 448" stroke="#593B27" stroke-width="2" opacity="0.45" />
         <rect x="174" y="200" width="42" height="54" rx="20" fill="#E4B794" />
         <ellipse cx="195" cy="216" rx="22" ry="9" fill="#D5A17B" />
         <g class="r-barista-head">
          <path d="M 122 146 C 118 78 148 44 195 44 C 242 44 272 78 268 146 C 266 168 258 184 250 192 L 140 192 C 132 184 124 168 122 146 Z" fill="#2A1C16" />
          <ellipse cx="131" cy="148" rx="11" ry="16" fill="#E8BC9A" />
          <ellipse cx="259" cy="148" rx="11" ry="16" fill="#E8BC9A" />
          <path d="M 134 136 C 134 86 158 64 195 64 C 232 64 256 86 256 136 C 256 186 228 216 195 216 C 162 216 134 186 134 136 Z" fill="#F1C9A8" />
          <path d="M 130 132 C 132 76 162 52 202 52 C 238 52 260 76 260 124 C 242 98 218 88 188 92 C 160 96 144 112 130 132 Z" fill="#2A1C16" />
          <path d="M 164 68 C 190 61 218 65 240 80" stroke="#4A3528" stroke-width="5" stroke-linecap="round" />
          <ellipse cx="158" cy="162" rx="13" ry="7" fill="#E28F7A" opacity="0.34" />
          <ellipse cx="232" cy="162" rx="13" ry="7" fill="#E28F7A" opacity="0.34" />
          <path d="M 156 122 Q 168 114 180 122" stroke="#2A1C16" stroke-width="4.2" stroke-linecap="round" />
          <path d="M 210 122 Q 222 114 234 122" stroke="#2A1C16" stroke-width="4.2" stroke-linecap="round" />
          <g class="r-barista-eyes">
           <ellipse cx="168" cy="141" rx="6" ry="7.4" fill="#231815" />
           <ellipse cx="222" cy="141" rx="6" ry="7.4" fill="#231815" />
          </g>
          <path d="M 195 144 Q 200 156 191 161" stroke="#CE9B76" stroke-width="3.6" stroke-linecap="round" />
          <g class="r-barista-smile">
           <path d="M 171 172 Q 195 198 219 172 Q 195 178 171 172 Z" fill="#8C3D2E" />
           <path d="M 177 174.5 Q 195 179.5 213 174.5 L 210.5 180 Q 195 183.5 179.5 180 Z" fill="#FFFFFF" />
           <path d="M 170 172 Q 195 197 220 172" stroke="#2A1C16" stroke-width="3.2" stroke-linecap="round" />
          </g>
         </g>
        </svg>
       </div>
      </div>
     </div>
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
