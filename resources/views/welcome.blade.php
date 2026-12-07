<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-white antialiased">
    <div class="relative flex min-h-screen flex-col overflow-hidden">
        {{-- Decorative background: soft brand glow, kept behind everything --}}
        <div class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-[420px]" aria-hidden="true">
            <div class="absolute left-1/2 top-[-180px] size-[560px] -translate-x-1/2 rounded-full opacity-40 blur-3xl"
                 style="background: radial-gradient(circle, color-mix(in oklab, var(--color-brand-500, #4f46e5) 55%, transparent), transparent 70%)"></div>
            <div class="absolute inset-x-0 top-0 h-full bg-gradient-to-b from-transparent to-white"></div>
        </div>

        <header class="relative">
            <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-5 sm:px-6">
                <span class="flex items-center gap-2.5">
                    <span class="flex size-9 items-center justify-center rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 text-sm font-bold text-white shadow-md shadow-brand-600/30">B</span>
                    <span class="text-lg font-semibold tracking-tight text-slate-900">{{ config('app.name') }}</span>
                </span>
                @if ($installed)
                    <a href="{{ route('tenant.login') }}" class="rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
                        {{ __('home.sign_in') }}
                    </a>
                @else
                    <a href="/install" class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">
                        {{ __('home.run_installer') }}
                    </a>
                @endif
            </div>
        </header>

        <main class="relative mx-auto flex w-full max-w-5xl flex-1 flex-col items-center justify-center px-4 py-14 text-center sm:px-6">
            @if ($installed)
                <span class="inline-flex items-center gap-2 rounded-full border border-brand-200 bg-brand-50 px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-brand-700">
                    <span class="size-1.5 rounded-full bg-brand-500"></span>
                    {{ __('booking.brand.powered') }}
                </span>
            @endif

            <h1 class="mt-5 max-w-3xl text-4xl font-bold leading-tight tracking-tight text-slate-900 sm:text-6xl">
                {{ __('home.hero_line_1') }}
                <span class="bg-gradient-to-r from-brand-600 to-brand-500 bg-clip-text text-transparent">{{ __('home.hero_line_2') }}</span>
            </h1>

            @if ($installed)
                <p class="mt-6 max-w-2xl text-lg leading-relaxed text-slate-600">
                    {{ __('home.installed_intro') }}
                </p>

                <div class="mt-12 grid w-full gap-5 sm:grid-cols-2">
                    <a href="{{ route('tenant.login') }}"
                       class="group relative overflow-hidden rounded-3xl border border-slate-200 bg-white p-8 text-left shadow-sm transition duration-200 hover:-translate-y-1 hover:border-brand-300 hover:shadow-xl hover:shadow-brand-600/10">
                        <span class="flex size-12 items-center justify-center rounded-2xl bg-brand-50 text-2xl transition group-hover:scale-110">🏢</span>
                        <p class="mt-5 text-lg font-semibold text-slate-900">{{ __('home.tenant_panel') }}</p>
                        <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ __('home.tenant_panel_hint') }}</p>
                        <span class="mt-4 inline-block text-lg font-semibold text-brand-600 transition group-hover:translate-x-1" aria-hidden="true">→</span>
                    </a>
                    <a href="{{ route('admin.login') }}"
                       class="group relative overflow-hidden rounded-3xl border border-slate-900 bg-slate-900 p-8 text-left text-white shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-900/20">
                        <span class="flex size-12 items-center justify-center rounded-2xl bg-white/10 text-2xl transition group-hover:scale-110">🛡️</span>
                        <p class="mt-5 text-lg font-semibold text-white">{{ __('home.admin_panel') }}</p>
                        <p class="mt-2 text-sm leading-relaxed text-slate-300">{{ __('home.admin_panel_hint') }}</p>
                        <span class="mt-4 inline-block text-lg font-semibold text-brand-300 transition group-hover:translate-x-1" aria-hidden="true">→</span>
                    </a>
                </div>
            @else
                <p class="mt-6 max-w-2xl text-lg leading-relaxed text-slate-600">
                    {{ __('home.installer_intro') }}
                    <a href="/install" class="font-semibold text-brand-600 underline decoration-brand-300 decoration-2 underline-offset-4 hover:text-brand-700">{{ __('home.web_installer') }}</a>
                </p>
            @endif
        </main>

        <footer class="relative py-8 text-center text-xs text-slate-500">
            {{ __('installer.footer') }}
        </footer>
    </div>
</body>
</html>
