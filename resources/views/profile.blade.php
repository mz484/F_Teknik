@extends('layouts.app')

@section('title', 'Profil Fakultas')
@section('description', 'Profil Fakultas Teknik Universitas Nusantara: sambutan, visi, misi, statistik, dan kontak.')

@section('content')
    <x-page-header
        eyebrow="Tentang Kami"
        title="Profil Fakultas Teknik"
        description="Mengenal arah, nilai, dan capaian Fakultas Teknik Universitas Nusantara."
        :breadcrumbs="[['label' => 'Profil Fakultas']]"
    />

    {{-- SAMBUTAN --}}
    <section class="bg-light-surface-container-lowest">
        <div class="mx-auto grid max-w-7xl items-center gap-gutter-xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-media icon="school" label="Dekan FT" tone="surface" ratio="aspect-[4/3]" class="rounded-md border border-light-outline-variant" />
            </div>
            <div class="lg:col-span-7">
                <p class="font-label text-label-md uppercase tracking-[0.18em] text-light-secondary">Sambutan Dekan</p>
                <h2 class="mt-2 font-headline text-headline-lg text-light-primary md:text-display-md-mobile">{{ $profile['welcome_title'] }}</h2>
                <blockquote class="mt-5 border-l-4 border-accent pl-4 font-body text-body-lg italic text-light-on-surface-variant">
                    “{{ $profile['welcome_quote'] }}”
                </blockquote>
                <a href="#kontak" class="mt-6 inline-flex items-center gap-1 font-label text-label-lg text-light-secondary transition-colors duration-state-change hover:text-light-secondary-container">
                    Hubungi fakultas
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>

    {{-- VISI & MISI --}}
    <section class="bg-light-surface-container-low">
        <div class="mx-auto max-w-7xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <x-section-heading eyebrow="Arah Pengembangan" title="Visi & Misi" description="Landasan pengambilan keputusan akademik dan pengelolaan sumber daya fakultas." />

            <div class="mt-gutter-xl grid gap-gutter-lg lg:grid-cols-12">
                <article class="flex flex-col rounded-md bg-light-primary p-gutter-lg text-light-on-primary lg:col-span-5">
                    <span class="flex h-11 w-11 items-center justify-center rounded-base bg-accent text-on-accent">
                        <span class="material-symbols-outlined text-[24px]">visibility</span>
                    </span>
                    <h3 class="mt-5 font-headline text-headline-sm">Visi</h3>
                    <p class="mt-3 flex-1 font-body text-body-md text-light-on-primary-container">{{ $profile['vision'] ?: 'Visi fakultas belum diatur.' }}</p>
                </article>

                <article class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg lg:col-span-7">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[24px] text-light-secondary">flag</span>
                        <h3 class="font-headline text-headline-sm text-light-primary">Misi</h3>
                    </div>
                    @if (count($profile['missions']))
                        <ul class="mt-4 flex flex-col gap-3">
                            @foreach ($profile['missions'] as $mission)
                                <li class="flex items-start gap-3">
                                    <span class="material-symbols-outlined mt-0.5 text-[20px] text-light-secondary">check_circle</span>
                                    <span class="font-body text-body-md text-light-on-surface-variant">{{ $mission }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-4 font-body text-body-md text-light-on-surface-variant">Misi fakultas belum diatur.</p>
                    @endif
                </article>
            </div>
        </div>
    </section>

    {{-- STATISTIK --}}
    <section class="bg-light-surface-container-lowest">
        <div class="mx-auto max-w-7xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <x-section-heading eyebrow="Fakta Singkat" title="Fakultas dalam Angka" description="Data ringkas yang tersimpan pada sistem informasi fakultas." />

            <div class="mt-gutter-xl grid grid-cols-2 gap-gutter-md md:grid-cols-4">
                @foreach ($profile['stats'] as $stat)
                    <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-lg">
                        <p class="font-display text-display-md-mobile tabular-nums text-light-primary">{{ $stat['value'] }}</p>
                        <p class="mt-1 font-label text-label-md text-light-on-surface-variant">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-gutter-lg flex flex-wrap gap-gutter-sm">
                <a href="{{ route('study-programs.index') }}" class="btn-secondary">
                    <span class="material-symbols-outlined text-[18px]">school</span>
                    Lihat Program Studi
                </a>
                <a href="{{ route('facilities.index') }}" class="btn-outline">
                    <span class="material-symbols-outlined text-[18px]">science</span>
                    Lihat Fasilitas
                </a>
            </div>
        </div>
    </section>

    {{-- KONTAK --}}
    <section id="kontak" class="scroll-mt-24 bg-light-surface-container-low">
        <div class="mx-auto max-w-7xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <x-section-heading eyebrow="Kunjungi Kami" title="Kontak & Lokasi" description="Tim layanan fakultas siap membantu pertanyaan akademik, kerja sama, dan penggunaan laboratorium." />

            <div class="mt-gutter-xl grid gap-gutter-lg lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
                        <dl class="flex flex-col gap-gutter-md">
                            <div class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-[22px] text-light-secondary">location_on</span>
                                <div>
                                    <dt class="font-label text-label-md text-light-primary">Alamat</dt>
                                    <dd class="mt-1 font-body text-body-md text-light-on-surface-variant">{{ $profile['contact']['address'] }}</dd>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-[22px] text-light-secondary">mail</span>
                                <div>
                                    <dt class="font-label text-label-md text-light-primary">Email</dt>
                                    <dd class="mt-1 font-body text-body-md text-light-on-surface-variant">
                                        <a href="mailto:{{ $profile['contact']['email'] }}" class="hover:text-light-primary">{{ $profile['contact']['email'] }}</a>
                                    </dd>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-[22px] text-light-secondary">call</span>
                                <div>
                                    <dt class="font-label text-label-md text-light-primary">Telepon</dt>
                                    <dd class="mt-1 font-body text-body-md tabular-nums text-light-on-surface-variant">{{ $profile['contact']['phone'] }}</dd>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-[22px] text-light-secondary">schedule</span>
                                <div>
                                    <dt class="font-label text-label-md text-light-primary">Jam Layanan</dt>
                                    <dd class="mt-1 font-body text-body-md text-light-on-surface-variant">{{ $profile['contact']['hours'] }}</dd>
                                </div>
                            </div>
                        </dl>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <x-media icon="location_on" label="Peta Kampus Teknik" tone="surface" ratio="aspect-[16/10]" class="h-full min-h-[280px] rounded-md border border-light-outline-variant" />
                </div>
            </div>
        </div>
    </section>
@endsection
