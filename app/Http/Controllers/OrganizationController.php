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
        $organizations = Organization::query()
            ->withCount(['applications', 'emails'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->string('search').'%');
            })
            ->when($request->filled('type'), function ($query) use ($request) {
                $query->where('type', $request->string('type'));
            })
            ->orderBy(
                in_array($request->string('sort')->value(), ['name', 'city', 'type', 'created_at'])
                    ? $request->string('sort')->value()
                    : 'name',
                $request->string('direction')->value() === 'desc' ? 'desc' : 'asc'
            )
            ->paginate(10)
            ->withQueryString();

        return view('organizations.index', [
            'organizations' => $organizations,
            'types' => OrganizationType::options(),
        ]);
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
