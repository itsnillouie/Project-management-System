<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ojt extends Model
{
    protected $table = 'ojts';
    protected $fillable = [
        'name',
        'school',
        'email_address',
        'contact_no',
        'is_active',
        'start_date',
        'end_date'
        
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the tasks for the category.
     */
    // public function projectMembers(): HasMany
    // {
    //     return $this->hasMany(ProjectMember::class, 'designation_id');
    // }
    // public function tasks(): HasMany
    // {
    //     return $this->hasMany(Task::class);
    // }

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
