<x-booking.layout :tenant="$tenant" :title="__('booking.services.title')">
    <h1 class="text-2xl font-semibold text-slate-900">{{ __('booking.services.title') }}</h1>
    <p class="mt-1 text-sm text-slate-500">{{ __('booking.services.subtitle') }}</p>

    @forelse ($groups as $group)
        @if ($group['name'] !== null)
            <h2 class="mt-8 text-sm font-semibold tracking-wide text-slate-500 uppercase">{{ $group['name'] }}</h2>
        @endif

        <div class="mt-3 grid gap-3">
            @foreach ($group['services'] as $service)
                <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="min-w-0">
                        <p class="font-medium text-slate-900">{{ $service->name }}</p>
                        @if ($service->description)
                            <p class="mt-0.5 text-sm text-slate-500">{{ $service->description }}</p>
                        @endif
                        <p class="mt-1 text-xs text-slate-500">
                            {{ __('booking.services.duration_value', ['mins' => $service->duration_mins]) }}
                            · {{ money((float) $service->price) }}
                        </p>
                    </div>
                    <a href="{{ route('booking.slots', [$tenant, $service]) }}"
                       class="inline-flex items-center rounded-xl px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:opacity-90"
                       style="background: {{ $tenant->primary_color ?? '#4f46e5' }}">
                        {{ __('booking.services.book') }}
                    </a>
                </div>
            @endforeach
        </div>
    @empty
        <div class="mt-8 rounded-2xl border border-slate-200 bg-white px-4 py-10 text-center text-sm text-slate-500 shadow-sm">
            {{ __('booking.services.empty') }}
        </div>
    @endforelse
</x-booking.layout>
