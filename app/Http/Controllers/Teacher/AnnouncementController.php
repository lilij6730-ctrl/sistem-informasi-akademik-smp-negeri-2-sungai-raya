<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\Announcement\TeacherStoreAnnouncementRequest;
use App\Http\Requests\Announcement\TeacherUpdateAnnouncementRequest;
use App\Models\AcademicYear;
use App\Models\Announcement;
use App\Models\Classroom;
use App\Models\Schedule;
use App\Services\Academic\AnnouncementServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class AnnouncementController extends Controller
{
    public function __construct(private AnnouncementServiceInterface $service) {}

    public function index(Request $request)
    {
        $user = $request->user();
        if ($request->ajax()) {
            $query = Announcement::query()
                ->with(['classroom'])
                ->where('user_id', $user->id)
                ->select('announcements.*');

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('classroom', fn(Announcement $a) => $a->classroom?->name ?? '-')
                ->addColumn('created_at', fn(Announcement $a) => optional($a->created_at)?->format('d/m/Y H:i'))
                ->addColumn('actions', function (Announcement $row) {
                    return view('teacher.announcements.partials.actions', [
                        'editUrl' => route('teacher.announcements.edit', $row),
                        'deleteUrl' => route('teacher.announcements.destroy', $row),
                    ])->render();
                })
                ->rawColumns(['actions'])
                ->toJson();
        }

        return view('teacher.announcements.index');
    }

    public function create(Request $request): View
    {
        $teacherId = $request->user()->teacher->id;
        $activeYear = AcademicYear::where('is_active', true)->first();
        $years = AcademicYear::orderByDesc('year')->get();
        $classrooms = $this->getTeacherClassrooms($teacherId, $activeYear?->id);
        return view('teacher.announcements.create', compact('years', 'activeYear', 'classrooms'));
    }

    public function store(TeacherStoreAnnouncementRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $this->service->create($data);
        return redirect()->route('teacher.announcements.index')->with('success', 'Pengumuman berhasil dibuat.');
    }

    public function edit(Request $request, Announcement $announcement): View
    {
        if ($announcement->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak berhak mengubah pengumuman ini.');
        }
        $teacherId = $request->user()->teacher->id;
        $activeYear = AcademicYear::where('is_active', true)->first();
        $years = AcademicYear::orderByDesc('year')->get();
        $classrooms = $this->getTeacherClassrooms($teacherId, $announcement->academic_year_id ?? $activeYear?->id);
        return view('teacher.announcements.edit', compact('announcement', 'years', 'activeYear', 'classrooms'));
    }

    public function update(TeacherUpdateAnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        if ($announcement->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak berhak mengubah pengumuman ini.');
        }
        $this->service->update($announcement, $request->validated());
        return redirect()->route('teacher.announcements.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Request $request, Announcement $announcement): RedirectResponse
    {
        if ($announcement->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak berhak menghapus pengumuman ini.');
        }
        $this->service->delete($announcement);
        return redirect()->route('teacher.announcements.index')->with('success', 'Pengumuman berhasil dihapus.');
    }

    private function getTeacherClassrooms(int $teacherId, ?int $academicYearId = null): Collection
    {
        $scheduleClassroomIds = Schedule::query()
            ->when($academicYearId, fn($q) => $q->where('academic_year_id', $academicYearId))
            ->where('teacher_id', $teacherId)
            ->pluck('classroom_id')
            ->unique();

        $homeroomClassroomIds = Classroom::query()
            ->when($academicYearId, fn($q) => $q->where('academic_year_id', $academicYearId))
            ->where('teacher_id', $teacherId)
            ->pluck('id');

        $ids = $scheduleClassroomIds->merge($homeroomClassroomIds)->unique()->values();
        return Classroom::whereIn('id', $ids)->orderBy('name')->get();
    }
}
