@use(Carbon\Carbon)
@use(App\DietEnum)
@use(App\MealTypeEnum)
@use(App\MealDifficultyEnum)
@use(App\RecipeDurationEnum)
@extends('layouts.app')
@section('title', __('Search').' - '.config('app.name'))
@section('content')
    @php
        $hasAdvancedFilters = $difficulty || $duration;
        $hasAnyFilter = $diet || $mealType || $difficulty || $duration;
        $baseParams = ['query' => request('query')];
    @endphp
    <div class="max-w-5xl mx-auto px-4 sm:px-6 pt-6 min-h-dvh">
        <div x-data="{filtersOpen: {{ $hasAdvancedFilters ? 'true' : 'false' }}}" class="pb-2">
            @if(request('query'))
                <div class="flex items-center gap-2 pb-3 text-sm text-ink-muted">
                    <span>{{__('Résultats pour')}}</span>
                    <span class="font-semibold text-ink">« {{ request('query') }} »</span>
                    <a href="{{route('search', array_filter(array_merge($baseParams, ['query' => null, 'diet' => $diet, 'meal_type' => $mealType, 'difficulty' => $difficulty, 'duration' => $duration])))}}"
                       class="inline-flex items-center text-ink-muted hover:text-ink" title="{{__('Effacer la recherche')}}">
                        @svg('tabler-x', ['class' => 'w-4 h-4'])
                    </a>
                </div>
            @endif

            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-semibold uppercase tracking-wide text-ink-muted w-full sm:w-28 shrink-0">{{__('Régime')}}</span>
                <a href="{{route('search', array_filter(array_merge($baseParams, ['meal_type' => $mealType, 'difficulty' => $difficulty, 'duration' => $duration])))}}"
                   class="mi-btn mi-btn-sm {{ !$diet ? 'mi-btn-primary' : 'mi-btn-secondary' }}">
                    {{__('Tous')}}
                </a>
                @foreach(DietEnum::cases() as $case)
                    <a href="{{route('search', array_filter(array_merge($baseParams, ['diet' => $case->value, 'meal_type' => $mealType, 'difficulty' => $difficulty, 'duration' => $duration])))}}"
                       class="mi-btn mi-btn-sm {{ $diet === $case->value ? 'mi-btn-primary' : 'mi-btn-secondary' }}">
                        @svg($case->getIcon(), ['class' => 'w-4 h-4'])
                        {{ $case->getLabel() }}
                    </a>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center gap-2 pt-3">
                <span class="text-xs font-semibold uppercase tracking-wide text-ink-muted w-full sm:w-28 shrink-0">{{__('Type de plat')}}</span>
                <a href="{{route('search', array_filter(array_merge($baseParams, ['diet' => $diet, 'difficulty' => $difficulty, 'duration' => $duration])))}}"
                   class="mi-btn mi-btn-sm {{ !$mealType ? 'mi-btn-primary' : 'mi-btn-secondary' }}">
                    {{__('Tous types')}}
                </a>
                @foreach(MealTypeEnum::cases() as $case)
                    <a href="{{route('search', array_filter(array_merge($baseParams, ['diet' => $diet, 'meal_type' => $case->value, 'difficulty' => $difficulty, 'duration' => $duration])))}}"
                       class="mi-btn mi-btn-sm {{ $mealType === $case->value ? 'mi-btn-primary' : 'mi-btn-secondary' }}">
                        @svg($case->getIcon(), ['class' => 'w-4 h-4'])
                        {{ ucfirst($case->value) }}
                    </a>
                @endforeach
            </div>

            <div class="flex items-center justify-between pt-3">
                <button type="button" @click="filtersOpen = !filtersOpen"
                        class="mi-btn mi-btn-sm {{ $hasAdvancedFilters ? 'mi-btn-primary' : 'mi-btn-ghost' }}">
                    @svg('tabler-adjustments-horizontal', ['class' => 'w-4 h-4'])
                    {{__('Plus de filtres')}}
                    @if($hasAdvancedFilters)
                        <span class="inline-flex items-center justify-center w-4 h-4 text-[10px] rounded-full bg-ink-inverse text-primary">
                            {{ ($difficulty ? 1 : 0) + ($duration ? 1 : 0) }}
                        </span>
                    @endif
                    @svg('tabler-chevron-down', ['class' => 'w-4 h-4 transition-transform', 'x-bind:class' => "filtersOpen ? 'rotate-180' : ''"])
                </button>

                @if($hasAnyFilter)
                    <a href="{{route('search', array_filter($baseParams))}}" class="text-sm text-ink-muted underline hover:text-ink">
                        {{__('Réinitialiser les filtres')}}
                    </a>
                @endif
            </div>

            <div x-cloak x-show="filtersOpen" x-transition class="pt-3 space-y-3">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1 text-xs font-semibold uppercase tracking-wide text-ink-muted w-full sm:w-28 shrink-0">
                        @svg('tabler-chef-hat', ['class' => 'w-4 h-4'])
                        {{__('Difficulté')}}
                    </span>
                    <a href="{{route('search', array_filter(array_merge($baseParams, ['diet' => $diet, 'meal_type' => $mealType, 'duration' => $duration])))}}"
                       class="mi-btn mi-btn-sm {{ !$difficulty ? 'mi-btn-primary' : 'mi-btn-secondary' }}">
                        {{__('Toutes')}}
                    </a>
                    @foreach(MealDifficultyEnum::cases() as $case)
                        <a href="{{route('search', array_filter(array_merge($baseParams, ['diet' => $diet, 'meal_type' => $mealType, 'difficulty' => $case->value, 'duration' => $duration])))}}"
                           class="mi-btn mi-btn-sm {{ $difficulty === $case->value ? 'mi-btn-primary' : 'mi-btn-secondary' }}">
                            {{ $case->getLabel() }}
                        </a>
                    @endforeach
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1 text-xs font-semibold uppercase tracking-wide text-ink-muted w-full sm:w-28 shrink-0">
                        @svg('tabler-clock', ['class' => 'w-4 h-4'])
                        {{__('Durée totale')}}
                    </span>
                    <a href="{{route('search', array_filter(array_merge($baseParams, ['diet' => $diet, 'meal_type' => $mealType, 'difficulty' => $difficulty])))}}"
                       class="mi-btn mi-btn-sm {{ !$duration ? 'mi-btn-primary' : 'mi-btn-secondary' }}">
                        {{__('Toutes')}}
                    </a>
                    @foreach(RecipeDurationEnum::cases() as $case)
                        <a href="{{route('search', array_filter(array_merge($baseParams, ['diet' => $diet, 'meal_type' => $mealType, 'difficulty' => $difficulty, 'duration' => $case->value])))}}"
                           class="mi-btn mi-btn-sm {{ $duration === $case->value ? 'mi-btn-primary' : 'mi-btn-secondary' }}">
                            {{ $case->getLabel() }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
        <!-- Results -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-12 pt-8">
            @foreach($recipes as $recipe)
                <x-recipe-card :allow-refresh="false" :recipe="$recipe" />
            @endforeach
            @if($recipes?->isEmpty())
                <x-alert type="info" :title="__('Aucune recette trouvée')">
                    {{ $hasAnyFilter ? __('Essaie avec moins de filtres.') : __('Essaie avec un autre mot, par exemple un seul ingrédient.') }}
                    @if($hasAnyFilter)
                        <x-slot name="action">
                            <a href="{{route('search', array_filter($baseParams))}}" class="mi-btn mi-btn-primary mi-btn-sm">{{__('Réinitialiser les filtres')}}</a>
                        </x-slot>
                    @endif
                </x-alert>
            @endif
        </div>
        <div class="mt-10">
            {{ $recipes->links('pagination::tailwind') }}
        </div>
    </div>
@endsection
