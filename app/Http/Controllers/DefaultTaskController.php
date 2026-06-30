<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DefaultTask;
use App\Models\DefaultSubtask;
use App\Models\Setting;

class DefaultTaskController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a list of default tasks
     */
    public function index()
    {
        $tasks = DefaultTask::orderBy('order')->get();
        return view('default-tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new default task
     */
    public function create()
    {
        $task = new DefaultTask();
        return view('default-tasks.create', compact('task'));
    }

    /**
     * Store a newly created default task
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:default_tasks',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'task_weight' => 'nullable|numeric|min:0|max:100',
            'subtasks' => 'array',
            'subtasks.*.title' => 'required|string|max:255',
            'subtasks.*.task_weight' => 'nullable|numeric|min:0|max:100',
        ]);

        // Get the next order value
        $nextOrder = DefaultTask::max('order') + 1;

        $task = DefaultTask::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
            'task_weight' => $validated['task_weight'] ?? 10,
            'order' => $nextOrder,
        ]);

        // Create subtasks
        if (isset($validated['subtasks'])) {
            foreach ($validated['subtasks'] as $index => $subtaskData) {
                if (!empty($subtaskData['title'])) {
                    DefaultSubtask::create([
                        'default_task_id' => $task->id,
                        'title' => $subtaskData['title'],
                        'task_weight' => $subtaskData['task_weight'] ?? 5,
                        'order' => $index,
                    ]);
                }
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Default task created successfully!'
            ]);
        }

        return redirect()->route('default-tasks.index')->with('success', 'Default task created successfully!');
    }

    /**
     * Show the form for editing a default task
     */
    public function edit(DefaultTask $task)
    {
        $task->load('subtasks');
        return view('default-tasks.edit', compact('task'));
    }

    /**
     * Update the specified default task
     */
    public function update(Request $request, DefaultTask $task)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'task_weight' => 'nullable|numeric|min:0|max:100',
            'subtasks' => 'array',
            'subtasks.*.id' => 'nullable|exists:default_subtasks,id',
            'subtasks.*.title' => 'required|string|max:255',
            'subtasks.*.task_weight' => 'nullable|numeric|min:0|max:100',
        ]);

        $task->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'is_active' => $validated['is_active'] ?? false,
            'task_weight' => $validated['task_weight'] ?? 10,
        ]);

        // Update subtasks
        if (isset($validated['subtasks'])) {
            foreach ($validated['subtasks'] as $index => $subtaskData) {
                if ($subtaskData['id']) {
                    // Update existing
                    DefaultSubtask::find($subtaskData['id'])->update([
                        'title' => $subtaskData['title'],
                        'task_weight' => $subtaskData['task_weight'] ?? 5,
                        'order' => $index,
                    ]);
                } else {
                    // Create new
                    if (!empty($subtaskData['title'])) {
                        DefaultSubtask::create([
                            'default_task_id' => $task->id,
                            'title' => $subtaskData['title'],
                            'task_weight' => $subtaskData['task_weight'] ?? 5,
                            'order' => $index,
                        ]);
                    }
                }
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Default task updated successfully!'
            ]);
        }

        return redirect()->route('default-tasks.index')
            ->with('success', 'Default task updated successfully!');
    }

    /**
     * Delete a subtask
     */
    public function destroy(Request $request, DefaultTask $task)
    {
        $task->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Default task deleted successfully!'
            ]);
        }

        return redirect()->route('default-tasks.index')->with('success', 'Default task deleted successfully!');
    }

    /**
     * Delete multiple default tasks
     */
    public function bulkDelete(Request $request)
    {
        $taskIds = $request->input('task_ids', []);
        
        if (empty($taskIds)) {
            return redirect()->route('default-tasks.index')->with('error', 'No tasks selected for deletion.');
        }
        
        // Delete all selected tasks (cascading delete will remove subtasks too)
        DefaultTask::whereIn('id', $taskIds)->delete();
        
        return redirect()->route('default-tasks.index')->with('success', count($taskIds) . ' task(s) deleted successfully!');
    }

    /**
     * Delete a subtask
     */
    public function deleteSubtask(Request $request, DefaultSubtask $subtask)
    {
        $subtask->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Subtask deleted successfully!'
            ]);
        }

        return back()->with('success', 'Subtask deleted successfully!');
    }

    /**
     * Restore original default tasks
     */
    public function restoreOriginals(Request $request)
    {
        try {
            // Define the original default tasks
            $originalTasks = [
                [
                    'title' => 'SYSTEMS INVESTIGATION',
                    'description' => 'Conduct initial systems investigation and analysis',
                    'subtasks' => [
                        'Data Gathering / Identification of Input and Output Requirements',
                        'Interview Stakeholders'
                    ]
                ],
                [
                    'title' => 'SYSTEMS ANALYSIS AND DESIGN',
                    'description' => 'Perform detailed systems analysis and design',
                    'subtasks' => [
                        'Analysis of Input and Output Requirements',
                        'Prepares existing process flow/proposed system process flow',
                        'Creation of database',
                        'Prepares File Structure and Data Dictionary',
                        'Prepares Entity Relationship and Conceptual Data Model',
                        'Prepares Concept of Operation'
                    ]
                ],
                [
                    'title' => 'PROGRAM DEVELOPMENT',
                    'description' => 'Develop the software programs and applications',
                    'subtasks' => [
                        'User Interface Design',
                        'User Login',
                        'Dashboard',
                        'Data Entry',
                        'Report Generation',
                        'User Maintenance',
                        'System Maintenance',
                        'Integration'
                    ]
                ],
                [
                    'title' => 'System Implementation',
                    'description' => 'Implement the system in production environment',
                    'subtasks' => [
                        'Pre Implementation',
                        'System Presentation',
                        'System Testing/Simulation',
                        'System Modification',
                        'Implementation',
                        'User Acceptance Testing',
                        'User Training',
                        'User Acceptance',
                        'Post Implementation',
                        'System Monitoring and Evaluation'
                    ]
                ],
                [
                    'title' => 'System Documentation',
                    'description' => 'Create comprehensive system documentation',
                    'subtasks' => [
                        'Documentation',
                        'User Manual',
                        'Project Fact Sheet'
                    ]
                ]
            ];

            // Delete existing default tasks and their subtasks
            DefaultSubtask::whereIn('default_task_id', DefaultTask::pluck('id'))->delete();
            DefaultTask::query()->delete();

            // Create original tasks
            foreach ($originalTasks as $order => $taskData) {
                $task = DefaultTask::create([
                    'title' => $taskData['title'],
                    'description' => $taskData['description'],
                    'is_active' => true,
                    'task_weight' => 20,
                    'order' => $order + 1,
                ]);

                // Create subtasks
                foreach ($taskData['subtasks'] as $subtaskIndex => $subtaskTitle) {
                    DefaultSubtask::create([
                        'default_task_id' => $task->id,
                        'title' => $subtaskTitle,
                        'task_weight' => 10,
                        'order' => $subtaskIndex,
                    ]);
                }
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Original default tasks have been restored successfully!'
                ]);
            }

            return redirect()->route('default-tasks.index')->with('success', 'Original default tasks have been restored successfully!');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error restoring tasks: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->route('default-tasks.index')->with('error', 'Error restoring tasks: ' . $e->getMessage());
        }
    }
}

