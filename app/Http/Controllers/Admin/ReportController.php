<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Reports\GenerateAttendanceRecapRequest;
use App\Http\Requests\Reports\GenerateReportCardRequest;
use App\Http\Requests\Reports\GenerateTranscriptRequest;
use App\Models\AcademicYear;
use App\Models\Classroom;
use App\Models\Student;
use App\Services\Academic\ReportsServiceInterface;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ReportController extends Controller
{
    public function __construct(private ReportsServiceInterface $service) {}

    public function index(Request $request)
    {
        $academicYears = AcademicYear::orderByDesc('is_active')->orderBy('year')->get(['id', 'year', 'semester', 'is_active']);
        $classrooms = Classroom::orderBy('name')->get(['id', 'name']);

        return view('admin.reports.index', compact('academicYears', 'classrooms'));
    }

    public function studentsData(Request $request)
    {
        $query = Student::query()
            ->join('users as u', 'u.id', '=', 'students.user_id')
            ->select(['students.id', 'students.nisn', 'u.name as name']);

        return DataTables::of($query)
            ->addColumn('action', function ($row) {
                return '';
            })
            ->toJson();
    }

    public function reportCard(GenerateReportCardRequest $request)
    {
        $data = $this->service->getReportCardData($request->integer('student_id'), $request->integer('academic_year_id'));
        return view('admin.reports.prints.report-card', $data);
    }

    public function attendanceRecap(GenerateAttendanceRecapRequest $request)
    {
        $data = $this->service->getAttendanceRecapData(
            $request->integer('classroom_id'),
            $request->integer('academic_year_id'),
            $request->integer('month'),
            $request->integer('year')
        );
        return view('admin.reports.prints.attendance-recap', $data);
    }

    public function transcript(GenerateTranscriptRequest $request)
    {
        $data = $this->service->getTranscriptData($request->integer('student_id'));
        return view('admin.reports.prints.transcript', $data);
    }
}
