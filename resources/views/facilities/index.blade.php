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
                    <p class="font-display text-headline-md tabular-nums text-light-primary">28</p>
                    <p class="font-label text-label-md text-light-on-surface-variant">Laboratorium & Studio</p>
                </div>
                <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-md">
                    <p class="font-display text-headline-md tabular-nums text-light-primary">6</p>
                    <p class="font-label text-label-md text-light-on-surface-variant">Program Studi Terlayani</p>
                </div>
                <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-md">
                    <p class="font-display text-headline-md tabular-nums text-light-primary">08–15</p>
                    <p class="font-label text-label-md text-light-on-surface-variant">Jam Operasional Hari Kerja</p>
                </div>
            </div>

            <div class="mt-gutter-xl grid gap-gutter-lg sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($facilities as $facility)
                    <x-facility-card :facility="$facility" />
                @endforeach
            </div>

            <div class="mt-gutter-xl rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-lg md:flex md:items-center md:justify-between">
                <div>
                    <h2 class="font-headline text-title-lg text-light-primary">Ingin menggunakan fasilitas laboratorium?</h2>
                    <p class="mt-1 font-body text-body-md text-light-on-surface-variant">Ajukan peminjaman melalui admin laboratorium dengan menyertakan jadwal dan penanggung jawab kegiatan.</p>
                </div>
                <a href="{{ route('profile') }}#kontak" class="mt-gutter-md inline-flex items-center justify-center gap-1 rounded-base bg-light-primary px-gutter-lg py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-state-change hover:bg-light-primary-container md:mt-0">
                    Hubungi Admin
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>
@endsection
