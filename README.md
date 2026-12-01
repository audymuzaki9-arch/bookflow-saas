# BookFlow — Multi-Tenant Appointment & Booking SaaS

BookFlow is a white-label appointment booking platform built with Laravel. Businesses sign up, configure their services and schedules, and receive bookings from customers through their own public booking page — while the platform owner manages subscription plans and payments from a Super Admin panel.

## Highlights

- **Multi-tenancy, single database** — every table carries a `tenant_id` enforced by a global Eloquent scope (`App\Models\Scopes\TenantScope` + `App\Tenancy\TenantManager`), so cross-tenant leaks are impossible by construction.
- **Public booking wizard** — a white-label `/book/{tenant}` page (brand color, currency and timezone come from the tenant) where guests pick a service, a day, a slot and enter their details. No customer account needed.
- **Conflict-free slot engine** — `App\Services\Booking\BookingSlotService` computes open times from per-staff working hours, breaks, holidays and buffers, and reserves slots under a row lock using the PRD overlap formula.
- **Subscription plans with quotas** — plans limit staff, services and monthly bookings. Tenants request upgrades in-app; the platform verifies manual bank transfers in the admin panel.
- **Workspace dashboard & month calendar** — today's schedule with confirm/complete/cancel actions, plus a FullCalendar month view colored by booking status.
- **.ICS downloads** — every confirmation page offers an "Add to Calendar" file (RFC 5545) customers can import anywhere.
- **Email reminders** — a scheduled command sends one reminder per appointment ahead of the start time.
- **Self-service password reset** — forgot-password flows for the workspace and admin panels, with throttled endpoints.
- **Locked web installer** — a guided installer seeds the database, creates the super admin, and locks itself when finished.
- **Quality baseline** — PSR-12 (Pint), PHPUnit feature suite, Form Request validation, CSRF protection, escaped Blade output, all UI strings translated in `lang/en/`.

## Requirements

| Software    | Version        |
|-------------|----------------|
| PHP         | 8.4+           |
| Laravel     | 13.x           |
| MySQL       | 8.0+ (or SQLite for evaluation) |
| Node.js/npm | 22+            |
| Composer    | 2.x            |

See [docs/INSTALLATION.md](docs/INSTALLATION.md) for the full walkthrough, including the scheduler cron job.

## Quick Start

```sh
composer install
npm install && npm run build
cp .env.example .env          # set DB credentials
php artisan key:generate
php artisan migrate --seed    # plans + super admin
php artisan db:seed --class=DemoSeeder   # optional demo workspace
php artisan serve
```

Open `http://127.0.0.1:8000` and follow the installer.

## Demo Accounts

| Panel        | Email               | Password      |
|--------------|---------------------|---------------|
| Super Admin  | admin@bookflow.test | `Password!234` |
| Tenant Owner | budi@klinik.test    | `Password!234` |

Demo workspace (after `DemoSeeder`): "Klinik Sehat Sejahtera" with two staff, two services, working hours, a holiday and bookings across the week. Public page: `/book/klinik-sehat-sejahtera`.

## The Scheduler

Reminder emails are sent by the hourly scheduled task in `routes/console.php`. Point a cron entry at Laravel's scheduler:

```cron
* * * * * cd /path/to/bookflow && php artisan schedule:run >> /dev/null 2>&1
```

Run `php artisan bookflow:send-reminders` manually to send due reminders now (safe to re-run: each appointment is reminded at most once).

## Documentation

- [Installation Guide](docs/INSTALLATION.md) — hosting requirements, installer, cron, production checklist.
- [Customization Guide](docs/CUSTOMIZATION.md) — branding, translations, plan configuration, the slot engine's time conventions and where to extend.
- [Changelog](CHANGELOG.md) — release history per version.
- [License](LICENSE.md) — commercial license terms.
- [Listing Assets](listing/ITEM_DESCRIPTION.md) — item description and screenshots for the marketplace page.

## Project Layout

```
app/
  Console/Commands/     bookflow:send-reminders
  Http/Controllers/     Admin, Booking (public), Tenant, Installer
  Mail/                 AppointmentReminderMail
  Models/Scopes/        TenantScope (global multi-tenancy scope)
  Services/
    Billing/            PlanLimiter (quota engine)
    Booking/            BookingSlotService, IcsBuilder
  Tenancy/              TenantManager (current-tenant registry)
lang/en/                every UI string
routes/                 admin.php, tenant.php, booking.php, installer.php
```

## License

Commercial license. One purchase permits one production deployment.
