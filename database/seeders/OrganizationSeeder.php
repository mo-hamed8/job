<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\OrganizationEmail;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    private const ORGANIZATIONS = [
        ['name' => 'أرامكو السعودية', 'type' => 'company'],
        ['name' => 'سابك', 'type' => 'company'],
        ['name' => 'شركة الاتصالات السعودية STC', 'type' => 'company'],
        ['name' => 'موبايلي', 'type' => 'company'],
        ['name' => 'زين السعودية', 'type' => 'company'],
        ['name' => 'شركة تمكين للحلول التقنية', 'type' => 'company'],
        ['name' => 'مجموعة سليمان الحبيب', 'type' => 'company'],
        ['name' => 'نيوم', 'type' => 'company'],
        ['name' => 'شركة علم', 'type' => 'company'],
        ['name' => 'إم بي سي جروب', 'type' => 'company'],
        ['name' => 'وزارة الاتصالات وتقنية المعلومات', 'type' => 'government'],
        ['name' => 'وزارة الموارد البشرية والتنمية الاجتماعية', 'type' => 'government'],
        ['name' => 'الهيئة السعودية للبيانات والذكاء الاصطناعي', 'type' => 'government'],
        ['name' => 'وزارة الاستثمار', 'type' => 'government'],
        ['name' => 'أمانة منطقة الرياض', 'type' => 'government'],
        ['name' => 'البنك الأهلي السعودي', 'type' => 'bank'],
        ['name' => 'مصرف الراجحي', 'type' => 'bank'],
        ['name' => 'بنك ساب', 'type' => 'bank'],
        ['name' => 'البنك السعودي الفرنسي', 'type' => 'bank'],
        ['name' => 'جامعة الملك سعود', 'type' => 'university'],
        ['name' => 'جامعة الملك فهد للبترول والمعادن', 'type' => 'university'],
        ['name' => 'جامعة الملك عبدالعزيز', 'type' => 'university'],
        ['name' => 'مستشفى الملك فيصل التخصصي', 'type' => 'hospital'],
        ['name' => 'مستشفى الحبيب', 'type' => 'hospital'],
        ['name' => 'مدينة الملك عبدالعزيز الطبية', 'type' => 'hospital'],
        ['name' => 'جمعية البر الخيرية', 'type' => 'other'],
        ['name' => 'مركز الملك عبدالله المالي', 'type' => 'other'],
    ];

    public function run(): void
    {
        collect(self::ORGANIZATIONS)->each(function (array $data) {
            $organization = Organization::factory()->create([
                'name' => $data['name'],
                'type' => $data['type'],
            ]);

            $organization->emails()->createMany(
                OrganizationEmail::factory()
                    ->count(random_int(0, 3))
                    ->make(['organization_id' => $organization->id])
                    ->toArray()
            );
        });
    }
}
