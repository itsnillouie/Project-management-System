<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Division;
use App\Models\Project;
use App\Models\ProjectDesignation;
use App\Models\ProjectMember;
use App\Models\ProjectSnapshot;
use App\Models\ProjectStatus;
use App\Models\Role;
use App\Models\Section;
use App\Models\Subtask;
use App\Models\Title;
use App\Models\Todo;
use App\Models\User;

class DashboardDemoSeeder extends Seeder
{
    private array $desigs = [];

    public function run(): void
    {
        // ─── 1. LOOKUP TABLES ────────────────────────────────────────────────
        $orgTitles  = Title::where('is_rank', false)->pluck('id', 'name');
        $rankTitles = Title::where('is_rank', true)->pluck('id', 'abbreviation');
        $divLookup  = Division::pluck('id', 'name');
        $sectAll    = Section::all();
        $statuses   = ProjectStatus::pluck('id', 'name');
        $roles      = Role::pluck('id', 'slug');
        $this->desigs = ProjectDesignation::pluck('id', 'name')->toArray();

        // Helper closures
        $tId  = fn (string $n): int => $orgTitles[$n];
        $rId  = fn (string $abbr): int => $rankTitles[$abbr];
        $dId  = fn (string $n): int => $divLookup[$n];
        $sId  = fn (string $n): int => $sectAll->where('name', $n)->first()->id;
        $stId = fn (string $n): int => $statuses[$n];

        // Division name constants
        $ITSD  = 'Information Technology Support Division';
        $ARMD  = 'Administrative Resource Management Division';
        $ITPMD = 'Information Technology Program Management Division';
        $ISSD  = 'Information System Security Division';
        $PTD   = 'Personnel Training Division';
        $DMD   = 'Data Management Division';
        $SMD   = 'Systems Management Division';

        $pw = Hash::make('password');

        // ─── 2. CREATE USERS ─────────────────────────────────────────────────
        $make = function (array $a) use ($pw): User {
            return User::firstOrCreate(
                ['email' => $a['email']],
                array_merge(['password' => $pw, 'is_active' => true, 'email_verified_at' => now()], $a)
            );
        };

        // Commander
        $commander = $make([
            'name' => 'PCOL Jose R. Santos', 'first_name' => 'Jose', 'last_name' => 'Santos',
            'email' => 'commander@demo.app',
            'title_id' => $tId('Command Group'), 'rank_id' => $rId('PCOL'),
        ]);

        // Division chiefs — one per division
        $chiefRows = [
            [$ITSD,  'chief.itsd@demo.app',  'Ramon',    'Dela Cruz',  'PMAJ'],
            [$ARMD,  'chief.armd@demo.app',  'Luisa',    'Reyes',      'PMAJ'],
            [$ITPMD, 'chief.itpmd@demo.app', 'Eduardo',  'Bautista',   'PMAJ'],
            [$ISSD,  'chief.issd@demo.app',  'Maricel',  'Villanueva', 'PCPT'],
            [$PTD,   'chief.ptd@demo.app',   'Antonio',  'Mendoza',    'PCPT'],
            [$DMD,   'chief.dmd@demo.app',   'Rosario',  'Castillo',   'PCPT'],
            [$SMD,   'chief.smd@demo.app',   'Fernando', 'Aguilar',    'PCPT'],
        ];
        $chiefs = [];
        foreach ($chiefRows as [$divName, $email, $first, $last, $rank]) {
            $chiefs[$divName] = $make([
                'name' => "$rank $first $last", 'first_name' => $first, 'last_name' => $last,
                'email' => $email,
                'title_id' => $tId('Division Chief'), 'rank_id' => $rId($rank),
                'division_id' => $dId($divName),
            ]);
        }

        // Section config: [sectionName, divisionName, emailSlug, scRank, tlRank, memberCount]
        $sectionConfig = [
            ['Software Development',  $ITSD,  'softdev',   'PLT',  'PMSg', 3],
            ['System Administration', $ITSD,  'sysadmin',  'PLT',  'PSSg', 3],
            ['Network Security',      $ITSD,  'netsec',    'PEMS', 'PSSg', 3],
            ['Recruitment',           $ARMD,  'recruit',   'PLT',  'PMSg', 3],
            ['Employee Relations',    $ARMD,  'emprel',    'PEMS', 'PSSg', 3],
            ['Accounting',            $ITPMD, 'acctg',     'PLT',  'PMSg', 3],
            ['Budget Planning',       $ITPMD, 'budplan',   'PEMS', 'PSSg', 3],
            ['Process Improvement',   $ISSD,  'procimprv', 'PLT',  'PMSg', 3],
            ['Quality Assurance',     $ISSD,  'qa',        'PEMS', 'PSSg', 3],
            ['Digital Marketing',     $PTD,   'digmark',   'PLT',  'PMSg', 3],
            ['Brand Management',      $PTD,   'brandmgmt', 'PEMS', 'PSSg', 3],
            ['Data Management',       $DMD,   'datamgmt',  'PLT',  'PMSg', 4],
            ['Systems Management',    $SMD,   'sysmgmt',   'PLT',  'PMSg', 4],
        ];

        $scFirstNames = ['Cesar','Mila','Rodrigo','Leonora','Gilbert','Marilyn','Vincent','Corazon','Alejandro','Lorna','Emmanuel','Josefina','Benedict'];
        $scLastNames  = ['Pascual','Soriano','Quiambao','Panganiban','Galang','Evangelista','Manalo','Delos Santos','Enriquez','Peralta','Alcantara','Espiritu','Dimayuga'];
        $tlFirstNames = ['Rommel','Liza','Bernardo','Nimfa','Ariel','Charisse','Ronaldo','Marisol','Darwin','Tessie','Arnold','Beverly','Edwin'];
        $tlLastNames  = ['Padilla','Villafuerte','Crisostomo','Manangan','Faustino','Belen','Dela Torre','Macaraig','Espejo','Ponce','Andaya','Bagamasbad','Laforteza'];
        $mFirstNames  = ['Carlos','Maria','Juan','Ana','Miguel','Rosa','Pedro','Sofia','Jose','Elena','Luis','Carmen','Marco','Diana','Andres','Patricia','Roberto','Lucia','Felix','Cristina','Alberto','Gloria','Ernesto','Teresa','Mario','Miriam','Rene','Alicia','Victor','Noemi','Cesar','Irene','Dante','Angela','Arnel','Cynthia','Benny','Marilou','Gerry','Rowena','Neil','Joanna'];
        $mLastNames   = ['Garcia','Torres','Flores','Ramirez','Morales','Jimenez','Rivera','Herrera','Medina','Ramos','Cruz','Vargas','Navarro','Rojas','Ibarra','Perez','Gomez','Lim','Tan','Santos','Aquino','Macaraeg','Bernardo','Ocampo','Catalan'];

        $sectionChiefs  = [];
        $teamLeaders    = [];
        $sectionMembers = [];
        $mIdx = 0;

        foreach ($sectionConfig as $i => [$secName, $divName, $slug, $scRank, $tlRank, $mCount]) {
            $divisionId = $dId($divName);
            $sectionId  = $sId($secName);

            $sc = $make([
                'name' => "$scRank {$scFirstNames[$i]} {$scLastNames[$i]}",
                'first_name' => $scFirstNames[$i], 'last_name' => $scLastNames[$i],
                'email' => "sc.$slug@demo.app",
                'title_id' => $tId('Section Chief'), 'rank_id' => $rId($scRank),
                'division_id' => $divisionId, 'section_id' => $sectionId,
            ]);
            $sectionChiefs[$secName] = $sc;

            $tl = $make([
                'name' => "$tlRank {$tlFirstNames[$i]} {$tlLastNames[$i]}",
                'first_name' => $tlFirstNames[$i], 'last_name' => $tlLastNames[$i],
                'email' => "tl.$slug@demo.app",
                'title_id' => $tId('Team Leader'), 'rank_id' => $rId($tlRank),
                'division_id' => $divisionId, 'section_id' => $sectionId,
            ]);
            $teamLeaders[$secName] = $tl;

            $sectionMembers[$secName] = [];
            for ($m = 0; $m < $mCount; $m++) {
                $fn   = $mFirstNames[$mIdx % count($mFirstNames)];
                $ln   = $mLastNames[$mIdx % count($mLastNames)];
                $mRnk = $m % 2 === 0 ? 'PCpl' : 'Pat';
                $sectionMembers[$secName][] = $make([
                    'name' => "$mRnk $fn $ln", 'first_name' => $fn, 'last_name' => $ln,
                    'email' => "m" . ($m + 1) . ".$slug@demo.app",
                    'title_id' => $tId('Member'), 'rank_id' => $rId($mRnk),
                    'division_id' => $divisionId, 'section_id' => $sectionId,
                ]);
                $mIdx++;
            }
        }

        // Special users: Personnel Officers + OJT Coordinator
        $nup = $rId('NUP');
        $mem = $tId('Member');
        $po1 = $make(['name' => 'NUP Maria Santos',    'first_name' => 'Maria',    'last_name' => 'Santos', 'email' => 'po1@demo.app',       'title_id' => $mem, 'rank_id' => $nup, 'division_id' => $dId($ARMD)]);
        $po2 = $make(['name' => 'NUP Richard Cruz',    'first_name' => 'Richard',  'last_name' => 'Cruz',   'email' => 'po2@demo.app',       'title_id' => $mem, 'rank_id' => $nup, 'division_id' => $dId($ARMD)]);
        $ojt = $make(['name' => 'NUP Angelica Reyes',  'first_name' => 'Angelica', 'last_name' => 'Reyes',  'email' => 'ojt.coord@demo.app', 'title_id' => $mem, 'rank_id' => $nup, 'division_id' => $dId($PTD)]);

        // Attach extra explicit roles
        if (isset($roles['module.personnel.manage'])) {
            $rid = $roles['module.personnel.manage'];
            $po1->roles()->syncWithoutDetaching([$rid]);
            $po2->roles()->syncWithoutDetaching([$rid]);
        }
        if (isset($roles['module.ojt-monitoring.view'])) {
            $ojt->roles()->syncWithoutDetaching([$roles['module.ojt-monitoring.view']]);
        }

        // ─── 3. PROJECT DEFINITIONS ─────────────────────────────────────────
        // todos: [title, status, weight, completion_rate, start_offset_days, due_offset_days, completed_offset_days|null]
        $projectDefs = [
            // ── IT Support Division ──────────────────────────────────────────
            [
                'name' => 'Web Portal Redesign', 'division' => $ITSD, 'section' => 'Software Development',
                'status' => 'Ongoing', 'priority' => 'high',
                'start_date' => '2026-01-05', 'target_date' => '2026-08-31', 'color' => '#6366F1',
                'todos' => [
                    ['Requirements Gathering',      'completed',   20, 100,  0,   7,   7],
                    ['UI/UX Wireframes',             'completed',   15, 100,  8,  28,  25],
                    ['Frontend Development',         'in_progress', 25,  60, 29, 120, null],
                    ['Backend API Integration',      'in_progress', 25,  40, 29, 140, null],
                    ['System Testing & QA',          'pending',     15,   0,141, 175, null],
                ],
            ],
            [
                'name' => 'Automated Deploy Pipeline', 'division' => $ITSD, 'section' => 'Software Development',
                'status' => 'Ongoing', 'priority' => 'medium',
                'start_date' => '2026-02-01', 'target_date' => '2026-09-30', 'color' => '#8B5CF6',
                'todos' => [
                    ['Environment Setup',            'completed',   20, 100,  0,  10,   9],
                    ['CI/CD Configuration',          'completed',   20, 100, 11,  28,  26],
                    ['Pipeline Script Development',  'in_progress', 30,  55, 29, 120, null],
                    ['Documentation',                'pending',     15,   0,121, 180, null],
                    ['Testing & Validation',         'pending',     15,   0,181, 241, null],
                ],
            ],
            [
                'name' => 'Server Migration to Cloud', 'division' => $ITSD, 'section' => 'System Administration',
                'status' => 'On Hold', 'priority' => 'high',
                'start_date' => '2026-01-15', 'target_date' => '2026-09-30', 'color' => '#F59E0B',
                'todos' => [
                    ['Migration Planning',           'completed',   20, 100,  0,  14,  12],
                    ['Cloud Infrastructure Setup',   'completed',   25, 100, 15,  42,  40],
                    ['Data Migration',               'delay',       30,  35, 43, 120, null],
                    ['Integration Testing',          'pending',     15,   0,121, 180, null],
                    ['Go-Live & Cutover',            'pending',     10,   0,181, 257, null],
                ],
            ],
            [
                'name' => 'Network Vulnerability Assessment', 'division' => $ITSD, 'section' => 'Network Security',
                'status' => 'Completed', 'priority' => 'high',
                'start_date' => '2026-01-10', 'target_date' => '2026-02-28', 'color' => '#10B981',
                'todos' => [
                    ['Scope & Methodology Definition', 'completed', 20, 100,  0,  7,  6],
                    ['Automated Scanning',             'completed', 25, 100,  8, 21, 20],
                    ['Manual Assessment & Analysis',   'completed', 25, 100, 22, 35, 33],
                    ['Findings Report Drafting',       'completed', 20, 100, 36, 42, 41],
                    ['Management Presentation',        'completed', 10, 100, 43, 49, 48],
                ],
            ],
            [
                'name' => 'Firewall Policy Update', 'division' => $ITSD, 'section' => 'Network Security',
                'status' => 'Ongoing', 'priority' => 'medium',
                'start_date' => '2026-04-01', 'target_date' => '2026-09-30', 'color' => '#EF4444',
                'todos' => [
                    ['Current Policy Review',         'completed',   25, 100,  0,  21,  19],
                    ['Draft Updated Policies',        'in_progress', 30,  45, 22,  70, null],
                    ['Stakeholder Review Cycle',      'pending',     25,   0, 71, 120, null],
                    ['Policy Implementation',         'pending',     20,   0,121, 182, null],
                ],
            ],
            // ── Admin Resource Management Division ──────────────────────────
            [
                'name' => 'Recruitment Digitization', 'division' => $ARMD, 'section' => 'Recruitment',
                'status' => 'Ongoing', 'priority' => 'high',
                'start_date' => '2026-01-20', 'target_date' => '2026-08-31', 'color' => '#3B82F6',
                'todos' => [
                    ['System Requirements Analysis', 'completed',   20, 100,  0,  14,  12],
                    ['Form Digitization',            'completed',   25, 100, 15,  42,  40],
                    ['Workflow Automation',          'in_progress', 30,  50, 43, 110, null],
                    ['User Acceptance Testing',      'delay',       15,  20,111, 150, null],
                    ['System Rollout',               'pending',     10,   0,151, 223, null],
                ],
            ],
            [
                'name' => 'Employee Records System', 'division' => $ARMD, 'section' => 'Employee Relations',
                'status' => 'Ongoing', 'priority' => 'medium',
                'start_date' => '2026-03-01', 'target_date' => '2026-09-30', 'color' => '#06B6D4',
                'todos' => [
                    ['Requirements Documentation',  'completed',   20, 100,  0,  21,  19],
                    ['Database Schema Design',      'completed',   20, 100, 22,  42,  40],
                    ['Module Development',          'in_progress', 35,  65, 43, 140, null],
                    ['User Acceptance Testing',     'pending',     15,   0,141, 180, null],
                    ['Production Deployment',       'pending',     10,   0,181, 213, null],
                ],
            ],
            [
                'name' => 'Leave Management Module', 'division' => $ARMD, 'section' => 'Employee Relations',
                'status' => 'Completed', 'priority' => 'medium',
                'start_date' => '2026-01-05', 'target_date' => '2026-02-28', 'color' => '#10B981',
                'todos' => [
                    ['System Design',               'completed',   25, 100,  0, 10,  9],
                    ['Development',                 'completed',   35, 100, 11, 28, 27],
                    ['System Testing',              'completed',   25, 100, 29, 42, 40],
                    ['Deployment & Handover',       'completed',   15, 100, 43, 54, 54],
                ],
            ],
            // ── IT Program Management Division ───────────────────────────────
            [
                'name' => 'IT Budget 2026 Planning', 'division' => $ITPMD, 'section' => 'Budget Planning',
                'status' => 'Completed', 'priority' => 'high',
                'start_date' => '2026-01-03', 'target_date' => '2026-01-31', 'color' => '#10B981',
                'todos' => [
                    ['Data Gathering & Review',     'completed',   25, 100,  0,  7,  7],
                    ['Budget Draft Preparation',    'completed',   35, 100,  8, 17, 16],
                    ['Management Review',           'completed',   25, 100, 18, 24, 23],
                    ['Budget Finalization',         'completed',   15, 100, 25, 28, 28],
                ],
            ],
            [
                'name' => 'Project Portfolio Dashboard', 'division' => $ITPMD, 'section' => 'Accounting',
                'status' => 'Ongoing', 'priority' => 'medium',
                'start_date' => '2026-02-15', 'target_date' => '2026-09-30', 'color' => '#6366F1',
                'todos' => [
                    ['Requirements Analysis',       'completed',   20, 100,  0,  21,  19],
                    ['Dashboard Design',            'completed',   20, 100, 22,  42,  40],
                    ['Frontend Development',        'in_progress', 30,  70, 43, 120, null],
                    ['Data Integration',            'pending',     20,   0,121, 180, null],
                    ['Launch & Monitoring',         'pending',     10,   0,181, 227, null],
                ],
            ],
            [
                'name' => 'Procurement Tracking System', 'division' => $ITPMD, 'section' => 'Budget Planning',
                'status' => 'On Hold', 'priority' => 'medium',
                'start_date' => '2026-03-01', 'target_date' => '2026-09-30', 'color' => '#F59E0B',
                'todos' => [
                    ['System Requirements',         'completed',   25, 100,  0,  21,  19],
                    ['Database Design',             'completed',   25, 100, 22,  42,  40],
                    ['Core Module Development',     'delay',       30,  30, 43, 120, null],
                    ['UAT & Feedback',              'pending',     20,   0,121, 180, null],
                ],
            ],
            // ── Information System Security Division ──────────────────────────
            [
                'name' => 'Security Audit 2026', 'division' => $ISSD, 'section' => 'Process Improvement',
                'status' => 'Ongoing', 'priority' => 'high',
                'start_date' => '2026-01-15', 'target_date' => '2026-07-31', 'color' => '#EF4444',
                'todos' => [
                    ['Audit Planning',                    'completed',   20, 100,  0,  21,  19],
                    ['Internal Systems Review',           'completed',   25, 100, 22,  56,  53],
                    ['External Security Assessment',      'in_progress', 30,  55, 57, 130, null],
                    ['Findings & Recommendations Report', 'delay',       15,  15,131, 160, null],
                    ['Remediation Planning',              'pending',     10,   0,161, 197, null],
                ],
            ],
            [
                'name' => 'ISO Compliance Review', 'division' => $ISSD, 'section' => 'Quality Assurance',
                'status' => 'Ongoing', 'priority' => 'medium',
                'start_date' => '2026-03-01', 'target_date' => '2026-10-31', 'color' => '#8B5CF6',
                'todos' => [
                    ['Gap Analysis',                'completed',   25, 100,  0,  28,  26],
                    ['Documentation Update',        'in_progress', 35,  60, 29, 120, null],
                    ['Staff Training',              'pending',     25,   0,121, 200, null],
                    ['Certification Preparation',   'pending',     15,   0,201, 244, null],
                ],
            ],
            [
                'name' => 'Incident Response SOP', 'division' => $ISSD, 'section' => 'Process Improvement',
                'status' => 'Completed', 'priority' => 'high',
                'start_date' => '2026-01-20', 'target_date' => '2026-03-15', 'color' => '#10B981',
                'todos' => [
                    ['SOP Drafting',                'completed',   30, 100,  0, 21, 19],
                    ['Peer Review',                 'completed',   30, 100, 22, 35, 33],
                    ['Management Approval',         'completed',   25, 100, 36, 42, 41],
                    ['Distribution & Briefing',     'completed',   15, 100, 43, 54, 53],
                ],
            ],
            // ── Personnel Training Division ───────────────────────────────────
            [
                'name' => 'Annual Training Curriculum', 'division' => $PTD, 'section' => 'Digital Marketing',
                'status' => 'Ongoing', 'priority' => 'high',
                'start_date' => '2026-01-10', 'target_date' => '2026-07-31', 'color' => '#F59E0B',
                'todos' => [
                    ['Training Needs Assessment',        'completed',   20, 100,  0,  21,  19],
                    ['Curriculum Design',                'completed',   25, 100, 22,  56,  53],
                    ['Training Materials Development',   'in_progress', 30,  45, 57, 120, null],
                    ['Pilot Training Run',               'delay',       15,  10,121, 155, null],
                    ['Full Rollout',                     'pending',     10,   0,156, 202, null],
                ],
            ],
            [
                'name' => 'Leadership Dev Program', 'division' => $PTD, 'section' => 'Brand Management',
                'status' => 'Ongoing', 'priority' => 'medium',
                'start_date' => '2026-02-20', 'target_date' => '2026-10-31', 'color' => '#3B82F6',
                'todos' => [
                    ['Program Framework Design',     'completed',   25, 100,  0,  28,  26],
                    ['Facilitator Training',         'completed',   25, 100, 29,  63,  61],
                    ['Session 1: Leadership Basics', 'in_progress', 25,  80, 64, 105, null],
                    ['Sessions 2-3: Advanced Modules','pending',    25,   0,106, 253, null],
                ],
            ],
            [
                'name' => 'Onboarding Handbook Update', 'division' => $PTD, 'section' => 'Digital Marketing',
                'status' => 'Completed', 'priority' => 'low',
                'start_date' => '2026-01-05', 'target_date' => '2026-02-28', 'color' => '#10B981',
                'todos' => [
                    ['Content Review',              'completed',   30, 100,  0, 14, 12],
                    ['Content Updates',             'completed',   40, 100, 15, 28, 27],
                    ['Management Approval',         'completed',   20, 100, 29, 35, 34],
                    ['Distribution',                'completed',   10, 100, 36, 54, 54],
                ],
            ],
            // ── Data Management Division ──────────────────────────────────────
            [
                'name' => 'Central Data Repository', 'division' => $DMD, 'section' => 'Data Management',
                'status' => 'Ongoing', 'priority' => 'high',
                'start_date' => '2026-02-01', 'target_date' => '2026-10-31', 'color' => '#06B6D4',
                'todos' => [
                    ['Architecture Design',         'completed',   25, 100,  0,  28,  26],
                    ['Infrastructure Setup',        'completed',   25, 100, 29,  63,  61],
                    ['Data Pipeline Development',   'in_progress', 30,  55, 64, 160, null],
                    ['Integration Testing',         'pending',     20,   0,161, 242, null],
                ],
            ],
            [
                'name' => 'Database Performance Audit', 'division' => $DMD, 'section' => 'Data Management',
                'status' => 'Completed', 'priority' => 'medium',
                'start_date' => '2026-01-15', 'target_date' => '2026-03-15', 'color' => '#10B981',
                'todos' => [
                    ['Query Performance Analysis',  'completed',   30, 100,  0, 21, 19],
                    ['Indexing Strategy Review',    'completed',   30, 100, 22, 42, 40],
                    ['Database Optimization',       'completed',   25, 100, 43, 55, 53],
                    ['Performance Report',          'completed',   15, 100, 56, 59, 59],
                ],
            ],
            // ── Systems Management Division ───────────────────────────────────
            [
                'name' => 'ERP System Upgrade', 'division' => $SMD, 'section' => 'Systems Management',
                'status' => 'Ongoing', 'priority' => 'high',
                'start_date' => '2026-03-01', 'target_date' => '2026-10-31', 'color' => '#8B5CF6',
                'todos' => [
                    ['Upgrade Planning & Assessment', 'completed',   20, 100,  0,  21,  19],
                    ['Staging Environment Setup',    'completed',   20, 100, 22,  42,  40],
                    ['Module Migration',             'in_progress', 35,  60, 43, 130, null],
                    ['User Acceptance Testing',      'pending',     15,   0,131, 190, null],
                    ['Go-Live & Post-Migration Support','pending',  10,   0,191, 244, null],
                ],
            ],
            [
                'name' => 'IT Asset Inventory', 'division' => $SMD, 'section' => 'Systems Management',
                'status' => 'Ongoing', 'priority' => 'medium',
                'start_date' => '2026-01-20', 'target_date' => '2026-07-31', 'color' => '#EF4444',
                'todos' => [
                    ['Inventory Template Creation', 'completed',   20, 100,  0,  14,  12],
                    ['Physical Audit',              'completed',   25, 100, 15,  42,  40],
                    ['Data Entry & Encoding',       'in_progress', 30,  40, 43, 100, null],
                    ['Data Verification',           'delay',       15,  10,101, 140, null],
                    ['Final Inventory Report',      'pending',     10,   0,141, 192, null],
                ],
            ],
        ];

        // ─── 4. CREATE PROJECTS, MEMBERS, TODOS, SUBTASKS, SNAPSHOTS ─────────
        $cap = Carbon::parse('2026-05-05');

        foreach ($projectDefs as $pIdx => $pd) {
            $divChief     = $chiefs[$pd['division']];
            $sectionChief = $sectionChiefs[$pd['section']];
            $teamLeader   = $teamLeaders[$pd['section']];
            $members      = $sectionMembers[$pd['section']];
            $start        = Carbon::parse($pd['start_date']);

            $project = Project::firstOrCreate(
                ['name' => $pd['name'], 'user_id' => $divChief->id],
                [
                    'description'       => 'Demo project: ' . $pd['name'],
                    'start_date'        => $pd['start_date'],
                    'target_date'       => $pd['target_date'],
                    'priority'          => $pd['priority'],
                    'project_status_id' => $stId($pd['status']),
                    'approval_status'   => 'approved',
                    'color'             => $pd['color'],
                    'project_owner'     => $sectionChief->first_name . ' ' . $sectionChief->last_name,
                ]
            );

            // Members: manager = section chief (determines division/section scoping)
            // Some members get multiple designations; team leader alternates lead/member role per project
            $tlRole = ($pIdx % 3 === 0) ? 'lead' : 'member';
            $this->addMember($project, $sectionChief, 'manager', ['Project Supervisor', 'Quality Assurance Lead'],        $start);
            $this->addMember($project, $divChief,     'lead',    ['Assistant Project Supervisor'],                        $start);
            $this->addMember($project, $teamLeader,   $tlRole,   ['Development Team Leader', 'Technical Reviewer'],       $start);
            if (isset($members[0])) $this->addMember($project, $members[0], 'member', ['Computer Programmer', 'Database Administrator'],    $start);
            if (isset($members[1])) $this->addMember($project, $members[1], 'member', ['Information System Analyst'],                       $start);
            if (isset($members[2])) $this->addMember($project, $members[2], 'member', ['Database Administrator', 'Computer Programmer'],    $start);

            // Skip todos + snapshots if already seeded for this project
            if (Todo::where('project_id', $project->id)->exists()) {
                continue;
            }

            // Todos & Subtasks
            $subtaskAssigneeIds = collect([$sectionChief->id, $teamLeader->id])
                ->merge(collect($members)->take(2)->pluck('id'))
                ->unique()
                ->values()
                ->all();

            $todoDataset = [];
            foreach ($pd['todos'] as $tIdx => [$title, $status, $weight, $rate, $sOff, $dOff, $cOff]) {
                $tStart = $this->capDate($start->copy()->addDays($sOff), $cap);
                $tDue   = $this->capDate($start->copy()->addDays($dOff), $cap);
                if ($tStart->gt($tDue)) $tStart = $tDue->copy()->subDays(2);

                $completedAt = null;
                if ($status === 'completed' && $cOff !== null) {
                    $completedAt = $this->capDate($start->copy()->addDays($cOff), $cap);
                }

                $todo = Todo::create([
                    'title'           => $title,
                    'description'     => "$title – {$pd['name']}",
                    'status'          => $status,
                    'priority'        => $pd['priority'],
                    'task_weight'     => $weight,
                    'completion_rate' => $rate,
                    'start_date'      => $tStart,
                    'due_date'        => $tDue,
                    'completed_at'    => $completedAt,
                    'user_id'         => $sectionChief->id,
                    'project_id'      => $project->id,
                    'created_at'      => $tStart,
                    'updated_at'      => $tStart,
                ]);

                // Assign team members to the todo itself
                $todo->assignedUsers()->sync(
                    $this->pickTodoAssignees($sectionChief, $teamLeader, $members, $tIdx)
                );

                $this->createSubtasks($todo, $status, $tStart, $tDue, $sectionChief->id, $subtaskAssigneeIds, $cap);

                $todoDataset[] = [
                    'id'              => $todo->id,
                    'title'           => $title,
                    'status'          => $status,
                    'completion_rate' => $rate,
                    'task_weight'     => $weight,
                    'start_date'      => $tStart->toDateString(),
                    'due_date'        => $tDue->toDateString(),
                    'priority'        => $pd['priority'],
                    'completed_at'    => $completedAt ? $completedAt->toDateString() : null,
                ];
            }

            // Snapshots — create for all projects (historical for completed, rolling for active)
            $this->createSnapshots($project, $start, $divChief->id, $cap, $todoDataset, $pd['status'] === 'Completed');
        }
    }

