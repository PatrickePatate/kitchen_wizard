@props([
    'message' => '',
])
{{-- The message is printed as HTML: never pass it anything typed by a user. --}}
<span x-data="{ visible: false }" @mouseenter="visible = true" @mouseleave="visible = false" @keydown.escape="visible = false"
    {{ $attributes->class('mi-tip') }}>
    <span x-show="visible" x-cloak x-transition.opacity role="tooltip" class="mi-tip-bubble normal-case tracking-normal">{!! $message !!}</span>
    <button type="button" @focus="visible = true" @blur="visible = false" @click="visible = true" aria-label="{{ strip_tags(str_replace('<br>', ' ', $message)) }}" class="flex rounded-full cursor-help">
        {{ $slot }}
    </button>
</span>
