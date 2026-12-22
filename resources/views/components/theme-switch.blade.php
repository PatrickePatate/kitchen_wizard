<div x-data="{ theme: applyTheme(), set(value) { this.theme = value; try { localStorage.setItem('theme', value) } catch (e) {} applyTheme(); } }"
     {{ $attributes->class('mi-seg w-full') }} role="group" aria-label="{{ __('Thème') }}">
    @foreach(['light' => __('Clair'), 'dark' => __('Sombre'), 'auto' => __('Auto')] as $value => $label)
        <button type="button" class="flex-1" @click="set('{{ $value }}')" :aria-pressed="theme === '{{ $value }}'">{{ $label }}</button>
    @endforeach
</div>
