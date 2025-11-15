<?php

namespace App\Services\Academic;

use App\Models\Subject;

interface SubjectServiceInterface
{
    public function create(array $data): Subject;
    public function update(Subject $subject, array $data): Subject;
    public function delete(Subject $subject): void;
}
