@props(['post', 'variant' => 'grid'])

@php
    $url = route('posts.show', $post);
    $date = $post->published_at?->locale('id')->translatedFormat('j F Y') ?? 'Belum terbit';
    $shortDate = $post->published_at?->locale('id')->translatedFormat('j M Y') ?? 'Draf';
    $excerpt = str()->limit(strip_tags($post->content), $variant === 'featured' ? 180 : 120);
    $image = $post->image_path ?: '/images/design/berita-robotika.jpg';
@endphp

@if ($variant === 'featured')
    <article class="group overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest shadow-sm transition-shadow duration-state-change hover:shadow-md">
        <a href="{{ $url }}" class="block" tabindex="-1" aria-hidden="true">
            <x-media :image="$image" icon="newspaper" label="Berita" ratio="aspect-[16/9]" :alt="$post->title" />
        </a>
        <div class="p-gutter-lg">
            <div class="flex flex-wrap items-center gap-gutter-sm">
                <x-badge>Berita</x-badge>
                <time datetime="{{ $post->published_at?->toDateString() }}" class="font-body text-body-sm text-light-on-surface-variant">{{ $date }}</time>
            </div>
            <h3 class="mt-3 font-headline text-headline-md text-light-primary">
                <a href="{{ $url }}" class="transition-colors duration-state-change hover:text-light-secondary">{{ $post->title }}</a>
            </h3>
            <p class="mt-2 font-body text-body-md text-light-on-surface-variant">{{ $excerpt }}</p>
            <a href="{{ $url }}" class="mt-4 inline-flex items-center gap-1 font-label text-label-lg text-light-secondary transition-colors duration-state-change hover:text-light-secondary-container">
                Baca Selengkapnya
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        </div>
    </article>
@elseif ($variant === 'horizontal')
    <article class="group grid gap-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-md transition-shadow duration-state-change hover:shadow-md sm:grid-cols-[150px_1fr]">
        <a href="{{ $url }}" class="overflow-hidden rounded-base" tabindex="-1" aria-hidden="true">
            <x-media :image="$image" icon="newspaper" label="Berita" ratio="aspect-[16/10] sm:h-full sm:aspect-auto" :alt="$post->title" />
        </a>
        <div class="flex min-w-0 flex-col">
            <div class="flex flex-wrap items-center gap-2">
                <x-badge>Berita</x-badge>
                <time datetime="{{ $post->published_at?->toDateString() }}" class="font-body text-body-sm text-light-on-surface-variant">{{ $shortDate }}</time>
            </div>
            <h3 class="mt-2 font-headline text-title-md text-light-primary">
                <a href="{{ $url }}" class="transition-colors duration-state-change hover:text-light-secondary">{{ $post->title }}</a>
            </h3>
            <p class="mt-1 line-clamp-2 font-body text-body-sm text-light-on-surface-variant">{{ $excerpt }}</p>
            <a href="{{ $url }}" class="mt-auto inline-flex items-center gap-1 pt-2 font-label text-label-md text-light-secondary">
                Baca Selengkapnya
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        </div>
    </article>
@else
    <article class="group flex h-full flex-col overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest transition-shadow duration-state-change hover:shadow-md">
        <a href="{{ $url }}" class="block" tabindex="-1" aria-hidden="true">
            <x-media :image="$image" icon="newspaper" label="Berita" ratio="aspect-[16/10]" :alt="$post->title" />
        </a>
        <div class="flex flex-1 flex-col p-gutter-lg">
            <div class="flex flex-wrap items-center gap-2">
                <x-badge>Berita</x-badge>
                <time datetime="{{ $post->published_at?->toDateString() }}" class="font-body text-body-sm text-light-on-surface-variant">{{ $shortDate }}</time>
            </div>
            <h3 class="mt-2 font-headline text-title-lg text-light-primary">
                <a href="{{ $url }}" class="transition-colors duration-state-change hover:text-light-secondary">{{ $post->title }}</a>
            </h3>
            <p class="mt-2 flex-1 font-body text-body-md text-light-on-surface-variant">{{ $excerpt }}</p>
            <a href="{{ $url }}" class="mt-4 inline-flex items-center gap-1 font-label text-label-md text-light-secondary">
                Baca Selengkapnya
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        </div>
    </article>
@endif
