@extends('layouts.app')

@section('title', 'Kelola Fasilitas')

@section('content')
    <x-page-header
        eyebrow="Area Terbatas"
        title="Kelola Fasilitas"
        description="Tambah, ubah, cari, dan hapus fasilitas fakultas."
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Fasilitas']]"
    />

    <x-admin-nav />

    <section class="bg-light-surface-container-low">
        <div class="mx-auto max-w-7xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <x-admin.flash />

            <div class="flex flex-col gap-gutter-md sm:flex-row sm:items-center sm:justify-between">
                <form method="GET" action="{{ route('admin.facilities.index') }}" class="relative flex items-center">
                    <span class="material-symbols-outlined pointer-events-none absolute left-3 text-[20px] text-light-on-surface-variant">search</span>
                    <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama atau deskripsi..." class="field-input py-2 pl-10 sm:w-80" aria-label="Cari fasilitas">
                </form>

                <a href="{{ route('admin.facilities.create') }}" class="btn-primary self-start sm:self-auto">
                    <span class="material-symbols-outlined text-[18px]">add</span>
                    Tambah Fasilitas
                </a>
            </div>

            <div class="mt-gutter-md overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left">
                        <thead class="bg-light-primary text-light-on-primary">
                            <tr>
                                <th scope="col" class="px-gutter-md py-3 font-label text-label-md">Fasilitas</th>
                                <th scope="col" class="px-gutter-md py-3 font-label text-label-md">Deskripsi</th>
                                <th scope="col" class="px-gutter-md py-3 text-right font-label text-label-md">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant">
                            @forelse ($facilities as $facility)
                                <tr class="align-top">
                                    <td class="px-gutter-md py-3">
                                        <div class="flex items-center gap-3">
                                            <x-media :image="$facility->image_path" icon="domain" ratio="h-12 w-16 shrink-0 rounded-base" />
                                            <p class="font-headline text-title-md text-light-primary">{{ $facility->name }}</p>
                                        </div>
                                    </td>
                                    <td class="px-gutter-md py-3 font-body text-body-sm text-light-on-surface-variant">{{ str()->limit($facility->description, 120) }}</td>
                                    <td class="whitespace-nowrap px-gutter-md py-3 text-right">
                                        <a href="{{ route('admin.facilities.edit', $facility) }}" class="font-label text-label-md text-light-primary hover:text-light-secondary">Edit</a>
                                        <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" class="ml-2 inline" onsubmit="return confirm('Hapus fasilitas ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-label text-label-md text-light-error hover:opacity-70">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-gutter-md py-10 text-center font-body text-body-md text-light-on-surface-variant">
                                        Belum ada fasilitas.
                                        <a href="{{ route('admin.facilities.create') }}" class="font-label text-light-secondary">Tambah sekarang</a>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{ $facilities->links('vendor.pagination.portal', ['unit' => 'fasilitas']) }}
        </div>
    </section>
@endsection
