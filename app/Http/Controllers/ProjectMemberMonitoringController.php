<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use App\Models\ProjectMember;
use App\Models\ProjectDesignation;
use Illuminate\Http\Request;

class ProjectMemberMonitoringController extends Controller
{
    public function index()
    {
        $currentUser = auth()->user();

        // Fetch all users with related data
        $allUsersQuery = User::with(['section', 'division']);
        if (!$currentUser->canViewAllSystemProjects()) {
            $allUsersQuery->where('division_id', $currentUser->division_id);
        }
        $allUsers = $allUsersQuery
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->orderBy('name')
            ->get();

        // Fetch all project members with related data
        $projectMembersQuery = ProjectMember::with([
            'user.section',
            'project.user',
            'designations:id,name'
        ]);

        if (!$currentUser->canViewAllSystemProjects()) {
            $projectMembersQuery->whereHas('project.user', function ($query) use ($currentUser) {
                $query->where('division_id', $currentUser->division_id);
            });
        }

        $projectMembers = $projectMembersQuery->get();

        // Fetch all users and projects for modal dropdowns
        $usersQuery = User::where('is_active', true);
        $projectsQuery = Project::query();

        if (!$currentUser->canViewAllSystemProjects()) {
            $usersQuery->where('division_id', $currentUser->division_id);
            $projectsQuery->whereHas('user', function ($query) use ($currentUser) {
                $query->where('division_id', $currentUser->division_id);
            });
        }

        $users = $usersQuery
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->orderBy('name')
            ->get();
        $projects = $projectsQuery->get();
        $designations = ProjectDesignation::active()->orderBy('name')->get(['id', 'name']);

        // Calculate statistics based on all users
        $totalMembers = $allUsers->count();
        $activeMembers = $allUsers->where('is_active', true)->count();
        $inactiveMembers = $allUsers->where('is_active', false)->count();
        $totalProjects = $projectMembers->pluck('project_id')->unique()->count();

        return view('dashboard.projectmembermonitoring', compact(
            'allUsers',
            'projectMembers',
            'users',
            'projects',
            'designations',
            'totalMembers',
            'activeMembers',
            'inactiveMembers',
            'totalProjects'
        ));
    }

    public function store(Request $request)
    {
        // Validate the input
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'project_id' => 'required|exists:projects,id',
            'role' => 'nullable|string|in:member,lead,manager',
        ]);

        // Check if the member already exists in the project
        $existingMember = ProjectMember::where('user_id', $validated['user_id'])
            ->where('project_id', $validated['project_id'])
            ->first();

        if ($existingMember) {
            return redirect()->route('project-member-monitoring.index')
                ->with('error', 'This member is already assigned to this project.');
        }

        // Create the project member
        ProjectMember::create([
            'user_id' => $validated['user_id'],
            'project_id' => $validated['project_id'],
            'role' => $validated['role'] ?? 'member',
            'joined_at' => now(),
        ]);

        return redirect()->route('project-member-monitoring.index')
            ->with('success', 'Project member added successfully!');
    }

    public function update(Request $request, ProjectMember $member)
    {
        // Validate the input
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'project_id' => 'required|exists:projects,id',
            'role' => 'nullable|string|in:member,lead,manager',
        ]);

        // Check if another member already has this user-project combination
        $existingMember = ProjectMember::where('user_id', $validated['user_id'])
            ->where('project_id', $validated['project_id'])
            ->where('id', '!=', $member->id)
            ->first();

        if ($existingMember) {
            return redirect()->route('project-member-monitoring.index')
                ->with('error', 'This member is already assigned to this project.');
        }

        // Update the project member
        $member->update([
            'user_id' => $validated['user_id'],
            'project_id' => $validated['project_id'],
            'role' => $validated['role'] ?? 'member',
        ]);

        return redirect()->route('project-member-monitoring.index')
            ->with('success', 'Project member updated successfully!');
    }

    public function destroy(ProjectMember $member)
    {
        // Get member name and project name before deletion for the message
        $memberName = $member->user->first_name . ' ' . $member->user->last_name;
        $projectName = $member->project->name;

        // Delete the project member
        $member->delete();

        return redirect()->route('project-member-monitoring.index')
            ->with('success', "$memberName has been removed from $projectName");
    }
}
