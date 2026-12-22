<a href="{{route('shopping-list')}}" title="{{__('Ma liste de courses')}}" aria-label="{{__('Ma liste de courses')}}" class="mi-iconbtn mi-iconbtn-on-nav relative">
    <x-tabler-shopping-cart />
    @if($count > 0)
        <span class="absolute top-1 right-1 flex items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full bg-on-nav text-nav text-[0.65rem] font-bold leading-none ring-2 ring-nav">
            {{$count > 99 ? '99+' : $count}}
        </span>
    @endif
</a>
