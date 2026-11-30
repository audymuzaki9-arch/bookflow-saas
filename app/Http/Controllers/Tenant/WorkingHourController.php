<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\UpdateWorkingHoursRequest;
use App\Models\User;
use App\Models\WorkingHour;
use App\Tenancy\TenantManager;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Weekly schedule editor for the business or a single staff member.
 */
class WorkingHourController extends Controller
{
    /**
     * Create the controller with its collaborators.
     */
    public function __construct(protected TenantManager $tenantManager) {}

    /**
     * Show the weekly schedule editor.
     */
    public function edit(Request $request): View
    {
        $staffUser = $this->selectedStaff($request);

        $rows = $this->rowsFor($staffUser?->id)
            ->get()
            ->keyBy('day_of_week');

        return view('tenant.working-hours.edit', [
            'rows' => $rows,
            'staffUser' => $staffUser,
            'staffUsers' => User::query()->where('role', User::ROLE_STAFF)->orderBy('name')->get(),
        ]);
    }

    /**
     * Persist the seven weekly rows.
     */
    public function update(UpdateWorkingHoursRequest $request): RedirectResponse
    {
        $staffUser = $this->selectedStaff($request);
        $userId = $staffUser?->id;

        foreach ($request->days() as $day => $data) {
            $row = $this->rowsFor($userId)
                ->where('day_of_week', $day)
                ->first()
                ?? new WorkingHour;

            $row->fill([
                'user_id' => $userId,
                'day_of_week' => $day,
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'break_start' => $data['break_start'],
                'break_end' => $data['break_end'],
                'is_closed' => $data['is_closed'],
            ])->save();
        }

        return redirect()->route('tenant.working-hours.edit', ['staff' => $staffUser?->id])
            ->with('success', __('tenant.schedule.updated'));
    }

    /**
     * Query the weekly rows of the business or a single staff member.
     */
    protected function rowsFor(?int $userId): Builder
    {
        return WorkingHour::query()->when(
            $userId === null,
            fn ($query) => $query->whereNull('user_id'),
            fn ($query) => $query->where('user_id', $userId),
        );
    }

    /**
     * Resolve the staff member selected through the query string.
     */
    protected function selectedStaff(Request $request): ?User
    {
        $staffId = $request->integer('staff');

        if ($staffId <= 0) {
            return null;
        }

        return User::query()
            ->where('role', User::ROLE_STAFF)
            ->findOrFail($staffId);
    }
}
