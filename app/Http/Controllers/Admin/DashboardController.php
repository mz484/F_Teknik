<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Laboratory;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            ['label' => 'Berita', 'value' => Post::count(), 'icon' => 'newspaper'],
            ['label' => 'Pengumuman', 'value' => Announcement::count(), 'icon' => 'campaign'],
            ['label' => 'Laboratorium', 'value' => Laboratory::count(), 'icon' => 'science'],
            ['label' => 'Program Studi', 'value' => StudyProgram::count(), 'icon' => 'school'],
            ['label' => 'Pengguna', 'value' => User::count(), 'icon' => 'group'],
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
