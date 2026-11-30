@props(['step' => 1, 'title' => ''])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — {{ __('installer.title') }} | {{ __('installer.brand') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-slate-100 antialiased">
    <div class="flex min-h-screen flex-col">
        <header class="border-b border-slate-200 bg-white">
            <div class="mx-auto flex max-w-3xl items-center justify-between px-4 py-4 sm:px-6">
                <a href="{{ route('installer.requirements') }}" class="flex items-center gap-2">
                    <span class="flex size-8 items-center justify-center rounded-lg bg-brand-600 text-sm font-bold text-white">B</span>
                    <span class="text-lg font-semibold tracking-tight text-slate-900">{{ __('installer.brand') }}</span>
                </a>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">
                    {{ __('installer.title') }}
                </span>
            </div>
        </header>

        <main class="mx-auto w-full max-w-3xl flex-1 px-4 py-8 sm:px-6">
            <ol class="mb-6 flex items-center gap-2" aria-label="Installation progress">
                @foreach (['requirements', 'environment', 'account', 'complete'] as $index => $key)
                    <li class="flex flex-1 items-center gap-2">
                        <span class="flex size-7 shrink-0 items-center justify-center rounded-full text-xs font-semibold
                            {{ $step > $index ? 'bg-brand-600 text-white' : ($step == $index ? 'bg-brand-100 text-brand-700 ring-2 ring-brand-500' : 'bg-slate-200 text-slate-500') }}">
                            {{ $step > $index ? '✓' : $index + 1 }}
                        </span>
                        <span class="hidden text-xs font-medium text-slate-600 sm:block">{{ __('installer.steps.'.$key) }}</span>
                        @if (! $loop->last)
                            <span class="mx-1 h-px flex-1 bg-slate-300"></span>
                        @endif
                    </li>
                @endforeach
            </ol>

            <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-5">
                    <h1 class="text-xl font-semibold text-slate-900">{{ $title }}</h1>
                </div>
                <div class="px-6 py-6">
                    {{ $slot }}
                </div>
            </div>
        </main>

        <footer class="py-6 text-center text-xs text-slate-500">
            {{ __('installer.footer') }}
        </footer>
    </div>
</body>
</html>
