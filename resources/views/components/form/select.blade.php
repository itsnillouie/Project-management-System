@props([
    'name' => '',
    'id' => '',
    'options' => [],
    'value' => '',
    'placeholder' => 'Select an option',
    'required' => false,
    'disabled' => false,
    'class' => '',
    'errorClass' => '',
    'onchange' => null,
    'onblur' => null,
    'onfocus' => null,
    'ariaLabel' => null,
    'ariaDescribedby' => null
])

@php
    $selectId = $id ?: $name;
    $selectClass = 'form-select';
    
    if ($class) {
        $selectClass .= ' ' . $class;
    }
    
    if ($errorClass) {
        $selectClass .= ' ' . $errorClass;
    }
    
    $attributes = $attributes->merge([
        'name' => $name,
        'id' => $selectId,
        'class' => $selectClass,
        'required' => $required,
        'disabled' => $disabled,
    ]);
    
    // Add optional attributes if they exist
    if ($onchange) {
        $attributes = $attributes->merge(['onchange' => $onchange]);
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

<select {{ $attributes }}>
    @if($placeholder)
        <option value="">{{ $placeholder }}</option>
    @endif
    
    @foreach($options as $option)
        @if(is_array($option))
            <option value="{{ $option['value'] }}" 
                    {{ $value == $option['value'] ? 'selected' : '' }}
                    {{ isset($option['disabled']) && $option['disabled'] ? 'disabled' : '' }}
                    {{ isset($option['data-color']) ? 'data-color="' . $option['data-color'] . '"' : '' }}>
                {{ $option['text'] }}
            </option>
        @else
            <option value="{{ $option }}" {{ $value == $option ? 'selected' : '' }}>
                {{ $option }}
            </option>
        @endif
    @endforeach
</select>

@error($name)
    <div class="invalid-feedback d-block">{{ $message }}</div>
@enderror
