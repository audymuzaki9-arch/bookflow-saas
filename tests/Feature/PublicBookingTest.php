<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Plan;
use App\Models\Service;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\User;
use App\Models\WorkingHour;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The public booking wizard: guests book slots of a business without
 * an account.
 */
class PublicBookingTest extends TestCase
{
    use RefreshDatabase;

    protected Tenant $tenant;

    protected User $owner;

    protected function setUp(): void
    {
        parent::setUp();

        $free = Plan::create([
            'name' => 'Free',
            'slug' => 'free',
            'price_monthly' => 0,
            'price_yearly' => 0,
            'max_staff' => 1,
            'max_services' => 3,
            'max_bookings_month' => 50,
        ]);

        $this->tenant = Tenant::create(['name' => 'Wizard Spa', 'slug' => 'wizard-spa']);

        $this->owner = User::create([
            'name' => 'Wizard Owner',
            'email' => 'owner@wizard.test',
            'password' => 'secret-password',
            'role' => User::ROLE_TENANT,
            'status' => 'active',
            'tenant_id' => $this->tenant->id,
        ]);

        Subscription::create([
            'tenant_id' => $this->tenant->id,
            'plan_id' => $free->id,
            'gateway' => 'none',
            'status' => Subscription::STATUS_ACTIVE,
            'starts_at' => now(),
        ]);

        // Tomorrow is comfortably in the future for every test run.
        foreach (range(0, 6) as $day) {
            WorkingHour::create([
                'tenant_id' => $this->tenant->id,
                'day_of_week' => $day,
                'start_time' => '09:00',
                'end_time' => '17:00',
                'is_closed' => false,
            ]);
        }
    }

    protected function createService(array $attributes = []): Service
    {
        return $this->tenant->services()->create(array_merge([
            'name' => 'Facial Treatment',
            'duration_mins' => 30,
            'price' => 35,
            'is_active' => true,
        ], $attributes));
    }

    /**
     * A valid booking payload for the given service.
     *
     * @return array<string, mixed>
     */
    protected function bookingPayload(Service $service, ?string $date = null, string $time = '10:00'): array
    {
        return [
            'date' => $date ?? now($this->tenant->timezone ?? 'UTC')->addDays(2)->toDateString(),
            'time' => $time,
            'name' => 'Happy Customer',
            'email' => 'happy@customer.test',
            'phone' => '+1999888777',
            'notes' => 'First visit.',
        ];
    }

    public function test_guests_can_open_the_booking_page(): void
    {
        $service = $this->createService();

        $this->get(route('booking.home', $this->tenant))
            ->assertOk()
            ->assertSee('Facial Treatment')
            ->assertSee('Wizard Spa');

        $this->get(route('booking.slots', [$this->tenant, $service]))
            ->assertOk();
    }

    public function test_the_day_strip_shows_the_requested_date(): void
    {
        $service = $this->createService();
        $date = now($this->tenant->timezone ?? 'UTC')->addDays(3);
        $heading = CarbonImmutable::parse($date->toDateString())
            ->locale(app()->getLocale())
            ->isoFormat('dddd, MMM D');

        $this->get(route('booking.slots', [$this->tenant, $service, 'date' => $date->toDateString()]))
            ->assertOk()
            ->assertSee('Available times on '.$heading)
            ->assertDontSee('Available times on '.CarbonImmutable::today()->isoFormat('dddd, MMM D'));
    }

    public function test_a_guest_can_book_an_available_slot(): void
    {
        $service = $this->createService();
        $date = now($this->tenant->timezone ?? 'UTC')->addDays(2)->toDateString();

        $response = $this->post(route('booking.slots.store', [$this->tenant, $service]), $this->bookingPayload($service, $date));

        $appointment = Appointment::query()->firstOrFail();

        $response->assertRedirect(route('booking.confirmation', [$this->tenant, $appointment->booking_code]));

        $this->assertSame(Appointment::STATUS_PENDING, $appointment->status);
        $this->assertSame('unpaid', $appointment->payment_status);
        $this->assertSame(35.0, (float) $appointment->total_price);
        $this->assertSame($this->owner->id, $appointment->staff_id);

        // The slot is stored in UTC: 10:00 UTC for a UTC business.
        $this->assertSame($date.' 10:00:00', $appointment->start_at->format('Y-m-d H:i:s'));
        $this->assertSame($date.' 10:30:00', $appointment->end_at->format('Y-m-d H:i:s'));

        // The customer record was created for the tenant.
        $this->assertSame(1, Customer::query()->count());

        $this->get(route('booking.confirmation', [$this->tenant, $appointment->booking_code]))
            ->assertOk()
            ->assertSee($appointment->booking_code);
    }

