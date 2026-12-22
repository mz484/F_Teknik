@extends('layouts.app')

@section('title', 'Kelola Laboratorium')

@section('content')
    <x-page-header
        eyebrow="Area Terbatas"
        title="Kelola Laboratorium"
        description="Tambah, ubah, cari, dan hapus laboratorium beserta penanggung jawabnya."
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Laboratorium']]"
    />

    <x-admin-nav />

    <section class="bg-light-surface-container-low">
        <div class="mx-auto max-w-7xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <x-admin.flash />

            <div class="flex flex-col gap-gutter-md lg:flex-row lg:items-center lg:justify-between">
                <form method="GET" action="{{ route('admin.laboratories.index') }}" class="flex flex-col gap-2 sm:flex-row sm:items-center">
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined pointer-events-none absolute left-3 text-[20px] text-light-on-surface-variant">search</span>
                        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama, lokasi, kepala lab..." class="field-input py-2 pl-10 sm:w-64" aria-label="Cari laboratorium">
                    </div>
                    <select name="study_program_id" class="field-input py-2 sm:w-56" aria-label="Filter program studi">
                        <option value="">Semua Program Studi</option>
                        @foreach ($studyPrograms as $studyProgram)
                            <option value="{{ $studyProgram->id }}" @selected($studyProgramId === $studyProgram->id)>{{ $studyProgram->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn-secondary px-gutter-md py-2">Terapkan</button>
                </form>

                <a href="{{ route('admin.laboratories.create') }}" class="btn-primary self-start lg:self-auto">
                    <span class="material-symbols-outlined text-[18px]">add</span>
                    Tambah Laboratorium
                </a>
            </div>

            <div class="mt-gutter-md overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left">
                        <thead class="bg-light-primary text-light-on-primary">
                            <tr>
                                <th scope="col" class="px-gutter-md py-3 font-label text-label-md">Laboratorium</th>
                                <th scope="col" class="px-gutter-md py-3 font-label text-label-md">Program Studi</th>
                                <th scope="col" class="px-gutter-md py-3 font-label text-label-md">Lokasi</th>
                                <th scope="col" class="px-gutter-md py-3 font-label text-label-md">Kapasitas</th>
                                <th scope="col" class="px-gutter-md py-3 font-label text-label-md">Jadwal</th>
                                <th scope="col" class="px-gutter-md py-3 text-right font-label text-label-md">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant">
                            @forelse ($laboratories as $laboratory)
                                <tr class="align-top">
                                    <td class="px-gutter-md py-3">
                                        <div class="flex items-center gap-3">
                                            <x-media :image="$laboratory->image_path" icon="science" ratio="h-12 w-16 shrink-0 rounded-base" />
                                            <div class="min-w-0">
                                                <p class="font-headline text-title-md text-light-primary">{{ $laboratory->name }}</p>
                                                <p class="truncate font-mono text-mono-md text-light-on-surface-variant">{{ $laboratory->slug }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-gutter-md py-3 font-body text-body-sm text-light-on-surface-variant">{{ $laboratory->studyProgram?->name }}</td>
                                    <td class="px-gutter-md py-3 font-body text-body-sm text-light-on-surface-variant">{{ $laboratory->location }}</td>
                                    <td class="px-gutter-md py-3 font-body text-body-sm tabular-nums text-light-on-surface-variant">{{ $laboratory->capacity }} orang</td>
                                    <td class="px-gutter-md py-3 font-body text-body-sm tabular-nums text-light-on-surface-variant">{{ $laboratory->schedules_count }}</td>
                                    <td class="whitespace-nowrap px-gutter-md py-3 text-right">
                                        <a href="{{ route('admin.laboratories.edit', $laboratory) }}" class="font-label text-label-md text-light-primary hover:text-light-secondary">Edit</a>
                                        <form method="POST" action="{{ route('admin.laboratories.destroy', $laboratory) }}" class="ml-2 inline" onsubmit="return confirm('Hapus laboratorium ini beserta jadwalnya?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-label text-label-md text-light-error hover:opacity-70">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-gutter-md py-10 text-center font-body text-body-md text-light-on-surface-variant">
                                        Belum ada laboratorium.
                                        <a href="{{ route('admin.laboratories.create') }}" class="font-label text-light-secondary">Tambah sekarang</a>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{ $laboratories->links('vendor.pagination.portal', ['unit' => 'laboratorium']) }}
        </div>
    </section>
@endsection
