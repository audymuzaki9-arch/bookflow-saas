<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\RedirectResponse;

/**
 * Status transitions the workspace applies to incoming bookings.
 */
class AppointmentController extends Controller
{
    /**
     * Accept a pending booking.
     */
    public function confirm(Appointment $appointment): RedirectResponse
    {
        if ($appointment->status !== Appointment::STATUS_PENDING) {
            return redirect()->route('tenant.dashboard')->with('error', __('tenant.appointments.invalid_transition'));
        }

        $appointment->update(['status' => Appointment::STATUS_CONFIRMED]);

        return redirect()->route('tenant.dashboard')->with('success', __('tenant.appointments.confirmed'));
    }

    /**
     * Mark a confirmed booking as delivered.
     */
    public function complete(Appointment $appointment): RedirectResponse
    {
        if ($appointment->status !== Appointment::STATUS_CONFIRMED) {
            return redirect()->route('tenant.dashboard')->with('error', __('tenant.appointments.invalid_transition'));
        }

        $appointment->update(['status' => Appointment::STATUS_COMPLETED]);

        return redirect()->route('tenant.dashboard')->with('success', __('tenant.appointments.completed'));
    }

    /**
     * Cancel a pending or confirmed booking, freeing its slot.
     */
    public function cancel(Appointment $appointment): RedirectResponse
    {
        if (! in_array($appointment->status, [Appointment::STATUS_PENDING, Appointment::STATUS_CONFIRMED], true)) {
            return redirect()->route('tenant.dashboard')->with('error', __('tenant.appointments.invalid_transition'));
        }

        $appointment->update(['status' => Appointment::STATUS_CANCELLED]);

        return redirect()->route('tenant.dashboard')->with('success', __('tenant.appointments.cancelled'));
    }
}
