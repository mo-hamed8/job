<?php

use App\Models\Organization;
use App\Models\User;

test('import page is displayed', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get('/organizations/import');

    $response->assertOk();
});

test('organizations can be imported from json', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->postJson('/organizations/import', [
            'organizations' => [
                [
                    'name' => '  شركة أرامكو  ',
                    'type' => 'شركة',
                    'city' => 'الظهران',
                    'website' => 'https://www.aramco.com',
                    'careers_url' => 'https://careers.aramco.com',
                    'linkedin' => 'https://www.linkedin.com/company/aramco',
                    'emails' => ['careers@aramco.com', 'internship@aramco.com', ''],
                    'notes' => 'برنامج التدريب الصيفي',
                ],
                [
                    'name' => 'سدايا',
                    'type' => 'government',
                    'emails' => ['jobs@sdaia.gov.sa'],
                ],
            ],
        ]);

    $response->assertOk()->assertJson([
        'created' => ['count' => 2],
        'skipped' => ['count' => 0],
        'errors' => ['count' => 0],
    ]);

    $organization = Organization::where('name', 'شركة أرامكو')->firstOrFail();

    expect($organization->type->value)->toBe('company')
        ->and($organization->city)->toBe('الظهران')
        ->and($organization->emails)->toHaveCount(2);

    expect(Organization::where('name', 'سدايا')->exists())->toBeTrue();
});

test('duplicate organization names are skipped, not created', function () {
    $user = User::factory()->create();

    Organization::factory()->create(['name' => 'سدايا']);

    $response = $this
        ->actingAs($user)
        ->postJson('/organizations/import', [
            'organizations' => [
                ['name' => 'سدايا', 'type' => 'government'],
                ['name' => 'سدايا', 'type' => 'government'],
            ],
        ]);

    $response->assertOk()->assertJson([
        'created' => ['count' => 0],
        'skipped' => ['count' => 2, 'names' => ['سدايا', 'سدايا']],
    ]);

    expect(Organization::where('name', 'سدايا')->count())->toBe(1);
});

test('items missing required fields are reported as errors', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->postJson('/organizations/import', [
            'organizations' => [
                ['name' => '', 'type' => 'company'],
                ['name' => 'جهة بلا نوع'],
                ['name' => 'جهة بنوع غير معروف', 'type' => 'not-a-type'],
                ['name' => 'جهة برابط غير صالح', 'type' => 'company', 'website' => 'not-a-url'],
                ['name' => 'جهة ببريد غير صالح', 'type' => 'company', 'emails' => ['not-an-email']],
            ],
        ]);

    $response->assertOk()->assertJson([
        'created' => ['count' => 0],
        'skipped' => ['count' => 0],
        'errors' => ['count' => 5],
    ]);

    expect(Organization::count())->toBe(0);
});

test('import request requires a non-empty organizations array', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->postJson('/organizations/import', ['organizations' => []]);

    $response->assertUnprocessable()->assertJsonStructure(['message']);
});

test('guests cannot import organizations', function () {
    $response = $this->postJson('/organizations/import', [
        'organizations' => [['name' => 'جهة', 'type' => 'company']],
    ]);

    $response->assertRedirect('/login');
});
