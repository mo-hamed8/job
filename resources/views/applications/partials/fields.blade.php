@php
    $application = $application ?? null;
    $selectedOrganizationId = old('organization_id', $application->organization_id ?? ($selectedOrganizationId ?? null));
@endphp

<div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <x-input-label for="organization_id" value="الجهة" />
        <x-select-input id="organization_id" name="organization_id" class="mt-1 w-full" required>
            <option value="" disabled @selected(! $selectedOrganizationId)>اختر الجهة...</option>
            @foreach ($organizations as $organization)
                <option value="{{ $organization->id }}" @selected((int) $selectedOrganizationId === $organization->id)>
                    {{ $organization->name }}
                </option>
            @endforeach
        </x-select-input>
        <x-input-error :messages="$errors->get('organization_id')" class="mt-2" />

        @if ($organizations->isEmpty())
            <p class="mt-2 text-sm text-amber-600 dark:text-amber-400">
                لا توجد جهات مضافة بعد.
                <a href="{{ route('organizations.create') }}" class="underline">أضف جهة أولًا</a>
            </p>
        @endif
    </div>

    <div class="sm:col-span-2">
        <x-input-label for="job_title" value="اسم الوظيفة" />
        <x-text-input id="job_title" name="job_title" type="text" class="mt-1 w-full" :value="old('job_title', $application->job_title ?? '')" required autofocus />
        <x-input-error :messages="$errors->get('job_title')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="opportunity_type" value="نوع الفرصة" />
        <x-select-input id="opportunity_type" name="opportunity_type" class="mt-1 w-full">
            @foreach ($types as $type)
                <option value="{{ $type['value'] }}" @selected(old('opportunity_type', $application->opportunity_type->value ?? 'job') === $type['value'])>
                    {{ $type['label'] }}
                </option>
            @endforeach
        </x-select-input>
        <x-input-error :messages="$errors->get('opportunity_type')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="status" value="حالة التقديم" />
        <x-select-input id="status" name="status" class="mt-1 w-full">
            @foreach ($statuses as $status)
                <option value="{{ $status['value'] }}" @selected(old('status', $application->status->value ?? 'applied') === $status['value'])>
                    {{ $status['label'] }}
                </option>
            @endforeach
        </x-select-input>
        <x-input-error :messages="$errors->get('status')" class="mt-2" />
    </div>

    <div class="sm:col-span-2">
        <x-input-label for="job_url" value="رابط إعلان الوظيفة" />
        <x-text-input id="job_url" name="job_url" type="url" placeholder="https://" class="mt-1 w-full" :value="old('job_url', $application->job_url ?? '')" />
        <x-input-error :messages="$errors->get('job_url')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="closing_date" value="موعد إغلاق التقديم" />
        <x-text-input id="closing_date" name="closing_date" type="date" class="mt-1 w-full" :value="old('closing_date', optional($application->closing_date ?? null)->format('Y-m-d'))" />
        <x-input-error :messages="$errors->get('closing_date')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="test_date" value="موعد الاختبار" />
        <x-text-input id="test_date" name="test_date" type="datetime-local" class="mt-1 w-full" :value="old('test_date', optional($application->test_date ?? null)->format('Y-m-d\TH:i'))" />
        <x-input-error :messages="$errors->get('test_date')" class="mt-2" />
    </div>

    <div class="sm:col-span-2">
        <x-input-label for="interview_date" value="موعد المقابلة" />
        <x-text-input id="interview_date" name="interview_date" type="datetime-local" class="mt-1 w-full sm:w-1/2" :value="old('interview_date', optional($application->interview_date ?? null)->format('Y-m-d\TH:i'))" />
        <x-input-error :messages="$errors->get('interview_date')" class="mt-2" />
    </div>

    <div class="sm:col-span-2">
        <x-input-label for="notes" value="ملاحظات" />
        <x-textarea-input id="notes" name="notes" class="mt-1 w-full">{{ old('notes', $application->notes ?? '') }}</x-textarea-input>
        <x-input-error :messages="$errors->get('notes')" class="mt-2" />
    </div>
</div>
