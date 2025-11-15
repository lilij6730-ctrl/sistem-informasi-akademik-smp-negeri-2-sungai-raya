<?php

namespace App\Services\Academic;

use App\Models\AcademicYear;

interface AcademicYearServiceInterface
{
    public function create(array $data): AcademicYear;
    public function update(AcademicYear $academicYear, array $data): AcademicYear;
    public function delete(AcademicYear $academicYear): void;
    public function setActive(AcademicYear $academicYear): AcademicYear;
    public function deactivate(AcademicYear $academicYear): AcademicYear;
}
