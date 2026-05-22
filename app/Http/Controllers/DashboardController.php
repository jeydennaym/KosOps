<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsService;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __construct(private readonly AnalyticsService $analyticsService)
    {
    }

    /**
     * Owner dashboard — stats & chart data scoped to current owner.
     */
    public function ownerDashboard(): Response
    {
        $user  = auth()->user();
        $stats = $this->analyticsService->getOwnerStats($user->id);
        $chart = $this->analyticsService->getOwnerMonthlyIncome($user->id, 12);
        $okupansi = $this->analyticsService->getOwnerOkupansiPerKos($user->id);

        return Inertia::render('Dashboard/OwnerDashboard', [
            'stats'    => $stats,
            'chart'    => $chart,
            'okupansi' => $okupansi,
        ]);
    }

    /**
     * Super Admin dashboard — global platform overview.
     */
    public function superAdminDashboard(): Response
    {
        $stats   = $this->analyticsService->getGlobalStats();
        $owners  = $this->analyticsService->getOwnerSummaryTable();

        return Inertia::render('Dashboard/SuperAdminDashboard', [
            'stats'  => $stats,
            'owners' => $owners,
        ]);
    }
}
