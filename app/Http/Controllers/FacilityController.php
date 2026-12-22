<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HasSampleData;
use Illuminate\Contracts\View\View;

class FacilityController extends Controller
{
    use HasSampleData;

    public function index(): View
    {
        $facilities = $this->facilities();

        return view('facilities.index', compact('facilities'));
    }
}
