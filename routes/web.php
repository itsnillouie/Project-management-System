<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\layouts\Blank;
use App\Http\Controllers\layouts\Fluid;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\icons\Boxicons;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\cards\CardBasic;
use App\Http\Controllers\pages\MiscError;
use App\Http\Controllers\layouts\Container;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\DevToolsController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\dashboard\Analytics;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\layouts\WithoutMenu;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\TeamMemberController;
use App\Http\Controllers\OJTManagementController;
use App\Http\Controllers\OJTMonitoringController;
use App\Http\Controllers\ProjectMemberController;
use App\Http\Controllers\ProjectMemberMonitoringController;
use App\Http\Controllers\layouts\WithoutNavbar;
use App\Http\Controllers\extended_ui\TextDivider;
use App\Http\Controllers\form_elements\BasicInput;
use App\Http\Controllers\form_elements\InputGroups;
use App\Http\Controllers\form_layouts\VerticalForm;
use App\Http\Controllers\authentications\LoginBasic;
use App\Http\Controllers\pages\MiscUnderMaintenance;
use App\Http\Controllers\form_layouts\HorizontalForm;
use App\Http\Controllers\tables\Basic as TablesBasic;
use App\Http\Controllers\extended_ui\PerfectScrollbar;
use App\Http\Controllers\pages\AccountSettingsAccount;
use App\Http\Controllers\authentications\RegisterBasic;
use App\Http\Controllers\pages\AccountSettingsConnections;
use App\Http\Controllers\ProjectDesignationController;
use App\Http\Controllers\ProjectSnapshotController;
use App\Http\Controllers\authentications\ForgotPasswordBasic;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\GanttChartController;
use App\Http\Controllers\SubtaskController;
use App\Http\Controllers\DefaultTaskController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\user_interface\Alerts;
use App\Http\Controllers\user_interface\Badges;
use App\Http\Controllers\user_interface\Footer;
use App\Http\Controllers\user_interface\Modals;
use App\Http\Controllers\user_interface\Navbar;
use App\Http\Controllers\user_interface\Toasts;
use App\Http\Controllers\user_interface\Buttons;
use App\Http\Controllers\user_interface\Carousel;
use App\Http\Controllers\user_interface\Collapse;
use App\Http\Controllers\user_interface\Progress;
use App\Http\Controllers\user_interface\Spinners;
use App\Http\Controllers\user_interface\Accordion;
use App\Http\Controllers\user_interface\Dropdowns;
use App\Http\Controllers\user_interface\Offcanvas;
use App\Http\Controllers\user_interface\TabsPills;
use App\Http\Controllers\user_interface\ListGroups;
use App\Http\Controllers\user_interface\Typography;
use App\Http\Controllers\user_interface\TooltipsPopovers;
use App\Http\Controllers\user_interface\PaginationBreadcrumbs;

// Main Page Route
Route::get('/dash', [Analytics::class, 'index'])->name('dashboard-analytics');

// layout
Route::get('/layouts/without-menu', [WithoutMenu::class, 'index'])->name('layouts-without-menu');
Route::get('/layouts/without-navbar', [WithoutNavbar::class, 'index'])->name('layouts-without-navbar');
Route::get('/layouts/fluid', [Fluid::class, 'index'])->name('layouts-fluid');
Route::get('/layouts/container', [Container::class, 'index'])->name('layouts-container');
Route::get('/layouts/blank', [Blank::class, 'index'])->name('layouts-blank');

// pages
Route::get('/pages/account-settings-account', [AccountSettingsAccount::class, 'index'])->name('pages-account-settings-account');
Route::get('/pages/account-settings-connections', [AccountSettingsConnections::class, 'index'])->name('pages-account-settings-connections');
Route::get('/pages/misc-error', [MiscError::class, 'index'])->name('pages-misc-error');
Route::get('/pages/misc-under-maintenance', [MiscUnderMaintenance::class, 'index'])->name('pages-misc-under-maintenance');

// authentication
Route::get('/auth/login-basic', [LoginBasic::class, 'index'])->name('auth-login-basic');
Route::get('/auth/register-basic', [RegisterBasic::class, 'index'])->name('auth-register-basic');
Route::get('/auth/forgot-password-basic', [ForgotPasswordBasic::class, 'index'])->name('auth-reset-password-basic');

