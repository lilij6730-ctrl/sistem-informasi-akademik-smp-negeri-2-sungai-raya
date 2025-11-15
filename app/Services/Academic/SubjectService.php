<?php

namespace App\Services\Academic;

use App\Models\Subject;
use Illuminate\Support\Facades\DB;

class SubjectService implements SubjectServiceInterface
{
    public function create(array $data): Subject
    {
        $payload = [
            'name' => $data['name'],
            'code' => $data['code'],
        ];

        return DB::transaction(fn() => Subject::create($payload));
    }

    public function update(Subject $subject, array $data): Subject
    {
        $payload = [
            'name' => $data['name'] ?? $subject->name,
            'code' => $data['code'] ?? $subject->code,
        ];
        return DB::transaction(function () use ($subject, $payload) {
            $subject->update($payload);
            return $subject->refresh();
        });
    }

    public function delete(Subject $subject): void
    {
        $subject->loadCount(['schedules', 'grades']);
        if ($subject->schedules_count > 0 || $subject->grades_count > 0) {
            throw new \RuntimeException('Tidak dapat menghapus mata pelajaran yang sudah memiliki relasi jadwal atau nilai.');
        }
        $subject->delete();
    }
}
