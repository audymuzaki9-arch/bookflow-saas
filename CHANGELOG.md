# Changelog

All notable changes to BookFlow are documented here. The project follows [Semantic Versioning](https://semver.org/).

## 1.0.0 — 2026-12-01

Initial release.

### Core
- Single-database multi-tenancy: `tenant_id` on every business table, enforced by a global Eloquent scope (`BelongsToTenant` + `TenantScope` + `TenantManager`), with per-tenant timezone and currency.
- Self-locking web installer: server requirements check, migrations, super admin creation and default plans; writes `storage/installed` and disables itself.

### Booking
- Public white-label booking wizard at `/book/{tenant}`: service → day → slot → customer details, no customer account needed.
- Conflict-free slot engine (`BookingSlotService`): per-staff working hours, breaks, holidays, before/after buffers, past-slot exclusion, 14-day horizon and `lockForUpdate` reservation.
- Booking confirmation page with booking reference and .ICS "Add to Calendar" download (RFC 5545, UTC timestamps, escaped text).

### Workspace (tenant & staff)
- Today's schedule with confirm / complete / cancel / no-show actions.
- FullCalendar month view colored by booking status (colors configurable in `config/bookflow.php`).
- Services, service categories and staff management with per-service staff assignment.
- Working hours (with breaks), business and staff holidays.
- Subscription plan page with live quota usage bars.
- Customer list built automatically from bookings.

### Billing
- Subscription plans with staff / services / monthly bookings limits (`PlanLimiter`), enforced across the workspace.
- Upgrade requests with manual bank-transfer verification (approved or rejected from the admin panel).
- Payment gateway settings for the platform owner.

### Super Admin
- Platform dashboard with key metrics.
- Plan management, tenant overview, subscription verification and gateway configuration.

### Email
- One reminder per upcoming appointment, sent hourly by `bookflow:send-reminders` (deduplicated via `reminder_sent_at`).
- Password reset emails for both panels.

### Packaging & Quality
- Demo workspace seeder (`DemoSeeder`) reproducing the marketplace preview.
- Buyer documentation: installation and customization guides.
- 69 feature tests; PSR-12 via Laravel Pint; rate-limited sign-in endpoints for every panel.
