@props(['name' => 'arrow-right'])
<img src="{{ asset('assets/icons/'.$name.'.svg') }}" alt="" aria-hidden="true" {{ $attributes->class(['icon']) }} width="20" height="20">
