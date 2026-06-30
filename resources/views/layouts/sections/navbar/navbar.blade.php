@php
  use Illuminate\Support\Facades\Auth;
  use Illuminate\Support\Facades\Route;
  use Illuminate\Support\Facades\Storage;
  $containerNav = $containerNav ?? 'container-fluid';
  $navbarDetached = ($navbarDetached ?? '');
@endphp

@php
  $authUser = Auth::user();
  $avatar = $authUser?->photo
      ? asset('storage/' . $authUser->photo)
      : asset('assets/img/avatars/1.png');

  $initialUnreadNotifications = $authUser?->unreadNotifications()->count() ?? 0;

  // Display user's title (rank/position)
  if ($authUser) {
      if ($authUser->isSuperAdmin()) {
          $userLevel = 'Super Admin';
      } else {
          $userLevel = $authUser->title?->name ?? 'Unassigned';
      }
  } else {
      $userLevel = '';
  }

  $navbarProjectColor = null;

  if ($authUser && $authUser->title?->name === 'Section Chief') {
      $latestProject = \App\Models\Project::where('user_id', $authUser->id)
    ->latest()
    ->first();

$navbarProjectColor = $latestProject?->color;
  }

  $navbarBadgeTextColor = strtoupper(trim($navbarProjectColor ?? '')) === '#FFFF00'
      ? '#000'
      : '#fff';
@endphp

