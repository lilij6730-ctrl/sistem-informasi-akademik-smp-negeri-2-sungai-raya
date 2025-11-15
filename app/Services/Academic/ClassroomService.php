<?php

namespace App\Services\Academic;

use App\Models\Classroom;
use Illuminate\Support\Facades\DB;

class ClassroomService implements ClassroomServiceInterface
{
    public function create(array $data): Classroom
    {
        return DB::transaction(function () use ($data) {
            $classroom = Classroom::create([
                'academic_year_id' => $data['academic_year_id'],
                'teacher_id' => (isset($data['teacher_id']) && $data['teacher_id'] !== '') ? $data['teacher_id'] : null,
                'name' => $data['name'],
            ]);

            $this->syncStudents($classroom, $data['student_ids'] ?? [], (int) $data['academic_year_id']);
            return $classroom->refresh();
        });
    }

    public function update(Classroom $classroom, array $data): Classroom
    {
        return DB::transaction(function () use ($classroom, $data) {
            $classroom->update([
                'academic_year_id' => $data['academic_year_id'] ?? $classroom->academic_year_id,
                'teacher_id' => (isset($data['teacher_id']) && $data['teacher_id'] !== '') ? $data['teacher_id'] : null,
                'name' => $data['name'] ?? $classroom->name,
            ]);

            $yearId = (int) ($data['academic_year_id'] ?? $classroom->academic_year_id);
            $this->syncStudents($classroom, $data['student_ids'] ?? [], $yearId);
            return $classroom->refresh();
        });
    }

    public function delete(Classroom $classroom): void
    {
        $classroom->loadCount('schedules');
        if ($classroom->schedules_count > 0) {
            throw new \RuntimeException('Tidak dapat menghapus kelas yang memiliki jadwal.');
        }
        DB::transaction(function () use ($classroom) {
            $classroom->students()->detach();
            $classroom->delete();
        });
    }

    protected function syncStudents(Classroom $classroom, array $studentIds, int $academicYearId): void
    {
        $syncData = [];
        foreach ($studentIds as $sid) {
            $syncData[$sid] = ['academic_year_id' => $academicYearId];
        }

        $classroom->students()->sync($syncData);
    }
}