    // ─── HELPERS ─────────────────────────────────────────────────────────────

    private function capDate(Carbon $date, Carbon $cap): Carbon
    {
        return $date->gt($cap) ? $cap->copy() : $date;
    }

    private function addMember(Project $project, User $user, string $role, array|string $desigNames, Carbon $joinedAt): void
    {
        $exists = ProjectMember::where('project_id', $project->id)->where('user_id', $user->id)->exists();
        if ($exists) return;

        $member = ProjectMember::create([
            'project_id' => $project->id,
            'user_id'    => $user->id,
            'role'       => $role,
            'joined_at'  => $joinedAt,
        ]);

        $names = (array) $desigNames;
        $ids = array_filter(array_map(fn($n) => $this->desigs[$n] ?? null, $names));
        if (!empty($ids)) {
            $member->designations()->attach($ids);
        }
    }

    private function createSubtasks(Todo $todo, string $todoStatus, Carbon $tStart, Carbon $tDue, int $userId, array $assigneeIds, Carbon $cap): void
    {
        $count = $todoStatus === 'completed' ? 3 : 2;
        $titleSets = [
            ['Research & Planning', 'Implementation', 'Review & Finalization'],
            ['Initial Setup', 'Core Work', 'Verification'],
            ['Analysis', 'Execution', 'Documentation'],
        ];
        $titles = $titleSets[$todo->id % 3];
        $windows = $this->buildSubtaskWindows($todo, $tStart, $tDue, $count, $cap);

        for ($i = 0; $i < $count; $i++) {
            [$sStart, $sDue] = $windows[$i];

            [$stStatus, $stRate, $stCompleted] = $this->subtaskStateFor($todoStatus, $i, $sStart, $sDue);

            $subtask = Subtask::create([
                'title'           => $titles[$i] ?? "Step " . ($i + 1),
                'status'          => $stStatus,
                'priority'        => $todo->priority,
                'task_weight'     => 10,
                'completion_rate' => $stRate,
                'start_date'      => $sStart,
                'due_date'        => $sDue,
                'completed_at'    => $stCompleted,
                'todo_id'         => $todo->id,
                'created_by'      => $userId,
            ]);

            $assignedSlice = array_slice($assigneeIds, $i, 2);
            if (empty($assignedSlice)) {
                $assignedSlice = array_slice($assigneeIds, 0, 1);
            }

            $subtask->assignedUsers()->sync($assignedSlice);
        }
    }

