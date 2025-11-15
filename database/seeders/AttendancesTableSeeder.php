<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\Schedule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class AttendancesTableSeeder extends Seeder
{
    public function run(): void
    {
        $year = AcademicYear::where('is_active', true)->first() ?? AcademicYear::first();
        if (!$year) return;

        $schedules = Schedule::where('academic_year_id', $year->id)
            ->orderBy('classroom_id')
            ->orderBy('subject_id')
            ->get(['id', 'classroom_id', 'subject_id', 'teacher_id', 'academic_year_id']);
        if ($schedules->isEmpty()) return;

        $statuses = ['Hadir', 'Sakit', 'Izin', 'Alfa'];
        $today = now();
        $days = [0, 1, 2, 3, 4, 5];

        foreach ($schedules as $schedule) {
            $classroom = Classroom::find($schedule->classroom_id);
            if (!$classroom) continue;

            $students = $classroom->students()
                ->wherePivot('academic_year_id', $year->id)
                ->get(['students.id']);

            foreach ($students as $student) {
                foreach ($days as $d) {
                    $date = $today->copy()->subDays($d)->toDateString();
                    $status = $statuses[array_rand($statuses)];

                    Attendance::updateOrCreate([
                        'student_id' => $student->id,
                        'schedule_id' => $schedule->id,
                        'date' => $date,
                    ], [
                        'status' => $status,
                        'notes' => $status === 'Izin' ? 'Izin keperluan keluarga' : ($status === 'Sakit' ? 'Surat dokter' : null),
                    ]);
                }
            }
        }
    }
}
