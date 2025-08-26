@props(['variant' => 'default'])

@php
    $logoFiles = [
        'default' => 'images/logo.png',
        'horizontal' => 'images/logo-horizontal.png', 
        'icon' => 'images/logo-icon.png',
        'white' => 'images/logo-white.png'
    ];
    
    $logoSrc = $logoFiles[$variant] ?? $logoFiles['default'];
@endphp

<img src="{{ asset($logoSrc) }}" 
     alt="{{ config('app.name') }}" 
     loading="lazy" 
     {{ $attributes->merge(['class' => 'object-contain']) }}>
