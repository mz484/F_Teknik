<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HasSampleData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class StudyProgramController extends Controller
{
    use HasSampleData;

    public function index(Request $request): View
    {
        $programs = $this->studyPrograms();

        $degrees = collect($programs)
            ->flatMap(fn (array $program) => $program['degrees'])
            ->unique()
            ->sort()
            ->values()
            ->all();

        $activeDegree = $request->string('jenjang')->toString();

        if ($activeDegree !== '' && in_array($activeDegree, $degrees, true)) {
            $programs = array_values(array_filter(
                $programs,
                fn (array $program) => in_array($activeDegree, $program['degrees'], true),
            ));
        } else {
            $activeDegree = 'Semua';
        }

        return view('study-programs.index', compact('programs', 'degrees', 'activeDegree'));
    }
}
