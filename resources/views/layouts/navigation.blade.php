@php
    $navItems = [
        [
            'route' => 'dashboard',
            'label' => 'لوحة التحكم',
            'icon' => 'squares-2x2',
            'active' => request()->routeIs('dashboard'),
        ],
        [
            'route' => 'organizations.index',
            'label' => 'الجهات',
            'icon' => 'building-office-2',
            'active' => request()->routeIs('organizations.*'),
        ],
        [
            'route' => 'applications.index',
            'label' => 'التقديمات',
            'icon' => 'document-text',
            'active' => request()->routeIs('applications.*'),
        ],
    ];
@endphp

<div class="flex h-full flex-col">
    <div class="flex h-16 shrink-0 items-center gap-2.5 px-5">
        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-accent-600 text-white">
            <x-heroicon-s-briefcase class="h-[1.125rem] w-[1.125rem]" />
        </div>
        <span class="text-sm font-bold text-zinc-900 dark:text-white">متابعة التقديمات</span>
    </div>

    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
        @foreach ($navItems as $item)
            <a
                href="{{ route($item['route']) }}"
                @if ($item['active']) aria-current="page" @endif
                class="group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition
                    {{ $item['active']
                        ? 'bg-accent-50 text-accent-700 dark:bg-accent-500/10 dark:text-accent-400'
                        : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-100' }}"
            >
                <x-dynamic-component
                    :component="'heroicon-' . ($item['active'] ? 's' : 'o') . '-' . $item['icon']"
                    class="h-5 w-5 shrink-0 {{ $item['active'] ? 'text-accent-600 dark:text-accent-400' : 'text-zinc-400 group-hover:text-zinc-500 dark:text-zinc-500' }}"
                />
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="border-t border-zinc-200 p-3 dark:border-zinc-800">
        <x-dropdown align="top" width="60">
            <x-slot name="trigger">
                <button type="button" class="flex w-full items-center gap-3 rounded-lg px-2 py-2 text-start transition hover:bg-zinc-100 dark:hover:bg-zinc-800">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-zinc-200 text-sm font-semibold text-zinc-700 dark:bg-zinc-700 dark:text-zinc-200">
                        {{ mb_substr(auth()->user()->name, 0, 1) }}
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm font-medium text-zinc-900 dark:text-zinc-100">{{ auth()->user()->name }}</span>
                        <span class="block truncate text-xs text-zinc-500 dark:text-zinc-400">{{ auth()->user()->email }}</span>
                    </span>
                    <x-heroicon-o-chevron-up-down class="h-4 w-4 shrink-0 text-zinc-400" />
                </button>
            </x-slot>

            <x-slot name="content">
                <x-dropdown-link :href="route('profile.edit')">
                    <span class="flex items-center gap-2"><x-heroicon-o-user-circle class="h-4 w-4" /> الملف الشخصي</span>
                </x-dropdown-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-dropdown-link href="{{ route('logout') }}"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        <span class="flex items-center gap-2"><x-heroicon-o-arrow-right-start-on-rectangle class="h-4 w-4" /> تسجيل الخروج</span>
                    </x-dropdown-link>
                </form>
            </x-slot>
        </x-dropdown>
    </div>
</div>
