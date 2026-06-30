@php
  $width = $width ?? 120;
  $withbg = $withbg ?? null;
@endphp

<div style="display: flex; justify-content: center; align-items: center;">
  <img 
    src="{{ asset('assets/img/download.svg') }}" 
    alt="App Logo"
    style="
      width: {{ $width }}px;
      height: auto;
      display: block;
      position: center;
    "
  />
  


</div>