<style>
  /* Navbar rank badge styling */
  .navbar-rank-badge {
    font-size: 0.65rem;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    color: #fff;
    padding: 0.2rem 0.55rem;
    border-radius: 6px;
    letter-spacing: 0.5px;
    box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
  }

  /* Dark mode navbar rank badge */
  html.dark-mode .navbar-rank-badge,
  html[data-theme='dark'] .navbar-rank-badge {
    background: linear-gradient(135deg, #3b82f6, #6366f1);
    color: #e0e7ff;
  }

  /* Navbar user level badge styling */
  .navbar-user-level-badge {
    font-size: 0.9rem;
    font-weight: 700;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    color: #fff;
    padding: 0.4rem 1rem;
    border-radius: 6px;
    letter-spacing: 0.5px;
    box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
  }

  /* Dark mode navbar user level badge */
  html.dark-mode .navbar-user-level-badge,
  html[data-theme='dark'] .navbar-user-level-badge {
    background: linear-gradient(135deg, #3b82f6, #6366f1);
    color: #e0e7ff;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
  }
</style>

<!-- Navbar -->
@if(isset($navbarDetached) && $navbarDetached == 'navbar-detached')
  <nav
    class="layout-navbar {{$containerNav}} navbar navbar-expand-xl {{$navbarDetached}} align-items-center bg-navbar-theme"
    id="layout-navbar">
@endif
  @if(isset($navbarDetached) && $navbarDetached == '')
    <nav class="layout-navbar navbar navbar-expand-xl align-items-center bg-navbar-theme fixed-top" id="layout-navbar">
      <div class="{{$containerNav}}">
  @endif

      <!--  Brand demo (display only for navbar-full and hide on below xl) -->
      @if(isset($navbarFull))
        <div class="navbar-brand app-brand demo d-none d-xl-flex py-0 me-4">
          <a href="{{url('/dashboard')}}" class="app-brand-link gap-2">
            <span
              class="app-brand-logo demo">@include('_partials.macros', ["width" => 150, "withbg" => 'var(--bs-primary)'])</span>
            <span class="app-brand-text demo menu-text fw-bold text-heading">{{config('variables.templateName')}}</span>
          </a>
        </div>
      @endif

      <!-- ! Not required for layout-without-menu -->
      @if(!isset($navbarHideToggle))
        <div
          class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0{{ isset($menuHorizontal) ? ' d-xl-none ' : '' }} {{ isset($contentNavbar) ? ' d-xl-none ' : '' }}">
          <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
            <i class="bx bx-menu bx-md"></i>
          </a>
        </div>
      @endif

      <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">

        <!-- Date & Time -->
        <div class="navbar-nav align-items-center me-auto">
          <div class="nav-item d-flex align-items-center gap-2">
            <i class="bx bx-calendar bx-sm text-muted"></i>
            <span class="text-muted small">{{ \Carbon\Carbon::now()->format('l, F j, Y') }}</span>
            <span class="text-muted small mx-1">|</span>
            <i class="bx bx-time-five bx-sm text-muted"></i>
            <span class="text-muted small" id="navbar-live-clock"></span>
          </div>
        </div>
        <!-- /Date & Time -->

        <!-- User Level -->
        @if($authUser)
          <div class="navbar-nav align-items-center" style="position: absolute; left: 50%; transform: translateX(-50%);">
            <div class="nav-item d-flex align-items-center">
              <span class="navbar-user-level-badge">{{ $userLevel }}</span>
            </div>
          </div>
        @endif
        <!-- /User Level -->
        <script>
          (function () {
            function updateClock() {
              var now = new Date();
              var h = now.getHours();
              var m = now.getMinutes();
              var s = now.getSeconds();
              var ampm = h >= 12 ? 'PM' : 'AM';
              h = h % 12 || 12;
              document.getElementById('navbar-live-clock').textContent =
                String(h).padStart(2, '0') + ':' +
                String(m).padStart(2, '0') + ':' +
                String(s).padStart(2, '0') + ' ' + ampm;
            }
            updateClock();
            setInterval(updateClock, 1000);
          })();
        </script>

        <ul class="navbar-nav flex-row align-items-center ms-auto">

          <!-- Dark Mode Toggle -->
          <li class="nav-item me-3 d-flex align-items-center">
            <button
              id="darkModeToggle"
              class="dark-mode-switch"
              type="button"
              role="switch"
              aria-checked="false"
              aria-label="Toggle dark mode"
              title="Switch to dark mode"
              style="display: flex; align-items: center;">
              <span class="dark-mode-switch-track" aria-hidden="true">
                <i class="bx bx-sun dark-mode-switch-icon dark-mode-switch-icon-light"></i>
                <i class="bx bx-moon dark-mode-switch-icon dark-mode-switch-icon-dark"></i>
                <span class="dark-mode-switch-thumb"></span>
              </span>
            </button>
          </li>
          <!-- /Dark Mode Toggle -->

          @auth
          <li class="nav-item navbar-dropdown dropdown me-3">
            <a class="nav-link dropdown-toggle hide-arrow position-relative" href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bx bx-bell bx-md"></i>
              <span id="notification-unread-count" class="badge rounded-pill bg-danger badge-notifications border border-light {{ $initialUnreadNotifications > 0 ? '' : 'd-none' }}">
                {{ $initialUnreadNotifications > 99 ? '99+' : $initialUnreadNotifications }}
              </span>
            </a>
            <div class="dropdown-menu dropdown-menu-end py-0" style="min-width: 360px;">
              <div class="dropdown-header border-bottom d-flex align-items-center justify-content-between py-3 px-4">
                <h6 class="mb-0">Notifications</h6>
                <button type="button" class="btn btn-sm btn-text-secondary p-0 {{ $initialUnreadNotifications > 0 ? '' : 'd-none' }}" id="mark-all-notifications-read">
                  Mark all as read
                </button>
              </div>
              <div id="notification-list" style="max-height: 420px; overflow-y: auto;">
                <div class="px-4 py-4 text-center text-muted small">Loading notifications...</div>
              </div>
            </div>
          </li>
          @endauth
<!-- User Dropdown -->
@auth
<li class="nav-item navbar-dropdown dropdown-user dropdown">
  <a class="nav-link dropdown-toggle hide-arrow p-0 d-flex align-items-center"
     href="javascript:void(0);"
     data-bs-toggle="dropdown"
     aria-expanded="false">

    <div class="avatar avatar-online-me me-2" style="display:none;">
      <img src="{{ $avatar }}" style="width:40px;height:40px;object-fit:cover;border-radius:6px;">
    </div>

    <div class="d-flex flex-column align-items-start lh-sm">
      <span class="fw-bold d-flex align-items-center gap-2"
            id="navbar-user-name"
            style="{{ $navbarProjectColor ? 'color: ' . $navbarProjectColor . ';' : '' }}">
        @if($authUser->rank)
          <span class="badge navbar-rank-badge">
            {{ $authUser->rank->abbreviation }}
          </span>
        @endif
        {{ $authUser->first_name }} {{ $authUser->last_name }}
      </span>
    </div>
  </a>

  <ul class="dropdown-menu dropdown-menu-end">
    <li>
      <a class="dropdown-item" href="javascript:void(0);">
        <div class="d-flex align-items-center">
          <div class="flex-shrink-0 me-3">
            <div class="avatar avatar-online">
              <img id="uploadedAvatar" src="{{ $avatar }}" style="width:40px;height:40px;object-fit:cover;border-radius:50%;">
            </div>
          </div>

          <div class="flex-grow-1">
            <h6 class="mb-0"
                id="navbar-dropdown-name"
                style="{{ $navbarProjectColor ? 'color: ' . $navbarProjectColor . ';' : '' }}">
              {{ $authUser->first_name }} {{ $authUser->last_name }}
            </h6>

            <small id="navbar-dropdown-level"
                   style="{{ $navbarProjectColor ? 'color: ' . $navbarProjectColor . '; font-weight:600;' : '' }}">
              {{ $userLevel }}
            </small>
          </div>
        </div>
      </a>
    </li>

    <li><div class="dropdown-divider my-1"></div></li>

    <li>
      <a class="dropdown-item" href="{{ route('users.show', ['id' => $authUser->id]) }}">
        <i class="bx bx-user bx-md me-3"></i>
        <span>My Profile</span>
      </a>
    </li>

    <li>
      <a class="dropdown-item" href="{{ route('activity-logs.index') }}">
        <i class="bx bx-history bx-md me-3"></i>
        <span>Activity Logs</span>
      </a>
    </li>

    <li><div class="dropdown-divider my-1"></div></li>

    <li>
      <form action="{{ route('logout') }}" method="POST" style="display: inline;">
        @csrf
        <button type="submit" class="dropdown-item" style="width: 100%; text-align: left;">
          <i class="bx bx-power-off bx-md me-3"></i>
          <span>Log Out</span>
        </button>
      </form>
    </li>
  </ul>
</li>
@endauth
<!--/ User Dropdown -->
        </ul>
      </div>

      @if(!isset($navbarDetached))
        </div>
      @endif
  </nav>
  <!-- / Navbar -->

@auth
<script>
  (function () {
    const unreadBadge = document.getElementById('notification-unread-count');
    const notificationList = document.getElementById('notification-list');
    const markAllButton = document.getElementById('mark-all-notifications-read');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';

    if (!notificationList) {
      return;
    }

    const routes = {
      recent: '{{ route("notifications.recent") }}',
      readAll: '{{ route("notifications.read-all") }}',
      read: '{{ url("/notifications") }}'
    };

    const updateUnreadBadge = (count) => {
      if (!unreadBadge) {
        return;
      }

      if (count > 0) {
        unreadBadge.textContent = count > 99 ? '99+' : String(count);
        unreadBadge.classList.remove('d-none');
      } else {
        unreadBadge.classList.add('d-none');
      }

      if (markAllButton) {
        markAllButton.classList.toggle('d-none', count === 0);
      }
    };

    const renderNotifications = (notifications) => {
      if (!notifications.length) {
        notificationList.innerHTML = '<div class="px-4 py-4 text-center text-muted small">No notifications yet.</div>';
        return;
      }

      notificationList.innerHTML = notifications.map((notification) => {
        const unreadClass = notification.read_at ? '' : 'bg-label-primary';
        const fontWeight = notification.read_at ? 'fw-normal' : 'fw-semibold';
        const escapedTitle = String(notification.title || 'Notification')
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;');
        const escapedMessage = String(notification.message || '')
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;');

        return `
          <a href="${notification.action_url}" class="dropdown-item notification-item border-bottom py-3 px-4" data-notification-id="${notification.id}">
            <div class="d-flex align-items-start gap-3">
              <span class="badge ${unreadClass} rounded-circle" style="width: 10px; height: 10px; margin-top: 7px;"></span>
              <div class="flex-grow-1 overflow-hidden">
                <div class="${fontWeight} text-wrap">${escapedTitle}</div>
                <div class="text-muted small text-wrap mt-1">${escapedMessage}</div>
                <div class="text-muted smaller mt-2">${notification.created_at || ''}</div>
              </div>
            </div>
          </a>
        `;
      }).join('');

      notificationList.querySelectorAll('.notification-item').forEach((item) => {
        item.addEventListener('click', function () {
          const notificationId = this.getAttribute('data-notification-id');
          if (!notificationId) {
            return;
          }

          fetch(`${routes.read}/${notificationId}/read`, {
            method: 'POST',
            headers: {
              'X-CSRF-TOKEN': csrfToken,
              'Accept': 'application/json',
              'X-Requested-With': 'XMLHttpRequest'
            }
          }).catch(() => {});
        });
      });
    };

    const loadNotifications = async () => {
      try {
        const response = await fetch(routes.recent, {
          headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest'
          }
        });

        if (!response.ok) {
          throw new Error(`HTTP ${response.status}`);
        }

        const data = await response.json();
        updateUnreadBadge(data.unread_count || 0);
        renderNotifications(data.notifications || []);
      } catch (error) {
        notificationList.innerHTML = '<div class="px-4 py-4 text-center text-danger small">Failed to load notifications.</div>';
      }
    };

    if (markAllButton) {
      markAllButton.addEventListener('click', async function (event) {
        event.preventDefault();

        try {
          const response = await fetch(routes.readAll, {
            method: 'POST',
            headers: {
              'X-CSRF-TOKEN': csrfToken,
              'Accept': 'application/json',
              'X-Requested-With': 'XMLHttpRequest'
            }
          });

          if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
          }

          loadNotifications();
        } catch (error) {
          console.error('Failed to mark notifications as read:', error);
        }
      });
    }

    loadNotifications();
    setInterval(loadNotifications, 30000);
  })();
</script>
@endauth