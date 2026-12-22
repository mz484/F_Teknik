@extends('layouts.app')

@section('title', 'Kelola Berita')

@section('content')
    <x-page-header
        eyebrow="Area Terbatas"
        title="Kelola Berita"
        description="Tambah, ubah, cari, dan hapus berita fakultas."
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Berita']]"
    />

    <x-admin-nav />

    <section class="bg-light-surface-container-low">
        <div class="mx-auto max-w-7xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <x-admin.flash />

            <div class="flex flex-col gap-gutter-md sm:flex-row sm:items-center sm:justify-between">
                <form method="GET" action="{{ route('admin.posts.index') }}" class="relative flex items-center">
                    <span class="material-symbols-outlined pointer-events-none absolute left-3 text-[20px] text-light-on-surface-variant">search</span>
                    <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul, slug, atau isi..." class="field-input py-2 pl-10 sm:w-80" aria-label="Cari berita">
                </form>

                <a href="{{ route('admin.posts.create') }}" class="btn-primary self-start sm:self-auto">
                    <span class="material-symbols-outlined text-[18px]">add</span>
                    Tambah Berita
                </a>
            </div>

            <div class="mt-gutter-md overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left">
                        <thead class="bg-light-primary text-light-on-primary">
                            <tr>
                                <th scope="col" class="px-gutter-md py-3 font-label text-label-md">Berita</th>
                                <th scope="col" class="px-gutter-md py-3 font-label text-label-md">Status</th>
                                <th scope="col" class="px-gutter-md py-3 font-label text-label-md">Terbit</th>
                                <th scope="col" class="px-gutter-md py-3 text-right font-label text-label-md">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant">
                            @forelse ($posts as $post)
                                <tr class="align-top">
                                    <td class="px-gutter-md py-3">
                                        <div class="flex items-center gap-3">
                                            <x-media :image="$post->image_path" icon="newspaper" ratio="h-12 w-16 shrink-0 rounded-base" />
                                            <div class="min-w-0">
                                                <p class="font-headline text-title-md text-light-primary">{{ $post->title }}</p>
                                                <p class="truncate font-mono text-mono-md text-light-on-surface-variant">{{ $post->slug }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-gutter-md py-3">
                                        @if ($post->published_at && $post->published_at->isPast())
                                            <x-badge variant="success">Terbit</x-badge>
                                        @else
                                            <x-badge variant="neutral">Draf</x-badge>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-gutter-md py-3 font-body text-body-sm tabular-nums text-light-on-surface-variant">
                                        {{ $post->published_at?->locale('id')->translatedFormat('j M Y') ?? '—' }}
                                    </td>
                                    <td class="whitespace-nowrap px-gutter-md py-3 text-right">
                                        <a href="{{ route('admin.posts.edit', $post) }}" class="font-label text-label-md text-light-primary hover:text-light-secondary">Edit</a>
                                        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" class="ml-2 inline" onsubmit="return confirm('Hapus berita ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-label text-label-md text-light-error hover:opacity-70">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-gutter-md py-10 text-center font-body text-body-md text-light-on-surface-variant">
                                        Belum ada berita.
                                        <a href="{{ route('admin.posts.create') }}" class="font-label text-light-secondary">Tambah sekarang</a>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{ $posts->links('vendor.pagination.portal', ['unit' => 'berita']) }}
        </div>
    </section>
@endsection
