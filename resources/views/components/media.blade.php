@props([
    'icon' => 'engineering',
    'label' => null,
    'tone' => 'primary',
    'ratio' => 'aspect-[16/10]',
    'image' => null,
    'alt' => null,
])

@php
    $tones = [
        'primary' => 'bg-gradient-to-br from-light-primary via-light-primary to-light-primary-container text-light-on-primary-container',
        'accent' => 'bg-gradient-to-br from-light-secondary to-light-secondary-container text-light-on-secondary',
        'surface' => 'bg-gradient-to-br from-light-surface-container to-light-surface-container-high text-light-primary',
        'success' => 'bg-gradient-to-br from-success to-[#0b5c2c] text-light-on-success',
    ];

    $imageUrl = null;
    if ($image) {
        $imageUrl = str_starts_with($image, 'http://') || str_starts_with($image, 'https://') || str_starts_with($image, '/')
            ? $image
            : \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($image);
    }
@endphp

<div {{ $attributes->class(['relative overflow-hidden', $ratio, $tones[$tone] ?? $tones['primary']]) }}>
    @if ($imageUrl)
        <img
            src="{{ $imageUrl }}"
            alt="{{ $alt ?? $label ?? '' }}"
            class="absolute inset-0 h-full w-full object-cover"
            loading="lazy"
        >
    @else
        <div class="absolute inset-0 opacity-25" style="background-image: radial-gradient(circle at 1px 1px, currentColor 1px, transparent 0); background-size: 22px 22px;"></div>
        <div class="absolute -bottom-8 -right-6 opacity-15" aria-hidden="true">
            <span class="material-symbols-outlined text-[150px]">{{ $icon }}</span>
        </div>
        <div class="relative flex h-full flex-col items-center justify-center gap-1 px-4 py-6 text-center">
            <span class="material-symbols-outlined text-[40px]" aria-hidden="true">{{ $icon }}</span>
            @if ($label)
                <span class="font-label text-label-md uppercase tracking-[0.16em]">{{ $label }}</span>
            @endif
        </div>
    @endif
</div>
