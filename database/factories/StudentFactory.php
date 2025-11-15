<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->student(),
            'parent_id' => null,
            'nisn' => $this->faker->unique()->numerify('##########'),
            'gender' => $this->faker->randomElement(['Laki-laki', 'Perempuan']),
            'address' => $this->faker->optional()->address(),
            'birth_date' => $this->faker->optional()->date(),
            'status' => 'Aktif',
        ];
    }
}
