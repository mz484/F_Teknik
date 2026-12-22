@extends('layouts.app')

@section('title', 'Masuk Portal')
@section('description', 'Masuk ke area terbatas Portal Fakultas Teknik Universitas Nusantara.')

@section('content')
    <section class="bg-light-surface-container-low">
        <div class="mx-auto max-w-7xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <div class="mx-auto grid max-w-4xl overflow-hidden rounded-lg border border-light-outline-variant bg-light-surface-container-lowest shadow-sm lg:grid-cols-2">
                <aside class="relative overflow-hidden bg-light-primary p-gutter-xl text-light-on-primary">
                    <div class="absolute inset-0 opacity-10" aria-hidden="true" style="background-image: radial-gradient(circle at 1px 1px, #fff 1px, transparent 0); background-size: 26px 26px;"></div>

                    <div class="relative">
                        <div class="flex items-center gap-gutter-sm">
                            <span class="flex h-10 w-10 items-center justify-center rounded-base bg-accent text-on-accent">
                                <span class="material-symbols-outlined text-[22px]">engineering</span>
                            </span>
                            <div>
                                <p class="font-headline text-title-md font-semibold leading-tight">Fakultas Teknik</p>
                                <p class="font-body text-body-sm text-light-on-primary-container">Universitas Nusantara</p>
                            </div>
                        </div>

                        <h1 class="mt-8 font-display text-display-md-mobile text-light-on-primary md:text-display-md">Portal Akademik & Layanan Laboratorium</h1>
                        <p class="mt-3 font-body text-body-md text-light-on-primary-container">
                            Satu pintu untuk mengelola berita, pengumuman, program studi, fasilitas, dan jadwal laboratorium fakultas.
                        </p>

                        <ul class="mt-6 flex flex-col gap-3">
                            @foreach (['Kelola konten berita dan pengumuman', 'Atur direktori laboratorium dan jadwal pinjam', 'Kelola pengguna dengan peran admin dan editor'] as $benefit)
                                <li class="flex items-start gap-2 font-body text-body-sm text-light-on-primary-container">
                                    <span class="material-symbols-outlined text-[18px] text-accent">check_circle</span>
                                    {{ $benefit }}
                                </li>
                            @endforeach
                        </ul>

                        <a href="{{ route('home') }}" class="mt-8 inline-flex items-center gap-1 font-label text-label-md text-light-on-primary-container transition-colors duration-state-change hover:text-light-on-primary">
                            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                            Kembali ke beranda
                        </a>
                    </div>
                </aside>

                <div class="p-gutter-lg md:p-gutter-xl">
                    <p class="font-label text-label-md uppercase tracking-[0.18em] text-light-secondary">Area Terbatas</p>
                    <h2 class="mt-2 font-headline text-headline-lg text-light-primary">Masuk Portal</h2>
                    <p class="mt-1 font-body text-body-md text-light-on-surface-variant">Gunakan akun yang diberikan administrator fakultas.</p>

                    @if (session('status'))
                        <div class="mt-gutter-md rounded-base border border-success/30 bg-success-soft px-gutter-md py-2.5 font-body text-body-sm text-on-success-soft">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="mt-gutter-lg flex flex-col gap-gutter-md">
                        @csrf

                        <div>
                            <label for="email" class="font-label text-label-md text-light-primary">Email</label>
                            <div class="relative mt-1 flex items-center">
                                <span class="material-symbols-outlined pointer-events-none absolute left-3 text-[20px] text-light-on-surface-variant">mail</span>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    placeholder="nama@ft.univ-nusantara.ac.id"
                                    class="w-full rounded-base border border-light-outline-variant bg-light-surface-container-lowest py-2.5 pl-10 pr-gutter-md font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                                >
                            </div>
                            @error('email')
                                <p class="mt-1 font-body text-body-sm text-light-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div x-data="{ show: false }">
                            <label for="password" class="font-label text-label-md text-light-primary">Kata Sandi</label>
                            <div class="relative mt-1 flex items-center">
                                <span class="material-symbols-outlined pointer-events-none absolute left-3 text-[20px] text-light-on-surface-variant">lock</span>
                                <input
                                    id="password"
                                    name="password"
                                    :type="show ? 'text' : 'password'"
                                    required
                                    autocomplete="current-password"
                                    placeholder="••••••••"
                                    class="w-full rounded-base border border-light-outline-variant bg-light-surface-container-lowest py-2.5 pl-10 pr-12 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                                >
                                <button
                                    type="button"
                                    @click="show = ! show"
                                    :aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                    class="absolute right-2 flex h-8 w-8 items-center justify-center rounded-sm text-light-on-surface-variant transition-colors duration-state-change hover:bg-light-surface-container-low"
                                >
                                    <span class="material-symbols-outlined text-[20px]" x-text="show ? 'visibility_off' : 'visibility'">visibility</span>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1 font-body text-body-sm text-light-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded-sm border-light-outline-variant accent-light-secondary">
                            <span class="font-body text-body-sm text-light-on-surface-variant">Ingat saya di perangkat ini</span>
                        </label>

                        <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm rounded-base bg-light-secondary px-gutter-lg py-3 font-label text-label-lg text-light-on-secondary transition-colors duration-state-change hover:bg-light-secondary-container">
                            Masuk
                            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                        </button>

                        <p class="text-center font-body text-body-sm text-light-on-surface-variant">
                            Belum memiliki akun? Akun dibuat oleh administrator fakultas.
                            <span class="block text-light-primary">Tidak ada pendaftaran publik.</span>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
