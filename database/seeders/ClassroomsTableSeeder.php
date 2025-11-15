<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Classroom;
use App\Models\AcademicYear;
use App\Models\Teacher;

class ClassroomsTableSeeder extends Seeder
{
    public function run(): void
    {
        $year = AcademicYear::where('is_active', true)->first() ?? AcademicYear::first();
        if (! $year) return;

        $teachers = Teacher::query()->take(3)->get();
        $names = ['VII-A', 'VII-B', 'VIII-A', 'VIII-B'];

        foreach ($names as $idx => $name) {
            Classroom::firstOrCreate([
                'academic_year_id' => $year->id,
                'name' => $name,
            ], [
                'teacher_id' => $teachers[$idx % max(1, $teachers->count())]->id ?? null,
            ]);
        }
    }
}
