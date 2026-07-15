@props(['title', 'description' => null])

<div {{ $attributes->class(['flex flex-col items-center justify-center rounded-xl border border-dashed border-zinc-300 px-6 py-16 text-center dark:border-zinc-700']) }}>
    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-accent-50 text-accent-600 dark:bg-accent-500/10 dark:text-accent-400">
        {{ $icon ?? '' }}
    </div>

    <h3 class="mt-4 text-sm font-semibold text-zinc-900 dark:text-zinc-100">{{ $title }}</h3>

    @if ($description)
        <p class="mt-1.5 max-w-sm text-sm text-zinc-500 dark:text-zinc-400">{{ $description }}</p>
    @endif

    @isset($action)
        <div class="mt-6">
            {{ $action }}
        </div>
    @endisset
</div>
