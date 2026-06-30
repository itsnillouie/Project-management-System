<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DevTool;

class DevToolsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of dev tools.
     */
    public function index()
    {
        $devTools = DevTool::orderBy('name')->get();
        return view('dev-tools.index', compact('devTools'));
    }

    /**
     * Show the form for creating a new development tool.
     */
    public function create()
    {
        return view('dev-tools.create');
    }

    /**
     * Store a newly created development tool.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:dev_tools,name',
            'description' => 'nullable|string|max:1000',
        ]);
        //updated 09/09/2025
        $devTool = DevTool::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Development tool created successfully!',
                'devTool' => $devTool
            ]);
        }

        return redirect()->route('dev-tools.index')
            ->with('success', 'Development tool created successfully!');
    }

    /**
     * Update the specified development tool.
     */
    public function update(Request $request, DevTool $devTool)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:dev_tools,name,' . $devTool->id,
            'description' => 'nullable|string|max:1000',
            //'is_active' => 'boolean',
        ]);

        $devTool->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Development tool updated successfully!',
                'devTool' => $devTool
            ]);
        }

        return redirect()->route('dev-tools.index')
            ->with('success', 'Development tool updated successfully!');
    }

    /**
     * Delete the specified development tool.
     */
    public function destroy(Request $request, DevTool $devTool)
    {
        $devTool->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Development tool deleted successfully!'
            ]);
        }

        return redirect()->route('dev-tools.index')
            ->with('success', 'Development tool deleted successfully!');
    }
}
