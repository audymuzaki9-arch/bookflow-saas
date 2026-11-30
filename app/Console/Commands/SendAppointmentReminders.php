<?php

namespace App\Console\Commands;

use App\Mail\AppointmentReminderMail;
use App\Models\Appointment;
use App\Tenancy\TenantManager;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

/**
 * Sends reminder emails for appointments that start within the
 * configured window. Each appointment receives at most one reminder,
 * tracked by reminder_sent_at.
 */
class SendAppointmentReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bookflow:send-reminders {--hours=24 : How many hours ahead to remind}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send reminder emails for upcoming appointments';

    /**
     * Execute the console command.
     */
    public function handle(TenantManager $tenantManager): int
    {
        $now = now();
        $cutoff = $now->copy()->addHours((int) $this->option('hours'));

        $appointments = Appointment::query()
            ->whereIn('status', [Appointment::STATUS_PENDING, Appointment::STATUS_CONFIRMED])
            ->whereNull('reminder_sent_at')
            ->whereBetween('start_at', [$now, $cutoff])
            ->whereHas('customer', fn ($query) => $query->whereNotNull('email'))
            ->with(['customer:id,name,email,tenant_id', 'service:id,name,tenant_id', 'staff:id,name', 'tenant:id,name,timezone'])
            ->orderBy('start_at')
            ->limit(200)
            ->get();

        if ($appointments->isEmpty()) {
            $this->info('No appointments need a reminder.');

            return self::SUCCESS;
        }

        $sent = 0;

        foreach ($appointments as $appointment) {
            // Bind the owning tenant so scoped relations and the
            // timezone-aware copy resolve to the right business.
            $tenantManager->start($appointment->tenant);

            try {
                Mail::to($appointment->customer->email)->send(new AppointmentReminderMail($appointment));

                $appointment->forceFill(['reminder_sent_at' => $now])->save();
                $sent++;
            } finally {
                $tenantManager->end();
            }
        }

        $this->info("{$sent} reminder(s) sent.");

        return self::SUCCESS;
    }
}
