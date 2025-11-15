<?php

namespace App\Services\Academic;

use App\Models\Schedule;

interface ScheduleServiceInterface
{
    /**
     * Create a schedule.
     */
    public function create(array $data): Schedule;

    /**
     * Update a schedule.
     */
    public function update(Schedule $schedule, array $data): Schedule;

    /**
     * Delete a schedule.
     */
    public function delete(Schedule $schedule): void;
}
