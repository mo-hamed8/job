@php
    $flashToasts = collect([
        'success' => session('success'),
        'error' => session('error'),
    ])->filter()->map(fn ($message, $type) => ['type' => $type, 'message' => $message])->values();
@endphp

<div
    x-data="{
        toasts: @js($flashToasts),
        remove(id) { this.toasts = this.toasts.filter(t => t.id !== id) },
        push(type, message) {
            const id = Math.random().toString(36).slice(2);
            this.toasts.push({ type, message, id });
            setTimeout(() => this.remove(id), 5000);
        },
    }"
    x-init="toasts = toasts.map(t => ({ ...t, id: Math.random().toString(36).slice(2) }));
        toasts.forEach(t => setTimeout(() => remove(t.id), 5000))"
    x-on:toast.window="push($event.detail.type, $event.detail.message)"
    class="pointer-events-none fixed inset-x-0 top-4 z-50 flex flex-col items-center gap-2 px-4 sm:items-end sm:inset-x-auto sm:end-4"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-show="true"
            x-transition:enter="animate-toast-in"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-1"
            class="pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-xl border p-4 shadow-popover sm:w-96"
            :class="toast.type === 'success'
                ? 'border-emerald-200 bg-emerald-50 dark:border-emerald-500/20 dark:bg-zinc-900'
                : 'border-rose-200 bg-rose-50 dark:border-rose-500/20 dark:bg-zinc-900'"
        >
            <div class="shrink-0">
                <x-heroicon-s-check-circle class="h-5 w-5 text-emerald-500" x-show="toast.type === 'success'" />
                <x-heroicon-s-x-circle class="h-5 w-5 text-rose-500" x-show="toast.type === 'error'" />
            </div>
            <p class="flex-1 text-sm font-medium text-zinc-800 dark:text-zinc-100" x-text="toast.message"></p>
            <button type="button" x-on:click="remove(toast.id)" class="shrink-0 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200">
                <x-heroicon-o-x-mark class="h-4 w-4" />
            </button>
        </div>
    </template>
</div>
