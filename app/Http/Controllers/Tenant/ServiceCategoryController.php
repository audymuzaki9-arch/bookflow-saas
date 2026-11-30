<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\CategoryRequest;
use App\Models\ServiceCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Management of service categories used to group services.
 */
class ServiceCategoryController extends Controller
{
    /**
     * List the categories of the tenant.
     */
    public function index(): View
    {
        return view('tenant.categories.index', [
            'categories' => ServiceCategory::query()
                ->withCount('services')
                ->orderBy('name')
                ->get(),
        ]);
    }

    /**
     * Store a new category.
     */
    public function store(CategoryRequest $request): RedirectResponse
    {
        ServiceCategory::create($request->validated());

        return redirect()->route('tenant.categories.index')
            ->with('success', __('tenant.categories.created'));
    }

    /**
     * Update the given category.
     */
    public function update(CategoryRequest $request, ServiceCategory $category): RedirectResponse
    {
        $this->authorize('update', $category);

        $category->update($request->validated());

        return redirect()->route('tenant.categories.index')
            ->with('success', __('tenant.categories.updated'));
    }

    /**
     * Remove the given category.
     */
    public function destroy(ServiceCategory $category): RedirectResponse
    {
        $this->authorize('delete', $category);

        $category->delete();

        return redirect()->route('tenant.categories.index')
            ->with('success', __('tenant.categories.deleted'));
    }
}
