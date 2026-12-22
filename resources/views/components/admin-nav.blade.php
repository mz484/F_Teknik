<nav class="border-b border-light-outline-variant bg-light-surface-container-lowest" aria-label="Navigasi area terbatas">
    <div class="mx-auto flex max-w-7xl gap-1 overflow-x-auto px-page-margin-mobile md:px-page-margin">
        <a
            href="{{ route('admin.dashboard') }}"
            @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif
            class="inline-flex items-center gap-1 whitespace-nowrap border-b-2 px-3 py-3 font-label text-label-md transition-colors duration-state-change {{ request()->routeIs('admin.dashboard') ? 'border-accent text-light-primary' : 'border-transparent text-light-on-surface-variant hover:text-light-primary' }}"
        >
            <span class="material-symbols-outlined text-[18px]">dashboard</span>
            Dashboard
        </a>

        @can('viewAny', App\Models\User::class)
            <a
                href="{{ route('admin.users.index') }}"
                @if (request()->routeIs('admin.users.*')) aria-current="page" @endif
                class="inline-flex items-center gap-1 whitespace-nowrap border-b-2 px-3 py-3 font-label text-label-md transition-colors duration-state-change {{ request()->routeIs('admin.users.*') ? 'border-accent text-light-primary' : 'border-transparent text-light-on-surface-variant hover:text-light-primary' }}"
            >
                <span class="material-symbols-outlined text-[18px]">group</span>
                Manajemen Pengguna
            </a>
        @endcan

        <a href="{{ route('home') }}" class="ml-auto inline-flex items-center gap-1 whitespace-nowrap px-3 py-3 font-label text-label-md text-light-secondary transition-colors duration-state-change hover:text-light-secondary-container">
            <span class="material-symbols-outlined text-[18px]">open_in_new</span>
            Lihat Situs
        </a>
    </div>
</nav>
