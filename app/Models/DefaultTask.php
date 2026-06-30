<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DefaultTask extends Model
{
    protected $fillable = ['title', 'description', 'order', 'is_active', 'is_auto_template', 'task_weight'];

    public function subtasks()
    {
        return $this->hasMany(DefaultSubtask::class)->orderBy('order');
    }
}
