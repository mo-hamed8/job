@props(['name', 'action', 'title', 'confirmLabel' => 'حذف'])

<x-modal :name="$name" max-width="sm">
    <form method="POST" action="{{ $action }}" class="p-6">
        @csrf
        @method('DELETE')

        <div class="flex items-start gap-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-rose-100 text-rose-600 dark:bg-rose-500/10 dark:text-rose-400">
                <x-heroicon-o-exclamation-triangle class="h-5 w-5" />
            </div>
            <div>
                <h2 class="text-base font-semibold text-zinc-900 dark:text-zinc-100">{{ $title }}</h2>
                <div class="mt-1.5 text-sm text-zinc-500 dark:text-zinc-400">
                    {{ $slot }}
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-end gap-3">
            <x-secondary-button x-on:click="$dispatch('close')">إلغاء</x-secondary-button>
            <x-danger-button>{{ $confirmLabel }}</x-danger-button>
        </div>
    </form>
</x-modal>
