@php
    $exampleJson = json_encode([
        [
            'name' => 'شركة أرامكو',
            'type' => 'شركة',
            'city' => 'الظهران',
            'website' => 'https://www.aramco.com',
            'careers_url' => 'https://careers.aramco.com',
            'linkedin' => 'https://www.linkedin.com/company/aramco',
            'emails' => ['careers@aramco.com', 'internship@aramco.com'],
            'notes' => 'برنامج التدريب الصيفي',
        ],
        [
            'name' => 'سدايا',
            'type' => 'جهة حكومية',
            'city' => 'الرياض',
            'website' => 'https://sdaia.gov.sa',
            'careers_url' => 'https://careers.sdaia.gov.sa',
            'linkedin' => 'https://www.linkedin.com/company/sdaia',
            'emails' => ['jobs@sdaia.gov.sa'],
            'notes' => '',
        ],
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
@endphp

<x-app-layout>
    <x-slot name="header">استيراد الجهات</x-slot>

    <div
        x-data="organizationImport(@js($exampleJson), @js($types), '{{ route('organizations.import.store') }}')"
        class="mx-auto max-w-4xl"
    >
        <div class="mb-6">
            <a href="{{ route('organizations.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200">
                <x-heroicon-o-arrow-right class="h-4 w-4" />
                رجوع إلى الجهات
            </a>
        </div>

        <div class="mb-6">
            <h1 class="text-xl font-bold text-zinc-900 dark:text-zinc-100">استيراد الجهات</h1>
            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                الصق بيانات الجهات بصيغة JSON لإضافتها دفعة واحدة بدلًا من إدخالها يدويًا واحدة تلو الأخرى.
            </p>
        </div>

        <!-- Example section -->
        <div class="mb-6 rounded-xl border border-zinc-200 bg-white shadow-card dark:border-zinc-800 dark:bg-zinc-900">
            <div class="flex items-center justify-between border-b border-zinc-200 px-5 py-3 dark:border-zinc-800">
                <h2 class="flex items-center gap-2 text-sm font-semibold text-zinc-900 dark:text-zinc-100">
                    <x-heroicon-o-code-bracket class="h-4 w-4 text-zinc-400" />
                    مثال جاهز على الصيغة الصحيحة
                </h2>
                <div class="flex items-center gap-2">
                    <button type="button" x-on:click="useExample()" class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-300 px-3 py-1.5 text-xs font-medium text-zinc-700 transition hover:bg-zinc-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">
                        <x-heroicon-o-arrow-down-tray class="h-3.5 w-3.5" />
                        استخدام هذا المثال
                    </button>
                    <button type="button" x-on:click="copyExample()" class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-300 px-3 py-1.5 text-xs font-medium text-zinc-700 transition hover:bg-zinc-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">
                        <x-heroicon-o-clipboard-document class="h-3.5 w-3.5" />
                        نسخ المثال
                    </button>
                </div>
            </div>
            <pre class="max-h-64 overflow-auto rounded-b-xl bg-zinc-50 p-4 text-xs leading-relaxed text-zinc-700 dark:bg-zinc-950 dark:text-zinc-300" style="font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;" x-text="exampleJson"></pre>
        </div>

        <!-- Input card -->
        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-card sm:p-8 dark:border-zinc-800 dark:bg-zinc-900">
            <div class="mb-4 flex items-center justify-between">
                <x-input-label for="json-input" value="بيانات JSON" />
                <span class="text-xs text-zinc-400 dark:text-zinc-500" x-show="jsonInput.trim() !== ''" x-text="jsonInput.length + ' حرف'"></span>
            </div>

            <textarea
                id="json-input"
                x-model="jsonInput"
                rows="16"
                spellcheck="false"
                placeholder='[
  {
    "name": "شركة أرامكو",
    "type": "شركة",
    "city": "الظهران",
    "website": "https://www.aramco.com",
    "emails": ["careers@aramco.com"]
  }
]'
                class="block w-full rounded-lg border-zinc-300 bg-white text-xs leading-relaxed text-zinc-900 shadow-sm transition placeholder:text-zinc-400 focus:border-accent-500 focus:ring-accent-500 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100 dark:placeholder:text-zinc-600 dark:focus:border-accent-500 dark:focus:ring-accent-500"
                style="font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;"
            ></textarea>

            <!-- Validation result panel -->


            <div class="mt-6 flex flex-col gap-3 border-t border-zinc-200 pt-6 sm:flex-row sm:items-center sm:justify-between dark:border-zinc-800">
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" x-on:click="formatJson()" :disabled="jsonInput.trim() === ''" class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-300 px-3 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-50 disabled:cursor-not-allowed disabled:opacity-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">
                        <x-heroicon-o-sparkles class="h-4 w-4" />
                        تنسيق JSON
                    </button>
                    <button type="button" x-on:click="clearAll()" :disabled="jsonInput.trim() === '' && !report" class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-300 px-3 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-50 disabled:cursor-not-allowed disabled:opacity-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">
                        <x-heroicon-o-trash class="h-4 w-4" />
                        مسح
                    </button>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <x-secondary-button type="button" x-on:click="validateJson()" x-bind:disabled="jsonInput.trim() === ''">
                        <x-heroicon-o-shield-check class="h-4 w-4" />
                        التحقق من البيانات
                    </x-secondary-button>

                    <x-primary-button type="button" x-on:click="importOrganizations()" x-bind:disabled="importing || jsonInput.trim() === ''">
                        <svg x-show="importing" class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                        <x-heroicon-o-arrow-up-tray class="h-4 w-4" x-show="!importing" />
                        <span x-text="importing ? 'جاري الاستيراد...' : 'استيراد الجهات'"></span>
                    </x-primary-button>
                </div>
            </div>
        </div>

        <!-- Import report -->
        <div x-show="report !== null" x-cloak class="mt-6 rounded-xl border border-zinc-200 bg-white p-6 shadow-card sm:p-8 dark:border-zinc-800 dark:bg-zinc-900">
            <h2 class="mb-4 text-sm font-semibold text-zinc-900 dark:text-zinc-100">تقرير الاستيراد</h2>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="flex items-center gap-4 rounded-xl border border-zinc-200 p-5 dark:border-zinc-800">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                        <x-heroicon-o-check-circle class="h-5 w-5" />
                    </div>
                    <div class="min-w-0">
                        <p class="text-2xl font-bold text-zinc-900 dark:text-zinc-100" x-text="report ? report.created.count : 0"></p>
                        <p class="truncate text-sm text-zinc-500 dark:text-zinc-400">تمت إضافتها</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 rounded-xl border border-zinc-200 p-5 dark:border-zinc-800">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400">
                        <x-heroicon-o-forward class="h-5 w-5" />
                    </div>
                    <div class="min-w-0">
                        <p class="text-2xl font-bold text-zinc-900 dark:text-zinc-100" x-text="report ? report.skipped.count : 0"></p>
                        <p class="truncate text-sm text-zinc-500 dark:text-zinc-400">تم تجاهلها (موجودة مسبقًا)</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 rounded-xl border border-zinc-200 p-5 dark:border-zinc-800">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-600 dark:bg-rose-500/10 dark:text-rose-400">
                        <x-heroicon-o-x-circle class="h-5 w-5" />
                    </div>
                    <div class="min-w-0">
                        <p class="text-2xl font-bold text-zinc-900 dark:text-zinc-100" x-text="report ? report.errors.count : 0"></p>
                        <p class="truncate text-sm text-zinc-500 dark:text-zinc-400">أخطاء</p>
                    </div>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2" x-show="report && (report.skipped.names.length > 0 || report.errors.items.length > 0)">
                <div x-show="report && report.skipped.names.length > 0">
                    <h3 class="mb-2 text-sm font-semibold text-zinc-900 dark:text-zinc-100">الجهات المتجاهلة</h3>
                    <ul class="space-y-1.5">
                        <template x-for="(name, index) in (report ? report.skipped.names : [])" :key="index">
                            <li class="flex items-center gap-2 rounded-lg bg-amber-50 px-3 py-2 text-sm text-amber-700 dark:bg-amber-500/10 dark:text-amber-400">
                                <x-heroicon-o-forward class="h-4 w-4 shrink-0" />
                                <span x-text="name"></span>
                            </li>
                        </template>
                    </ul>
                </div>

                <div x-show="report && report.errors.items.length > 0">
                    <h3 class="mb-2 text-sm font-semibold text-zinc-900 dark:text-zinc-100">الجهات التي فشل استيرادها</h3>
                    <ul class="space-y-1.5">
                        <template x-for="(item, index) in (report ? report.errors.items : [])" :key="index">
                            <li class="rounded-lg bg-rose-50 px-3 py-2 text-sm text-rose-700 dark:bg-rose-500/10 dark:text-rose-400">
                                <span class="font-medium" x-text="item.name"></span>
                                <span class="block text-xs opacity-90" x-text="item.reason"></span>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
