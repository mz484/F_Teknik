@extends('layouts.app')

@section('title', 'Kelola Jadwal Pinjam')

@section('content')
    <x-page-header
        eyebrow="Area Terbatas"
        title="Kelola Jadwal Pinjam"
        description="Kelola peminjaman laboratorium: jadwal, peminjam, dan status persetujuan."
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Jadwal Pinjam']]"
    />

    <x-admin-nav />

    <section class="bg-light-surface-container-low">
        <div class="mx-auto max-w-7xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <x-admin.flash />

            <div class="flex flex-col gap-gutter-md lg:flex-row lg:items-center lg:justify-between">
                <form method="GET" action="{{ route('admin.lab-schedules.index') }}" class="flex flex-col gap-2 sm:flex-row sm:items-center">
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined pointer-events-none absolute left-3 text-[20px] text-light-on-surface-variant">search</span>
                        <input type="search" name="q" value="{{ $search }}" placeholder="Cari kegiatan atau peminjam..." class="field-input py-2 pl-10 sm:w-60" aria-label="Cari jadwal">
                    </div>
                    <select name="laboratory_id" class="field-input py-2 sm:w-52" aria-label="Filter laboratorium">
                        <option value="">Semua Laboratorium</option>
                        @foreach ($laboratories as $laboratory)
                            <option value="{{ $laboratory->id }}" @selected($laboratoryId === $laboratory->id)>{{ $laboratory->name }}</option>
                        @endforeach
                    </select>
                    <input type="date" name="date" value="{{ $date }}" class="field-input py-2 sm:w-44" aria-label="Filter tanggal">
                    <button type="submit" class="btn-secondary px-gutter-md py-2">Terapkan</button>
                </form>

                <a href="{{ route('admin.lab-schedules.create') }}" class="btn-primary self-start lg:self-auto">
                    <span class="material-symbols-outlined text-[18px]">add</span>
                    Tambah Jadwal
                </a>
            </div>

            <div class="mt-gutter-md overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left">
                        <thead class="bg-light-primary text-light-on-primary">
                            <tr>
                                <th scope="col" class="px-gutter-md py-3 font-label text-label-md">Kegiatan</th>
                                <th scope="col" class="px-gutter-md py-3 font-label text-label-md">Laboratorium</th>
                                <th scope="col" class="px-gutter-md py-3 font-label text-label-md">Tanggal & Waktu</th>
                                <th scope="col" class="px-gutter-md py-3 font-label text-label-md">Peminjam</th>
                                <th scope="col" class="px-gutter-md py-3 font-label text-label-md">Status</th>
                                <th scope="col" class="px-gutter-md py-3 text-right font-label text-label-md">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant">
                            @forelse ($schedules as $schedule)
                                @php
                                    $statusVariant = match ($schedule->status) {
                                        App\Models\LabSchedule::STATUS_APPROVED => 'success',
                                        App\Models\LabSchedule::STATUS_ONGOING => 'accent',
                                        App\Models\LabSchedule::STATUS_REJECTED => 'error',
                                        App\Models\LabSchedule::STATUS_COMPLETED => 'neutral',
                                        default => 'warning',
                                    };
                                @endphp
                                <tr class="align-top">
                                    <td class="px-gutter-md py-3 font-headline text-title-md text-light-primary">{{ $schedule->activity }}</td>
                                    <td class="px-gutter-md py-3 font-body text-body-sm text-light-on-surface-variant">{{ $schedule->laboratory?->name }}</td>
                                    <td class="whitespace-nowrap px-gutter-md py-3 font-mono text-mono-md text-light-on-surface-variant">
                                        {{ $schedule->date?->locale('id')->translatedFormat('j M Y') }}<br>
                                        {{ str()->substr($schedule->start_time, 0, 5) }}–{{ str()->substr($schedule->end_time, 0, 5) }}
                                    </td>
                                    <td class="px-gutter-md py-3 font-body text-body-sm text-light-on-surface-variant">{{ $schedule->borrower_name }}</td>
                                    <td class="px-gutter-md py-3"><x-badge :variant="$statusVariant">{{ $schedule->statusLabel() }}</x-badge></td>
                                    <td class="whitespace-nowrap px-gutter-md py-3 text-right">
                                        <a href="{{ route('admin.lab-schedules.edit', $schedule) }}" class="font-label text-label-md text-light-primary hover:text-light-secondary">Edit</a>
                                        <form method="POST" action="{{ route('admin.lab-schedules.destroy', $schedule) }}" class="ml-2 inline" onsubmit="return confirm('Hapus jadwal ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-label text-label-md text-light-error hover:opacity-70">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-gutter-md py-10 text-center font-body text-body-md text-light-on-surface-variant">
                                        Belum ada jadwal peminjaman.
                                        <a href="{{ route('admin.lab-schedules.create') }}" class="font-label text-light-secondary">Tambah sekarang</a>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{ $schedules->links('vendor.pagination.portal', ['unit' => 'jadwal']) }}
        </div>
    </section>
@endsection
