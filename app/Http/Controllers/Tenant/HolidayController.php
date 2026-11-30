<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\HolidayRequest;
use App\Models\Holiday;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Management of business holidays and staff time off.
 */
class HolidayController extends Controller
{
    /**
     * List the holidays of the tenant.
     */
    public function index(): View
    {
        return view('tenant.holidays.index', [
            'holidays' => Holiday::query()
                ->with('staff:id,name')
                ->orderBy('start_date')
                ->get(),
        ]);
    }

    /**
     * Show the holiday creation form.
     */
    public function create(): View
    {
        return view('tenant.holidays.create', [
            'staffUsers' => User::query()->where('role', User::ROLE_STAFF)->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a new holiday.
     */
    public function store(HolidayRequest $request): RedirectResponse
    {
        Holiday::create($request->toHolidayData());

        return redirect()->route('tenant.holidays.index')
            ->with('success', __('tenant.holidays.created'));
    }

    /**
     * Show the holiday editing form.
     */
    public function edit(Holiday $holiday): View
    {
        $this->authorize('update', $holiday);

        return view('tenant.holidays.edit', [
            'holiday' => $holiday,
            'staffUsers' => User::query()->where('role', User::ROLE_STAFF)->orderBy('name')->get(),
        ]);
    }

    /**
     * Update the given holiday.
     */
    public function update(HolidayRequest $request, Holiday $holiday): RedirectResponse
    {
        $this->authorize('update', $holiday);

        $holiday->update($request->toHolidayData());

        return redirect()->route('tenant.holidays.index')
            ->with('success', __('tenant.holidays.updated'));
    }

    /**
     * Remove the given holiday.
     */
    public function destroy(Holiday $holiday): RedirectResponse
    {
        $this->authorize('delete', $holiday);

        $holiday->delete();

        return redirect()->route('tenant.holidays.index')
            ->with('success', __('tenant.holidays.deleted'));
    }
}
