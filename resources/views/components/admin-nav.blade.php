@php
    $adminLinks = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'dashboard', 'adminOnly' => false],
        ['label' => 'Berita', 'route' => 'admin.posts.index', 'pattern' => 'admin.posts.*', 'icon' => 'newspaper', 'adminOnly' => false],
        ['label' => 'Pengumuman', 'route' => 'admin.announcements.index', 'pattern' => 'admin.announcements.*', 'icon' => 'campaign', 'adminOnly' => false],
        ['label' => 'Program Studi', 'route' => 'admin.study-programs.index', 'pattern' => 'admin.study-programs.*', 'icon' => 'school', 'adminOnly' => true],
        ['label' => 'Fasilitas', 'route' => 'admin.facilities.index', 'pattern' => 'admin.facilities.*', 'icon' => 'domain', 'adminOnly' => true],
        ['label' => 'Laboratorium', 'route' => 'admin.laboratories.index', 'pattern' => 'admin.laboratories.*', 'icon' => 'science', 'adminOnly' => true],
        ['label' => 'Jadwal Pinjam', 'route' => 'admin.lab-schedules.index', 'pattern' => 'admin.lab-schedules.*', 'icon' => 'event_available', 'adminOnly' => true],
        ['label' => 'Pengguna', 'route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'icon' => 'group', 'adminOnly' => true],
        ['label' => 'Profil Fakultas', 'route' => 'admin.settings.edit', 'pattern' => 'admin.settings.*', 'icon' => 'settings', 'adminOnly' => true],
    ];
@endphp

<nav class="border-b border-light-outline-variant bg-light-surface-container-lowest" aria-label="Navigasi area terbatas">
    <div class="mx-auto flex max-w-7xl gap-1 overflow-x-auto px-page-margin-mobile md:px-page-margin">
        @foreach ($adminLinks as $link)
            @if (! $link['adminOnly'] || auth()->user()->isAdmin())
                <a
                    href="{{ route($link['route']) }}"
                    @if (request()->routeIs($link['pattern'])) aria-current="page" @endif
                    class="inline-flex items-center gap-1 whitespace-nowrap border-b-2 px-3 py-3 font-label text-label-md transition-colors duration-state-change {{ request()->routeIs($link['pattern']) ? 'border-accent text-light-primary' : 'border-transparent text-light-on-surface-variant hover:text-light-primary' }}"
                >
                    <span class="material-symbols-outlined text-[18px]">{{ $link['icon'] }}</span>
                    {{ $link['label'] }}
                </a>
            @endif
        @endforeach

        <a href="{{ route('home') }}" class="ml-auto inline-flex items-center gap-1 whitespace-nowrap px-3 py-3 font-label text-label-md text-light-secondary transition-colors duration-state-change hover:text-light-secondary-container">
            <span class="material-symbols-outlined text-[18px]">open_in_new</span>
            Lihat Situs
        </a>
    </div>
</nav>
