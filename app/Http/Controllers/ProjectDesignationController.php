<?php

namespace App\Http\Controllers;

use App\Models\ProjectDesignation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ProjectDesignationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of project designations.
     */
    public function index()
    {
        $designations = ProjectDesignation::orderBy('name')->get();
        $totalDesignations = ProjectDesignation::count();
    $activeDesignations = ProjectDesignation::where('is_active', 1)->count();
    $inactiveDesignations = ProjectDesignation::where('is_active', 0)->count();
        return view('project-designations.index', compact(
        'designations',
        'totalDesignations',
        'activeDesignations',
        'inactiveDesignations'
        ));
    }
    public function toggle(ProjectDesignation $projectDesignation)
{
    $projectDesignation->is_active = !$projectDesignation->is_active;
    $projectDesignation->save();

    return response()->json([
        'success' => true,
        'message' => $projectDesignation->is_active
            ? 'Designation activated successfully!'
            : 'Designation deactivated successfully!',
        'is_active' => $projectDesignation->is_active,
    ]);
}

    /**
     * Show the form for creating a new designation.
     */
    public function create()
    {
        return view('project-designations.create');
    }
    
    /**
     * Store a newly created designation.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:project_designations,name',
            'description' => 'nullable|string|max:1000',
        ]);

        $designation = ProjectDesignation::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Project designation created successfully!',
                'designation' => $designation
            ]);
        }

        return redirect()->route('project-designations.index')
            ->with('success', 'Project designation created successfully!');
    }

    /**
     * Show the form for editing the specified designation.
     */
    public function edit(ProjectDesignation $projectDesignation)
    {
        return view('project-designations.edit', compact('projectDesignation'));
    }

    /**
     * Update the specified designation.
     */
    public function update(Request $request, ProjectDesignation $projectDesignation)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:project_designations,name,' . $projectDesignation->id,
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ]);

        $projectDesignation->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Project designation updated successfully!',
                'designation' => $projectDesignation
            ]);
        }

        return redirect()->route('project-designations.index')
            ->with('success', 'Project designation updated successfully!');
    }

    /**
     * Remove the specified designation.
     */
    public function destroy(Request $request, ProjectDesignation $projectDesignation)
    {
        // Check if designation is being used by any project members
        if ($projectDesignation->projectMembers()->count() > 0) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete designation that is currently assigned to project members.'
                ], 422);
            }
            return back()->withErrors(['designation' => 'Cannot delete designation that is currently assigned to project members.']);
        }

        $projectDesignation->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Project designation deleted successfully!'
            ]);
        }

        return redirect()->route('project-designations.index')
            ->with('success', 'Project designation deleted successfully!');
    }
            public function activate($id)
            {
                $designation = ProjectDesignation::findOrFail($id);
                $designation->is_active = 1;
                $designation->save();

                return response()->json(['success' => true]);
            }

            public function inactivate($id)
            {
                $designation = ProjectDesignation::findOrFail($id);
                $designation->is_active = 0;
                $designation->save();

                return response()->json(['success' => true]);
            }

}