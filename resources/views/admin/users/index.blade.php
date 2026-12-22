@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
    <x-page-header
        eyebrow="Area Terbatas"
        title="Manajemen Pengguna"
        description="Kelola akun admin dan editor Fakultas Teknik."
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Pengguna']]"
    />

    <x-admin-nav />

    <section class="bg-light-surface-container-low">
        <div class="mx-auto max-w-7xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            <x-admin.flash />

            <div class="flex flex-col gap-gutter-md lg:flex-row lg:items-center lg:justify-between">
                <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col gap-2 sm:flex-row sm:items-center">
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined pointer-events-none absolute left-3 text-[20px] text-light-on-surface-variant">search</span>
                        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama atau email..." class="field-input py-2 pl-10 sm:w-64" aria-label="Cari pengguna">
                    </div>
                    <select name="role" class="field-input py-2 sm:w-40" aria-label="Filter peran">
                        <option value="">Semua Peran</option>
                        <option value="{{ App\Models\User::ROLE_ADMIN }}" @selected($role === App\Models\User::ROLE_ADMIN)>Admin</option>
                        <option value="{{ App\Models\User::ROLE_EDITOR }}" @selected($role === App\Models\User::ROLE_EDITOR)>Editor</option>
                    </select>
                    <button type="submit" class="btn-secondary px-gutter-md py-2">Terapkan</button>
                </form>

                <a href="{{ route('admin.users.create') }}" class="btn-primary self-start lg:self-auto">
                    <span class="material-symbols-outlined text-[18px]">person_add</span>
                    Tambah Pengguna
                </a>
            </div>

            <div class="mt-gutter-md overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left">
                        <thead class="bg-light-primary text-light-on-primary">
                            <tr>
                                <th scope="col" class="px-gutter-md py-3 font-label text-label-md">Pengguna</th>
                                <th scope="col" class="px-gutter-md py-3 font-label text-label-md">Peran</th>
                                <th scope="col" class="px-gutter-md py-3 font-label text-label-md">Terdaftar</th>
                                <th scope="col" class="px-gutter-md py-3 text-right font-label text-label-md">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant">
                            @forelse ($users as $user)
                                <tr class="align-top">
                                    <td class="px-gutter-md py-3">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-light-surface-container font-headline text-title-md text-light-primary">
                                                {{ str()->upper(str()->substr($user->name, 0, 1)) }}
                                            </span>
                                            <div class="min-w-0">
                                                <p class="font-headline text-title-md text-light-primary">
                                                    {{ $user->name }}
                                                    @if ($user->is(auth()->user()))
                                                        <span class="ml-1 rounded-full bg-light-surface-container px-2 py-0.5 font-label text-label-sm text-light-on-surface-variant">Anda</span>
                                                    @endif
                                                </p>
                                                <p class="truncate font-body text-body-sm text-light-on-surface-variant">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-gutter-md py-3">
                                        <x-badge :variant="$user->role === App\Models\User::ROLE_ADMIN ? 'accent' : 'neutral'">{{ ucfirst($user->role) }}</x-badge>
                                    </td>
                                    <td class="whitespace-nowrap px-gutter-md py-3 font-body text-body-sm tabular-nums text-light-on-surface-variant">
                                        {{ $user->created_at->locale('id')->translatedFormat('j M Y') }}
                                    </td>
                                    <td class="whitespace-nowrap px-gutter-md py-3 text-right">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="font-label text-label-md text-light-primary hover:text-light-secondary">Edit</a>
                                        @if (! $user->is(auth()->user()))
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="ml-2 inline" onsubmit="return confirm('Hapus pengguna ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="font-label text-label-md text-light-error hover:opacity-70">Hapus</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-gutter-md py-10 text-center font-body text-body-md text-light-on-surface-variant">Tidak ada pengguna yang cocok.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{ $users->links('vendor.pagination.portal', ['unit' => 'pengguna']) }}
        </div>
    </section>
@endsection
