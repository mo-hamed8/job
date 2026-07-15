<?php

namespace App\Http\Requests\Concerns;

use App\Enums\OrganizationEmailType;
use App\Enums\OrganizationType;
use Illuminate\Validation\Rule;

trait HasOrganizationRules
{
    protected function organizationRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::enum(OrganizationType::class)],
            'city' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'careers_url' => ['nullable', 'url', 'max:255'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'notes' => ['nullable', 'string', 'max:5000'],

            'emails' => ['nullable', 'array'],
            'emails.*.email' => ['required', 'email', 'max:255'],
            'emails.*.type' => ['nullable', Rule::enum(OrganizationEmailType::class)],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'اسم الجهة',
            'type' => 'نوع الجهة',
            'city' => 'المدينة',
            'website' => 'الموقع الإلكتروني',
            'careers_url' => 'رابط صفحة التوظيف',
            'linkedin_url' => 'رابط LinkedIn',
            'notes' => 'الملاحظات',
            'emails.*.email' => 'البريد الإلكتروني',
            'emails.*.type' => 'نوع البريد',
        ];
    }
}
