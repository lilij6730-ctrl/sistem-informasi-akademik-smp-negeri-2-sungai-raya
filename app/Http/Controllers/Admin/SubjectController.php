<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Subject\StoreSubjectRequest;
use App\Http\Requests\Subject\UpdateSubjectRequest;
use App\Models\Subject;
use App\Services\Academic\SubjectServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class SubjectController extends Controller
{
    public function __construct(private SubjectServiceInterface $service) {}

    public function index(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::of(Subject::query())
                ->addIndexColumn()
                ->addColumn('actions', function (Subject $row) {
                    return view('admin.subjects.partials.actions', [
                        'editUrl' => route('admin.subjects.edit', $row),
                        'deleteUrl' => route('admin.subjects.destroy', $row),
                    ])->render();
                })
                ->rawColumns(['actions'])
                ->toJson();
        }

        return view('admin.subjects.index');
    }

    public function create(): View
    {
        return view('admin.subjects.create');
    }

    public function store(StoreSubjectRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());
        return redirect()->route('admin.subjects.index')->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function edit(Subject $subject): View
    {
        return view('admin.subjects.edit', compact('subject'));
    }

    public function update(UpdateSubjectRequest $request, Subject $subject): RedirectResponse
    {
        $this->service->update($subject, $request->validated());
        return redirect()->route('admin.subjects.index')->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        try {
            $this->service->delete($subject);
            return redirect()->route('admin.subjects.index')->with('success', 'Mata pelajaran berhasil dihapus.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
