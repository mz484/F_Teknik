@props(['variant' => 'accent'])

@php
    $variants = [
        'accent' => 'bg-accent-soft text-on-accent-soft',
        'success' => 'bg-success-soft text-on-success-soft',
        'warning' => 'bg-warning-soft text-on-warning-soft',
        'neutral' => 'bg-light-surface-container text-light-primary',
        'error' => 'bg-light-error-container text-light-on-error-container',
    ];
@endphp

<span {{ $attributes->class(['inline-flex items-center rounded-full px-2.5 py-0.5 font-label text-label-sm', $variants[$variant] ?? $variants['accent']]) }}>
    {{ $slot }}
</span>
