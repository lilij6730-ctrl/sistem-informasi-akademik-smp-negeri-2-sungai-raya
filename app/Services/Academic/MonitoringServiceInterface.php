<?php

namespace App\Services\Academic;

use Illuminate\Database\Query\Builder;

interface MonitoringServiceInterface
{
    /**
     * Build a query for grades monitoring with optional filters.
     * @param array $filters
     * @return Builder
     */
    public function gradesQuery(array $filters = []): Builder;

    /**
     * Build a query for attendance monitoring with optional filters.
     * @param array $filters
     * @return Builder
     */
    public function attendanceQuery(array $filters = []): Builder;
}
