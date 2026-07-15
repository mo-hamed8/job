@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'mt-1.5 space-y-1 text-sm text-rose-600 dark:text-rose-400']) }}>
        @foreach ((array) $messages as $message)
            <li class="flex items-center gap-1">
                <x-heroicon-s-exclamation-circle class="h-3.5 w-3.5 shrink-0" />
                {{ $message }}
            </li>
        @endforeach
    </ul>
@endif
