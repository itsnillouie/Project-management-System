@props([
    'title' => '',
    'id' => null,
    'class' => '',
    'headerClass' => '',
    'bodyClass' => '',
    'footerClass' => ''
])

@php
    $cardClass = 'card';
    if ($class) {
        $cardClass .= ' ' . $class;
    }
    
    $headerClass = 'card-header ' . $headerClass;
    $bodyClass = 'card-body ' . $bodyClass;
    $footerClass = 'card-footer ' . $footerClass;
@endphp

<div {{ $attributes->merge(['class' => $cardClass]) }} @if($id) id="{{ $id }}" @endif>
    @if($title)
        <div class="{{ $headerClass }}">
            <h5 class="card-title m-0 me-2">{{ $title }}</h5>
        </div>
    @endif
    
    <div class="{{ $bodyClass }}">
        {{ $slot }}
    </div>
    
    @if(isset($footer))
        <div class="{{ $footerClass }}">
            {{ $footer }}
        </div>
    @endif
</div>
