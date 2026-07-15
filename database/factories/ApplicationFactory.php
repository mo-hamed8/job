<?php

namespace Database\Factories;

use App\Enums\ApplicationStatus;
use App\Enums\OpportunityType;
use App\Models\Application;
use App\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Application>
 */
class ApplicationFactory extends Factory
{
    protected $model = Application::class;

    private const JOB_TITLES = [
        'مطور برمجيات', 'محلل بيانات', 'مهندس شبكات', 'أخصائي موارد بشرية',
        'محاسب مالي', 'مهندس أمن معلومات', 'مصمم تجربة مستخدم', 'أخصائي تسويق رقمي',
        'مهندس ذكاء اصطناعي', 'أخصائي دعم فني', 'مدير مشروع', 'محلل أعمال',
    ];

    public function definition(): array
    {
        $status = $this->faker->randomElement(ApplicationStatus::cases());
        $hasReachedTest = in_array($status, [ApplicationStatus::Test, ApplicationStatus::Interview, ApplicationStatus::Accepted, ApplicationStatus::Rejected], true);
        $hasReachedInterview = in_array($status, [ApplicationStatus::Interview, ApplicationStatus::Accepted, ApplicationStatus::Rejected], true);

        return [
            'organization_id' => Organization::factory(),
            'job_title' => $this->faker->randomElement(self::JOB_TITLES),
            'opportunity_type' => $this->faker->randomElement(OpportunityType::cases()),
            'status' => $status,
            'job_url' => $this->faker->boolean(70) ? $this->faker->url() : null,
            'closing_date' => $this->faker->boolean(60) ? $this->faker->dateTimeBetween('now', '+2 months') : null,
            'test_date' => $hasReachedTest ? $this->faker->dateTimeBetween('-1 month', '+2 weeks') : null,
            'interview_date' => $hasReachedInterview ? $this->faker->dateTimeBetween('-2 weeks', '+3 weeks') : null,
            'notes' => $this->faker->boolean(25) ? $this->faker->sentence(12) : null,
            'created_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
        ];
    }
}
