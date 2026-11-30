<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('installer.brand') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-white antialiased">
    <div class="flex min-h-screen flex-col">
        <header class="border-b border-slate-200">
            <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-4 sm:px-6">
                <span class="flex items-center gap-2">
                    <span class="flex size-8 items-center justify-center rounded-lg bg-brand-600 text-sm font-bold text-white">B</span>
                    <span class="text-lg font-semibold tracking-tight text-slate-900">{{ config('app.name') }}</span>
                </span>
                <a href="/install" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                    Run Installer
                </a>
            </div>
        </header>

        <main class="mx-auto flex max-w-5xl flex-1 flex-col items-center justify-center px-4 py-16 text-center sm:px-6">
            <h1 class="text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl">
                Online Appointment Scheduling,
                <span class="text-brand-600">built for every business.</span>
            </h1>
            <p class="mt-6 max-w-2xl text-lg text-slate-600">
                The multi-tenant booking platform is being installed. Run the
                <a href="/install" class="font-semibold text-brand-600 hover:text-brand-700">web installer</a>
                to set up your database and create the first administrator account.
            </p>
        </main>

        <footer class="py-6 text-center text-xs text-slate-500">
            {{ __('installer.footer') }}
        </footer>
    </div>
</body>
</html>
