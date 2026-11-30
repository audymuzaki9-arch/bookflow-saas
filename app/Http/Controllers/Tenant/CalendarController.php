<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Tenancy\TenantManager;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Month calendar of the workspace bookings, powered by FullCalendar.
 */
class CalendarController extends Controller
{
    /**
     * Create the controller with its collaborators.
     */
    public function __construct(protected TenantManager $tenantManager) {}

    /**
     * Render the calendar page.
     */
    public function index(): View
    {
        return view('tenant.calendar');
    }

    /**
     * The JSON event feed consumed by FullCalendar.
     */
    public function events(Request $request): JsonResponse
    {
        // FullCalendar posts ISO datetimes in the browser timezone.
        $start = $request->date('start')?->utc();
        $end = $request->date('end')?->utc();

        $appointments = $this->tenantManager->tenant()->appointments()
            ->when(
                $start !== null && $end !== null,
                fn ($query) => $query
                    ->where('start_at', '>=', $start)
                    ->where('start_at', '<=', $end),
            )
            ->with(['service:id,name,duration_mins', 'customer:id,name'])
            ->orderBy('start_at')
            ->get();

        return response()->json(
            $appointments->map(fn (Appointment $appointment): array => [
                'id' => $appointment->id,
                'title' => $appointment->service?->name.' · '.$appointment->customer?->name,
                'start' => $appointment->start_at->toIso8601String(),
                'end' => $appointment->start_at->addMinutes((int) $appointment->service?->duration_mins)->toIso8601String(),
                ...config('bookflow.status_colors')[$appointment->status] ?? [],
                'extendedProps' => [
                    'status' => $appointment->status,
                    'reference' => $appointment->booking_code,
                ],
            ]),
        );
    }
}
