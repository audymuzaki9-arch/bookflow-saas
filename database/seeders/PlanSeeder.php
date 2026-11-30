<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

/**
 * Seeds the default subscription plans shipped with the product.
 */
class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Free',
                'slug' => 'free',
                'description' => 'Perfect for trying the platform with a single service business.',
                'price_monthly' => 0,
                'price_yearly' => 0,
                'max_staff' => 1,
                'max_services' => 3,
                'max_bookings_month' => 50,
                'features' => ['booking_page', 'email_notifications'],
                'sort_order' => 1,
            ],
            [
                'name' => 'Starter',
                'slug' => 'starter',
                'description' => 'For growing businesses that need online payments and more capacity.',
                'price_monthly' => 19,
                'price_yearly' => 190,
                'max_staff' => 5,
                'max_services' => 20,
                'max_bookings_month' => 500,
                'features' => ['booking_page', 'email_notifications', 'online_payments', 'embed_widget'],
                'sort_order' => 2,
            ],
            [
                'name' => 'Pro',
                'slug' => 'pro',
                'description' => 'For established businesses that need white-label branding and advanced notifications.',
                'price_monthly' => 49,
                'price_yearly' => 490,
                'max_staff' => 25,
                'max_services' => 100,
                'max_bookings_month' => 5000,
                'features' => ['booking_page', 'email_notifications', 'online_payments', 'embed_widget', 'custom_branding', 'whatsapp_notifications'],
                'sort_order' => 3,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(['slug' => $plan['slug']], $plan);
        }
    }
}
