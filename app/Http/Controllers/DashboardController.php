<?php

namespace App\Http\Controllers;

use App\Enums\ApplicationStatus;
use App\Enums\OpportunityType;
use App\Models\Application;
use App\Models\Organization;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $statusCounts = Application::query()
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $typeCounts = Application::query()
            ->select('opportunity_type', DB::raw('count(*) as total'))
            ->groupBy('opportunity_type')
            ->pluck('total', 'opportunity_type');

        $stats = [
            'organizations' => Organization::count(),
            'applications' => Application::count(),
            'jobs' => $typeCounts[OpportunityType::Job->value] ?? 0,
            'internships' => $typeCounts[OpportunityType::Internship->value] ?? 0,
            'tamheer' => $typeCounts[OpportunityType::Tamheer->value] ?? 0,
            'coop' => $typeCounts[OpportunityType::Coop->value] ?? 0,
            'accepted' => $statusCounts[ApplicationStatus::Accepted->value] ?? 0,
            'rejected' => $statusCounts[ApplicationStatus::Rejected->value] ?? 0,
            'under_review' => $statusCounts[ApplicationStatus::UnderReview->value] ?? 0,
            'upcoming_interviews' => Application::query()->upcomingInterviews()->count(),
            'upcoming_tests' => Application::query()->upcomingTests()->count(),
        ];

        $statusChart = collect(ApplicationStatus::cases())->map(fn (ApplicationStatus $status) => [
            'label' => $status->label(),
            'value' => $statusCounts[$status->value] ?? 0,
            'color' => $status->color(),
        ])->filter(fn ($row) => $row['value'] > 0)->values();

        $typeChart = collect(OpportunityType::cases())->map(fn (OpportunityType $type) => [
            'label' => $type->label(),
            'value' => $typeCounts[$type->value] ?? 0,
            'color' => $type->color(),
        ])->filter(fn ($row) => $row['value'] > 0)->values();

        $months = collect(range(5, 0))->map(function (int $offset) {
            $date = now()->subMonths($offset);

            return [
                'key' => $date->format('Y-m'),
                'label' => $date->translatedFormat('M Y'),
            ];
        });

        $monthlyCounts = Application::query()
            ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->get(['created_at'])
            ->groupBy(fn (Application $application) => $application->created_at->format('Y-m'))
            ->map->count();

        $monthlyChart = $months->map(fn (array $month) => [
            'label' => $month['label'],
            'value' => $monthlyCounts[$month['key']] ?? 0,
        ]);

        $topOrganizations = Organization::query()
            ->whereHas('applications')
            ->withCount('applications')
            ->orderByDesc('applications_count')
            ->limit(5)
            ->get(['id', 'name']);

        return view('dashboard', [
            'stats' => $stats,
            'statusChart' => $statusChart,
            'typeChart' => $typeChart,
            'monthlyChart' => $monthlyChart,
            'topOrganizations' => $topOrganizations,
        ]);
    }
}
