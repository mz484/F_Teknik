<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HasSampleData;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    use HasSampleData;

    public function __invoke(): View
    {
        $profile = $this->facultyProfile();
        $posts = $this->posts();
        $programs = array_slice($this->studyPrograms(), 0, 3);
        $facilities = array_slice($this->facilities(), 0, 3);
        $announcements = array_slice($this->announcements(), 0, 3);

        $featuredPost = $posts[0];
        $latestPosts = array_slice($posts, 1, 2);

        $slides = [
            [
                'eyebrow' => 'Terakreditasi Unggul & Internasional IABEE',
                'title' => 'Mencetak Insinyur Inovatif untuk Masa Depan Berkelanjutan',
                'description' => 'Fakultas Teknik menghadirkan kurikulum mutakhir, riset terapan kolaboratif, dan fasilitas laboratorium berstandar industri bagi mahasiswa serta mitra peneliti.',
                'primary' => ['label' => 'Jelajahi Fasilitas', 'url' => route('facilities.index')],
                'secondary' => ['label' => 'Lihat Program Studi', 'url' => route('study-programs.index')],
                'media' => ['icon' => 'engineering', 'label' => 'Kampus Teknik', 'tone' => 'accent'],
            ],
            [
                'eyebrow' => 'Riset Terapan & Inovasi',
                'title' => 'Riset yang Menjawab Tantangan Industri dan Masyarakat',
                'description' => 'Lebih dari 28 laboratorium dan studio mendukung penelitian energi terbarukan, otomasi, infrastruktur cerdas, serta rekayasa material.',
                'primary' => ['label' => 'Baca Berita Riset', 'url' => route('posts.index')],
                'secondary' => ['label' => 'Profil Fakultas', 'url' => route('profile')],
                'media' => ['icon' => 'science', 'label' => 'Laboratorium Riset', 'tone' => 'primary'],
            ],
            [
                'eyebrow' => 'Kemitraan Akademik & Industri',
                'title' => 'Belajar Langsung dari Persoalan Nyata',
                'description' => 'Program magang, riset bersama, dan kelas praktisi menghubungkan mahasiswa dengan mitra industri, pemerintah, dan komunitas.',
                'primary' => ['label' => 'Kenali Program Studi', 'url' => route('study-programs.index')],
                'secondary' => ['label' => 'Hubungi Fakultas', 'url' => route('profile').'#kontak'],
                'media' => ['icon' => 'hub', 'label' => 'Kolaborasi', 'tone' => 'success'],
            ],
        ];

        return view('home', compact(
            'profile',
            'programs',
            'facilities',
            'announcements',
            'featuredPost',
            'latestPosts',
            'slides',
        ));
    }
}
