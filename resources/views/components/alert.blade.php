@props([
    /** @var 'info'|'warning'|'danger'|'success' $type  */
    'type' => 'info',
    'title' => null,
    'dismissible' => false,
    /** Remembers the dismissal in this browser under that key, for 30 days */
    'dismissKey' => null,
])
@php
    $icon = match ($type) {
        'warning' => 'tabler-exclamation-circle',
        'danger' => 'tabler-alert-triangle',
        'success' => 'tabler-check',
        default => 'tabler-info-circle',
    };
@endphp
<div {{ $attributes->class(['mi-alert', "mi-alert-{$type}", 'md:col-span-2']) }}
     role="{{ in_array($type, ['danger', 'warning']) ? 'alert' : 'status' }}"
     @if ($dismissible)
         x-data="{
            open: true,
            key: @js($dismissKey ? 'dismissed-'.$dismissKey : null),
            init() { try { this.open = !this.key || Date.now() > Number(localStorage.getItem(this.key) ?? 0); } catch (e) {} },
            dismiss() { this.open = false; try { this.key && localStorage.setItem(this.key, Date.now() + 30 * 24 * 3600 * 1000); } catch (e) {} },
         }"
         x-show="open" @if ($dismissKey) x-cloak @endif
     @endif>
    <span class="mi-badge" aria-hidden="true">{{ svg($icon) }}</span>
    <div class="mi-alert-body">
        <div class="mi-alert-text">
            @if ($title)
                <strong>{{ $title }}</strong><span>{{ $slot }}</span>
            @else
                {{ $slot }}
            @endif
        </div>
        {{ $action ?? '' }}
    </div>
    @if ($dismissible)
        <button type="button" class="mi-alert-close" @click="dismiss()" aria-label="Fermer"><x-tabler-x /></button>
    @endif
</div>
