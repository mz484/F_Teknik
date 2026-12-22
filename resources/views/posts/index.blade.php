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
            <form method="GET" action="{{ route('posts.index') }}" class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <p class="font-body text-body-sm text-light-on-surface-variant">
                    Menampilkan <span class="font-label tabular-nums text-light-primary">{{ $posts->total() }}</span> berita terbit
                </p>
                <div class="flex items-center gap-2">
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined pointer-events-none absolute left-3 text-[20px] text-light-on-surface-variant">search</span>
                        <input
                            type="search"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Cari berita..."
                            class="field-input py-2 pl-10 sm:w-72"
                            aria-label="Cari berita"
                        >
                    </div>
                    <button type="submit" class="btn-secondary px-gutter-md py-2">Cari</button>
                </div>
            </form>

            @if ($posts->count())
                <div class="mt-gutter-lg grid gap-gutter-lg sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($posts as $post)
                        <x-news-card :post="$post" />
                    @endforeach
                </div>

                {{ $posts->links('vendor.pagination.portal', ['unit' => 'berita']) }}
            @else
                <div class="mt-gutter-lg rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-xl text-center">
                    <span class="material-symbols-outlined text-[40px] text-light-on-surface-variant">search_off</span>
                    <p class="mt-2 font-headline text-title-lg text-light-primary">Berita tidak ditemukan.</p>
                    <a href="{{ route('posts.index') }}" class="mt-3 inline-flex font-label text-label-md text-light-secondary">Tampilkan semua berita</a>
                </div>
            @endif
        </div>
    </section>
@endsection
