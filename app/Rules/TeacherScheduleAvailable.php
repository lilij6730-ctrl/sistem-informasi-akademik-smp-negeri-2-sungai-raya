<?php

namespace App\Rules;

use App\Models\Schedule;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class TeacherScheduleAvailable implements ValidationRule
{
    public function __construct(
        protected int $academicYearId,
        protected int $teacherId,
        protected string $dayOfWeek,
        protected string $startTime,
        protected string $endTime,
        protected ?int $ignoreScheduleId = null,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $conflict = Schedule::query()
            ->where('academic_year_id', $this->academicYearId)
            ->where('teacher_id', $this->teacherId)
            ->where('day_of_week', $this->dayOfWeek)
            ->where(function ($q) {
                $q->where('start_time', '<', $this->endTime)
                    ->where('end_time', '>', $this->startTime);
            })
            ->when($this->ignoreScheduleId, fn($q) => $q->where('id', '!=', $this->ignoreScheduleId))
            ->exists();

        if ($conflict) {
            $fail('Jadwal guru bentrok pada waktu yang dipilih.');
        }
    }
}
