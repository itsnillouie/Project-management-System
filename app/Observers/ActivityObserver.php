<?php

namespace App\Observers;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ActivityObserver
{
    /**
     * Strip fields that should never appear in audit logs (hidden + model-specific $logHidden).
     */
    private function sanitize(Model $model, array $attributes): array
    {
        $exclude = array_merge(
            $model->getHidden(),
            property_exists($model, 'logHidden') ? $model->logHidden : []
        );

        return array_diff_key($attributes, array_flip($exclude));
    }

    /**
     * Format model attributes into human-readable log values.
     */
    private function formatAttributes(Model $model, array $attributes): array
    {
        $sanitized = $this->sanitize($model, $attributes);

        foreach ($sanitized as $field => $value) {
            $sanitized[$field] = $this->resolveValue((string) $field, $value);
        }

        return $sanitized;
    }

    /**
     * Resolve a foreign-key value to a human-readable label.
     *
     * For fields ending in _id  (e.g. title_id, division_id) we derive the
     * model class name, look up the record and return its name/title/label.
     * Fields like user_id / assigned_to / created_by are mapped to full names.
     * Falls back to the raw value when resolution is not possible.
     */
    private function resolveValue(string $field, mixed $value): mixed
    {
        if ($value === null) {
            return null;
        }

        // Special handling for person references (user/member IDs and actor fields)
        $isPersonField =
            in_array($field, ['assigned_to', 'created_by', 'updated_by', 'deleted_by', 'approved_by', 'rejected_by'], true)
            || str_ends_with($field, '_user_id')
            || str_ends_with($field, '_member_id')
            || $field === 'user_id'
            || $field === 'member_id';

        if ($isPersonField) {
            try {
                $user = \App\Models\User::find($value);
                if ($user) {
                    $fullName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
                    return $fullName !== '' ? $fullName : ($user->name ?? $value);
                }
            } catch (\Throwable) {}
            return $value;
        }

        // Generic _id suffix resolution
        if (str_ends_with($field, '_id')) {
            $modelName = Str::studly(Str::beforeLast($field, '_id'));
            $modelClass = "App\\Models\\{$modelName}";

            if (class_exists($modelClass)) {
                try {
                    $record = $modelClass::find($value);
                    if ($record) {
                        return $record->name ?? $record->title ?? $record->label ?? $value;
                    }
                } catch (\Throwable) {}
            }
        }

        return $value;
    }

    /**
     * Handle model created event.
     */
    public function created(Model $model): void
    {
        ActivityLog::log('create', $model, $this->formatAttributes($model, $model->getAttributes()));
    }

    /**
     * Handle model updated event.
     */
    public function updated(Model $model): void
    {
        $changes = $model->getChanges();
        unset($changes['updated_at']);

        if (empty($changes)) {
            return;
        }

        $hidden = array_merge(
            $model->getHidden(),
            property_exists($model, 'logHidden') ? $model->logHidden : []
        );

        $originalValues = $model->getOriginal();
        $changeLog = [];

        foreach ($changes as $key => $newValue) {
            if (in_array($key, $hidden)) {
                continue;
            }
            $changeLog[$key] = [
                'old' => $this->resolveValue($key, $originalValues[$key] ?? null),
                'new' => $this->resolveValue($key, $newValue),
            ];
        }

        if (!empty($changeLog)) {
            ActivityLog::log('update', $model, $changeLog);
        }
    }

    /**
     * Handle model deleted event.
     */
    public function deleted(Model $model): void
    {
        ActivityLog::log('delete', $model, $this->formatAttributes($model, $model->getAttributes()));
    }
}
