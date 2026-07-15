<!DOCTYPE html>
<html lang="ar" dir="rtl" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name') }}</title>

        <script>
            (function () {
                var stored = localStorage.getItem('theme');
                var dark = stored === 'dark' || (! stored && window.matchMedia('(prefers-color-scheme: dark)').matches);
                document.documentElement.classList.toggle('dark', dark);
            })();
        </script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="h-full bg-zinc-50 font-sans antialiased dark:bg-zinc-950">
        <div class="flex min-h-full flex-col items-center justify-center px-4 py-10">
            <a href="{{ route('dashboard') }}" class="mb-8 flex items-center gap-2.5">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-accent-600 text-white">
                    <x-heroicon-s-briefcase class="h-5 w-5" />
                </div>
                <span class="text-lg font-bold text-zinc-900 dark:text-white">متابعة التقديمات</span>
            </a>

            <div class="w-full sm:max-w-md">
                <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white px-6 py-7 shadow-card sm:px-8 dark:border-zinc-800 dark:bg-zinc-900">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
