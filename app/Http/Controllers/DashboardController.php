<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();


        //  Owned (only actual owner)
        $ownedProjects = \App\Models\Project::where('user_id', $user->id)
            ->get();

        //  Member projects
        $memberProjects = \App\Models\Project::whereHas('members', function ($query) use ($user) {
            $query->where('user_id', $user->id)
                ->where('role', 'member');
        })
        ->get();

        //  Admin (lead) projects
        $adminProjects = \App\Models\Project::whereHas('members', function ($query) use ($user) {
            $query->where('user_id', $user->id)
                ->where('role', 'lead');
        })
        ->get();

        // Check if user has cross-division access (Command Group role)
        $isCommand = $user->hasRole('module.cross-division.access');
        $allDivisions = collect();
        $divisionProjectCounts = collect();
        $divisionSectionChiefCounts = collect();

        if ($isCommand) {
            // Get all divisions
            $allDivisions = \App\Models\Division::active()->orderBy('name')->get();

            // Get all projects grouped by division
            $projectsByDivision = \App\Models\Project::with(['members.user.division', 'members.user.title'])
                ->active()
                ->get()
                ->groupBy(function ($project) {
                    // Group by the division of the project owner or first admin
                    $owner = $project->members->where('role', 'manager')->first();
                    if ($owner && $owner->user && $owner->user->division) {
                        return $owner->user->division->name;
                    }

                    $admin = $project->members->where('role', 'lead')->first();
                    if ($admin && $admin->user && $admin->user->division) {
                        return $admin->user->division->name;
                    }

                    return 'Unassigned';
                });

            // Ensure all divisions are represented with counts
            foreach ($allDivisions as $division) {
                $divisionProjectCounts->put($division->name, $projectsByDivision->get($division->name, collect())->count());
            }

            // Get section chiefs by division
            $sectionChiefsByDivision = \App\Models\User::with(['division', 'title'])
                ->whereHas('title', function ($query) {
                    $query->where('name', 'Section Chief');
                })
                ->whereHas('division')
                ->get()
                ->groupBy('division.name');

            // Ensure all divisions are represented for section chiefs
            foreach ($allDivisions as $division) {
                $divisionSectionChiefCounts->put($division->name, $sectionChiefsByDivision->get($division->name, collect())->count());
            }
        }

        // Get all projects for Division Chief with relationships
        $projects = collect();
        $personnel = collect();
        $divisionSections = collect();
        $divisionStats = [];
        if ($user->hasRole('project.view-division')) {
            $projects = \App\Models\Project::with(['projectCategory', 'projectType', 'projectStatus', 'members.user'])
                ->whereHas('members', function ($query) use ($user) {
                    $query->where('role', 'manager')
                        ->whereHas('user', function ($userQuery) use ($user) {
                            $userQuery->where('division_id', $user->division_id);
                        });
                })
                ->where('name', '!=', 'Personal Tasks')
                ->distinct()
                ->get();

            // Compute at-a-glance stats for Division Chief
            $overdueDivision = $projects->filter(fn($p) => 
                $p->target_date && $p->target_date < now()->toDateString() 
                && $p->projectStatus?->name !== 'Completed'
            )->count();
            
            $stalledDivision = $projects->filter(fn($p) => 
                $p->start_date && $p->start_date < now()->toDateString() 
                && $p->getCompletionRate() == 0
            )->count();
            
            $divisionStats = [
                'total'       => $projects->count(),
                'avg_completion' => $projects->count()
                    ? (int) round($projects->avg(fn($p) => $p->getCompletionRate()))
                    : 0,
                'by_status'   => $projects->groupBy('projectStatus.name')
                    ->map(fn($g) => ['count' => $g->count(), 'color' => $g->first()->projectStatus?->color ?? '#6B7280'])
                    ->sortByDesc('count'),
                'personnel_count' => \App\Models\User::where('division_id', $user->division_id)->count(),
                'overdue'     => $overdueDivision,
                'stalled'     => $stalledDivision,
            ];

            // Get all personnel under the Division Chief's division with workload ranking
            $personnel = \App\Models\User::with(['title', 'section', 'division'])
                ->where('division_id', $user->division_id)
                ->get()
                ->map(function ($person) {
                    $totalProjects = \App\Models\Project::whereHas('members', function ($query) use ($person) {
                        $query->where('user_id', $person->id);
                    })->where('name', '!=', 'Personal Tasks')->count();

                    return [
                        'id' => $person->id,
                        'name' => $person->first_name . ' ' . $person->last_name,
                        'total_projects' => $totalProjects,
                        'section' => $person->section ? $person->section->name : 'No Section',
                        'title' => $person->title ? $person->title->name : 'No Title'
                    ];
                })
                ->sortByDesc('total_projects');
            
            $topWorkload = $personnel->take(5);
            
            $divisionStats['top_workload'] = $topWorkload;

            // Get sections under the Division Chief's division
            $divisionSections = \App\Models\Section::where('division_id', $user->division_id)
                ->active()
                ->withCount(['users'])
                ->orderBy('name')
                ->get();
        }

        // Build per-division health data for Command Group
        $divisionHealth = collect();
        $orgOverdue = 0;
        $orgStatusTotals = [];

        // Section Chief: section-scoped stats
        $sectionStats = [];
        $sectionPersonnel = collect();
        $isSectionChief = $user->hasRole('project.view-section')
            && !$user->hasRole('project.view-division')
            && !$isCommand;

        if ($isSectionChief && $user->section_id) {
            $sectionProjects = \App\Models\Project::with(['projectCategory', 'projectType', 'projectStatus', 'members.user'])
                ->whereHas('members', function ($q) use ($user) {
                    $q->where('role', 'manager')
                        ->whereHas('user', function ($uq) use ($user) {
                            $uq->where('section_id', $user->section_id);
                        });
                })
                ->where('name', '!=', 'Personal Tasks')
                ->distinct()
                ->get();

            $secOverdue = $sectionProjects->filter(fn($p) =>
                $p->target_date && $p->target_date < now()->toDateString()
                && $p->projectStatus?->name !== 'Completed'
            )->count();

            $secStalled = $sectionProjects->filter(fn($p) =>
                $p->start_date && $p->start_date < now()->toDateString()
                && $p->getCompletionRate() == 0
            )->count();

            $sectionPersonnel = \App\Models\User::with(['title'])
                ->where('section_id', $user->section_id)
                ->get()
                ->map(function ($person) {
                    $totalProjects = \App\Models\Project::whereHas('members', function ($q) use ($person) {
                        $q->where('user_id', $person->id);
                    })->where('name', '!=', 'Personal Tasks')->count();
                    return [
                        'id'             => $person->id,
                        'name'           => $person->first_name . ' ' . $person->last_name,
                        'total_projects' => $totalProjects,
                        'title'          => $person->title ? $person->title->name : 'No Title',
                    ];
                })
                ->sortByDesc('total_projects');

            $sectionStats = [
                'total'            => $sectionProjects->count(),
                'avg_completion'   => $sectionProjects->count()
                    ? (int) round($sectionProjects->avg(fn($p) => $p->getCompletionRate()))
                    : 0,
                'by_status'        => $sectionProjects->groupBy('projectStatus.name')
                    ->map(fn($g) => ['count' => $g->count(), 'color' => $g->first()->projectStatus?->color ?? '#6B7280'])
                    ->sortByDesc('count'),
                'personnel_count'  => \App\Models\User::where('section_id', $user->section_id)->count(),
                'overdue'          => $secOverdue,
                'stalled'          => $secStalled,
                'top_workload'     => $sectionPersonnel->take(5),
            ];
        }
        
        if ($isCommand) {
            $divisionChiefNames = \App\Models\User::with(['title'])
                ->whereNotNull('division_id')
                ->where('is_active', true)
                ->whereHas('title', function ($query) {
                    $query->where('name', 'Division Chief');
                })
                ->get()
                ->sortBy(fn($u) => strtolower(trim(($u->first_name ?? '') . ' ' . ($u->last_name ?? ''))))
                ->groupBy('division_id')
                ->map(function ($usersInDivision) {
                    $chief = $usersInDivision->first();
                    return trim(($chief->first_name ?? '') . ' ' . ($chief->last_name ?? '')) ?: ($chief->name ?? 'Unassigned');
                });

            foreach ($allDivisions as $division) {
                $divProjects = \App\Models\Project::with(['projectStatus'])
                    ->whereHas('members', function ($q) use ($division) {
                        $q->where('role', 'manager')
                            ->whereHas('user', function ($uq) use ($division) {
                                $uq->where('division_id', $division->id);
                            });
                    })
                    ->where('name', '!=', 'Personal Tasks')
                    ->get();

                $total = $divProjects->count();
                $avgCompletion = $total
                    ? (int) round($divProjects->avg(fn($p) => $p->getCompletionRate()))
                    : 0;
                $byStatus = $divProjects->groupBy('projectStatus.name')
                    ->map(fn($g) => ['count' => $g->count(), 'color' => $g->first()->projectStatus?->color ?? '#6B7280']);
                
                // Count overdue projects in this division
                $overdue = $divProjects->filter(fn($p) => 
                    $p->target_date && $p->target_date < now()->toDateString() 
                    && $p->projectStatus?->name !== 'Completed'
                )->count();
                $orgOverdue += $overdue;
                
                // Accumulate status totals
                foreach ($byStatus as $statusName => $info) {
                    if (!isset($orgStatusTotals[$statusName])) {
                        $orgStatusTotals[$statusName] = ['count' => 0, 'color' => $info['color']];
                    }
                    $orgStatusTotals[$statusName]['count'] += $info['count'];
                }

                $divisionHealth->put($division->id, [
                    'name'           => $division->name,
                    'division_chief' => $divisionChiefNames->get($division->id, 'Unassigned'),
                    'total'          => $total,
                    'avg_completion' => $avgCompletion,
                    'by_status'      => $byStatus,
                    'personnel_count'=> \App\Models\User::where('division_id', $division->id)->count(),
                    'overdue'        => $overdue,
                ]);
            }
        }

        return view('dashboard.dashboard', compact(
            'user',
            'ownedProjects',
            'memberProjects',
            'adminProjects',
            'projects',
            'personnel',
            'divisionSections',
            'divisionStats',
            'isCommand',
            'allDivisions',
            'divisionProjectCounts',
            'divisionSectionChiefCounts',
            'divisionHealth',
            'orgOverdue',
            'orgStatusTotals',
            'isSectionChief',
            'sectionStats',
            'sectionPersonnel'
        ));
    }

    public function getUserProjects($userId)
    {
        $user = \App\Models\User::findOrFail($userId);
        $currentUser = auth()->user();

        // Check if current user is Division Chief and the requested user is in their division
        if ($currentUser->title && $currentUser->title->name === 'Division Chief') {
            if ($user->division_id !== $currentUser->division_id) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
        } else {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Get all projects where the user is a member (Owner, Admin, or Member)
        $projects = \App\Models\Project::with(['todos', 'members.user', 'members.designation'])
            ->whereHas('members', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->where('name', '!=', 'Personal Tasks')
            ->get()
            ->map(function ($project) use ($user) {
                // Get the user's designation for this specific project
                $userMember = $project->members->where('user_id', $user->id)->first();
                $designation = $userMember && $userMember->designations->isNotEmpty()
                    ? $userMember->designations->pluck('name')->join(', ')
                    : 'No Designation';

                return [
                    'id' => $project->id,
                    'name' => $project->name,
                    'description' => $project->description,
                    'project_owner' => $project->project_owner,
                    'user_designation' => $designation,
                    'completion_rate' => $project->getCompletionRate(),
                    'todos' => $project->todos->map(function ($todo) {
                        return [
                            'id' => $todo->id,
                            'title' => $todo->title,
                            'status' => $todo->status,
                            'completion_rate' => $todo->completion_rate
                        ];
                    })
                ];
            });

        return response()->json([
            'success' => true,
            'projects' => $projects
        ]);
    }
}
