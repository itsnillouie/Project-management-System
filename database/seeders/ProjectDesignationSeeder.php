<?php

namespace Database\Seeders;

use App\Models\ProjectDesignation;
use Illuminate\Database\Seeder;

class ProjectDesignationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $designations = [
            [
                'name' => 'Project Supervisor',
                'description' => 'Oversees the entire project, manages resources, and ensures project success',
                'is_active' => true,
            ],
            [
                'name' => 'Assistant Project Supervisor',
                'description' => 'Assists the Project Supervisor with project management tasks and coordination',
                'is_active' => true,
            ],
            [
                'name' => 'Development Team Leader',
                'description' => 'Leads the development team and is responsible for software development tasks',
                'is_active' => true,
            ],
            [
                'name' => 'Information System Analyst',
                'description' => 'Analyzes information systems and recommends improvements',
                'is_active' => true,
            ],
            [
                'name' => 'Computer Programmer',
                'description' => 'Programs and codes software applications based on project requirements',
                'is_active' => true,
            ],
            [
                'name' => 'Information System Researcher',
                'description' => 'Conducts research on information systems and provides insights for project development',
                'is_active' => true,
            ],
            [
                'name' => 'Database Administration Team Leader',
                'description' => 'Manages database administration tasks and ensures data integrity',
                'is_active' => true,
            ],
            [
                'name' => 'Database Administrator',
                'description' => 'Administers and maintains databases, ensuring optimal performance and security',
                'is_active' => true,
            ],
              [
                'name' => 'Information System Security Specialist',
                'description' => 'Ensures the security of information systems and protects against cyber threats',
                'is_active' => true,
            ],
              [
                'name' => 'Server Administrator',
                'description' => 'Manages and maintains server infrastructure, ensuring optimal performance and availability',
                'is_active' => true,
            ],
            [
                'name' => 'Quality Assurance Lead',
                'description' => 'Leads quality assurance efforts and oversees testing standards across the project',
                'is_active' => true,
            ],
            [
                'name' => 'Technical Reviewer',
                'description' => 'Reviews technical deliverables and ensures adherence to architecture and coding standards',
                'is_active' => true,
            ],
        ];

        foreach ($designations as $designation) {
            ProjectDesignation::create($designation);
        }
    }
}