@extends('layouts.app')
@section('content')
    @unless(Auth::user()->hasAtLeastOneNotificationChannelActive())
        <div class="max-w-3xl mx-auto px-4 sm:px-6">
            <x-alert type="warning" class="mt-6" dismissible :dismiss-key="'no-channel-'.auth()->id()" :title="__('Aucun canal de notification')">
                {{ __('Active l\'e-mail, Telegram ou Discord pour recevoir tes suggestions.') }}
                <x-slot name="action">
                    <a href="{{route('profile')}}" class="mi-btn mi-btn-primary mi-btn-sm">{{ __('Activer un canal') }}</a>
                </x-slot>
            </x-alert>
        </div>
    @endunless
    <livewire:recipe-feed />
@endsection
