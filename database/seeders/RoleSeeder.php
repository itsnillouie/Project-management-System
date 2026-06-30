<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Team Leader Capability',
                'slug' => 'role.team-leader',
                'description' => 'Can act as team leader for assignments and team flows.',
            ],
            [
                'name' => 'OJT Monitoring Access',
                'slug' => 'module.ojt-monitoring.view',
                'description' => 'Can access OJT Monitoring module.',
            ],
            [
                'name' => 'Cross Division Access',
                'slug' => 'module.cross-division.access',
                'description' => 'Can access modules and data across divisions.',
            ],
            [
                'name' => 'Project Global Visibility',
                'slug' => 'project.view-all',
                'description' => 'Can view all projects in all divisions.',
            ],
            [
                'name' => 'Project Division Visibility',
                'slug' => 'project.view-division',
                'description' => 'Can view all projects in user division.',
            ],
            [
                'name' => 'Project Section Visibility',
                'slug' => 'project.view-section',
                'description' => 'Can view all projects in user section.',
            ],
            [
                'name' => 'Personnel Officer',
                'slug' => 'module.personnel.manage',
                'description' => 'Can access and manage user management: create users, assign titles, roles, and manage activation.',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['slug' => $role['slug']], $role + ['is_active' => true]);
        }
    }
}
