@php
    $quickLinks = [
        ['label' => 'Program Studi', 'route' => 'study-programs.index'],
        ['label' => 'Fasilitas & Laboratorium', 'route' => 'facilities.index'],
        ['label' => 'Berita & Agenda', 'route' => 'posts.index'],
        ['label' => 'Profil Fakultas', 'route' => 'profile'],
    ];
@endphp

<footer class="border-t border-light-primary-container bg-light-primary text-light-on-primary">
    <div class="mx-auto grid max-w-7xl gap-gutter-xl px-page-margin-mobile pb-10 pt-12 md:grid-cols-12 md:px-page-margin">
        <div class="md:col-span-5">
            <div class="flex items-center gap-gutter-sm">
                <span class="flex h-10 w-10 items-center justify-center rounded-base bg-accent text-on-accent">
                    <span class="material-symbols-outlined text-[22px]">engineering</span>
                </span>
                <div>
                    <p class="font-headline text-title-lg font-semibold leading-tight">Fakultas Teknik</p>
                    <p class="font-body text-body-sm text-light-on-primary-container">Universitas Nusantara</p>
                </div>
            </div>
            <p class="mt-gutter-md max-w-sm font-body text-body-md text-light-on-primary-container">
                Menyelenggarakan pendidikan rekayasa, riset terapan, dan pengabdian masyarakat yang berkelanjutan sejak 1987.
            </p>
            <address class="mt-gutter-md flex items-start gap-2 font-body text-body-sm not-italic text-light-on-primary-container">
                <span class="material-symbols-outlined text-[18px]">location_on</span>
                <span>Jl. Prof. Dr. Ir. Soetami No. 12, Kampus Terpadu Teknik, Bandung 40352, Jawa Barat</span>
            </address>
        </div>

        <div class="md:col-span-3">
            <h2 class="font-headline text-title-md text-light-on-primary">Tautan Cepat</h2>
            <ul class="mt-gutter-md flex flex-col gap-2">
                @foreach ($quickLinks as $link)
                    <li>
                        <a href="{{ route($link['route']) }}" class="font-body text-body-md text-light-on-primary-container transition-colors duration-state-change hover:text-light-on-primary">
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="md:col-span-4">
            <h2 class="font-headline text-title-md text-light-on-primary">Layanan & Kontak</h2>
            <ul class="mt-gutter-md flex flex-col gap-3 font-body text-body-md text-light-on-primary-container">
                <li class="flex items-start gap-2">
                    <span class="material-symbols-outlined text-[18px]">mail</span>
                    <a href="mailto:dekanat@ft.univ-nusantara.ac.id" class="transition-colors duration-state-change hover:text-light-on-primary">dekanat@ft.univ-nusantara.ac.id</a>
                </li>
                <li class="flex items-start gap-2">
                    <span class="material-symbols-outlined text-[18px]">call</span>
                    <span>(022) 250-4128</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="material-symbols-outlined text-[18px]">schedule</span>
                    <span>Senin–Jumat, 08.00–16.00 WIB</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="material-symbols-outlined text-[18px]">event_available</span>
                    <span>Layanan laboratorium: Senin–Kamis, 08.00–15.00 WIB</span>
                </li>
            </ul>
        </div>
    </div>

    <div class="border-t border-light-primary-container">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-page-margin-mobile py-4 font-body text-body-sm text-light-on-primary-container md:flex-row md:items-center md:justify-between md:px-page-margin">
            <p>© {{ date('Y') }} Fakultas Teknik Universitas Nusantara. Hak cipta dilindungi.</p>
            <p>Portal Akademik & Layanan Laboratorium</p>
        </div>
    </div>
</footer>
