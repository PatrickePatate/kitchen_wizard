@extends('layouts.app')
@section('title', __('Mes recettes favorites').' - '.config('app.name'))
@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 pt-8 min-h-dvh">
        <h1 class="font-heading text-2xl mb-6">{{ __('Mes recettes favorites') }}</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-12">
            @forelse($recipes->pluck('recipe') as $recipe)
                <x-recipe-card :allow-refresh="false" :recipe="$recipe" />
            @empty
                <x-alert type="info" :title="__('Pas encore de recette favorite')">
                    {{ __('Touche le cœur d\'une recette pour la retrouver ici.') }}
                    <x-slot name="action">
                        <a href="{{ route('home') }}" class="mi-btn mi-btn-primary mi-btn-sm">{{ __('Voir les suggestions') }}</a>
                    </x-slot>
                </x-alert>
            @endforelse
        </div>
        <div class="mt-10">
            {{ $recipes->links('pagination::tailwind') }}
        </div>
    </div>
@endsection
