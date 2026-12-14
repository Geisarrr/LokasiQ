@props(['tone' => 'neutral'])
<span {{ $attributes->class(['badge', 'badge-'.$tone]) }}>
<span aria-hidden="true">
</span>{{ $slot }}</span>
