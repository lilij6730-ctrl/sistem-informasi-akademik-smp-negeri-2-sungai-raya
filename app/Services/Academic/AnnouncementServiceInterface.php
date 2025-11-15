<?php

namespace App\Services\Academic;

use App\Models\Announcement;

interface AnnouncementServiceInterface
{
    public function create(array $data): Announcement;
    public function update(Announcement $announcement, array $data): Announcement;
    public function delete(Announcement $announcement): void;
}
