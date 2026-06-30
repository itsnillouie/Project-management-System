@props([
    'type' => 'info',
    'dismissible' => true,
    'class' => ''
])
@php
    $alertClass = 'alert';

    // Add type-specific classes
    switch ($type) {
        case 'success':
            $alertClass .= ' alert-success';
            break;
        case 'danger':
        case 'error':
            $alertClass .= ' alert-danger';
            break;
        case 'warning':
            $alertClass .= ' alert-warning';
            break;
        case 'info':
        default:
            $alertClass .= ' alert-info';
            break;
    }

    // Add dismissible class if enabled
    if ($dismissible) {
        $alertClass .= ' alert-dismissible';
    }

    // Add custom class if provided
    if ($class) {
        $alertClass .= ' ' . $class;
    }

    // Set default icon based on type
    $icon = match ($type) {
        'success' => 'bx-check-circle',
        'danger', 'error' => 'bx-error-circle',
        'warning' => 'bx-error',
        'info' => 'bx-info-circle',
        default => 'bx-info-circle'
    };
@endphp
    
<div {{ $attributes->merge(['class' => $alertClass]) }} role="alert">
    <div class="d-flex align-items-center">
        <i class="bx {{ $icon }} me-2"></i>
<div class="flex-grow-1">
            {{ $slot }}
        </div>
        @if($dismissible)
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        @endif
    </div>
</div>
