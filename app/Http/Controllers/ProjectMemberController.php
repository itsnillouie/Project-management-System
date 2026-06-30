<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectMember;
use App\Models\ProjectDesignation;
use App\Models\User;
use App\Services\ProjectApprovalNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectMemberController extends Controller
{
    /**
     * Display the project members management page.
     */
    public function index(Project $project)
    {
        // Ensure the user can manage this project
        if (!$project->canManage(Auth::id())) {
            abort(403);
        }

        $members = $project->members()->with(['user', 'designations'])->get();
        $availableUsers = User::whereNotIn('id', $members->pluck('user_id'))
            ->where('id', '!=', Auth::id())
            ->orderBy('name')
            ->get();
        $designations = ProjectDesignation::active()->orderBy('name')->get();

        return view('project-members.index', compact('project', 'members', 'availableUsers', 'designations'));
    }

    /**
     * Add a new member to the project.
     */
    public function store(Request $request, Project $project)
    {
        // Ensure the user can manage this project
        if (!$project->canManage(Auth::id())) {
            abort(403);
        }

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'role' => 'required|in:manager,lead,member,admin',
            'designation_ids' => 'nullable|array',
            'designation_ids.*' => 'exists:project_designations,id',
        ]);

        // Normalize old naming (admin -> lead) to support existing form labels
        if (isset($validated['role']) && $validated['role'] === 'admin') {
            $validated['role'] = 'lead';
        }

        // Check if user is already a member
        if ($project->isMember($validated['user_id'])) {
            return back()->withErrors(['user_id' => 'User is already a member of this project.']);
        }

        // Create the project member
        $projectMember = ProjectMember::create([
            'project_id' => $project->id,
            'user_id' => $validated['user_id'],
            'role' => $validated['role'],
            'joined_at' => now(),
        ]);

        // Sync designations
        $projectMember->designations()->sync($validated['designation_ids'] ?? []);

        app(ProjectApprovalNotificationService::class)
            ->notifyProjectAssignments($project, Auth::user(), [$validated['user_id']]);

        return back()->with('success', 'Member added successfully!');
    }

    /**
     * Update a member's role and designation.
     */
    public function update(Request $request, Project $project, ProjectMember $member)
    {
        // Ensure the user can manage this project
        if (!$project->canManage(Auth::id())) {
            abort(403);
        }

        // Ensure the member belongs to this project
        if ($member->project_id !== $project->id) {
            abort(404);
        }

        // Set up validation rules based on member role
        $rules = [
            'designation_ids' => 'nullable|array',
            'designation_ids.*' => 'exists:project_designations,id',
        ];

        // If the member is NOT an owner, then the role can be updated and is required
        if (!$member->isOwner()) {
            $rules['role'] = 'required|in:manager,lead,member,admin';
        }

        $validated = $request->validate($rules);

        // Normalize old naming (admin -> lead) for compatible payloads
        if (isset($validated['role']) && $validated['role'] === 'admin') {
            $validated['role'] = 'lead';
        }

        // Prevent changing owner role, but allow updating designation
        if ($member->isOwner()) {
            // Only allow updating designations for owners, not role
            $member->designations()->sync($validated['designation_ids'] ?? []);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Project designation updated successfully!'
                ]);
            }
            return back()->with('success', 'Project designation updated successfully!');
        }

        // For non-owners, allow updating both role and designations
        if (isset($validated['role'])) {
            $member->update(['role' => $validated['role']]);
        }
        $member->designations()->sync($validated['designation_ids'] ?? []);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Member updated successfully!'
            ]);
        }
        return back()->with('success', 'Member updated successfully!');
    }

    /**
     * Remove a member from the project.
     */
    public function destroy(Project $project, ProjectMember $member)
    {
        // Ensure the user can manage this project
        if (!$project->canManage(Auth::id())) {
            abort(403);
        }

        // Ensure the member belongs to this project
        if ($member->project_id !== $project->id) {
            abort(404);
        }

        // Prevent removing manager
        if ($member->isManager()) {
            return back()->withErrors(['member' => 'Cannot remove project manager.']);
        }

            // Prevent removing yourself if you're the only lead
        if ($member->user_id === Auth::id() && $project->members()->byRole('lead')->count() === 1) {
            return back()->withErrors(['member' => 'Cannot remove yourself as the only lead.']);
        }

        // Actually delete the member record instead of just marking as inactive
        $member->delete();

        return back()->with('success', 'Member removed successfully!');
    }

    /**
     * Leave the project (for members).
     */
    public function leave(Project $project)
    {
        $member = $project->members()->where('user_id', Auth::id())->first();

        if (!$member) {
            abort(404);
        }

        // Prevent manager from leaving
        if ($member->isManager()) {
            return back()->withErrors(['member' => 'Project manager cannot leave the project.']);
        }

        // Actually delete the member record instead of just marking as inactive
        $member->delete();

        return redirect()->route('projects.index')->with('success', 'You have left the project successfully!');
    }

    /**
     * Get project members for dropdown.
     */
    public function getProjectMembers(Project $project)
    {
        // Ensure the user can view this project
        if (!$project->canView(Auth::id())) {
            abort(403);
        }

        $members = $project->members()->with(['user'])->get();
        
        return response()->json($members);
    }
}
