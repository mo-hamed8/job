<x-app-layout>
    <x-slot name="header">الجهات</x-slot>

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-bold text-zinc-900 dark:text-zinc-100">الجهات</h1>
            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">إدارة الجهات التي ترغب بالتقديم عليها.</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('organizations.import') }}">
                <x-secondary-button type="button">
                    <x-heroicon-o-arrow-up-tray class="h-4 w-4" />
                    استيراد الجهات
                </x-secondary-button>
            </a>
            <a href="{{ route('organizations.create') }}">
                <x-primary-button type="button">
                    <x-heroicon-o-plus class="h-4 w-4" />
                    إضافة جهة جديدة
                </x-primary-button>
            </a>
        </div>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-stat-card color="rose" label="لم يتم الاطلاع عليها" :value="$careersNeverCheckedCount">
            <x-slot name="icon">
                <x-heroicon-o-eye-slash class="h-5 w-5" />
            </x-slot>
        </x-stat-card>
        <x-stat-card color="amber" label="لم تُفحص منذ أكثر من شهر" :value="$careersOverMonthCount">
            <x-slot name="icon">
                <x-heroicon-o-clock class="h-5 w-5" />
            </x-slot>
        </x-stat-card>
        <x-stat-card color="rose" label="لم تُفحص منذ أكثر من 3 أشهر" :value="$careersOverThreeMonthsCount">
            <x-slot name="icon">
                <x-heroicon-o-calendar class="h-5 w-5" />
            </x-slot>
        </x-stat-card>
    </div>

    <form
        method="GET"
        action="{{ route('organizations.index') }}"
        x-data
        x-on:input.debounce.400ms="$el.requestSubmit()"
        class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center"
    >
        <div class="relative flex-1">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="ابحث باسم الجهة..."
                class="block w-full rounded-lg border-zinc-300 bg-white ps-10 text-sm text-zinc-900 shadow-sm placeholder:text-zinc-400 focus:border-accent-500 focus:ring-accent-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100 dark:placeholder:text-zinc-500"
            >
        </div>

        <select name="type" onchange="this.form.requestSubmit()" class="rounded-lg border-zinc-300 bg-white text-sm text-zinc-900 shadow-sm focus:border-accent-500 focus:ring-accent-500 sm:w-44 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
            <option value="">كل الأنواع</option>
            @foreach ($types as $type)
                <option value="{{ $type['value'] }}" @selected(request('type') === $type['value'])>{{ $type['label'] }}</option>
            @endforeach
        </select>

        <select name="careers_status" onchange="this.form.requestSubmit()" class="rounded-lg border-zinc-300 bg-white text-sm text-zinc-900 shadow-sm focus:border-accent-500 focus:ring-accent-500 sm:w-52 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
            <option value="">كل حالات الاطلاع</option>
            <option value="never" @selected(request('careers_status') === 'never')>لم يتم الاطلاع عليها مطلقًا</option>
            <option value="week" @selected(request('careers_status') === 'week')>آخر اطلاع قبل أكثر من أسبوع</option>
            <option value="two_weeks" @selected(request('careers_status') === 'two_weeks')>آخر اطلاع قبل أكثر من أسبوعين</option>
            <option value="month" @selected(request('careers_status') === 'month')>آخر اطلاع قبل أكثر من شهر</option>
            <option value="three_months" @selected(request('careers_status') === 'three_months')>آخر اطلاع قبل أكثر من 3 أشهر</option>
            <option value="six_months" @selected(request('careers_status') === 'six_months')>آخر اطلاع قبل أكثر من 6 أشهر</option>
            <option value="year" @selected(request('careers_status') === 'year')>آخر اطلاع قبل أكثر من سنة</option>
        </select>

        <select name="sort" onchange="this.form.requestSubmit()" class="rounded-lg border-zinc-300 bg-white text-sm text-zinc-900 shadow-sm focus:border-accent-500 focus:ring-accent-500 sm:w-44 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
            <option value="name" @selected(request('sort', 'name') === 'name')>ترتيب: الاسم</option>
            <option value="city" @selected(request('sort') === 'city')>ترتيب: المدينة</option>
            <option value="type" @selected(request('sort') === 'type')>ترتيب: النوع</option>
            <option value="created_at" @selected(request('sort') === 'created_at')>ترتيب: تاريخ الإضافة</option>
            <option value="careers_oldest" @selected(request('sort') === 'careers_oldest')>ترتيب: الأقدم اطلاعًا</option>
            <option value="careers_newest" @selected(request('sort') === 'careers_newest')>ترتيب: الأحدث اطلاعًا</option>
        </select>

        @if (request()->hasAny(['search', 'type', 'careers_status']))
            <a href="{{ route('organizations.index') }}" class="text-sm font-medium text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200">
                إعادة تعيين
            </a>
        @endif
    </form>

    @if ($organizations->isEmpty())
        <x-empty-state title="لا توجد جهات بعد" description="ابدأ بإضافة الجهات التي ترغب بالتقديم عليها لمتابعة تقديماتك بسهولة.">
            <x-slot name="icon">
                <x-heroicon-o-building-office-2 class="h-6 w-6" />
            </x-slot>
            <x-slot name="action">
                <a href="{{ route('organizations.create') }}">
                    <x-primary-button type="button">
                        <x-heroicon-o-plus class="h-4 w-4" />
                        إضافة جهة جديدة
                    </x-primary-button>
                </a>
            </x-slot>
        </x-empty-state>
    @else
        <!-- Desktop table -->
        <div class="hidden overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-card md:block dark:border-zinc-800 dark:bg-zinc-900">
            <table class="w-full text-start text-sm">
                <thead class="border-b border-zinc-200 bg-zinc-50 text-xs uppercase tracking-wide text-zinc-500 dark:border-zinc-800 dark:bg-zinc-800/50 dark:text-zinc-400">
                    <tr>
                        <th class="px-5 py-3 text-start font-medium">الجهة</th>
                        <th class="px-5 py-3 text-start font-medium">النوع</th>
                        <th class="px-5 py-3 text-start font-medium">المدينة</th>
                        <th class="px-5 py-3 text-start font-medium">التقديمات</th>
                        <th class="px-5 py-3 text-start font-medium">الإيميلات</th>
                        <th class="px-5 py-3 text-start font-medium">آخر اطلاع</th>
                        <th class="px-5 py-3"><span class="sr-only">إجراءات</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @foreach ($organizations as $organization)
                        <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-800/40">
                            <td class="px-5 py-3.5">
                                <a href="{{ route('organizations.show', $organization) }}" class="font-medium text-zinc-900 hover:text-accent-600 dark:text-zinc-100 dark:hover:text-accent-400">
                                    {{ $organization->name }}
                                </a>
                            </td>
                            <td class="px-5 py-3.5">
                                <x-badge :color="$organization->type->color()">{{ $organization->type->label() }}</x-badge>
                            </td>
                            <td class="px-5 py-3.5 text-zinc-600 dark:text-zinc-400">{{ $organization->city ?: '—' }}</td>
                            <td class="px-5 py-3.5 text-zinc-600 dark:text-zinc-400">{{ $organization->applications_count }}</td>
                            <td class="px-5 py-3.5 text-zinc-600 dark:text-zinc-400">{{ $organization->emails_count }}</td>
                            <td class="px-5 py-3.5">
                                <x-badge :color="$organization->careersCheckBadgeColor()" title="{{ $organization->last_careers_check_at?->translatedFormat('d M Y - h:i A') }}">
                                    {{ $organization->last_careers_check_at?->diffForHumans() ?? 'لم يتم الاطلاع بعد' }}
                                </x-badge>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('organizations.show', $organization) }}" title="عرض" class="rounded-lg p-2 text-zinc-400 transition hover:bg-zinc-100 hover:text-zinc-600 dark:hover:bg-zinc-800 dark:hover:text-zinc-200">
                                        <x-heroicon-o-eye class="w-4 h-4" />
                                    </a>
                                    <a href="{{ route('organizations.edit', $organization) }}" title="تعديل" class="rounded-lg p-2 text-zinc-400 transition hover:bg-zinc-100 hover:text-zinc-600 dark:hover:bg-zinc-800 dark:hover:text-zinc-200">
                                        <x-heroicon-o-pencil-square class="w-4 h-4" />
                                    </a>
                                    <button type="button" x-data x-on:click="$dispatch('open-modal', 'delete-organization-{{ $organization->id }}')" title="حذف" class="rounded-lg p-2 text-zinc-400 transition hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-500/10 dark:hover:text-rose-400">
                                        <x-heroicon-o-trash class="w-4 h-4" />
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
            @foreach ($organizations as $organization)
                <div class="rounded-xl border border-zinc-200 bg-white p-4 shadow-card dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="flex items-start justify-between gap-3">
                        <a href="{{ route('organizations.show', $organization) }}" class="font-semibold text-zinc-900 dark:text-zinc-100">
                            {{ $organization->name }}
                        </a>
                        <x-badge :color="$organization->type->color()">{{ $organization->type->label() }}</x-badge>
                    </div>
                    <div class="mt-2 flex items-center gap-4 text-sm text-zinc-500 dark:text-zinc-400">
                        <span class="flex items-center gap-1"><x-heroicon-o-map-pin class="h-4 w-4" /> {{ $organization->city ?: '—' }}</span>
                        <span class="flex items-center gap-1"><x-heroicon-o-document-text class="h-4 w-4" /> {{ $organization->applications_count }} تقديم</span>
                        <span class="flex items-center gap-1"><x-heroicon-o-envelope class="h-4 w-4" /> {{ $organization->emails_count }}</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1.5 text-xs text-zinc-500 dark:text-zinc-400">
                        <x-heroicon-o-clock class="h-3.5 w-3.5" />
                        آخر اطلاع: {{ $organization->last_careers_check_at?->diffForHumans() ?? 'لم يتم الاطلاع بعد' }}
                    </div>
                    <div class="mt-3 flex items-center gap-2 border-t border-zinc-100 pt-3 dark:border-zinc-800">
                        <a href="{{ route('organizations.show', $organization) }}" class="flex-1 rounded-lg py-2 text-center text-sm font-medium text-zinc-600 hover:bg-zinc-50 dark:text-zinc-300 dark:hover:bg-zinc-800">عرض</a>
                        <a href="{{ route('organizations.edit', $organization) }}" class="flex-1 rounded-lg py-2 text-center text-sm font-medium text-zinc-600 hover:bg-zinc-50 dark:text-zinc-300 dark:hover:bg-zinc-800">تعديل</a>
                        <button type="button" x-data x-on:click="$dispatch('open-modal', 'delete-organization-{{ $organization->id }}')" class="flex-1 rounded-lg py-2 text-center text-sm font-medium text-rose-600 hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-500/10">حذف</button>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $organizations->links() }}
        </div>
    @endif

    @foreach ($organizations as $organization)
        <x-confirm-delete-modal
            :name="'delete-organization-'.$organization->id"
            :action="route('organizations.destroy', $organization)"
            title="حذف {{ $organization->name }}؟"
        >
            @if ($organization->applications_count > 0)
                لا يمكن حذف هذه الجهة لأنها مرتبطة بـ {{ $organization->applications_count }} تقديم. احذف التقديمات المرتبطة بها أولًا.
            @else
                لا يمكن التراجع عن هذا الإجراء بعد الحذف.
            @endif
        </x-confirm-delete-modal>
    @endforeach
</x-app-layout>
