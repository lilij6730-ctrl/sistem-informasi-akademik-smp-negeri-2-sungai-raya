<?php

namespace App\Rules;

use App\Models\Classroom;
use App\Models\Schedule;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class TeacherOwnsClassroomInYear implements ValidationRule
{
    public function __construct(
        protected int $teacherId,
        protected ?int $academicYearId = null,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (empty($value)) {
            return;
        }

        $classroomId = (int)$value;

        $hasSchedule = Schedule::query()
            ->where('teacher_id', $this->teacherId)
            ->when($this->academicYearId, fn($q) => $q->where('academic_year_id', $this->academicYearId))
            ->where('classroom_id', $classroomId)
            ->exists();

        $isHomeroom = Classroom::query()
            ->where('id', $classroomId)
            ->when($this->academicYearId, fn($q) => $q->where('academic_year_id', $this->academicYearId))
            ->where('teacher_id', $this->teacherId)
            ->exists();

        if (!($hasSchedule || $isHomeroom)) {
            $fail('Kelas yang dipilih tidak terkait dengan Anda pada tahun ajaran tersebut.');
        }
    }
}
