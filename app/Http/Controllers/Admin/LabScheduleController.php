<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LabScheduleRequest;
use App\Models\Laboratory;
use App\Models\LabSchedule;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LabScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();
        $laboratoryId = $request->integer('laboratory_id');
        $date = $request->string('date')->toString();

        $schedules = LabSchedule::query()
            ->with('laboratory')
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->whereLike('activity', "%{$search}%")
                    ->orWhereLike('borrower_name', "%{$search}%");
            }))
            ->when($laboratoryId > 0, fn ($query) => $query->where('laboratory_id', $laboratoryId))
            ->when($date !== '', fn ($query) => $query->whereDate('date', $date))
            ->orderByDesc('date')
            ->orderBy('start_time')
            ->paginate(10)
            ->withQueryString();

        $laboratories = Laboratory::query()->orderBy('name')->get();

        return view('admin.lab-schedules.index', compact('schedules', 'laboratories', 'search', 'laboratoryId', 'date'));
    }

    public function create(): View
    {
        return view('admin.lab-schedules.form', [
            'labSchedule' => new LabSchedule(),
            'laboratories' => Laboratory::query()->orderBy('name')->get(),
        ]);
    }

    public function store(LabScheduleRequest $request): RedirectResponse
    {
        LabSchedule::create($request->validated());

        return redirect()->route('admin.lab-schedules.index')->with('status', 'Jadwal peminjaman berhasil ditambahkan.');
    }

    public function edit(LabSchedule $labSchedule): View
    {
        return view('admin.lab-schedules.form', [
            'labSchedule' => $labSchedule,
            'laboratories' => Laboratory::query()->orderBy('name')->get(),
        ]);
    }

    public function update(LabScheduleRequest $request, LabSchedule $labSchedule): RedirectResponse
    {
        $labSchedule->update($request->validated());

        return redirect()->route('admin.lab-schedules.index')->with('status', 'Jadwal peminjaman berhasil diperbarui.');
    }

    public function destroy(LabSchedule $labSchedule): RedirectResponse
    {
        $labSchedule->delete();

        return back()->with('status', 'Jadwal peminjaman berhasil dihapus.');
    }
}
