<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use App\Models\WorkingHour;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The weekly working hours editor persists business-wide and
 * staff-specific schedules.
 */
class TenantScheduleTest extends TestCase
{
    use RefreshDatabase;

    protected Tenant $tenant;

    protected User $owner;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenant = Tenant::create(['name' => 'Schedule Spa', 'slug' => 'schedule-spa']);

        $this->owner = User::create([
            'name' => 'Spa Owner',
            'email' => 'owner@schedule.test',
            'password' => 'secret-password',
            'role' => User::ROLE_TENANT,
            'status' => 'active',
            'tenant_id' => $this->tenant->id,
        ]);
    }

    /**
     * Saving the business-wide schedule stores all seven days.
     */
    public function test_owner_can_save_the_business_wide_schedule(): void
    {
        $this->actingAs($this->owner)
            ->put(route('tenant.working-hours.update'), $this->payload(mondayOpen: true))
            ->assertRedirect(route('tenant.working-hours.edit'));

        $this->assertSame(7, WorkingHour::query()->whereNull('user_id')->count());

        $monday = WorkingHour::query()->whereNull('user_id')->where('day_of_week', 1)->first();

        $this->assertNotNull($monday);
        $this->assertFalse($monday->is_closed);
        $this->assertSame('09:00', $monday->start_time->format('H:i'));
        $this->assertSame('17:00', $monday->end_time->format('H:i'));

        // Closed days persist with neutral zeros the slot engine ignores.
        $tuesday = WorkingHour::query()->whereNull('user_id')->where('day_of_week', 2)->first();

        $this->assertNotNull($tuesday);
        $this->assertTrue($tuesday->is_closed);
        $this->assertSame('00:00', $tuesday->start_time->format('H:i'));
    }

    /**
     * Staff schedules are stored per staff member.
     */
    public function test_owner_can_save_a_staff_specific_schedule(): void
    {
        $staff = User::create([
            'name' => 'Masseur',
            'email' => 'masseur@schedule.test',
            'password' => 'secret-password',
            'role' => User::ROLE_STAFF,
            'status' => 'active',
            'tenant_id' => $this->tenant->id,
        ]);

        $payload = $this->payload(mondayOpen: false);
        $payload['staff'] = (string) $staff->id;

        $this->actingAs($this->owner)
            ->put(route('tenant.working-hours.update'), $payload)
            ->assertRedirect(route('tenant.working-hours.edit', ['staff' => $staff->id]));

        $this->assertSame(7, WorkingHour::query()->where('user_id', $staff->id)->count());
        $this->assertSame(0, WorkingHour::query()->whereNull('user_id')->count());

        $monday = WorkingHour::query()->where('user_id', $staff->id)->where('day_of_week', 1)->first();

        $this->assertTrue($monday->is_closed);
    }

    /**
     * A broken time window is rejected with validation errors.
     */
    public function test_an_invalid_time_window_is_rejected(): void
    {
        $payload = $this->payload(mondayOpen: true);
        $payload['days']['1']['end_time'] = '08:00'; // before start

        $this->actingAs($this->owner)
            ->put(route('tenant.working-hours.update'), $payload)
            ->assertSessionHasErrors('days.1.end_time');

        $this->assertSame(0, WorkingHour::count());
    }

    /**
     * The seven-day request payload.
     *
     * @return array<string, mixed>
     */
    protected function payload(bool $mondayOpen): array
    {
        $days = [];

        foreach (range(0, 6) as $day) {
            $days[$day] = [
                'is_open' => ($day === 1 ? $mondayOpen : false) ? '1' : '0',
                'start_time' => '09:00',
                'end_time' => '17:00',
                'break_start' => '12:00',
                'break_end' => '13:00',
            ];
        }

        return ['days' => $days];
    }
}
