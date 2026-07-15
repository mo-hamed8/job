<?php

namespace Database\Factories;

use App\Enums\OrganizationType;
use App\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Organization>
 */
class OrganizationFactory extends Factory
{
    protected $model = Organization::class;

    private const CITIES = ['الرياض', 'جدة', 'مكة المكرمة', 'المدينة المنورة', 'الدمام', 'الخبر', 'الطائف', 'أبها', 'تبوك', 'حائل'];

    public function definition(): array
    {
        return [
            'name' => 'جهة '.$this->faker->unique()->numberBetween(1, 100000),
            'type' => $this->faker->randomElement(OrganizationType::cases()),
            'city' => $this->faker->randomElement(self::CITIES),
            'website' => $this->faker->boolean(80) ? $this->faker->url() : null,
            'careers_url' => $this->faker->boolean(60) ? $this->faker->url().'/careers' : null,
            'linkedin_url' => $this->faker->boolean(50) ? 'https://linkedin.com/company/'.$this->faker->slug(2) : null,
            'notes' => $this->faker->boolean(30) ? $this->faker->sentence(10) : null,
        ];
    }
}
