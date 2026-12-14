<div class="cx-benefits">
    @foreach([['scan-search','Konteks yang terbuka','Sumber dan batas data dijelaskan.'],['shield-check','Kriteria tetap menjadi acuan','Bandingkan bukti, bukan janji hasil.'],['building-2','Kesiapan operasional','Tinjau listrik, air, akses, dan peruntukan.'],['messages-square','Diskusi 30 menit','Bahas tradeoff bersama mitra analis.']] as [$icon,$label,$text])
    <div><x-icon :name="$icon" /><div><strong>{{ $label }}</strong><p>{{ $text }}</p></div></div>
    @endforeach
</div>
