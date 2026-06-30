<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\ProjectStatus;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add the "Discontinued" status
        ProjectStatus::create([
            'name' => 'Discontinued',
            'color' => '#EF4444', // Red color
            'description' => 'Project has been discontinued or cancelled',
            'is_active' => true,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove the "Discontinued" status, but only if no projects are using it
        $status = ProjectStatus::where('name', 'Discontinued')->first();
        if ($status) {
            // Update projects using this status to a different status (e.g., "Pending")
            $pendingStatus = ProjectStatus::where('name', 'Pending')->first();
            if ($pendingStatus) {
                \DB::table('projects')->where('project_status_id', $status->id)
                    ->update(['project_status_id' => $pendingStatus->id]);
            }
            // Now we can safely delete
            $status->delete();
        }
    }
};
