<div>
    @if($recipe?->isInShoppingListOf(auth()->user()))
        <button type="button" wire:click.debounce="remove()" aria-pressed="true" aria-label="{{ __('Remove from shopping list') }}" class="mi-iconbtn mi-iconbtn-solid">
            <x-tabler-shopping-cart-filled />
        </button>
    @else
        {{-- On the recipe page, the number of servings chosen there follows the recipe into the list --}}
        <button type="button" @click="$wire.add($store.servings?.chosen ?? null)" wire:loading.attr="disabled" aria-pressed="false" aria-label="{{ __('Add to shopping list') }}" class="mi-iconbtn mi-iconbtn-solid">
            <x-tabler-shopping-cart-plus />
        </button>
    @endif
</div>
