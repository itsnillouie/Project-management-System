@extends('layouts/contentNavbarLayoutPMS')

@section('title', 'Activity Logs')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="mb-4">Activity Logs</h4>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('activity-logs.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label for="action" class="form-label">Action</label>
                    <select class="form-select" id="action" name="action" onchange="this.form.submit()">
                        <option value="">All Actions</option>
                        @foreach ($actions as $action)
                            <option value="{{ $action }}" @selected(request('action') == $action)>
                                {{ ucfirst($action) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="model_type" class="form-label">Model Type</label>
                    <select class="form-select" id="model_type" name="model_type" onchange="this.form.submit()">
                        <option value="">All Types</option>
                        @foreach ($modelTypes as $type)
                            <option value="{{ $type }}" @selected(request('model_type') == $type)>
                                {{ class_basename($type) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="user_id" class="form-label">User</label>
                    <select class="form-select" id="user_id" name="user_id" onchange="this.form.submit()">
                        <option value="">All Users</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected(request('user_id') == $user->id)>
                                {{ trim($user->first_name . ' ' . $user->last_name) ?: $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 d-flex align-items-end">
                    <a href="{{ route('activity-logs.index') }}" class="btn btn-outline-secondary w-100">Reset Filters</a>
                </div>

                <div class="col-md-4">
                    <label for="date_from" class="form-label">From Date</label>
                    <input type="date" class="form-control" id="date_from" name="date_from"
                           value="{{ request('date_from') }}" onchange="this.form.submit()">
                </div>

                <div class="col-md-4">
                    <label for="date_to" class="form-label">To Date</label>
                    <input type="date" class="form-control" id="date_to" name="date_to"
                           value="{{ request('date_to') }}" onchange="this.form.submit()">
                </div>

                <div class="col-md-4">
                    <label for="per_page" class="form-label">Rows Per Page</label>
                    <select class="form-select" id="per_page" name="per_page" onchange="this.form.submit()">
                        @foreach ($perPageOptions as $option)
                            <option value="{{ $option }}" @selected($perPage == $option)>{{ $option }} rows</option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>
    </div>

    <!-- Logs Table -->
    <div class="card">
        <div class="activity-table-format-hint px-3 pt-3 pb-1 small text-muted">
            Date/Time format: DD/MM/YYYY, hh:mm AM/PM
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th class="activity-date-col">Date & Time</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Model</th>
                        <th>Affected</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr class="cursor-pointer" onclick="window.location='{{ route('activity-logs.show', $log) }}'">
                            <td>
                                <small class="d-block fw-semibold">{{ $log->created_at->format('d/m/Y') }}</small>
                                <small class="text-muted">{{ $log->created_at->format('h:i A') }}</small>
                            </td>
                            <td>
                                <strong>{{ $log->username }}</strong>
                            </td>
                            <td>
                                @if ($log->action === 'create')
                                    <span class="badge bg-success">CREATE</span>
                                @elseif ($log->action === 'update')
                                    <span class="badge bg-info">UPDATE</span>
                                @elseif ($log->action === 'delete')
                                    <span class="badge bg-danger">DELETE</span>
                                @else
                                    <span class="badge bg-secondary">{{ strtoupper($log->action) }}</span>
                                @endif
                            </td>
                            <td>
                                <small>{{ class_basename($log->model_type) }}</small>
                            </td>
                            <td>
                                @php
                                    $affectedLabel = $affectedLabels[$log->id] ?? null;
                                @endphp

                                @if ($affectedLabel)
                                    <small class="d-block fw-semibold text-body activity-affected-label" title="{{ $affectedLabel }}">
                                        {{ $affectedLabel }}
                                    </small>
                                @else
                                    <small class="text-muted">—</small>
                                @endif
                            </td>
                            <td>
                                @php
                                    $changes = is_array($log->changes) ? $log->changes : [];
                                    $ignoredFields = ['created_at', 'updated_at', 'deleted_at', 'remember_token', 'id'];
                                    $detailLines = [];

                                    $formatValue = function ($value): string {
                                        if (is_null($value) || $value === '') {
                                            return '(empty)';
                                        }

                                        if (is_bool($value)) {
                                            return $value ? 'true' : 'false';
                                        }

                                        if (is_array($value) || is_object($value)) {
                                            $encoded = json_encode($value);
                                            return $encoded !== false ? $encoded : '[complex value]';
                                        }

                                        $text = (string) $value;
                                        return strlen($text) > 45 ? substr($text, 0, 42) . '...' : $text;
                                    };

                                    if ($log->action === 'update') {
                                        foreach ($changes as $field => $change) {
                                            if (in_array($field, $ignoredFields, true)) {
                                                continue;
                                            }

                                            if (!is_array($change) || (!array_key_exists('old', $change) && !array_key_exists('new', $change))) {
                                                continue;
                                            }

                                            $label = ucfirst(str_replace('_', ' ', preg_replace('/_id$/', '', $field)));
                                            $oldValue = array_key_exists('old', $change) ? $change['old'] : null;
                                            $newValue = array_key_exists('new', $change) ? $change['new'] : null;
                                            $detailLines[] = $label . ': ' . $formatValue($oldValue) . ' -> ' . $formatValue($newValue);
                                        }
                                    } else {
                                        foreach ($changes as $field => $value) {
                                            if (in_array($field, $ignoredFields, true)) {
                                                continue;
                                            }

                                            $label = ucfirst(str_replace('_', ' ', preg_replace('/_id$/', '', $field)));
                                            $detailLines[] = $label . ': ' . $formatValue($value);
                                        }
                                    }

                                    $visibleLines = array_slice($detailLines, 0, 2);
                                    $hiddenCount = max(count($detailLines) - count($visibleLines), 0);
                                @endphp

                                @if (!empty($detailLines))
                                    <div class="activity-detail-preview">
                                        <small class="d-block fw-semibold text-body">
                                            {{ count($detailLines) }} field{{ count($detailLines) > 1 ? 's' : '' }} changed
                                        </small>

                                        @foreach ($visibleLines as $line)
                                            <small class="d-block text-muted activity-detail-line" title="{{ $line }}">
                                                {{ $line }}
                                            </small>
                                        @endforeach

                                        @if ($hiddenCount > 0)
                                            <small class="d-block text-primary">+{{ $hiddenCount }} more</small>
                                        @endif
                                    </div>
                                @else
                                    <small class="text-muted">No detail captured</small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No activity logs found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($logs->hasPages())
            <div class="card-footer">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>

<style>
    .cursor-pointer {
        cursor: pointer;
    }

    .activity-table-format-hint {
        letter-spacing: 0.02em;
    }

    .activity-date-col {
        white-space: nowrap;
    }

    .activity-detail-preview {
        max-width: 100%;
    }

    .activity-affected-label,
    .activity-detail-line {
        white-space: normal;
        overflow-wrap: anywhere;
        word-break: break-word;
    }
</style>
@endsection
