<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;

/**
 * Platform analytics overview for the Super Admin.
 */
class DashboardController extends Controller
{
    /**
     * The number of months shown in the growth chart.
     */
    protected const CHART_MONTHS = 12;

    /**
     * Render the platform dashboard.
     */
    public function __invoke(): View
    {
        $activeSubscriptions = Subscription::query()
            ->where('status', Subscription::STATUS_ACTIVE)
            ->where(fn ($query) => $query->whereNull('ends_at')->orWhere('ends_at', '>=', now()))
            ->get();

        // Monthly recurring revenue from active subscriptions.
        $mrr = $activeSubscriptions->sum(fn (Subscription $subscription) => (float) $subscription->plan->price_monthly);

        return view('admin.dashboard', [
            'mrr' => $mrr,
            'arr' => $mrr * 12,
            'activeTenantsCount' => $activeSubscriptions->pluck('tenant_id')->unique()->count(),
            'totalTenantsCount' => Tenant::count(),
            'totalBookingsCount' => Appointment::count(),
            'totalUsersCount' => User::where('role', '!=', User::ROLE_SUPER_ADMIN)->count(),
            'pendingVerificationsCount' => Subscription::where('status', Subscription::STATUS_PENDING)->count(),
            'growth' => $this->growthChart(),
        ]);
    }

    /**
     * Monthly tenant and booking counts for the growth chart.
     *
     * @return array{labels: list<string>, tenants: list<int>, bookings: list<int>}
     */
    protected function growthChart(): array
    {
        $start = now()->startOfMonth()->subMonths(self::CHART_MONTHS - 1);

        $tenants = $this->countPerMonth(Tenant::where('created_at', '>=', $start)->pluck('created_at'));
        $bookings = $this->countPerMonth(Appointment::where('created_at', '>=', $start)->pluck('created_at'));

        $labels = [];
        $tenantSeries = [];
        $bookingSeries = [];

        foreach (range(0, self::CHART_MONTHS - 1) as $offset) {
            $month = $start->copy()->addMonths($offset);
            $key = $month->format('Y-m');

            $labels[] = $month->locale(app()->getLocale())->translatedFormat('M Y');
            $tenantSeries[] = $tenants[$key] ?? 0;
            $bookingSeries[] = $bookings[$key] ?? 0;
        }

        return ['labels' => $labels, 'tenants' => $tenantSeries, 'bookings' => $bookingSeries];
    }

    /**
     * Group a list of dates into per-month counts.
     *
     * @param  iterable<Carbon>  $dates
     * @return array<string, int>
     */
    protected function countPerMonth(iterable $dates): array
    {
        $counts = [];

        foreach ($dates as $date) {
            $key = $date->format('Y-m');
            $counts[$key] = ($counts[$key] ?? 0) + 1;
        }

        return $counts;
    }
}
