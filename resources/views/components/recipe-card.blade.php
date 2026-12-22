@php use App\Models\Recipe; @endphp
@props([
    /** @var Recipe $recipe */
    'recipe',
    'allowRefresh'=>true,
    'clickable'=>true,
    'carousel'=>false,
    'lazy'=>true,
])
@php $pictures = array_values(array_unique($recipe->picture_urls)); $main = $pictures[0] ?? null; @endphp
<article x-data="{ currentSrc : @js($main) }" class="w-full relative {{$attributes->get('class')}}" data-recipeid="{{$recipe->id}}">
    <div class="mb-4">
        <div class="relative aspect-4/3 sm:aspect-16/10 rounded-2xl overflow-hidden bg-surface-muted">
            <x-recipe-placeholder />
            @if($main)
                <img x-ref="mainPicture" src="{{ $main }}" alt="{{ $recipe->title }}" @if($lazy && $clickable) loading="lazy" @endif
                     onerror="this.style.visibility = 'hidden'" onload="this.style.visibility = ''"
                     class="absolute inset-0 w-full h-full object-cover object-center">
            @endif
            @if($clickable)
                <a href="{{ route('recipe', ['recipe'=>$recipe]) }}" tabindex="-1" aria-hidden="true" class="absolute inset-0"></a>
            @endif
            @if(auth()->check())
                <div class="absolute right-3 top-3 flex gap-2">
                    <livewire:actions.like-recipe :recipe="$recipe" :key="'like-'.$recipe->id" />
                    <livewire:actions.add-to-shopping-list :recipe="$recipe" :key="'cart-'.$recipe->id" />
                </div>
            @endif
        </div>
        @if($recipe->diet)
            {{-- Outside of the rounded picture so its tooltip is not cropped --}}
            <div class="relative z-10 h-0">
                <div class="absolute left-3 bottom-3 mi-chip {{ $recipe->diet === \App\DietEnum::CLASSIC ? 'mi-chip-photo' : 'mi-chip-herb' }}">
                    @svg($recipe->diet->getIcon())
                    {{$recipe->diet->getLabel()}}
                    <x-tooltip :message="__('Classement réalisé par intelligence artificielle,').'<br>'.__('des erreurs sont possibles.')">
                        <x-tabler-info-circle />
                    </x-tooltip>
                </div>
            </div>
        @endif
        @if($carousel && count($pictures) > 1)
            <div class="p-1 mt-2 flex justify-start items-center gap-2 overflow-x-auto">
                @foreach($pictures as $picture)
                    <button type="button" @click="$refs.mainPicture.setAttribute('src', @js($picture)); currentSrc = @js($picture)" aria-label="{{ __('Show picture :n', ['n' => $loop->iteration]) }}"
                            class="shrink-0 rounded-lg ring-offset-2 ring-offset-surface" :class="currentSrc === @js($picture) && 'ring-2 ring-primary'">
                        <img src="{{ $picture }}" alt="" loading="lazy" class="w-16 h-16 object-cover object-center rounded-lg bg-surface-muted">
                    </button>
                @endforeach
            </div>
        @endif
    </div>

    <h2 class="mi-recipe-title">
        @if($clickable)
            <a href="{{ route('recipe', ['recipe'=>$recipe]) }}">{{ $recipe->title }}</a>
        @else
            {{ $recipe->title }}
        @endif
    </h2>
    <div class="mi-metas">
        @if($recipe->total_time)
            <span class="mi-meta"><x-tabler-clock aria-hidden="true" />{{ $recipe->total_time }}</span>
        @endif
        @if($recipe->difficulty)
            <span class="mi-meta"><x-tabler-chef-hat aria-hidden="true" />{{ \Illuminate\Support\Str::ucfirst($recipe->difficulty->getLabel()) }}</span>
        @endif
        @if($recipe->price)
            <span class="mi-meta"><x-tabler-currency-euro aria-hidden="true" />{{ \Illuminate\Support\Str::ucfirst($recipe->price) }}</span>
        @endif
    </div>

    @if($allowRefresh || $clickable)
        <div class="mi-recipe-cta">
            @if($allowRefresh)
                <button type="button" wire:loading.attr="disabled" wire:target="refreshMeal" @click="$wire.refreshMeal('{{$recipe->meal_type}}')" class="mi-btn mi-btn-secondary">
                    <x-tabler-reload class="mi-ic" wire:target="refreshMeal" wire:loading.class="animate-spin" />
                    {{ __('Changer') }}
                </button>
            @endif
            @if($clickable)
                <a href="{{route('recipe', ['recipe'=>$recipe])}}" class="mi-btn mi-btn-primary">
                    {{ __('On passe en cuisine ?') }}
                </a>
            @endif
        </div>
    @endif
</article>
