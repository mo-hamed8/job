<?php

namespace Database\Factories;

use App\Enums\OrganizationEmailType;
use App\Models\Organization;
use App\Models\OrganizationEmail;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrganizationEmail>
 */
class OrganizationEmailFactory extends Factory
{
    protected $model = OrganizationEmail::class;

    public function definition(): array
    {
        $type = $this->faker->randomElement(OrganizationEmailType::cases());

        return [
            'organization_id' => Organization::factory(),
            'email' => strtolower($type->value).'@'.$this->faker->domainName(),
            'type' => $type,
        ];
    }
}
