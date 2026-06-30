<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

  <!-- ! Hide app brand if navbar-full -->
  <div class="app-brand demo d-flex justify-content-center">
  <a href="{{ url('/dashboard') }}" 
   class="app-brand-link d-flex flex-column align-items-center justify-content-center py-3 w-100 text-center">
    <span class="app-brand-logo demo mb-1">
      @include('_partials.macros', [
        'width' => 65,
        'withbg' => 'var(--bs-primary)'
      ])
    </span>

    <span class="app-brand-text demo menu-text fw-bold">
      {{ config('variables.templateName') }}
    </span>

  </a>
</div>

  <div class="menu-inner-shadow"></div>

  @php
    $authUser = auth()->user();
    $filterMenuItems = function (array $items) use (&$filterMenuItems, $authUser): array {
      $filtered = [];
      $pendingHeader = null;

      foreach ($items as $item) {
        if (isset($item->menuHeader)) {
          $pendingHeader = $item;
          continue;
        }

        if ($authUser && method_exists($authUser, 'canAccessMenuItem') && !$authUser->canAccessMenuItem($item)) {
          continue;
        }

        if (isset($item->submenu) && is_array($item->submenu)) {
          $item->submenu = $filterMenuItems($item->submenu);

          if (empty($item->submenu)) {
            continue;
          }
        }

        if ($pendingHeader) {
          $filtered[] = $pendingHeader;
          $pendingHeader = null;
        }

        $filtered[] = $item;
      }

      return $filtered;
    };

    $visibleMenuItems = $filterMenuItems($menuData[0]->menu ?? []);
  @endphp

  <ul class="menu-inner py-1">
    @foreach ($visibleMenuItems as $menu)

      {{-- adding active and open class if child is active --}}

      {{-- menu headers --}}
      @if (isset($menu->menuHeader))
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">{{ __($menu->menuHeader) }}</span>
        </li>
      @else

      {{-- active menu method --}}
      @php
      $activeClass = null;
      $currentRouteName = Route::currentRouteName();
      $currentPath = trim(request()->path(), '/');
      $slugMatchesCurrentRoute = function ($slug) use ($currentRouteName) {
        return $currentRouteName === $slug || str_starts_with($currentRouteName, $slug . '.');
      };
      $urlMatchesCurrentPath = function ($url) use ($currentPath) {
        if (!$url || str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
          return false;
        }

        $menuPath = trim(parse_url($url, PHP_URL_PATH) ?? '', '/');

        if ($menuPath === '') {
          return $currentPath === '';
        }

        return $currentPath === $menuPath || str_starts_with($currentPath, $menuPath . '/');
      };

      $menuSlugs = is_array($menu->slug) ? $menu->slug : [$menu->slug];
      $matchesAnySlug = false;
      foreach ($menuSlugs as $slug) {
        if ($slugMatchesCurrentRoute($slug)) {
          $matchesAnySlug = true;
          break;
        }
      }
      $isActive = $matchesAnySlug || $urlMatchesCurrentPath($menu->url ?? null);

      if ($isActive) {
        $activeClass = isset($menu->submenu) ? 'active open' : 'active';
      }
      @endphp

      {{-- main menu --}}
      <li class="menu-item {{$activeClass}}">
        <a href="{{ isset($menu->url) ? url($menu->url) : 'javascript:void(0);' }}" class="{{ isset($menu->submenu) ? 'menu-link menu-toggle' : 'menu-link' }} {{ $isActive ? 'active' : '' }}" @if (isset($menu->target) and !empty($menu->target)) target="_blank" @endif>
          @isset($menu->icon)
            <i class="{{ $menu->icon }}"></i>
          @endisset
          <div>{{ isset($menu->name) ? __($menu->name) : '' }}</div>

        </a>

        {{-- submenu --}}
        @isset($menu->submenu)
          @include('layouts.sections.menu.submenu',['menu' => $menu->submenu])
        @endisset
      </li>
      @endif
    @endforeach
  </ul>

</aside>
