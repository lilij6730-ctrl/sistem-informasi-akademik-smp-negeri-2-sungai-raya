<?php

namespace App\Services\Academic;

use Illuminate\Database\Query\Builder;

interface GradeRecapServiceInterface
{
    /**
     * Get classrooms handled by teacher in a specific academic year.
     * Returns array of [id, name].
     */
    public function getTeacherClassrooms(int $teacherId, int $academicYearId): array;

    /**
     * Get subjects taught by teacher in an academic year, optionally scoped to a classroom.
     * Returns array of [id, name].
     */
    public function getTeacherSubjects(int $teacherId, int $academicYearId, ?int $classroomId = null): array;

    /**
     * Build recap query grouped by student for a teacher/classroom/subject in an academic year.
     * Columns: student_id, nisn, student_name, tugas, ulhar, uts, uas, rata2
     */
    public function recapQuery(int $teacherId, int $academicYearId, int $classroomId, int $subjectId): Builder;
}
