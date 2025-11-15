<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Announcement\StoreAnnouncementRequest;
use App\Http\Requests\Announcement\UpdateAnnouncementRequest;
use App\Models\AcademicYear;
use App\Models\Announcement;
use App\Models\Classroom;
use App\Services\Academic\AnnouncementServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class AnnouncementController extends Controller
{
    public function __construct(private AnnouncementServiceInterface $service) {}

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Announcement::query()->with(['author']);
            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('target_role', fn(Announcement $a) => $a->target_role)
                ->addColumn('author', fn(Announcement $a) => $a->author?->name ?? '-')
                ->addColumn('created_at', fn(Announcement $a) => $a->created_at?->format('d/m/Y H:i'))
                ->addColumn('actions', function (Announcement $row) {
                    return view('admin.announcements.partials.actions', [
                        'editUrl' => route('admin.announcements.edit', $row),
                        'deleteUrl' => route('admin.announcements.destroy', $row),
                    ])->render();
                })
                ->rawColumns(['actions'])
                ->toJson();
        }

        return view('admin.announcements.index');
    }

    public function create(): View
    {
        $academicYears = AcademicYear::orderByDesc('is_active')->orderByDesc('id')->get();
        $classrooms = Classroom::orderBy('name')->get();
        return view('admin.announcements.create', compact('academicYears', 'classrooms'));
    }

    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $this->service->create($data);
        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil dibuat.');
    }

    public function edit(Announcement $announcement): View
    {
        $academicYears = AcademicYear::orderByDesc('is_active')->orderByDesc('id')->get();
        $classrooms = Classroom::orderBy('name')->get();
        return view('admin.announcements.edit', compact('announcement', 'academicYears', 'classrooms'));
    }

    public function update(UpdateAnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $this->service->update($announcement, $request->validated());
        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $this->service->delete($announcement);
        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil dihapus.');
    }
}
