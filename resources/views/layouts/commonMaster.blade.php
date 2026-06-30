<!DOCTYPE html>

<html class="light-style layout-menu-fixed" data-theme="theme-default" data-assets-path="{{ asset('/assets') . '/' }}" data-base-url="{{url('/')}}" data-framework="laravel" data-template="vertical-menu-laravel-template-free">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title>@yield('title') |  ITMS </title>

  <script>
    (function() {
      const darkClass = 'dark-mode';
      const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
      const storedTheme = localStorage.getItem('theme-mode');
      const html = document.documentElement;

      const shouldDark = storedTheme === 'dark' || (storedTheme === null && prefersDark);

      if (shouldDark) {
        html.classList.add(darkClass);
        html.removeAttribute('data-theme');
        html.setAttribute('data-theme', 'dark');
      } else {
        html.classList.remove(darkClass);
        html.removeAttribute('data-theme');
        html.setAttribute('data-theme', 'light');
      }
    })();
  </script>

  <style>
    html.dark-mode body,
    html[data-theme='dark'] body {
      background-color: #0d1b2a !important;
      color: #d4e8f0 !important;
    }

    html.dark-mode .layout-wrapper,
    html[data-theme='dark'] .layout-wrapper {
      background-color: #0d1b2a !important;
    }

    html.dark-mode .card,
    html[data-theme='dark'] .card {
      background-color: #132d44 !important;
      border-color: rgba(84, 153, 255, 0.15) !important;
      color: #d4e8f0 !important;
    }
  </style>
  <meta name="description" content="{{ config('variables.templateDescription') ? config('variables.templateDescription') : '' }}" />
  <meta name="keywords" content="{{ config('variables.templateKeyword') ? config('variables.templateKeyword') : '' }}">
  <!-- laravel CRUD token -->
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <!-- Canonical SEO -->
  <link rel="canonical" href="{{ config('variables.productPage') ? config('variables.productPage') : '' }}">
  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/download.svg') }}" />


  <!-- Include Styles -->
  @include('layouts/sections/styles')

  <!-- Include Scripts for customizer, helper, analytics, config -->
  @include('layouts/sections/scriptsIncludes')
</head>

<body>

  <!-- Layout Content -->
  @yield('layoutContent')
  <!--/ Layout Content -->

  

  <!-- Include Scripts -->
  @include('layouts/sections/scripts')

  <!-- Page-level modals (rendered at body level to avoid transform stacking context clipping) -->
  @stack('modals')

</body>

</html>
