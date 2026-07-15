<x-app-layout>
    <x-slot name="header">{{ $organization->name }}</x-slot>

    <div class="mb-6">
        <a href="{{ route('organizations.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200">
            <x-heroicon-o-arrow-right class="h-4 w-4" />
            رجوع إلى الجهات
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-1">
            <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-card dark:border-zinc-800 dark:bg-zinc-900">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-accent-50 text-accent-600 dark:bg-accent-500/10 dark:text-accent-400">
                            <x-dynamic-component :component="'heroicon-o-'.$organization->type->icon()" class="h-5.5 w-5.5" />
                        </div>
                        <div>
                            <h2 class="font-semibold text-zinc-900 dark:text-zinc-100">{{ $organization->name }}</h2>
                            <x-badge :color="$organization->type->color()" class="mt-1">{{ $organization->type->label() }}</x-badge>
                        </div>
                    </div>
                </div>

                <dl class="mt-5 space-y-3 text-sm">
                    <div class="flex items-center gap-2 text-zinc-600 dark:text-zinc-400">
                        <x-heroicon-o-map-pin class="w-4 h-4 shrink-0 text-zinc-400" />
                        <span>{{ $organization->city ?: 'لم تحدد المدينة' }}</span>
                    </div>

                    @if ($organization->website)
                        <div class="flex items-center gap-2">
                            <x-heroicon-o-globe-alt class="w-4 h-4 shrink-0 text-zinc-400" />
                            <a href="{{ $organization->website }}" target="_blank" rel="noopener" class="truncate text-accent-600 hover:underline dark:text-accent-400">{{ $organization->website }}</a>
                        </div>
                    @endif

                    @if ($organization->careers_url)
                        <div class="flex items-center gap-2">
                            <x-heroicon-o-briefcase class="w-4 h-4 shrink-0 text-zinc-400" />
                            <a href="{{ $organization->careers_url }}" target="_blank" rel="noopener" class="truncate text-accent-600 hover:underline dark:text-accent-400">صفحة التوظيف</a>
                        </div>
                    @endif

                    <div class="flex items-center gap-2 text-zinc-600 dark:text-zinc-400">
                        <x-heroicon-o-clock class="w-4 h-4 shrink-0 text-zinc-400" />
                        <span title="{{ $organization->last_careers_check_at?->translatedFormat('d M Y - h:i A') }}">
                            آخر اطلاع: {{ $organization->last_careers_check_at?->diffForHumans() ?? 'لم يتم الاطلاع بعد' }}
                        </span>
                    </div>

                    @if ($organization->linkedin_url)
                        <div class="flex items-center gap-2">
                            <x-heroicon-o-link class="w-4 h-4 shrink-0 text-zinc-400" />
                            <a href="{{ $organization->linkedin_url }}" target="_blank" rel="noopener" class="truncate text-accent-600 hover:underline dark:text-accent-400">LinkedIn</a>
                        </div>
                    @endif
                </dl>

                @if ($organization->notes)
                    <div class="mt-5 border-t border-zinc-100 pt-4 text-sm text-zinc-600 dark:border-zinc-800 dark:text-zinc-400">
                        {{ $organization->notes }}
                    </div>
                @endif

                @if ($organization->careers_url)
                    <form method="POST" action="{{ route('organizations.careers-check', $organization) }}" class="mt-6 border-t border-zinc-100 pt-5 dark:border-zinc-800">
                        @csrf
                        @method('PATCH')
                        <x-secondary-button type="submit" class="w-full">
                            <x-heroicon-o-check-circle class="h-4 w-4" />
                            تسجيل الاطلاع على صفحة التوظيف
                        </x-secondary-button>
                    </form>
                @endif

                <div class="{{ $organization->careers_url ? 'mt-3' : 'mt-6 border-t border-zinc-100 pt-5 dark:border-zinc-800' }} flex gap-2">
                    <a href="{{ route('organizations.edit', $organization) }}" class="flex-1">
                        <x-secondary-button type="button" class="w-full">
                            <x-heroicon-o-pencil-square class="h-4 w-4" />
                            تعديل
                        </x-secondary-button>
                    </a>
                    <button type="button" x-data x-on:click="$dispatch('open-modal', 'delete-organization-{{ $organization->id }}')" class="flex-1">
                        <x-danger-button type="button" class="w-full">
                            <x-heroicon-o-trash class="h-4 w-4" />
                            حذف
                        </x-danger-button>
                    </button>
                </div>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-card dark:border-zinc-800 dark:bg-zinc-900">
                <h3 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">البريد الإلكتروني</h3>

                @if ($organization->emails->isEmpty())
                    <p class="mt-3 text-sm text-zinc-400 dark:text-zinc-500">لا يوجد بريد إلكتروني مسجل.</p>
                @else
                    <ul class="mt-3 space-y-2">
                        @foreach ($organization->emails as $email)
                            <li
                                x-data="{ copied: false }"
                                class="flex items-center justify-between gap-2 rounded-lg border border-zinc-100 px-3 py-2 dark:border-zinc-800"
                            >
                                <div class="min-w-0">
                                    <p class="truncate text-sm text-zinc-700 dark:text-zinc-300">{{ $email->email }}</p>
                                    @if ($email->type)
                                        <p class="text-xs text-zinc-400">{{ $email->type->label() }}</p>
                                    @endif
                                </div>
                                <button
                                    type="button"
                                    x-on:click="navigator.clipboard.writeText('{{ $email->email }}'); copied = true; setTimeout(() => copied = false, 1500)"
                                    class="shrink-0 rounded-lg p-1.5 text-zinc-400 transition hover:bg-zinc-100 hover:text-zinc-600 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                                    title="نسخ"
                                >
                                    <x-heroicon-o-check class="h-4 w-4 text-emerald-500" x-show="copied" x-cloak />
                                    <x-heroicon-o-clipboard-document class="h-4 w-4" x-show="!copied" x-cloak />
                                </button>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-base font-semibold text-zinc-900 dark:text-zinc-100">التقديمات ({{ $organization->applications->count() }})</h3>
                <a href="{{ route('applications.create', ['organization_id' => $organization->id]) }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-accent-600 hover:text-accent-500 dark:text-accent-400">
                    <x-heroicon-o-plus class="h-4 w-4" />
                    تقديم جديد
                </a>
            </div>

            @if ($organization->applications->isEmpty())
                <x-empty-state title="لا توجد تقديمات لهذه الجهة" description="أضف أول تقديم لمتابعة حالته ومواعيده.">
                    <x-slot name="icon">
                        <x-heroicon-o-document-text class="h-6 w-6" />
                    </x-slot>
                    <x-slot name="action">
                        <a href="{{ route('applications.create', ['organization_id' => $organization->id]) }}">
                            <x-primary-button type="button">
                                <x-heroicon-o-plus class="h-4 w-4" />
                                تقديم جديد
                            </x-primary-button>
                        </a>
                    </x-slot>
                </x-empty-state>
            @else
                <div class="space-y-3">
                    @foreach ($organization->applications as $application)
                        <a href="{{ route('applications.show', $application) }}" class="block rounded-xl border border-zinc-200 bg-white p-4 shadow-card transition hover:border-accent-300 dark:border-zinc-800 dark:bg-zinc-900 dark:hover:border-accent-700">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <p class="font-medium text-zinc-900 dark:text-zinc-100">{{ $application->job_title }}</p>
                                    <p class="mt-0.5 text-xs text-zinc-500 dark:text-zinc-400">
                                        {{ $application->opportunity_type->label() }} · قُدّم في {{ $application->created_at->translatedFormat('d M Y') }}
                                    </p>
                                </div>
                                <x-badge :color="$application->status->color()">{{ $application->status->label() }}</x-badge>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <x-confirm-delete-modal
        :name="'delete-organization-'.$organization->id"
        :action="route('organizations.destroy', $organization)"
        title="حذف {{ $organization->name }}؟"
    >
        @if ($organization->applications->isNotEmpty())
            لا يمكن حذف هذه الجهة لأنها مرتبطة بـ {{ $organization->applications->count() }} تقديم. احذف التقديمات المرتبطة بها أولًا.
        @else
            لا يمكن التراجع عن هذا الإجراء بعد الحذف.
        @endif
    </x-confirm-delete-modal>
</x-app-layout>
