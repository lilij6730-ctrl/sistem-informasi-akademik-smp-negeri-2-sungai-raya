<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Announcement;
use App\Models\User;
use App\Models\AcademicYear;
use App\Models\Classroom;

class AnnouncementsTableSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $teacher = User::where('role', 'guru')->first();
        $year = AcademicYear::where('is_active', true)->first() ?? AcademicYear::first();
        $classroom = $year ? Classroom::where('academic_year_id', $year->id)->first() : null;

        if ($admin) {
            Announcement::firstOrCreate([
                'title' => 'Pengumuman Umum Awal Semester',
            ], [
                'user_id' => $admin->id,
                'content' => 'Selamat datang di semester baru 2025/2026. Mohon cek jadwal pelajaran di kelas masing-masing.',
                'target_role' => 'Semua',
                'academic_year_id' => $year?->id,
                'classroom_id' => null,
            ]);
        }

        if ($teacher && $classroom && $year) {
            Announcement::firstOrCreate([
                'title' => 'Tugas Matematika Pekan Ini',
            ], [
                'user_id' => $teacher->id,
                'content' => 'Kumpulkan tugas bab 1 pada hari Jumat. Kerjakan nomor 1-10.',
                'target_role' => 'Siswa',
                'academic_year_id' => $year->id,
                'classroom_id' => $classroom->id,
            ]);
        }
    }
}
