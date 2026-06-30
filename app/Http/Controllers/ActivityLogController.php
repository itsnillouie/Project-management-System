<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    /**
     * Display activity logs with filtering and pagination.
     */
    public function index(Request $request)
    {
        $perPageOptions = [10, 25, 50];
        $perPage = $request->integer('per_page', 25);

        if (!in_array($perPage, $perPageOptions, true)) {
            $perPage = 25;
        }

        $query = ActivityLog::query();

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('model_type')) {
            $query->where('model_type', $request->model_type);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date('date_to'));
        }

        $logs       = $query->latest('created_at')->paginate($perPage)->withQueryString();
        $affectedLabels = $this->buildAffectedLabels($logs->getCollection());
        $modelTypes = ActivityLog::distinct('model_type')->pluck('model_type');
        $actions    = ActivityLog::distinct('action')->pluck('action');
        $users      = User::orderBy('first_name')->get(['id', 'first_name', 'last_name', 'name']);

        return view('activity-logs.index', compact('logs', 'modelTypes', 'actions', 'users', 'affectedLabels', 'perPage', 'perPageOptions'));
    }

    private function buildAffectedLabels(Collection $logs): array
    {
        $labels = [];
        $idsByModel = [];

        foreach ($logs as $log) {
            if (empty($log->model_type) || empty($log->model_id) || !is_string($log->model_type)) {
                continue;
            }

            if (!class_exists($log->model_type) || !is_subclass_of($log->model_type, Model::class)) {
                continue;
            }

            $idsByModel[$log->model_type][] = (int) $log->model_id;
        }

        foreach ($idsByModel as $modelClass => $ids) {
            try {
                $records = $modelClass::query()
                    ->whereIn('id', array_unique($ids))
                    ->get()
                    ->keyBy('id');
            } catch (\Throwable $e) {
                continue;
            }

            foreach ($logs as $log) {
                if ($log->model_type !== $modelClass) {
                    continue;
                }

                $record = $records->get((int) $log->model_id);
                if (!$record instanceof Model) {
                    continue;
                }

                $label = $this->extractAffectedLabel($record, $modelClass);
                if ($label !== null) {
                    $labels[$log->id] = $label;
                }
            }
        }

        return $labels;
    }

    private function extractAffectedLabel(Model $record, string $modelClass): ?string
    {
        if ($modelClass === User::class) {
            $fullName = trim(($record->first_name ?? '') . ' ' . ($record->last_name ?? ''));
            if ($fullName !== '') {
                return $fullName;
            }

            if (!empty($record->name)) {
                return (string) $record->name;
            }

            return null;
        }

        foreach (['name', 'title', 'label'] as $field) {
            if (!empty($record->{$field}) && is_scalar($record->{$field})) {
                return (string) $record->{$field};
            }
        }

        return null;
    }

    /**
     * Show activity log details.
     */
    public function show(ActivityLog $activityLog)
    {
        return view('activity-logs.show', compact('activityLog'));
    }
}
