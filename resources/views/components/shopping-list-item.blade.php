@props(['item'])
@php
    $toggle = $item['id'] !== null
        ? 'toggleCustomItem('.$item['id'].')'
        : 'toggleItem('.\Illuminate\Support\Js::from($item['key']).')';
@endphp
{{-- The box reacts to the tap right away, and goes back if the server could not be reached (bad network in the shop) --}}
<li x-data="{ checked: @js($item['checked']), toggle() { this.checked = !this.checked; $wire.{{ $toggle }}.catch(() => this.checked = !this.checked); } }"
    wire:key="item-{{ md5($item['key'].($item['checked'] ? '1' : '0').$item['quantity_text']) }}"
    class="flex items-center border-b last:border-0">
    <label class="grow min-w-0 flex items-start gap-3 py-3 cursor-pointer mi-check">
        <input type="checkbox" :checked="checked" @change="toggle()" @checked($item['checked']) class="mt-px">
        <span class="grow min-w-0" :class="checked && 'text-ink-muted'">
            <span class="flex justify-between gap-3">
                <span class="text-base first-letter:uppercase" :class="checked && 'line-through'">{{ $item['label'] }}</span>
                @if($item['quantity_text'] !== '')
                    <span class="shrink-0 max-w-1/2 text-end font-semibold tabular-nums">{{ $item['quantity_text'] }}</span>
                @endif
            </span>
            @if($item['already_picked'])
                <span class="block mt-0.5 text-xs font-medium">{{ __('La quantité a changé : tu avais pris :quantity', ['quantity' => $item['already_picked']]) }}</span>
            @endif
            @if($item['recipe_titles'])
                <span class="block mt-0.5 text-xs font-normal text-ink-muted truncate">{{ implode(', ', $item['recipe_titles']) }}</span>
            @endif
        </span>
    </label>
    @if($item['id'] !== null)
        <button type="button" wire:click="removeCustomItem({{ $item['id'] }})" class="mi-iconbtn w-9 h-9 shrink-0 text-ink-muted" aria-label="{{ __('Supprimer :item', ['item' => $item['label']]) }}">
            <x-tabler-x class="mi-ic" />
        </button>
    @endif
</li>
