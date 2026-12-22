@props(['label' => null])
<div x-data="{ modalOpen: false }"
     @keydown.escape.window="modalOpen = false"
     class="relative z-50 w-auto h-auto">
    <button type="button" @click="modalOpen=true" aria-haspopup="dialog" :aria-expanded="modalOpen" aria-label="{{ $label ?? strip_tags($title) }}" {{ $button->attributes->class('cursor-pointer') }}>
        {{$button}}
    </button>
    <template x-teleport="body">
        <div x-show="modalOpen" class="fixed top-0 left-0 z-99 flex items-center justify-center w-screen h-screen" x-cloak>
            <div x-show="modalOpen"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="modalOpen=false" class="absolute inset-0 w-full h-full bg-overlay"></div>
            <div x-show="modalOpen"
                 x-trap.inert.noscroll="modalOpen"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 role="dialog" aria-modal="true" class="mi-dialog m-4 sm:max-w-lg">
                <div>
                    <h3 {{$title->attributes}}>{{ $title }}</h3>
                    <button type="button" @click="modalOpen=false" aria-label="{{ __('Close') }}" class="mi-iconbtn">
                        <x-tabler-x />
                    </button>
                </div>
                <div class="relative text-sm text-ink-muted">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </template>
</div>

