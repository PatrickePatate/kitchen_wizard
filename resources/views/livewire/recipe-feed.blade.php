@use(Carbon\Carbon)
@use(App\Services\WeatherService)
@use(App\MealTypeEnum)
<div class="max-w-3xl mx-auto px-4 sm:px-6 min-h-dvh">
    <!-- Feed header -->
    <div class="flex justify-between items-center pt-8 pb-5">
        <h1>
            <span class="font-heading text-2xl">{{__("Aujourd'hui")}}</span>
            <span class="block mt-1 text-ink-muted first-letter:uppercase">{{Carbon::now()->translatedFormat('l d F')}}</span>
        </h1>
        <div x-data="{popup: { open: false }}" @click.away="popup.open = false" @keydown.escape.window="popup.open = false"
             @mouseenter="popup.open = true" @mouseleave="popup.open = false" class="relative">
            <button type="button" @click="popup.open = true" :aria-expanded="popup.open" aria-label="{{ __('Weather') }}" class="rounded-full">
                <img src="{{WeatherService::getIcon()}}" alt="" class="h-16">
            </button>
            <div x-cloak x-transition x-show="popup.open"
                 class="bg-stat text-on-stat rounded-xl px-4 py-3 min-w-[200px] absolute z-20 top-full right-0 shadow-lg">
                <div class="font-medium">{{WeatherService::getCity()}}</div>
                <div class="text-sm text-stat-muted">{{WeatherService::getTemperature()}}</div>
            </div>
        </div>
    </div>

    <!-- Day selector -->
    <div class="flex flex-nowrap overflow-x-auto snap-x scroll-px-4 sm:scroll-px-0 gap-2 -mx-4 px-4 sm:mx-0 sm:px-0 pt-1 pb-3 [scrollbar-width:thin] [scrollbar-color:var(--line)_transparent]" role="group" aria-label="{{ __('Choose a day') }}">
        @foreach($lastWeekSelections as $prevSelection)
            @php $isActive = $selectionDay?->isSameDay($prevSelection->created_at); @endphp
            <button type="button" wire:click="selectDay('{{$prevSelection->created_at->format('Y-m-d')}}')" @if($isActive) aria-current="date" @endif
                    class="snap-start shrink-0 mi-btn mi-btn-sm {{ $isActive ? 'mi-btn-primary' : 'mi-btn-secondary' }}">
                @if($prevSelection->created_at->isToday())
                    {{__('Today')}}
                @elseif($prevSelection->created_at->isYesterday())
                    {{__('Yesterday')}}
                @else
                    {{$prevSelection->created_at->translatedFormat('D d M')}}
                @endif
            </button>
        @endforeach
    </div>

    <div wire:loading.remove wire:target="selectDay">
        @if(!is_null($selection))
            @php $allowRefresh = $selection->created_at->isSameDay(Carbon::today()); @endphp

            <button type="button" wire:click="addToShoppingList" wire:loading.attr="disabled" wire:target="addToShoppingList" @disabled($addedToShoppingList)
                    class="mi-btn mi-btn-secondary w-full mt-5">
                @if($addedToShoppingList)
                    <x-tabler-check class="mi-ic" /> {{ __('Dans ta liste de courses') }}
                @else
                    <x-tabler-shopping-cart-plus class="mi-ic" /> {{ __('Ajouter ces recettes à ma liste') }}
                @endif
            </button>

            @foreach([
                [MealTypeEnum::MAIN_COURSE, __('Plat Principal'), $main],
                [MealTypeEnum::STARTER, __('Entrée'), $starter],
                [MealTypeEnum::DESSERT, __('Dessert'), $dessert],
            ] as [$mealType, $mealLabel, $recipe])
                @if($recipe)
                    <section class="pt-10" wire:key="meal-{{ $mealType->name }}-{{ $recipe->id }}">
                        <h2 class="flex items-center gap-2 mb-4 font-medium uppercase tracking-wide text-sm">
                            @svg($mealType->getIcon(), ['class' => 'w-5 h-5', 'aria-hidden' => 'true'])
                            {{ $mealLabel }}
                        </h2>
                        <x-recipe-card :recipe="$recipe" :allow-refresh="$allowRefresh"/>
                    </section>
                @endif
            @endforeach
        @else
            <section class="text-center py-16">
                <h2 class="font-heading text-xl mb-3">{{__('No recipe suggestions found for today !')}}</h2>
                <p class="text-ink-muted mb-6">{{__('Suggestions are generated every day. Try another day, or come back a bit later.')}}</p>
                <a href="{{ route('search') }}" class="mi-btn mi-btn-primary">{{__('Search recipes')}}</a>
            </section>
        @endif
    </div>
    <div wire:loading.class.remove="hidden" wire:target="selectDay" class="hidden pt-10" role="status" aria-label="{{ __('Loading') }}">
        <div class="mi-skeleton rounded-full h-5 w-40 mb-4"></div>
        <div class="mi-skeleton aspect-16/10 w-full mb-4"></div>
        <div class="mi-skeleton rounded-full h-6 w-3/4"></div>
    </div>
</div>
