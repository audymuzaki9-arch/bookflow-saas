<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Contracts\View\View;

/**
 * Read-only overview of every registered business (tenant).
 */
class TenantController extends Controller
{
    /**
     * List all tenants with their owner and subscription state.
     */
    public function index(): View
    {
        return view('admin.tenants.index', [
            'tenants' => Tenant::query()
                ->with(['owner', 'activeSubscription.plan'])
                ->withCount(['users', 'appointments'])
                ->latest()
                ->paginate(20),
        ]);
    }
}
