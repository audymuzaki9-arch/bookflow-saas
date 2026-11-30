<x-tenant.layout :title="__('tenant.calendar.title')">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">{{ __('tenant.calendar.title') }}</h1>
            <p class="mt-1 text-sm text-slate-500">{{ __('tenant.calendar.subtitle') }}</p>
        </div>
        <div class="flex flex-wrap gap-3 text-xs text-slate-600">
            @foreach (config('bookflow.status_colors') as $status => $colors)
                <span class="inline-flex items-center gap-1.5">
                    <span class="size-2.5 rounded-full" style="background: {{ $colors['backgroundColor'] }}"></span>
                    {{ Str::of($status)->replace('_', ' ')->ucfirst() }}
                </span>
            @endforeach
        </div>
    </div>

    <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div id="calendar" data-events-url="{{ route('tenant.calendar.events') }}"></div>
    </div>

    @push('scripts')
        @vite(['resources/js/calendar.js'])
    @endpush
</x-tenant.layout>
