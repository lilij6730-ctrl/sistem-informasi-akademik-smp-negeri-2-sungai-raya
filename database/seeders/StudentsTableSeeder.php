<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\User;
use App\Models\ParentModel;
use App\Models\Classroom;
use App\Models\AcademicYear;
use Illuminate\Support\Facades\Hash;

class StudentsTableSeeder extends Seeder
{
    public function run(): void
    {
        $year = AcademicYear::where('is_active', true)->first() ?? AcademicYear::first();
        if (! $year) return;

        $classrooms = Classroom::where('academic_year_id', $year->id)->get();
        if ($classrooms->isEmpty()) return;

        $samples = [
            ['name' => 'Budi Santoso', 'nisn' => '0012345678', 'gender' => 'Laki-laki'],
            ['name' => 'Siti Rahma', 'nisn' => '0012345679', 'gender' => 'Perempuan'],
            ['name' => 'Andi Pratama', 'nisn' => '0012345680', 'gender' => 'Laki-laki'],
            ['name' => 'Dewi Lestari', 'nisn' => '0012345681', 'gender' => 'Perempuan'],
            ['name' => 'Rian Saputra', 'nisn' => '0012345682', 'gender' => 'Laki-laki'],
            ['name' => 'Nadia Putri', 'nisn' => '0012345683', 'gender' => 'Perempuan'],
            ['name' => 'Yusuf Maulana', 'nisn' => '0012345684', 'gender' => 'Laki-laki'],
            ['name' => 'Ratna Wulan', 'nisn' => '0012345685', 'gender' => 'Perempuan'],
        ];

        foreach ($samples as $idx => $s) {
            $parentUser = User::firstOrCreate([
                'username' => 'ortu' . ($idx + 2),
            ], [
                'name' => 'Orang Tua ' . $s['name'],
                'role' => 'orang_tua',
                'password' => Hash::make('password'),
            ]);
            $parent = ParentModel::firstOrCreate(['user_id' => $parentUser->id], [
                'phone_number' => '08' . str_pad((string)random_int(100000000, 999999999), 9, '0', STR_PAD_LEFT),
                'address' => 'Jl. ' . $s['name'] . ' No. ' . ($idx + 10),
                'occupation' => 'Karyawan Swasta',
            ]);

            $studentUser = User::firstOrCreate([
                'username' => 'siswa' . ($idx + 2),
            ], [
                'name' => $s['name'],
                'role' => 'siswa',
                'password' => Hash::make('password'),
            ]);

            $student = Student::firstOrCreate([
                'user_id' => $studentUser->id,
            ], [
                'parent_id' => $parent->id,
                'nisn' => $s['nisn'],
                'gender' => $s['gender'],
                'address' => 'Jl. Pendidikan No. ' . ($idx + 1),
                'birth_date' => '2012-0' . (($idx % 9) + 1) . '-0' . (($idx % 9) + 1),
                'status' => 'Aktif',
            ]);

            $classroom = $classrooms[$idx % $classrooms->count()];
            $student->classrooms()->syncWithoutDetaching([
                $classroom->id => ['academic_year_id' => $year->id],
            ]);
        }
    }
}
