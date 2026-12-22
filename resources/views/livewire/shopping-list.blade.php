<div>
    <form wire:submit="addItem" class="mb-6">
        <div class="flex gap-2">
            <label for="new-item" class="sr-only">{{ __('Ajouter un article') }}</label>
            <input id="new-item" type="text" wire:model="newItem" maxlength="100" autocomplete="off" enterkeyhint="done"
                   placeholder="{{ __('Ajouter un article : pain, lessive…') }}" class="mi-input min-w-0"
                   @error('newItem') aria-invalid="true" aria-describedby="new-item-error" @enderror>
            <button type="submit" class="mi-iconbtn shrink-0 bg-primary text-ink-inverse hover:bg-primary-hover" aria-label="{{ __('Ajouter') }}" wire:loading.attr="disabled" wire:target="addItem">
                <x-tabler-plus />
            </button>
        </div>
        @error('newItem')
            <p id="new-item-error" class="mi-error mt-2" role="alert"><x-tabler-alert-circle class="mi-ic" /> {{ $message }}</p>
        @enderror
    </form>

    @if($recipes->isEmpty() && $total === 0)
        <x-alert type="info" :title="__('Ta liste de courses est vide')">
            {{ __('Ajoute une recette avec le bouton panier, ses ingrédients arriveront ici. Tu peux aussi noter un article ci-dessus.') }}
            <x-slot name="action">
                <a href="{{ route('home') }}" class="mi-btn mi-btn-primary mi-btn-sm">{{ __('Voir les suggestions') }}</a>
            </x-slot>
        </x-alert>
    @else
        <div class="mi-stat w-full mb-8">
            <div class="flex items-end gap-2">
                <span class="mi-stat-num">{{ $toBuyCount }}</span>
                <span class="mi-stat-unit">{{ $toBuyCount === 0 ? __('Tout est dans le panier') : trans_choice('article à prendre|articles à prendre', $toBuyCount) }}</span>
                <div class="ms-auto self-start" x-data="{
                        text: @js($shareText),
                        async share() {
                            if (navigator.share) { try { await navigator.share({ text: this.text }); } catch (e) {} return; }
                            try { await navigator.clipboard.writeText(this.text); $dispatch('toast', { message: @js(__('Liste copiée')), type: 'success' }); } catch (e) {}
                        }
                     }" wire:key="share-{{ md5($shareText) }}">
                    @if($toBuyCount > 0)
                        <button type="button" @click="share()" class="mi-iconbtn mi-iconbtn-on-nav" aria-label="{{ __('Partager la liste') }}" title="{{ __('Partager la liste') }}">
                            <x-tabler-share-2 />
                        </button>
                    @endif
                </div>
            </div>
            <div class="h-1.5 rounded-full bg-stat-line overflow-hidden" role="progressbar" aria-label="{{ __('Avancement des courses') }}"
                 aria-valuemin="0" aria-valuemax="{{ $total }}" aria-valuenow="{{ $total - $toBuyCount }}">
                <div class="h-full rounded-full bg-on-stat transition-[width] duration-300" style="width: {{ $total ? round(($total - $toBuyCount) / $total * 100) : 0 }}%"></div>
            </div>
        </div>

        @if($recipes->isNotEmpty())
            <section class="mb-8" aria-labelledby="list-recipes">
                <h2 id="list-recipes" class="font-semibold mb-1">{{ __('Recettes prévues') }}</h2>
                <ul>
                    @foreach($recipes as $entry)
                        <li wire:key="recipe-{{ $entry->recipe_id }}" class="flex items-center gap-2 py-2 border-b last:border-0">
                            <a href="{{ route('recipe', ['recipe' => $entry->recipe]) }}" class="grow min-w-0 text-sm font-medium hover:underline">{{ $entry->recipe->title }}</a>
                            @if($servings = $entry->effectiveServings())
                                <div class="flex items-center shrink-0" role="group" aria-label="{{ __('Nombre de personnes pour :recipe', ['recipe' => $entry->recipe->title]) }}">
                                    <button type="button" class="mi-iconbtn w-9 h-9" wire:click="setServings({{ $entry->recipe_id }}, {{ $servings - 1 }})" @disabled($servings <= 1) wire:loading.attr="disabled" wire:target="setServings" aria-label="{{ __('Une personne de moins') }}"><x-tabler-minus class="mi-ic" /></button>
                                    <span class="flex items-center gap-1 text-sm font-semibold tabular-nums"><x-tabler-users class="mi-ic text-ink-muted" aria-hidden="true" />{{ $servings }}</span>
                                    <button type="button" class="mi-iconbtn w-9 h-9" wire:click="setServings({{ $entry->recipe_id }}, {{ $servings + 1 }})" wire:loading.attr="disabled" wire:target="setServings" aria-label="{{ __('Une personne de plus') }}"><x-tabler-plus class="mi-ic" /></button>
                                </div>
                            @endif
                            <button type="button" wire:click="removeRecipe({{ $entry->recipe_id }})" class="mi-iconbtn w-9 h-9 shrink-0 text-ink-muted" aria-label="{{ __('Retirer :recipe de la liste', ['recipe' => $entry->recipe->title]) }}">
                                <x-tabler-x class="mi-ic" />
                            </button>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        @foreach($aisles as ['aisle' => $aisle, 'items' => $items])
            <section class="mb-7" wire:key="aisle-{{ $aisle->value }}" aria-labelledby="aisle-{{ $aisle->value }}">
                <h2 id="aisle-{{ $aisle->value }}" class="flex items-center gap-2 mb-1 text-sm font-semibold text-ink-muted">
                    @svg($aisle->getIcon(), ['class' => 'w-[18px] h-[18px]', 'aria-hidden' => 'true']) {{ $aisle->getLabel() }}
                </h2>
                <ul>
                    @foreach($items as $item)
                        <x-shopping-list-item :item="$item" />
                    @endforeach
                </ul>
            </section>
        @endforeach

        @if($picked->isNotEmpty())
            <details class="mb-8 rounded-xl bg-surface-muted px-4" wire:key="picked" wire:ignore.self>
                <summary class="flex items-center gap-2 min-h-11 py-3 text-sm font-semibold cursor-pointer list-none [&::-webkit-details-marker]:hidden">
                    <x-tabler-check class="mi-ic" aria-hidden="true" /> {{ __('Dans le panier') }} ({{ $picked->count() }})
                    <x-tabler-chevron-down class="mi-ic ms-auto transition-transform in-open:rotate-180" aria-hidden="true" />
                </summary>
                <ul class="pb-2">
                    @foreach($picked as $item)
                        <x-shopping-list-item :item="$item" />
                    @endforeach
                </ul>
            </details>
        @endif

        <button type="button" wire:click="clear" wire:confirm="{{__('Vider toute la liste, recettes et articles compris ?')}}" class="mi-btn mi-btn-secondary w-full">
            <x-tabler-trash class="mi-ic" /> {{__('Vider la liste')}}
        </button>
    @endif
</div>
