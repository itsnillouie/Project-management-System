<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
  ->withRouting(
    web: __DIR__.'/../routes/web.php',
    commands: __DIR__.'/../routes/console.php',
    health: '/up',
  )
  ->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
      'superadmin' => \App\Http\Middleware\EnsureSuperAdmin::class,
      'personnel' => \App\Http\Middleware\EnsurePersonnelOfficer::class,
      'role.max' => \App\Http\Middleware\EnsureMaxHierarchyLevel::class,
      'crud' => \App\Http\Middleware\PreventCRUD::class,
      'assigned.user' => \App\Http\Middleware\EnsureAssignedUser::class,
      'ojt.access' => \App\Http\Middleware\EnsureOjtMonitoringAccess::class,
      'ojt.manage' => \App\Http\Middleware\EnsureOjtManagementAccess::class,
    ]);
  })
  ->withExceptions(function (Exceptions $exceptions) {
    //
  })->create();
