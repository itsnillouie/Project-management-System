<!-- BEGIN: Theme CSS-->
<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet">

@vite(['resources/assets/vendor/fonts/boxicons.scss'])

<!-- Core CSS -->
@vite([
  'resources/assets/vendor/scss/core.scss',
  'resources/assets/vendor/scss/theme-default.scss',
  'resources/assets/css/demo.css'
])

<!-- Vendor Styles -->
@vite(['resources/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.scss'])
@yield('vendor-style')

<style>
  .bg-menu-theme .menu-inner-shadow {
    background: none !important;
  }

  .bg-menu-theme .menu-sub > .menu-item.active > .menu-link:not(.menu-toggle) {
    background-color: rgba(105, 108, 255, 0.16) !important;
    color: #696cff !important;
  }

  .bg-menu-theme .menu-sub > .menu-item.active > .menu-link:not(.menu-toggle)::before {
    background-color: #696cff !important;
    border: 3px solid rgba(105, 108, 255, 0.16) !important;
  }
 </style>

<!-- Page Styles -->
@yield('page-style')
