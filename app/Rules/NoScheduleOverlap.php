<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use App\Models\Schedule;

class NoScheduleOverlap implements ValidationRule
{
    public function __construct(
        protected int $academicYearId,
        protected int $classroomId,
        protected string $dayOfWeek,
        protected string $startTime,
        protected string $endTime,
        protected ?int $ignoreScheduleId = null,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $overlapExists = Schedule::query()
            ->where('academic_year_id', $this->academicYearId)
            ->where('classroom_id', $this->classroomId)
            ->where('day_of_week', $this->dayOfWeek)
            ->where(function ($q) {
                $q->where('start_time', '<', $this->endTime)
                    ->where('end_time', '>', $this->startTime);
            })
            ->when($this->ignoreScheduleId, fn($q) => $q->where('id', '!=', $this->ignoreScheduleId))
            ->exists();

        if ($overlapExists) {
            $fail('Jadwal bentrok: waktu yang dipilih tumpang tindih dengan jadwal lain di kelas ini.');
        }
    }
}
