<!DOCTYPE html>
<html lang="ar" dir="rtl" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($title) ? $title.' - ' : '' }}{{ config('app.name') }}</title>

        <script>
            (function () {
                var stored = localStorage.getItem('theme');
                var dark = stored === 'dark' || (! stored && window.matchMedia('(prefers-color-scheme: dark)').matches);
                document.documentElement.classList.toggle('dark', dark);
            })();
        </script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="h-full bg-zinc-50 font-sans antialiased dark:bg-zinc-950" x-data="{ sidebarOpen: false }">
        <div id="page-loader" class="fixed inset-x-0 top-0 z-[60] h-[3px] w-0 bg-accent-500 opacity-0"></div>

        <!-- Mobile sidebar drawer -->
        <div x-show="sidebarOpen" x-cloak class="relative z-50 lg:hidden">
            <div
                x-show="sidebarOpen"
                x-transition:enter="transition-opacity ease-linear duration-200"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity ease-linear duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-zinc-900/60"
                x-on:click="sidebarOpen = false"
            ></div>

            <div class="fixed inset-y-0 start-0 flex w-72 max-w-[80%]">
                <div
                    x-show="sidebarOpen"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="-translate-x-full rtl:translate-x-full"
                    x-transition:enter-end="translate-x-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="translate-x-0"
                    x-transition:leave-end="-translate-x-full rtl:translate-x-full"
                    class="flex w-full flex-col bg-white shadow-xl dark:bg-zinc-900"
                >
                    <div class="flex justify-end px-3 pt-3">
                        <button type="button" x-on:click="sidebarOpen = false" class="rounded-lg p-2 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-600 dark:hover:bg-zinc-800">
                            <x-heroicon-o-x-mark class="h-5 w-5" />
                            <span class="sr-only">إغلاق القائمة</span>
                        </button>
                    </div>
                    @include('layouts.navigation')
                </div>
            </div>
        </div>

        <!-- Desktop sidebar -->
        <div class="hidden lg:fixed lg:inset-y-0 lg:start-0 lg:z-40 lg:flex lg:w-64 lg:flex-col lg:border-e lg:border-zinc-200 lg:bg-white lg:dark:border-zinc-800 lg:dark:bg-zinc-900">
            @include('layouts.navigation')
        </div>

        <div class="lg:ps-64">
            <!-- Topbar -->
            <div class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-zinc-200 bg-white/80 px-4 backdrop-blur sm:px-6 dark:border-zinc-800 dark:bg-zinc-900/80">
                <button type="button" x-on:click="sidebarOpen = true" class="rounded-lg p-2 text-zinc-500 hover:bg-zinc-100 lg:hidden dark:text-zinc-400 dark:hover:bg-zinc-800">
                    <x-heroicon-o-bars-3 class="h-[1.375rem] w-[1.375rem]" />
                    <span class="sr-only">فتح القائمة</span>
                </button>

                <div class="min-w-0 flex-1">
                    @isset($header)
                        <div class="truncate text-base font-semibold text-zinc-900 dark:text-zinc-100">{{ $header }}</div>
                    @endisset
                </div>

                <button
                    type="button"
                    x-on:click="$store.theme.toggle()"
                    class="rounded-lg p-2 text-zinc-500 transition hover:bg-zinc-100 hover:text-zinc-700 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                    title="تبديل المظهر"
                >
                    <x-heroicon-o-sun class="h-5 w-5" x-show="!$store.theme.dark" />
                    <x-heroicon-o-moon class="h-5 w-5" x-show="$store.theme.dark" x-cloak />
                    <span class="sr-only">تبديل المظهر الفاتح/الداكن</span>
                </button>
            </div>

            <main class="px-4 py-6 sm:px-6 lg:px-8">
                @include('partials.toasts')

                {{ $slot }}
            </main>
        </div>
    </body>
</html>
