<?php

namespace App\Http\Controllers\Booking;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Tenant;
use App\Services\Booking\IcsBuilder;
use App\Tenancy\TenantManager;
use Illuminate\Http\Response;

/**
 * Serves the iCalendar download of a booking confirmation.
 */
class IcsController extends Controller
{
    /**
     * Create the controller with its collaborators.
     */
    public function __construct(
        protected TenantManager $tenantManager,
        protected IcsBuilder $ics,
    ) {}

    /**
     * Download the appointment as an .ics file.
     */
    public function show(Tenant $tenant, string $code): Response
    {
        $this->tenantManager->start($tenant);

        $appointment = Appointment::query()
            ->where('booking_code', $code)
            ->with(['service:id,name', 'staff:id,name', 'tenant:id,name'])
            ->firstOrFail();

        return response($this->ics->forAppointment($appointment))
            ->header('Content-Type', 'text/calendar; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="booking-'.$appointment->booking_code.'.ics"');
    }
}
