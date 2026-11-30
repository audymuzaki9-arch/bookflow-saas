<?php

namespace App\Services\Booking;

use App\Models\Appointment;

/**
 * Builds RFC 5545 compliant iCalendar files for appointments so
 * customers can add bookings to their calendar application.
 */
class IcsBuilder
{
    /**
     * The iCalendar document for the appointment.
     */
    public function forAppointment(Appointment $appointment): string
    {
        $tenant = $appointment->tenant;
        $start = $appointment->start_at->copy()->utc();
        $end = $appointment->end_at->copy()->utc();
        $stamp = now()->utc();
        $status = $appointment->status === Appointment::STATUS_CANCELLED ? 'CANCELLED' : 'CONFIRMED';

        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//BookFlow//Appointment Booking//EN',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            'UID:'.$appointment->booking_code.'@'.(parse_url(config('app.url'), PHP_URL_HOST) ?: 'bookflow.local'),
            'DTSTAMP:'.$stamp->format('Ymd\THis\Z'),
            'DTSTART:'.$start->format('Ymd\THis\Z'),
            'DTEND:'.$end->format('Ymd\THis\Z'),
            'SUMMARY:'.$this->escape($appointment->service?->name ?? 'Appointment'),
            'DESCRIPTION:'.$this->escape($this->description($appointment)),
            'LOCATION:'.$this->escape($tenant?->name ?? ''),
            'STATUS:'.$status,
            'BEGIN:VALARM',
            'TRIGGER:-PT60M',
            'ACTION:DISPLAY',
            'DESCRIPTION:Reminder',
            'END:VALARM',
            'END:VEVENT',
            'END:VCALENDAR',
        ];

        return implode("\r\n", $lines)."\r\n";
    }

    /**
     * The human description of the event.
     */
    protected function description(Appointment $appointment): string
    {
        return __('emails.reminder.ics_description', [
            'business' => $appointment->tenant?->name,
            'staff' => $appointment->staff?->name,
            'code' => $appointment->booking_code,
        ]);
    }

    /**
     * Escape a text value according to RFC 5545.
     */
    protected function escape(string $value): string
    {
        return str_replace(
            ['\\', ';', ',', "\r\n", "\n"],
            ['\\\\', '\;', '\,', '\n', '\n'],
            $value,
        );
    }
}