// cards
Route::get('/cards/basic', [CardBasic::class, 'index'])->name('cards-basic');

// extended ui
Route::get('/extended/ui-perfect-scrollbar', [PerfectScrollbar::class, 'index'])->name('extended-ui-perfect-scrollbar');
Route::get('/extended/ui-text-divider', [TextDivider::class, 'index'])->name('extended-ui-text-divider');

// icons
Route::get('/icons/boxicons', [Boxicons::class, 'index'])->name('icons-boxicons');

// form elements
Route::get('/forms/basic-inputs', [BasicInput::class, 'index'])->name('forms-basic-inputs');
Route::get('/forms/input-groups', [InputGroups::class, 'index'])->name('forms-input-groups');

// form layouts
Route::get('/form/layouts-vertical', [VerticalForm::class, 'index'])->name('form-layouts-vertical');
Route::get('/form/layouts-horizontal', [HorizontalForm::class, 'index'])->name('form-layouts-horizontal');

// tables
Route::get('/tables/basic', [TablesBasic::class, 'index'])->name('tables-basic');

// Start new routes
Route::get('/', function () {
    return redirect()->route('login');
});
//auth

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/api/sections-by-division/{divisionId}', [AuthController::class, 'getSectionsByDivision']); 
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/2fa', [AuthController::class, 'showQRCode'])->name('showQRCode');
    Route::post('/2fa/verify', [AuthController::class, 'postLogin2FA'])->name('postLogin2FA');
});

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard-project-management');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'changePassword'])->name('profile.password');
    Route::put('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo');


    Route::get('/pages/account-settings-account', [AccountSettingsAccount::class, 'index'])->name('pages-account-settings-account');
    Route::get('/pages/account-settings-connections', [AccountSettingsConnections::class, 'index'])->name('pages-account-settings-connections');

});
    
    // // Account Settings Routes
    Route::middleware(['auth'])->group(function () {
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});
    // Route::post('/profile/update', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

