@extends('layouts.app')

@section('title', 'Beranda')
@section('description', 'Portal informasi Fakultas Teknik Universitas Nusantara: program studi, fasilitas laboratorium, berita, dan pengumuman terbaru.')

@section('content')
    {{-- HERO SLIDER --}}
    <section
        class="relative overflow-hidden bg-light-primary text-light-on-primary"
        x-data="{
            active: 0,
            total: {{ count($slides) }},
            timer: null,
            init() { setTimeout(() => { this.timer = setInterval(() => this.next(), 7000) }, 0) },
            destroy() { clearInterval(this.timer) },
            next() { this.active = (this.active + 1) % this.total },
            prev() { this.active = (this.active - 1 + this.total) % this.total },
            go(index) {
                this.active = index;
                clearInterval(this.timer);
                this.timer = setInterval(() => this.next(), 7000);
            }
        }"
    >
        <div class="absolute inset-0 opacity-[0.07]" aria-hidden="true" style="background-image: radial-gradient(circle at 1px 1px, #fff 1px, transparent 0); background-size: 28px 28px;"></div>

        <div class="relative mx-auto max-w-7xl px-page-margin-mobile py-12 md:px-page-margin md:py-16">
            <div class="overflow-hidden">
                <div class="flex transition-transform duration-700 ease-surface-enter" :style="`transform: translateX(-${active * 100}%)`">
                    @foreach ($slides as $slide)
                        <div class="w-full shrink-0">
                            <div class="grid items-center gap-gutter-xl lg:grid-cols-12">
                                <div class="lg:col-span-7">
                                    <span class="inline-flex items-center gap-gutter-sm rounded-full border border-light-primary-container bg-light-primary-container/60 px-3 py-1 font-label text-label-md text-light-on-primary-container">
                                        <span class="h-2.5 w-2.5 rounded-full bg-accent"></span>
                                        {{ $slide['eyebrow'] }}
                                    </span>

                                    <h1 class="mt-6 max-w-2xl font-display text-display-lg-mobile text-light-on-primary md:text-display-lg">
                                        {{ $slide['title'] }}
                                    </h1>

                                    <p class="mt-4 max-w-xl font-body text-body-lg text-light-on-primary-container">
                                        {{ $slide['description'] }}
                                    </p>

                                    <div class="mt-8 flex flex-col gap-gutter-sm sm:flex-row">
                                        <a href="{{ $slide['primary']['url'] }}" class="inline-flex items-center justify-center gap-gutter-sm rounded-base bg-light-secondary px-gutter-lg py-3 font-label text-label-lg text-light-on-secondary transition-colors duration-state-change hover:bg-light-secondary-container">
                                            {{ $slide['primary']['label'] }}
                                            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                                        </a>
                                        <a href="{{ $slide['secondary']['url'] }}" class="inline-flex items-center justify-center gap-gutter-sm rounded-base border border-light-on-primary-container px-gutter-lg py-3 font-label text-label-lg text-light-on-primary transition-colors duration-state-change hover:bg-light-primary-container">
                                            {{ $slide['secondary']['label'] }}
                                        </a>
                                    </div>
                                </div>

                                <div class="lg:col-span-5">
                                    <x-media
                                        :icon="$slide['media']['icon']"
                                        :label="$slide['media']['label']"
                                        :tone="$slide['media']['tone']"
                                        :image="$slide['media']['image']"
                                        :alt="$slide['media']['label']"
                                        ratio="aspect-[4/3]"
                                        class="rounded-lg border border-light-primary-container shadow-2xl"
                                    />
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-8 flex items-center justify-between gap-gutter-md">
                <div class="flex items-center gap-2" role="tablist" aria-label="Pilih slide beranda">
                    @foreach ($slides as $slide)
                        <button
                            type="button"
                            @click="go({{ $loop->index }})"
                            :class="active === {{ $loop->index }} ? 'w-8 bg-accent' : 'w-2.5 bg-light-primary-container hover:bg-light-on-primary-container'"
                            class="h-2.5 rounded-full transition-all duration-300"
                            :aria-selected="(active === {{ $loop->index }}).toString()"
                            aria-label="Slide {{ $loop->iteration }}"
                        ></button>
                    @endforeach
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" @click="prev()" class="flex h-10 w-10 items-center justify-center rounded-base border border-light-primary-container text-light-on-primary transition-colors duration-state-change hover:bg-light-primary-container" aria-label="Slide sebelumnya">
                        <span class="material-symbols-outlined text-[20px]">arrow_back</span>
                    </button>
                    <button type="button" @click="next()" class="flex h-10 w-10 items-center justify-center rounded-base border border-light-primary-container text-light-on-primary transition-colors duration-state-change hover:bg-light-primary-container" aria-label="Slide berikutnya">
                        <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="relative border-t border-light-primary-container">
            <div class="mx-auto grid max-w-7xl grid-cols-2 gap-6 px-page-margin-mobile py-6 md:grid-cols-4 md:px-page-margin">
                @foreach ($stats as $stat)
                    <div>
                        <p class="font-display text-headline-md tabular-nums text-light-on-primary md:text-display-md">{{ $stat['value'] }}</p>
                        <p class="font-label text-label-md text-light-on-primary-container">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SAMBUTAN DEKAN --}}
    <section class="bg-light-surface-container-lowest">
        <div class="mx-auto max-w-7xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <div class="grid items-center gap-gutter-xl lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <x-media icon="school" label="Dekan FT" tone="surface" image="/images/design/dekan.jpg" alt="Dekan Fakultas Teknik" ratio="aspect-[4/3]" class="rounded-md border border-light-outline-variant" />
                </div>

                <div class="lg:col-span-7">
                    <p class="font-label text-label-md uppercase tracking-[0.18em] text-light-secondary">Sambutan Dekan</p>
                    <h2 class="mt-2 font-headline text-headline-lg text-light-primary md:text-display-md-mobile">{{ $profile['welcome_title'] }}</h2>

                    <blockquote class="mt-5 border-l-4 border-accent pl-4 font-body text-body-lg italic text-light-on-surface-variant">
                        “{{ $profile['welcome_quote'] }}”
                    </blockquote>

                    <a href="{{ route('profile') }}" class="mt-6 inline-flex items-center gap-1 font-label text-label-lg text-light-secondary transition-colors duration-state-change hover:text-light-secondary-container">
                        Baca profil fakultas
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- VISI & MISI --}}
    <section class="bg-light-surface-container-low">
        <div class="mx-auto max-w-7xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <div class="grid gap-gutter-lg lg:grid-cols-12">
                <article class="flex flex-col rounded-md bg-light-primary p-gutter-lg text-light-on-primary lg:col-span-5">
                    <span class="flex h-11 w-11 items-center justify-center rounded-base bg-accent text-on-accent">
                        <span class="material-symbols-outlined text-[24px]">visibility</span>
                    </span>
                    <h2 class="mt-5 font-headline text-headline-sm">Visi Fakultas</h2>
                    <p class="mt-3 flex-1 font-body text-body-md text-light-on-primary-container">{{ $profile['vision'] ?: 'Visi fakultas belum diatur.' }}</p>
                    <p class="mt-6 border-t border-light-primary-container pt-3 font-label text-label-md text-light-on-primary-container">Rencana Strategis 2025–2030</p>
                </article>

                <article class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg lg:col-span-7">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[24px] text-light-secondary">flag</span>
                        <h2 class="font-headline text-headline-sm text-light-primary">Misi Strategis</h2>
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

    {{-- PROGRAM STUDI --}}
    <section id="program-studi" class="bg-light-surface-container-low border-y border-light-outline-variant">
        <div class="mx-auto max-w-7xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <x-section-heading
                eyebrow="Akademik"
                title="Program Studi"
                description="Program studi terakreditasi yang memadukan teori rekayasa mendalam dengan praktik laboratorium intensif."
                :href="route('study-programs.index')"
                link-label="Lihat Semua Program Studi"
            />

            @if ($programs->isNotEmpty())
                <div class="mt-gutter-xl grid gap-gutter-lg sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($programs as $program)
                        <x-program-card :program="$program" />
                    @endforeach
                </div>
            @else
                <p class="mt-gutter-lg rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-lg font-body text-body-md text-light-on-surface-variant">Belum ada program studi yang dipublikasikan.</p>
            @endif
        </div>
    </section>

    {{-- LABORATORIUM --}}
    <section id="laboratorium" class="bg-light-surface">
        <div class="mx-auto max-w-7xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <x-section-heading
                eyebrow="Infrastruktur Riset"
                title="Fasilitas & Laboratorium Unggulan"
                description="Ruang riset dan peralatan berstandar industri yang terbuka bagi mahasiswa, dosen, dan mitra peneliti."
                :href="route('laboratories.index')"
                link-label="Lihat Semua Laboratorium"
            />

            @if ($laboratories->isNotEmpty())
                <div class="mt-gutter-xl grid gap-gutter-lg sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($laboratories as $laboratory)
                        <x-laboratory-card :laboratory="$laboratory" />
                    @endforeach
                </div>
            @else
                <p class="mt-gutter-lg rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg font-body text-body-md text-light-on-surface-variant">Data laboratorium belum tersedia.</p>
            @endif
        </div>
    </section>

    {{-- BERITA & PENGUMUMAN --}}
    <section class="bg-light-surface-container-lowest">
        <div class="mx-auto max-w-7xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <div class="grid gap-gutter-xl lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <x-section-heading
                        eyebrow="Kabar Fakultas"
                        title="Berita Terkini"
                        :href="route('posts.index')"
                        link-label="Semua Berita"
                    />

                    @if ($featuredPost)
                        <div class="mt-gutter-lg">
                            <x-news-card :post="$featuredPost" variant="featured" />
                        </div>
                    @else
                        <p class="mt-gutter-lg rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-lg font-body text-body-md text-light-on-surface-variant">Belum ada berita yang diterbitkan.</p>
                    @endif

                    @if ($latestPosts->isNotEmpty())
                        <div class="mt-gutter-md grid gap-gutter-md sm:grid-cols-2">
                            @foreach ($latestPosts as $post)
                                <x-news-card :post="$post" variant="horizontal" />
                            @endforeach
                        </div>
                    @endif
                </div>

                <aside id="pengumuman" class="lg:col-span-4">
                    <div class="flex items-center justify-between gap-gutter-md">
                        <div>
                            <p class="font-label text-label-md uppercase tracking-[0.18em] text-light-secondary">Informasi Resmi</p>
                            <h2 class="mt-2 font-headline text-headline-lg text-light-primary">Pengumuman</h2>
                        </div>
                        <span class="material-symbols-outlined text-[28px] text-light-secondary">campaign</span>
                    </div>

                    <div class="mt-gutter-lg flex flex-col gap-gutter-sm">
                        @forelse ($announcements as $announcement)
                            <article class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-md transition-shadow duration-state-change hover:shadow-sm">
                                <div class="flex items-center justify-between gap-2">
                                    <x-badge variant="{{ $announcement->is_important ? 'accent' : 'neutral' }}">{{ $announcement->is_important ? 'Penting' : 'Pengumuman' }}</x-badge>
                                    <time datetime="{{ $announcement->published_at?->toDateString() }}" class="font-body text-body-sm tabular-nums text-light-on-surface-variant">
                                        {{ $announcement->published_at?->locale('id')->translatedFormat('j M Y') }}
                                    </time>
                                </div>
                                <h3 class="mt-2 font-headline text-title-md text-light-primary">{{ $announcement->title }}</h3>
                                <p class="mt-1 font-body text-body-sm text-light-on-surface-variant">{{ str()->limit(strip_tags($announcement->content), 110) }}</p>
                            </article>
                        @empty
                            <p class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-md font-body text-body-sm text-light-on-surface-variant">Belum ada pengumuman.</p>
                        @endforelse
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
