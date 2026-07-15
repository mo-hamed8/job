@props(['title', 'chartId', 'height' => 'h-64', 'empty' => false, 'emptyMessage' => 'لا توجد بيانات كافية بعد'])

<div
id="{{ $chartId }}-card"
    x-data="{ loading: true }"
    
    {{ $attributes->class(['rounded-xl border border-zinc-200 bg-white p-5 shadow-card dark:border-zinc-800 dark:bg-zinc-900']) }}
>
    <div class="mb-4 flex items-center justify-between">
        <h3 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">{{ $title }}</h3>
        {{ $actions ?? '' }}
    </div>

    <div class="relative {{ $height }}">
        <div x-show="loading" x-transition:leave="transition-opacity duration-300" class="absolute inset-0 animate-pulse rounded-lg bg-zinc-100 dark:bg-zinc-800"></div>

        @if ($empty)
            <div x-show="!loading" x-cloak class="flex h-full items-center justify-center text-sm text-zinc-400 dark:text-zinc-500">
                {{ $emptyMessage }}
            </div>
        @else
            <canvas id="{{ $chartId }}" x-show="!loading" x-cloak></canvas>
        @endif
    </div>
</div>
