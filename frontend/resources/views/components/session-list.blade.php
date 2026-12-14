@props(['sessions','role'])
<div class="stack">@foreach($sessions as $session)<article class="panel session-card">
<div class="calendar-tile">
<strong>{{ substr($session['date'],0,2) }}</strong>
<span>OKTOBER</span>
</div>
<div class="session-content">
<div class="panel-head">
<h3>{{ $session['name'] }}</h3>
<x-badge :tone="$session['tone']">{{ $session['status'] }}</x-badge>
</div>
<p>{{ $session['date'] }} · {{ $session['time'] }}</p>
<p>{{ $session['partner'] }} · 30 menit · #LKQ-2026-{{ $session['order'] }}</p>
<div class="actions">@if($role==='customer')<a class="button" href="{{ route('customer.consultation',['order'=>$session['order']]) }}">Detail konsultasi <x-icon name="arrow-right" />
</a>@else<button class="button" data-schedule="Koordinasikan sesi {{ $session['name'] }}">{{ $role==='admin'?'Koordinasikan jadwal':'Konfirmasi ketersediaan' }} <x-icon name="calendar-days" />
</button>@endif</div>
</div>
</article>@endforeach<div class="notice info" data-schedule-result hidden>
</div>
</div>
