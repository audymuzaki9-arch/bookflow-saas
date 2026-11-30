<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Services\Billing\PlanLimiter;
use App\Tenancy\TenantManager;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;

/**
 * Workspace overview for business owners and staff.
 */
class DashboardController extends Controller
{
    /**
     * Create the controller with its collaborators.
     */
    public function __construct(
        protected TenantManager $tenantManager,
        protected PlanLimiter $limiter,
    ) {}

    /**
     * Render the workspace dashboard.
     */
    public function __invoke(): View
    {
        $tenant = $this->tenantManager->tenant();

        $timezone = $tenant->timezone ?? 'UTC';
        $dayStart = now($timezone)->startOfDay()->utc();
        $dayEnd = now($timezone)->endOfDay()->utc();
        $weekEnd = now($timezone)->addDays(7)->endOfDay()->utc();

        $todayAppointments = $tenant->appointments()
            ->with(['service:id,name', 'customer:id,name,phone', 'staff:id,name'])
            ->whereBetween('start_at', [$dayStart, $dayEnd])
            ->orderBy('start_at')
            ->get();

        return view('tenant.dashboard', [
            'tenant' => $tenant,
            'todayAppointments' => $todayAppointments,
            'pendingCount' => $tenant->appointments()->where('status', Appointment::STATUS_PENDING)->count(),
            'upcomingCount' => $tenant->appointments()
                ->where('start_at', '>=', $dayEnd)
                ->where('start_at', '<=', $weekEnd)
                ->count(),
            'customersCount' => $tenant->customers()->count(),
            'usage' => $this->limiter->usageSummary($tenant),
            'timezone' => $timezone,
        ]);
    }

    /**
     * Format a UTC timestamp in the tenant's timezone.
     */
    protected function inTenantTime(Carbon $timestamp, string $timezone, string $format): string
    {
        return $timestamp->copy()->setTimezone($timezone)->format($format);
    }
}
