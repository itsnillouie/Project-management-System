@props([
    'for' => '',
    'required' => false,
    'class' => 'form-label'
])
@php
    $labelClass = $class;
    if ($required) {
        $labelClass .= ' required';
    }

    $attributes = $attributes->merge([
        'for' => $for,
        'class' => $labelClass,
    ]);
@endphp
<label {{ $attributes }}>
    {{ $slot }}
    @if($required)
        <span class="text-danger">*</span>
    @endif
</label>
