@extends('layouts.app')

@section('title', $labSchedule->exists ? 'Edit Jadwal Pinjam' : 'Tambah Jadwal Pinjam')

@section('content')
    <x-page-header
        eyebrow="Area Terbatas"
        :title="$labSchedule->exists ? 'Edit Jadwal Pinjam' : 'Tambah Jadwal Pinjam'"
        description="Jadwal harus berada dalam satu hari dan tidak bentrok dengan peminjaman lain pada laboratorium yang sama."
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Jadwal Pinjam', 'url' => route('admin.lab-schedules.index')], ['label' => $labSchedule->exists ? 'Edit' : 'Tambah']]"
    />

    <x-admin-nav />

    <section class="bg-light-surface-container-low">
        <div class="mx-auto max-w-4xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <x-admin.flash />

            <form
                method="POST"
                action="{{ $labSchedule->exists ? route('admin.lab-schedules.update', $labSchedule) : route('admin.lab-schedules.store') }}"
                class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg shadow-sm md:p-gutter-xl"
            >
                @csrf
                @if ($labSchedule->exists)
                    @method('PUT')
                @endif

                <div class="grid gap-gutter-lg md:grid-cols-2">
                    <x-form-field label="Laboratorium" name="laboratory_id" required>
                        <select id="laboratory_id" name="laboratory_id" class="field-input" required>
                            <option value="">Pilih laboratorium</option>
                            @foreach ($laboratories as $laboratory)
                                <option value="{{ $laboratory->id }}" @selected((int) old('laboratory_id', $labSchedule->laboratory_id) === $laboratory->id)>{{ $laboratory->name }}</option>
                            @endforeach
                        </select>
                    </x-form-field>

                    <x-form-field label="Kegiatan / Mata Kuliah" name="activity" required>
                        <input id="activity" name="activity" type="text" value="{{ old('activity', $labSchedule->activity) }}" class="field-input" required autofocus>
                    </x-form-field>

                    <x-form-field label="Nama Peminjam / Penanggung Jawab" name="borrower_name" required>
                        <input id="borrower_name" name="borrower_name" type="text" value="{{ old('borrower_name', $labSchedule->borrower_name) }}" class="field-input" required>
                    </x-form-field>

                    <x-form-field label="Tanggal" name="date" required>
                        <input id="date" name="date" type="date" value="{{ old('date', $labSchedule->date?->format('Y-m-d')) }}" class="field-input" required>
                    </x-form-field>

                    <x-form-field label="Jam Mulai" name="start_time" required>
                        <input id="start_time" name="start_time" type="time" value="{{ old('start_time', $labSchedule->start_time ? str()->substr($labSchedule->start_time, 0, 5) : '') }}" class="field-input" required>
                    </x-form-field>

                    <x-form-field label="Jam Selesai" name="end_time" required hint="Harus setelah jam mulai.">
                        <input id="end_time" name="end_time" type="time" value="{{ old('end_time', $labSchedule->end_time ? str()->substr($labSchedule->end_time, 0, 5) : '') }}" class="field-input" required>
                    </x-form-field>

                    <x-form-field label="Status" name="status" required>
                        <select id="status" name="status" class="field-input" required>
                            @foreach (App\Models\LabSchedule::statusLabels() as $value => $label)
                                <option value="{{ $value }}" @selected(old('status', $labSchedule->status ?? App\Models\LabSchedule::STATUS_PENDING) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </x-form-field>
                </div>

                <div class="mt-gutter-xl flex flex-wrap items-center justify-end gap-gutter-sm border-t border-light-outline-variant pt-gutter-md">
                    <a href="{{ route('admin.lab-schedules.index') }}" class="btn-outline">Batal</a>
                    <button type="submit" class="btn-primary">
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection
