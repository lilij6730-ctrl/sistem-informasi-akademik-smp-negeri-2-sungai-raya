<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Schedule\StoreScheduleRequest;
use App\Http\Requests\Schedule\UpdateScheduleRequest;
use App\Models\AcademicYear;
use App\Models\Classroom;
use App\Models\Schedule;
use App\Models\Subject;
use App\Models\Teacher;
use App\Services\Academic\ScheduleServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class ScheduleController extends Controller
{
    public function __construct(private ScheduleServiceInterface $service) {}

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Schedule::query()
                ->with(['academicYear', 'classroom', 'subject', 'teacher.user'])
                ->select('schedules.*');

            return DataTables::of($query)
                ->filter(function ($query) use ($request) {
                    $search = $request->input('search.value');
                    if (!empty($search)) {
                        $query->where(function ($q) use ($search) {
                            $q->where('day_of_week', 'like', "%{$search}%")
                                ->orWhere('start_time', 'like', "%{$search}%")
                                ->orWhere('end_time', 'like', "%{$search}%")
                                ->orWhereHas('academicYear', function ($qa) use ($search) {
                                    $qa->where('year', 'like', "%{$search}%")
                                        ->orWhere('semester', 'like', "%{$search}%");
                                })
                                ->orWhereHas('classroom', function ($qc) use ($search) {
                                    $qc->where('name', 'like', "%{$search}%");
                                })
                                ->orWhereHas('subject', function ($qs) use ($search) {
                                    $qs->where('name', 'like', "%{$search}%");
                                })
                                ->orWhereHas('teacher.user', function ($qt) use ($search) {
                                    $qt->where('name', 'like', "%{$search}%");
                                });
                        });
                    }
                })
                ->addIndexColumn()
                ->addColumn('academic_year', fn(Schedule $s) => $s->academicYear?->year . ' - ' . $s->academicYear?->semester)
                ->addColumn('classroom', fn(Schedule $s) => $s->classroom?->name)
                ->addColumn('subject', fn(Schedule $s) => $s->subject?->name)
                ->addColumn('teacher', fn(Schedule $s) => $s->teacher?->user?->name)
                ->addColumn('time', fn(Schedule $s) => sprintf('%s, %s - %s', $s->day_of_week, substr($s->start_time, 0, 5), substr($s->end_time, 0, 5)))
                ->addColumn('actions', function (Schedule $row) {
                    return view('admin.schedules.partials.actions', [
                        'editUrl' => route('admin.schedules.edit', $row),
                        'deleteUrl' => route('admin.schedules.destroy', $row),
                    ])->render();
                })
                ->rawColumns(['actions'])
                ->toJson();
        }

        return view('admin.schedules.index');
    }

    public function create(): View
    {
        $years = AcademicYear::orderByDesc('year')->get();
        $classrooms = Classroom::orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();
        $teachers = Teacher::with('user')->orderBy('id', 'desc')->get();
        return view('admin.schedules.create', compact('years', 'classrooms', 'subjects', 'teachers'));
    }

    public function store(StoreScheduleRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());
        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil dibuat.');
    }

    public function edit(Schedule $schedule): View
    {
        $schedule->load(['academicYear', 'classroom', 'subject', 'teacher.user']);
        $years = AcademicYear::orderByDesc('year')->get();
        $classrooms = Classroom::orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();
        $teachers = Teacher::with('user')->orderBy('id', 'desc')->get();
        return view('admin.schedules.edit', compact('schedule', 'years', 'classrooms', 'subjects', 'teachers'));
    }

    public function update(UpdateScheduleRequest $request, Schedule $schedule): RedirectResponse
    {
        $this->service->update($schedule, $request->validated());
        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule): RedirectResponse
    {
        try {
            $this->service->delete($schedule);
            return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil dihapus.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
