@extends('layouts.app')

@section('title', 'Profil Fakultas')
@section('description', 'Profil Fakultas Teknik Universitas Nusantara: sambutan dekan, visi, misi, sejarah, pimpinan, akreditasi, dan kontak.')

@section('content')
    <x-page-header
        eyebrow="Tentang Kami"
        title="Profil Fakultas Teknik"
        description="Mengenal arah, nilai, dan orang-orang yang membangun ekosistem pendidikan teknik Universitas Nusantara."
        :breadcrumbs="[['label' => 'Profil Fakultas']]"
    />

    {{-- SAMBUTAN DEKAN --}}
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
                @foreach ($profile['welcome_paragraphs'] as $paragraph)
                    <p class="mt-4 font-body text-body-md text-light-on-surface-variant">{{ $paragraph }}</p>
                @endforeach
                <div class="mt-6 flex items-center gap-gutter-md border-t border-light-outline-variant pt-gutter-md">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-light-primary font-headline text-title-md text-light-on-primary">
                        {{ $profile['dean_initials'] }}
                    </span>
                    <div>
                        <p class="font-headline text-title-md text-light-primary">{{ $profile['dean_name'] }}</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $profile['dean_role'] }}</p>
                    </div>
                </div>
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
                    <p class="mt-3 flex-1 font-body text-body-md text-light-on-primary-container">{{ $profile['vision'] }}</p>
                </article>

                <article class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg lg:col-span-7">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[24px] text-light-secondary">flag</span>
                        <h3 class="font-headline text-headline-sm text-light-primary">Misi</h3>
                    </div>
                    <ul class="mt-4 flex flex-col gap-3">
                        @foreach ($profile['missions'] as $mission)
                            <li class="flex items-start gap-3">
                                <span class="material-symbols-outlined mt-0.5 text-[20px] text-light-secondary">check_circle</span>
                                <span class="font-body text-body-md text-light-on-surface-variant">{{ $mission }}</span>
                            </li>
                        @endforeach
                    </ul>
                </article>
            </div>
        </div>
    </section>

    {{-- SEJARAH, ANGKA, AKREDITASI --}}
    <section class="bg-light-surface-container-lowest">
        <div class="mx-auto max-w-7xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <div class="grid gap-gutter-xl lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <p class="font-label text-label-md uppercase tracking-[0.18em] text-light-secondary">Sejarah Singkat</p>
                    <h2 class="mt-2 font-headline text-headline-lg text-light-primary">Tumbuh bersama kebutuhan rekayasa Indonesia</h2>
                    @foreach ($profile['history'] as $paragraph)
                        <p class="mt-4 font-body text-body-lg text-light-on-surface-variant">{{ $paragraph }}</p>
                    @endforeach

                    <div class="mt-gutter-xl grid grid-cols-2 gap-gutter-md sm:grid-cols-4">
                        @foreach ($profile['stats'] as $stat)
                            <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-md">
                                <p class="font-display text-headline-md tabular-nums text-light-primary">{{ $stat['value'] }}</p>
                                <p class="font-label text-label-md text-light-on-surface-variant">{{ $stat['label'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <aside class="lg:col-span-5">
                    <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg shadow-sm">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[24px] text-light-secondary">verified</span>
                            <h2 class="font-headline text-headline-sm text-light-primary">Akreditasi</h2>
                        </div>
                        <dl class="mt-gutter-md divide-y divide-light-outline-variant">
                            @foreach ($profile['accreditations'] as $accreditation)
                                <div class="flex items-start justify-between gap-3 py-3 first:pt-0 last:pb-0">
                                    <dt class="font-body text-body-sm text-light-on-surface-variant">{{ $accreditation['label'] }}</dt>
                                    <dd class="text-right font-label text-label-md text-light-primary">{{ $accreditation['value'] }}</dd>
                                </div>
                            @endforeach
                        </dl>
                        <a href="{{ route('study-programs.index') }}" class="mt-gutter-md inline-flex w-full items-center justify-center gap-1 rounded-base border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-2.5 font-label text-label-md text-light-primary transition-colors duration-state-change hover:bg-light-surface-container-low">
                            Lihat Program Studi
                            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- PIMPINAN --}}
    <section class="bg-light-surface-container-low">
        <div class="mx-auto max-w-7xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <x-section-heading eyebrow="Tata Kelola" title="Pimpinan Fakultas" description="Struktur pimpinan yang mendukung layanan akademik, sumber daya, dan kemahasiswaan." />

            <div class="mt-gutter-xl grid gap-gutter-md sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($profile['leaders'] as $leader)
                    <article class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg text-center transition-shadow duration-state-change hover:shadow-md">
                        <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-light-primary font-headline text-headline-sm text-light-on-primary">
                            {{ $leader['initials'] }}
                        </span>
                        <h3 class="mt-4 font-headline text-title-md text-light-primary">{{ $leader['name'] }}</h3>
                        <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">{{ $leader['role'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- KONTAK --}}
    <section id="kontak" class="scroll-mt-24 bg-light-surface-container-lowest">
        <div class="mx-auto max-w-7xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <x-section-heading eyebrow="Kunjungi Kami" title="Kontak & Lokasi" description="Tim layanan fakultas siap membantu pertanyaan akademik, kerja sama, dan penggunaan laboratorium." />

            <div class="mt-gutter-xl grid gap-gutter-lg lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-lg">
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
