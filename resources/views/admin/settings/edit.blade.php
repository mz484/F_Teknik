@extends('layouts.app')

@section('title', 'Profil Fakultas')

@section('content')
    <x-page-header
        eyebrow="Area Terbatas"
        title="Profil Fakultas"
        description="Kelola sambutan, visi, dan misi yang tampil di halaman publik."
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Profil Fakultas']]"
    />

    <x-admin-nav />

    <section class="bg-light-surface-container-low">
        <div class="mx-auto max-w-4xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <x-admin.flash />

            <form method="POST" action="{{ route('admin.settings.update') }}" class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg shadow-sm md:p-gutter-xl">
                @csrf
                @method('PUT')

                <div class="grid gap-gutter-lg">
                    <x-form-field label="Sambutan Dekan" name="sambutan" hint="Tampil di beranda dan halaman profil.">
                        <textarea id="sambutan" name="sambutan" rows="5" class="field-input">{{ old('sambutan', $settings['sambutan']) }}</textarea>
                    </x-form-field>

                    <x-form-field label="Visi Fakultas" name="visi">
                        <textarea id="visi" name="visi" rows="4" class="field-input">{{ old('visi', $settings['visi']) }}</textarea>
                    </x-form-field>

                    <x-form-field label="Misi Fakultas" name="misi" hint="Tulis satu misi per baris.">
                        <textarea id="misi" name="misi" rows="7" class="field-input">{{ old('misi', $settings['misi']) }}</textarea>
                    </x-form-field>
                </div>

                <div class="mt-gutter-xl flex flex-wrap items-center justify-end gap-gutter-sm border-t border-light-outline-variant pt-gutter-md">
                    <a href="{{ route('profile') }}" class="btn-outline">Lihat Halaman Publik</a>
                    <button type="submit" class="btn-primary">
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection
