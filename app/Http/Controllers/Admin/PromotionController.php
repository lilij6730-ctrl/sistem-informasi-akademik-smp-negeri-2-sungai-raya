<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Promotion\ProcessPromotionRequest;
use App\Http\Requests\Promotion\ProcessGraduationRequest;
use App\Models\AcademicYear;
use App\Models\Classroom;
use App\Models\Student;
use App\Services\Academic\PromotionServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PromotionController extends Controller
{
    public function __construct(private PromotionServiceInterface $service) {}

    public function index(): View
    {
        $years = AcademicYear::orderByDesc('year')->get();
        return view('admin.promotions.index', compact('years'));
    }

    public function classes(Request $request)
    {
        $yearId = (int) $request->query('academic_year_id');
        $classes = Classroom::where('academic_year_id', $yearId)->orderBy('name')->get(['id', 'name']);
        return response()->json($classes);
    }

    public function students(Request $request)
    {
        $yearId = (int) $request->query('academic_year_id');
        $classId = (int) $request->query('classroom_id');
        $excludeYearId = (int) ($request->query('exclude_year_id') ?? 0);
        $students = Student::query()
            ->select('students.id', 'users.name', 'students.nisn')
            ->join('users', 'users.id', '=', 'students.user_id')
            ->join('classroom_student as cs', 'cs.student_id', '=', 'students.id')
            ->where('cs.academic_year_id', $yearId)
            ->where('cs.classroom_id', $classId)
            ->where(function ($q) {
                $q->whereNull('students.status')
                    ->orWhere('students.status', '!=', 'Alumni');
            })
            ->when($excludeYearId > 0, function ($q) use ($excludeYearId) {
                $q->whereNotExists(function ($sub) use ($excludeYearId) {
                    $sub->from('classroom_student as tgt')
                        ->whereColumn('tgt.student_id', 'students.id')
                        ->where('tgt.academic_year_id', $excludeYearId);
                });
            })
            ->orderBy('users.name')
            ->get();
        return response()->json($students);
    }

    public function promote(ProcessPromotionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $count = $this->service->promote(
            (int) $data['from_academic_year_id'],
            (int) $data['from_classroom_id'],
            (int) $data['to_academic_year_id'],
            (int) $data['to_classroom_id'],
            $data['student_ids'] ?? null,
        );
        if ($count === 0) {
            return redirect()->route('admin.promotions.index')->with('error', 'Tidak ada perubahan yang diproses. Periksa pilihan Anda.');
        }
        return redirect()->route('admin.promotions.index')->with('success', "Kenaikan kelas berhasil diproses untuk {$count} siswa.");
    }

    public function graduate(ProcessGraduationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $count = $this->service->graduate(
            (int) $data['academic_year_id'],
            (int) $data['classroom_id'],
            $data['student_ids']
        );
        return redirect()->route('admin.promotions.index')->with('success', "Kelulusan berhasil diproses untuk {$count} siswa.");
    }
}
