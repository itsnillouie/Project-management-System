<?php

namespace Database\Seeders;

use App\Models\Division;
use App\Models\Section;
use App\Models\Title;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SystemManagementUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $division = Division::where('name', 'Systems Management Division')->first();
        $section = Section::where('name', 'Systems Management')->first();
        $memberTitle = Title::where('name', 'Member')->first();
        $teamLeaderTitle = Title::where('name', 'Team Leader')->first();

        if (!$division || !$section || !$memberTitle || !$teamLeaderTitle) {
            $this->command->error('Required division, section, or title data not found. Run seeders for divisions, sections, and titles first.');
            return;
        }

        $rankIds = [
            'PMAJ' => $this->ensureRankTitle('PMAJ', 'POLICE MAJOR', 'POLICE MAJOR')->id,
            'PCPT' => $this->ensureRankTitle('PCPT', 'POLICE CAPTAIN', 'POLICE CAPTAIN')->id,
            'PLT' => $this->ensureRankTitle('PLT', 'POLICE LIEUTENANT', 'POLICE LIEUTENANT')->id,
            'Pat' => $this->ensureRankTitle('Pat', 'Patrolman/Patrolwoman', 'Patrolman/Patrolwoman')->id,
            'NUP' => $this->ensureRankTitle('NUP', 'NON-UNIFORMED PERSONNEL', 'NON-UNIFORMED PERSONNEL')->id,
            'CPCT' => $this->ensureRankTitle('CPCT', 'POLICE CORPORAL', 'POLICE CORPORAL')->id,
        ];

        $users = [
            ['first_name' => 'JON JASON G', 'last_name' => 'ANDANAR', 'rank' => 'PMAJ', 'title_id' => $memberTitle->id],
            ['first_name' => 'ALVIN O', 'last_name' => 'DELA CRUZ', 'rank' => 'PMAJ', 'title_id' => $memberTitle->id],
            ['first_name' => 'Arnold Z', 'last_name' => 'Lanuza', 'rank' => 'NUP', 'title_id' => $teamLeaderTitle->id],
            ['first_name' => 'John Elmar A', 'last_name' => 'Huerno', 'rank' => 'NUP', 'title_id' => $memberTitle->id],
            ['first_name' => 'Pat Bruce Kelly L', 'last_name' => 'Bronzal', 'rank' => 'Pat', 'title_id' => $memberTitle->id],
            ['first_name' => 'Marie Francisse Therese A', 'last_name' => 'Arce', 'rank' => 'NUP', 'title_id' => $memberTitle->id],
            ['first_name' => 'Christian John P', 'last_name' => 'Bajamonde', 'rank' => 'NUP', 'title_id' => $memberTitle->id],
            ['first_name' => 'Andrew Keith M', 'last_name' => 'Caludac', 'rank' => 'NUP', 'title_id' => $memberTitle->id],
            ['first_name' => 'Adelwisa F', 'last_name' => 'Paniza', 'rank' => 'NUP', 'title_id' => $memberTitle->id],
            ['first_name' => 'Honeyleth P', 'last_name' => 'Tabio', 'rank' => 'NUP', 'title_id' => $memberTitle->id],
            ['first_name' => 'Jasmin S', 'last_name' => 'Ponce', 'rank' => 'NUP', 'title_id' => $memberTitle->id],
            ['first_name' => 'ROFEL GEN T', 'last_name' => 'MALAKI', 'rank' => 'CPCT', 'title_id' => $memberTitle->id],
            ['first_name' => 'FIDEL V', 'last_name' => 'CABILLES', 'rank' => 'CPCT', 'title_id' => $memberTitle->id],
            ['first_name' => 'RIZALDY I', 'last_name' => 'RETAZO', 'rank' => 'PLT', 'title_id' => $memberTitle->id],
            ['first_name' => 'Celso T', 'last_name' => 'Agos', 'rank' => 'Pat', 'title_id' => $memberTitle->id],
            ['first_name' => 'Al Anthony C', 'last_name' => 'Billoso', 'rank' => 'Pat', 'title_id' => $memberTitle->id],
            ['first_name' => 'John Anthony B', 'last_name' => 'Paquiz', 'rank' => 'Pat', 'title_id' => $memberTitle->id],
            ['first_name' => 'Yvette V', 'last_name' => 'De Leon', 'rank' => 'NUP', 'title_id' => $memberTitle->id],
            ['first_name' => 'Ronilo B', 'last_name' => 'Mendoza', 'rank' => 'NUP', 'title_id' => $memberTitle->id],
            ['first_name' => 'Crisanto H', 'last_name' => 'Pornia', 'rank' => 'NUP', 'title_id' => $memberTitle->id],
            ['first_name' => 'Diana V', 'last_name' => 'Paranada', 'rank' => 'NUP', 'title_id' => $memberTitle->id],
            ['first_name' => 'REYNANTE N', 'last_name' => 'DESEO', 'rank' => 'PCPT', 'title_id' => $memberTitle->id],
            ['first_name' => 'ALVIN O', 'last_name' => 'DELA CRUZ', 'rank' => 'PCPT', 'title_id' => $memberTitle->id],
            ['first_name' => 'ROY D', 'last_name' => 'NOBRES', 'rank' => 'PCPT', 'title_id' => $memberTitle->id],
            ['first_name' => 'JAY-R T', 'last_name' => 'NICOLAS', 'rank' => 'PCPT', 'title_id' => $memberTitle->id],
            ['first_name' => 'John Anthony A', 'last_name' => 'Paquiz', 'rank' => 'Pat', 'title_id' => $memberTitle->id],
            ['first_name' => 'Clarivel A', 'last_name' => 'Colyogon', 'rank' => 'NUP', 'title_id' => $memberTitle->id],
            ['first_name' => 'Hussein R', 'last_name' => 'Ali', 'rank' => 'NUP', 'title_id' => $memberTitle->id],
            ['first_name' => 'May Ann C', 'last_name' => 'Inciso', 'rank' => 'NUP', 'title_id' => $memberTitle->id],
        ];

        foreach ($users as $userData) {
            $email = strtolower(str_replace([' ', '-', ','], '', $userData['last_name'])) . '@gmail.com';

            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => trim($userData['first_name'] . ' ' . $userData['last_name']),
                    'first_name' => $userData['first_name'],
                    'last_name' => $userData['last_name'],
                    'email' => $email,
                    'rank_id' => $rankIds[$userData['rank']],
                    'title_id' => $userData['title_id'],
                    'division_id' => $division->id,
                    'section_id' => $section->id,
                    'password' => Hash::make('123456'),
                    'email_verified_at' => now(),
                    'is_active' => true,
                    'is_superadmin' => false,
                ]
            );
        }

        $this->command->info('Systems Management users seeded successfully.');
    }

    private function ensureRankTitle(string $abbreviation, string $name, string $description): Title
    {
        return Title::updateOrCreate(
            ['abbreviation' => $abbreviation],
            [
                'name' => $name,
                'description' => $description,
                'hierarchy_level' => 99,
                'is_active' => true,
                'is_rank' => true,
            ]
        );
    }
}
