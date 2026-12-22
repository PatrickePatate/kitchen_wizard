@props([
    'name',
    'label' => null,
    'help' => null,
    'value' => null,
    'required' => false,
    'options' => [],
])
@php
    $id = 'input-'.$name;
    $describedBy = trim(($help ? $id.'-help ' : '').($errors->has($name) ? $id.'-error' : ''));
@endphp
<div {{ $attributes->only('class')->class('mi-field mb-5') }}>
    @if($label)
        <label for="{{ $id }}" class="mi-label">{{ $label }}</label>
    @endif
    <div class="mi-select-wrap">
        <select id="{{ $id }}" class="mi-select" {{ $attributes->except('class') }} name="{{ $name }}"
                @if($required) required @endif
                @if($errors->has($name)) aria-invalid="true" @endif
                @if($describedBy) aria-describedby="{{ $describedBy }}" @endif>
            @foreach($options as $optionValue => $optionLabel)
                <option value="{{$optionValue}}" @selected(old($name, $value) == $optionValue)>{{$optionLabel}}</option>
            @endforeach
        </select>
        <x-tabler-chevron-down aria-hidden="true" />
    </div>
    @if($help)
        <p class="mi-help" id="{{ $id }}-help">{{ $help }}</p>
    @endif
    @error($name)
        <p class="mi-error" role="alert" id="{{ $id }}-error">
            <x-tabler-alert-circle class="mi-ic" /> {{ $message }}
        </p>
    @enderror
</div>
