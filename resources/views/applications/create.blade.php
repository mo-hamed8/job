<x-app-layout>
    <x-slot name="header">تقديم جديد</x-slot>

    <div class="mx-auto max-w-3xl">
        <div class="mb-6">
            <a href="{{ route('applications.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200">
                <x-heroicon-o-arrow-right class="h-4 w-4" />
                رجوع إلى التقديمات
            </a>
        </div>

        <form method="POST" action="{{ route('applications.store') }}" class="rounded-xl border border-zinc-200 bg-white p-6 shadow-card sm:p-8 dark:border-zinc-800 dark:bg-zinc-900">
            @csrf

            @include('applications.partials.fields', ['application' => null])

            <div class="mt-8 flex justify-end gap-3 border-t border-zinc-200 pt-6 dark:border-zinc-800">
                <a href="{{ route('applications.index') }}">
                    <x-secondary-button type="button">إلغاء</x-secondary-button>
                </a>
                <x-primary-button>حفظ التقديم</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
