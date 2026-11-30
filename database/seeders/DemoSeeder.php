<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Plan;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\User;
use App\Models\WorkingHour;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Seeds a complete demo workspace for the live preview: a clinic
 * with services, staff, working hours, holidays and bookings across
 * the week. Safe to re-run — it skips when the demo tenant exists.
 */
class DemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Tenant::query()->where('slug', 'klinik-sehat-sejahtera')->exists()) {
            $this->command?->warn('Demo tenant already exists — skipped.');

            return;
        }

        DB::transaction(function (): void {
            User::query()->firstOrCreate(
                ['email' => 'admin@bookflow.test'],
                [
                    'name' => 'Platform Admin',
                    'password' => 'Password!234',
                    'role' => User::ROLE_SUPER_ADMIN,
                    'status' => 'active',
                ],
            );

            $tenant = Tenant::create([
                'name' => 'Klinik Sehat Sejahtera',
                'slug' => 'klinik-sehat-sejahtera',
                'timezone' => 'Asia/Jakarta',
                'currency' => 'IDR',
                'primary_color' => '#4f46e5',
            ]);

            $owner = $this->user('Budi Santoso', 'budi@klinik.test', $tenant, User::ROLE_TENANT);
            $tenant->update(['owner_id' => $owner->id]);

            $dentist = $this->user('dr. Andi Pratama', 'andi@klinik.test', $tenant, User::ROLE_STAFF);
            $nurse = $this->user('Sari Wulandari', 'sari@klinik.test', $tenant, User::ROLE_STAFF);

            $free = Plan::query()->where('slug', 'free')->firstOrFail();

            Subscription::create([
                'tenant_id' => $tenant->id,
                'plan_id' => $free->id,
                'gateway' => 'none',
                'status' => Subscription::STATUS_ACTIVE,
                'starts_at' => now(),
            ]);

            $consultations = ServiceCategory::create(['tenant_id' => $tenant->id, 'name' => 'Konsultasi']);
            $procedures = ServiceCategory::create(['tenant_id' => $tenant->id, 'name' => 'Tindakan']);

            $checkup = Service::create([
                'tenant_id' => $tenant->id,
                'category_id' => $consultations->id,
                'name' => 'Konsultasi Dokter Umum',
                'description' => 'Sesi konsultasi 30 menit dengan dokter umum.',
                'duration_mins' => 30,
                'buffer_after_mins' => 10,
                'price' => 150000,
                'is_active' => true,
            ]);

            $dental = Service::create([
                'tenant_id' => $tenant->id,
                'category_id' => $procedures->id,
                'name' => 'Kontrol & Skaling Gigi',
                'description' => 'Pemeriksaan gigi lengkap dengan pembersihan karang gigi.',
                'duration_mins' => 45,
                'buffer_before_mins' => 10,
                'buffer_after_mins' => 15,
                'price' => 350000,
                'is_active' => true,
            ]);

            $checkup->staff()->sync([$dentist->id, $nurse->id]);
            $dental->staff()->sync([$dentist->id]);

            foreach (range(0, 6) as $day) {
                WorkingHour::create([
                    'tenant_id' => $tenant->id,
                    'day_of_week' => $day,
                    'start_time' => '09:00',
                    'end_time' => '17:00',
                    'break_start' => $day === 0 ? null : '12:00',
                    'break_end' => $day === 0 ? null : '13:00',
                    'is_closed' => $day === 0,
                ]);
            }

            $tenant->holidays()->create([
                'title' => 'Cuti Bersama Klinik',
                'start_date' => now()->addDays(10)->toDateString(),
                'end_date' => now()->addDays(11)->toDateString(),
            ]);

            $this->booking($tenant, $dental, $dentist, 'Dewi Lestari', 'dewi.lestari@example.com', -3, '10:00', Appointment::STATUS_COMPLETED);
            $this->booking($tenant, $checkup, $nurse, 'Rudi Hartono', 'rudi.hartono@example.com', -1, '14:00', Appointment::STATUS_COMPLETED);
            $this->booking($tenant, $checkup, $dentist, 'Siti Rahayu', 'siti.rahayu@example.com', 0, '10:20', Appointment::STATUS_PENDING);
            $this->booking($tenant, $dental, $dentist, 'Agus Wijaya', 'agus.wijaya@example.com', 0, '15:00', Appointment::STATUS_CONFIRMED);
            $this->booking($tenant, $checkup, $nurse, 'Maya Putri', 'maya.putri@example.com', 1, '09:40', Appointment::STATUS_PENDING);
            $this->booking($tenant, $dental, $dentist, 'Bambang Sutrisno', 'bambang.s@example.com', 3, '13:40', Appointment::STATUS_CONFIRMED);
            $this->booking($tenant, $checkup, $dentist, 'Rina Marlina', 'rina.marlina@example.com', 5, '11:00', Appointment::STATUS_PENDING);
        });

        $this->command?->info('Demo workspace seeded: klinik-sehat-sejahtera');
        $this->command?->line('Owner login: budi@klinik.test / Password!234');
        $this->command?->line('Super admin: admin@bookflow.test / Password!234');
    }

    /**
     * Create an activated workspace account.
     */
    protected function user(string $name, string $email, Tenant $tenant, string $role): User
    {
        return User::create([
            'name' => $name,
            'email' => $email,
            'password' => 'Password!234',
            'role' => $role,
            'status' => 'active',
            'tenant_id' => $tenant->id,
        ]);
    }

    /**
     * Create a realistic appointment in the tenant timezone.
     */
    protected function booking(
        Tenant $tenant,
        Service $service,
        User $staff,
        string $customerName,
        string $customerEmail,
        int $dayOffset,
        string $time,
        string $status,
    ): Appointment {
        $customer = Customer::query()->firstOrCreate(
            ['email' => $customerEmail],
            ['tenant_id' => $tenant->id, 'name' => $customerName, 'phone' => '+62 8'.random_int(11, 99).'-'.random_int(1000, 9999).'-'.random_int(1000, 9999)],
        );

        $start = CarbonImmutable::parse(now()->addDays($dayOffset)->toDateString().' '.$time, $tenant->timezone)->utc();

        return Appointment::create([
            'tenant_id' => $tenant->id,
            'booking_code' => strtoupper(Str::random(8)),
            'service_id' => $service->id,
            'staff_id' => $staff->id,
            'customer_id' => $customer->id,
            'start_at' => $start,
            'end_at' => $start->addMinutes((int) $service->duration_mins + (int) $service->buffer_after_mins),
            'status' => $status,
            'total_price' => $service->price,
            'payment_status' => $status === Appointment::STATUS_COMPLETED ? Appointment::PAYMENT_PAID : Appointment::PAYMENT_UNPAID,
            'paid_amount' => $status === Appointment::STATUS_COMPLETED ? $service->price : 0,
        ]);
    }
}
