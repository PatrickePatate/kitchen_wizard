@props([
    'type' => 'text',
    'name',
    'label' => null,
    'help' => null,
    'value' => null,
    'required' => false,
    'placeholder' => null,
])
@php
    $id = 'input-'.$name;
    $hasError = $errors->has($name);
    $describedBy = trim(($help ? $id.'-help ' : '').($hasError ? $id.'-error' : ''));
    $isPassword = $type === 'password';
@endphp
<div {{ $attributes->only('class')->class(['mi-field', 'mb-5' => $type !== 'hidden']) }} @if($isPassword) x-data="{ show: false }" @endif>
    @if($label)
        <label for="{{ $id }}" class="mi-label">
            {{ $label }}@if($required)<span class="mi-req" aria-hidden="true"> *</span>@endif
        </label>
    @endif
    <div @class(['mi-pass' => $isPassword])>
        <input id="{{ $id }}"
               @if($isPassword) :type="show ? 'text' : 'password'" type="password" @else type="{{ $type }}" @endif
               name="{{ $name }}"
               {{ $attributes->except('class') }}
               @if($placeholder) placeholder="{{ $placeholder }}" @endif
               @unless($isPassword) value="{{ old($name, $value) }}" @endunless
               @if($required) required aria-required="true" @endif
               @if($hasError) aria-invalid="true" @endif
               @if($describedBy) aria-describedby="{{ $describedBy }}" @endif
               class="mi-input">
        @if($isPassword)
            <button type="button" @click="show = !show" :aria-label="show ? '{{ __('Hide password') }}' : '{{ __('Show password') }}'">
                <x-tabler-eye x-show="!show" />
                <x-tabler-eye-off x-show="show" x-cloak />
            </button>
        @endif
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