    private function buildSubtaskWindows(Todo $todo, Carbon $tStart, Carbon $tDue, int $count, Carbon $cap): array
    {
        $seed = $todo->getKey() ?? crc32((string) $todo->title);
        $patterns = $count === 3
            ? [
                [[0.00, 0.22], [0.26, 0.67], [0.72, 1.00]],
                [[0.00, 0.30], [0.34, 0.74], [0.79, 1.00]],
                [[0.00, 0.18], [0.24, 0.58], [0.64, 1.00]],
            ]
            : [
                [[0.00, 0.42], [0.50, 1.00]],
                [[0.00, 0.34], [0.40, 1.00]],
                [[0.00, 0.55], [0.62, 1.00]],
            ];

        $ranges = $patterns[$seed % count($patterns)];
        $totalDays = max($count * 3, $tStart->diffInDays($tDue) + 1);
        $windows = [];

        for ($i = 0; $i < $count; $i++) {
            [$startPct, $endPct] = $ranges[$i];

            $startOffset = min($totalDays - 1, max(0, (int) floor(($totalDays - 1) * $startPct)));
            $endOffset = min($totalDays - 1, max($startOffset, (int) floor(($totalDays - 1) * $endPct)));

            $start = $this->capDate($tStart->copy()->addDays($startOffset), $cap);
            $end = $this->capDate($tStart->copy()->addDays($endOffset), $cap);

            if ($start->gt($tDue)) {
                $start = $tDue->copy();
            }

            if ($end->gt($tDue)) {
                $end = $tDue->copy();
            }

            if ($end->lt($start)) {
                $end = $start->copy();
            }

            $windows[] = [$start, $end];
        }

        return $windows;
    }

