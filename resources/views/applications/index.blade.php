<x-app-layout>
    <x-slot name="header">التقديمات</x-slot>

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-bold text-zinc-900 dark:text-zinc-100">التقديمات</h1>
            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">تابع جميع طلبات التوظيف والتدريب الخاصة بك.</p>
        </div>

        <a href="{{ route('applications.create') }}">
            <x-primary-button type="button">
                <x-heroicon-o-plus class="h-4 w-4" />
                تقديم جديد
            </x-primary-button>
        </a>
    </div>

    <form
        method="GET"
        action="{{ route('applications.index') }}"
        x-data
        x-on:input.debounce.400ms="$el.requestSubmit()"
        class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:flex-wrap"
    >
        <div class="relative flex-1 sm:min-w-[16rem]">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="ابحث باسم الجهة أو الوظيفة..."
                class="block w-full rounded-lg border-zinc-300 bg-white ps-10 text-sm text-zinc-900 shadow-sm placeholder:text-zinc-400 focus:border-accent-500 focus:ring-accent-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100 dark:placeholder:text-zinc-500"
            >
        </div>

        <select name="status" onchange="this.form.requestSubmit()" class="rounded-lg border-zinc-300 bg-white text-sm text-zinc-900 shadow-sm focus:border-accent-500 focus:ring-accent-500 sm:w-44 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
            <option value="">كل الحالات</option>
            @foreach ($statuses as $status)
                <option value="{{ $status['value'] }}" @selected(request('status') === $status['value'])>{{ $status['label'] }}</option>
            @endforeach
        </select>

        <select name="type" onchange="this.form.requestSubmit()" class="rounded-lg border-zinc-300 bg-white text-sm text-zinc-900 shadow-sm focus:border-accent-500 focus:ring-accent-500 sm:w-44 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
            <option value="">كل الأنواع</option>
            @foreach ($types as $type)
                <option value="{{ $type['value'] }}" @selected(request('type') === $type['value'])>{{ $type['label'] }}</option>
            @endforeach
        </select>

        <select name="sort" onchange="this.form.requestSubmit()" class="rounded-lg border-zinc-300 bg-white text-sm text-zinc-900 shadow-sm focus:border-accent-500 focus:ring-accent-500 sm:w-44 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
            <option value="newest" @selected(request('sort', 'newest') === 'newest')>الأحدث أولًا</option>
            <option value="oldest" @selected(request('sort') === 'oldest')>الأقدم أولًا</option>
        </select>

        @if (request()->hasAny(['search', 'status', 'type']))
            <a href="{{ route('applications.index') }}" class="text-sm font-medium text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200">
                إعادة تعيين
            </a>
        @endif
    </form>

    @if ($applications->isEmpty())
        <x-empty-state title="لا توجد تقديمات بعد" description="ابدأ بإضافة تقديماتك على الوظائف والتدريب لمتابعة حالتها.">
            <x-slot name="icon">
                <x-heroicon-o-document-text class="h-6 w-6" />
            </x-slot>
            <x-slot name="action">
                <a href="{{ route('applications.create') }}">
                    <x-primary-button type="button">
                        <x-heroicon-o-plus class="h-4 w-4" />
                        تقديم جديد
                    </x-primary-button>
                </a>
            </x-slot>
        </x-empty-state>
    @else
        <!-- Desktop table -->
        <div class="hidden overflow-x-auto rounded-xl border border-zinc-200 bg-white shadow-card md:block dark:border-zinc-800 dark:bg-zinc-900">
            <table class="w-full text-start text-sm">
                <thead class="border-b border-zinc-200 bg-zinc-50 text-xs uppercase tracking-wide text-zinc-500 dark:border-zinc-800 dark:bg-zinc-800/50 dark:text-zinc-400">
                    <tr>
                        <th class="px-5 py-3 text-start font-medium">الجهة</th>
                        <th class="px-5 py-3 text-start font-medium">الوظيفة</th>
                        <th class="px-5 py-3 text-start font-medium">النوع</th>
                        <th class="px-5 py-3 text-start font-medium">الحالة</th>
                        <th class="px-5 py-3 text-start font-medium">تاريخ التقديم</th>
                        <th class="px-5 py-3 text-start font-medium">مواعيد قادمة</th>
                        <th class="px-5 py-3"><span class="sr-only">إجراءات</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @foreach ($applications as $application)
                        <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-800/40">
                            <td class="px-5 py-3.5">
                                <a href="{{ route('organizations.show', $application->organization) }}" class="font-medium text-zinc-900 hover:text-accent-600 dark:text-zinc-100 dark:hover:text-accent-400">
                                    {{ $application->organization->name }}
                                </a>
                            </td>
                            <td class="px-5 py-3.5">
                                <a href="{{ route('applications.show', $application) }}" class="text-zinc-700 hover:text-accent-600 dark:text-zinc-300 dark:hover:text-accent-400">
                                    {{ $application->job_title }}
                                </a>
                            </td>
                            <td class="px-5 py-3.5">
                                <x-badge :color="$application->opportunity_type->color()">{{ $application->opportunity_type->label() }}</x-badge>
                            </td>
                            <td class="px-5 py-3.5">
                                <x-badge :color="$application->status->color()">{{ $application->status->label() }}</x-badge>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-zinc-600 dark:text-zinc-400">{{ $application->created_at->translatedFormat('d M Y') }}</td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-zinc-600 dark:text-zinc-400">
                                @if ($application->interview_date)
                                    <span class="flex items-center gap-1 text-indigo-600 dark:text-indigo-400"><x-heroicon-o-user-group class="h-3.5 w-3.5" /> {{ $application->interview_date->translatedFormat('d M، H:i') }}</span>
                                @elseif ($application->test_date)
                                    <span class="flex items-center gap-1 text-violet-600 dark:text-violet-400"><x-heroicon-o-pencil-square class="h-3.5 w-3.5" /> {{ $application->test_date->translatedFormat('d M، H:i') }}</span>
                                @else
                                    <span class="text-zinc-400">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('applications.show', $application) }}" title="عرض" class="rounded-lg p-2 text-zinc-400 transition hover:bg-zinc-100 hover:text-zinc-600 dark:hover:bg-zinc-800 dark:hover:text-zinc-200">
                                        <x-heroicon-o-eye class="h-4.5 w-4.5" />
                                    </a>
                                    <a href="{{ route('applications.edit', $application) }}" title="تعديل" class="rounded-lg p-2 text-zinc-400 transition hover:bg-zinc-100 hover:text-zinc-600 dark:hover:bg-zinc-800 dark:hover:text-zinc-200">
                                        <x-heroicon-o-pencil-square class="h-4.5 w-4.5" />
                                    </a>
                                    <button type="button" x-data x-on:click="$dispatch('open-modal', 'delete-application-{{ $application->id }}')" title="حذف" class="rounded-lg p-2 text-zinc-400 transition hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-500/10 dark:hover:text-rose-400">
                                        <x-heroicon-o-trash class="h-4.5 w-4.5" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Mobile cards -->
        <div class="space-y-3 md:hidden">
            @foreach ($applications as $application)
                <div class="rounded-xl border border-zinc-200 bg-white p-4 shadow-card dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <a href="{{ route('applications.show', $application) }}" class="block truncate font-semibold text-zinc-900 dark:text-zinc-100">{{ $application->job_title }}</a>
                            <a href="{{ route('organizations.show', $application->organization) }}" class="block truncate text-sm text-zinc-500 dark:text-zinc-400">{{ $application->organization->name }}</a>
                        </div>
                        <x-badge :color="$application->status->color()">{{ $application->status->label() }}</x-badge>
                    </div>
                    <div class="mt-2 flex flex-wrap items-center gap-3 text-sm text-zinc-500 dark:text-zinc-400">
                        <x-badge :color="$application->opportunity_type->color()" :dot="false">{{ $application->opportunity_type->label() }}</x-badge>
                        <span>{{ $application->created_at->translatedFormat('d M Y') }}</span>
                    </div>
                    <div class="mt-3 flex items-center gap-2 border-t border-zinc-100 pt-3 dark:border-zinc-800">
                        <a href="{{ route('applications.show', $application) }}" class="flex-1 rounded-lg py-2 text-center text-sm font-medium text-zinc-600 hover:bg-zinc-50 dark:text-zinc-300 dark:hover:bg-zinc-800">عرض</a>
                        <a href="{{ route('applications.edit', $application) }}" class="flex-1 rounded-lg py-2 text-center text-sm font-medium text-zinc-600 hover:bg-zinc-50 dark:text-zinc-300 dark:hover:bg-zinc-800">تعديل</a>
                        <button type="button" x-data x-on:click="$dispatch('open-modal', 'delete-application-{{ $application->id }}')" class="flex-1 rounded-lg py-2 text-center text-sm font-medium text-rose-600 hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-500/10">حذف</button>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $applications->links() }}
        </div>
    @endif

    @foreach ($applications as $application)
        <x-confirm-delete-modal
            :name="'delete-application-'.$application->id"
            :action="route('applications.destroy', $application)"
            title="حذف تقديم {{ $application->job_title }}؟"
        >
            لا يمكن التراجع عن هذا الإجراء بعد الحذف.
        </x-confirm-delete-modal>
    @endforeach
</x-app-layout>
