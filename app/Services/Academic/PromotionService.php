<?php

namespace App\Services\Academic;

use Illuminate\Support\Facades\DB;

class PromotionService implements PromotionServiceInterface
{
    public function promote(int $fromYearId, int $fromClassroomId, int $toYearId, int $toClassroomId, ?array $studentIds = null): int
    {
        return DB::transaction(function () use ($fromYearId, $fromClassroomId, $toYearId, $toClassroomId, $studentIds) {
            if ($fromYearId === $toYearId && $fromClassroomId === $toClassroomId) {
                return 0;
            }

            if ($studentIds === null) {
                $studentIds = DB::table('classroom_student')
                    ->where('academic_year_id', $fromYearId)
                    ->where('classroom_id', $fromClassroomId)
                    ->pluck('student_id')
                    ->all();
            }

            if (empty($studentIds)) {
                return 0;
            }

            $processed = 0;
            foreach ($studentIds as $sid) {
                $existingTarget = DB::table('classroom_student')
                    ->where('academic_year_id', $toYearId)
                    ->where('student_id', $sid)
                    ->first();

                if ($existingTarget) {
                    if ((int) $existingTarget->classroom_id !== $toClassroomId) {
                        DB::table('classroom_student')
                            ->where('id', $existingTarget->id)
                            ->update([
                                'classroom_id' => $toClassroomId,
                                'updated_at' => now(),
                            ]);
                    }
                } else {
                    DB::table('classroom_student')->insert([
                        'academic_year_id' => $toYearId,
                        'classroom_id' => $toClassroomId,
                        'student_id' => $sid,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('classroom_student')
                    ->where('academic_year_id', $fromYearId)
                    ->where('classroom_id', $fromClassroomId)
                    ->where('student_id', $sid)
                    ->delete();

                $processed++;
            }

            return $processed;
        });
    }

    public function graduate(int $yearId, int $classroomId, array $studentIds): int
    {
        return DB::transaction(function () use ($yearId, $classroomId, $studentIds) {
            if (empty($studentIds)) {
                return 0;
            }

            $updated = DB::table('students')
                ->whereIn('id', $studentIds)
                ->update(['status' => 'Alumni']);

            DB::table('classroom_student')
                ->where('academic_year_id', $yearId)
                ->where('classroom_id', $classroomId)
                ->whereIn('student_id', $studentIds)
                ->delete();

            return $updated;
        });
    }
}
