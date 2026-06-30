<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Title;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if superadmin already exists
        $existingSuperAdmin = User::where('email', 'superadmin@todoapp.com')->first();
        
        if (!$existingSuperAdmin) {
            // Find the Command Group title for superadmin
            $commandTitle = Title::where('name', 'Command Group')->first();
            
            User::create([
                'name' => 'Super Admin',
                'first_name' => 'Super',
                'last_name' => 'Admin',
                'title_id' => $commandTitle ? $commandTitle->id : null,
                'is_superadmin' => true,
                'email' => 'superadmin@todoapp.com',
                'password' => Hash::make('superadmin123'),
                'email_verified_at' => now(),
            ]);
            
            $this->command->info('Super Admin account created successfully!');
            $this->command->info('Email: superadmin@todoapp.com');
            $this->command->info('Password: superadmin123');
        } else {
            $this->command->info('Super Admin account already exists.');
        }
    }
}
