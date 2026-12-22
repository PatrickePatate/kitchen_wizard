@props([
    'type' => 'submit',
    'name' => null,
    /** @var 'primary'|'secondary'|'ghost' */
    'variant' => 'primary',
    'label' => null,
    'icon' => null,
])
<button type="{{ $type }}" {{ $attributes->class(['mi-btn', 'mi-btn-'.$variant]) }}>
    @if($icon) @svg($icon, ['class' => 'mi-ic', 'aria-hidden' => 'true']) @endif {{ __($label ?? '') }}
</button>
