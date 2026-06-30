<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ProjectMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'user_id',
        'role',
        'joined_at',
    ];

    protected $casts = [
        'joined_at' => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function designations(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(ProjectDesignation::class, 'project_member_designations', 'project_member_id', 'project_designation_id')->withTimestamps();
    }



    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    public function isLead(): bool
    {
        return $this->role === 'lead' || $this->role === 'manager';
    }

    public function isMember(): bool
    {
        return $this->role === 'member' || $this->role === 'lead' || $this->role === 'manager';
    }

    public function isOwner(): bool
    {
        // Adjust this according to how you track owners
        // For example, if you have a 'role' column:
        return $this->role === 'owner';
    }
    
}
