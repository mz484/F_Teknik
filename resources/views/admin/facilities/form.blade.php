@extends('layouts.app')

@section('title', $facility->exists ? 'Edit Fasilitas' : 'Tambah Fasilitas')

@section('content')
    <x-page-header
        eyebrow="Area Terbatas"
        :title="$facility->exists ? 'Edit Fasilitas' : 'Tambah Fasilitas'"
        description="Atur nama, deskripsi, dan gambar fasilitas."
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Fasilitas', 'url' => route('admin.facilities.index')], ['label' => $facility->exists ? 'Edit' : 'Tambah']]"
    />

    <x-admin-nav />

    <section class="bg-light-surface-container-low">
        <div class="mx-auto max-w-4xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <x-admin.flash />

            <form
                method="POST"
                action="{{ $facility->exists ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}"
                enctype="multipart/form-data"
                class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg shadow-sm md:p-gutter-xl"
            >
                @csrf
                @if ($facility->exists)
                    @method('PUT')
                @endif

                <div class="grid gap-gutter-lg">
                    <x-form-field label="Nama Fasilitas" name="name" required>
                        <input id="name" name="name" type="text" value="{{ old('name', $facility->name) }}" class="field-input" required autofocus>
                    </x-form-field>

                    <x-form-field label="Deskripsi" name="description" required>
                        <textarea id="description" name="description" rows="6" class="field-input" required>{{ old('description', $facility->description) }}</textarea>
                    </x-form-field>

                    <x-form-field label="Gambar" name="image" hint="JPG, PNG, atau WebP. Maksimal 2 MB.">
                        @if ($facility->image_path)
                            <div class="mb-2 flex items-center gap-3">
                                <x-media :image="$facility->image_path" ratio="h-16 w-24 rounded-base" />
                                <span class="font-body text-body-sm text-light-on-surface-variant">Gambar saat ini</span>
                            </div>
                        @endif
                        <input id="image" name="image" type="file" accept="image/*" class="field-input file:mr-3 file:rounded-base file:border-0 file:bg-light-surface-container file:px-3 file:py-1.5 file:font-label file:text-label-md file:text-light-primary">
                    </x-form-field>
                </div>

                <div class="mt-gutter-xl flex flex-wrap items-center justify-end gap-gutter-sm border-t border-light-outline-variant pt-gutter-md">
                    <a href="{{ route('admin.facilities.index') }}" class="btn-outline">Batal</a>
                    <button type="submit" class="btn-primary">
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection
