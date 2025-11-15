<?php

namespace App\Services\Academic;

use App\Models\AcademicYear;
use App\Models\Classroom;
use App\Models\Grade;
use App\Models\Schedule;
use Illuminate\Support\Facades\DB;

class GradeService implements GradeServiceInterface
{
    /**
     * Ensure the teacher has schedule for subject and student in the academic year.
     */
    protected function ensureTeacherAccess(int $teacherId, int $studentId, int $subjectId, int $academicYearId): void
    {
        $scheduleClassroomIds = Schedule::query()
            ->where('teacher_id', $teacherId)
            ->where('subject_id', $subjectId)
            ->where('academic_year_id', $academicYearId)
            ->pluck('classroom_id')
            ->unique()
            ->all();

        if (empty($scheduleClassroomIds)) {
            throw new \RuntimeException('Anda tidak memiliki akses untuk mata pelajaran ini pada tahun ajaran tersebut.');
        }

        $exists = DB::table('classroom_student')
            ->whereIn('classroom_id', $scheduleClassroomIds)
            ->where('student_id', $studentId)
            ->where('academic_year_id', $academicYearId)
            ->exists();

        if (!$exists) {
            throw new \RuntimeException('Siswa tidak terdaftar di kelas yang Anda ampu untuk tahun ajaran ini.');
        }
    }

    public function canAccess(int $teacherId, int $studentId, int $subjectId, int $academicYearId): bool
    {
        try {
            $this->ensureTeacherAccess($teacherId, $studentId, $subjectId, $academicYearId);
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function create(array $data, int $teacherId): Grade
    {
        $payload = [
            'student_id' => (int) $data['student_id'],
            'subject_id' => (int) $data['subject_id'],
            'teacher_id' => (int) $teacherId,
            'academic_year_id' => (int) $data['academic_year_id'],
            'type' => (string) $data['type'],
            'score' => (float) $data['score'],
        ];

        $this->ensureTeacherAccess($teacherId, $payload['student_id'], $payload['subject_id'], $payload['academic_year_id']);

        return DB::transaction(function () use ($payload) {
            $grade = Grade::updateOrCreate(
                [
                    'student_id' => $payload['student_id'],
                    'subject_id' => $payload['subject_id'],
                    'academic_year_id' => $payload['academic_year_id'],
                    'type' => $payload['type'],
                ],
                [
                    'teacher_id' => $payload['teacher_id'],
                    'score' => $payload['score'],
                ]
            );
            return $grade->refresh();
        });
    }

    public function update(Grade $grade, array $data, int $teacherId): Grade
    {
        $this->ensureTeacherAccess($teacherId, (int) $grade->student_id, (int) $grade->subject_id, (int) $grade->academic_year_id);

        $payload = [
            'score' => (float) ($data['score'] ?? $grade->score),
        ];

        return DB::transaction(function () use ($grade, $payload) {
            $grade->update($payload);
            return $grade->refresh();
        });
    }
}
