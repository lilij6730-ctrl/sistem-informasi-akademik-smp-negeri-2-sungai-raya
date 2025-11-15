<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\Grade\FilterRequest;
use App\Models\AcademicYear;
use App\Models\Grade;
use App\Models\Schedule;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class GradeController extends Controller
{
    public function index(FilterRequest $request): View|\Illuminate\Http\JsonResponse
    {
        $student = $request->user()->student;

        if ($request->ajax()) {
            $query = Grade::query()
                ->with(['subject', 'teacher.user', 'academicYear'])
                ->where('student_id', $student->id)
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
                                ->orWhereHas('subject', function ($qs) use ($search) {
                                    $qs->where('name', 'like', "%{$search}%");
                                })
                                ->orWhereHas('teacher.user', function ($qs) use ($search) {
                                    $qs->where('name', 'like', "%{$search}%");
                                })
                                ->orWhereHas('academicYear', function ($qa) use ($search) {
                                    $qa->where('year', 'like', "%{$search}%")
                                        ->orWhere('semester', 'like', "%{$search}%");
                                });
                        });
                    }
                })
                ->addIndexColumn()
                ->addColumn('subject', fn(Grade $g) => $g->subject?->name)
                ->addColumn('type', fn(Grade $g) => $g->type)
                ->addColumn('score', fn(Grade $g) => number_format((float) $g->score, 2))
                ->addColumn('teacher', fn(Grade $g) => $g->teacher?->user?->name)
                ->addColumn('academic_year', fn(Grade $g) => $g->academicYear ? ($g->academicYear->year . ' - ' . $g->academicYear->semester) : '-')
                ->toJson();
        }

        $activeYear = AcademicYear::where('is_active', true)->first();
        $years = AcademicYear::orderByDesc('year')->get();

        $subjectIds = Schedule::query()
            ->whereHas('classroom.students', function ($q) use ($student, $activeYear) {
                $q->where('students.id', $student->id);
                if ($activeYear) {
                    $q->where('classroom_student.academic_year_id', $activeYear->id);
                }
            })
            ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->pluck('subject_id')
            ->unique()
            ->values();

        $subjects = Subject::whereIn('id', $subjectIds)->orderBy('name')->get();

        return view('student.grades.index', compact('years', 'subjects', 'activeYear'));
    }
}
