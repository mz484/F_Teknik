@extends('layouts.app')

@section('title', 'Kelola Program Studi')

@section('content')
    <x-page-header
        eyebrow="Area Terbatas"
        title="Kelola Program Studi"
        description="Tambah, ubah, cari, dan hapus program studi."
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Program Studi']]"
    />

    <x-admin-nav />

    <section class="bg-light-surface-container-low">
        <div class="mx-auto max-w-7xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <x-admin.flash />

            <div class="flex flex-col gap-gutter-md sm:flex-row sm:items-center sm:justify-between">
                <form method="GET" action="{{ route('admin.study-programs.index') }}" class="relative flex items-center">
                    <span class="material-symbols-outlined pointer-events-none absolute left-3 text-[20px] text-light-on-surface-variant">search</span>
                    <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama, slug, atau deskripsi..." class="field-input py-2 pl-10 sm:w-80" aria-label="Cari program studi">
                </form>

                <a href="{{ route('admin.study-programs.create') }}" class="btn-primary self-start sm:self-auto">
                    <span class="material-symbols-outlined text-[18px]">add</span>
                    Tambah Program Studi
                </a>
            </div>

            <div class="mt-gutter-md overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left">
                        <thead class="bg-light-primary text-light-on-primary">
                            <tr>
                                <th scope="col" class="px-gutter-md py-3 font-label text-label-md">Program Studi</th>
                                <th scope="col" class="px-gutter-md py-3 font-label text-label-md">Jenjang</th>
                                <th scope="col" class="px-gutter-md py-3 font-label text-label-md">Laboratorium</th>
                                <th scope="col" class="px-gutter-md py-3 text-right font-label text-label-md">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant">
                            @forelse ($studyPrograms as $studyProgram)
                                <tr class="align-top">
                                    <td class="px-gutter-md py-3">
                                        <p class="font-headline text-title-md text-light-primary">{{ $studyProgram->name }}</p>
                                        <p class="font-mono text-mono-md text-light-on-surface-variant">{{ $studyProgram->slug }}</p>
                                    </td>
                                    <td class="px-gutter-md py-3"><x-badge variant="neutral">{{ $studyProgram->degree }}</x-badge></td>
                                    <td class="px-gutter-md py-3 font-body text-body-sm tabular-nums text-light-on-surface-variant">{{ $studyProgram->laboratories_count }} lab</td>
                                    <td class="whitespace-nowrap px-gutter-md py-3 text-right">
                                        <a href="{{ route('admin.study-programs.edit', $studyProgram) }}" class="font-label text-label-md text-light-primary hover:text-light-secondary">Edit</a>
                                        <form method="POST" action="{{ route('admin.study-programs.destroy', $studyProgram) }}" class="ml-2 inline" onsubmit="return confirm('Hapus program studi beserta laboratorium terkait?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-label text-label-md text-light-error hover:opacity-70">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-gutter-md py-10 text-center font-body text-body-md text-light-on-surface-variant">
                                        Belum ada program studi.
                                        <a href="{{ route('admin.study-programs.create') }}" class="font-label text-light-secondary">Tambah sekarang</a>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{ $studyPrograms->links('vendor.pagination.portal', ['unit' => 'program studi']) }}
        </div>
    </section>
@endsection
