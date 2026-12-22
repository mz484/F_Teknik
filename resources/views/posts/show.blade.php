@extends('layouts.app')

@section('title', $post['title'])
@section('description', $post['excerpt'])

@section('content')
    <div class="border-b border-light-outline-variant bg-light-surface-container-lowest">
        <div class="mx-auto max-w-7xl px-page-margin-mobile py-4 md:px-page-margin">
            <nav class="flex flex-wrap items-center gap-1 font-body text-body-sm text-light-on-surface-variant" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="transition-colors duration-state-change hover:text-light-primary">Beranda</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <a href="{{ route('posts.index') }}" class="transition-colors duration-state-change hover:text-light-primary">Berita</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <span class="text-light-primary" aria-current="page">{{ str()->limit($post['title'], 60) }}</span>
            </nav>
        </div>
    </div>

    <article class="bg-light-surface-container-lowest">
        <div class="mx-auto grid max-w-7xl gap-gutter-xl px-page-margin-mobile py-8 md:px-page-margin md:py-12 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <div class="flex flex-wrap items-center gap-2">
                    <x-badge>{{ $post['category'] }}</x-badge>
                    <time datetime="{{ $post['published_at']->toDateString() }}" class="font-body text-body-sm text-light-on-surface-variant">
                        {{ $post['published_at']->locale('id')->translatedFormat('j F Y') }}
                    </time>
                    <span class="h-1 w-1 rounded-full bg-light-outline" aria-hidden="true"></span>
                    <span class="font-body text-body-sm text-light-on-surface-variant">{{ $post['author'] }}</span>
                </div>

                <h1 class="mt-4 font-display text-display-md-mobile text-light-primary md:text-display-md">{{ $post['title'] }}</h1>
                <p class="mt-3 font-body text-body-lg text-light-on-surface-variant">{{ $post['excerpt'] }}</p>

                <div class="mt-6 overflow-hidden rounded-lg border border-light-outline-variant">
                    <x-media :icon="$post['media']['icon']" :label="$post['media']['label']" :tone="$post['media']['tone']" ratio="aspect-[16/9]" />
                </div>

                <div class="mt-8">
                    @foreach ($post['content'] as $block)
                        @switch($block['type'])
                            @case('paragraph')
                                <p class="mb-4 font-body text-body-lg leading-relaxed text-light-on-surface">{{ $block['text'] }}</p>
                                @break

                            @case('heading')
                                <h2 class="mb-3 mt-8 font-headline text-headline-sm text-light-primary">{{ $block['text'] }}</h2>
                                @break

                            @case('quote')
                                <blockquote class="my-6 border-l-4 border-accent bg-light-surface-container-low px-5 py-4 font-body text-body-lg italic text-light-primary">
                                    “{{ $block['text'] }}”
                                </blockquote>
                                @break

                            @case('list')
                                <ul class="mb-4 flex flex-col gap-2">
                                    @foreach ($block['items'] as $item)
                                        <li class="flex items-start gap-2">
                                            <span class="material-symbols-outlined mt-0.5 text-[18px] text-light-secondary">check_circle</span>
                                            <span class="font-body text-body-md text-light-on-surface-variant">{{ $item }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                                @break
                        @endswitch
                    @endforeach
                </div>

                <div class="mt-8 flex flex-wrap items-center justify-between gap-gutter-md border-t border-light-outline-variant pt-gutter-md">
                    <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-1 font-label text-label-md text-light-primary transition-colors duration-state-change hover:text-light-secondary">
                        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                        Kembali ke Berita
                    </a>
                    <span class="font-body text-body-sm text-light-on-surface-variant">Dipublikasikan oleh {{ $post['author'] }}</span>
                </div>
            </div>

            <aside class="flex flex-col gap-gutter-lg lg:col-span-4">
                <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
                    <h2 class="font-headline text-title-lg text-light-primary">Berita Terkait</h2>
                    <div class="mt-gutter-md flex flex-col divide-y divide-light-outline-variant">
                        @foreach ($related as $item)
                            <a href="{{ route('posts.show', $item['slug']) }}" class="group flex gap-3 py-3 first:pt-0 last:pb-0">
                                <x-media
                                    :icon="$item['media']['icon']"
                                    :tone="$item['media']['tone']"
                                    ratio="h-16 w-20 shrink-0 rounded-base"
                                />
                                <div class="min-w-0">
                                    <p class="font-label text-label-sm text-light-secondary">{{ $item['category'] }}</p>
                                    <p class="mt-1 line-clamp-2 font-headline text-title-md text-light-primary transition-colors duration-state-change group-hover:text-light-secondary">{{ $item['title'] }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-lg">
                    <h2 class="font-headline text-title-lg text-light-primary">Pengumuman Terbaru</h2>
                    <ul class="mt-gutter-md flex flex-col divide-y divide-light-outline-variant">
                        @foreach ($announcements as $announcement)
                            <li class="py-3 first:pt-0 last:pb-0">
                                <div class="flex items-center justify-between gap-2">
                                    <x-badge variant="neutral">{{ $announcement['category'] }}</x-badge>
                                    <time datetime="{{ $announcement['published_at']->toDateString() }}" class="font-body text-body-sm tabular-nums text-light-on-surface-variant">
                                        {{ $announcement['published_at']->locale('id')->translatedFormat('j M Y') }}
                                    </time>
                                </div>
                                <p class="mt-1 font-headline text-title-md text-light-primary">{{ $announcement['title'] }}</p>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="rounded-md bg-light-primary p-gutter-lg text-light-on-primary">
                    <span class="material-symbols-outlined text-[28px] text-accent">event_available</span>
                    <h2 class="mt-3 font-headline text-title-lg">Butuh jadwal laboratorium?</h2>
                    <p class="mt-2 font-body text-body-sm text-light-on-primary-container">Lihat daftar fasilitas dan status ketersediaan ruang praktikum.</p>
                    <a href="{{ route('facilities.index') }}" class="mt-4 inline-flex items-center gap-1 rounded-base bg-light-secondary px-gutter-md py-2 font-label text-label-md text-light-on-secondary transition-colors duration-state-change hover:bg-light-secondary-container">
                        Lihat Fasilitas
                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                </div>
            </aside>
        </div>
    </article>
@endsection
