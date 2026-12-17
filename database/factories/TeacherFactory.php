<?php

namespace Database\Factories;

use App\Models\Admin;
use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class TeacherFactory extends Factory
{
    public function definition(): array
    {
        return [
            'department_id' => Department::factory(),
            'admin_id' => Admin::factory(),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => Hash::make('teacher123'),
            'phone' => fake()->phoneNumber(),
            'designation' => fake()->randomElement(['Lecturer', 'Assistant Professor', 'Professor']),
            'specialization' => fake()->word(),
            'profile_photo' => fake()->imageUrl(200, 200, 'people', true),
        ];
    }
}
