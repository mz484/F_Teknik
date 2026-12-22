<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Laboratory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();

        $facilities = Facility::query()
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->whereLike('name', "%{$search}%")
                    ->orWhereLike('description', "%{$search}%");
            }))
            ->orderBy('name')
            ->paginate(6)
            ->withQueryString();

        $laboratories = Laboratory::query()
            ->with('studyProgram')
            ->orderBy('name')
            ->get();

        return view('facilities.index', compact('facilities', 'laboratories', 'search'));
    }
}
