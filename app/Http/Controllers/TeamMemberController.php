<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Title;
use App\Models\Division;
use App\Models\Section;
use Illuminate\Support\Facades\Auth;

class TeamMemberController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!Auth::user() || !Auth::user()->isSuperAdmin()) {
                abort(403, 'Unauthorized access. Super admin privileges required.');
            }
            return $next($request);
        });
    }

    /**
     * Assign user to division, section, title, and roles.
     */
    public function assignUser(Request $request)
    {
        try {
            $validated = $request->validate([
                'user_id' => 'required|exists:users,id',
                'division_id' => 'nullable|exists:divisions,id',
                'section_id' => 'nullable|exists:sections,id',
                'title_id' => 'nullable|exists:titles,id',
                'roles' => 'nullable|array',
                'roles.*' => 'string|exists:roles,slug',
            ]);

            $user = User::findOrFail($validated['user_id']);

            // ✅ Safe assignment (avoid undefined keys)
            $user->division_id = $validated['division_id'] ?? null;
            $user->section_id = $validated['section_id'] ?? null;
            $user->title_id = $validated['title_id'] ?? null;
            $user->save();

            // ✅ Role handling
            $explicitRoles = $user->roleSlugsWithTitleDefaults($validated['roles'] ?? []);
            $user->syncRolesBySlugs($explicitRoles);

            // ✅ Safe name fetching
            $divisionName = !empty($validated['division_id'])
                ? Division::find($validated['division_id'])?->name
                : 'No Division';

            $sectionName = !empty($validated['section_id'])
                ? Section::find($validated['section_id'])?->name
                : 'No Section';

            $titleName = !empty($validated['title_id'])
                ? Title::find($validated['title_id'])?->name
                : 'No Title';

            return response()->json([
                'success' => true,
                'message' => "User assigned to {$divisionName} - {$sectionName} with title {$titleName} successfully!",
                'user' => $user->load(['division', 'section', 'title', 'roles'])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to assign user: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get sections for a division.
     */
    public function getSections(Division $division)
    {
        $sections = $division->sections()->orderBy('name')->get();

        return response()->json([
            'success' => true,
            'sections' => $sections
        ]);
    }
}