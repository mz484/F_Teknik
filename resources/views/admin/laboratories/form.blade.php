@extends('layouts.app')

@section('title', $laboratory->exists ? 'Edit Laboratorium' : 'Tambah Laboratorium')

@section('content')
    <x-page-header
        eyebrow="Area Terbatas"
        :title="$laboratory->exists ? 'Edit Laboratorium' : 'Tambah Laboratorium'"
        description="Atur program studi, identitas, kapasitas, dan gambar laboratorium."
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Laboratorium', 'url' => route('admin.laboratories.index')], ['label' => $laboratory->exists ? 'Edit' : 'Tambah']]"
    />

    <x-admin-nav />

    <section class="bg-light-surface-container-low">
        <div class="mx-auto max-w-4xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <x-admin.flash />

            <form
                method="POST"
                action="{{ $laboratory->exists ? route('admin.laboratories.update', $laboratory) : route('admin.laboratories.store') }}"
                enctype="multipart/form-data"
                class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg shadow-sm md:p-gutter-xl"
            >
                @csrf
                @if ($laboratory->exists)
                    @method('PUT')
                @endif

                <div class="grid gap-gutter-lg md:grid-cols-2">
                    <x-form-field label="Program Studi" name="study_program_id" required>
                        <select id="study_program_id" name="study_program_id" class="field-input" required>
                            <option value="">Pilih program studi</option>
                            @foreach ($studyPrograms as $studyProgram)
                                <option value="{{ $studyProgram->id }}" @selected((int) old('study_program_id', $laboratory->study_program_id) === $studyProgram->id)>{{ $studyProgram->name }}</option>
                            @endforeach
                        </select>
                    </x-form-field>

                    <x-form-field label="Nama Laboratorium" name="name" required>
                        <input id="name" name="name" type="text" value="{{ old('name', $laboratory->name) }}" class="field-input" required autofocus>
                    </x-form-field>

                    <x-form-field label="Slug" name="slug" hint="Kosongkan untuk dibuat otomatis dari nama.">
                        <input id="slug" name="slug" type="text" value="{{ old('slug', $laboratory->slug) }}" class="field-input font-mono">
                    </x-form-field>

                    <x-form-field label="Lokasi" name="location" required hint="Contoh: Gedung A Lt. 3.">
                        <input id="location" name="location" type="text" value="{{ old('location', $laboratory->location) }}" class="field-input" required>
                    </x-form-field>

                    <x-form-field label="Kapasitas" name="capacity" required>
                        <input id="capacity" name="capacity" type="number" min="1" max="1000" value="{{ old('capacity', $laboratory->capacity) }}" class="field-input" required>
                    </x-form-field>

                    <x-form-field label="Kepala Laboratorium" name="head_name" required>
                        <input id="head_name" name="head_name" type="text" value="{{ old('head_name', $laboratory->head_name) }}" class="field-input" required>
                    </x-form-field>
                </div>

                <div class="mt-gutter-lg grid gap-gutter-lg">
                    <x-form-field label="Deskripsi" name="description" required>
                        <textarea id="description" name="description" rows="5" class="field-input" required>{{ old('description', $laboratory->description) }}</textarea>
                    </x-form-field>

                    <x-form-field label="Gambar" name="image" hint="JPG, PNG, atau WebP. Maksimal 2 MB.">
                        @if ($laboratory->image_path)
                            <div class="mb-2 flex items-center gap-3">
                                <x-media :image="$laboratory->image_path" ratio="h-16 w-24 rounded-base" />
                                <span class="font-body text-body-sm text-light-on-surface-variant">Gambar saat ini</span>
                            </div>
                        @endif
                        <input id="image" name="image" type="file" accept="image/*" class="field-input file:mr-3 file:rounded-base file:border-0 file:bg-light-surface-container file:px-3 file:py-1.5 file:font-label file:text-label-md file:text-light-primary">
                    </x-form-field>
                </div>

                <div class="mt-gutter-xl flex flex-wrap items-center justify-end gap-gutter-sm border-t border-light-outline-variant pt-gutter-md">
                    <a href="{{ route('admin.laboratories.index') }}" class="btn-outline">Batal</a>
                    <button type="submit" class="btn-primary">
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection
