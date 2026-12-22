@extends('layouts.app')

@section('title', $post->exists ? 'Edit Berita' : 'Tambah Berita')

@section('content')
    <x-page-header
        eyebrow="Area Terbatas"
        :title="$post->exists ? 'Edit Berita' : 'Tambah Berita'"
        description="Isi konten berita, atur slug, gambar, dan waktu terbit."
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Berita', 'url' => route('admin.posts.index')], ['label' => $post->exists ? 'Edit' : 'Tambah']]"
    />

    <x-admin-nav />

    <section class="bg-light-surface-container-low">
        <div class="mx-auto max-w-4xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <x-admin.flash />

            <form
                method="POST"
                action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
                enctype="multipart/form-data"
                class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg shadow-sm md:p-gutter-xl"
            >
                @csrf
                @if ($post->exists)
                    @method('PUT')
                @endif

                <div class="grid gap-gutter-lg">
                    <x-form-field label="Judul" name="title" required>
                        <input id="title" name="title" type="text" value="{{ old('title', $post->title) }}" class="field-input" required autofocus>
                    </x-form-field>

                    <x-form-field label="Slug" name="slug" hint="Kosongkan untuk dibuat otomatis dari judul.">
                        <input id="slug" name="slug" type="text" value="{{ old('slug', $post->slug) }}" class="field-input font-mono">
                    </x-form-field>

                    <x-form-field label="Isi Berita" name="content" required>
                        <textarea id="content" name="content" rows="12" class="field-input" required>{{ old('content', $post->content) }}</textarea>
                    </x-form-field>

                    <div class="grid gap-gutter-lg md:grid-cols-2">
                        <x-form-field label="Tanggal Terbit" name="published_at" hint="Kosongkan untuk menyimpan sebagai draf.">
                            <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}" class="field-input">
                        </x-form-field>

                        <x-form-field label="Gambar" name="image" hint="JPG, PNG, atau WebP. Maksimal 2 MB.">
                            @if ($post->image_path)
                                <div class="mb-2 flex items-center gap-3">
                                    <x-media :image="$post->image_path" ratio="h-16 w-24 rounded-base" />
                                    <span class="font-body text-body-sm text-light-on-surface-variant">Gambar saat ini</span>
                                </div>
                            @endif
                            <input id="image" name="image" type="file" accept="image/*" class="field-input file:mr-3 file:rounded-base file:border-0 file:bg-light-surface-container file:px-3 file:py-1.5 file:font-label file:text-label-md file:text-light-primary">
                        </x-form-field>
                    </div>
                </div>

                <div class="mt-gutter-xl flex flex-wrap items-center justify-end gap-gutter-sm border-t border-light-outline-variant pt-gutter-md">
                    <a href="{{ route('admin.posts.index') }}" class="btn-outline">Batal</a>
                    <button type="submit" class="btn-primary">
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection
