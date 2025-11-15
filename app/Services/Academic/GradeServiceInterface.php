<?php

namespace App\Services\Academic;

use App\Models\Grade;

interface GradeServiceInterface
{
    /**
     * Create a new grade entry.
     *
     * @param array $data Validated data containing: academic_year_id, subject_id, student_id, type, score
     */
    public function create(array $data, int $teacherId): Grade;

    /**
     * Update an existing grade entry.
     *
     * @param array $data Validated data containing: type?, score?
     */
    public function update(Grade $grade, array $data, int $teacherId): Grade;

    /**
     * Check teacher access to a grade context.
     */
    public function canAccess(int $teacherId, int $studentId, int $subjectId, int $academicYearId): bool;
}
