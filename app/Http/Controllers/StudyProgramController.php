<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $degrees = StudyProgram::query()
            ->select('degree')
            ->distinct()
            ->orderBy('degree')
            ->pluck('degree');

        $activeDegree = $request->string('jenjang')->toString();
        $search = $request->string('q')->toString();

        if (! $degrees->contains($activeDegree)) {
            $activeDegree = 'Semua';
        }

        $programs = StudyProgram::query()
            ->withCount('laboratories')
            ->when($activeDegree !== 'Semua', fn ($query) => $query->where('degree', $activeDegree))
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->whereLike('name', "%{$search}%")
                    ->orWhereLike('description', "%{$search}%");
            }))
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        return view('study-programs.index', compact('programs', 'degrees', 'activeDegree', 'search'));
    }
}
