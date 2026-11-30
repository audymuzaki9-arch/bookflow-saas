<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The iCalendar download of a booking confirmation.
 */
class IcsDownloadTest extends TestCase
{
    use RefreshDatabase;

    protected Tenant $tenant;

    protected Appointment $appointment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenant = Tenant::create([
            'name' => 'Ics Clinic',
            'slug' => 'ics-clinic',
        ]);

        $owner = User::create([
            'name' => 'Ics Owner',
            'email' => 'owner@ics.test',
            'password' => 'secret-password',
            'role' => User::ROLE_TENANT,
            'status' => 'active',
            'tenant_id' => $this->tenant->id,
        ]);

        $customer = Customer::create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Ics Client',
            'email' => 'client@ics.test',
            'phone' => '+1555000999',
        ]);

        $this->appointment = Appointment::create([
            'tenant_id' => $this->tenant->id,
            'booking_code' => 'ICSTEST1',
            'service_id' => $this->tenant->services()->create([
                'name' => 'Dental Check, Scaling & Polish',
                'duration_mins' => 30,
                'price' => 10,
            ])->id,
            'staff_id' => $owner->id,
            'customer_id' => $customer->id,
            'start_at' => '2030-01-07 10:00:00',
            'end_at' => '2030-01-07 10:30:00',
            'status' => Appointment::STATUS_PENDING,
            'total_price' => 10,
            'payment_status' => Appointment::PAYMENT_UNPAID,
        ]);
    }

    public function test_the_confirmation_offers_an_ics_download(): void
    {
        $this->get(route('booking.confirmation', [$this->tenant, 'ICSTEST1']))
            ->assertOk()
            ->assertSee('Add to Calendar');
    }

    public function test_the_ics_file_is_valid_and_utc_based(): void
    {
        $response = $this->get(route('booking.ics', [$this->tenant, 'ICSTEST1']));

        $response->assertOk()
            ->assertHeader('Content-Type', 'text/calendar; charset=utf-8');

        $lines = explode("\r\n", $response->getContent());

        $this->assertContains('BEGIN:VCALENDAR', $lines);
        $this->assertContains('BEGIN:VEVENT', $lines);
        $this->assertStringContainsString('UID:ICSTEST1@', $response->getContent());
        $this->assertContains('DTSTART:20300107T100000Z', $lines);
        $this->assertContains('DTEND:20300107T103000Z', $lines);
        $this->assertContains('SUMMARY:Dental Check\, Scaling & Polish', $lines);
        $this->assertContains('END:VCALENDAR', $lines);
    }

    public function test_an_unknown_reference_is_not_found(): void
    {
        $this->get(route('booking.ics', [$this->tenant, 'NOT-REAL1']))
            ->assertNotFound();
    }
}
