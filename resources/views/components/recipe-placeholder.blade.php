{{-- Shown behind the picture: visible when a recipe has none, or when it fails to load. --}}
@php $id = 'fruit-'.\Illuminate\Support\Str::random(6); @endphp
<svg viewBox="0 0 360 270" preserveAspectRatio="xMidYMid slice" aria-hidden="true" {{ $attributes->class('absolute inset-0 w-full h-full bg-strawberry text-tomato') }}>
    <defs>
        <radialGradient id="{{ $id }}">
            <stop offset="0" stop-color="currentColor"/>
            <stop offset=".6" stop-color="currentColor"/>
            <stop offset="1" stop-color="currentColor" stop-opacity="0"/>
        </radialGradient>
    </defs>
    <g fill="url(#{{ $id }})"><circle cx="132" cy="150" r="118"/><circle cx="282" cy="196" r="78"/><circle cx="196" cy="14" r="50"/></g>
</svg>
