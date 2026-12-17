<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class LabFactory extends Factory
{
    public function definition(): array
    {
        return [
            'department_id' => Department::factory(),
            'head_teacher_id' => Teacher::factory(),
            'name' => fake()->word() . ' Lab',
            'description' => fake()->sentence(),
            'location' => fake()->city(),
        ];
    }
}
