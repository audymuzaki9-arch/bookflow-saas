<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('tenant.auth.register_title') }} | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-slate-100 antialiased">
    <div class="flex min-h-full items-center justify-center px-4 py-12">
        <div class="w-full max-w-md">
            <div class="mb-6 flex items-center justify-center gap-2">
                <span class="flex size-8 items-center justify-center rounded-lg bg-brand-600 text-sm font-bold text-white">B</span>
                <span class="text-base font-semibold tracking-tight text-slate-900">{{ config('app.name') }}</span>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
                <h1 class="text-xl font-semibold text-slate-900">{{ __('tenant.auth.register_heading') }}</h1>

                <form method="POST" action="{{ route('tenant.register.store') }}" class="mt-6 space-y-5">
                    @csrf
                    <div>
                        <label for="business_name" class="block text-sm font-medium text-slate-800">{{ __('tenant.auth.business_name') }}</label>
                        <input type="text" name="business_name" id="business_name" value="{{ old('business_name') }}" required autofocus
                               class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                        @error('business_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-800">{{ __('tenant.auth.name') }}</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                               class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-800">{{ __('tenant.auth.email') }}</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                               class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                        @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="password" class="block text-sm font-medium text-slate-800">{{ __('tenant.auth.password') }}</label>
                            <input type="password" name="password" id="password" required
                                   class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                            @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-slate-800">{{ __('tenant.auth.password_confirmation') }}</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" required
                                   class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                        </div>
                    </div>
                    <button type="submit"
                            class="inline-flex w-full items-center justify-center rounded-xl bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700 focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 focus:outline-none">
                        {{ __('tenant.auth.submit_register') }}
                    </button>
                </form>
            </div>

            <p class="mt-6 text-center text-sm text-slate-600">
                {{ __('tenant.auth.have_account') }}
                <a href="{{ route('tenant.login') }}" class="font-medium text-brand-600 hover:text-brand-700">{{ __('tenant.auth.sign_in_link') }}</a>
            </p>
        </div>
    </div>
</body>
</html>
