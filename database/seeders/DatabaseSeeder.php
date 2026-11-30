<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Seeds the database with the initial data required by the application.
 *
 * Demo content (sample tenants, services and bookings for the live
 * preview) is added by dedicated demo seeders.
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        $this->call([
            PlanSeeder::class,
        ]);
    }
}
