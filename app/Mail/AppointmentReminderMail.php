<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Reminder sent to the customer before their appointment starts.
 */
class AppointmentReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(protected Appointment $appointment) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $when = $this->appointment->start_at
            ->setTimezone($this->appointment->tenant->timezone ?? 'UTC')
            ->locale(app()->getLocale())
            ->isoFormat('dddd, MMM D · HH:mm');

        return new Envelope(
            subject: __('emails.reminder.subject', [
                'business' => $this->appointment->tenant->name,
                'when' => $when,
            ]),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.appointment-reminder',
            with: ['appointment' => $this->appointment],
        );
    }
}
