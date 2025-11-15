<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Classroom\StoreClassroomRequest;
use App\Http\Requests\Classroom\UpdateClassroomRequest;
use App\Models\AcademicYear;
use App\Models\Classroom;
use App\Models\Student;
use App\Models\Teacher;
use App\Services\Academic\ClassroomServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class ClassroomController extends Controller
{
    public function __construct(private ClassroomServiceInterface $service) {}

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Classroom::query()
                ->with(['academicYear', 'homeroomTeacher.user'])
                ->select('classrooms.*');

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('academic_year', fn(Classroom $c) => $c->academicYear?->year . ' - ' . $c->academicYear?->semester)
                ->addColumn('homeroom_teacher', fn(Classroom $c) => $c->homeroomTeacher?->user?->name ?? '-')
                ->addColumn('actions', function (Classroom $row) {
                    return view('admin.classrooms.partials.actions', [
                        'editUrl' => route('admin.classrooms.edit', $row),
                        'deleteUrl' => route('admin.classrooms.destroy', $row),
                    ])->render();
                })
                ->rawColumns(['actions'])
                ->toJson();
        }

        return view('admin.classrooms.index');
    }

    public function create(): View
    {
        $years = AcademicYear::orderByDesc('year')->get();
        $teachers = Teacher::with('user')->orderBy('id', 'desc')->get();

        $selectedYearId = old('academic_year_id');
        $students = $selectedYearId
            ? $this->getAvailableStudentsForYear((int) $selectedYearId)
            : collect();

        return view('admin.classrooms.create', compact('years', 'teachers', 'students'));
    }

    public function store(StoreClassroomRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());
        return redirect()->route('admin.classrooms.index')->with('success', 'Kelas berhasil dibuat.');
    }

    public function edit(Classroom $classroom): View
    {
        $classroom->load(['students', 'homeroomTeacher', 'academicYear']);
        $years = AcademicYear::orderByDesc('year')->get();
        $teachers = Teacher::with('user')->orderBy('id', 'desc')->get();
        $yearId = (int) (old('academic_year_id', $classroom->academic_year_id));
        $students = $this->getAvailableStudentsForYear($yearId, $classroom);
        return view('admin.classrooms.edit', compact('classroom', 'years', 'teachers', 'students'));
    }

    public function update(UpdateClassroomRequest $request, Classroom $classroom): RedirectResponse
    {
        $this->service->update($classroom, $request->validated());
        return redirect()->route('admin.classrooms.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(Classroom $classroom): RedirectResponse
    {
        try {
            $this->service->delete($classroom);
            return redirect()->route('admin.classrooms.index')->with('success', 'Kelas berhasil dihapus.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function availableStudents(Request $request)
    {
        $yearId = (int) $request->query('academic_year_id');
        $classroomId = $request->query('classroom_id');

        $classroom = null;
        if ($classroomId) {
            $classroom = Classroom::find($classroomId);
        }

        if (!$yearId) {
            return response()->json(['data' => []]);
        }

        $students = $this->getAvailableStudentsForYear($yearId, $classroom);
        $payload = $students->map(function (Student $s) {
            return [
                'id' => $s->id,
                'name' => $s->user?->name,
                'nisn' => $s->nisn,
            ];
        })->values();

        return response()->json(['data' => $payload]);
    }


    private function getAvailableStudentsForYear(int $academicYearId, ?Classroom $classroom = null): Collection
    {
        $currentIds = collect();
        if ($classroom) {
            $currentIds = $classroom->students()
                ->where('classroom_student.academic_year_id', $academicYearId)
                ->where('students.status', '!=', 'Alumni')
                ->pluck('students.id');
        }

        $unassigned = Student::query()
            ->where('status', '!=', 'Alumni')
            ->whereDoesntHave('classrooms', function ($q) use ($academicYearId) {
                $q->where('classroom_student.academic_year_id', $academicYearId);
            })
            ->orderBy('id', 'desc')
            ->pluck('id');

        $ids = $unassigned->when($currentIds->isNotEmpty(), fn($c) => $c->merge($currentIds))->unique()->values();

        return Student::with('user')
            ->whereIn('id', $ids)
            ->where('status', '!=', 'Alumni')
            ->orderBy('id', 'desc')
            ->get();
    }
}
