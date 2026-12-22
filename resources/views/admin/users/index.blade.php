@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('description', 'Kelola akun admin dan editor Fakultas Teknik Universitas Nusantara.')

@section('content')
    <x-page-header
        eyebrow="Area Terbatas"
        title="Manajemen Pengguna"
        description="Atur peran akses akun admin dan editor fakultas."
        :breadcrumbs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Manajemen Pengguna']]"
    />

    <x-admin-nav />

    <section class="bg-light-surface-container-low">
        <div class="mx-auto max-w-7xl px-page-margin-mobile py-section-mobile md:px-page-margin md:py-section">
            @if (session('status'))
                <div class="mb-gutter-md rounded-base border border-success/30 bg-success-soft px-gutter-md py-2.5 font-body text-body-sm text-on-success-soft">
                    {{ session('status') }}
                </div>
            @endif

            @error('role')
                <div class="mb-gutter-md rounded-base border border-light-error/30 bg-light-error-container px-gutter-md py-2.5 font-body text-body-sm text-light-on-error-container">
                    {{ $message }}
                </div>
            @enderror

            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="font-headline text-headline-sm text-light-primary">Daftar Pengguna</h2>
                    <p class="mt-1 font-body text-body-md text-light-on-surface-variant">
                        Total <span class="font-label tabular-nums text-light-primary">{{ $users->total() }}</span> akun terdaftar.
                    </p>
                </div>
                <span class="inline-flex items-center gap-1 self-start rounded-full bg-accent-soft px-3 py-1 font-label text-label-sm text-on-accent-soft sm:self-auto">
                    <span class="material-symbols-outlined text-[16px]">lock</span>
                    Khusus admin
                </span>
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
                            @foreach ($users as $user)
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
                                        <x-badge :variant="$user->role === App\Models\User::ROLE_ADMIN ? 'accent' : 'neutral'">
                                            {{ ucfirst($user->role) }}
                                        </x-badge>
                                    </td>
                                    <td class="whitespace-nowrap px-gutter-md py-3 font-body text-body-sm tabular-nums text-light-on-surface-variant">
                                        {{ $user->created_at->locale('id')->translatedFormat('j M Y') }}
                                    </td>
                                    <td class="px-gutter-md py-3">
                                        @if ($user->is(auth()->user()))
                                            <p class="text-right font-body text-body-sm text-light-on-surface-variant">Akun Anda</p>
                                        @else
                                            <form method="POST" action="{{ route('admin.users.role.update', $user) }}" class="flex items-center justify-end gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <label for="role-{{ $user->id }}" class="sr-only">Peran {{ $user->name }}</label>
                                                <select
                                                    id="role-{{ $user->id }}"
                                                    name="role"
                                                    class="rounded-base border border-light-outline-variant bg-light-surface-container-lowest px-2 py-1.5 font-body text-body-sm text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                                                >
                                                    <option value="{{ App\Models\User::ROLE_EDITOR }}" @selected($user->role === App\Models\User::ROLE_EDITOR)>Editor</option>
                                                    <option value="{{ App\Models\User::ROLE_ADMIN }}" @selected($user->role === App\Models\User::ROLE_ADMIN)>Admin</option>
                                                </select>
                                                <button type="submit" class="inline-flex items-center gap-1 rounded-base bg-light-primary px-3 py-1.5 font-label text-label-md text-light-on-primary transition-colors duration-state-change hover:bg-light-primary-container">
                                                    Simpan
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{ $users->links('vendor.pagination.portal', ['unit' => 'pengguna']) }}
        </div>
    </section>
@endsection
