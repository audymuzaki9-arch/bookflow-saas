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
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-3xl items-center gap-3 px-4 py-4">
            <span class="flex size-9 items-center justify-center rounded-xl text-sm font-bold text-white"
                  style="background: {{ $tenant->primary_color ?? '#4f46e5' }}">
                {{ Str::upper(mb_substr($tenant->name, 0, 1)) }}
            </span>
            <div>
                <p class="text-base font-semibold tracking-tight text-slate-900">{{ $tenant->name }}</p>
                <p class="text-xs text-slate-500">{{ __('booking.brand.tagline') }}</p>
            </div>
        </div>
    </header>

    <main class="mx-auto w-full max-w-3xl px-4 py-8">
        @if (session('error'))
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                {{ session('error') }}
            </div>
        @endif

        {{ $slot }}
    </main>

    <footer class="pb-8 text-center text-xs text-slate-400">
        {{ __('booking.brand.powered') }}
    </footer>
</body>
</html>
