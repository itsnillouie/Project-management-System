@props([
    'name' => '',
    'id' => '',
    'value' => '',
    'placeholder' => '',
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'rows' => 3,
    'cols' => null,
    'class' => '',
    'errorClass' => '',
    'onchange' => null,
    'oninput' => null,
    'onblur' => null,
    'onfocus' => null,
    'ariaLabel' => null,
    'ariaDescribedby' => null
])
@php
    $textareaId = $id ?: $name;
    $textareaClass = 'form-control';

    if ($class) {
        $textareaClass .= ' ' . $class;
    }

    if ($errorClass) {
        $textareaClass .= ' ' . $errorClass;
    }

    $attributes = $attributes->merge([
        'name' => $name,
        'id' => $textareaId,
        'class' => $textareaClass,
        'required' => $required,
        'disabled' => $disabled,
        'readonly' => $readonly,
        'rows' => $rows,
    ]);

    // Add optional attributes if they exist
    if ($placeholder) {
        $attributes = $attributes->merge(['placeholder' => $placeholder]);
    }
    if ($cols) {
        $attributes = $attributes->merge(['cols' => $cols]);
    }
    if ($onchange) {
        $attributes = $attributes->merge(['onchange' => $onchange]);
    }
    if ($oninput) {
        $attributes = $attributes->merge(['oninput' => $oninput]);
    }
    if ($onblur) {
        $attributes = $attributes->merge(['onblur' => $onblur]);
    }
    if ($onfocus) {
        $attributes = $attributes->merge(['onfocus' => $onfocus]);
    }
    if ($ariaLabel) {
        $attributes = $attributes->merge(['aria-label' => $ariaLabel]);
    }
    if ($ariaDescribedby) {
        $attributes = $attributes->merge(['aria-describedby' => $ariaDescribedby]);
    }
@endphp

<textarea {{ $attributes }}>{{ $value }}</textarea>

@error($name)
    <div class="invalid-feedback d-block">{{ $message }}</div>
@enderror
