@php use App\Services\WeatherService; @endphp
<nav x-data="{search:{open:false}}" class="bg-nav text-on-nav" aria-label="{{ __('Main navigation') }}">
    <div class="flex justify-between items-center gap-2 py-2.5 px-3 sm:px-6">
        <h1 class="font-heading shrink-0">
            <a href="{{route('home')}}" class="block" aria-label="{{ config('app.name') }}">
                <x-icon-logo class="w-32 sm:w-48 text-on-nav"></x-icon-logo>
            </a>
        </h1>

        <div class="flex items-center gap-0.5 sm:gap-1">
            <a href="{{route('likes')}}" title="{{__('Mes recettes favorites')}}" aria-label="{{__('Mes recettes favorites')}}" class="mi-iconbtn mi-iconbtn-on-nav">
                <x-tabler-heart-filled></x-tabler-heart-filled>
            </a>

            @if(auth()->check())
                <livewire:shopping-list-badge />
            @else
                <a href="{{route('shopping-list')}}" title="{{__('Ma liste de courses')}}" aria-label="{{__('Ma liste de courses')}}" class="mi-iconbtn mi-iconbtn-on-nav">
                    <x-tabler-shopping-cart></x-tabler-shopping-cart>
                </a>
            @endif

            <div class="relative flex items-center">
                <form action="{{route('search')}}" role="search" class="hidden sm:flex items-center">
                    <div class="relative">
                        <input type="search" aria-label="{{__('Search')}}" @keydown.enter="$el.parentElement.parentElement.submit()" class="w-44 lg:w-56 px-4 pe-10 h-9 bg-nav-field text-on-nav-field placeholder:text-nav-field-muted border-0 rounded-full text-sm" placeholder="{{__('Search')}}" name="query" value="{{request()->get('query')}}">
                        <button type="submit" aria-label="{{__('Search')}}" class="absolute right-1.5 top-1/2 -translate-y-1/2 flex items-center justify-center w-7 h-7 rounded-full text-nav-field-muted hover:text-on-nav-field cursor-pointer">
                            <x-tabler-search class="h-4 w-4"></x-tabler-search>
                        </button>
                    </div>
                </form>
                <button type="button" @click="search.open = !search.open; $nextTick(() => search.open && $refs.mobileSearch.focus())" :aria-expanded="search.open" aria-controls="mobile-search" aria-label="{{__('Search')}}" title="{{__('Search')}}" class="sm:hidden mi-iconbtn mi-iconbtn-on-nav">
                    <x-tabler-search></x-tabler-search>
                </button>
            </div>

            @if(auth()->check())
                <div x-data="{popup: { open: false }}" @click="popup.open = !popup.open" @click.away="popup.open = false" @keydown.escape.window="popup.open = false" class="relative ms-1 sm:ms-2">
                    <button type="button" :aria-expanded="popup.open" aria-haspopup="menu" aria-label="{{__('Account menu')}}" class="block rounded-full cursor-pointer">
                        <img class="w-9 h-9 rounded-full cursor-pointer" src="{{Auth::user()->avatar}}"  alt="" width="36" height="36"/>
                    </button>
                    <div x-cloak x-transition x-show="popup.open" class="bg-surface-raised text-ink border border-line rounded-xl p-2 mt-2 min-w-[240px] absolute z-20 top-full right-0 shadow-lg">
                        <a href="{{route('profile')}}" class="flex items-center gap-2 px-3 py-2.5 rounded-md text-sm font-medium hover:bg-surface-muted transition-colors">
                            <x-tabler-user class="text-ink-muted h-5 w-5"></x-tabler-user>
                            {{__('Profile')}}
                        </a>
                        <div class="px-1 py-2" @click.stop>
                            <p class="mi-help mb-2 px-2">{{ __('Thème') }}</p>
                            <x-theme-switch />
                        </div>
                        <hr class="border-line my-1">
                        <a href="{{route('logout')}}" class="flex items-center gap-2 px-3 py-2.5 rounded-md text-sm font-medium hover:bg-surface-muted transition-colors">
                            <x-tabler-logout class="text-ink-muted h-5 w-5"></x-tabler-logout>
                            {{__('Logout')}}
                        </a>
                    </div>
                </div>
            @else
                <div class="ms-1 sm:ms-2">
                    <a href="{{route('register')}}" class="flex items-center gap-1.5 text-sm font-semibold text-nav bg-on-nav hover:opacity-90 px-3 sm:px-4 py-2 rounded-full transition-colors">
                        <x-tabler-login-2 class="h-4 w-4 sm:hidden" aria-hidden="true"></x-tabler-login-2>
                        <span class="hidden sm:inline-block">{{__('Register')}}</span>
                    </a>
                </div>
            @endif
        </div>
    </div>
    <div id="mobile-search" x-cloak x-transition x-show="search.open" class="bg-nav px-3 pb-3 sm:hidden">
        <form action="{{route('search')}}" role="search" class="relative flex items-center">
            <input x-ref="mobileSearch" aria-label="{{__('Search')}}" type="search" @keydown.enter="$el.parentElement.submit()" class="block w-full px-4 pe-10 h-11 text-base bg-nav-field text-on-nav-field placeholder:text-nav-field-muted border-0 rounded-full text-sm" placeholder="{{__('Search')}}" name="query" value="{{request()->get('query')}}">
            <button type="submit" aria-label="{{__('Search')}}" class="absolute right-1.5 top-1/2 -translate-y-1/2 flex items-center justify-center w-7 h-7 rounded-full text-nav-field-muted hover:text-on-nav-field cursor-pointer">
                <x-tabler-search class="h-4 w-4"></x-tabler-search>
            </button>
        </form>
    </div>
</nav>
