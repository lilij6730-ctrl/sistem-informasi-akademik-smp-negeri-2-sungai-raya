<?php

namespace App\Services\Academic;

use App\Models\Classroom;

interface ClassroomServiceInterface
{
    public function create(array $data): Classroom;
    public function update(Classroom $classroom, array $data): Classroom;
    public function delete(Classroom $classroom): void;
}
