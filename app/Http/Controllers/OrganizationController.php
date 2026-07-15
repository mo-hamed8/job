<?php

namespace App\Http\Controllers;

use App\Enums\OrganizationType;
use App\Http\Requests\StoreOrganizationRequest;
use App\Http\Requests\UpdateOrganizationRequest;
use App\Models\Organization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrganizationController extends Controller
{
    public function index(Request $request): View
    {
        $careersThresholds = [
            'week' => now()->subWeek(),
            'two_weeks' => now()->subWeeks(2),
            'month' => now()->subMonth(),
            'three_months' => now()->subMonths(3),
            'six_months' => now()->subMonths(6),
            'year' => now()->subYear(),
        ];

        $sort = $request->string('sort', 'name')->value();

        $organizations = Organization::query()
            ->withCount(['applications', 'emails'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->string('search').'%');
            })
            ->when($request->filled('type'), function ($query) use ($request) {
                $query->where('type', $request->string('type'));
            })
            ->when($request->filled('careers_status'), function ($query) use ($request, $careersThresholds) {
                $status = $request->string('careers_status')->value();

                if ($status === 'never') {
                    $query->whereNull('last_careers_check_at');
                } elseif (isset($careersThresholds[$status])) {
                    $query->where(function ($query) use ($careersThresholds, $status) {
                        $query->whereNull('last_careers_check_at')
                            ->orWhere('last_careers_check_at', '<', $careersThresholds[$status]);
                    });
                }
            })
            ->when(
                in_array($sort, ['careers_oldest', 'careers_newest']),
                function ($query) use ($sort) {
                    if ($sort === 'careers_oldest') {
                        $query->orderByRaw('last_careers_check_at IS NOT NULL')
                            ->orderBy('last_careers_check_at', 'asc');
                    } else {
                        $query->orderByRaw('last_careers_check_at IS NULL')
                            ->orderBy('last_careers_check_at', 'desc');
                    }
                },
                function ($query) use ($request, $sort) {
                    $query->orderBy(
                        in_array($sort, ['name', 'city', 'type', 'created_at']) ? $sort : 'name',
                        $request->string('direction')->value() === 'desc' ? 'desc' : 'asc'
                    );
                }
            )
            ->paginate(10)
            ->withQueryString();

        return view('organizations.index', [
            'organizations' => $organizations,
            'types' => OrganizationType::options(),
            'careersNeverCheckedCount' => Organization::whereNull('last_careers_check_at')->count(),
            'careersOverMonthCount' => Organization::where(function ($query) use ($careersThresholds) {
                $query->whereNull('last_careers_check_at')
                    ->orWhere('last_careers_check_at', '<', $careersThresholds['month']);
            })->count(),
            'careersOverThreeMonthsCount' => Organization::where(function ($query) use ($careersThresholds) {
                $query->whereNull('last_careers_check_at')
                    ->orWhere('last_careers_check_at', '<', $careersThresholds['three_months']);
            })->count(),
        ]);
    }

    public function markCareersChecked(Organization $organization): RedirectResponse
    {
        $organization->forceFill(['last_careers_check_at' => now()])->save();

        return back()->with('success', 'تم تسجيل الاطلاع على صفحة التوظيف.');
    }

    public function create(): View
    {
        return view('organizations.create', [
            'types' => OrganizationType::options(),
        ]);
    }

    public function store(StoreOrganizationRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('emails');

        $organization = DB::transaction(function () use ($data, $request) {
            $organization = Organization::create($data);

            $organization->emails()->createMany(
                collect($request->input('emails', []))
                    ->filter(fn ($row) => filled($row['email'] ?? null))
                    ->values()
                    ->all()
            );

            return $organization;
        });

        return redirect()
            ->route('organizations.show', $organization)
            ->with('success', 'تمت إضافة الجهة بنجاح.');
    }

    public function show(Organization $organization): View
    {
        $organization->load(['emails', 'applications' => fn ($query) => $query->latest()]);

        return view('organizations.show', [
            'organization' => $organization,
        ]);
    }

    public function edit(Organization $organization): View
    {
        $organization->load('emails');

        return view('organizations.edit', [
            'organization' => $organization,
            'types' => OrganizationType::options(),
        ]);
    }

    public function update(UpdateOrganizationRequest $request, Organization $organization): RedirectResponse
    {
        $data = $request->safe()->except('emails');

        DB::transaction(function () use ($data, $request, $organization) {
            $organization->update($data);

            $organization->emails()->delete();
            $organization->emails()->createMany(
                collect($request->input('emails', []))
                    ->filter(fn ($row) => filled($row['email'] ?? null))
                    ->values()
                    ->all()
            );
        });

        return redirect()
            ->route('organizations.show', $organization)
            ->with('success', 'تم تحديث بيانات الجهة بنجاح.');
    }

    public function destroy(Organization $organization): RedirectResponse
    {
        if ($organization->applications()->exists()) {
            return back()->with('error', 'لا يمكن حذف هذه الجهة لأنها مرتبطة بتقديمات حالية. احذف التقديمات المرتبطة بها أولًا.');
        }

        $organization->delete();

        return redirect()
            ->route('organizations.index')
            ->with('success', 'تم حذف الجهة بنجاح.');
    }
}
