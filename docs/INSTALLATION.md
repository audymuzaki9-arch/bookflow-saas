# Installation Guide

This guide covers installing BookFlow on a fresh server for production, and locally for evaluation.

## 1. Server Requirements

- PHP **8.4+** with the extensions Laravel requires (`pdo_mysql`, `mbstring`, `openssl`, `ctype`, `json`, `intl`, `gd` or `imagick` for uploads).
- MySQL **8.0+** (SQLite works for evaluation only).
- Composer 2.x and Node.js 22+ with npm.
- HTTPS in production; the app must be served from a single domain (paths, not subdomains, separate tenants).

## 2. Install Steps

```sh
# 1) Get the code and dependencies
composer install --optimize-autoloader --no-dev
npm install && npm run build

# 2) Configure the environment
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set:

```env
APP_ENV=production
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bookflow
DB_USERNAME=...
DB_PASSWORD=...

MAIL_MAILER=smtp
MAIL_HOST=...
MAIL_FROM_ADDRESS=hello@your-domain.com
```

`BOOKFLOW_CURRENCY` (optional) sets the platform currency used for plan prices and revenue reporting; tenants keep their own currency.

## 3. Run the Web Installer

Open the site in a browser. The installer:

1. Verifies server requirements.
2. Runs the migrations.
3. Creates the Super Admin account.
4. Seeds the default subscription plans.
5. Writes `storage/installed`, permanently disabling the installer.

If you prefer the command line:

```sh
php artisan migrate --seed
touch storage/installed
```

## 4. Point the Scheduler at the Cron

Reminder emails rely on Laravel's scheduler. Add a single cron entry:

```cron
* * * * * cd /path/to/bookflow && php artisan schedule:run >> /dev/null 2>&1
```

This runs `bookflow:send-reminders` hourly (see `routes/console.php`). Each upcoming appointment with a customer email receives exactly one reminder, at most 24 hours before the start — safe to run on multiple app servers thanks to `withoutOverlapping()`.

## 5. Optional: Demo Content

Load the demo workspace used in the marketplace preview:

```sh
php artisan db:seed --class=DemoSeeder
```

| Panel        | Email               | Password      |
|--------------|---------------------|---------------|
| Super Admin  | admin@bookflow.test | `Password!234` |
| Tenant Owner | budi@klinik.test    | `Password!234` |

The seeder skips itself when the demo tenant already exists.

## 6. Production Checklist

- [ ] `APP_ENV=production` and `APP_DEBUG=false`.
- [ ] HTTPS enabled; `APP_URL` matches the public URL.
- [ ] MySQL user limited to the app database.
- [ ] Cron installed for `schedule:run`.
- [ ] `php artisan config:cache && php artisan route:cache && php artisan view:cache`.
- [ ] Backups of the database (all tenant data lives in it).
- [ ] `storage/installed` present (never delete it in production).

## Troubleshooting

| Symptom | Fix |
|---|---|
| Installer reappears | `storage/installed` was deleted; reinstall or restore the marker file. |
| No reminder emails | Verify the cron is running (`php artisan schedule:list`) and mail credentials work (`php artisan bookflow:send-reminders -v`). |
| Booking page shows no slots | Check the tenant's working hours, holidays and that the service is active and staffed (or at least one user exists in the workspace). |
| Timezones look shifted | All timestamps are stored in UTC; verify the tenant's `timezone` field in the admin panel. |
