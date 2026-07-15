<x-app-layout>
    <x-slot name="header">{{ $application->job_title }}</x-slot>

    <div class="mb-6">
        <a href="{{ route('applications.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200">
            <x-heroicon-o-arrow-right class="h-4 w-4" />
            رجوع إلى التقديمات
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-card sm:p-8 dark:border-zinc-800 dark:bg-zinc-900">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-zinc-900 dark:text-zinc-100">{{ $application->job_title }}</h2>
                        <a href="{{ route('organizations.show', $application->organization) }}" class="mt-1 inline-flex items-center gap-1.5 text-sm text-zinc-500 hover:text-accent-600 dark:text-zinc-400 dark:hover:text-accent-400">
                            <x-heroicon-o-building-office-2 class="h-4 w-4" />
                            {{ $application->organization->name }}
                        </a>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <x-badge :color="$application->opportunity_type->color()">{{ $application->opportunity_type->label() }}</x-badge>
                        <x-badge :color="$application->status->color()">{{ $application->status->label() }}</x-badge>
                    </div>
                </div>

                <dl class="mt-6 grid grid-cols-1 gap-5 border-t border-zinc-100 pt-6 sm:grid-cols-2 dark:border-zinc-800">
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-zinc-400">تاريخ التقديم</dt>
                        <dd class="mt-1 flex items-center gap-1.5 text-sm text-zinc-700 dark:text-zinc-300">
                            <x-heroicon-o-calendar class="h-4 w-4 text-zinc-400" />
                            {{ $application->created_at->translatedFormat('d F Y - H:i') }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-zinc-400">موعد إغلاق التقديم</dt>
                        <dd class="mt-1 flex items-center gap-1.5 text-sm text-zinc-700 dark:text-zinc-300">
                            <x-heroicon-o-clock class="h-4 w-4 text-zinc-400" />
                            {{ $application->closing_date?->translatedFormat('d F Y') ?? 'غير محدد' }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-zinc-400">موعد الاختبار</dt>
                        <dd class="mt-1 flex items-center gap-1.5 text-sm text-zinc-700 dark:text-zinc-300">
                            <x-heroicon-o-pencil-square class="h-4 w-4 text-zinc-400" />
                            {{ $application->test_date?->translatedFormat('d F Y - H:i') ?? 'غير محدد' }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-zinc-400">موعد المقابلة</dt>
                        <dd class="mt-1 flex items-center gap-1.5 text-sm text-zinc-700 dark:text-zinc-300">
                            <x-heroicon-o-user-group class="h-4 w-4 text-zinc-400" />
                            {{ $application->interview_date?->translatedFormat('d F Y - H:i') ?? 'غير محدد' }}
                        </dd>
                    </div>

                    @if ($application->job_url)
                        <div class="sm:col-span-2">
                            <dt class="text-xs font-medium uppercase tracking-wide text-zinc-400">رابط الإعلان</dt>
                            <dd class="mt-1">
                                <a href="{{ $application->job_url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-sm text-accent-600 hover:underline dark:text-accent-400">
                                    <x-heroicon-o-arrow-top-right-on-square class="h-4 w-4" />
                                    فتح إعلان الوظيفة
                                </a>
                            </dd>
                        </div>
                    @endif
                </dl>

                @if ($application->notes)
                    <div class="mt-6 border-t border-zinc-100 pt-6 dark:border-zinc-800">
                        <dt class="text-xs font-medium uppercase tracking-wide text-zinc-400">ملاحظات</dt>
                        <dd class="mt-2 whitespace-pre-line text-sm text-zinc-700 dark:text-zinc-300">{{ $application->notes }}</dd>
                    </div>
                @endif
            </div>
        </div>

        <div class="space-y-4">
            <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-card dark:border-zinc-800 dark:bg-zinc-900">
                <h3 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">الإجراءات</h3>
                <div class="mt-4 flex flex-col gap-2">
                    <a href="{{ route('applications.edit', $application) }}">
                        <x-secondary-button type="button" class="w-full">
                            <x-heroicon-o-pencil-square class="h-4 w-4" />
                            تعديل التقديم
                        </x-secondary-button>
                    </a>
                    <button type="button" x-data x-on:click="$dispatch('open-modal', 'delete-application-{{ $application->id }}')" class="w-full">
                        <x-danger-button type="button" class="w-full">
                            <x-heroicon-o-trash class="h-4 w-4" />
                            حذف التقديم
                        </x-danger-button>
                    </button>
                </div>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-card dark:border-zinc-800 dark:bg-zinc-900">
                <h3 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">عن الجهة</h3>
                <a href="{{ route('organizations.show', $application->organization) }}" class="mt-3 flex items-center gap-3 rounded-lg border border-zinc-100 p-3 transition hover:border-accent-300 dark:border-zinc-800 dark:hover:border-accent-700">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-accent-50 text-accent-600 dark:bg-accent-500/10 dark:text-accent-400">
                        <x-dynamic-component :component="'heroicon-o-'.$application->organization->type->icon()" class="h-4.5 w-4.5" />
                    </div>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-medium text-zinc-900 dark:text-zinc-100">{{ $application->organization->name }}</p>
                        <p class="truncate text-xs text-zinc-500 dark:text-zinc-400">{{ $application->organization->city ?: $application->organization->type->label() }}</p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <x-confirm-delete-modal
        :name="'delete-application-'.$application->id"
        :action="route('applications.destroy', $application)"
        title="حذف تقديم {{ $application->job_title }}؟"
    >
        لا يمكن التراجع عن هذا الإجراء بعد الحذف.
    </x-confirm-delete-modal>
</x-app-layout>