Route::middleware(['auth', 'assigned.user'])->group(function () {
    // Project Routes
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/data', [ProjectController::class, 'data'])->name('projects.data');
    Route::middleware('crud')->group(function () {
        Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
        Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
        Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
        Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
        Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
    });

    // Todo Routes (simplified for modals)
    Route::get('/todos', [TodoController::class, 'index'])->name('todos.index');
    Route::get('/todos/{todo}', [TodoController::class, 'show'])->name('todos.show');
    Route::middleware('crud')->group(function () {
        Route::post('/todos', [TodoController::class, 'store'])->name('todos.store');
        Route::put('/todos/{todo}', [TodoController::class, 'update'])->name('todos.update');
        Route::delete('/todos/{todo}', [TodoController::class, 'destroy'])->name('todos.destroy');
        Route::put('/todos/{todo}/toggle', [TodoController::class, 'toggleComplete'])->name('todos.toggle');
        Route::patch('/todos/{todo}/completion-date', [TodoController::class, 'updateCompletionDate'])->name('todos.updateCompletionDate');
    });

    // Subtask Routes
    Route::get('/todos/{todo}/subtasks', [SubtaskController::class, 'index'])->name('subtasks.index');
    Route::get('/subtasks/{subtask}', [SubtaskController::class, 'show'])->name('subtasks.show');
    Route::get('/subtasks/{subtask}/todo', [SubtaskController::class, 'getParentTodo'])->name('subtasks.todo');
    Route::middleware('crud')->group(function () {
        Route::post('/subtasks', [SubtaskController::class, 'store'])->name('subtasks.store');
        Route::put('/subtasks/{subtask}', [SubtaskController::class, 'update'])->name('subtasks.update');
        Route::delete('/subtasks/{subtask}', [SubtaskController::class, 'destroy'])->name('subtasks.destroy');
    });

    // Project Member Routes
    Route::get('/projects/{project}/members', [ProjectMemberController::class, 'index'])->name('project-members.index');
    Route::middleware('crud')->group(function () {
        Route::post('/projects/{project}/members', [ProjectMemberController::class, 'store'])->name('project-members.store');
        Route::put('/projects/{project}/members/{member}', [ProjectMemberController::class, 'update'])->name('project-members.update');
        Route::delete('/projects/{project}/members/{member}', [ProjectMemberController::class, 'destroy'])->name('project-members.destroy');
        Route::post('/projects/{project}/leave', [ProjectMemberController::class, 'leave'])->name('project-members.leave');
    });

    // Super Admin only maintenance routes
    Route::middleware('superadmin')->group(function () {
        Route::resource('project-designations', ProjectDesignationController::class);

        // User Assignment Routes
        Route::post('/team-members/assign-user', [TeamMemberController::class, 'assignUser'])->name('team-members.assign-user');
        Route::get('/divisions/{division}/sections', [TeamMemberController::class, 'getSections'])->name('team-members.sections');

        // Division Routes
        Route::get('/divisions', [DivisionController::class, 'index'])->name('divisions.index');
        Route::post('/divisions', [DivisionController::class, 'store'])->name('divisions.store');
        Route::put('/divisions/{division}', [DivisionController::class, 'update'])->name('divisions.update');
        Route::delete('/divisions/{division}', [DivisionController::class, 'destroy'])->name('divisions.destroy');
        Route::post('/divisions/assign-user', [DivisionController::class, 'assignUser'])->name('divisions.assign-user');

        // Section Routes
        Route::post('/sections', [SectionController::class, 'store'])->name('sections.store');
        Route::put('/sections/{section}', [SectionController::class, 'update'])->name('sections.update');
        Route::delete('/sections/{section}', [SectionController::class, 'destroy'])->name('sections.destroy');
        Route::get('/divisions/{division}/sections', [SectionController::class, 'getByDivision'])->name('sections.by-division');

        Route::patch('/project-designations/{projectDesignation}/toggle', [ProjectDesignationController::class, 'toggle'])->name('project-designations.toggle');
        Route::patch('/divisions/{division}/toggle', [DivisionController::class, 'toggle']);
        Route::patch('/sections/{section}/toggle', [SectionController::class, 'toggle']);

        // Default Tasks Routes
        Route::get('/default-tasks', [DefaultTaskController::class, 'index'])->name('default-tasks.index');
        Route::get('/default-tasks/create', [DefaultTaskController::class, 'create'])->name('default-tasks.create');
        Route::post('/default-tasks', [DefaultTaskController::class, 'store'])->name('default-tasks.store');
        Route::post('/default-tasks/bulk-delete', [DefaultTaskController::class, 'bulkDelete'])->name('default-tasks.bulk-delete');
        Route::post('/default-tasks/restore-originals', [DefaultTaskController::class, 'restoreOriginals'])->name('default-tasks.restore-originals');
        Route::get('/default-tasks/{task}/edit', [DefaultTaskController::class, 'edit'])->name('default-tasks.edit');
        Route::put('/default-tasks/{task}', [DefaultTaskController::class, 'update'])->name('default-tasks.update');
        Route::delete('/default-tasks/{task}', [DefaultTaskController::class, 'destroy'])->name('default-tasks.destroy');
        Route::delete('/default-tasks/subtask/{subtask}', [DefaultTaskController::class, 'deleteSubtask'])->name('default-tasks.delete-subtask');

        // Settings Routes
        Route::post('/settings/toggle-auto-create-tasks', [SettingController::class, 'toggleAutoCreateTasks'])->name('settings.toggle-auto-create-tasks');
        
    });
            
    // Dev Tools Routes
    Route::resource('dev-tools', DevToolsController::class)->only(['index', 'show']);
    Route::middleware('crud')->group(function () {
        Route::resource('dev-tools', DevToolsController::class)->except(['index', 'show']);
    });

    // Activity Logs Routes
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('/activity-logs/{activityLog}', [ActivityLogController::class, 'show'])->name('activity-logs.show');

    // OJT Monitoring Routes
    Route::get('/ojt-monitoring', [OJTMonitoringController::class, 'index'])
        ->middleware('ojt.access')
        ->name('ojt-monitoring.index');

    // OJT Management Routes (super admin + OJT supervisors)
    Route::middleware('ojt.manage')->group(function () {
        Route::get('/ojt-management', [OJTManagementController::class, 'index'])->name('ojt-management.index');
        Route::post('/ojt-management', [OJTManagementController::class, 'store'])->name('ojt-management.store');
        Route::put('/ojt-management/{ojt}', [OJTManagementController::class, 'update'])->name('ojt-management.update');
        Route::delete('/ojt-management/{ojt}', [OJTManagementController::class, 'destroy'])->name('ojt-management.destroy');
    });

    // Project Member Monitoring Routes
    Route::get('/project-member-monitoring', [ProjectMemberMonitoringController::class, 'index'])->name('project-member-monitoring.index');
    Route::middleware('crud')->group(function () {
        Route::post('/project-member-monitoring', [ProjectMemberMonitoringController::class, 'store'])->name('project-member-monitoring.store');
        Route::put('/project-member-monitoring/{member}', [ProjectMemberMonitoringController::class, 'update'])->name('project-member-monitoring.update');
        Route::delete('/project-member-monitoring/{member}', [ProjectMemberMonitoringController::class, 'destroy'])->name('project-member-monitoring.destroy');
    });

    // User profile view — accessible to all authenticated users
    Route::get('/users/{id}', [UserManagementController::class, 'show'])
        ->where('id', '[0-9]+')
        ->name('users.show');

    // Personnel Officer & Super Admin user management routes
    Route::middleware('personnel')->group(function () {
        Route::get('/user-management', [UserManagementController::class, 'index'])->name('user-management');
        Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
        Route::get('/users/export', [UserManagementController::class, 'export'])->name('users.export');
        Route::get('/users/table', [UserManagementController::class, 'table'])->name('users.table');
        Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
        Route::put('/users/{id}', [UserManagementController::class, 'update'])
            ->where('id', '[0-9]+')
            ->name('users.update');
        Route::post('/users/{user}/inactivate', [UserManagementController::class, 'inactivate'])->name('users.inactivate');
        Route::post('/users/{user}/activate', [UserManagementController::class, 'activate'])->name('users.activate');
    });
    
    // Project Snapshots Routes
Route::get('/projects/{project}/snapshots', [ProjectSnapshotController::class, 'index'])->name('projects.snapshots');
Route::get('/projects/{project}/snapshots/latest', [ProjectSnapshotController::class, 'latest'])->name('projects.snapshots.latest');
Route::get('/projects/{project}/snapshots/monthly', [ProjectSnapshotController::class, 'monthlySnapshots'])->name('projects.snapshots.monthly');
Route::get('/project-snapshots/{snapshot}', [ProjectSnapshotController::class, 'show'])->name('project-snapshots.show');
Route::middleware('crud')->group(function () {
    Route::post('/project-snapshots', [ProjectSnapshotController::class, 'store'])->name('project-snapshots.store');
    Route::delete('/project-snapshots/{snapshot}', [ProjectSnapshotController::class, 'destroy'])->name('project-snapshots.destroy');
});

    // Gantt Chart Routes
    Route::get('/gantt-chart', [GanttChartController::class, 'index'])->name('gantt-chart.index');
    Route::get('/gantt-chart/data', [GanttChartController::class, 'getAllData']);
    Route::post('/gantt-chart/update-task', [GanttChartController::class, 'updateTask'])->middleware('crud');
    Route::get('/gantt-chart/{project}', [GanttChartController::class, 'show'])->name('gantt-chart.show');
    Route::get('/api/projects', [GanttChartController::class, 'getProjects']);
    Route::get('/api/projects/{project}/gantt-data', [GanttChartController::class, 'getData']);
    Route::get('/api/project-activities', [ProjectController::class, 'getProjectActivities']);
    Route::get('/api/project-members/{project}', [ProjectMemberController::class, 'getProjectMembers']);
    
    // API endpoints for todo details
    Route::get('/todos/{todo}', [TodoController::class, 'show'])->name('todos.show');

    // Notifications
    Route::get('/notifications/recent', [NotificationController::class, 'recent'])->name('notifications.recent');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');

});
