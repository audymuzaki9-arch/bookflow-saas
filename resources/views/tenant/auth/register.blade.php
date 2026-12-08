<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('tenant.auth.register_title') }} | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-slate-100 antialiased">
    <div class="flex min-h-full">
        {{-- Brand panel --}}
        <div class="relative hidden w-1/2 overflow-hidden bg-gradient-to-br from-brand-700 via-brand-800 to-slate-950 lg:flex lg:flex-col lg:justify-between">
            <div class="pointer-events-none absolute -left-24 top-24 size-96 rounded-full opacity-20 blur-3xl" style="background: white" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -right-24 bottom-10 size-80 rounded-full opacity-10 blur-3xl" style="background: white" aria-hidden="true"></div>

            <div class="relative flex items-center gap-3 px-12 pt-10">
                <span class="flex size-10 items-center justify-center rounded-xl bg-white/15 text-sm font-bold text-white ring-1 ring-white/20">B</span>
                <span class="text-lg font-semibold tracking-tight text-white">{{ config('app.name') }}</span>
            </div>

            <div class="relative px-12">
                <h2 class="max-w-md text-4xl font-bold leading-tight tracking-tight text-white">
                    {{ __('tenant.auth.register_heading') }}
                </h2>
                <ul class="mt-10 space-y-5">
                    @foreach ([
                        [__('home.feature_1_title'), __('home.feature_1_text')],
                        [__('home.feature_2_title'), __('home.feature_2_text')],
                        [__('home.feature_3_title'), __('home.feature_3_text')],
                    ] as [$title, $text])
                        <li class="flex gap-4">
                            <span class="mt-0.5 flex size-7 shrink-0 items-center justify-center rounded-full bg-white/15 text-xs font-bold text-white ring-1 ring-white/25">✓</span>
                            <span>
                                <span class="block text-sm font-semibold text-white">{{ $title }}</span>
                                <span class="mt-0.5 block text-sm leading-relaxed text-brand-100/80">{{ $text }}</span>
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <p class="relative px-12 pb-10 text-xs text-brand-100/60">{{ __('installer.footer') }}</p>
        </div>

        {{-- Form panel --}}
        <div class="flex w-full flex-col justify-center px-4 py-12 sm:px-8 lg:w-1/2">
            <div class="mx-auto w-full max-w-md">
                <div class="mb-8 flex items-center gap-2.5 lg:hidden">
                    <span class="flex size-9 items-center justify-center rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 text-sm font-bold text-white shadow-md shadow-brand-600/30">B</span>
                    <span class="text-lg font-semibold tracking-tight text-slate-900">{{ config('app.name') }}</span>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white p-8 sm:p-10">
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ __('tenant.auth.register_title') }}</h1>
                    <p class="mt-1 text-sm text-slate-500">{{ __('tenant.auth.register_heading') }}</p>

                    <form method="POST" action="{{ route('tenant.register.store') }}" class="mt-8 space-y-5">
                        @csrf
                        <div>
                            <label for="business_name" class="block text-sm font-medium text-slate-800">{{ __('tenant.auth.business_name') }}</label>
                            <input type="text" name="business_name" id="business_name" value="{{ old('business_name') }}" required autofocus
                                   class="mt-1 block w-full">
                            @error('business_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="name" class="block text-sm font-medium text-slate-800">{{ __('tenant.auth.name') }}</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                   class="mt-1 block w-full">
                            @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-800">{{ __('tenant.auth.email') }}</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                   class="mt-1 block w-full">
                            @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="password" class="block text-sm font-medium text-slate-800">{{ __('tenant.auth.password') }}</label>
                                <input type="password" name="password" id="password" required
                                       class="mt-1 block w-full">
                                @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="password_confirmation" class="block text-sm font-medium text-slate-800">{{ __('tenant.auth.password_confirmation') }}</label>
                                <input type="password" name="password_confirmation" id="password_confirmation" required
                                       class="mt-1 block w-full">
                            </div>
                        </div>
                        <button type="submit"
                                class="inline-flex w-full items-center justify-center rounded-xl bg-brand-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-brand-600/25 transition hover:bg-brand-700 hover:shadow-brand-600/35">
                            {{ __('tenant.auth.submit_register') }} →
                        </button>
                    </form>
                </div>

                <p class="mt-8 text-center text-sm text-slate-600">
                    {{ __('tenant.auth.have_account') }}
                    <a href="{{ route('tenant.login') }}" class="font-semibold text-brand-600 hover:text-brand-700">{{ __('tenant.auth.sign_in_link') }}</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
