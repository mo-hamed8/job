@props(['disabled' => false, 'rows' => 4])

<textarea rows="{{ $rows }}" @disabled($disabled) {{ $attributes->merge(['class' => 'block w-full rounded-lg border-zinc-300 bg-white text-sm text-zinc-900 shadow-sm transition placeholder:text-zinc-400 focus:border-accent-500 focus:ring-accent-500 disabled:cursor-not-allowed disabled:bg-zinc-50 disabled:text-zinc-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100 dark:placeholder:text-zinc-500 dark:focus:border-accent-500 dark:focus:ring-accent-500 dark:disabled:bg-zinc-800']) }}>{{ $slot }}</textarea>
