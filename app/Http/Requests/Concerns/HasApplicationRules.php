<?php

namespace App\Http\Requests\Concerns;

use App\Enums\ApplicationStatus;
use App\Enums\OpportunityType;
use Illuminate\Validation\Rule;

trait HasApplicationRules
{
    protected function applicationRules(): array
    {
        return [
            'organization_id' => ['required', 'integer', Rule::exists('organizations', 'id')],
            'job_title' => ['required', 'string', 'max:255'],
            'opportunity_type' => ['required', Rule::enum(OpportunityType::class)],
            'status' => ['required', Rule::enum(ApplicationStatus::class)],
            'job_url' => ['nullable', 'url', 'max:255'],
            'closing_date' => ['nullable', 'date'],
            'test_date' => ['nullable', 'date'],
            'interview_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'organization_id' => 'الجهة',
            'job_title' => 'اسم الوظيفة',
            'opportunity_type' => 'نوع الفرصة',
            'status' => 'حالة التقديم',
            'job_url' => 'رابط الإعلان',
            'closing_date' => 'موعد إغلاق التقديم',
            'test_date' => 'موعد الاختبار',
            'interview_date' => 'موعد المقابلة',
            'notes' => 'الملاحظات',
        ];
    }
}
