@props([
    'name',
    'label' => null,
    'help' => null,
    'checked' => false,
    'required' => false,
])
@php $id = 'input-'.$name; @endphp
<div class="mb-4">
    <label for="{{ $id }}" class="mi-check">
        <input id="{{ $id }}" type="checkbox" name="{{ $name }}"
               {{ $attributes }}
               @if($checked || old($name)) checked @endif
               @if($required) required @endif
               @if($help) aria-describedby="{{ $id }}-help" @endif>
        {{ $label }}
    </label>
    @if($help)
        <p class="mi-help ms-[34px]" id="{{ $id }}-help">{{ $help }}</p>
    @endif
    @error($name)
        <p class="mi-error ms-[34px] mt-1" role="alert"><x-tabler-alert-circle class="mi-ic" /> {{ $message }}</p>
    @enderror
</div>
