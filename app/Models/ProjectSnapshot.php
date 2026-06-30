<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectSnapshot extends Model
{
    use HasFactory;

    protected $table = 'project_snapshots';

    protected $fillable = [
        'project_id',
        'created_by',
        'week_ending',
        'overall_completion',
        'total_todos',
        'completed_todos',
        'in_progress_todos',
        'pending_todos',
        'snapshot_data',
        'notes'
    ];

    protected $casts = [
    'week_ending' => 'date',
    'overall_completion' => 'float',
    'snapshot_data' => 'array',
    'created_at' => 'datetime',
    'updated_at' => 'datetime'
];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function createdByUser()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}