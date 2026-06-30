<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class DivisionController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->isSuperAdmin()) {
                abort(403, 'Unauthorized access. Only SuperAdmin can manage divisions.');
            }
            return $next($request);
        });
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $divisions = Division::withCount(['users', 'sections'])->with('sections')->orderBy('name')->get();
        $users = User::with(['title', 'division', 'section'])->where('is_superadmin', false)->orderBy('name')->get();
        
        return view('divisions.index', compact('divisions', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:divisions,name',
                'description' => 'nullable|string',
                'is_active' => 'boolean'
            ]);

            $division = Division::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Division created successfully!',
                'division' => $division
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create division. Please try again.'
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Division $division)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:divisions,name,' . $division->id,
                'description' => 'nullable|string',
                'is_active' => 'boolean'
            ]);

            $division->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Division updated successfully!',
                'division' => $division
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update division. Please try again.'
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Division $division)
    {
        try {
            // Check if division has users
            if ($division->users()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete division. It has assigned users. Please reassign users first.'
                ], 422);
            }

            $division->delete();

            return response()->json([
                'success' => true,
                'message' => 'Division deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete division. Please try again.'
            ], 500);
        }
    }

    /**
     * Assign user to division
     */
    public function assignUser(Request $request)
    {
        try {
            $validated = $request->validate([
                'user_id' => 'required|exists:users,id',
                'division_id' => 'nullable|exists:divisions,id',
                'section_id' => 'nullable|exists:sections,id'
            ]);

            $user = User::findOrFail($validated['user_id']);
            $user->division_id = $validated['division_id'];
            $user->section_id = $validated['section_id'];
            $user->save();

            $divisionName = $validated['division_id'] ? Division::find($validated['division_id'])->name : 'No Division';
            $sectionName = $validated['section_id'] ? \App\Models\Section::find($validated['section_id'])->name : 'No Section';
            
            return response()->json([
                'success' => true,
                'message' => "User assigned to {$divisionName} - {$sectionName} successfully!",
                'user' => $user->load(['division', 'section'])
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to assign user to division. Please try again.'
            ], 500);
        }
    }

    public function toggle($id)
{
    try {
        $division = Division::findOrFail($id);

        $division->is_active = !$division->is_active;
        $division->save();

        return response()->json([
            'success' => true,
            'message' => 'Division status updated successfully!',
            'is_active' => $division->is_active
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to update division status'
        ], 500);
    }
}

}
