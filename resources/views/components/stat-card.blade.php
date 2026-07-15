@props(['icon', 'label', 'value', 'color' => 'accent'])

@php
    $iconStyles = match ($color) {
        'emerald' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400',
        'rose' => 'bg-rose-50 text-rose-600 dark:bg-rose-500/10 dark:text-rose-400',
        'amber' => 'bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400',
        'indigo' => 'bg-indigo-50 text-indigo-600 dark:bg-indigo-500/10 dark:text-indigo-400',
        default => 'bg-accent-50 text-accent-600 dark:bg-accent-500/10 dark:text-accent-400',
    };
@endphp

<div {{ $attributes->class(['flex items-center gap-4 rounded-xl border border-zinc-200 bg-white p-5 shadow-card dark:border-zinc-800 dark:bg-zinc-900']) }}>
    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $iconStyles }}">
        {{ $icon }}
    </div>
    <div class="min-w-0">
        <p class="text-2xl font-bold text-zinc-900 dark:text-zinc-100">{{ $value }}</p>
        <p class="truncate text-sm text-zinc-500 dark:text-zinc-400">{{ $label }}</p>
    </div>
</div>
