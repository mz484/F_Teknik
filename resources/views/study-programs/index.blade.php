@extends('layouts.app')

@section('title', 'Program Studi')
@section('description', 'Daftar program studi Fakultas Teknik Universitas Nusantara beserta jenjang dan laboratorium pendukung.')

@section('content')
    <x-page-header
        eyebrow="Akademik"
        title="Program Studi"
        description="Program studi sarjana dan pascasarjana dengan kurikulum berbasis capaian pembelajaran serta dukungan laboratorium."
        :breadcrumbs="[['label' => 'Program Studi']]"
    />

    <section class="bg-light-surface-container-lowest">
        <div class="mx-auto max-w-7xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <form method="GET" action="{{ route('study-programs.index') }}" class="flex flex-col gap-gutter-md md:flex-row md:items-center md:justify-between">
                <div class="flex flex-wrap items-center gap-2" aria-label="Filter jenjang">
                    <a
                        href="{{ route('study-programs.index', array_filter(['q' => $search])) }}"
                        class="rounded-full px-3.5 py-1.5 font-label text-label-md transition-colors duration-state-change {{ $activeDegree === 'Semua' ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container text-light-on-surface-variant hover:bg-light-surface-container-high' }}"
                    >
                        Semua Jenjang
                    </a>
                    @foreach ($degrees as $degree)
                        <a
                            href="{{ route('study-programs.index', array_filter(['jenjang' => $degree, 'q' => $search])) }}"
                            class="rounded-full px-3.5 py-1.5 font-label text-label-md transition-colors duration-state-change {{ $activeDegree === $degree ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container text-light-on-surface-variant hover:bg-light-surface-container-high' }}"
                        >
                            {{ $degree }}
                        </a>
                    @endforeach
                </div>

                <div class="flex items-center gap-2">
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined pointer-events-none absolute left-3 text-[20px] text-light-on-surface-variant">search</span>
                        <input
                            type="search"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Cari program studi..."
                            class="field-input py-2 pl-10 md:w-64"
                            aria-label="Cari program studi"
                        >
                        @if ($activeDegree !== 'Semua')
                            <input type="hidden" name="jenjang" value="{{ $activeDegree }}">
                        @endif
                    </div>
                    <button type="submit" class="btn-secondary px-gutter-md py-2">Cari</button>
                </div>
            </form>

            <p class="mt-gutter-md font-body text-body-sm text-light-on-surface-variant">
                Menampilkan <span class="font-label tabular-nums text-light-primary">{{ $programs->total() }}</span> program studi
                @if ($search !== '')
                    untuk pencarian “{{ $search }}”
                @endif
            </p>

            @if ($programs->count())
                <div class="mt-gutter-md grid gap-gutter-lg sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($programs as $program)
                        <x-program-card :program="$program" />
                    @endforeach
                </div>

                {{ $programs->links('vendor.pagination.portal', ['unit' => 'program studi']) }}
            @else
                <div class="mt-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-xl text-center">
                    <span class="material-symbols-outlined text-[40px] text-light-on-surface-variant">search_off</span>
                    <p class="mt-2 font-headline text-title-lg text-light-primary">Program studi tidak ditemukan.</p>
                    <a href="{{ route('study-programs.index') }}" class="mt-3 inline-flex font-label text-label-md text-light-secondary">Tampilkan semua program studi</a>
                </div>
            @endif
        </div>
    </section>
@endsection
