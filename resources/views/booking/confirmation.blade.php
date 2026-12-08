<x-booking.layout :tenant="$tenant" :title="__('booking.confirmation.title')">
    <div class="rounded-2xl bg-white p-8 text-center sm:p-10">
        <div class="relative mx-auto size-16">
            <span class="absolute inset-0 animate-ping rounded-full opacity-25" style="background: {{ $tenant->primary_color ?? '#4f46e5' }}" aria-hidden="true"></span>
            <span class="relative flex size-16 items-center justify-center rounded-full text-3xl text-white shadow-lg"
                  style="background: {{ $tenant->primary_color ?? '#4f46e5' }}; box-shadow: 0 12px 30px -10px color-mix(in oklab, {{ $tenant->primary_color ?? '#4f46e5' }} 60%, transparent)">✓</span>
        </div>

        <h1 class="mt-6 text-3xl font-bold tracking-tight text-slate-900">{{ __('booking.confirmation.title') }}</h1>
        <p class="mx-auto mt-2 max-w-md text-base leading-relaxed text-slate-500">
            {{ __('booking.confirmation.subtitle', ['business' => $tenant->name]) }}
        </p>

        <div class="mx-auto mt-8 max-w-sm rounded-2xl border border-slate-200 bg-gradient-to-b from-slate-50 to-white px-4 py-5">
            <p class="text-xs tracking-wide text-slate-500 uppercase">{{ __('booking.confirmation.reference') }}</p>
            <p class="mt-1.5 text-3xl font-bold tracking-[.2em] text-slate-900">{{ $appointment->booking_code }}</p>
        </div>

        <p class="mx-auto mt-5 max-w-sm text-sm text-slate-600">{{ __('booking.confirmation.status_pending') }}</p>

        <dl class="mx-auto mt-9 max-w-sm space-y-0 divide-y divide-slate-100 rounded-2xl border border-slate-200 bg-white text-left text-sm">
            <div class="flex justify-between gap-4 px-5 py-3.5">
                <dt class="text-slate-500">{{ __('booking.confirmation.service') }}</dt>
                <dd class="font-semibold text-slate-900">{{ $appointment->service?->name }}</dd>
            </div>
            <div class="flex justify-between gap-4 px-5 py-3.5">
                <dt class="text-slate-500">{{ __('booking.confirmation.when') }}</dt>
                <dd class="font-semibold text-slate-900">
                    {{ $appointment->start_at->setTimezone($timezone)->locale(app()->getLocale())->isoFormat('dddd, MMM D') }}
                    · {{ $appointment->start_at->setTimezone($timezone)->format('H:i') }}
                </dd>
            </div>
            <div class="flex justify-between gap-4 px-5 py-3.5">
                <dt class="text-slate-500">{{ __('booking.confirmation.staff') }}</dt>
                <dd class="font-semibold text-slate-900">{{ $appointment->staff?->name }}</dd>
            </div>
            <div class="flex justify-between gap-4 px-5 py-3.5">
                <dt class="text-slate-500">{{ __('booking.confirmation.customer') }}</dt>
                <dd class="text-right font-semibold text-slate-900">
                    {{ $appointment->customer?->name }}
                    <span class="block text-xs font-normal text-slate-500">{{ $appointment->customer?->phone }}</span>
                </dd>
            </div>
            <div class="flex justify-between gap-4 px-5 py-3.5">
                <dt class="text-slate-500">{{ __('booking.confirmation.price') }}</dt>
                <dd class="font-semibold text-slate-900">{{ money((float) $appointment->total_price) }}</dd>
            </div>
        </dl>

        <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
            <a href="{{ route('booking.ics', [$tenant, $appointment->booking_code]) }}"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:-translate-y-0.5 hover:border-slate-400 hover:shadow-lg">
                📅 {{ __('booking.confirmation.add_to_calendar') }}
            </a>
            <a href="{{ route('booking.home', $tenant) }}"
               class="inline-flex items-center gap-2 rounded-xl px-6 py-3 text-sm font-semibold text-white transition hover:opacity-90"
               style="background: {{ $tenant->primary_color ?? '#4f46e5' }}; box-shadow: 0 10px 24px -10px color-mix(in oklab, {{ $tenant->primary_color ?? '#4f46e5' }} 60%, transparent)">
                {{ __('booking.confirmation.back') }} →
            </a>
        </div>
    </div>
</x-booking.layout>
