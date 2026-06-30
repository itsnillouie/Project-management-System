<?php

use App\Models\ActivityLog;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Prune activity logs older than 90 days every Sunday at midnight.
Schedule::call(function () {
    ActivityLog::where('created_at', '<', now()->subDays(90))->delete();
})->weekly()->sundays()->at('00:00')->name('prune-activity-logs')->withoutOverlapping();
