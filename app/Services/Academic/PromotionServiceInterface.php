<?php

namespace App\Services\Academic;

interface PromotionServiceInterface
{
    public function promote(int $fromYearId, int $fromClassroomId, int $toYearId, int $toClassroomId, ?array $studentIds = null): int;
    public function graduate(int $yearId, int $classroomId, array $studentIds): int;
}
