<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Subtask extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'priority',
        'status',
        'start_date',
        'due_date',
        'completed_at',
        'progress_updated_at',
        'todo_id',
        'completion_rate',
        'task_weight',
        'remarks',
        'completion_image',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'due_date' => 'date',
        'completed_at' => 'datetime',
        'progress_updated_at' => 'datetime',
        'completion_rate' => 'decimal:2',
        'task_weight' => 'decimal:2',
    ];

    public function todo(): BelongsTo
    {
        return $this->belongsTo(Todo::class);
    }

    public function assignedUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'subtask_user')->withTimestamps();
    }

    public function createdByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    public function getPriorityColorAttribute()
    {
        return match($this->priority) {
            'high' => 'text-red-600 bg-red-100',
            'medium' => 'text-yellow-600 bg-yellow-100',
            'low' => 'text-green-600 bg-green-100',
            default => 'text-gray-600 bg-gray-100',
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'completed' => 'bg-green-100 text-green-800',
            'in_progress' => 'bg-blue-100 text-blue-800',
            'pending' => 'bg-yellow-100 text-yellow-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getStatusTextAttribute()
    {
        return match($this->status) {
            'completed' => 'Completed',
            'in_progress' => 'In Progress',
            'pending' => 'Pending',
            default => 'Unknown',
        };
    }

    /**
     * Check if completion rate can be updated based on status
     */
    public function canUpdateCompletionRate(): bool
    {
        return $this->status === 'in_progress';
    }

    /**
     * Get the effective completion rate based on status
     */
    public function getEffectiveCompletionRateAttribute(): float
    {
        if ($this->status === 'completed') {
            return 100.00;
        }
        
        if ($this->status === 'pending') {
            return 0.00;
        }
        
        return $this->completion_rate ?? 0.00;
    }
}
