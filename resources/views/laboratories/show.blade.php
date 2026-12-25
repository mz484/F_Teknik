@extends('layouts.app')

@section('title', $laboratory->name)
@section('description', str($laboratory->description)->limit(160))

@section('content')
    <header class="border-b border-light-outline-variant bg-light-surface-container-lowest py-6">
        <div class="mx-auto max-w-7xl px-page-margin-mobile md:px-page-margin">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-xs text-light-on-surface-variant">
                <a href="{{ route('home') }}" class="font-body text-body-sm transition-colors duration-state-change hover:text-light-primary">Beranda</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <a href="{{ route('laboratories.index') }}" class="font-body text-body-sm transition-colors duration-state-change hover:text-light-primary">Direktori Laboratorium</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <span class="font-label text-label-md text-light-primary">{{ $laboratory->name }}</span>
            </nav>

            <div class="mt-4 flex flex-col gap-gutter-lg lg:flex-row lg:items-end lg:justify-between">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex flex-wrap items-center gap-gutter-sm">
                        <span class="font-mono text-mono-md text-light-on-surface-variant">{{ $laboratory->labCode() }}</span>
                        <x-badge :variant="$laboratory->availabilityBadgeVariant()">{{ $laboratory->availabilityStatus() }}</x-badge>
                    </div>
                    <h1 class="font-display text-display-md-mobile text-light-primary md:text-display-md">{{ $laboratory->name }}</h1>
                </div>

                <a href="#jadwal" class="inline-flex w-full items-center justify-center gap-gutter-xs rounded bg-light-secondary px-gutter-lg py-3 font-label text-label-lg text-light-on-secondary transition-colors duration-state-change hover:bg-light-secondary-container sm:w-auto">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">event_available</span>
                    Ajukan Peminjaman Lab
                </a>
            </div>
        </div>
    </header>

    <section class="bg-light-surface py-10">
        <div class="mx-auto max-w-7xl px-page-margin-mobile md:px-page-margin">
            <div class="grid grid-cols-1 gap-gutter-xl lg:grid-cols-12">
                <div class="flex flex-col gap-gutter-lg lg:col-span-7">
                    <x-media :image="$laboratory->displayImage()" icon="science" :label="$laboratory->name" ratio="aspect-[16/9]" :alt="$laboratory->name" class="rounded-md border border-light-outline-variant" />

                    <div class="flex flex-col gap-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
                        <h2 class="font-headline text-headline-sm text-light-primary">Deskripsi &amp; Fasilitas Perangkat</h2>
                        <p class="font-body text-body-md text-pretty text-light-on-surface-variant">{{ $laboratory->description }}</p>

                        <div class="grid grid-cols-1 gap-gutter-md pt-gutter-xs sm:grid-cols-2">
                            <div class="flex items-start gap-gutter-sm rounded bg-light-surface-container-low p-gutter-md">
                                <span class="material-symbols-outlined mt-0.5 shrink-0 text-[20px] text-light-secondary" aria-hidden="true">desktop_windows</span>
                                <div class="flex flex-col">
                                    <span class="font-label text-label-md text-light-primary">Kapasitas Kerja</span>
                                    <span class="font-body text-body-sm text-light-on-surface-variant">{{ $laboratory->capacity }} workstation/kursi untuk praktikum dan riset</span>
                                </div>
                            </div>
                            <div class="flex items-start gap-gutter-sm rounded bg-light-surface-container-low p-gutter-md">
                                <span class="material-symbols-outlined mt-0.5 shrink-0 text-[20px] text-light-secondary" aria-hidden="true">verified_user</span>
                                <div class="flex flex-col">
                                    <span class="font-label text-label-md text-light-primary">Pendampingan Lab</span>
                                    <span class="font-body text-body-sm text-light-on-surface-variant">Didampingi kepala lab dan laboran sesuai SOP fakultas</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <aside class="flex flex-col gap-gutter-lg lg:col-span-5">
                    <div class="flex flex-col gap-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
                        <h2 class="font-headline text-headline-sm text-light-primary">Informasi Laboratorium</h2>
                        <dl class="divide-y divide-light-outline-variant">
                            <div class="flex items-center justify-between gap-gutter-md py-3">
                                <dt class="font-body text-body-md text-light-on-surface-variant">Program Studi</dt>
                                <dd class="font-label text-label-lg text-light-primary">{{ $laboratory->studyProgram?->name ?? '-' }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-gutter-md py-3">
                                <dt class="font-body text-body-md text-light-on-surface-variant">Lokasi Ruang</dt>
                                <dd class="font-label text-label-lg text-light-primary">{{ $laboratory->location }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-gutter-md py-3">
                                <dt class="font-body text-body-md text-light-on-surface-variant">Kapasitas Maksimal</dt>
                                <dd class="font-label text-label-lg tabular-nums text-light-primary">{{ $laboratory->capacity }} Mahasiswa</dd>
                            </div>
                            <div class="flex items-center justify-between gap-gutter-md py-3">
                                <dt class="font-body text-body-md text-light-on-surface-variant">Kepala Lab</dt>
                                <dd class="font-label text-label-lg text-light-primary">{{ $laboratory->head_name }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-gutter-md py-3">
                                <dt class="font-body text-body-md text-light-on-surface-variant">Kode Laboratorium</dt>
                                <dd class="font-mono text-mono-md text-light-primary">{{ $laboratory->labCode() }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-gutter-md py-3">
                                <dt class="font-body text-body-md text-light-on-surface-variant">Jam Operasional</dt>
                                <dd class="font-label text-label-lg text-light-primary">Senin - Jumat, 08.00 - 16.00</dd>
                            </div>
                        </dl>

                        <a href="#jadwal" class="inline-flex w-full items-center justify-center gap-gutter-xs rounded border border-light-outline-variant bg-light-surface-container-low px-gutter-lg py-2.5 font-label text-label-lg text-light-primary transition-colors duration-state-change hover:bg-light-surface-container">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">description</span>
                            <span>Unduh Tata Tertib &amp; SOP Lab</span>
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <section id="jadwal" class="border-t border-light-outline-variant bg-light-surface-container-low py-10">
        <div class="mx-auto max-w-7xl px-page-margin-mobile md:px-page-margin">
            <div class="flex flex-col gap-gutter-lg">
                <div class="flex flex-wrap items-end justify-between gap-gutter-lg">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md text-light-secondary">Agenda Penggunaan Ruang</span>
                        <h2 class="font-headline text-headline-lg text-light-primary">Jadwal Peminjaman Laboratorium</h2>
                    </div>

                    <form method="GET" action="{{ route('laboratories.show', $laboratory) }}" class="flex flex-wrap items-center gap-gutter-sm rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-2">
                        <div class="flex items-center gap-gutter-xs pl-2">
                            <span class="material-symbols-outlined text-[18px] text-light-primary" aria-hidden="true">calendar_today</span>
                            <label for="schedule-date-filter" class="font-label text-label-md text-light-primary">Filter Tanggal:</label>
                            <input id="schedule-date-filter" name="tanggal" type="date" value="{{ $dateValue }}" class="rounded border border-light-outline-variant bg-light-surface-container-low px-3 py-1.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                        </div>
                        <div class="hidden h-6 w-px bg-light-outline-variant md:block"></div>
                        <div class="flex flex-wrap items-center gap-1.5" role="group" aria-label="Pilih cepat tanggal jadwal">
                            <a href="{{ route('laboratories.show', $laboratory) }}#jadwal" class="rounded px-3 py-1.5 font-label text-label-md transition-colors duration-state-change {{ $dateValue ? 'bg-light-surface-container text-light-on-surface-variant hover:bg-light-surface-container-high' : 'bg-light-primary text-light-on-primary' }}">Semua</a>
                            @foreach ($suggestedDates as $suggestedDate)
                                @php $dateObj = \Illuminate\Support\Carbon::parse($suggestedDate); @endphp
                                <a href="{{ route('laboratories.show', ['laboratory' => $laboratory, 'tanggal' => $suggestedDate]) }}#jadwal" class="rounded px-3 py-1.5 font-label text-label-md tabular-nums transition-colors duration-state-change {{ $dateValue === $suggestedDate ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container text-light-on-surface-variant hover:bg-light-surface-container-high' }}">
                                    {{ $dateObj->locale('id')->translatedFormat('j M') }}
                                </a>
                            @endforeach
                            <button type="submit" class="rounded bg-light-primary px-3 py-1.5 font-label text-label-md text-light-on-primary transition-colors duration-state-change hover:bg-light-primary-container md:hidden">Terapkan</button>
                        </div>
                    </form>
                </div>

                <div class="hidden overflow-x-auto rounded-md border border-light-outline-variant bg-light-surface-container-lowest shadow-sm md:block">
                    <table class="w-full border-collapse text-left">
                        <thead>
                            <tr class="bg-light-primary text-light-on-primary">
                                <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md">Tanggal</th>
                                <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md">Waktu</th>
                                <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md">Kegiatan / Mata Kuliah</th>
                                <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md">Peminjam / Penanggung Jawab</th>
                                <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant">
                            @forelse ($schedules as $schedule)
                                @php
                                    $statusVariant = match ($schedule->status) {
                                        \App\Models\LabSchedule::STATUS_ONGOING => 'warning',
                                        \App\Models\LabSchedule::STATUS_APPROVED => 'accent',
                                        \App\Models\LabSchedule::STATUS_REJECTED => 'error',
                                        \App\Models\LabSchedule::STATUS_COMPLETED => 'neutral',
                                        default => 'neutral',
                                    };
                                @endphp
                                <tr class="transition-colors duration-state-change hover:bg-light-surface-container-low">
                                    <td class="px-gutter-lg py-4 font-body text-body-md tabular-nums text-light-primary">{{ $schedule->date->locale('id')->translatedFormat('j M Y') }}</td>
                                    <td class="px-gutter-lg py-4 font-mono text-mono-md tabular-nums text-light-on-surface">{{ \Illuminate\Support\Carbon::parse($schedule->start_time)->format('H.i') }} - {{ \Illuminate\Support\Carbon::parse($schedule->end_time)->format('H.i') }} WIB</td>
                                    <td class="px-gutter-lg py-4 font-label text-label-lg text-light-primary">{{ $schedule->activity }}</td>
                                    <td class="px-gutter-lg py-4 font-body text-body-md text-light-on-surface-variant">{{ $schedule->borrower_name }}</td>
                                    <td class="px-gutter-lg py-4"><x-badge :variant="$statusVariant" class="px-2.5 py-1">{{ $schedule->statusLabel() }}</x-badge></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-gutter-lg py-8 text-center font-body text-body-md text-light-on-surface-variant">
                                        {{ $dateValue ? 'Tidak ada jadwal pada tanggal yang dipilih.' : 'Belum ada jadwal peminjaman untuk laboratorium ini.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="flex flex-col gap-gutter-sm md:hidden">
                    @forelse ($schedules as $schedule)
                        @php
                            $statusVariant = match ($schedule->status) {
                                \App\Models\LabSchedule::STATUS_ONGOING => 'warning',
                                \App\Models\LabSchedule::STATUS_APPROVED => 'accent',
                                \App\Models\LabSchedule::STATUS_REJECTED => 'error',
                                \App\Models\LabSchedule::STATUS_COMPLETED => 'neutral',
                                default => 'neutral',
                            };
                        @endphp
                        <article class="flex flex-col gap-gutter-sm rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-md">
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <span class="font-body text-body-sm tabular-nums text-light-primary">{{ $schedule->date->locale('id')->translatedFormat('j M Y') }}</span>
                                <x-badge :variant="$statusVariant">{{ $schedule->statusLabel() }}</x-badge>
                            </div>
                            <h3 class="font-label text-label-lg text-light-primary">{{ $schedule->activity }}</h3>
                            <p class="font-mono text-mono-md tabular-nums text-light-on-surface">{{ \Illuminate\Support\Carbon::parse($schedule->start_time)->format('H.i') }} - {{ \Illuminate\Support\Carbon::parse($schedule->end_time)->format('H.i') }} WIB</p>
                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $schedule->borrower_name }}</p>
                        </article>
                    @empty
                        <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg text-center font-body text-body-md text-light-on-surface-variant">
                            {{ $dateValue ? 'Tidak ada jadwal pada tanggal yang dipilih.' : 'Belum ada jadwal peminjaman untuk laboratorium ini.' }}
                        </div>
                    @endforelse
                </div>

                <p class="font-body text-body-sm text-light-on-surface-variant">
                    <span class="font-label text-label-md text-light-primary">Catatan:</span> Pengajuan peminjaman diproses oleh admin laboratorium pada hari kerja. Hubungi laboran untuk kebutuhan mendesak.
                </p>
            </div>
        </div>
    </section>
@endsection
