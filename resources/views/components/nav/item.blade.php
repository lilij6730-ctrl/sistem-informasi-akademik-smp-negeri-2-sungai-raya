@props([
    'route' => '#',
    'icon' => 'bi-circle',
    'label' => 'Menu',
    'pattern' => null,
])

@php
    $isActive = $pattern ? request()->routeIs(is_array($pattern) ? $pattern : [$pattern]) : false;
@endphp

<a href="{{ $route }}" class="nav-link d-flex align-items-center gap-2 {{ $isActive ? 'active fw-semibold' : '' }}"
    {{ $isActive ? 'aria-current=page' : '' }}>
    <i class="bi {{ $icon }}"></i>
    <span>{{ $label }}</span>
    {{ $slot }}
</a>
