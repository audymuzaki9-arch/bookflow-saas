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
        {{-- Decorative background: layered brand glows + faint grid, behind everything --}}
        <div class="pointer-events-none absolute inset-x-0 top-0 -z-10" aria-hidden="true">
            <div class="absolute left-1/2 top-[-220px] size-[720px] -translate-x-1/2 rounded-full opacity-50 blur-3xl"
                 style="background: radial-gradient(circle, color-mix(in oklab, var(--color-brand-500, #4f46e5) 55%, transparent), transparent 70%)"></div>
            <div class="absolute right-[-160px] top-[240px] size-[420px] rounded-full opacity-30 blur-3xl"
                 style="background: radial-gradient(circle, color-mix(in oklab, var(--color-brand-500, #4f46e5) 45%, transparent), transparent 70%)"></div>
            <div class="absolute inset-x-0 top-0 h-[900px] bg-gradient-to-b from-transparent via-white/60 to-white"></div>
        </div>

        {{-- Glass sticky header --}}
        <header class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/80 backdrop-blur-xl">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3.5 sm:px-6">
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

        <main class="relative mx-auto w-full max-w-6xl flex-1 px-4 sm:px-6">
            {{-- Hero --}}
            <section class="flex flex-col items-center py-20 text-center sm:py-28">
                @if ($installed)
                    <span class="inline-flex items-center gap-2 rounded-full border border-brand-200 bg-brand-50 px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-brand-700 shadow-sm">
                        <span class="size-1.5 rounded-full bg-brand-500"></span>
                        {{ __('booking.brand.powered') }}
                    </span>
                @endif

                <h1 class="mt-6 max-w-3xl text-4xl font-bold leading-[1.08] tracking-tight text-slate-900 sm:text-6xl">
                    {{ __('home.hero_line_1') }}
                    <span class="bg-gradient-to-r from-brand-600 via-brand-500 to-brand-600 bg-clip-text text-transparent">{{ __('home.hero_line_2') }}</span>
                </h1>

                @if ($installed)
                    <p class="mt-6 max-w-2xl text-lg leading-relaxed text-slate-600">
                        {{ __('home.installed_intro') }}
                    </p>

                    <div class="mt-12 grid w-full gap-5 md:grid-cols-2">
                        <a href="{{ route('tenant.login') }}"
                           class="group relative overflow-hidden rounded-3xl border border-slate-200 bg-white p-8 text-left transition duration-300 hover:-translate-y-1.5 hover:border-brand-300 hover:shadow-2xl hover:shadow-brand-600/15">
                            <span class="flex size-12 items-center justify-center rounded-2xl bg-brand-50 text-2xl transition duration-300 group-hover:scale-110">🏢</span>
                            <p class="mt-5 text-lg font-semibold text-slate-900">{{ __('home.tenant_panel') }}</p>
                            <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ __('home.tenant_panel_hint') }}</p>
                            <span class="mt-4 inline-block text-lg font-semibold text-brand-600 transition duration-300 group-hover:translate-x-1.5" aria-hidden="true">→</span>
                        </a>
                        <a href="{{ route('admin.login') }}"
                           class="group relative overflow-hidden rounded-3xl border border-slate-900 bg-gradient-to-br from-slate-900 to-slate-950 p-8 text-left text-white transition duration-300 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-slate-900/25">
                            <span class="flex size-12 items-center justify-center rounded-2xl bg-white/10 text-2xl transition duration-300 group-hover:scale-110">🛡️</span>
                            <p class="mt-5 text-lg font-semibold text-white">{{ __('home.admin_panel') }}</p>
                            <p class="mt-2 text-sm leading-relaxed text-slate-300">{{ __('home.admin_panel_hint') }}</p>
                            <span class="mt-4 inline-block text-lg font-semibold text-brand-300 transition duration-300 group-hover:translate-x-1.5" aria-hidden="true">→</span>
                        </a>
                    </div>
                @else
                    <p class="mt-6 max-w-2xl text-lg leading-relaxed text-slate-600">
                        {{ __('home.installer_intro') }}
                        <a href="/install" class="font-semibold text-brand-600 underline decoration-brand-300 decoration-2 underline-offset-4 hover:text-brand-700">{{ __('home.web_installer') }}</a>
                    </p>
                @endif
            </section>

            @if ($installed)
                {{-- Features --}}
                <section class="border-t border-slate-200/80 py-20 sm:py-24">
                    <div class="mx-auto max-w-2xl text-center">
                        <h2 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">{{ __('home.features_title') }}</h2>
                        <p class="mt-3 text-lg text-slate-600">{{ __('home.features_subtitle') }}</p>
                    </div>

                    <div class="mt-14 grid gap-5 md:grid-cols-3">
                        @foreach ([
                            '⏱️' => [__('home.feature_1_title'), __('home.feature_1_text')],
                            '🎨' => [__('home.feature_2_title'), __('home.feature_2_text')],
                            '📈' => [__('home.feature_3_title'), __('home.feature_3_text')],
                        ] as $icon => [$title, $text])
                            <div class="rounded-3xl border border-slate-200 bg-white p-7 transition duration-300 hover:-translate-y-1.5 hover:border-brand-200 hover:shadow-2xl hover:shadow-brand-600/10">
                                <span class="flex size-11 items-center justify-center rounded-2xl bg-brand-50 text-xl">{{ $icon }}</span>
                                <p class="mt-4 text-base font-semibold text-slate-900">{{ $title }}</p>
                                <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ $text }}</p>
                            </div>
                        @endforeach
                    </div>
                </section>

                {{-- CTA band --}}
                <section class="pb-24">
                    <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-brand-600 to-brand-800 px-8 py-14 text-center text-white shadow-2xl shadow-brand-600/30 sm:px-16">
                        <div class="pointer-events-none absolute -left-20 -top-24 size-72 rounded-full opacity-30 blur-3xl" style="background: white" aria-hidden="true"></div>
                        <div class="pointer-events-none absolute -bottom-28 -right-16 size-80 rounded-full opacity-20 blur-3xl" style="background: white" aria-hidden="true"></div>
                        <h2 class="relative text-3xl font-bold tracking-tight sm:text-4xl">{{ __('home.cta_title') }}</h2>
                        <p class="relative mx-auto mt-3 max-w-xl text-brand-100">{{ __('home.cta_text') }}</p>
                        <a href="{{ route('tenant.register') }}"
                           class="relative mt-8 inline-flex items-center gap-2 rounded-xl bg-white px-7 py-3.5 text-sm font-bold text-brand-700 shadow-xl shadow-brand-900/20 transition hover:-translate-y-0.5 hover:shadow-2xl">
                            {{ __('home.cta_button') }} →
                        </a>
                    </div>
                </section>
            @endif
        </main>

        <footer class="relative border-t border-slate-200/80 py-8 text-center text-xs text-slate-500">
            {{ __('installer.footer') }}
        </footer>
    </div>
</body>
</html>
