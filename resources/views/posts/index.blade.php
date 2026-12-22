@extends('layouts.app')

@section('title', 'Berita')
@section('description', 'Berita, capaian, dan agenda kegiatan Fakultas Teknik Universitas Nusantara.')

@section('content')
    <x-page-header
        eyebrow="Kabar Fakultas"
        title="Berita"
        description="Capaian mahasiswa, riset dosen, kerja sama industri, dan agenda akademik terbaru dari Fakultas Teknik."
        :breadcrumbs="[['label' => 'Berita']]"
    />

    <section class="bg-light-surface-container-lowest">
        <div class="mx-auto max-w-7xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            @if ($featured)
                <x-news-card :post="$featured" variant="featured" />
            @endif

            <div class="mt-gutter-xl flex flex-wrap items-center gap-2" aria-label="Filter kategori berita">
                <a
                    href="{{ route('posts.index') }}"
                    class="rounded-full px-3.5 py-1.5 font-label text-label-md transition-colors duration-state-change {{ $activeCategory === '' ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container text-light-on-surface-variant hover:bg-light-surface-container-high' }}"
                >
                    Semua Berita
                </a>
                @foreach ($categories as $category)
                    <a
                        href="{{ route('posts.index', ['kategori' => $category]) }}"
                        class="rounded-full px-3.5 py-1.5 font-label text-label-md transition-colors duration-state-change {{ $activeCategory === $category ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container text-light-on-surface-variant hover:bg-light-surface-container-high' }}"
                    >
                        {{ $category }}
                    </a>
                @endforeach
            </div>

            @if ($posts->count())
                <div class="mt-gutter-lg grid gap-gutter-lg sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($posts as $post)
                        <x-news-card :post="$post" />
                    @endforeach
                </div>

                {{ $posts->links('vendor.pagination.portal', ['unit' => 'berita']) }}
            @elseif (! $featured)
                <div class="mt-gutter-lg rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-xl text-center">
                    <span class="material-symbols-outlined text-[40px] text-light-on-surface-variant">search_off</span>
                    <p class="mt-2 font-headline text-title-lg text-light-primary">Belum ada berita pada kategori ini.</p>
                    <a href="{{ route('posts.index') }}" class="mt-3 inline-flex font-label text-label-md text-light-secondary">Tampilkan semua berita</a>
                </div>
            @endif
        </div>
    </section>
@endsection
