<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('admin.auth.title') }} | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-slate-100 antialiased">
    <div class="flex min-h-full">
        {{-- Brand panel --}}
        <div class="relative hidden w-1/2 overflow-hidden bg-gradient-to-br from-slate-900 via-slate-950 to-brand-900 lg:flex lg:flex-col lg:justify-between">
            <div class="pointer-events-none absolute -left-24 top-24 size-96 rounded-full opacity-10 blur-3xl" style="background: var(--color-brand-500, #4f46e5)" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -right-24 bottom-10 size-80 rounded-full opacity-15 blur-3xl" style="background: white" aria-hidden="true"></div>

            <div class="relative flex items-center gap-3 px-12 pt-10">
                <span class="flex size-10 items-center justify-center rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 text-sm font-bold text-white shadow-lg shadow-brand-600/40">B</span>
                <span class="text-lg font-semibold tracking-tight text-white">{{ config('app.name') }}</span>
            </div>

            <div class="relative px-12">
                <h2 class="max-w-md text-4xl font-bold leading-tight tracking-tight text-white">
                    {{ __('home.admin_panel') }}
                </h2>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-slate-400">{{ __('home.admin_panel_hint') }}</p>
                <ul class="mt-10 space-y-5">
                    @foreach ([
                        __('admin.dashboard.mrr'),
                        __('admin.dashboard.total_tenants'),
                        __('admin.dashboard.pending_verifications'),
                    ] as $label)
                        <li class="flex items-center gap-4">
                            <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-white/10 text-xs font-bold text-white ring-1 ring-white/15">✓</span>
                            <span class="text-sm font-medium text-slate-300">{{ $label }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <p class="relative px-12 pb-10 text-xs text-slate-500">{{ __('installer.footer') }}</p>
        </div>

        {{-- Form panel --}}
        <div class="flex w-full flex-col justify-center px-4 py-12 sm:px-8 lg:w-1/2">
            <div class="mx-auto w-full max-w-md">
                <div class="mb-8 flex items-center gap-2.5 lg:hidden">
                    <span class="flex size-9 items-center justify-center rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 text-sm font-bold text-white shadow-md shadow-brand-600/30">B</span>
                    <span class="text-lg font-semibold tracking-tight text-slate-900">{{ config('app.name') }}</span>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white p-8 sm:p-10">
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ __('admin.auth.heading') }}</h1>

                    <form method="POST" action="{{ route('admin.login.store') }}" class="mt-8 space-y-5">
                        @csrf
                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-800">{{ __('admin.auth.email') }}</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                                   class="mt-1 block w-full">
                            @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="password" class="block text-sm font-medium text-slate-800">{{ __('admin.auth.password') }}</label>
                            <input type="password" name="password" id="password" required
                                   class="mt-1 block w-full">
                            @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <label class="flex items-center gap-2.5 text-sm text-slate-600">
                            <input type="checkbox" name="remember" class="size-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                            {{ __('admin.auth.remember') }}
                        </label>
                        <button type="submit"
                                class="inline-flex w-full items-center justify-center rounded-xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-slate-900/25 transition hover:bg-slate-800 hover:shadow-slate-900/35">
                            {{ __('admin.auth.submit') }} →
                        </button>
                        <p class="text-center text-sm text-slate-600">
                            <a href="{{ route('admin.password.request') }}" class="font-medium text-brand-600 hover:text-brand-700">{{ __('admin.auth.forgot_title') }}?</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
