<?php

namespace App\Http\Controllers\Parents;

use App\Http\Controllers\Controller;
use App\Http\Requests\Parents\Announcement\FilterRequest;
use App\Models\AcademicYear;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class AnnouncementController extends Controller
{
    public function index(FilterRequest $request): View|\Illuminate\Http\JsonResponse
    {
        $parent = $request->user()->parent;

        if ($request->ajax()) {
            if (!$parent) {
                return DataTables::of(collect())->toJson();
            }

            $childClassroomIds = $parent->students()
                ->with('classrooms')
                ->get()
                ->flatMap(fn($s) => $s->classrooms->pluck('id'))
                ->unique()
                ->values();

            $query = Announcement::query()
                ->with(['classroom', 'academicYear', 'author'])
                ->whereIn('target_role', [Announcement::TARGET_ALL, Announcement::TARGET_PARENT])
                ->when($request->filled('academic_year_id'), function ($q) use ($request) {
                    $q->where(function ($qn) use ($request) {
                        $qn->whereNull('academic_year_id')
                            ->orWhere('academic_year_id', (int) $request->academic_year_id);
                    });
                })
                ->where(function ($q) use ($childClassroomIds) {
                    $q->whereNull('classroom_id');
                    if ($childClassroomIds->isNotEmpty()) {
                        $q->orWhereIn('classroom_id', $childClassroomIds);
                    }
                })
                ->select('announcements.*');

            return DataTables::of($query)
                ->filter(function ($query) use ($request) {
                    $search = $request->input('search.value');
                    if (!empty($search)) {
                        $query->where(function ($q) use ($search) {
                            $q->where('title', 'like', "%{$search}%")
                                ->orWhere('content', 'like', "%{$search}%")
                                ->orWhereHas('classroom', function ($qc) use ($search) {
                                    $qc->where('name', 'like', "%{$search}%");
                                })
                                ->orWhereHas('academicYear', function ($qa) use ($search) {
                                    $qa->where('year', 'like', "%{$search}%")
                                        ->orWhere('semester', 'like', "%{$search}%");
                                });
                        });
                    }
                })
                ->addIndexColumn()
                ->addColumn('title', fn(Announcement $a) => $a->title)
                ->addColumn('target_role', fn(Announcement $a) => $a->target_role)
                ->addColumn('classroom', fn(Announcement $a) => $a->classroom?->name ?? '-')
                ->addColumn('academic_year', fn(Announcement $a) => $a->academicYear ? ($a->academicYear->year . ' - ' . $a->academicYear->semester) : '-')
                ->addColumn('created_at', fn(Announcement $a) => optional($a->created_at)?->format('d/m/Y H:i'))
                ->addColumn('actions', function (Announcement $row) {
                    $url = route('parent.announcements.show', $row);
                    return '<a href="' . e($url) . '" class="btn btn-sm btn-outline-primary" title="Lihat"><i class="bi bi-eye"></i></a>';
                })
                ->rawColumns(['actions'])
                ->toJson();
        }

        $activeYear = AcademicYear::where('is_active', true)->first();
        $years = AcademicYear::orderByDesc('year')->get();

        return view('parent.announcements.index', compact('years', 'activeYear'));
    }

    public function show(Request $request, Announcement $announcement): View
    {
        $parent = $request->user()->parent;
        if (!$parent) {
            abort(403, 'Akun orang tua belum lengkap.');
        }
        if (!$this->canViewAnnouncement($parent, $announcement)) {
            abort(403, 'Anda tidak berhak melihat pengumuman ini.');
        }

        return view('parent.announcements.show', compact('announcement'));
    }

    private function canViewAnnouncement($parent, Announcement $announcement): bool
    {
        if (!in_array($announcement->target_role, [Announcement::TARGET_ALL, Announcement::TARGET_PARENT], true)) {
            return false;
        }

        if ($announcement->classroom_id) {
            $childClassroomIds = $parent->students()
                ->with(['classrooms' => function ($q) use ($announcement) {
                    if ($announcement->academic_year_id) {
                        $q->where('classroom_student.academic_year_id', $announcement->academic_year_id);
                    }
                }])
                ->get()
                ->flatMap(fn($s) => $s->classrooms->pluck('id'))
                ->unique()
                ->values();

            return $childClassroomIds->contains($announcement->classroom_id);
        }

        return true;
    }
}
