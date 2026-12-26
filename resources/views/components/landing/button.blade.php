@props([
    'href' => '#',
    'variant' => 'primary',
    'size' => 'md',
])

@php
    $variantClass = match ($variant) {
        'dark' => 'btn-editorial-dark',
        'outline' => 'btn-editorial-outline',
        default => 'btn-editorial-primary',
    };
    $sizeClass = match ($size) {
        'sm' => 'btn-sm px-3 py-2',
        'lg' => 'px-4 py-2',
        default => 'px-3 py-2',
    };
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => "btn {$variantClass} {$sizeClass}"]) }}>
    {{ $slot }}
</a>
