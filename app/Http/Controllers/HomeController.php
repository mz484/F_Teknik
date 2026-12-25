<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Laboratory;
use App\Models\Post;
use App\Models\Setting;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $featuredPost = Post::query()->published()->latest('published_at')->first();

        $latestPosts = Post::query()
            ->published()
            ->when($featuredPost, fn ($query) => $query->whereKeyNot($featuredPost->id))
            ->latest('published_at')
            ->take(2)
            ->get();

        $announcements = Announcement::query()
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->take(3)
            ->get();

        $programs = StudyProgram::query()
            ->withCount('laboratories')
            ->orderBy('name')
            ->take(3)
            ->get();

        $laboratories = Laboratory::query()
            ->with('studyProgram')
            ->orderBy('name')
            ->take(3)
            ->get();

        $stats = [
            ['value' => (string) StudyProgram::count(), 'label' => 'Program Studi'],
            ['value' => (string) Laboratory::count(), 'label' => 'Laboratorium'],
            ['value' => (string) Facility::count(), 'label' => 'Fasilitas'],
            ['value' => (string) Post::query()->published()->count(), 'label' => 'Berita Terbit'],
        ];

        $profile = [
            'welcome_title' => 'Mempersiapkan Talenta Rekayasa yang Adaptif dan Berintegritas',
            'welcome_quote' => Setting::getValue('sambutan', 'Selamat datang di portal Fakultas Teknik Universitas Nusantara.'),
            'vision' => Setting::getValue('visi', ''),
            'missions' => array_values(array_filter(preg_split('/\r\n|\r|\n/', (string) Setting::getValue('misi', '')))),
        ];

        $slides = [
            [
                'eyebrow' => 'Terakreditasi Unggul & Internasional IABEE',
                'title' => 'Mencetak Insinyur Inovatif untuk Masa Depan Berkelanjutan',
                'description' => 'Fakultas Teknik menghadirkan kurikulum mutakhir, riset terapan kolaboratif, dan fasilitas laboratorium berstandar industri bagi mahasiswa serta mitra peneliti.',
                'primary' => ['label' => 'Jelajahi Laboratorium', 'url' => route('laboratories.index')],
                'secondary' => ['label' => 'Lihat Program Studi', 'url' => route('study-programs.index')],
                'media' => [
                    'icon' => 'engineering',
                    'label' => 'Kampus Teknik',
                    'tone' => 'accent',
                    'image' => '/images/design/hero-kampus.jpg',
                ],
            ],
            [
                'eyebrow' => 'Riset Terapan & Inovasi',
                'title' => 'Riset yang Menjawab Tantangan Industri dan Masyarakat',
                'description' => 'Lebih dari 28 laboratorium dan studio mendukung penelitian energi terbarukan, otomasi, infrastruktur cerdas, serta rekayasa material.',
                'primary' => ['label' => 'Baca Berita Terbaru', 'url' => route('posts.index')],
                'secondary' => ['label' => 'Profil Fakultas', 'url' => route('profile')],
                'media' => [
                    'icon' => 'science',
                    'label' => 'Laboratorium Riset',
                    'tone' => 'primary',
                    'image' => $laboratories->first()?->displayImage() ?? '/images/design/lab-komputasi-cerdas.jpg',
                ],
            ],
            [
                'eyebrow' => 'Kemitraan Akademik & Industri',
                'title' => 'Belajar Langsung dari Persoalan Nyata',
                'description' => 'Program magang, riset bersama, dan kelas praktisi menghubungkan mahasiswa dengan mitra industri, pemerintah, dan komunitas.',
                'primary' => ['label' => 'Kenali Program Studi', 'url' => route('study-programs.index')],
                'secondary' => ['label' => 'Hubungi Fakultas', 'url' => route('profile').'#kontak'],
                'media' => [
                    'icon' => 'hub',
                    'label' => 'Kolaborasi',
                    'tone' => 'success',
                    'image' => $featuredPost?->image_path ?: '/images/design/berita-robotika.jpg',
                ],
            ],
        ];

        return view('home', compact(
            'profile',
            'programs',
            'laboratories',
            'announcements',
            'featuredPost',
            'latestPosts',
            'slides',
            'stats',
        ));
    }
}
