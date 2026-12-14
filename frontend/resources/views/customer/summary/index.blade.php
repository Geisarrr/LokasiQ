@extends('layouts.app')
@section('hide-page-heading', 'true')
@section('content')
<x-customer-context :order="$order" current="Notulensi & hasil konsultasi" />
@if($order['id']!==103)<div class="empty-state">
<h1>Ringkasan belum tersedia</h1>
<p>Ringkasan mengikuti sesi pada pesanan terkait.</p>
<a class="button" href="{{ route('customer.order',['order'=>$order['id']]) }}">Kembali ke pesanan</a>
</div>
@else
<x-customer-heading :page-key="$pageKey" :title="$title" kicker="CONTOH FORMAT NOTULENSI & PANDUAN TAKTIS LAPANGAN" description="Struktur ringkasan untuk mencatat pembahasan, pertimbangan kandidat, dan langkah survei setelah konsultasi.">
<button class="button" data-print>
<x-icon name="download" /> Cetak contoh notulensi</button>
</x-customer-heading>
<div class="notice info">Contoh format, bukan hasil sesi yang telah berlangsung. Jadwal fixture masih 27 Oktober 2026. Isi di bawah tidak menyatakan keputusan, verifikasi lapangan, atau nasihat aktual.</div>
<section class="cx-dark cx-section">
<div class="cx-two">
<div>
<div class="cx-consultant">
<span class="avatar">RP</span>
<div>
<h3>{{ $order['partner'] }}</h3>
<p style="color:#dfd7cb">Mitra analis · #LKQ-2026-103</p>
</div>
</div>
<div class="cx-inset" style="background:rgb(0 0 0 / .15)">
<span class="eyebrow">CONTOH AREA CATATAN KEPUTUSAN</span>
<h2>{{ $properties[0]['name'] }} sebagai kandidat untuk ditinjau.</h2>
<p class="small">Kesimpulan final memerlukan diskusi, bukti terbaru, serta pemeriksaan fisik dan kontrak.</p>
</div>
</div>
<div>
<span class="eyebrow">ULASAN TERHADAP FORMAT DEMO</span>
<div class="cx-rating" aria-label="Nilai tampilan ringkasan">@for($i=1;$i<=5;$i++)<button type="button" data-summary-rating="{{ $i }}" aria-label="{{ $i }} dari 5 bintang" aria-pressed="false">{{ $i }} ★</button>@endfor</div>
<p class="small" data-rating-result>Penilaian lokal untuk pratinjau antarmuka.</p>
<div class="cx-inset cx-spacer" style="background:rgb(0 0 0 / .15)">
<h3>Rekaman & transkrip</h3>
<p class="small">Belum tersedia pada demo. Tidak ada rekaman atau transkrip AI yang dibuat.</p>
</div>
</div>
</div>
</section>
<section class="cx-section">
<div class="cx-section-head">
<div>
<span class="eyebrow">PERTIMBANGAN TAKTIS</span>
<h2>3 pilar pembahasan konsultasi</h2>
</div>
</div>
<div class="cx-steps">@foreach([['settings','Utilitas & kesiapan fisik','Catat daya listrik, sumber air, jalur pembuangan, dan kapasitas peralatan.','Konfirmasi ulang melalui survei dan bukti teknis.'],['layers','Tradeoff antar kandidat','Bandingkan skor, biaya sewa, akses, dan lingkungan sesuai kriteria brief.','Skor kesesuaian bukan prediksi keberhasilan.'],['messages-square','Persiapan negosiasi sewa','Susun pertanyaan tentang renovasi, biaya tambahan, persetujuan penggunaan, dan ketentuan kontrak.','Kesepakatan dilakukan langsung dengan pihak terkait.']] as [$icon,$label,$text,$note])<article class="panel glass">
<span class="cx-feature-icon">
<x-icon :name="$icon" />
</span>
<h3>{{ $label }}</h3>
<p>{{ $text }}</p>
<div class="cx-inset">
<p>{{ $note }}</p>
</div>
</article>@endforeach</div>
</section>
<div class="cx-two cx-section">
<section class="panel">
<span class="eyebrow">PROTOKOL VERIFIKASI LAPANGAN</span>
<h2 class="cx-spacer">Checklist survei mandiri sebelum tanda tangan</h2>
<p class="cx-prose cx-spacer">Tandai setelah Anda melakukan pemeriksaan. Centang demo tersimpan lokal dan bukan bukti verifikasi layanan.</p>
<progress class="cx-summary-progress" value="0" max="5" data-checklist-progress>
</progress>
<p class="caption" data-checklist-count>0 dari 5 selesai</p>
<div class="cx-review-checklist" data-survey-checklist>@foreach([['Periksa meteran, listrik, dan sumber air','Cocokkan kapasitas dengan beban peralatan Anda.'],['Periksa debit, saluran, dan kondisi bangunan','Dokumentasikan temuan yang perlu ditindaklanjuti.'],['Konfirmasi akses pelanggan & bongkar muat','Tinjau pada jam operasional yang relevan.'],['Periksa peruntukan dan persetujuan pemilik','Tinjau bukti dan penggunaan ruang yang diizinkan.'],['Tinjau syarat sewa sebelum bersepakat','Catat biaya tambahan, renovasi, dan ketentuan kontrak.']] as [$label,$text])<label>
<input type="checkbox" value="{{ $loop->index }}">
<span>
<strong>{{ $loop->iteration }}. {{ $label }}</strong>
<small>{{ $text }}</small>
</span>
</label>@endforeach</div>
</section>
<aside class="cx-stack">
<article class="panel glass">
<div class="cx-photo">
<img src="{{ asset('assets/images/cafe.jpg') }}" alt="Referensi suasana kafe, bukan foto kandidat">
<span>Foto inspirasi · bukan listing aktual</span>
</div>
<h2 class="cx-spacer">{{ $properties[0]['name'] }}</h2>
<div class="cx-mini-metrics">
<div>
<small>SEWA / TAHUN</small>
<strong>Rp{{ number_format($properties[0]['rent'],0,',','.') }}</strong>
</div>
<div>
<small>DAYA LISTRIK</small>
<strong>{{ $properties[0]['power'] }}</strong>
</div>
</div>
<x-customer-map compact />
<a class="button cx-spacer" href="{{ route('customer.property',['order'=>103]) }}">Lihat panduan kandidat</a>
</article>
<article class="panel">
<h3>Catatan faktual & perubahan</h3>
<p class="cx-prose cx-spacer">Gunakan saluran klarifikasi jika menemukan perbedaan bukti. Koreksi fakta dipisahkan dari perubahan kebutuhan.</p>
<a class="text-link cx-spacer" style="display:block" href="{{ route('customer.messages',['order'=>103]) }}">Buka saluran pesanan <x-icon name="arrow-right" />
</a>
</article>
</aside>
</div>
<section class="cx-dark cx-cta cx-section">
<div>
<span class="eyebrow">DUKUNGAN SETELAH LAPORAN</span>
<h2>Periksa ketersediaan sebelum melangkah lebih jauh.</h2>
<p>Hak pengganti mengikuti jendela 7 hari kalender sejak laporan pertama, jumlah kandidat yang masih tersedia, dan kuota pesanan.</p>
</div>
<div class="actions">
<a class="button primary" href="{{ route('customer.replacement',['order'=>103]) }}">Tinjau hak pencarian pengganti</a>
<a class="button primary" href="{{ route('customer.order',['order'=>103]) }}">Kembali ke pesanan</a>
</div>
</section>
@endif
@endsection
