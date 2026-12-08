@props(['tenant', 'title' => ''])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} | {{ $tenant->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('scripts')
</head>
<body class="min-h-full bg-slate-50 antialiased">
    <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/85 backdrop-blur-xl">
        <div class="pointer-events-none absolute inset-0 -z-10 opacity-60" aria-hidden="true"
             style="background: radial-gradient(600px 140px at 15% -60%, color-mix(in oklab, {{ $tenant->primary_color ?? '#4f46e5' }} 22%, transparent), transparent)"></div>
        <div class="mx-auto flex max-w-3xl items-center gap-3 px-4 py-4">
            <span class="flex size-10 items-center justify-center rounded-xl text-sm font-bold text-white shadow-md"
                  style="background: linear-gradient(135deg, {{ $tenant->primary_color ?? '#4f46e5' }}, color-mix(in oklab, {{ $tenant->primary_color ?? '#4f46e5' }} 70%, black))">
                {{ Str::upper(mb_substr($tenant->name, 0, 1)) }}
            </span>
            <div>
                <p class="text-base font-semibold tracking-tight text-slate-900">{{ $tenant->name }}</p>
                <p class="text-xs text-slate-500">{{ __('booking.brand.tagline') }}</p>
            </div>
        </div>
    </header>

    <main class="mx-auto w-full max-w-3xl px-4 py-6 sm:py-8">
        @if (session('error'))
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                {{ session('error') }}
            </div>
        @endif

        {{ $slot }}
    </main>

    <footer class="pb-8 text-center text-xs text-slate-400">
        <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-4 py-1.5 shadow-sm ring-1 ring-slate-200">
            <span class="size-1.5 rounded-full" style="background: {{ $tenant->primary_color ?? '#4f46e5' }}"></span>
            {{ __('booking.brand.powered') }}
        </span>
    </footer>
</body>
</html>
