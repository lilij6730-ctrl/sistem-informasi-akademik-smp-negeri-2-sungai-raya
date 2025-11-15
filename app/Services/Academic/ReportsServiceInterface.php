<?php

namespace App\Services\Academic;

interface ReportsServiceInterface
{
    /**
     * Data rapor per semester untuk seorang siswa.
     *
     * @return array{student: array, academic_year: array, classroom: ?array, subjects: array<int, array{subject: array, types: array<string, float>, average: float}>}
     */
    public function getReportCardData(int $studentId, int $academicYearId): array;

    /**
     * Rekap absensi bulanan per kelas.
     *
     * @return array{classroom: array, academic_year: array, month: int, year: int, rows: array<int, array{student: array, hadir: int, izin: int, sakit: int, alpha: int, total: int}>}
     */
    public function getAttendanceRecapData(int $classroomId, int $academicYearId, int $month, int $year): array;

    /**
     * Transkrip nilai lengkap seorang siswa.
     *
     * @return array{student: array, records: array<int, array{academic_year: array, subjects: array<int, array{subject: array, average: float}>}>, overall_average: float}
     */
    public function getTranscriptData(int $studentId): array;
}
