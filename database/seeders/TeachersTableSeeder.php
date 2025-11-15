<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TeachersTableSeeder extends Seeder
{
    public function run(): void
    {
        $teachers = [
            ['name' => 'Ahmad Fauzi', 'nip' => '198001011001', 'gender' => 'Laki-laki'],
            ['name' => 'Rina Marlina', 'nip' => '198203021002', 'gender' => 'Perempuan'],
            ['name' => 'Doni Saputra', 'nip' => '198505031003', 'gender' => 'Laki-laki'],
        ];

        foreach ($teachers as $idx => $t) {
            $user = User::firstOrCreate([
                'username' => 'guru' . ($idx + 2),
            ], [
                'name' => $t['name'],
                'role' => 'guru',
                'password' => Hash::make('password'),
            ]);

            Teacher::firstOrCreate([
                'user_id' => $user->id,
            ], [
                'nip' => $t['nip'],
                'gender' => $t['gender'],
                'phone_number' => '0812' . str_pad((string)random_int(1000000, 9999999), 7, '0', STR_PAD_LEFT),
                'address' => 'Komplek Guru Blok ' . chr(65 + $idx) . ' No. ' . ($idx + 1),
            ]);
        }
    }
}
