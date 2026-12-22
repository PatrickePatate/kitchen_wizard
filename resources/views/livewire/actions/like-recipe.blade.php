<div>
    @if($recipe?->isLikedBy(auth()->user()))
        <button type="button" wire:click.debounce="unlike()" aria-label="{{ __('Remove from favorites') }}" aria-pressed="true" class="mi-iconbtn mi-iconbtn-solid">
            <x-tabler-heart-filled />
        </button>
    @else
        <button type="button" wire:click.debounce="like()" aria-label="{{ __('Add to favorites') }}" aria-pressed="false" class="mi-iconbtn mi-iconbtn-solid">
            <x-tabler-heart />
        </button>
    @endif
</div>
