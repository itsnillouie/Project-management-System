<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ojt;
use Carbon\Carbon;

class OJTManagementController extends Controller
{
    public function __construct() {
        $this->middleware('auth');
    }

    /**
     * Automatically deactivate OJTs whose end_date has passed
     */
    protected function deactivateExpiredOjts()
    {
        Ojt::where('is_active', true)
            ->where('end_date', '<', now()->toDateString())
            ->update(['is_active' => false]);
    }

    /*
    Display a list of OJT trainees
    */
    public function index(Request $request)
    {
        // Step 0: Deactivate expired OJTs
        $this->deactivateExpiredOjts();

        $perPage = $request->get('per_page', 10); 
        $ojts = Ojt::orderBy('name')->paginate($perPage);
        
        // Calculate statistics
        $totalOjts = Ojt::count();
        $ongoingOjts = Ojt::where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now()->toDateString())
            ->count();
        $completedOjts = Ojt::where(function($query) {
            $query->where('is_active', false)
                ->orWhere('end_date', '<', now()->toDateString());
        })->count();
        
        return view('ojt-management.index', compact('ojts', 'totalOjts', 'ongoingOjts', 'completedOjts'));
    }

    /*
    Store a newly created OJT trainee
    */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'school' => 'required|string|max:255',
            'email_address' => 'required|email|max:255',
            'contact_no' => 'required|string|max:255',
            'is_active' => 'boolean',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        // Automatically set is_active based on end_date
        $validated['is_active'] = $validated['end_date'] >= now()->toDateString();

        $ojt = Ojt::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'OJT trainee created successfully!',
                'ojt' => $ojt
            ]);
        }

        return redirect()->route('ojt-management.index')
            ->with('success', 'OJT trainee created successfully!');
    }

    /* Update the specified OJT trainee */
    public function update(Request $request, Ojt $ojt)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'school' => 'required|string|max:255',
            'email_address' => 'required|email|max:255',
            'contact_no' => 'required|string|max:255',
            'is_active' => 'boolean',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        // Automatically set is_active based on end_date
        $validated['is_active'] = $validated['end_date'] >= now()->toDateString();

        $ojt->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'OJT trainee updated successfully!',
                'ojt' => $ojt
            ]);
        }

        return redirect()->route('ojt-management.index')
            ->with('success', 'OJT trainee updated successfully!');
    }

    /* delete specified OJT trainee */
    public function destroy(Request $request, Ojt $ojt)
    {
        $ojt->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'OJT trainee deleted successfully!',
            ]);
        }

        return redirect()->route('ojt-management.index')
            ->with('success', 'OJT trainee deleted successfully!');
    }
}