<?php

namespace App\Http\Controllers\Booking;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Tenant;
use App\Tenancy\TenantManager;
use Illuminate\Contracts\View\View;

/**
 * Public confirmation page shown after a successful reservation.
 */
class ConfirmationController extends Controller
{
    /**
     * Create the controller with its collaborators.
     */
    public function __construct(protected TenantManager $tenantManager) {}

    /**
     * Show the booking summary of the given reference.
     */
    public function show(Tenant $tenant, string $code): View
    {
        $this->tenantManager->start($tenant);

        $appointment = Appointment::query()
            ->where('booking_code', $code)
            ->with(['service:id,name,duration_mins,price', 'staff:id,name', 'customer:id,name,email,phone'])
            ->firstOrFail();

        return view('booking.confirmation', [
            'tenant' => $tenant,
            'appointment' => $appointment,
            'timezone' => $tenant->timezone ?? 'UTC',
        ]);
    }
}
