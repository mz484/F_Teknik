@extends('layouts.app')

@section('title', $studyProgram->exists ? 'Edit Program Studi' : 'Tambah Program Studi')

@section('content')
    <x-page-header
        eyebrow="Area Terbatas"
        :title="$studyProgram->exists ? 'Edit Program Studi' : 'Tambah Program Studi'"
        description="Atur identitas, jenjang, dan deskripsi program studi."
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Program Studi', 'url' => route('admin.study-programs.index')], ['label' => $studyProgram->exists ? 'Edit' : 'Tambah']]"
    />

    <x-admin-nav />

    <section class="bg-light-surface-container-low">
        <div class="mx-auto max-w-4xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <x-admin.flash />

            <form
                method="POST"
                action="{{ $studyProgram->exists ? route('admin.study-programs.update', $studyProgram) : route('admin.study-programs.store') }}"
                class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg shadow-sm md:p-gutter-xl"
            >
                @csrf
                @if ($studyProgram->exists)
                    @method('PUT')
                @endif

                <div class="grid gap-gutter-lg md:grid-cols-2">
                    <x-form-field label="Nama Program Studi" name="name" required>
                        <input id="name" name="name" type="text" value="{{ old('name', $studyProgram->name) }}" class="field-input" required autofocus>
                    </x-form-field>

                    <x-form-field label="Slug" name="slug" hint="Kosongkan untuk dibuat otomatis dari nama.">
                        <input id="slug" name="slug" type="text" value="{{ old('slug', $studyProgram->slug) }}" class="field-input font-mono">
                    </x-form-field>

                    <x-form-field label="Jenjang" name="degree" required hint="Contoh: S1, S2, S3, atau PPAr.">
                        <input id="degree" name="degree" type="text" value="{{ old('degree', $studyProgram->degree) }}" class="field-input" required>
                    </x-form-field>
                </div>

                <div class="mt-gutter-lg">
                    <x-form-field label="Deskripsi" name="description" required>
                        <textarea id="description" name="description" rows="6" class="field-input" required>{{ old('description', $studyProgram->description) }}</textarea>
                    </x-form-field>
                </div>

                <div class="mt-gutter-xl flex flex-wrap items-center justify-end gap-gutter-sm border-t border-light-outline-variant pt-gutter-md">
                    <a href="{{ route('admin.study-programs.index') }}" class="btn-outline">Batal</a>
                    <button type="submit" class="btn-primary">
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection
