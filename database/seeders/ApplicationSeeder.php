<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Organization;
use Illuminate\Database\Seeder;

class ApplicationSeeder extends Seeder
{
    public function run(): void
    {
        $organizations = Organization::all();

        if ($organizations->isEmpty()) {
            return;
        }

        foreach (range(1, 40) as $i) {
            Application::factory()
                ->for($organizations->random())
                ->create();
        }
    }
}
