<x-booking.layout :tenant="$tenant" :title="__('booking.confirmation.title')">
    <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm">
        <span class="mx-auto flex size-12 items-center justify-center rounded-full text-2xl text-white"
              style="background: {{ $tenant->primary_color ?? '#4f46e5' }}">✓</span>

        <h1 class="mt-4 text-2xl font-semibold text-slate-900">{{ __('booking.confirmation.title') }}</h1>
        <p class="mt-1 text-sm text-slate-500">
            {{ __('booking.confirmation.subtitle', ['business' => $tenant->name]) }}
        </p>

        <div class="mx-auto mt-6 max-w-sm rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
            <p class="text-xs tracking-wide text-slate-500 uppercase">{{ __('booking.confirmation.reference') }}</p>
            <p class="mt-1 text-xl font-bold tracking-widest text-slate-900">{{ $appointment->booking_code }}</p>
        </div>

        <p class="mt-4 text-sm text-slate-600">{{ __('booking.confirmation.status_pending') }}</p>

        <dl class="mx-auto mt-8 max-w-sm space-y-3 text-left text-sm">
            <div class="flex justify-between gap-4">
                <dt class="text-slate-500">{{ __('booking.confirmation.service') }}</dt>
                <dd class="font-medium text-slate-900">{{ $appointment->service?->name }}</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-slate-500">{{ __('booking.confirmation.when') }}</dt>
                <dd class="font-medium text-slate-900">
                    {{ $appointment->start_at->setTimezone($timezone)->locale(app()->getLocale())->isoFormat('dddd, MMM D') }}
                    · {{ $appointment->start_at->setTimezone($timezone)->format('H:i') }}
                </dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-slate-500">{{ __('booking.confirmation.staff') }}</dt>
                <dd class="font-medium text-slate-900">{{ $appointment->staff?->name }}</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-slate-500">{{ __('booking.confirmation.customer') }}</dt>
                <dd class="font-medium text-slate-900">
                    {{ $appointment->customer?->name }}
                    <span class="block text-xs font-normal text-slate-500">{{ $appointment->customer?->phone }}</span>
                </dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-slate-500">{{ __('booking.confirmation.price') }}</dt>
                <dd class="font-medium text-slate-900">{{ money((float) $appointment->total_price) }}</dd>
            </div>
        </dl>

        <a href="{{ route('booking.ics', [$tenant, $appointment->booking_code]) }}"
           class="mt-8 inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-400">
            📅 {{ __('booking.confirmation.add_to_calendar') }}
        </a>
    </div>
</x-booking.layout>
