<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DefaultSubtask extends Model
{
    protected $fillable = ['default_task_id', 'title', 'description', 'order', 'task_weight'];

    public function defaultTask()
    {
        return $this->belongsTo(DefaultTask::class);
    }
}
