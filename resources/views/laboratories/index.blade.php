@extends('layouts.app')

@section('title', 'Direktori Laboratorium')
@section('description', 'Direktori laboratorium Fakultas Teknik Universitas Nusantara, lengkap dengan kode lab, status ketersediaan, kapasitas, dan akses ke jadwal peminjaman.')

@section('content')
    <header class="border-b border-light-primary bg-light-primary-container py-10 text-light-on-primary">
        <div class="mx-auto max-w-7xl px-page-margin-mobile md:px-page-margin">
            <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs text-light-on-primary-container">
                <a href="{{ route('home') }}" class="font-body text-body-sm transition-colors duration-state-change hover:text-light-on-primary">Beranda</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <span class="font-label text-label-md text-light-on-primary">Direktori Laboratorium</span>
            </nav>
            <h1 class="mt-3 font-display text-display-md-mobile text-light-on-primary md:text-display-md">Direktori Laboratorium Fakultas Teknik</h1>
            <p class="mt-2 max-w-prose font-body text-body-lg text-light-on-primary-container">
                Telusuri ruang praktikum dan laboratorium riset lintas program studi, periksa status ketersediaan, serta lihat jadwal peminjaman terkini.
            </p>
        </div>
    </header>

    <section class="border-b border-light-outline-variant bg-light-surface-container-lowest py-6">
        <div class="mx-auto flex max-w-7xl flex-col gap-gutter-md px-page-margin-mobile md:px-page-margin lg:flex-row lg:items-center lg:justify-between">
            <form method="GET" action="{{ route('laboratories.index') }}" class="relative w-full lg:w-80">
                @if ($program)
                    <input type="hidden" name="program" value="{{ $program }}">
                @endif
                <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[20px] text-light-on-surface-variant" aria-hidden="true">search</span>
                <input
                    id="lab-search"
                    name="q"
                    type="search"
                    value="{{ $search }}"
                    placeholder="Cari nama atau kode lab..."
                    class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest py-2 pl-10 pr-4 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                    aria-label="Cari nama atau kode laboratorium"
                >
            </form>

            <div class="flex flex-wrap items-center gap-gutter-sm" role="group" aria-label="Filter Program Studi">
                <a href="{{ route('laboratories.index', array_filter(['q' => $search ?: null])) }}" class="rounded-full px-3.5 py-1.5 font-label text-label-md transition-colors duration-state-change {{ $program === '' ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container text-light-on-surface-variant hover:bg-light-surface-container-high' }}">
                    Semua Prodi
                </a>
                @foreach ($programs as $studyProgram)
                    <a href="{{ route('laboratories.index', array_filter(['q' => $search ?: null, 'program' => $studyProgram->slug])) }}" class="rounded-full px-3.5 py-1.5 font-label text-label-md transition-colors duration-state-change {{ $program === $studyProgram->slug ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container text-light-on-surface-variant hover:bg-light-surface-container-high' }}">
                        {{ str($studyProgram->name)->replace('Teknik ', '') }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-light-surface py-section-mobile md:py-section">
        <div class="mx-auto max-w-7xl px-page-margin-mobile md:px-page-margin">
            <div class="mb-6 flex items-end justify-between gap-gutter-md">
                <div>
                    <p class="font-label text-label-md uppercase tracking-[0.18em] text-light-secondary">Direktori</p>
                    <p class="mt-2 font-body text-body-md text-light-on-surface-variant">
                        Menampilkan <span class="font-label text-label-lg tabular-nums text-light-primary">{{ $laboratories->count() }}</span> laboratorium
                        @if ($activeProgram) untuk <span class="font-label text-label-lg text-light-primary">{{ $activeProgram->name }}</span>@endif
                        @if ($search !== '') dengan kata kunci <span class="font-label text-label-lg text-light-primary">"{{ $search }}"</span>@endif
                    </p>
                </div>
            </div>

            @if ($laboratories->isNotEmpty())
                <div class="grid grid-cols-1 gap-gutter-lg md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($laboratories as $laboratory)
                        <article class="flex h-full flex-col overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest shadow-sm transition-shadow duration-state-change hover:shadow-md">
                            <x-media :image="$laboratory->displayImage()" icon="science" :label="$laboratory->name" ratio="aspect-[16/10]" :alt="$laboratory->name" />

                            <div class="flex flex-1 flex-col gap-gutter-sm p-gutter-lg">
                                <div class="flex items-center justify-between gap-gutter-sm">
                                    <span class="font-mono text-mono-md text-light-on-surface-variant">{{ $laboratory->labCode() }}</span>
                                    <x-badge :variant="$laboratory->availabilityBadgeVariant()">{{ $laboratory->availabilityStatus() }}</x-badge>
                                </div>

                                <h2 class="font-headline text-title-lg text-light-primary">{{ $laboratory->name }}</h2>
                                <p class="font-body text-body-md text-light-on-surface-variant">{{ str($laboratory->description)->limit(120) }}</p>

                                <div class="mt-auto flex flex-wrap items-center gap-gutter-md pt-gutter-xs text-light-on-surface-variant">
                                    <span class="inline-flex items-center gap-1 font-body text-body-sm">
                                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">location_on</span>{{ $laboratory->location }}
                                    </span>
                                    <span class="inline-flex items-center gap-1 font-body text-body-sm tabular-nums">
                                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">groups</span>{{ $laboratory->capacity }} Kursi
                                    </span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between gap-gutter-sm border-t border-light-outline-variant bg-light-surface-container-low px-gutter-lg py-gutter-md">
                                <span class="font-label text-label-md text-light-on-surface-variant">{{ $laboratory->studyProgram?->name ?? 'Fakultas Teknik' }}</span>
                                <a href="{{ route('laboratories.show', $laboratory) }}" class="rounded bg-light-primary px-3.5 py-2 font-label text-label-md text-light-on-primary transition-colors duration-state-change hover:bg-light-primary-container">
                                    Detail &amp; Jadwal
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl text-center">
                    <span class="material-symbols-outlined text-[40px] text-light-on-surface-variant">search_off</span>
                    <p class="mt-2 font-headline text-title-lg text-light-primary">Laboratorium tidak ditemukan.</p>
                    <p class="mt-1 font-body text-body-md text-light-on-surface-variant">Coba kata kunci lain atau tampilkan semua program studi.</p>
                    <a href="{{ route('laboratories.index') }}" class="mt-4 inline-flex font-label text-label-md text-light-secondary">Reset filter</a>
                </div>
            @endif
        </div>
    </section>
@endsection
