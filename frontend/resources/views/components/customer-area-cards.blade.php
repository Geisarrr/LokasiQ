@props(['areas', 'selectable' => false])
<div class="cx-corridors">
@foreach($areas as $area)
<article @class(['panel', 'glass', 'cx-corridor', 'area-card' => $selectable])>
    <div class="cx-corridor-top"><span class="eyebrow">KORIDOR {{ sprintf('%02d', $loop->iteration) }}</span><x-icon name="map-pin" /></div>
    <h3>{{ $area['name'] }}</h3><p>{{ $area['city'] }}</p>
    <div class="cx-inset"><span class="caption">KARAKTER AREA</span><strong>{{ $area['context'] }}</strong><p>{{ $area['description'] }}</p></div>
    <small>{{ $area['source'] }}</small>
    @if($selectable)<label class="check cx-area-choice"><input type="checkbox" data-area-check value="{{ $area['id'] }}" data-label="{{ $area['name'] }}"><span>Pilih area ini</span></label>
    @else<a class="text-link" href="{{ route('customer.map', ['area' => $area['id']]) }}">Eksplorasi area <x-icon name="arrow-up-right" /></a>@endif
</article>
@endforeach
</div>
