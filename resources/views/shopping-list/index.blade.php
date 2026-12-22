@extends('layouts.app')
@section('title', __('Ma liste de courses').' - '.config('app.name'))
@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 pt-8 min-h-dvh">
        <h1 class="font-heading text-2xl mb-6">{{ __('Ma liste de courses') }}</h1>
        <livewire:shopping-list />
    </div>
@endsection
