<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Run the seeders in order
        $this->call([
            TitleSeeder::class,
            RoleSeeder::class,
            DivisionSeeder::class,
            SectionSeeder::class,
            ProjectTypeSeeder::class,
            ProjectCategorySeeder::class,
            ProjectStatusSeeder::class,
            ProjectActivitySeeder::class,
            SystemManagementUsersSeeder::class,
            ProjectDesignationSeeder::class,
            SuperAdminSeeder::class,
            WellnessAppSeeder::class,
            CurrentProjectsSeeder::class,
            CategorySeeder::class,
            TaskSeeder::class,
        ]);
    }
}
