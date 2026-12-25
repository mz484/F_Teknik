@php
    $navigation = [
        ['label' => 'Beranda', 'route' => 'home', 'pattern' => 'home'],
        ['label' => 'Program Studi', 'route' => 'study-programs.index', 'pattern' => 'study-programs.*'],
        ['label' => 'Laboratorium', 'route' => 'laboratories.index', 'pattern' => 'laboratories.*'],
        ['label' => 'Berita', 'route' => 'posts.index', 'pattern' => 'posts.*'],
        ['label' => 'Pengumuman', 'url' => route('home') . '#pengumuman', 'pattern' => null],
    ];
@endphp

<header
    x-data="{ open: false }"
    class="sticky top-0 z-40 border-b border-light-primary-container bg-light-primary text-light-on-primary shadow-sm"
>
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-gutter-md px-page-margin-mobile md:h-20 md:px-page-margin">
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-gutter-sm" aria-label="Fakultas Teknik Universitas Nusantara — Beranda">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-base bg-accent text-on-accent">
                <span class="material-symbols-outlined text-[22px]">engineering</span>
            </span>
            <span class="min-w-0">
                <span class="block truncate font-headline text-title-md font-semibold leading-tight md:text-title-lg">Fakultas Teknik</span>
                <span class="block truncate font-body text-body-sm text-light-on-primary-container">Univ. Nusantara</span>
            </span>
        </a>

        <nav class="hidden items-center gap-gutter-lg lg:flex" aria-label="Navigasi utama">
            @foreach ($navigation as $item)
                @php
                    $isActive = ! empty($item['pattern']) && request()->routeIs($item['pattern']);
                    $href = $item['url'] ?? route($item['route']);
                @endphp
                <a
                    href="{{ $href }}"
                    @if ($isActive) aria-current="page" @endif
                    class="border-b-2 py-1 font-label text-label-lg transition-colors duration-state-change {{ $isActive ? 'border-accent text-light-on-primary' : 'border-transparent text-light-on-primary-container hover:border-light-on-primary-container hover:text-light-on-primary' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-gutter-sm">
            @auth
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="hidden items-center gap-1 rounded-base bg-light-secondary px-4 py-2 font-label text-label-lg text-light-on-secondary transition-colors duration-state-change hover:bg-light-secondary-container sm:inline-flex"
                >
                    <span class="material-symbols-outlined text-[18px]">dashboard</span>
                    Dashboard
                </a>

                <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                    @csrf
                    <button type="submit" class="inline-flex h-10 items-center gap-1 rounded-base border border-light-primary-container px-3 font-label text-label-md text-light-on-primary-container transition-colors duration-state-change hover:bg-light-primary-container hover:text-light-on-primary">
                        <span class="material-symbols-outlined text-[18px]">logout</span>
                        Keluar
                    </button>
                </form>
            @else
                <a
                    href="{{ route('login') }}"
                    class="hidden items-center gap-1 rounded-base bg-light-secondary px-4 py-2 font-label text-label-lg text-light-on-secondary transition-colors duration-state-change hover:bg-light-secondary-container sm:inline-flex"
                >
                    <span class="material-symbols-outlined text-[18px]">login</span>
                    Masuk Portal
                </a>
            @endauth

            <button
                type="button"
                class="flex h-10 w-10 items-center justify-center rounded-base border border-light-primary-container text-light-on-primary transition-colors duration-state-change hover:bg-light-primary-container lg:hidden"
                @click="open = ! open"
                :aria-expanded="open.toString()"
                aria-controls="menu-mobile"
                aria-label="Buka menu navigasi"
            >
                <span class="material-symbols-outlined" x-text="open ? 'close' : 'menu'">menu</span>
            </button>
        </div>
    </div>

    <div
        id="menu-mobile"
        x-show="open"
        x-cloak
        x-transition:enter="transition duration-surface-enter ease-surface-enter"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition duration-surface-exit ease-surface-exit"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="border-t border-light-primary bg-light-primary-container lg:hidden"
    >
        <nav class="mx-auto max-w-7xl px-page-margin-mobile py-gutter-sm" aria-label="Navigasi mobile">
            @foreach ($navigation as $item)
                @php
                    $isActive = ! empty($item['pattern']) && request()->routeIs($item['pattern']);
                    $href = $item['url'] ?? route($item['route']);
                @endphp
                <a
                    href="{{ $href }}"
                    @click="open = false"
                    @if ($isActive) aria-current="page" @endif
                    class="flex items-center justify-between border-b border-light-primary/60 px-2 py-3 font-label text-label-lg last:border-b-0 {{ $isActive ? 'text-light-on-primary' : 'text-light-on-primary-container' }}"
                >
                    {{ $item['label'] }}
                    <span class="material-symbols-outlined text-[18px] {{ $isActive ? 'text-accent' : '' }}">chevron_right</span>
                </a>
            @endforeach

            @auth
                <div class="mt-gutter-sm flex flex-col gap-gutter-sm pb-gutter-xs">
                    <a
                        href="{{ route('admin.dashboard') }}"
                        @click="open = false"
                        class="flex items-center justify-center gap-1 rounded-base bg-light-secondary px-4 py-2.5 font-label text-label-lg text-light-on-secondary"
                    >
                        <span class="material-symbols-outlined text-[18px]">dashboard</span>
                        Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center justify-center gap-1 rounded-base border border-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary-container">
                            <span class="material-symbols-outlined text-[18px]">logout</span>
                            Keluar
                        </button>
                    </form>
                </div>
            @else
                <a
                    href="{{ route('login') }}"
                    @click="open = false"
                    class="mb-gutter-xs mt-gutter-sm flex items-center justify-center gap-1 rounded-base bg-light-secondary px-4 py-2.5 font-label text-label-lg text-light-on-secondary"
                >
                    <span class="material-symbols-outlined text-[18px]">login</span>
                    Masuk Portal
                </a>
            @endauth
        </nav>
    </div>
</header>
