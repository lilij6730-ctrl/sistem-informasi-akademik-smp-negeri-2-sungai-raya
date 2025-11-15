<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Monitoring\AttendanceFilterRequest;
use App\Http\Requests\Monitoring\GradeFilterRequest;
use App\Models\AcademicYear;
use App\Models\Classroom;
use App\Models\Subject;
use App\Models\Teacher;
use App\Services\Academic\MonitoringServiceInterface;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class MonitoringController extends Controller
{
    public function __construct(private MonitoringServiceInterface $service) {}

    public function grades(GradeFilterRequest $request)
    {
        if ($request->ajax()) {
            $query = $this->service->gradesQuery($request->validated());

            return DataTables::of($query)
                ->editColumn('student_name', fn($row) => $row->student_name)
                ->editColumn('nisn', fn($row) => $row->nisn)
                ->editColumn('classroom_name', fn($row) => $row->classroom_name)
                ->editColumn('subject_name', fn($row) => $row->subject_name)
                ->editColumn('teacher_name', fn($row) => $row->teacher_name)
                ->editColumn('academic_year', fn($row) => $row->academic_year)
                ->editColumn('type', fn($row) => $row->type)
                ->editColumn('score', fn($row) => number_format((float)$row->score, 2))
                ->filterColumn('student_name', function ($q, $keyword) {
                    $q->whereRaw('LOWER(su.name) LIKE ?', ['%' . strtolower($keyword) . '%']);
                })
                ->filterColumn('teacher_name', function ($q, $keyword) {
                    $q->whereRaw('LOWER(tu.name) LIKE ?', ['%' . strtolower($keyword) . '%']);
                })
                ->filterColumn('subject_name', function ($q, $keyword) {
                    $q->whereRaw('LOWER(subjects.name) LIKE ?', ['%' . strtolower($keyword) . '%']);
                })
                ->filterColumn('classroom_name', function ($q, $keyword) {
                    $q->whereRaw('LOWER(classrooms.name) LIKE ?', ['%' . strtolower($keyword) . '%']);
                })
                ->toJson();
        }

        // Filter options
        $academicYears = AcademicYear::orderByDesc('is_active')->orderBy('year')->get(['id', 'year', 'semester', 'is_active']);
        $subjects = Subject::orderBy('name')->get(['id', 'name']);
        $teachers = Teacher::query()
            ->join('users as tu', 'tu.id', '=', 'teachers.user_id')
            ->orderBy('tu.name')
            ->get(['teachers.id', 'tu.name']);
        $classrooms = Classroom::orderBy('name')->get(['id', 'name']);

        return view('admin.monitoring.grades', compact('academicYears', 'subjects', 'teachers', 'classrooms'));
    }

    public function attendance(AttendanceFilterRequest $request)
    {
        if ($request->ajax()) {
            $query = $this->service->attendanceQuery($request->validated());

            return DataTables::of($query)
                ->editColumn('date', fn($row) => $row->date)
                ->editColumn('status', fn($row) => $row->status)
                ->editColumn('notes', fn($row) => $row->notes)
                ->editColumn('student_name', fn($row) => $row->student_name)
                ->editColumn('nisn', fn($row) => $row->nisn)
                ->editColumn('classroom_name', fn($row) => $row->classroom_name)
                ->editColumn('subject_name', fn($row) => $row->subject_name)
                ->editColumn('teacher_name', fn($row) => $row->teacher_name)
                ->editColumn('academic_year', fn($row) => $row->academic_year)
                ->filterColumn('student_name', function ($q, $keyword) {
                    $q->whereRaw('LOWER(su.name) LIKE ?', ['%' . strtolower($keyword) . '%']);
                })
                ->filterColumn('teacher_name', function ($q, $keyword) {
                    $q->whereRaw('LOWER(tu.name) LIKE ?', ['%' . strtolower($keyword) . '%']);
                })
                ->filterColumn('subject_name', function ($q, $keyword) {
                    $q->whereRaw('LOWER(subjects.name) LIKE ?', ['%' . strtolower($keyword) . '%']);
                })
                ->filterColumn('classroom_name', function ($q, $keyword) {
                    $q->whereRaw('LOWER(classrooms.name) LIKE ?', ['%' . strtolower($keyword) . '%']);
                })
                ->toJson();
        }

        // Filter options
        $academicYears = AcademicYear::orderByDesc('is_active')->orderBy('year')->get(['id', 'year', 'semester', 'is_active']);
        $subjects = Subject::orderBy('name')->get(['id', 'name']);
        $teachers = Teacher::query()
            ->join('users as tu', 'tu.id', '=', 'teachers.user_id')
            ->orderBy('tu.name')
            ->get(['teachers.id', 'tu.name']);
        $classrooms = Classroom::orderBy('name')->get(['id', 'name']);

        return view('admin.monitoring.attendance', compact('academicYears', 'subjects', 'teachers', 'classrooms'));
    }
}
