<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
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
                @if ($installed)
                    <a href="{{ route('tenant.login') }}" class="rounded-xl bg-brand-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-700">
                        {{ __('home.sign_in') }}
                    </a>
                @else
                    <a href="/install" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                        {{ __('home.run_installer') }}
                    </a>
                @endif
            </div>
        </header>

        <main class="mx-auto flex max-w-5xl flex-1 flex-col items-center justify-center px-4 py-16 text-center sm:px-6">
            <h1 class="text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl">
                {{ __('home.hero_line_1') }}
                <span class="text-brand-600">{{ __('home.hero_line_2') }}</span>
            </h1>

            @if ($installed)
                <p class="mt-6 max-w-2xl text-lg text-slate-600">
                    {{ __('home.installed_intro') }}
                </p>

                <div class="mt-10 grid w-full gap-4 sm:grid-cols-2">
                    <a href="{{ route('tenant.login') }}"
                       class="rounded-2xl border border-slate-200 bg-white p-6 text-left shadow-sm transition hover:border-brand-300 hover:shadow">
                        <span class="text-2xl">🏢</span>
                        <p class="mt-2 text-base font-semibold text-slate-900">{{ __('home.tenant_panel') }}</p>
                        <p class="mt-1 text-sm text-slate-500">{{ __('home.tenant_panel_hint') }}</p>
                    </a>
                    <a href="{{ route('admin.login') }}"
                       class="rounded-2xl border border-slate-200 bg-white p-6 text-left shadow-sm transition hover:border-brand-300 hover:shadow">
                        <span class="text-2xl">🛡️</span>
                        <p class="mt-2 text-base font-semibold text-slate-900">{{ __('home.admin_panel') }}</p>
                        <p class="mt-1 text-sm text-slate-500">{{ __('home.admin_panel_hint') }}</p>
                    </a>
                </div>
            @else
                <p class="mt-6 max-w-2xl text-lg text-slate-600">
                    {{ __('home.installer_intro') }}
                    <a href="/install" class="font-semibold text-brand-600 hover:text-brand-700">{{ __('home.web_installer') }}</a>
                </p>
            @endif
        </main>

        <footer class="py-6 text-center text-xs text-slate-500">
            {{ __('installer.footer') }}
        </footer>
    </div>
</body>
</html>
