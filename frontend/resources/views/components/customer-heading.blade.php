@props(['pageKey', 'title', 'kicker' => 'RUANG PELANGGAN', 'description' => ''])
<div class="cx-heading">
    <div>
        <span class="eyebrow">{{ $kicker }}</span>
        <x-page-title :page-key="$pageKey" :title="$title" />
        @if($description)<p>{{ $description }}</p>@endif
    </div>
    @if($slot->isNotEmpty())<div class="cx-heading-actions">{{ $slot }}</div>@endif
</div>