    public function test_a_slot_cannot_be_booked_twice(): void
    {
        $service = $this->createService();
        $date = now($this->tenant->timezone ?? 'UTC')->addDays(2)->toDateString();

        $this->post(route('booking.slots.store', [$this->tenant, $service]), $this->bookingPayload($service, $date));

        $response = $this->post(route('booking.slots.store', [$this->tenant, $service]), array_merge(
            $this->bookingPayload($service, $date),
            ['email' => 'other@customer.test'],
        ));

        // The customer is brought back to the day they picked.
        $response->assertRedirect(route('booking.slots', [$this->tenant, $service, 'date' => $date]))
            ->assertSessionHas('error');

        $this->assertSame(1, Appointment::query()->count());
    }

    public function test_a_known_customer_is_reused_by_email(): void
    {
        $service = $this->createService();
        $firstDate = now($this->tenant->timezone ?? 'UTC')->addDays(2)->toDateString();
        $secondDate = now($this->tenant->timezone ?? 'UTC')->addDays(3)->toDateString();

        $this->post(route('booking.slots.store', [$this->tenant, $service]), $this->bookingPayload($service, $firstDate));
        $this->post(route('booking.slots.store', [$this->tenant, $service]), $this->bookingPayload($service, $secondDate));

        $this->assertSame(2, Appointment::query()->count());
        $this->assertSame(1, Customer::query()->count());
    }

    public function test_another_tenant_service_cannot_be_booked(): void
    {
        $otherTenant = Tenant::create(['name' => 'Rival Spa', 'slug' => 'rival-spa']);

        $foreignService = $otherTenant->services()->create([
            'name' => 'Rival Massage',
            'duration_mins' => 30,
            'price' => 30,
        ]);

        // Booking a foreign service under this tenant's page must 404.
        $this->post(route('booking.slots.store', [$this->tenant, $foreignService->id]), $this->bookingPayload($foreignService))
            ->assertNotFound();

        // Even viewing its slot page is impossible.
        $this->get(route('booking.slots', [$this->tenant, $foreignService->id]))
            ->assertNotFound();
    }

    public function test_booking_stops_at_the_monthly_plan_quota(): void
    {
        // A plan allowing a single booking per month.
        $tiny = Plan::create([
            'name' => 'Tiny',
            'slug' => 'tiny',
            'price_monthly' => 0,
            'price_yearly' => 0,
            'max_staff' => 1,
            'max_services' => 3,
            'max_bookings_month' => 1,
        ]);

        $this->tenant->activeSubscription->update(['plan_id' => $tiny->id]);

        $service = $this->createService();
        $firstDate = now($this->tenant->timezone ?? 'UTC')->addDays(2)->toDateString();
        $secondDate = now($this->tenant->timezone ?? 'UTC')->addDays(3)->toDateString();

        $this->post(route('booking.slots.store', [$this->tenant, $service]), $this->bookingPayload($service, $firstDate));

        $response = $this->post(route('booking.slots.store', [$this->tenant, $service]), array_merge(
            $this->bookingPayload($service, $secondDate),
            ['email' => 'late@customer.test'],
        ));

        $response->assertRedirect(route('booking.slots', [$this->tenant, $service]))
            ->assertSessionHas('error');

        $this->assertSame(1, Appointment::query()->count());
    }

    public function test_the_booking_form_is_validated(): void
    {
        $service = $this->createService();

        $this->post(route('booking.slots.store', [$this->tenant, $service]), [
            'date' => now()->toDateString(),
            'time' => 'not-a-time',
            'name' => '',
            'phone' => '',
        ])->assertSessionHasErrors(['time', 'name', 'email', 'phone']);

        $this->assertSame(0, Appointment::query()->count());
    }
}
