@extends('layouts.app')

@section('title', $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna')

@section('content')
    @php
        $isSelf = $user->exists && $user->is(auth()->user());
    @endphp

    <x-page-header
        eyebrow="Area Terbatas"
        :title="$user->exists ? 'Edit Pengguna' : 'Tambah Pengguna'"
        description="Atur identitas, peran akses, dan kata sandi akun."
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Pengguna', 'url' => route('admin.users.index')], ['label' => $user->exists ? 'Edit' : 'Tambah']]"
    />

    <x-admin-nav />

    <section class="bg-light-surface-container-low">
        <div class="mx-auto max-w-4xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <x-admin.flash />

            <form
                method="POST"
                action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}"
                class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg shadow-sm md:p-gutter-xl"
            >
                @csrf
                @if ($user->exists)
                    @method('PUT')
                @endif

                <div class="grid gap-gutter-lg md:grid-cols-2">
                    <x-form-field label="Nama" name="name" required>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" class="field-input" required autofocus>
                    </x-form-field>

                    <x-form-field label="Email" name="email" required>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" class="field-input" required>
                    </x-form-field>

                    <x-form-field label="Peran" name="role" required :hint="$isSelf ? 'Peran akun sendiri tidak dapat diubah.' : 'Admin: semua modul. Editor: berita dan pengumuman.'">
                        <select id="role" name="role" class="field-input" @disabled($isSelf)>
                            <option value="{{ App\Models\User::ROLE_EDITOR }}" @selected(old('role', $user->role ?? App\Models\User::ROLE_EDITOR) === App\Models\User::ROLE_EDITOR)>Editor</option>
                            <option value="{{ App\Models\User::ROLE_ADMIN }}" @selected(old('role', $user->role) === App\Models\User::ROLE_ADMIN)>Admin</option>
                        </select>
                        @if ($isSelf)
                            <input type="hidden" name="role" value="{{ $user->role }}">
                        @endif
                    </x-form-field>
                </div>

                <div class="mt-gutter-lg grid gap-gutter-lg border-t border-light-outline-variant pt-gutter-lg md:grid-cols-2">
                    <x-form-field label="Kata Sandi" name="password" :required="! $user->exists" :hint="$user->exists ? 'Kosongkan jika tidak ingin mengubah kata sandi.' : 'Minimal 8 karakter.'">
                        <input id="password" name="password" type="password" class="field-input" autocomplete="new-password" @required(! $user->exists)>
                    </x-form-field>

                    <x-form-field label="Konfirmasi Kata Sandi" name="password_confirmation" :required="! $user->exists">
                        <input id="password_confirmation" name="password_confirmation" type="password" class="field-input" autocomplete="new-password" @required(! $user->exists)>
                    </x-form-field>
                </div>

                <div class="mt-gutter-xl flex flex-wrap items-center justify-end gap-gutter-sm border-t border-light-outline-variant pt-gutter-md">
                    <a href="{{ route('admin.users.index') }}" class="btn-outline">Batal</a>
                    <button type="submit" class="btn-primary">
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection
