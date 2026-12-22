@props([
    'hasHeader' => true
])
    <!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', config('app.name'))</title>
    <meta name="theme-color" content="#171717">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    @yield('meta')
    <x-theme-script />
    @vite(['resources/css/app.css'])
    @stack('styles')
    @livewireStyles
</head>
<body class="font-sans antialiased bg-surface text-ink">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:bg-surface-raised focus:p-2">{{__('Skip to content')}}</a>
    @if($hasHeader)
        @include('components.menu')
    @endif
    <main id="main">
        @yield('content')
    </main>
    @if($hasHeader)
        <footer class="border-t mt-10 py-6 text-center text-sm text-ink-muted">
            &copy; {{ date('Y') }} {{ config('app.name') }}
        </footer>
    @endif
    <x-toast />
    @livewireScripts
    <script>
        Alpine.magic('clipboard', () => {
            return subject => navigator.clipboard.writeText(subject)
        })
    </script>
@stack('scripts')
</body>
</html>
