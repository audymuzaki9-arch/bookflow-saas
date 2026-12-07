@props(['title' => ''])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('scripts')
</head>
<body class="min-h-full bg-slate-100 antialiased">
    <div class="flex min-h-screen">
        <aside class="fixed inset-y-0 left-0 z-20 flex w-64 flex-col bg-gradient-to-b from-slate-900 via-slate-900 to-slate-950 max-lg:hidden">
            <div class="flex items-center gap-2.5 border-b border-white/10 px-6 py-5">
                <span class="flex size-9 items-center justify-center rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 text-sm font-bold text-white shadow-lg shadow-brand-600/30">B</span>
                <span class="text-base font-semibold tracking-tight text-white">{{ config('app.name') }}</span>
            </div>
            <nav class="flex-1 space-y-1 px-3 py-4">
                @foreach ([
                    'dashboard' => [__('admin.nav.dashboard'), 'admin.dashboard'],
                    'plans' => [__('admin.nav.plans'), 'admin.plans.index'],
                    'subscriptions' => [__('admin.nav.subscriptions'), 'admin.subscriptions.index'],
                    'gateways' => [__('admin.nav.gateways'), 'admin.gateways.edit'],
                    'tenants' => [__('admin.nav.tenants'), 'admin.tenants.index'],
                ] as $section => [$label, $route])
                    <a href="{{ route($route) }}"
                       class="block rounded-xl px-3 py-2.5 text-sm font-medium transition
                           {{ request()->routeIs($route) || ($section === 'dashboard' && request()->routeIs('admin.dashboard'))
                               ? 'bg-brand-600 text-white shadow-lg shadow-brand-600/30'
                               : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
            <div class="border-t border-white/10 px-3 py-4">
                <div class="mb-2 flex items-center gap-3 rounded-xl bg-white/5 px-3 py-2.5">
                    <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-brand-600/40 text-xs font-bold text-white">
                        {{ Str::upper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <span class="min-w-0">
                        <span class="block truncate text-xs font-semibold text-white">{{ auth()->user()->name }}</span>
                        <span class="block truncate text-[11px] text-slate-400">{{ auth()->user()->email }}</span>
                    </span>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="w-full rounded-xl px-3 py-2 text-left text-sm font-medium text-slate-300 transition hover:bg-white/10 hover:text-white">
                        {{ __('admin.nav.logout') }}
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-h-screen flex-1 flex-col lg:pl-64">
            <header class="border-b border-slate-200 bg-white lg:hidden">
                <div class="flex items-center justify-between px-4 py-3">
                    <span class="text-base font-semibold text-slate-900">{{ config('app.name') }} — {{ __('admin.nav.dashboard') }}</span>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700">{{ __('admin.nav.logout') }}</button>
                    </form>
                </div>
            </header>

            <main class="flex-1 px-4 py-8 sm:px-8">
                @if (session('success'))
                    <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
