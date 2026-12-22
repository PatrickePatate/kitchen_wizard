{{--
    One toast at a time, fed by the "toast" browser event. From Livewire:
    $this->dispatch('toast', message: '…', type: 'success', action: ['label' => '…', 'url' => '…'])
    The action takes either a "url" or a Livewire "event" with its "params".
--}}
<div x-data="{
        toast: null,
        timer: null,
        show(detail) { this.toast = detail; this.start(); },
        start() { this.stop(); this.timer = setTimeout(() => this.toast = null, this.toast?.action ? 8000 : 5000); },
        stop() { clearTimeout(this.timer); },
        run() { Livewire.dispatch(this.toast.action.event, this.toast.action.params ?? {}); this.toast = null; },
     }"
     @toast.window="show($event.detail)"
     class="fixed inset-x-4 bottom-4 z-50 flex justify-center pointer-events-none" role="status" aria-live="polite">
    <template x-if="toast">
        <div class="mi-toast mi-toast-enter pointer-events-auto" :class="toast.type === 'success' && 'mi-toast-success'"
             @mouseenter="stop()" @mouseleave="start()" @focusin="stop()" @focusout="start()">
            <span class="mi-badge" aria-hidden="true"><x-tabler-check /></span>
            <span x-text="toast.message"></span>
            <template x-if="toast.action?.url"><a :href="toast.action.url" x-text="toast.action.label" class="font-semibold underline underline-offset-3"></a></template>
            <template x-if="toast.action?.event"><button type="button" @click="run()" x-text="toast.action.label"></button></template>
        </div>
    </template>
</div>
