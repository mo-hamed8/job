<x-app-layout>
    <x-slot name="header">تعديل بيانات {{ $organization->name }}</x-slot>

    <div class="mx-auto max-w-3xl">
        <div class="mb-6">
            <a href="{{ route('organizations.show', $organization) }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200">
                <x-heroicon-o-arrow-right class="h-4 w-4" />
                رجوع إلى تفاصيل الجهة
            </a>
        </div>

        <form method="POST" action="{{ route('organizations.update', $organization) }}" class="rounded-xl border border-zinc-200 bg-white p-6 shadow-card sm:p-8 dark:border-zinc-800 dark:bg-zinc-900">
            @csrf
            @method('PUT')

            @include('organizations.partials.fields', ['organization' => $organization])

            <div class="mt-8 flex justify-end gap-3 border-t border-zinc-200 pt-6 dark:border-zinc-800">
                <a href="{{ route('organizations.show', $organization) }}">
                    <x-secondary-button type="button">إلغاء</x-secondary-button>
                </a>
                <x-primary-button>حفظ التعديلات</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
