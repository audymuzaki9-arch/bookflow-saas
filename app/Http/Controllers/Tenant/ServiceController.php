<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\ServiceRequest;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use App\Services\Billing\PlanLimiter;
use App\Tenancy\TenantManager;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

/**
 * CRUD for the bookable services of the workspace.
 */
class ServiceController extends Controller
{
    /**
     * Create the controller with its collaborators.
     */
    public function __construct(
        protected TenantManager $tenantManager,
        protected PlanLimiter $limiter,
    ) {}

    /**
     * List the services of the tenant.
     */
    public function index(): View
    {
        return view('tenant.services.index', [
            'services' => Service::query()
                ->with(['category:id,name', 'staff:id,name'])
                ->orderBy('name')
                ->paginate(12),
        ]);
    }

    /**
     * Show the service creation form.
     */
    public function create(): View
    {
        return view('tenant.services.create', [
            'categories' => ServiceCategory::query()->orderBy('name')->get(),
            'staff' => User::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a new service, enforcing the plan quota.
     */
    public function store(ServiceRequest $request): RedirectResponse
    {
        $tenant = $this->tenantManager->tenant();

        if ($tenant !== null && $this->limiter->isLimitReached($tenant, PlanLimiter::KEY_SERVICES)) {
            return redirect()->route('tenant.services.index')
                ->with('error', __('tenant.limits.services_reached'));
        }

        $service = Service::create($this->serviceData($request));

        $service->staff()->sync($request->staffIds());

        return redirect()->route('tenant.services.index')
            ->with('success', __('tenant.services.created'));
    }

    /**
     * Show the service editing form.
     */
    public function edit(Service $service): View
    {
        $this->authorize('update', $service);

        return view('tenant.services.edit', [
            'service' => $service->load('staff:id'),
            'categories' => ServiceCategory::query()->orderBy('name')->get(),
            'staff' => User::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Update the given service.
     */
    public function update(ServiceRequest $request, Service $service): RedirectResponse
    {
        $this->authorize('update', $service);

        $service->update($this->serviceData($request, $service));

        $service->staff()->sync($request->staffIds());

        return redirect()->route('tenant.services.index')
            ->with('success', __('tenant.services.updated'));
    }

    /**
     * Remove the given service.
     */
    public function destroy(Service $service): RedirectResponse
    {
        $this->authorize('delete', $service);

        $this->deleteImage($service->image);

        $service->delete();

        return redirect()->route('tenant.services.index')
            ->with('success', __('tenant.services.deleted'));
    }

    /**
     * Build the service payload including an uploaded image, if any.
     */
    protected function serviceData(ServiceRequest $request, ?Service $service = null): array
    {
        $data = $request->toServiceData();

        if ($request->hasFile('image')) {
            $this->deleteImage($service?->image);

            $data['image'] = $request->file('image')->store('services', 'public');
        }

        return $data;
    }

    /**
     * Delete a stored service image, ignoring missing files.
     */
    protected function deleteImage(?string $path): void
    {
        if ($path !== null && $path !== '') {
            Storage::disk('public')->delete($path);
        }
    }
}
