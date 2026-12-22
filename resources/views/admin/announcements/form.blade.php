@extends('layouts.app')

@section('title', $announcement->exists ? 'Edit Pengumuman' : 'Tambah Pengumuman')

@section('content')
    <x-page-header
        eyebrow="Area Terbatas"
        :title="$announcement->exists ? 'Edit Pengumuman' : 'Tambah Pengumuman'"
        description="Isi pengumuman resmi, atur slug, dan waktu terbit."
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Pengumuman', 'url' => route('admin.announcements.index')], ['label' => $announcement->exists ? 'Edit' : 'Tambah']]"
    />

    <x-admin-nav />

    <section class="bg-light-surface-container-low">
        <div class="mx-auto max-w-4xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <x-admin.flash />

            <form
                method="POST"
                action="{{ $announcement->exists ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}"
                class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg shadow-sm md:p-gutter-xl"
            >
                @csrf
                @if ($announcement->exists)
                    @method('PUT')
                @endif

                <div class="grid gap-gutter-lg">
                    <x-form-field label="Judul" name="title" required>
                        <input id="title" name="title" type="text" value="{{ old('title', $announcement->title) }}" class="field-input" required autofocus>
                    </x-form-field>

                    <x-form-field label="Slug" name="slug" hint="Kosongkan untuk dibuat otomatis dari judul.">
                        <input id="slug" name="slug" type="text" value="{{ old('slug', $announcement->slug) }}" class="field-input font-mono">
                    </x-form-field>

                    <x-form-field label="Isi Pengumuman" name="content" required>
                        <textarea id="content" name="content" rows="10" class="field-input" required>{{ old('content', $announcement->content) }}</textarea>
                    </x-form-field>

                    <x-form-field label="Tanggal Terbit" name="published_at" hint="Kosongkan untuk menyimpan sebagai draf.">
                        <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $announcement->published_at?->format('Y-m-d\TH:i')) }}" class="field-input md:w-1/2">
                    </x-form-field>
                </div>

                <div class="mt-gutter-xl flex flex-wrap items-center justify-end gap-gutter-sm border-t border-light-outline-variant pt-gutter-md">
                    <a href="{{ route('admin.announcements.index') }}" class="btn-outline">Batal</a>
                    <button type="submit" class="btn-primary">
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection
