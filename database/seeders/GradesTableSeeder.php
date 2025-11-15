<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Classroom;
use App\Models\Grade;
use App\Models\Schedule;
use Illuminate\Database\Seeder;

class GradesTableSeeder extends Seeder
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

        $processed = [];
        $types = ['Tugas', 'Ulangan Harian', 'UTS', 'UAS'];

        foreach ($schedules as $schedule) {
            $key = $schedule->classroom_id . '-' . $schedule->subject_id . '-' . $schedule->teacher_id;
            if (isset($processed[$key])) continue;
            $processed[$key] = true;

            $classroom = Classroom::find($schedule->classroom_id);
            if (!$classroom) continue;

            $students = $classroom->students()
                ->wherePivot('academic_year_id', $year->id)
                ->get(['students.id']);

            foreach ($students as $student) {
                foreach ($types as $type) {
                    $score = number_format(mt_rand(650, 1000) / 10, 2, '.', ''); // 65.00 - 100.00
                    Grade::updateOrCreate([
                        'student_id' => $student->id,
                        'subject_id' => $schedule->subject_id,
                        'academic_year_id' => $year->id,
                        'type' => $type,
                    ], [
                        'teacher_id' => $schedule->teacher_id,
                        'score' => $score,
                    ]);
                }
            }
        }
    }
}
