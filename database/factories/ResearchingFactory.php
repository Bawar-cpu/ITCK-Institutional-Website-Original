<?php

namespace Database\Factories;

use App\Models\Teacher;
use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class ResearchingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'teacher_id' => Teacher::factory(),
            'department_id' => Department::factory(),
            'title' => fake()->sentence(5),
            'description' => fake()->paragraph(),
            'file_path' => 'research/' . fake()->uuid() . '.pdf',
            'research_type' =>'AI',
            'status' => fake()->randomElement(['Ongoing','Completed','Published']),
        ];
    }
}
