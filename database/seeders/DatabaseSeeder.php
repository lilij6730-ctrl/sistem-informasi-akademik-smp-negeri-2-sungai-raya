<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\ParentModel;
use App\Models\AcademicYear;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\TeachersTableSeeder;
use Database\Seeders\SubjectsTableSeeder;
use Database\Seeders\ClassroomsTableSeeder;
use Database\Seeders\StudentsTableSeeder;
use Database\Seeders\SchedulesTableSeeder;
use Database\Seeders\AnnouncementsTableSeeder;
use Database\Seeders\GradesTableSeeder;
use Database\Seeders\AttendancesTableSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        AcademicYear::firstOrCreate([
            'year' => '2025/2026',
            'semester' => 'Ganjil',
        ], [
            'is_active' => true,
        ]);

        User::firstOrCreate([
            'username' => 'admin',
        ], [
            'name' => 'Administrator',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        // Guru
        $teacherUser = User::firstOrCreate([
            'username' => 'guru1',
        ], [
            'name' => 'Guru Satu',
            'role' => 'guru',
            'password' => Hash::make('password'),
        ]);
        Teacher::firstOrCreate([
            'user_id' => $teacherUser->id,
        ], [
            'nip' => '198001010001',
            'gender' => 'Laki-laki',
            'phone_number' => '08123456789',
            'address' => 'Jl. Pendidikan No. 1',
        ]);

        // Orang Tua
        $parentUser = User::firstOrCreate([
            'username' => 'ortu1',
        ], [
            'name' => 'Orang Tua Satu',
            'role' => 'orang_tua',
            'password' => Hash::make('password'),
        ]);
        $parent = ParentModel::firstOrCreate([
            'user_id' => $parentUser->id,
        ], [
            'phone_number' => '08129876543',
            'address' => 'Jl. Keluarga No. 2',
            'occupation' => 'Wiraswasta',
        ]);

        // Siswa
        $studentUser = User::firstOrCreate([
            'username' => 'siswa1',
        ], [
            'name' => 'Siswa Satu',
            'role' => 'siswa',
            'password' => Hash::make('password'),
        ]);
        Student::firstOrCreate([
            'user_id' => $studentUser->id,
        ], [
            'parent_id' => $parent->id,
            'nisn' => '1234567890',
            'gender' => 'Laki-laki',
            'address' => 'Jl. Pelajar No. 3',
            'birth_date' => '2012-01-01',
            'status' => 'Aktif',
        ]);

        // Additional seeders
        $this->call([
            TeachersTableSeeder::class,
            SubjectsTableSeeder::class,
            ClassroomsTableSeeder::class,
            StudentsTableSeeder::class,
            SchedulesTableSeeder::class,
            AnnouncementsTableSeeder::class,
            GradesTableSeeder::class,
            AttendancesTableSeeder::class,
        ]);
    }
}
