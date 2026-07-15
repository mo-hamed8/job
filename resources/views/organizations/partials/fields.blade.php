@php
    $emailTypes = \App\Enums\OrganizationEmailType::options();
    $existingEmails = ($organization ?? null)?->emails->map(fn ($email) => [
        'email' => $email->email,
        'type' => $email->type?->value,
    ])->values() ?? [];
@endphp

<div class="space-y-6">
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <x-input-label for="name" value="اسم الجهة" />
            <x-text-input id="name" name="name" type="text" class="mt-1 w-full" :value="old('name', $organization->name ?? '')" required autofocus />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="type" value="نوع الجهة" />
            <x-select-input id="type" name="type" class="mt-1 w-full">
                @foreach ($types as $type)
                    <option value="{{ $type['value'] }}" @selected(old('type', $organization->type->value ?? 'company') === $type['value'])>
                        {{ $type['label'] }}
                    </option>
                @endforeach
            </x-select-input>
            <x-input-error :messages="$errors->get('type')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="city" value="المدينة" />
            <x-text-input id="city" name="city" type="text" class="mt-1 w-full" :value="old('city', $organization->city ?? '')" />
            <x-input-error :messages="$errors->get('city')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="website" value="الموقع الإلكتروني" />
            <x-text-input id="website" name="website" type="url" placeholder="https://" class="mt-1 w-full" :value="old('website', $organization->website ?? '')" />
            <x-input-error :messages="$errors->get('website')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="careers_url" value="رابط صفحة التوظيف" />
            <x-text-input id="careers_url" name="careers_url" type="url" placeholder="https://" class="mt-1 w-full" :value="old('careers_url', $organization->careers_url ?? '')" />
            <x-input-error :messages="$errors->get('careers_url')" class="mt-2" />
        </div>

        <div class="sm:col-span-2">
            <x-input-label for="linkedin_url" value="رابط LinkedIn" />
            <x-text-input id="linkedin_url" name="linkedin_url" type="url" placeholder="https://linkedin.com/company/..." class="mt-1 w-full" :value="old('linkedin_url', $organization->linkedin_url ?? '')" />
            <x-input-error :messages="$errors->get('linkedin_url')" class="mt-2" />
        </div>

        <div class="sm:col-span-2">
            <x-input-label for="notes" value="ملاحظات" />
            <x-textarea-input id="notes" name="notes" class="mt-1 w-full">{{ old('notes', $organization->notes ?? '') }}</x-textarea-input>
            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
        </div>
    </div>

    <div
        x-data="{
            emails: @js(old('emails', $existingEmails)),
            add() { this.emails.push({ email: '', type: '' }) },
            remove(index) { this.emails.splice(index, 1) },
        }"
        class="border-t border-zinc-200 pt-6 dark:border-zinc-800"
    >
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">البريد الإلكتروني</h3>
                <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">أضف عنوانًا أو أكثر للتواصل مع هذه الجهة.</p>
            </div>
            <button type="button" x-on:click="add()" class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-300 px-3 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">
                <x-heroicon-o-plus class="h-4 w-4" />
                إضافة بريد
            </button>
        </div>

        <div class="mt-4 space-y-3">
            <template x-if="emails.length === 0">
                <p class="text-sm text-zinc-400 dark:text-zinc-500">لم تتم إضافة أي بريد إلكتروني بعد.</p>
            </template>

            <template x-for="(row, index) in emails" :key="index">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start">
                    <div class="flex-1">
                        <input
                            type="email"
                            :name="'emails[' + index + '][email]'"
                            x-model="row.email"
                            placeholder="name@example.com"
                            class="block w-full rounded-lg border-zinc-300 bg-white text-sm text-zinc-900 shadow-sm transition placeholder:text-zinc-400 focus:border-accent-500 focus:ring-accent-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100 dark:placeholder:text-zinc-500 dark:focus:border-accent-500 dark:focus:ring-accent-500"
                        >
                    </div>
                    <div class="sm:w-48">
                        <select
                            :name="'emails[' + index + '][type]'"
                            x-model="row.type"
                            class="block w-full rounded-lg border-zinc-300 bg-white text-sm text-zinc-900 shadow-sm transition focus:border-accent-500 focus:ring-accent-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100 dark:focus:border-accent-500 dark:focus:ring-accent-500"
                        >
                            <option value="">بدون تصنيف</option>
                            @foreach ($emailTypes as $emailType)
                                <option value="{{ $emailType['value'] }}">{{ $emailType['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="button" x-on:click="remove(index)" class="shrink-0 rounded-lg p-2.5 text-zinc-400 transition hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-500/10 dark:hover:text-rose-400">
                        <x-heroicon-o-trash class="h-4.5 w-4.5" />
                        <span class="sr-only">حذف البريد</span>
                    </button>
                </div>
            </template>
        </div>
        <x-input-error :messages="$errors->get('emails.*.email')" class="mt-2" />
    </div>
</div>
