@extends('layouts.app')

@section('title', 'Program Studi')
@section('description', 'Daftar program studi Fakultas Teknik Universitas Nusantara beserta jenjang, akreditasi, dan laboratorium pendukung.')

@section('content')
    <x-page-header
        eyebrow="Akademik"
        title="Program Studi"
        description="Enam program studi sarjana dan pascasarjana dengan kurikulum berbasis capaian pembelajaran serta dukungan laboratorium."
        :breadcrumbs="[['label' => 'Program Studi']]"
    />

    <section class="bg-light-surface-container-lowest">
        <div class="mx-auto max-w-7xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <div class="flex flex-col gap-gutter-md md:flex-row md:items-center md:justify-between">
                <div class="flex flex-wrap items-center gap-2" aria-label="Filter jenjang">
                    <a
                        href="{{ route('study-programs.index') }}"
                        class="rounded-full px-3.5 py-1.5 font-label text-label-md transition-colors duration-state-change {{ $activeDegree === 'Semua' ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container text-light-on-surface-variant hover:bg-light-surface-container-high' }}"
                    >
                        Semua Jenjang
                    </a>
                    @foreach ($degrees as $degree)
                        <a
                            href="{{ route('study-programs.index', ['jenjang' => $degree]) }}"
                            class="rounded-full px-3.5 py-1.5 font-label text-label-md transition-colors duration-state-change {{ $activeDegree === $degree ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container text-light-on-surface-variant hover:bg-light-surface-container-high' }}"
                        >
                            {{ $degree }}
                        </a>
                    @endforeach
                </div>

                <p class="font-body text-body-sm text-light-on-surface-variant">
                    Menampilkan <span class="font-label tabular-nums text-light-primary">{{ count($programs) }}</span> program studi
                </p>
            </div>

            @if (count($programs))
                <div class="mt-gutter-lg grid gap-gutter-lg sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($programs as $program)
                        <x-program-card :program="$program" />
                    @endforeach
                </div>
            @else
                <div class="mt-gutter-lg rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-xl text-center">
                    <span class="material-symbols-outlined text-[40px] text-light-on-surface-variant">search_off</span>
                    <p class="mt-2 font-headline text-title-lg text-light-primary">Belum ada program studi pada jenjang ini.</p>
                    <a href="{{ route('study-programs.index') }}" class="mt-3 inline-flex font-label text-label-md text-light-secondary">Tampilkan semua jenjang</a>
                </div>
            @endif
        </div>
    </section>
@endsection
