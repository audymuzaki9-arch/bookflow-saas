# Customization Guide

How to adapt BookFlow to your own product: branding, translations, plans, the slot engine and the code layout.

## 1. White-Label Branding per Tenant

Every business carries its own identity, stored on the `tenants` row:

| Field           | Used for                                            |
|-----------------|-----------------------------------------------------|
| `name`          | Page titles, emails, confirmation copy.             |
| `slug`          | The public booking URL: `/book/{slug}`.             |
| `primary_color` | Accent color of the public booking page (inline styles, no rebuild needed). |
| `timezone`      | How working hours and slots are interpreted (stored as UTC in the database). |
| `currency`      | How prices are formatted on tenant-facing pages.    |
| `logo`          | Workspace logo (falls back to the first letter).    |

The `money()` helper in `app/Support/helpers.php` formats amounts: inside a tenant context it uses the tenant's currency; everywhere else it falls back to `config('bookflow.currency')` (set `BOOKFLOW_CURRENCY` in `.env`).

## 2. Platform Configuration

`config/bookflow.php` is the single place for platform-wide defaults:

- `currency` — plan prices and admin revenue reporting.
- `status_colors` — FullCalendar colors per booking status; the calendar page legend renders from the same config.

## 3. Translations

Every interface string lives in `lang/en/`:

| File          | Area                                            |
|---------------|-------------------------------------------------|
| `booking.php` | Public booking wizard and confirmation page.    |
| `tenant.php`  | Workspace: nav, dashboard, services, plan page. |
| `admin.php`   | Super admin panel.                              |
| `installer.php` | Web installer.                                |
| `emails.php`  | Reminder email copy.                            |
| `auth.php`, `validation.php`, ... | Laravel defaults.           |

To add a language, copy `lang/en` to `lang/<locale>` and translate; set `APP_LOCALE`. The booking page uses the app locale for date formatting (`Carbon::isoFormat`) as well.

## 4. Plans and Quotas

Plans are rows in the `plans` table (edit them in the admin panel):

- `max_staff`, `max_services`, `max_bookings_month` — set `0` for unlimited.
- `features` — a free-form JSON array; use the keys in your own gating logic (`$tenant->activeSubscription->plan->features`).

Quota enforcement is centralized in `app/Services/Billing/PlanLimiter.php`:

- `KEY_STAFF`, `KEY_SERVICES`, `KEY_BOOKINGS` — call `isLimitReached($tenant, $key)` before creating resources; the controllers in this project do exactly that.
- Usage counters for the plan page come from `usageSummary()`.

## 5. The Slot Engine

`App\Services\Booking\BookingSlotService` owns everything about bookable time. Its conventions:

- **Block model** — a booking occupies `[start − buffer_before, start + duration + buffer_after]`; the persisted `end_at` is the *end of that block*.
- **Stepping** — candidate starts advance by `totalBlockMinutes()` (buffers + duration), so consecutive slots of one staff member never collide.
- **Breaks** — only the *delivery* interval must avoid the break; preparation may start before the break begins.
- **Holidays** — business-wide and staff-specific holidays block the whole day.
- **Past times** — never offered; days are computed in the tenant timezone and stored in UTC.

Key entry points:

```php
$slots->eligibleStaff($service);                                  // staff who can deliver it
$slots->availableSlots($service, $date, $staff = null);           // free starts, keyed by UTC datetime
$slots->isSlotAvailable($service, $staff, $start);                // final check before reserving
$slots->reserve($service, $staff, $start, $customerData);         // locked transaction + overlap SQL
```

`reserve()` throws `SlotUnavailableException` when another request took the slot — the public controller turns that into a friendly redirect. Change the horizon (14 days) via `HORIZON_DAYS`.

## 6. Multi-Tenancy Internals

- `App\Tenancy\TenantManager` — a singleton holding the current tenant for the request/job. `start()`, `end()`, `runWithoutTenant()`.
- `App\Models\Scopes\TenantScope` — a global scope added by the `BelongsToTenant` trait; it filters queries to the bound tenant and is a **no-op when nothing is bound** (admin panel, console).
- **Never** use route-model binding for tenant-owned models on public routes; resolve them explicitly after starting the tenant (see `Booking\SlotController` for the pattern).
- Add `tenant_id` + the trait to every new tenant-owned model and migration.

## 7. Front-End Assets

- Tailwind CSS v4 via `@tailwindcss/vite`; the brand palette is defined in `resources/css/app.css` (`--color-brand-*`).
- `resources/js/app.js` — shared behavior (dropdowns, working-hour toggles).
- `resources/js/calendar.js` — FullCalendar initialization (loaded only on the calendar page through the `scripts` stack).
- `resources/js/admin-dashboard.js` — admin charts.

Rebuild after changes: `npm run build`.

## 8. Testing

The feature suite (`tests/Feature/`) covers tenancy isolation, the slot engine, the public wizard, billing upgrades, calendar, ICS and reminders:

```sh
php artisan test        # uses a separate SQLite database; your .env database is untouched
vendor/bin/pint         # PSR-12 style
```

Keep tests green while customizing — they encode the booking rules buyers rely on.
