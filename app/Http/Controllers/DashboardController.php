<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Report;
use App\Models\ReportUpdate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        }

        if ($user->isMaintenance()) {
            return $this->maintenanceDashboard($user);
        }

        return $this->reporterDashboard($user);
    }

    /**
     * Admin analytics dashboard: summary strip, weekly chart, building load, recent activity.
     */
    private function adminDashboard(): View
    {
        $summary = [
            'total_open' => Report::open()->count(),
            'total_overdue' => Report::overdue()->count(),
            'fixed_this_week' => Report::where('status', Report::STATUS_FIXED)
                ->where('resolved_at', '>=', now()->subDays(7))
                ->count(),
        ];

        // Average resolution time (DB-agnostic via Carbon)
        $resolvedReports = Report::where('status', Report::STATUS_FIXED)
            ->whereNotNull('resolved_at')
            ->get(['created_at', 'resolved_at']);

        if ($resolvedReports->isNotEmpty()) {
            $avgHours = $resolvedReports->avg(
                fn (Report $r) => $r->created_at->diffInMinutes($r->resolved_at) / 60
            );
            $formattedAvgTime = $avgHours >= 24
                ? number_format($avgHours / 24, 1) . 'd'
                : number_format($avgHours, 1) . 'h';
        } else {
            $formattedAvgTime = '—';
        }

        // Open issues per building with Eloquent relationship count
        $buildings = Building::withCount([
            'reports as open_count' => fn ($q) => $q->whereIn('status', Report::OPEN_STATUSES),
            'reports as total_count',
        ])
            ->orderByDesc('open_count')
            ->orderBy('name')
            ->get();

        $maxOpen = max(1, (int) $buildings->max('open_count'));

        // Recent activity from report_updates
        $recentActivity = ReportUpdate::with(['report:id,ticket_code,status', 'user:id,name,role'])
            ->latest('created_at')
            ->limit(8)
            ->get();

        // Weekly opened vs fixed series for the last 8 weeks
        $chartLabels = [];
        $openedSeries = [];
        $fixedSeries = [];

        for ($i = 7; $i >= 0; $i--) {
            $weekStart = Carbon::now()->startOfWeek()->subWeeks($i);
            $weekEnd = $weekStart->copy()->endOfWeek();

            $chartLabels[] = $weekStart->format('M j');
            $openedSeries[] = Report::whereBetween('created_at', [$weekStart, $weekEnd])->count();
            $fixedSeries[] = Report::where('status', Report::STATUS_FIXED)
                ->whereBetween('resolved_at', [$weekStart, $weekEnd])
                ->count();
        }

        return view('dashboard.admin', compact(
            'summary',
            'formattedAvgTime',
            'buildings',
            'maxOpen',
            'recentActivity',
            'chartLabels',
            'openedSeries',
            'fixedSeries'
        ));
    }

    /**
     * Maintenance technician workload dashboard with oldest open tasks first.
     */
    private function maintenanceDashboard(User $user): View
    {
        $counts = [
            'assigned' => Report::where('assigned_to', $user->id)->where('status', Report::STATUS_ASSIGNED)->count(),
            'in_progress' => Report::where('assigned_to', $user->id)->where('status', Report::STATUS_IN_PROGRESS)->count(),
            'fixed' => Report::where('assigned_to', $user->id)->where('status', Report::STATUS_FIXED)->count(),
            'total' => Report::where('assigned_to', $user->id)->count(),
        ];

        $oldestAssignedTasks = Report::with(['building', 'category', 'reporter'])
            ->where('assigned_to', $user->id)
            ->open()
            ->oldest('created_at')
            ->limit(15)
            ->get();

        return view('dashboard.maintenance', compact('counts', 'oldestAssignedTasks'));
    }

    /**
     * Student/Staff reporter dashboard showing status counts and latest submissions.
     */
    private function reporterDashboard(User $user): View
    {
        $counts = [
            'reported' => Report::where('reporter_id', $user->id)->where('status', Report::STATUS_REPORTED)->count(),
            'active' => Report::where('reporter_id', $user->id)->whereIn('status', [Report::STATUS_ASSIGNED, Report::STATUS_IN_PROGRESS])->count(),
            'fixed' => Report::where('reporter_id', $user->id)->where('status', Report::STATUS_FIXED)->count(),
            'rejected' => Report::where('reporter_id', $user->id)->where('status', Report::STATUS_REJECTED)->count(),
        ];

        $latestReports = Report::with(['building', 'category', 'technician'])
            ->where('reporter_id', $user->id)
            ->latest('created_at')
            ->limit(10)
            ->get();

        return view('dashboard.reporter', compact('counts', 'latestReports'));
    }
}
