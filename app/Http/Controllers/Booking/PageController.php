<?php

namespace App\Http\Controllers\Booking;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Tenant;
use App\Tenancy\TenantManager;
use Illuminate\Contracts\View\View;

/**
 * Public landing page of a business: the bookable services.
 */
class PageController extends Controller
{
    /**
     * Create the controller with its collaborators.
     */
    public function __construct(protected TenantManager $tenantManager) {}

    /**
     * Show the active services grouped by category.
     */
    public function index(Tenant $tenant): View
    {
        // Public page: bind the tenant so every scoped query filters to it.
        $this->tenantManager->start($tenant);

        $services = Service::query()
            ->where('is_active', true)
            ->with(['category:id,name'])
            ->orderBy('name')
            ->get();

        $groups = ServiceCategory::query()
            ->orderBy('name')
            ->get()
            ->map(fn (ServiceCategory $category): array => [
                'name' => $category->name,
                'services' => $services->where('category_id', $category->id)->values(),
            ])
            ->filter(fn (array $group): bool => $group['services']->isNotEmpty())
            ->values();

        $uncategorized = $services->whereNull('category_id')->values();

        if ($uncategorized->isNotEmpty()) {
            $groups->push(['name' => null, 'services' => $uncategorized]);
        }

        return view('booking.services', [
            'tenant' => $tenant,
            'groups' => $groups,
        ]);
    }
}
