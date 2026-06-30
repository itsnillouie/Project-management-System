<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\User;

class Project extends Model
{
    use HasFactory;

        protected $fillable = [
        'name',
        'description',
        'start_date',
        'target_date',
        'project_owner',
        'priority',
        'assigned_to',
        'remarks',
        'user_id',
        'project_type_id',
        'project_category_id',
        'project_status_id',
        'approval_status',
        'reviewed_by',
        'reviewed_at',
        'rejection_reason',
        'color',
        'dev_tools',
    ];

    protected $casts = [
        'start_date' => 'date',
        'target_date' => 'date',
        'reviewed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function projectType(): BelongsTo
    {
        return $this->belongsTo(ProjectType::class);
    }

    public function projectCategory(): BelongsTo
    {
        return $this->belongsTo(ProjectCategory::class);
    }

    public function projectStatus(): BelongsTo
    {
        return $this->belongsTo(ProjectStatus::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function todos(): HasMany
    {
        return $this->hasMany(Todo::class);
    }

    public function members(): HasMany
    {
        return $this->hasMany(ProjectMember::class);
    }

    public function activeMembers(): HasMany
    {
        return $this->hasMany(ProjectMember::class);
    }

    public function scopeActive($query)
    {
        // The project statuses seeded in the database are "Ongoing", "Completed", and "On Hold".
        // The previous value "On Going" was a typo, causing active project dashboard counts to be zero.
        return $query->whereHas('projectStatus', function($q) {
            $q->where('name', 'Ongoing');
        });
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByMember($query, $userId)
    {
        return $query->whereHas('members', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        });
    }

    public function scopeOrderByPriority($query)
    {
        return $query
            ->orderByRaw("CASE priority WHEN 'high' THEN 1 WHEN 'medium' THEN 2 WHEN 'low' THEN 3 ELSE 4 END")
            ->orderBy('name');
    }

    public function isOwner($userId): bool
    {
        return $this->user_id === $userId;
    }

    public function isMember($userId): bool
    {
        return $this->members()->where('user_id', $userId)->exists();
    }

    public function isAdmin(int $userId): bool
{
    $member = $this->members()->where('user_id', $userId)->first();
    return $member && $member->role === 'admin'; // adjust 'role' if needed
}

    public function canManage($userId): bool
    {
        return $this->isOwner($userId) || $this->isAdmin($userId);
    }

    public function canView($userId): bool
    {
        $user = $userId instanceof User ? $userId : User::find($userId);

        if (!$user) {
            return false;
        }

        if ($user->canViewAllSystemProjects()) {
            return true;
        }

        $this->loadMissing('user');

        if ($this->isOwner($user->id) || $this->isMember($user->id)) {
            return true;
        }

        if ($user->canViewDivisionProjects()) {
            return $user->canAccessDivision($this->user?->division_id);
        }

        if ($user->canViewSectionProjects()) {
            return $this->members()
                ->where('role', 'manager')
                ->whereHas('user', function ($query) use ($user) {
                    $query->where('section_id', $user->getEffectiveSectionId());
                })
                ->exists();
        }

        return false;
    }

    public function isPendingApproval(): bool
    {
        return $this->approval_status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->approval_status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->approval_status === 'rejected';
    }

    public function canApprove($user): bool
    {
        $resolvedUser = $user instanceof User ? $user : User::find($user);

        if (!$resolvedUser) {
            return false;
        }

        return $resolvedUser->canApproveProject($this);
    }

    public function getCompletionRate(): float
    {
        $todos = $this->todos;
        if ($todos->count() === 0) {
            return 0;
        }
        
        // Calculate using the same weighted formula as in todos view
        $totalWeightedCompletion = 0;
        $totalWeight = 0;
        
        foreach($todos as $todo) {
            $completionRate = $todo->effective_completion_rate ?? 0;
            $weight = $todo->task_weight ?? 10;
            $totalWeightedCompletion += ($completionRate * $weight / 100);
            $totalWeight += $weight;
        }
        
        if ($totalWeight === 0) {
            return 0;
        }
        
        return round(($totalWeightedCompletion / $totalWeight) * 100, 2);
    }

    public function getCompletionRateColor(): string
    {
        $rate = $this->getCompletionRate();
        
        if ($rate >= 80) {
            return 'text-green-600';
        } elseif ($rate >= 50) {
            return 'text-yellow-600';
        } else {
            return 'text-red-600';
        }
    }
    // app/Models/Project.php

// Add this relationship method
public function snapshots()
{
    return $this->hasMany(ProjectSnapshot::class);
}
}