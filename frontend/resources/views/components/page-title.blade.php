@props(['pageKey', 'title'])
<h1 class="page-title">
<span class="sr-only">{{ $title }}</span>
<img src="{{ asset('assets/headings/'.str_replace('.', '-', $pageKey).'.png') }}" alt="" aria-hidden="true">
</h1>
