<?php

namespace App\Http\Controllers;

use App\Models\Section;
use App\Models\Division;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SectionController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->isSuperAdmin()) {
                abort(403, 'Unauthorized access. Only SuperAdmin can manage sections.');
            }
            return $next($request);
        });
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'division_id' => 'required|exists:divisions,id',
                'is_active' => 'boolean'
            ]);

            $section = Section::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Section created successfully!',
                'section' => $section->load('division')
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
                'message' => 'Failed to create section. Please try again.'
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Section $section)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'division_id' => 'required|exists:divisions,id',
                'is_active' => 'boolean'
            ]);

            $section->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Section updated successfully!',
                'section' => $section->load('division')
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
                'message' => 'Failed to update section. Please try again.'
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Section $section)
    {
        try {
            // Check if section has users
            if ($section->users()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete section. It has assigned users. Please reassign users first.'
                ], 422);
            }

            $section->delete();

            return response()->json([
                'success' => true,
                'message' => 'Section deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete section. Please try again.'
            ], 500);
        }
    }

    /**
     * Get sections by division
     */
    public function getByDivision(Division $division)
    {
        try {
            $sections = $division->sections()->active()->orderBy('name')->get();
            
            return response()->json([
                'success' => true,
                'sections' => $sections
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch sections.'
            ], 500);
        }
    }
}
