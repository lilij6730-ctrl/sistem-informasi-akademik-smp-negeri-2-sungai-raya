<?php

namespace App\Services\Academic;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Schedule;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AttendanceService implements AttendanceServiceInterface
{
    public function canAccessSchedule(int $teacherId, int $scheduleId): bool
    {
        return Schedule::whereKey($scheduleId)->where('teacher_id', $teacherId)->exists();
    }

    public function getStudentsForSchedule(int $teacherId, int $scheduleId): Collection
    {
        $schedule = Schedule::with('classroom.students.user', 'academicYear')
            ->whereKey($scheduleId)
            ->where('teacher_id', $teacherId)
            ->firstOrFail();

        $yearId = (int) ($schedule->academic_year_id ?: (AcademicYear::where('is_active', true)->value('id') ?? 0));
        $students = $schedule->classroom
            ->students()
            ->when($yearId, function ($q) use ($yearId) {
                $q->where('classroom_student.academic_year_id', $yearId);
            })
            ->with('user')
            ->get();

        return $students
            ->sortBy(fn($s) => mb_strtolower($s->user?->name ?? ''))
            ->values()
            ->map(fn($s) => [
                'id' => $s->id,
                'name' => $s->user?->name ?? 'Tanpa Nama',
            ]);
    }

    public function getAttendanceMap(int $teacherId, int $scheduleId, string $date): array
    {
        if (!$this->canAccessSchedule($teacherId, $scheduleId)) {
            abort(403, 'Anda tidak memiliki akses ke jadwal ini.');
        }
        return Attendance::query()
            ->where('schedule_id', $scheduleId)
            ->whereDate('date', $date)
            ->get()
            ->keyBy('student_id')
            ->map(fn($a) => ['status' => $a->status, 'notes' => $a->notes])
            ->toArray();
    }

    public function upsertBulk(int $teacherId, int $scheduleId, string $date, array $records): void
    {
        if (!$this->canAccessSchedule($teacherId, $scheduleId)) {
            abort(403, 'Anda tidak memiliki akses ke jadwal ini.');
        }

        DB::transaction(function () use ($scheduleId, $date, $records) {
            foreach ($records as $rec) {
                Attendance::updateOrCreate(
                    [
                        'student_id' => (int)$rec['student_id'],
                        'schedule_id' => $scheduleId,
                        'date' => $date,
                    ],
                    [
                        'status' => $rec['status'],
                        'notes' => $rec['notes'] ?? null,
                    ]
                );
            }
        });
    }
}
