<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SuperAdminSeeder::class,
            AdminSeeder::class,
            DepartmentSeeder::class,
            TeacherSeeder::class,
            ResearchingSeeder::class,
            LabSeeder::class,
            ServiceSeeder::class,
            FacilitySeeder::class,
        ]);
    }
}
