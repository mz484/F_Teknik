@extends('layouts.app')

@section('title', 'Dashboard')
@section('description', 'Dashboard area terbatas Fakultas Teknik Universitas Nusantara.')

@section('content')
    <x-page-header
        eyebrow="Area Terbatas"
        title="Dashboard"
        description="Ringkasan konten dan akses cepat sesuai peran akun Anda."
        :breadcrumbs="[['label' => 'Dashboard']]"
    />

    <x-admin-nav />

    <section class="bg-light-surface-container-low">
        <div class="mx-auto max-w-7xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <div class="flex flex-col gap-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="font-label text-label-md uppercase tracking-[0.18em] text-light-secondary">Selamat datang</p>
                    <h2 class="mt-1 font-headline text-headline-sm text-light-primary">{{ auth()->user()->name }}</h2>
                    <p class="mt-1 font-body text-body-md text-light-on-surface-variant">
                        Anda masuk sebagai
                        <span class="font-label text-light-primary">{{ ucfirst(auth()->user()->role) }}</span>.
                    </p>
                </div>
                <x-badge variant="accent">{{ ucfirst(auth()->user()->role) }}</x-badge>
            </div>

            <div class="mt-gutter-lg grid grid-cols-2 gap-gutter-md lg:grid-cols-5">
                @foreach ($stats as $stat)
                    <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-md">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-display text-headline-md tabular-nums text-light-primary">{{ $stat['value'] }}</span>
                            <span class="material-symbols-outlined text-[22px] text-light-secondary">{{ $stat['icon'] }}</span>
                        </div>
                        <p class="mt-1 font-label text-label-md text-light-on-surface-variant">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-gutter-lg grid gap-gutter-md md:grid-cols-2">
                @can('viewAny', App\Models\User::class)
                    <a href="{{ route('admin.users.index') }}" class="group rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg transition-shadow duration-state-change hover:shadow-md">
                        <span class="flex h-11 w-11 items-center justify-center rounded-base bg-light-primary text-light-on-primary">
                            <span class="material-symbols-outlined text-[24px]">group</span>
                        </span>
                        <h3 class="mt-4 font-headline text-title-lg text-light-primary">Manajemen Pengguna</h3>
                        <p class="mt-1 font-body text-body-md text-light-on-surface-variant">Kelola akun admin dan editor, termasuk penugasan peran akses.</p>
                        <span class="mt-3 inline-flex items-center gap-1 font-label text-label-md text-light-secondary">
                            Buka menu
                            <span class="material-symbols-outlined text-[16px] transition-transform duration-state-change group-hover:translate-x-0.5">arrow_forward</span>
                        </span>
                    </a>
                @endcan

                <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
                    <span class="flex h-11 w-11 items-center justify-center rounded-base bg-accent-soft text-on-accent-soft">
                        <span class="material-symbols-outlined text-[24px]">verified_user</span>
                    </span>
                    <h3 class="mt-4 font-headline text-title-lg text-light-primary">Hak Akses Anda</h3>
                    <p class="mt-1 font-body text-body-md text-light-on-surface-variant">
                        @if (auth()->user()->isAdmin())
                            Admin memiliki akses ke seluruh modul, termasuk manajemen pengguna.
                        @else
                            Editor dapat mengelola berita dan pengumuman. Modul lain memerlukan peran admin.
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
