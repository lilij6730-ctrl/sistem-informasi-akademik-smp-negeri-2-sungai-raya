<?php

namespace App\Services\Academic;

use App\Models\Schedule;
use Illuminate\Support\Facades\DB;

class ScheduleService implements ScheduleServiceInterface
{
    public function create(array $data): Schedule
    {
        $payload = [
            'academic_year_id' => (int) $data['academic_year_id'],
            'classroom_id' => (int) $data['classroom_id'],
            'subject_id' => (int) $data['subject_id'],
            'teacher_id' => (int) $data['teacher_id'],
            'day_of_week' => $data['day_of_week'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
        ];

        return DB::transaction(fn() => Schedule::create($payload));
    }

    public function update(Schedule $schedule, array $data): Schedule
    {
        $payload = [
            'academic_year_id' => (int) ($data['academic_year_id'] ?? $schedule->academic_year_id),
            'classroom_id' => (int) ($data['classroom_id'] ?? $schedule->classroom_id),
            'subject_id' => (int) ($data['subject_id'] ?? $schedule->subject_id),
            'teacher_id' => (int) ($data['teacher_id'] ?? $schedule->teacher_id),
            'day_of_week' => $data['day_of_week'] ?? $schedule->day_of_week,
            'start_time' => $data['start_time'] ?? $schedule->start_time,
            'end_time' => $data['end_time'] ?? $schedule->end_time,
        ];

        return DB::transaction(function () use ($schedule, $payload) {
            $schedule->update($payload);
            return $schedule->refresh();
        });
    }

    public function delete(Schedule $schedule): void
    {
        $schedule->loadCount('attendances');
        if (($schedule->attendances_count ?? 0) > 0) {
            throw new \RuntimeException('Tidak dapat menghapus jadwal yang sudah memiliki data absensi.');
        }
        $schedule->delete();
    }
}
