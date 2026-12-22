<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\StoresUploadedImages;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LaboratoryRequest;
use App\Models\Laboratory;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LaboratoryController extends Controller
{
    use StoresUploadedImages;

    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();
        $studyProgramId = $request->integer('study_program_id');

        $laboratories = Laboratory::query()
            ->with('studyProgram')
            ->withCount('schedules')
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->whereLike('name', "%{$search}%")
                    ->orWhereLike('slug', "%{$search}%")
                    ->orWhereLike('location', "%{$search}%")
                    ->orWhereLike('head_name', "%{$search}%");
            }))
            ->when($studyProgramId > 0, fn ($query) => $query->where('study_program_id', $studyProgramId))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $studyPrograms = StudyProgram::query()->orderBy('name')->get();

        return view('admin.laboratories.index', compact('laboratories', 'studyPrograms', 'search', 'studyProgramId'));
    }

    public function create(): View
    {
        return view('admin.laboratories.form', [
            'laboratory' => new Laboratory(),
            'studyPrograms' => StudyProgram::query()->orderBy('name')->get(),
        ]);
    }

    public function store(LaboratoryRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['image_path'] = $this->storeImage($request->file('image'), 'uploads/laboratories');

        Laboratory::create($data);

        return redirect()->route('admin.laboratories.index')->with('status', 'Laboratorium berhasil ditambahkan.');
    }

    public function edit(Laboratory $laboratory): View
    {
        return view('admin.laboratories.form', [
            'laboratory' => $laboratory,
            'studyPrograms' => StudyProgram::query()->orderBy('name')->get(),
        ]);
    }

    public function update(LaboratoryRequest $request, Laboratory $laboratory): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['image_path'] = $this->storeImage($request->file('image'), 'uploads/laboratories', $laboratory->image_path);

        $laboratory->update($data);

        return redirect()->route('admin.laboratories.index')->with('status', 'Laboratorium berhasil diperbarui.');
    }

    public function destroy(Laboratory $laboratory): RedirectResponse
    {
        $this->deleteImage($laboratory->image_path);
        $laboratory->delete();

        return back()->with('status', 'Laboratorium berhasil dihapus.');
    }
}