    private function subtaskStateFor(string $todoStatus, int $idx, Carbon $sStart, Carbon $sDue): array
    {
        return match (true) {
            $todoStatus === 'completed'   => ['completed', 100, $sDue->copy()],
            $todoStatus === 'in_progress' && $idx === 0 => ['completed', 100, $sStart->copy()->addDays(2)->min($sDue)],
            $todoStatus === 'in_progress' => ['in_progress', rand(25, 70), null],
            $todoStatus === 'delay'       => $idx === 0 ? ['in_progress', rand(20, 45), null] : ['pending', 0, null],
            default                       => ['pending', 0, null],
        };
    }

    private function pickTodoAssignees(User $sc, User $tl, array $members, int $idx): array
    {
        // Section chief always assigned; rotate team leader + a member based on todo index
        $ids = [$sc->id, $tl->id];
        if (!empty($members)) {
            $ids[] = $members[$idx % count($members)]->id;
        }
        return array_unique($ids);
    }

    private function createSnapshots(
        Project $project,
        Carbon $start,
        int $userId,
        Carbon $cap,
        array $todoDataset,
        bool $isCompleted = false
    ): void {
        if (empty($todoDataset)) return;

        $totalTodos = count($todoDataset);

        // For completed projects anchor snapshots within their active window;
        // for active projects use the last 4 weeks before cap.
        if ($isCompleted) {
            // Find the latest completed_at among todos as the "end" date
            $completedDates = array_filter(array_column($todoDataset, 'completed_at'));
            $projectEnd = !empty($completedDates)
                ? Carbon::parse(max($completedDates))
                : Carbon::parse($todoDataset[count($todoDataset) - 1]['due_date']);
            $snapshotBase = $start->copy()->addWeeks(2);
            if ($snapshotBase->gt($projectEnd->copy()->subWeeks(3))) {
                $snapshotBase = $projectEnd->copy()->subWeeks(3);
            }
            if ($snapshotBase->lt($start)) {
                $snapshotBase = $start->copy()->addDays(7);
            }
        } else {
            $snapshotBase = $cap->copy()->subWeeks(3)->startOfWeek();
            if ($snapshotBase->lt($start->copy()->addWeeks(2))) {
                $snapshotBase = $start->copy()->addWeeks(2);
            }
        }

        for ($w = 0; $w < 4; $w++) {
            $weekEnding = $snapshotBase->copy()->addWeeks($w)->endOfWeek();
            if ($weekEnding->lt($start)) continue;
            $weekEnding = $this->capDate($weekEnding, $cap);

            // Build the historical state of each todo at this snapshot date
            $snapshotTodos  = [];
            $completedCount = 0;
            $inProgressCount = 0;
            $pendingCount   = 0;
            $totalWeight    = 0;
            $weightedSum    = 0;

            foreach ($todoDataset as $td) {
                [$histStatus, $histRate] = $this->historicalTodoState($td, $weekEnding);

                $weight       = (float) $td['task_weight'];
                $totalWeight  += $weight;
                $weightedSum  += ($histRate / 100) * $weight;

                if ($histStatus === 'completed')   $completedCount++;
                elseif ($histStatus === 'in_progress') $inProgressCount++;
                else $pendingCount++;

                $snapshotTodos[] = [
                    'id'              => $td['id'],
                    'title'           => $td['title'],
                    'status'          => $histStatus,
                    'completion_rate' => $histRate,
                    'task_weight'     => $weight,
                    'start_date'      => $td['start_date'],
                    'due_date'        => $td['due_date'],
                    'priority'        => $td['priority'],
                ];
            }

            $overallCompletion = $totalWeight > 0 ? round(($weightedSum / $totalWeight) * 100, 2) : 0;

            ProjectSnapshot::create([
                'project_id'         => $project->id,
                'created_by'         => $userId,
                'week_ending'        => $weekEnding,
                'overall_completion' => $overallCompletion,
                'total_todos'        => $totalTodos,
                'completed_todos'    => $completedCount,
                'in_progress_todos'  => $inProgressCount,
                'pending_todos'      => $pendingCount,
                'snapshot_data'      => ['todos' => $snapshotTodos],
                'notes'              => 'Weekly progress snapshot – week ' . ($w + 1),
                'created_at'         => $weekEnding,
                'updated_at'         => $weekEnding,
            ]);
        }
    }

