# BookFlow SaaS — Item Description (Envato Market Listing)

> Use this copy for the CodeCanyon item page. Replace the screenshot
> placeholders with the files from `listing/screenshots/` and upload
> `listing/preview.png` as the item preview.

---

## Short Pitch

**BookFlow SaaS** is a complete, white-label appointment booking platform built on Laravel. Launch your own Calendly-style SaaS: businesses sign up, configure services and schedules, and take bookings on their own public booking page — while you manage plans, subscriptions and payment verification from a Super Admin panel.

## Tagline ideas
- Run your own appointment booking SaaS — out of the box.
- Multi-tenant booking platform with white-label booking pages.
- Everything you need to sell scheduling software under your own brand.

## What Makes It Special

- 🔒 **Real multi-tenancy, one database** — every query is isolated by a global Eloquent scope. Cross-tenant data leaks are impossible by construction, not by discipline.
- 🛒 **Public booking wizard** — customers book in 4 clicks on a branded page: service → day → slot → details. No account needed.
- ⚙️ **Conflict-free slot engine** — working hours, breaks, holidays and buffers are handled with a row-locked reservation, so double bookings can't happen even under concurrent traffic.
- 📅 **Month calendar** — FullCalendar view color-coded by booking status (colors configurable).
- 💳 **Subscription billing built in** — plans with staff/service/booking quotas, in-app upgrade requests, manual transfer verification in the admin panel.
- 📧 **Automated reminders** — hourly scheduler sends one email per upcoming appointment, never twice.
- 📎 **.ICS downloads** — "Add to Calendar" on every confirmation, RFC 5545 compliant.
- 🔑 **Web installer** — guided setup that locks itself when finished.

## Screenshot List (suggested order)

| File | Caption |
|---|---|
| `preview.png` | Item preview banner |
| `04-landing.png` | Landing page |
| `05-booking-wizard.png` | Public white-label booking wizard |
| `01-tenant-dashboard.png` | Workspace dashboard with live stats |
| `02-tenant-calendar.png` | Month calendar with status colors |
| `03-tenant-plan.png` | Plan & usage with quota bars |
| `06-admin-dashboard.png` | Super Admin dashboard (MRR, tenants, bookings) |
| `07-admin-plans.png` | Subscription plan management |

## Feature List (Envato "Features" section)

- Laravel 13, PHP 8.4, MySQL 8+, Tailwind CSS v4, Blade templates.
- Single-database multi-tenancy with global scopes and per-tenant timezone/currency.
- Three roles: Super Admin, Tenant Owner, Staff.
- Public booking wizard with real-time slot availability and conflict prevention (SELECT ... FOR UPDATE).
- Working hours with breaks, holidays (business-wide and per-staff), before/after buffers.
- FullCalendar month view with configurable status colors.
- .ICS calendar file downloads (RFC 5545).
- Email reminders via scheduled command (`bookflow:send-reminders`), deduplicated.
- Subscription plans with quotas enforced by a central `PlanLimiter` service.
- Upgrade requests + manual bank transfer verification flow.
- Payment gateway settings for the platform owner.
- Password reset for all panels; throttled sign-in endpoints.
- Self-locking web installer.
- Demo workspace seeder reproducing the live preview.
- Full documentation: installation guide + customization guide.
- 69 feature tests, PSR-12 (Laravel Pint) clean, all UI strings translatable via `lang/en/`.

## Honest Scope Note

Payments are collected **offline by default**: tenants request an upgrade, the customer pays by bank transfer, and the Super Admin verifies it in the panel. Online payment gateway capture is not automated in this release — the admin panel stores your gateway credentials/settings so you can extend it.

## Demo Accounts

| Panel | Email | Password |
|---|---|---|
| Super Admin | admin@bookflow.test | `Password!234` |
| Tenant Owner | budi@klinik.test | `Password!234` |

Demo public booking page: `/book/klinik-sehat-sejahtera`.

## Requirements

- PHP 8.4+, Composer 2.x
- MySQL 8.0+
- Node.js 22+ with npm
- Any shared hosting with SSH recommended (cron for reminders)
