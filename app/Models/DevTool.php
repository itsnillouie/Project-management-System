<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DevTool extends Model
{
    protected $fillable = [
        'name',
        'description',
        'color',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the tasks for the category.
     */
    public function projectMembers(): HasMany
    {
        return $this->hasMany(ProjectMember::class, 'designation_id');
    }
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    /**
     * Scope a query to only include active categories.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get the category color with fallback.
     */
    public function getColorAttribute($value): string
    {
        return $value ?: '#3B82F6';
    }
}
