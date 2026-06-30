<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Division;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\ProjectDesignation;
use App\Models\ProjectMember;
use App\Models\ProjectStatus;
use App\Models\ProjectType;
use App\Models\Section;
use App\Models\Subtask;
use App\Models\Task;
use App\Models\Todo;
use App\Models\User;
use App\Observers\ActivityObserver;
use Illuminate\Support\ServiceProvider;
use App\Models\DevTool;
use App\Models\Ojt;
use App\Models\Role;
use App\Models\Title;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Project::observe(ActivityObserver::class);
        Task::observe(ActivityObserver::class);
        Subtask::observe(ActivityObserver::class);
        Todo::observe(ActivityObserver::class);
        ProjectMember::observe(ActivityObserver::class);
        // ProjectActivity and ProjectSnapshot are themselves audit/snapshot models;
        // observing them would create circular, noisy log entries.
        User::observe(ActivityObserver::class);
        Category::observe(ActivityObserver::class);
        Division::observe(ActivityObserver::class);
        Section::observe(ActivityObserver::class);
        ProjectType::observe(ActivityObserver::class);
        ProjectStatus::observe(ActivityObserver::class);
        ProjectDesignation::observe(ActivityObserver::class);
        ProjectCategory::observe(ActivityObserver::class);
        Role::observe(ActivityObserver::class);
        Title::observe(ActivityObserver::class);
        DevTool::observe(ActivityObserver::class);
        Ojt::observe(ActivityObserver::class);
    }
}
