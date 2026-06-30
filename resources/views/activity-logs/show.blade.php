@extends('layouts/contentNavbarLayoutPMS')

@section('title', 'Activity Log Details')

@section('content')
@php
    $targetRecordLabel = null;
    $targetModelShort = class_basename((string) $activityLog->model_type);

    if (is_string($activityLog->model_type) && class_exists($activityLog->model_type)) {
        try {
            $targetRecord = $activityLog->model_type::find($activityLog->model_id);

            if ($targetRecord) {
                if ($targetRecord instanceof \App\Models\User) {
                    $fullName = trim(($targetRecord->first_name ?? '') . ' ' . ($targetRecord->last_name ?? ''));
                    $targetRecordLabel = $fullName !== '' ? $fullName : ($targetRecord->name ?? null);
                } elseif (!empty($targetRecord->name)) {
                    $targetRecordLabel = $targetRecord->name;
                } elseif (!empty($targetRecord->title)) {
                    $targetRecordLabel = $targetRecord->title;
                } elseif (!empty($targetRecord->label)) {
                    $targetRecordLabel = $targetRecord->label;
                }
            }
        } catch (\Throwable $e) {
            $targetRecordLabel = null;
        }
    }
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-4">
        <div class="col-12">
            <a href="{{ route('activity-logs.index') }}" class="btn btn-outline-primary">← Back to Logs</a>
        </div>
    </div>

    <h4 class="mb-4">Activity Log Details</h4>

    <div class="row">
        <div class="col-md-8">
            <!-- Main Details -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Log Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>Action:</strong>
                        </div>
                        <div class="col-sm-9">
                            @if ($activityLog->action === 'create')
                                <span class="badge bg-success">CREATE</span>
                            @elseif ($activityLog->action === 'update')
                                <span class="badge bg-info">UPDATE</span>
                            @elseif ($activityLog->action === 'delete')
                                <span class="badge bg-danger">DELETE</span>
                            @else
                                <span class="badge bg-secondary">{{ strtoupper($activityLog->action) }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>Model:</strong>
                        </div>
                        <div class="col-sm-9">
                            <code>{{ $activityLog->model_type }}</code>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>Record ID:</strong>
                        </div>
                        <div class="col-sm-9">
                            #{{ $activityLog->model_id }}
                        </div>
                    </div>

                    @if ($targetRecordLabel)
                        <div class="row mb-3">
                            <div class="col-sm-3">
                                <strong>{{ $targetModelShort === 'User' ? 'Affected User:' : 'Affected Record:' }}</strong>
                            </div>
                            <div class="col-sm-9">
                                {{ $targetRecordLabel }}
                            </div>
                        </div>
                    @endif

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>Timestamp:</strong>
                        </div>
                        <div class="col-sm-9">
                            <span class="activity-log-time" data-iso="{{ $activityLog->created_at->toIso8601String() }}">
                                {{ $activityLog->created_at->format('l, F j, Y h:i:s A') }}
                            </span>
                            <br>
                            <small class="text-muted">({{ $activityLog->created_at->diffForHumans() }})</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">User Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>Username:</strong>
                        </div>
                        <div class="col-sm-9">
                            {{ $activityLog->username }}
                        </div>
                    </div>

                    @if ($activityLog->user_id)
                        <div class="row mb-3">
                            <div class="col-sm-3">
                                <strong>User ID:</strong>
                            </div>
                            <div class="col-sm-9">
                                {{ $activityLog->user_id }}
                            </div>
                        </div>
                    @endif

                    @if ($activityLog->ip_address)
                        <div class="row mb-3">
                            <div class="col-sm-3">
                                <strong>IP Address:</strong>
                            </div>
                            <div class="col-sm-9">
                                <code>{{ $activityLog->ip_address }}</code>
                            </div>
                        </div>
                    @endif

                    @if ($activityLog->user_agent)
                        <div class="row mb-0">
                            <div class="col-sm-3">
                                <strong>User Agent:</strong>
                            </div>
                            <div class="col-sm-9">
                                <small class="text-break">{{ $activityLog->user_agent }}</small>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Changes (if update) -->
            @if ($activityLog->action === 'update' && $activityLog->changes)
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Fields Changed</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Field</th>
                                        <th>Old Value</th>
                                        <th>New Value</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($activityLog->changes as $field => $change)
                                        <tr>
                                            <td>
                                                <strong>{{ ucfirst(str_replace('_', ' ', preg_replace('/_id$/', '', $field))) }}</strong>
                                            </td>
                                            <td>
                                                @if (is_array($change) && isset($change['old']))
                                                    @if (is_array($change['old']) || is_object($change['old']))
                                                        <code>{{ json_encode($change['old']) }}</code>
                                                    @else
                                                        <code>{{ $change['old'] ?? '(empty)' }}</code>
                                                    @endif
                                                @else
                                                    <code>—</code>
                                                @endif
                                            </td>
                                            <td>
                                                @if (is_array($change) && isset($change['new']))
                                                    @if (is_array($change['new']) || is_object($change['new']))
                                                        <code>{{ json_encode($change['new']) }}</code>
                                                    @else
                                                        <code>{{ $change['new'] ?? '(empty)' }}</code>
                                                    @endif
                                                @else
                                                    <code>—</code>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @elseif ($activityLog->action === 'create' && $activityLog->changes)
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Record Created With</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Field</th>
                                        <th>Value</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($activityLog->changes as $field => $value)
                                        @if (!in_array($field, ['created_at', 'updated_at', 'id']))
                                            <tr>
                                                <td>
                                                    <strong>{{ ucfirst(str_replace('_', ' ', $field)) }}</strong>
                                                </td>
                                                <td>
                                                    @if (is_array($value) || is_object($value))
                                                        <code>{{ json_encode($value) }}</code>
                                                    @else
                                                        <code>{{ $value ?? '(empty)' }}</code>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @elseif ($activityLog->action === 'delete' && $activityLog->changes)
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Record Deleted (Data Before Deletion)</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Field</th>
                                        <th>Value</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($activityLog->changes as $field => $value)
                                        @if (!in_array($field, ['created_at', 'updated_at']))
                                            <tr>
                                                <td>
                                                    <strong>{{ ucfirst(str_replace('_', ' ', $field)) }}</strong>
                                                </td>
                                                <td>
                                                    @if (is_array($value) || is_object($value))
                                                        <code>{{ json_encode($value) }}</code>
                                                    @else
                                                        <code>{{ $value ?? '(empty)' }}</code>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Summary Card -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Summary</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <strong>{{ $activityLog->username }}</strong> performed a
                        <strong class="text-uppercase">{{ $activityLog->action }}</strong>
                        operation on <strong>{{ class_basename($activityLog->model_type) }}</strong>
                    </p>

                    @if ($activityLog->changes)
                        <p class="text-muted mb-2">
                            <strong>{{ count($activityLog->changes) }}</strong> field{{ count($activityLog->changes) > 1 ? 's' : '' }} were modified
                        </p>
                    @endif

                    <p class="text-muted mb-0">
                        <small class="activity-log-time" data-iso="{{ $activityLog->created_at->toIso8601String() }}">
                            {{ $activityLog->created_at->format('l, F j, Y h:i:s A') }}
                        </small>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        var dateFmt = new Intl.DateTimeFormat('en-US', {
            weekday: 'long',
            month: 'long',
            day: 'numeric',
            year: 'numeric'
        });

        function formatTopbarStyle(isoValue) {
            var dt = new Date(isoValue);
            if (isNaN(dt.getTime())) {
                return isoValue;
            }

            var h = dt.getHours();
            var m = dt.getMinutes();
            var s = dt.getSeconds();
            var ampm = h >= 12 ? 'PM' : 'AM';
            h = h % 12 || 12;

            return dateFmt.format(dt) + ' ' +
                String(h).padStart(2, '0') + ':' +
                String(m).padStart(2, '0') + ':' +
                String(s).padStart(2, '0') + ' ' + ampm;
        }

        document.querySelectorAll('.activity-log-time[data-iso]').forEach(function (el) {
            el.textContent = formatTopbarStyle(el.getAttribute('data-iso'));
        });
    })();
</script>
@endsection
