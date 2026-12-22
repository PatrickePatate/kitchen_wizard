@extends('layouts.app')
@section('meta')
    <meta property="og:title" content="{{$recipe->title}}" />
    <meta property="og:url" content="{{$recipe->url}}" />
    <meta property="og:image" content="{{ $recipe->main_picture_url }}" />
@endsection
@section('title', $recipe->title. ' - '.config('app.name'))
@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 pt-6">
        <div class="flex items-center justify-between gap-2 mb-5">
            <a href="{{route('home')}}" class="mi-btn mi-btn-secondary mi-btn-sm">
                <x-tabler-arrow-left class="mi-ic" aria-hidden="true" /> {{__('Retour')}}
            </a>
            @if(auth()->check())
                <x-dialog :label="__('Partager la recette')">
                    <x-slot name="button" class="mi-btn mi-btn-secondary mi-btn-sm">
                        <x-tabler-share class="mi-ic" /> {{ __('Partager') }}
                    </x-slot>
                    <x-slot name="title">{{ __('Partager la recette') }}</x-slot>
                    <x-share-link :url="route('recipe.api.share', ['recipe' => $recipe])">
                        {{ __('Envoie ce lien pour faire découvrir la recette') }} <strong class="font-semibold">{{$recipe->title}}</strong>.
                    </x-share-link>
                </x-dialog>
            @endif
        </div>

        @if(!auth()->check() && isset($share))
            <x-alert class="mb-6">
                {{ __('Cette recette a été partagée avec toi par') }} <strong class="inline!">{{$share->sharer?->name}}</strong>.
            </x-alert>
        @endif

        <p class="flex items-center gap-2 mb-4 font-medium uppercase tracking-wide text-sm">
            @if($recipe->meal_type)
                @svg($recipe->meal_type->getIcon(), ['class' => 'w-5 h-5', 'aria-hidden' => 'true'])
                {{$recipe->meal_type}}
            @endif
        </p>

        <x-recipe-card class="mb-8" :recipe="$recipe" :carousel="true" :allowRefresh="false" :clickable="false"/>

        <dl class="grid grid-cols-3 gap-2 mb-10 text-center">
            @foreach([[__('Préparation'),'prep','tabler-tools-kitchen-2'],[__('Cuisson'),'cook','tabler-flame'],[__('Repos'),'rest_time','tabler-zzz']] as [$timeLabel, $timeKey, $timeIcon])
                <div class="bg-surface-muted rounded-xl px-2 py-4 flex flex-col items-center gap-1">
                    @svg($timeIcon, ['class' => 'w-5 h-5', 'aria-hidden' => 'true'])
                    <dt class="text-xs text-ink-muted">{{ $timeLabel }}</dt>
                    <dd class="font-semibold text-sm sm:text-base">{{ $recipe->times[$timeKey] ?? '-' }}</dd>
                </div>
            @endforeach
        </dl>

        <section x-data="ingredients" class="mb-10" aria-labelledby="ingredients-title">
            <div class="flex items-center justify-between gap-3 mb-3">
                <h2 id="ingredients-title" class="mi-stepper-label"><x-tabler-apple class="w-5 h-5" aria-hidden="true" />{{ __('Ingrédients') }}</h2>
                <div class="flex items-center gap-1" role="group" aria-label="{{__('Servings')}}">
                    <button type="button" class="mi-iconbtn bg-surface-muted w-9 h-9" aria-label="{{__('Fewer servings')}}" @click="setServings(servings - 1)" :disabled="servings <= 1"><x-tabler-minus class="mi-ic" /></button>
                    <span class="min-w-20 text-center text-sm font-semibold tabular-nums" aria-live="polite" x-text="servings + (servings > 1 ? ' {{ __('personnes') }}' : ' {{ __('personne') }}')"></span>
                    <button type="button" class="mi-iconbtn bg-surface-muted w-9 h-9" aria-label="{{__('More servings')}}" @click="setServings(servings + 1)"><x-tabler-plus class="mi-ic" /></button>
                </div>
            </div>
            <ul class="sm:columns-2 gap-x-10">
                <template x-for="ing in ingredients" :key="ing.label">
                    <li class="flex justify-between gap-4 py-2.5 border-b break-inside-avoid">
                        <span class="first-letter:uppercase" x-text="ing.label"></span>
                        <span class="shrink-0 font-semibold" x-text="ing.quantity == 0 ? '' : (ing.new_quantity || ing.quantity_text)"></span>
                    </li>
                </template>
            </ul>
        </section>

        @if($recipe->utensils)
            <details class="group mb-10 rounded-xl bg-surface-muted px-4">
                <summary class="flex items-center justify-between min-h-11 py-3 cursor-pointer list-none [&::-webkit-details-marker]:hidden">
                    <h2 class="mi-stepper-label"><x-tabler-grill-fork class="w-5 h-5" aria-hidden="true" />{{ __('Ustensiles') }}</h2>
                    <x-tabler-chevron-down class="w-5 h-5 transition-transform group-open:rotate-180" aria-hidden="true" />
                </summary>
                <ul class="flex flex-wrap gap-2 pb-4">
                    @foreach($recipe->utensils as $utensil)
                        <li class="bg-surface-raised rounded-full px-3 py-1.5 text-sm first-letter:uppercase">{{$utensil['label']}}</li>
                    @endforeach
                </ul>
            </details>
        @endif

        @if($recipe->steps)
            <section id="steps" class="mi-stepper max-w-none p-0 mb-12" x-data="steps({{ count($recipe->steps) }}, 'recipe-{{ $recipe->id }}-steps')" aria-labelledby="steps-title">
                <div class="mi-stepper-head">
                    <h2 id="steps-title" class="mi-stepper-label"><x-tabler-cooker class="w-5 h-5" aria-hidden="true" />{{ __('Préparation') }}</h2>
                    <div class="mi-seg md:hidden" role="group" aria-label="{{ __('Affichage des étapes') }}">
                        <button type="button" @click="mode = 'step'" :aria-pressed="mode === 'step'">{{ __('Pas à pas') }}</button>
                        <button type="button" @click="mode = 'all'" :aria-pressed="mode === 'all'">{{ __('Tout voir') }}</button>
                    </div>
                </div>

                {{-- Phone, one step at a time --}}
                <div class="md:hidden" x-show="mode === 'step'" x-cloak>
                    <div class="mi-progress mb-4" role="group" aria-label="{{ __('Progression') }}">
                        @foreach($recipe->steps as $step)
                            <button type="button" @click="current = {{ $loop->index }}" :class="done[{{ $loop->index }}] && 'is-done'"
                                    :aria-current="current === {{ $loop->index }} ? 'step' : false" aria-label="{{ __('Aller à l\'étape :n', ['n' => $loop->iteration]) }}"></button>
                        @endforeach
                    </div>
                    <div aria-live="polite">
                        @foreach($recipe->steps as $step)
                            <template x-if="current === {{ $loop->index }}">
                                <article class="mi-step-card mi-step-fade">
                                    <div class="flex items-center justify-between">
                                        <span class="mi-step-count">{{ __('Étape :n sur :total', ['n' => $loop->iteration, 'total' => $loop->count]) }}</span>
                                        <span class="mi-step-num" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                                    </div>
                                    {{-- Most recipes only have "Étape 1" as a heading, already said just above --}}
                                    @if(!preg_match('/^étape\s*\d*$/iu', trim($step['heading'] ?? '')))
                                        <h3 class="mi-step-title">{{ $step['heading'] }}</h3>
                                    @endif
                                    <p class="mi-step-text">{{ $step['text'] }}</p>
                                </article>
                            </template>
                        @endforeach
                    </div>
                    <div class="mi-step-nav mt-4">
                        <button type="button" class="mi-btn mi-btn-secondary" @click="current--" :disabled="current === 0" aria-label="{{ __('Étape précédente') }}"><x-tabler-arrow-left class="mi-ic" /></button>
                        <button type="button" class="mi-btn mi-btn-primary mi-btn-arrow" @click="next()">
                            <span x-text="current === total - 1 ? @js(__('Terminer')) : @js(__('Suivant'))"></span>
                            <span class="mi-dot"><x-tabler-arrow-right x-show="current < total - 1" /><x-tabler-check x-show="current === total - 1" x-cloak /></span>
                        </button>
                    </div>
                </div>

                {{-- Every step at once: always on a large screen, on demand on a phone --}}
                <ol class="mi-steps md:flex!" x-show="mode === 'all'" x-cloak>
                    @foreach($recipe->steps as $step)
                        <li id="step-{{$loop->iteration}}" class="scroll-mt-4" :class="{ 'is-done': done[{{ $loop->index }}], 'is-current': current === {{ $loop->index }} && !done[{{ $loop->index }}] && started }">
                            <button type="button" class="mi-step-check" @click="toggle({{ $loop->index }})" :aria-pressed="done[{{ $loop->index }}]" aria-label="{{ __('Mark step :n as done', ['n' => $loop->iteration]) }}">
                                <span x-show="!done[{{ $loop->index }}]">{{$loop->iteration}}</span>
                                <x-tabler-check x-show="done[{{ $loop->index }}]" x-cloak class="mi-ic" />
                            </button>
                            <div class="grow">
                                <div class="flex items-start justify-between gap-2">
                                    <h4>{{$step['heading']}}</h4>
                                    @if(auth()->check())
                                        <x-dialog :label="__('Partager l\'étape :n', ['n' => $loop->iteration])">
                                            <x-slot name="button" class="mi-iconbtn w-8 h-8 text-ink-muted [@media(hover:hover)]:[li:not(:hover)_&:not(:focus-visible)]:opacity-0">
                                                <x-tabler-share-2 class="mi-ic" />
                                            </x-slot>
                                            <x-slot name="title">{{ __('Partager l\'étape') }}</x-slot>
                                            <x-share-link :url="route('recipe.api.share', ['recipe' => $recipe])" :suffix="'#step-'.$loop->iteration">
                                                {{ __('Le lien ouvre la recette directement à cette étape :') }} <strong class="font-semibold">{{$step['heading']}}</strong>.
                                            </x-share-link>
                                        </x-dialog>
                                    @endif
                                </div>
                                <p class="md:text-base">{{$step['text']}}</p>
                                <button type="button" class="mi-step-go md:hidden" x-show="!done[{{ $loop->index }}]" @click="current = {{ $loop->index }}; mode = 'step'">{{ __('Reprendre ici en pas à pas') }}</button>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </section>
        @endif

        @if($recipe->author)
            <section id="author" class="flex items-start gap-4 pt-6 border-t">
                <span class="mi-badge w-11 h-11"><x-tabler-user aria-hidden="true" /></span>
                <div>
                    <p class="font-semibold capitalize">{{$recipe->author}}</p>
                    <p class="text-sm text-ink-muted">{{$recipe->author_note ?? __("Aucun commentaire de l'auteur sur la recette")}}</p>
                </div>
            </section>
        @endif
    </div>
    @push('scripts')
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.store('servings', { chosen: null });

                Alpine.data('ingredients', () => ({
                    ingredients: @json($recipe->ingredients),
                    default_servings: @json($recipe->people),
                    servings: @json($recipe->people ?: 1),
                    setServings(n) {
                        this.servings = Math.min(50, Math.max(1, Number(n) || 1));
                        this.$store.servings.chosen = this.servings;
                        const ratio = this.default_servings ? this.servings / this.default_servings : 1;
                        this.ingredients.forEach(ing => {
                            const qty = Number(ing.quantity);
                            if (!qty) { ing.new_quantity = null; return; }
                            const scaled = Math.round(qty * ratio * 100) / 100;
                            ing.new_quantity = String(ing.quantity_text).replace(String(ing.quantity), scaled);
                        });
                    }
                }));

                {{-- Progress is kept for the browser tab: it survives a reload, not the next time the recipe is cooked --}}
                Alpine.data('steps', (total, key) => ({
                    total,
                    mode: 'step',
                    current: 0,
                    done: Array(total).fill(false),
                    get started() { return this.current > 0 || this.done.includes(true); },
                    init() {
                        try {
                            const saved = JSON.parse(sessionStorage.getItem(key));
                            if (saved?.done?.length === total) { this.current = saved.current; this.done = saved.done; }
                        } catch (e) {}

                        const shared = Number(location.hash.match(/^#step-(\d+)$/)?.[1]);
                        if (shared >= 1 && shared <= total) {
                            this.current = shared - 1;
                            this.$nextTick(() => document.getElementById(matchMedia('(min-width: 768px)').matches ? `step-${shared}` : 'steps').scrollIntoView());
                        }

                        this.$watch('current', () => this.save());
                        this.$watch('done', () => this.save());
                    },
                    save() { try { sessionStorage.setItem(key, JSON.stringify({ current: this.current, done: this.done })); } catch (e) {} },
                    next() {
                        this.done[this.current] = true;
                        if (this.current < total - 1) { this.current++; } else { this.mode = 'all'; }
                    },
                    toggle(index) { this.done[index] = !this.done[index]; },
                }));
            });
        </script>
    @endpush
@endsection
