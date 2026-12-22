@extends('layouts.app')

@section('title', 'Fasilitas & Laboratorium')
@section('description', 'Fasilitas laboratorium dan studio Fakultas Teknik Universitas Nusantara, lengkap dengan lokasi, kapasitas, dan program studi pendukung.')

@section('content')
    <x-page-header
        eyebrow="Infrastruktur"
        title="Fasilitas & Laboratorium"
        description="Ruang riset, studio, dan peralatan berstandar industri yang menopang pembelajaran berbasis proyek di lingkungan fakultas."
        :breadcrumbs="[['label' => 'Fasilitas & Laboratorium']]"
    />

    <section class="bg-light-surface-container-lowest">
        <div class="mx-auto max-w-7xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <div class="grid gap-gutter-md sm:grid-cols-3">
                <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-md">
                    <p class="font-display text-headline-md tabular-nums text-light-primary">{{ $laboratories->count() }}</p>
                    <p class="font-label text-label-md text-light-on-surface-variant">Laboratorium & Studio</p>
                </div>
                <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-md">
                    <p class="font-display text-headline-md tabular-nums text-light-primary">{{ $facilities->total() }}</p>
                    <p class="font-label text-label-md text-light-on-surface-variant">Fasilitas Umum</p>
                </div>
                <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-md">
                    <p class="font-display text-headline-md tabular-nums text-light-primary">08–15</p>
                    <p class="font-label text-label-md text-light-on-surface-variant">Jam Operasional Hari Kerja</p>
                </div>
            </div>

            <div class="mt-gutter-xl flex flex-col gap-gutter-md sm:flex-row sm:items-end sm:justify-between">
                <x-section-heading eyebrow="Fasilitas Umum" title="Layanan Pendukung" description="Sarana bersama yang dapat digunakan mahasiswa dan staf fakultas." />
                <form method="GET" action="{{ route('facilities.index') }}" class="flex items-center gap-2">
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined pointer-events-none absolute left-3 text-[20px] text-light-on-surface-variant">search</span>
                        <input
                            type="search"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Cari fasilitas..."
                            class="field-input py-2 pl-10 sm:w-64"
                            aria-label="Cari fasilitas"
                        >
                    </div>
                    <button type="submit" class="btn-secondary px-gutter-md py-2">Cari</button>
                </form>
            </div>

            @if ($facilities->count())
                <div class="mt-gutter-md grid gap-gutter-lg sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($facilities as $facility)
                        <x-facility-card :facility="$facility" />
                    @endforeach
                </div>

                {{ $facilities->links('vendor.pagination.portal', ['unit' => 'fasilitas']) }}
            @else
                <div class="mt-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-xl text-center">
                    <span class="material-symbols-outlined text-[40px] text-light-on-surface-variant">search_off</span>
                    <p class="mt-2 font-headline text-title-lg text-light-primary">Fasilitas tidak ditemukan.</p>
                    <a href="{{ route('facilities.index') }}" class="mt-3 inline-flex font-label text-label-md text-light-secondary">Tampilkan semua fasilitas</a>
                </div>
            @endif

            <div class="mt-gutter-xl border-t border-light-outline-variant pt-gutter-xl">
                <x-section-heading eyebrow="Direktori" title="Laboratorium & Studio" description="Ruang praktikum dengan kepala laboratorium dan kapasitas masing-masing." />

                @if ($laboratories->isNotEmpty())
                    <div class="mt-gutter-lg grid gap-gutter-lg sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($laboratories as $laboratory)
                            <x-laboratory-card :laboratory="$laboratory" />
                        @endforeach
                    </div>
                @else
                    <p class="mt-gutter-lg rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-lg font-body text-body-md text-light-on-surface-variant">Data laboratorium belum tersedia.</p>
                @endif
            </div>
        </div>
    </section>
@endsection
