@props(['url', 'suffix' => ''])
<div x-data="{ link: @js(__('Chargement...')), copied: false, async copy() { try { await navigator.clipboard.writeText(this.link + @js($suffix)); this.copied = true; setTimeout(() => this.copied = false, 1500) } catch (e) {} } }"
     x-init="$watch('modalOpen', async (open) => { if (open && !link.startsWith('http')) { try { link = (await (await fetch(@js($url))).json()).url } catch (e) { link = @js(__('Erreur de chargement')) } } })">
    {{ $slot }}
    <div class="mt-4 px-4 py-3 bg-surface-muted text-ink rounded-lg text-sm break-all" x-text="link + (link.startsWith('http') ? @js($suffix) : '')"></div>
    <button type="button" @click="copy()" :disabled="!link.startsWith('http')" class="mi-btn mi-btn-primary w-full mt-4">
        <x-tabler-clipboard x-show="!copied" class="mi-ic" />
        <x-tabler-check x-show="copied" x-cloak class="mi-ic" />
        <span aria-live="polite" x-text="copied ? @js(__('Copié !')) : @js(__('Copier le lien'))"></span>
    </button>
</div>
