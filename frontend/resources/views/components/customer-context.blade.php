@props(['order', 'current'])
<div class="cx-context no-print">
    <nav aria-label="Jejak halaman">
        <a href="{{ route('customer.home') }}">Beranda</a><span>/</span>
        <a href="{{ route('customer.orders') }}">Pesanan saya</a><span>/</span>
        <a href="{{ route('customer.order', ['order' => $order['id']]) }}">#LKQ-2026-{{ $order['id'] }}</a><span>/</span>
        <strong>{{ $current }}</strong>
    </nav>
    <x-badge :tone="$order['tone']">{{ $order['name'] }} · {{ $order['status'] }}</x-badge>
</div>
