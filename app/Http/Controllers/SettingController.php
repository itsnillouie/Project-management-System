<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    public function toggleAutoCreateTasks(Request $request)
    {
        $validated = $request->validate([
            'enabled' => 'required|boolean',
        ]);

        Setting::set('auto_create_default_tasks', $validated['enabled']);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $validated['enabled'] 
                    ? 'Default tasks auto-creation has been enabled!' 
                    : 'Default tasks auto-creation has been disabled!'
            ]);
        }

        return back()->with('success', 'Setting updated successfully!');
    }
}
