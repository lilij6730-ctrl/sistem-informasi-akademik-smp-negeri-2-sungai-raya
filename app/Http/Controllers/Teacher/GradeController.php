<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\Grade\StoreGradeRequest;
use App\Http\Requests\Grade\UpdateGradeRequest;
use App\Models\AcademicYear;
use App\Models\Classroom;
use App\Models\Grade;
use App\Models\Schedule;
use App\Models\Subject;
use App\Services\Academic\GradeServiceInterface;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;

class GradeController extends Controller
{
    public function __construct(private GradeServiceInterface $service) {}

    public function index(Request $request)
    {
        $teacher = $request->user()->teacher;
        if ($request->ajax()) {
            $query = Grade::query()
                ->with(['student.user', 'subject'])
                ->where('teacher_id', $teacher->id)
                ->when($request->filled('academic_year_id'), fn($q) => $q->where('academic_year_id', (int) $request->academic_year_id))
                ->when($request->filled('subject_id'), fn($q) => $q->where('subject_id', (int) $request->subject_id))
                ->select('grades.*');

            return DataTables::of($query)
                ->filter(function ($query) use ($request) {
                    $search = $request->input('search.value');
                    if (!empty($search)) {
                        $query->where(function ($q) use ($search) {
                            $q->where('type', 'like', "%{$search}%")
                                ->orWhere('score', 'like', "%{$search}%")
                                ->orWhereHas('student.user', function ($qs) use ($search) {
                                    $qs->where('name', 'like', "%{$search}%");
                                })
                                ->orWhereHas('subject', function ($qs) use ($search) {
                                    $qs->where('name', 'like', "%{$search}%");
                                });
                        });
                    }
                })
                ->addIndexColumn()
                ->addColumn('student', fn(Grade $g) => $g->student?->user?->name)
                ->addColumn('subject', fn(Grade $g) => $g->subject?->name)
                ->addColumn('type', fn(Grade $g) => $g->type)
                ->addColumn('score', fn(Grade $g) => number_format((float)$g->score, 2))
                ->addColumn('actions', function (Grade $row) {
                    return view('teacher.grades.partials.actions', [
                        'editUrl' => route('teacher.grades.edit', $row),
                    ])->render();
                })
                ->rawColumns(['actions'])
                ->toJson();
        }

        $activeYear = AcademicYear::where('is_active', true)->first();
        $years = AcademicYear::orderByDesc('year')->get();

        $subjectIds = Schedule::query()
            ->where('teacher_id', $teacher->id)
            ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->pluck('subject_id')->unique()->values();
        $subjects = Subject::whereIn('id', $subjectIds)->orderBy('name')->get();

        return view('teacher.grades.index', compact('years', 'subjects', 'activeYear'));
    }

    public function create(Request $request): View
    {
        $teacher = $request->user()->teacher;
        $activeYear = AcademicYear::where('is_active', true)->first();
        $years = AcademicYear::orderByDesc('year')->get();

        $schedules = Schedule::with(['classroom', 'subject'])
            ->where('teacher_id', $teacher->id)
            ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->orderBy('classroom_id')
            ->get();

        $classroomIds = $schedules->pluck('classroom_id')->unique()->all();
        $classrooms = Classroom::whereIn('id', $classroomIds)
            ->with(['students' => function ($q) use ($activeYear) {
                if ($activeYear) {
                    $q->wherePivot('academic_year_id', $activeYear->id);
                }
                $q->with('user');
            }])
            ->get();

        $subjects = Subject::whereIn('id', $schedules->pluck('subject_id')->unique()->values())->orderBy('name')->get();

        return view('teacher.grades.create', compact('years', 'subjects', 'classrooms', 'activeYear'));
    }

    public function store(StoreGradeRequest $request): RedirectResponse
    {
        $teacherId = $request->user()->teacher->id;
        try {
            $this->service->create($request->validated(), $teacherId);
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
        return redirect()->route('teacher.grades.index')->with('success', 'Nilai berhasil disimpan.');
    }

    public function edit(Request $request, Grade $grade): View
    {
        $teacherId = $request->user()?->teacher?->id;
        if (!$teacherId || !$this->service->canAccess($teacherId, (int)$grade->student_id, (int)$grade->subject_id, (int)$grade->academic_year_id)) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah nilai ini.');
        }
        $grade->load(['student.user', 'subject']);
        return view('teacher.grades.edit', compact('grade'));
    }

    public function update(UpdateGradeRequest $request, Grade $grade): RedirectResponse
    {
        $teacherId = $request->user()->teacher->id;
        try {
            $this->service->update($grade, $request->validated(), $teacherId);
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
        return redirect()->route('teacher.grades.index')->with('success', 'Nilai berhasil diperbarui.');
    }
}
