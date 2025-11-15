<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AcademicYear\StoreAcademicYearRequest;
use App\Http\Requests\AcademicYear\UpdateAcademicYearRequest;
use App\Models\AcademicYear;
use App\Services\Academic\AcademicYearServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\View as ViewFacade;

class AcademicYearController extends Controller
{
    public function __construct(private AcademicYearServiceInterface $service) {}


    public function index(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::of(AcademicYear::query())
                ->addIndexColumn()
                ->editColumn('is_active', function (AcademicYear $row) {
                    return $row->is_active ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>';
                })
                ->addColumn('actions', function (AcademicYear $row) {
                    return ViewFacade::make('admin.academic-years.partials.actions', [
                        'editUrl' => route('admin.academic-years.edit', $row),
                        'deleteUrl' => route('admin.academic-years.destroy', $row),
                        'activateUrl' => route('admin.academic-years.activate', $row),
                        'isActive' => $row->is_active,
                    ])->render();
                })
                ->rawColumns(['is_active', 'actions'])
                ->toJson();
        }

        return view('admin.academic-years.index');
    }

    public function create(): View
    {
        return view('admin.academic-years.create');
    }

    public function store(StoreAcademicYearRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());

        return redirect()
            ->route('admin.academic-years.index')
            ->with('success', 'Tahun ajaran berhasil dibuat.');
    }

    public function edit(AcademicYear $academicYear): View
    {
        return view('admin.academic-years.edit', compact('academicYear'));
    }

    public function update(UpdateAcademicYearRequest $request, AcademicYear $academicYear): RedirectResponse
    {
        $this->service->update($academicYear, $request->validated());

        return redirect()
            ->route('admin.academic-years.index')
            ->with('success', 'Tahun ajaran berhasil diperbarui.');
    }

    public function destroy(AcademicYear $academicYear): RedirectResponse
    {
        try {
            $this->service->delete($academicYear);
            return redirect()->route('admin.academic-years.index')->with('success', 'Tahun ajaran berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function activate(AcademicYear $academicYear): RedirectResponse
    {
        $this->service->setActive($academicYear);
        return redirect()->route('admin.academic-years.index')->with('success', 'Tahun ajaran telah diaktifkan.');
    }
}
