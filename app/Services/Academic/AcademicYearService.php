<?php

namespace App\Services\Academic;

use App\Models\AcademicYear;
use Illuminate\Support\Facades\DB;

class AcademicYearService implements AcademicYearServiceInterface
{
    public function create(array $data): AcademicYear
    {
        $payload = [
            'year' => $data['year'],
            'semester' => $data['semester'],
            'is_active' => (bool)($data['is_active'] ?? false),
        ];

        return DB::transaction(function () use ($payload) {
            $model = AcademicYear::create($payload);

            if ($payload['is_active']) {
                $this->deactivateOthers($model->id);
            }

            return $model;
        });
    }

    public function update(AcademicYear $academicYear, array $data): AcademicYear
    {
        $payload = [
            'year' => $data['year'] ?? $academicYear->year,
            'semester' => $data['semester'] ?? $academicYear->semester,
            'is_active' => (bool)($data['is_active'] ?? $academicYear->is_active),
        ];

        return DB::transaction(function () use ($academicYear, $payload) {
            $academicYear->update($payload);

            if ($payload['is_active']) {
                $this->deactivateOthers($academicYear->id);
            }

            return $academicYear->refresh();
        });
    }

    public function delete(AcademicYear $academicYear): void
    {
        if ($academicYear->is_active) {
            throw new \RuntimeException('Tidak dapat menghapus tahun ajaran yang sedang aktif.');
        }
        $academicYear->delete();
    }

    public function setActive(AcademicYear $academicYear): AcademicYear
    {
        return DB::transaction(function () use ($academicYear) {
            $academicYear->update(['is_active' => true]);
            $this->deactivateOthers($academicYear->id);
            return $academicYear->refresh();
        });
    }

    public function deactivate(AcademicYear $academicYear): AcademicYear
    {
        $academicYear->update(['is_active' => false]);
        return $academicYear->refresh();
    }

    public function deactivateOthers(int $exceptId): void
    {
        AcademicYear::where('id', '!=', $exceptId)->where('is_active', true)->update(['is_active' => false]);
    }
}
