<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\Attendance\StoreAttendanceRequest;
use App\Http\Requests\Attendance\UpdateAttendanceRequest;
use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Schedule;
use App\Services\Academic\AttendanceServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class AttendanceController extends Controller
{
    public function __construct(private AttendanceServiceInterface $service) {}

    public function index(Request $request)
    {
        $teacher = $request->user()->teacher;
        if ($request->ajax()) {
            $query = Attendance::query()
                ->with(['student.user', 'schedule.subject', 'schedule.classroom'])
                ->whereHas('schedule', fn($q) => $q->where('teacher_id', $teacher->id))
                ->when($request->filled('date'), fn($q) => $q->whereDate('date', $request->date))
                ->when($request->filled('schedule_id'), fn($q) => $q->where('schedule_id', (int)$request->schedule_id))
                ->select('attendances.*');

            return DataTables::of($query)
                ->filter(function ($query) use ($request) {
                    $search = $request->input('search.value');
                    if ($search) {
                        $query->where(function ($q) use ($search) {
                            $q->orWhere('status', 'like', "%{$search}%")
                                ->orWhereHas('student.user', fn($qs) => $qs->where('name', 'like', "%{$search}%"))
                                ->orWhereHas('schedule.subject', fn($qs) => $qs->where('name', 'like', "%{$search}%"))
                                ->orWhereHas('schedule.classroom', fn($qs) => $qs->where('name', 'like', "%{$search}%"));
                        });
                    }
                })
                ->addIndexColumn()
                ->addColumn('student', fn(Attendance $a) => $a->student?->user?->name)
                ->addColumn('classroom', fn(Attendance $a) => $a->schedule?->classroom?->name)
                ->addColumn('subject', fn(Attendance $a) => $a->schedule?->subject?->name)
                ->addColumn('date', fn(Attendance $a) => $a->date)
                ->addColumn('status', fn(Attendance $a) => $a->status)
                ->addColumn('actions', function (Attendance $row) {
                    return view('teacher.attendance.partials.actions', [
                        'editUrl' => route('teacher.attendance.edit', [
                            'schedule' => $row->schedule_id,
                            'date' => $row->date,
                        ]),
                    ])->render();
                })
                ->rawColumns(['actions'])
                ->toJson();
        }

        $activeYear = AcademicYear::where('is_active', true)->first();
        $schedules = Schedule::with(['classroom', 'subject'])
            ->where('teacher_id', $teacher->id)
            ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->orderBy('classroom_id')
            ->get();

        return view('teacher.attendance.index', compact('schedules'));
    }

    public function create(Request $request): View
    {
        $teacher = $request->user()->teacher;
        $schedules = Schedule::with(['classroom', 'subject'])
            ->where('teacher_id', $teacher->id)
            ->orderBy('classroom_id')
            ->get();

        $scheduleId = (int)$request->get('schedule_id', 0);
        $date = $request->get('date', now()->toDateString());
        $students = [];
        $attendanceMap = [];
        if ($scheduleId) {
            if (!$this->service->canAccessSchedule($teacher->id, $scheduleId)) {
                abort(403);
            }
            $students = $this->service->getStudentsForSchedule($teacher->id, $scheduleId);
            $attendanceMap = $this->service->getAttendanceMap($teacher->id, $scheduleId, $date);
        }

        return view('teacher.attendance.create', compact('schedules', 'scheduleId', 'date', 'students', 'attendanceMap'));
    }

    public function store(StoreAttendanceRequest $request): RedirectResponse
    {
        $teacherId = $request->user()->teacher->id;
        $data = $request->validated();
        try {
            $this->service->upsertBulk($teacherId, (int)$data['schedule_id'], (string)$data['date'], $data['attendances']);
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Gagal menyimpan absensi: ' . $e->getMessage());
        }
        return redirect()->route('teacher.attendance.index')->with('success', 'Absensi berhasil disimpan.');
    }

    public function edit(Request $request, Schedule $schedule): View
    {
        $teacher = $request->user()->teacher;
        $date = $request->get('date', now()->toDateString());
        if (!$this->service->canAccessSchedule($teacher->id, $schedule->id)) {
            abort(403);
        }
        $students = $this->service->getStudentsForSchedule($teacher->id, $schedule->id);
        $attendanceMap = $this->service->getAttendanceMap($teacher->id, $schedule->id, $date);

        $schedules = Schedule::with(['classroom', 'subject'])
            ->where('teacher_id', $teacher->id)
            ->orderBy('classroom_id')
            ->get();

        $scheduleId = $schedule->id;
        return view('teacher.attendance.edit', compact('schedules', 'scheduleId', 'date', 'students', 'attendanceMap'));
    }

    public function update(UpdateAttendanceRequest $request): RedirectResponse
    {
        $teacherId = $request->user()->teacher->id;
        $data = $request->validated();
        try {
            $this->service->upsertBulk($teacherId, (int)$data['schedule_id'], (string)$data['date'], $data['attendances']);
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Gagal memperbarui absensi: ' . $e->getMessage());
        }
        return redirect()->route('teacher.attendance.index')->with('success', 'Absensi berhasil diperbarui.');
    }
}
