<?php

namespace App\Http\Controllers\Parents;

use App\Http\Controllers\Controller;
use App\Http\Requests\Parents\Attendance\FilterRequest;
use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Schedule;
use App\Models\Subject;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class AttendanceController extends Controller
{
    public function index(FilterRequest $request): View|\Illuminate\Http\JsonResponse
    {
        $parent = $request->user()->parent;

        if ($request->ajax()) {
            $childIds = $parent->students()->pluck('id');

            $query = Attendance::query()
                ->with(['schedule.subject', 'schedule.teacher.user', 'schedule.academicYear', 'student.user'])
                ->whereIn('student_id', $childIds)
                ->when($request->filled('student_id'), fn($q) => $q->where('student_id', (int) $request->student_id))
                ->when($request->filled('academic_year_id'), function ($q) use ($request) {
                    $q->whereHas('schedule', function ($qs) use ($request) {
                        $qs->where('academic_year_id', (int) $request->academic_year_id);
                    });
                })
                ->when($request->filled('subject_id'), function ($q) use ($request) {
                    $q->whereHas('schedule', function ($qs) use ($request) {
                        $qs->where('subject_id', (int) $request->subject_id);
                    });
                })
                ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
                ->when($request->filled('date_from'), fn($q) => $q->whereDate('date', '>=', $request->date_from))
                ->when($request->filled('date_to'), fn($q) => $q->whereDate('date', '<=', $request->date_to))
                ->select('attendances.*');

            return DataTables::of($query)
                ->filter(function ($query) use ($request) {
                    $search = $request->input('search.value');
                    if (!empty($search)) {
                        $query->where(function ($q) use ($search) {
                            $q->where('status', 'like', "%{$search}%")
                                ->orWhere('notes', 'like', "%{$search}%")
                                ->orWhereHas('student.user', function ($qs) use ($search) {
                                    $qs->where('name', 'like', "%{$search}%");
                                })
                                ->orWhereHas('schedule.subject', function ($qs) use ($search) {
                                    $qs->where('name', 'like', "%{$search}%");
                                })
                                ->orWhereHas('schedule.teacher.user', function ($qs) use ($search) {
                                    $qs->where('name', 'like', "%{$search}%");
                                })
                                ->orWhereHas('schedule.academicYear', function ($qa) use ($search) {
                                    $qa->where('year', 'like', "%{$search}%")
                                        ->orWhere('semester', 'like', "%{$search}%");
                                });
                        });
                    }
                })
                ->addIndexColumn()
                ->addColumn('date', fn(Attendance $a) => $a->date)
                ->addColumn('student', fn(Attendance $a) => $a->student?->user?->name)
                ->addColumn('status', fn(Attendance $a) => $a->status)
                ->addColumn('notes', fn(Attendance $a) => $a->notes)
                ->addColumn('subject', fn(Attendance $a) => $a->schedule?->subject?->name)
                ->addColumn('teacher', fn(Attendance $a) => $a->schedule?->teacher?->user?->name)
                ->addColumn('academic_year', fn(Attendance $a) => $a->schedule?->academicYear ? ($a->schedule->academicYear->year . ' - ' . $a->schedule->academicYear->semester) : '-')
                ->toJson();
        }

        $activeYear = AcademicYear::where('is_active', true)->first();
        $years = AcademicYear::orderByDesc('year')->get();

        $childIds = $parent->students()->pluck('id')->all();

        $subjectIds = Schedule::query()
            ->whereHas('classroom.students', function ($q) use ($childIds, $activeYear) {
                $q->whereIn('students.id', $childIds);
                if ($activeYear) {
                    $q->where('classroom_student.academic_year_id', $activeYear->id);
                }
            })
            ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->pluck('subject_id')
            ->unique()
            ->values();

        $subjects = Subject::whereIn('id', $subjectIds)->orderBy('name')->get();
        $children = $parent->students()->with('user')->get()->sortBy(fn($s) => $s->user?->name ?? '');
        $statuses = ['Hadir', 'Sakit', 'Izin', 'Alfa'];

        return view('parent.attendance.index', compact('years', 'subjects', 'activeYear', 'children', 'statuses'));
    }
}
