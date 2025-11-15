<?php

namespace App\Services\Academic;

use Illuminate\Support\Collection;

interface AttendanceServiceInterface
{
    /**
     * Pastikan guru memiliki akses ke jadwal.
     */
    public function canAccessSchedule(int $teacherId, int $scheduleId): bool;

    /**
     * Ambil daftar siswa (id, nama) untuk jadwal (kelas) pada tahun ajaran aktif.
     * Return: Collection of ['id' => int, 'name' => string]
     */
    public function getStudentsForSchedule(int $teacherId, int $scheduleId): Collection;

    /**
     * Ambil peta absensi yang sudah tercatat untuk tanggal tertentu.
     * Return: [student_id => ['status' => string, 'notes' => ?string]]
     */
    public function getAttendanceMap(int $teacherId, int $scheduleId, string $date): array;

    /**
     * Simpan/ubah absensi secara massal untuk satu pertemuan (schedule + date).
     * @param array $records Array of ['student_id' => int, 'status' => string, 'notes' => ?string]
     */
    public function upsertBulk(int $teacherId, int $scheduleId, string $date, array $records): void;
}
