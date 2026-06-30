<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TodoStatusHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'todo_id',
        'old_status',
        'new_status',
        'changed_by',
        'changed_at',
        'reason',
    ];

    protected $casts = [
        'changed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function todo(): BelongsTo
    {
        return $this->belongsTo(Todo::class);
    }

    public function changedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    /**
     * Get the status of a todo at a specific point in time
     * 
     * @param int $todoId
     * @param \Carbon\Carbon|\DateTime|string $atDate
     * @return string|null
     */
    public static function getStatusAtDate(int $todoId, $atDate): ?string
    {
        $atDate = $atDate instanceof \Carbon\Carbon 
            ? $atDate->endOfDay() 
            : \Carbon\Carbon::parse($atDate)->endOfDay();

        $history = self::where('todo_id', $todoId)
            ->where('changed_at', '<=', $atDate)
            ->orderBy('changed_at', 'desc')
            ->first();

        return $history ? $history->new_status : null;
    }

    /**
     * Get all status changes for a todo within a date range
     * 
     * @param int $todoId
     * @param string $startDate
     * @param string $endDate
     * @return \Illuminate\Support\Collection
     */
    public static function getChangesBetweenDates(int $todoId, string $startDate, string $endDate)
    {
        return self::where('todo_id', $todoId)
            ->whereBetween('changed_at', [$startDate, $endDate])
            ->orderBy('changed_at', 'asc')
            ->get();
    }

    /**
     * Record a status change for a todo
     * 
     * @param Todo $todo
     * @param string $oldStatus
     * @param string $newStatus
     * @param int $userId
     * @param string|null $reason
     * @return TodoStatusHistory
     */
    public static function recordChange(Todo $todo, ?string $oldStatus, string $newStatus, int $userId, ?string $reason = null): ?self
    {
        // Don't record if status hasn't actually changed
        if ($oldStatus === $newStatus) {
            return null;
        }

        return self::create([
            'todo_id' => $todo->id,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'changed_by' => $userId,
            'changed_at' => now(),
            'reason' => $reason,
        ]);
    }
}