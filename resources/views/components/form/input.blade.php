@props([
    'type' => 'text',
    'name' => '',
    'id' => '',
    'value' => '',
    'placeholder' => '',
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'class' => '',
    'errorClass' => '',
    'min' => null,
    'max' => null,
    'step' => null,
    'onchange' => null,
    'oninput' => null,
    'onclick' => null,
    'onblur' => null,
    'onfocus' => null,
    'autocomplete' => null,
    'pattern' => null,
    'title' => null,
    'ariaLabel' => null,
    'ariaDescribedby' => null
])
@php
    $inputId = $id ?: $name;
    $inputClass = 'form-control';

    if ($class) {
        $inputClass .= ' ' . $class;
    }

    if ($errorClass) {
        $inputClass .= ' ' . $errorClass;
    }

    $attributes = $attributes->merge([
        'type' => $type,
        'name' => $name,
        'id' => $inputId,
        'value' => $value,
        'class' => $inputClass,
        'required' => $required,
        'disabled' => $disabled,
        'readonly' => $readonly,
    ]);

    // Add optional attributes if they exist
    if ($placeholder) {
        $attributes = $attributes->merge(['placeholder' => $placeholder]);
    }
    if ($min !== null) {
        $attributes = $attributes->merge(['min' => $min]);
    }
    if ($max !== null) {
        $attributes = $attributes->merge(['max' => $max]);
    }
    if ($step !== null) {
        $attributes = $attributes->merge(['step' => $step]);
    }
    if ($onchange) {
        $attributes = $attributes->merge(['onchange' => $onchange]);
    }
    if ($oninput) {
        $attributes = $attributes->merge(['oninput' => $oninput]);
    }
    if ($onclick) {
        $attributes = $attributes->merge(['onclick' => $onclick]);
    }
    if ($onblur) {
        $attributes = $attributes->merge(['onblur' => $onblur]);
    }
    if ($onfocus) {
        $attributes = $attributes->merge(['onfocus' => $onfocus]);
    }
    if ($autocomplete) {
        $attributes = $attributes->merge(['autocomplete' => $autocomplete]);
    }
    if ($pattern) {
        $attributes = $attributes->merge(['pattern' => $pattern]);
    }
    if ($title) {
        $attributes = $attributes->merge(['title' => $title]);
    }
    if ($ariaLabel) {
        $attributes = $attributes->merge(['aria-label' => $ariaLabel]);
    }
    if ($ariaDescribedby) {
        $attributes = $attributes->merge(['aria-describedby' => $ariaDescribedby]);
    }
@endphp

<input {{ $attributes }}>

@error($name)
    <div class="invalid-feedback d-block">{{ $message }}</div>
@enderror
