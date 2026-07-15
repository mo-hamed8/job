<?php

namespace App\Http\Controllers;

use App\Enums\ApplicationStatus;
use App\Enums\OpportunityType;
use App\Http\Requests\StoreApplicationRequest;
use App\Http\Requests\UpdateApplicationRequest;
use App\Models\Application;
use App\Models\Organization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $sort = $request->string('sort', 'newest')->value();

        $applications = Application::query()
            ->with('organization')
            ->search($request->string('search')->value() ?: null)
            ->status($request->string('status')->value() ?: null)
            ->opportunityType($request->string('type')->value() ?: null)
            ->orderBy('created_at', $sort === 'oldest' ? 'asc' : 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('applications.index', [
            'applications' => $applications,
            'statuses' => ApplicationStatus::options(),
            'types' => OpportunityType::options(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('applications.create', [
            'organizations' => Organization::orderBy('name')->get(['id', 'name']),
            'statuses' => ApplicationStatus::options(),
            'types' => OpportunityType::options(),
            'selectedOrganizationId' => $request->integer('organization_id') ?: null,
        ]);
    }

    public function store(StoreApplicationRequest $request): RedirectResponse
    {
        $application = Application::create($request->validated());

        Organization::whereKey($application->organization_id)->update(['last_careers_check_at' => now()]);

        return redirect()
            ->route('applications.show', $application)
            ->with('success', 'تمت إضافة التقديم بنجاح.');
    }

    public function show(Application $application): View
    {
        $application->load('organization');

        return view('applications.show', [
            'application' => $application,
        ]);
    }

    public function edit(Application $application): View
    {
        return view('applications.edit', [
            'application' => $application,
            'organizations' => Organization::orderBy('name')->get(['id', 'name']),
            'statuses' => ApplicationStatus::options(),
            'types' => OpportunityType::options(),
        ]);
    }

    public function update(UpdateApplicationRequest $request, Application $application): RedirectResponse
    {
        $application->update($request->validated());

        return redirect()
            ->route('applications.show', $application)
            ->with('success', 'تم تحديث التقديم بنجاح.');
    }

    public function destroy(Application $application): RedirectResponse
    {
        $application->delete();

        return redirect()
            ->route('applications.index')
            ->with('success', 'تم حذف التقديم بنجاح.');
    }
}
