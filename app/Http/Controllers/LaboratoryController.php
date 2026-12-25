<?php

namespace App\Http\Controllers;

use App\Models\Laboratory;
use App\Models\LabSchedule;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LaboratoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();
        $program = $request->string('program')->toString();

        $programs = StudyProgram::query()->orderBy('name')->get(['id', 'name', 'slug']);

        $laboratories = Laboratory::query()
            ->with('studyProgram')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->whereLike('name', "%{$search}%")
                        ->orWhereLike('slug', "%{$search}%")
                        ->orWhereLike('location', "%{$search}%")
                        ->orWhereLike('description', "%{$search}%");
                });
            })
            ->when($program !== '', fn ($query) => $query->whereHas('studyProgram', fn ($q) => $q->where('slug', $program)))
            ->orderBy('name')
            ->get();

        $activeProgram = $programs->firstWhere('slug', $program);

        return view('laboratories.index', compact('laboratories', 'programs', 'search', 'program', 'activeProgram'));
    }

    public function show(Request $request, Laboratory $laboratory): View
    {
        $laboratory->load('studyProgram');

        $selectedDate = $request->date('tanggal');
        $dateValue = $selectedDate?->toDateString();

        $schedules = $laboratory->schedules()
            ->when($dateValue, fn ($query) => $query->whereDate('date', $dateValue))
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        $suggestedDates = $laboratory->schedules()
            ->whereDate('date', '>=', Carbon::today())
            ->orderBy('date')
            ->pluck('date')
            ->map(fn ($date) => $date->toDateString())
            ->unique()
            ->take(3)
            ->values();

        $availableSlots = max(0, 8 - $laboratory->schedules()->whereDate('date', Carbon::today())->count());

        return view('laboratories.show', compact('laboratory', 'schedules', 'selectedDate', 'dateValue', 'suggestedDates', 'availableSlots'));
    }
}