    /**
     * Compute the likely status and completion_rate of a todo at a past snapshot date.
     */
    private function historicalTodoState(array $td, Carbon $snapshotDate): array
    {
        $tStart  = Carbon::parse($td['start_date']);
        $tDue    = Carbon::parse($td['due_date']);
        $current = $td['status'];
        $rate    = (float) $td['completion_rate'];

        // Hasn't started yet
        if ($snapshotDate->lt($tStart)) {
            return ['pending', 0];
        }

        if ($current === 'completed') {
            $completionDate = $td['completed_at'] ? Carbon::parse($td['completed_at']) : $tDue;
            if ($snapshotDate->gte($completionDate)) {
                return ['completed', 100];
            }
            // Interpolate towards 100 as completion date approaches
            $elapsed = max(0, $tStart->diffInDays($snapshotDate));
            $total   = max(1, $tStart->diffInDays($completionDate));
            $histRate = (int) min(95, round(($elapsed / $total) * 100));
            return $histRate >= 10 ? ['in_progress', $histRate] : ['in_progress', 10];
        }

        if ($current === 'in_progress' || $current === 'delay') {
            $elapsed  = max(0, $tStart->diffInDays($snapshotDate));
            $totalSpan = max(1, $tStart->diffInDays($tDue));
            $pct      = min(1.0, $elapsed / $totalSpan);
            $histRate = (int) round($pct * $rate);
            if ($histRate < 5) return ['pending', 0];
            return ['in_progress', $histRate];
        }

        // pending — not yet reached start or truly not started
        return ['pending', 0];
    }
}
