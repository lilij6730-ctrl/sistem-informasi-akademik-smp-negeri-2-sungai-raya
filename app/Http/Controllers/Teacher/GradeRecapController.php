<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\Grade\RecapFilterRequest;
use App\Models\AcademicYear;
use App\Models\Schedule;
use App\Services\Academic\GradeRecapServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class GradeRecapController extends Controller
{
    public function __construct(private GradeRecapServiceInterface $service) {}

    public function index(Request $request): View
    {
        $teacher = $request->user()?->teacher;
        abort_unless($teacher, 403);

        $activeYear = AcademicYear::where('is_active', true)->first();
        $years = AcademicYear::orderByDesc('year')->get();

        $classroomIds = Schedule::query()
            ->where('teacher_id', $teacher->id)
            ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->pluck('classroom_id')->unique()->values();

        $subjectIds = Schedule::query()
            ->where('teacher_id', $teacher->id)
            ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->pluck('subject_id')->unique()->values();

        return view('teacher.grades.recap', [
            'years' => $years,
            'activeYear' => $activeYear,
            'initialClassroomIds' => $classroomIds,
            'initialSubjectIds' => $subjectIds,
        ]);
    }

    public function classrooms(Request $request): JsonResponse
    {
        $teacher = $request->user()?->teacher;
        abort_unless($teacher, 403);

        $academicYearId = (int) $request->integer('academic_year_id');
        $classrooms = $this->service->getTeacherClassrooms($teacher->id, $academicYearId);
        return response()->json($classrooms);
    }

    public function subjects(Request $request): JsonResponse
    {
        $teacher = $request->user()?->teacher;
        abort_unless($teacher, 403);

        $academicYearId = (int) $request->integer('academic_year_id');
        $classroomId = (int) $request->integer('classroom_id');
        $subjects = $this->service->getTeacherSubjects($teacher->id, $academicYearId, $classroomId ?: null);
        return response()->json($subjects);
    }

    public function data(Request $request)
    {
        $teacherId = (int) $request->user()?->teacher?->id;
        if (!$teacherId) {
            abort(403);
        }

        $ayId = (int) $request->query('academic_year_id');
        $classroomId = (int) $request->query('classroom_id');
        $subjectId = (int) $request->query('subject_id');

        if (empty($ayId) || empty($classroomId) || empty($subjectId)) {
            return DataTables::of(collect())->toJson();
        }

        $query = $this->service->recapQuery($teacherId, $ayId, $classroomId, $subjectId);

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('tugas', fn($row) => is_null($row->tugas) ? '-' : number_format((float)$row->tugas, 2))
            ->editColumn('ulhar', fn($row) => is_null($row->ulhar) ? '-' : number_format((float)$row->ulhar, 2))
            ->editColumn('uts', fn($row) => is_null($row->uts) ? '-' : number_format((float)$row->uts, 2))
            ->editColumn('uas', fn($row) => is_null($row->uas) ? '-' : number_format((float)$row->uas, 2))
            ->editColumn('rata2', fn($row) => is_null($row->rata2) ? '-' : number_format((float)$row->rata2, 2))
            ->toJson();
    }
}
