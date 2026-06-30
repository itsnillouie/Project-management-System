<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Routing\Route;

use Illuminate\Support\ServiceProvider;

class MenuServiceProvider extends ServiceProvider
{
  /**
   * Register services.
   */
  public function register(): void
  {
    //
  }

  /**
   * Bootstrap services.
   */
  public function boot(): void
  {
    $verticalMenuJson = file_get_contents(base_path('resources/menu/verticalMenu2.json'));
    $verticalMenuData = json_decode($verticalMenuJson);

    $verticalMenuJsonPMS = file_get_contents(base_path('resources/menu/verticalMenuPMS.json'));
    $verticalMenuDataPMS = json_decode($verticalMenuJsonPMS);

    // Share all menuData to all the views
    $this->app->make('view')->share('menuData', [$verticalMenuDataPMS, $verticalMenuData]);
  }
}
