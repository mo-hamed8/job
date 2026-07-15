<?php

namespace App\Http\Controllers;

use App\Enums\OrganizationType;
use App\Http\Requests\ImportOrganizationsRequest;
use App\Models\Organization;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrganizationImportController extends Controller
{
    public function create(): View
    {
        return view('organizations.import', [
            'types' => OrganizationType::options(),
        ]);
    }

    public function store(ImportOrganizationsRequest $request): JsonResponse
    {
        $items = $request->validated('organizations');

        $created = [];
        $skipped = [];
        $errors = [];

        DB::transaction(function () use ($items, &$created, &$skipped, &$errors) {
            $seenNames = [];

            foreach ($items as $item) {
                $result = $this->importItem($item, $seenNames);

                match ($result['status']) {
                    'created' => $created[] = $result['name'],
                    'skipped' => $skipped[] = $result['name'],
                    'error' => $errors[] = ['name' => $result['name'], 'reason' => $result['reason']],
                };
            }
        });

        return response()->json([
            'created' => ['count' => count($created), 'names' => $created],
            'skipped' => ['count' => count($skipped), 'names' => $skipped],
            'errors' => ['count' => count($errors), 'items' => $errors],
        ]);
    }

    /**
     * @param  array<string, mixed>  $item
     * @param  array<string, bool>  $seenNames
     * @return array{status: string, name: string, reason?: string}
     */
    private function importItem(array $item, array &$seenNames): array
    {
        $name = trim((string) ($item['name'] ?? ''));

        if ($name === '') {
            return ['status' => 'error', 'name' => '(بدون اسم)', 'reason' => 'اسم الجهة مطلوب.'];
        }

        $typeRaw = trim((string) ($item['type'] ?? ''));

        if ($typeRaw === '') {
            return ['status' => 'error', 'name' => $name, 'reason' => 'نوع الجهة مطلوب.'];
        }

        $type = OrganizationType::fromLabelOrValue($typeRaw);

        if (! $type) {
            return ['status' => 'error', 'name' => $name, 'reason' => "نوع الجهة غير معروف: \"{$typeRaw}\"."];
        }

        $nameKey = mb_strtolower($name);

        if (isset($seenNames[$nameKey]) || Organization::whereRaw('LOWER(name) = ?', [$nameKey])->exists()) {
            return ['status' => 'skipped', 'name' => $name];
        }

        foreach (['website' => 'website', 'careers_url' => 'رابط صفحة التوظيف', 'linkedin' => 'رابط LinkedIn'] as $field => $label) {
            $value = trim((string) ($item[$field] ?? ''));

            if ($value !== '' && ! filter_var($value, FILTER_VALIDATE_URL)) {
                return ['status' => 'error', 'name' => $name, 'reason' => "رابط غير صالح ({$label}): \"{$value}\"."];
            }
        }

        $emails = [];

        foreach ((array) ($item['emails'] ?? []) as $email) {
            $email = trim((string) $email);

            if ($email === '') {
                continue;
            }

            if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return ['status' => 'error', 'name' => $name, 'reason' => "بريد إلكتروني غير صالح: \"{$email}\"."];
            }

            $emails[] = $email;
        }

        $seenNames[$nameKey] = true;

        $website = trim((string) ($item['website'] ?? ''));
        $careersUrl = trim((string) ($item['careers_url'] ?? ''));
        $linkedin = trim((string) ($item['linkedin'] ?? ''));
        $city = trim((string) ($item['city'] ?? ''));
        $notes = trim((string) ($item['notes'] ?? ''));

        $organization = Organization::create([
            'name' => $name,
            'type' => $type,
            'city' => $city !== '' ? $city : null,
            'website' => $website !== '' ? $website : null,
            'careers_url' => $careersUrl !== '' ? $careersUrl : null,
            'linkedin_url' => $linkedin !== '' ? $linkedin : null,
            'notes' => $notes !== '' ? $notes : null,
        ]);

        if ($emails !== []) {
            $organization->emails()->createMany(
                collect($emails)->unique()->map(fn ($email) => ['email' => $email])->values()->all()
            );
        }

        return ['status' => 'created', 'name' => $name];
    }
}
