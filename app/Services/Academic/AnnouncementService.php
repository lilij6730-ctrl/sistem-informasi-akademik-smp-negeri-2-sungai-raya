<?php

namespace App\Services\Academic;

use App\Models\Announcement;
use Illuminate\Support\Facades\DB;

class AnnouncementService implements AnnouncementServiceInterface
{
    public function create(array $data): Announcement
    {
        $payload = [
            'user_id' => $data['user_id'],
            'title' => $data['title'],
            'content' => $data['content'],
            'target_role' => $data['target_role'] ?? Announcement::TARGET_ALL,
            'academic_year_id' => $data['academic_year_id'] ?? null,
            'classroom_id' => $data['classroom_id'] ?? null,
        ];

        return DB::transaction(fn() => Announcement::create($payload));
    }

    public function update(Announcement $announcement, array $data): Announcement
    {
        $payload = [
            'title' => $data['title'] ?? $announcement->title,
            'content' => $data['content'] ?? $announcement->content,
            'target_role' => $data['target_role'] ?? $announcement->target_role,
            'academic_year_id' => $data['academic_year_id'] ?? $announcement->academic_year_id,
            'classroom_id' => $data['classroom_id'] ?? $announcement->classroom_id,
        ];

        return DB::transaction(function () use ($announcement, $payload) {
            $announcement->update($payload);
            return $announcement->refresh();
        });
    }

    public function delete(Announcement $announcement): void
    {
        $announcement->delete();
    }
}
