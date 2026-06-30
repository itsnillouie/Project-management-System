<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Title extends Model
{
    protected $fillable = [
        'name',
        'abbreviation',
        'description',
        'hierarchy_level',
        'is_active',
        'is_rank',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'hierarchy_level' => 'integer',
        'is_rank' => 'boolean',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrderedByHierarchy($query)
    {
        return $query->orderBy('hierarchy_level', 'asc');
    }

    public function scopeRanks($query)
    {
        return $query->where('is_rank', true);
    }

    public function scopeNonRanks($query)
    {
        return $query->where('is_rank', false);
    }
}
