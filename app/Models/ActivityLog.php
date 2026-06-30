<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    protected $fillable = [
        'user_id',
        'username',
        'model_type',
        'model_id',
        'action',
        'changes',
        'description',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'changes' => 'json',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user associated with this activity log.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Log an activity. Never throws — a failed audit must not break the triggering operation.
     */
    public static function log($action, $model, $changes = null): void
    {
        try {
            $user = auth()->user();
            $displayName = trim(implode(' ', array_filter([
                $user?->first_name,
                $user?->last_name,
            ])));
            $username = $displayName !== '' ? $displayName : ($user?->name ?? 'System');
            $modelName = class_basename(get_class($model));
            $verb = match ($action) {
                'create' => 'created',
                'update' => 'updated',
                'delete' => 'deleted',
                default  => $action . 'd',
            };

            self::create([
                'user_id'    => $user?->id,
                'username'   => $username,
                'model_type' => get_class($model),
                'model_id'   => $model->id,
                'action'     => $action,
                'changes'    => $changes,
                'description' => "{$username} {$verb} {$modelName} #{$model->id}",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (\Throwable $e) {
            logger()->error('ActivityLog write failed: ' . $e->getMessage());
        }
    }
}
