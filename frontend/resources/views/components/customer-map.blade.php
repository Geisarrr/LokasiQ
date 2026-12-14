@props(['compact' => false, 'locked' => false])
<div @class(['cx-map', 'cx-map-compact' => $compact, 'cx-map-locked' => $locked])>
    <div class="cx-map-toolbar inverse"><span>ILUSTRASI KORIDOR · BUKAN DATA SENSOR</span><span><x-icon name="map" /> JABODETABEK</span></div>
    <div class="cx-map-drawing" aria-label="Ilustrasi hubungan koridor, bukan peta berskala">
        <svg viewBox="0 0 1000 470" preserveAspectRatio="none" aria-hidden="true"><defs><radialGradient id="zone"><stop stop-color="#a67c52" stop-opacity=".55"/><stop offset="1" stop-color="#a67c52" stop-opacity="0"/></radialGradient></defs><path fill="#e8ded0" d="M0 0h1000v470H0z"/><path fill="#d6c5af" opacity=".5" d="M22 40h290v150H22zm350-20h280v180H372zm330 20h270v180H702zM50 260h270v170H50zm345-30h270v230H395zm310 40h250v160H705z"/><ellipse cx="470" cy="225" rx="190" ry="160" fill="url(#zone)"/><ellipse cx="170" cy="340" rx="130" ry="120" fill="url(#zone)"/><g stroke="#fffdf8" stroke-width="10" fill="none"><path d="M-10 130Q240 175 530 130T1020 150M10 310Q250 280 590 315T1020 300M240 0Q300 220 210 470M800 0Q720 240 820 470"/></g><path d="M410-10Q425 240 520 500" fill="none" stroke="#aa8866" stroke-width="4" stroke-dasharray="9 7"/><g fill="none" stroke="#8a9c92" stroke-width="2" stroke-dasharray="4 4"><circle cx="460" cy="220" r="64"/><circle cx="690" cy="135" r="50"/></g></svg>
        <span class="cx-map-pin pin-tebet"><x-icon name="map-pin" /> Tebet Raya</span>
        <span class="cx-map-pin pin-bintaro">Bintaro Sektor 7</span>
        <span class="cx-map-pin pin-margonda">Margonda</span>
        @unless($compact)<div class="cx-map-popover glass"><span class="eyebrow">KORIDOR CONTOH</span><h3>Tebet & sekitarnya</h3><p>Transit · lingkungan komersial</p><small>Zona dan posisi bersifat ilustratif.</small></div>@endunless
        <span class="cx-map-key">● Koridor contoh &nbsp; ◌ Konteks sekitar &nbsp; ┄ Jalur ilustratif</span>
    </div>
    @if($locked)<div class="cx-map-lock"><div class="panel glass"><x-icon name="lock-keyhole" /><h2>Buka rekomendasi koridor untuk rencana kedai Anda.</h2><p>Rekomendasi pesanan tersedia setelah brief dan pembayaran terverifikasi. Data lokasi lengkap belum tersedia pada draf ini.</p><a class="button primary" href="{{ route('customer.checkout', ['order' => 104]) }}">Tinjau rencana & pembayaran <x-icon name="arrow-right" /></a><small>Checkout tetap diblokir sampai harga resmi ditetapkan.</small></div></div>@endif
</div>
