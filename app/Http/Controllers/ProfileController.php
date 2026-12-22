<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Laboratory;
use App\Models\Post;
use App\Models\Setting;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        $profile = [
            'welcome_title' => 'Mempersiapkan Talenta Rekayasa yang Adaptif dan Berintegritas',
            'welcome_quote' => Setting::getValue('sambutan', 'Selamat datang di portal Fakultas Teknik Universitas Nusantara.'),
            'vision' => Setting::getValue('visi', ''),
            'missions' => array_values(array_filter(preg_split('/\r\n|\r|\n/', (string) Setting::getValue('misi', '')))),
            'stats' => [
                ['value' => (string) StudyProgram::count(), 'label' => 'Program Studi'],
                ['value' => (string) Laboratory::count(), 'label' => 'Laboratorium & Studio'],
                ['value' => (string) Post::query()->published()->count(), 'label' => 'Berita Terbit'],
                ['value' => (string) Announcement::count(), 'label' => 'Pengumuman'],
            ],
            'contact' => config('portal.faculty'),
        ];

        return view('profile', compact('profile'));
    }
}
