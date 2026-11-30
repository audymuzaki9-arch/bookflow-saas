@props(['title' => ''])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} | {{ auth()->user()?->currentTenant()?->name ?? config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('scripts')
</head>
<body class="min-h-full bg-slate-100 antialiased">
    <div class="flex min-h-screen">
        <aside class="fixed inset-y-0 left-0 z-20 flex w-64 flex-col bg-slate-900 max-lg:hidden">
            <div class="flex items-center gap-2 border-b border-slate-800 px-6 py-5">
                <span class="flex size-8 items-center justify-center rounded-lg bg-brand-600 text-sm font-bold text-white">
                    {{ Str::upper(mb_substr(auth()->user()?->currentTenant()?->name ?? 'B', 0, 1)) }}
                </span>
                <span class="truncate text-base font-semibold tracking-tight text-white">
                    {{ auth()->user()?->currentTenant()?->name ?? config('app.name') }}
                </span>
            </div>
            <nav class="flex-1 space-y-1 px-3 py-4">
                @php($tenant = auth()->user()?->currentTenant())
                @foreach ([
                    'dashboard' => [__('tenant.nav.dashboard'), 'tenant.dashboard'],
                    'calendar' => [__('tenant.nav.calendar'), 'tenant.calendar'],
                    'services' => [__('tenant.nav.services'), 'tenant.services.index'],
                    'categories' => [__('tenant.nav.categories'), 'tenant.categories.index'],
                    'staff' => [__('tenant.nav.staff'), 'tenant.staff.index'],
                    'schedule' => [__('tenant.nav.schedule'), 'tenant.working-hours.edit'],
                    'holidays' => [__('tenant.nav.holidays'), 'tenant.holidays.index'],
                    'plan' => [__('tenant.nav.plan'), 'tenant.plan.show'],
                ] as $section => [$label, $route])
                    <a href="{{ route($route) }}"
                       class="block rounded-xl px-3 py-2 text-sm font-medium transition
                           {{ request()->routeIs($route) || ($section === 'dashboard' && request()->routeIs('tenant.dashboard'))
                               ? 'bg-brand-600 text-white'
                               : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
            <div class="space-y-1 border-t border-slate-800 px-3 py-4">
                @if (($tenant = auth()->user()?->currentTenant()) !== null)
                    <a href="{{ $tenant->bookingUrl }}" target="_blank"
                       class="block rounded-xl px-3 py-2 text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white">
                        {{ __('tenant.nav.booking_page') }} ↗
                    </a>
                @endif
                <form method="POST" action="{{ route('tenant.logout') }}">
                    @csrf
                    <button type="submit" class="w-full rounded-xl px-3 py-2 text-left text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white">
                        {{ __('tenant.nav.logout') }}
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-h-screen flex-1 flex-col lg:pl-64">
            <header class="border-b border-slate-200 bg-white lg:hidden">
                <div class="flex items-center justify-between px-4 py-3">
                    <span class="truncate text-base font-semibold text-slate-900">{{ auth()->user()?->currentTenant()?->name ?? config('app.name') }}</span>
                    <form method="POST" action="{{ route('tenant.logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700">{{ __('tenant.nav.logout') }}</button>
                    </form>
                </div>
            </header>

            <main class="flex-1 px-4 py-8 sm:px-8">
                @if (session('success'))
                    <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        {{ session('error') }}
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
