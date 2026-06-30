@php
use Illuminate\Support\Facades\Route;

$authUser = auth()->user();
$filterSubmenuItems = function (array $items) use (&$filterSubmenuItems, $authUser): array {
  $filtered = [];

  foreach ($items as $item) {
    if (isset($item->menuHeader)) {
      continue;
    }

    if ($authUser && method_exists($authUser, 'canAccessMenuItem') && !$authUser->canAccessMenuItem($item)) {
      continue;
    }

    if (isset($item->submenu) && is_array($item->submenu)) {
      $item->submenu = $filterSubmenuItems($item->submenu);

      if (empty($item->submenu)) {
        continue;
      }
    }

    $filtered[] = $item;
  }

  return $filtered;
};

$visibleSubmenuItems = isset($menu) && is_array($menu) ? $filterSubmenuItems($menu) : [];
@endphp

<ul class="menu-sub">
  @if (!empty($visibleSubmenuItems))
    @foreach ($visibleSubmenuItems as $submenu)

    {{-- active menu method --}}
    @php
      $activeClass = null;
      $active = 'active open';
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
      $submenuSlugs = is_array($submenu->slug) ? $submenu->slug : [$submenu->slug];
      $matchesAnySlug = false;
      foreach ($submenuSlugs as $slug) {
        if ($slugMatchesCurrentRoute($slug)) {
          $matchesAnySlug = true;
          break;
        }
      }
      $isActive = $matchesAnySlug || $urlMatchesCurrentPath($submenu->url ?? null);

      if ($isActive) {
        $activeClass = isset($submenu->submenu) ? $active : 'active';
      }
    @endphp

      <li class="menu-item {{$activeClass}}">
        <a href="{{ isset($submenu->url) ? url($submenu->url) : 'javascript:void(0)' }}" class="{{ isset($submenu->submenu) ? 'menu-link menu-toggle' : 'menu-link' }} {{ $isActive ? 'active' : '' }}" @if (isset($submenu->target) and !empty($submenu->target)) target="_blank" @endif>
          @if (isset($submenu->icon))
          <i class="{{ $submenu->icon }}"></i>
          @endif
          <div>{{ isset($submenu->name) ? __($submenu->name) : '' }}</div>
          
        </a>

        {{-- submenu --}}
        @if (isset($submenu->submenu))
          @include('layouts.sections.menu.submenu',['menu' => $submenu->submenu])
        @endif
      </li>
    @endforeach
  @endif
</ul>
