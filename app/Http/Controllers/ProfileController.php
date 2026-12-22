<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HasSampleData;
use Illuminate\Contracts\View\View;

class ProfileController extends Controller
{
    use HasSampleData;

    public function index(): View
    {
        $profile = $this->facultyProfile();

        return view('profile', compact('profile'));
    }
}
