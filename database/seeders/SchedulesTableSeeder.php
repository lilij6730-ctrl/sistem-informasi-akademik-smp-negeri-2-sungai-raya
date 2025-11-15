<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Schedule;
use App\Models\Classroom;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\AcademicYear;

class SchedulesTableSeeder extends Seeder
{
    public function run(): void
    {
        $year = AcademicYear::where('is_active', true)->first() ?? AcademicYear::first();
        if (! $year) return;

        $subjects = Subject::all();
        $teachers = Teacher::all();

        $classrooms = Classroom::where('academic_year_id', $year->id)->get();
        if ($classrooms->isEmpty() || $subjects->isEmpty() || $teachers->isEmpty()) return;

        $dayMap = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $slots = [
            ['08:00', '08:45'],
            ['08:50', '09:35'],
            ['09:50', '10:35'],
            ['10:40', '11:25'],
        ];

        $classCount = $classrooms->count();
        $teacherCount = $teachers->count();
        $subjectCount = $subjects->count();

        foreach ($dayMap as $dayIdx => $day) {
            foreach ($slots as $slotIdx => [$st, $et]) {
                $assignable = min($classCount, $teacherCount);
                for ($i = 0; $i < $assignable; $i++) {
                    $classroom = $classrooms[$i];
                    $teacher = $teachers[($dayIdx + $slotIdx + $i) % $teacherCount];
                    $subject = $subjects[($dayIdx + $slotIdx + $i) % $subjectCount];

                    Schedule::firstOrCreate([
                        'academic_year_id' => $year->id,
                        'classroom_id' => $classroom->id,
                        'day_of_week' => $day,
                        'start_time' => $st,
                        'end_time' => $et,
                    ], [
                        'subject_id' => $subject->id,
                        'teacher_id' => $teacher->id,
                    ]);
                }
            }
        }
    }
}
