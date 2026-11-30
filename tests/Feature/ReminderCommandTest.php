<?php

namespace Tests\Feature;

use App\Mail\AppointmentReminderMail;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * The reminder scheduler: one reminder per appointment, only for
 * upcoming bookings with a customer email address.
 */
class ReminderCommandTest extends TestCase
{
    use RefreshDatabase;

    protected Tenant $tenant;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenant = Tenant::create(['name' => 'Remind Spa', 'slug' => 'remind-spa']);
    }

    protected function createAppointment(array $attributes = []): Appointment
    {
        $owner = User::query()->firstOrCreate(
            ['email' => 'owner@remind.test'],
            [
                'name' => 'Remind Owner',
                'password' => 'secret-password',
                'role' => User::ROLE_TENANT,
                'status' => 'active',
                'tenant_id' => $this->tenant->id,
            ],
        );

        $customer = Customer::query()->firstOrCreate(
            ['email' => 'client@remind.test'],
            [
                'tenant_id' => $this->tenant->id,
                'name' => 'Remind Client',
                'phone' => '+1555000777',
            ],
        );

        return Appointment::create(array_merge([
            'tenant_id' => $this->tenant->id,
            'booking_code' => strtoupper(str()->random(8)),
            'service_id' => $this->tenant->services()->create([
                'name' => 'Massage',
                'duration_mins' => 30,
                'price' => 10,
            ])->id,
            'staff_id' => $owner->id,
            'customer_id' => $customer->id,
            'start_at' => now()->addHours(5),
            'end_at' => now()->addHours(5)->addMinutes(30),
            'status' => Appointment::STATUS_CONFIRMED,
            'total_price' => 10,
            'payment_status' => Appointment::PAYMENT_UNPAID,
        ], $attributes));
    }

    public function test_upcoming_appointments_receive_one_reminder(): void
    {
        Mail::fake();

        $appointment = $this->createAppointment();

        $this->artisan('bookflow:send-reminders')->assertSuccessful();

        Mail::assertSent(AppointmentReminderMail::class, 1);

        $this->assertNotNull($appointment->fresh()->reminder_sent_at);

        // A second run must not send the reminder again.
        $this->artisan('bookflow:send-reminders')->assertSuccessful();

        Mail::assertSent(AppointmentReminderMail::class, 1);
    }

    public function test_far_away_and_cancelled_bookings_are_skipped(): void
    {
        Mail::fake();

        $this->createAppointment(['start_at' => now()->addDays(5), 'end_at' => now()->addDays(5)->addMinutes(30)]);
        $this->createAppointment(['status' => Appointment::STATUS_CANCELLED]);

        $this->artisan('bookflow:send-reminders')->assertSuccessful();

        Mail::assertNothingSent();
    }

    public function test_appointments_without_customer_email_are_skipped(): void
    {
        Mail::fake();

        $this->createAppointment(['customer_id' => Customer::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'No Email Client',
            'phone' => '+1555000666',
        ])->id]);

        $this->artisan('bookflow:send-reminders')->assertSuccessful();

        Mail::assertNothingSent();
    }
}
