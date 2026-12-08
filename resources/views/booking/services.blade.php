<x-booking.layout :tenant="$tenant" :title="__('booking.services.title')">
    <h1 class="text-3xl font-bold tracking-tight text-slate-900">{{ __('booking.services.title') }}</h1>
    <p class="mt-1 text-base text-slate-500">{{ __('booking.services.subtitle') }}</p>

    @forelse ($groups as $group)
        @if ($group['name'] !== null)
            <h2 class="mt-10 text-sm font-semibold tracking-wide text-slate-500 uppercase">{{ $group['name'] }}</h2>
        @endif

            <div class="mt-4 grid gap-4">
                @foreach ($group['services'] as $service)
                    <a href="{{ route('booking.slots', [$tenant, $service]) }}"
                       class="group flex flex-col items-stretch gap-4 rounded-2xl border border-slate-200 bg-white p-5 transition duration-300 hover:-translate-y-1 hover:border-transparent hover:shadow-2xl sm:flex-row sm:items-center sm:justify-between sm:p-6"
                       style="--service-color: {{ $tenant->primary_color ?? '#4f46e5' }}">
                        <div class="min-w-0">
                            <p class="text-base font-semibold text-slate-900">{{ $service->name }}</p>
                            @if ($service->description)
                                <p class="mt-1 text-sm text-slate-500">{{ $service->description }}</p>
                            @endif
                            <p class="mt-2 flex flex-wrap items-center gap-2 text-xs">
                                <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-1 font-medium text-slate-600">
                                    ⏱ {{ __('booking.services.duration_value', ['mins' => $service->duration_mins]) }}
                                </span>
                                <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 font-semibold"
                                      style="background: color-mix(in oklab, var(--service-color) 12%, transparent); color: var(--service-color)">
                                    {{ money((float) $service->price) }}
                                </span>
                            </p>
                        </div>
                        <span class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl px-5 py-3.5 text-sm font-semibold text-white shadow-lg transition group-hover:shadow-xl sm:py-3"
                              style="background: var(--service-color); box-shadow: 0 8px 20px -8px color-mix(in oklab, var(--service-color) 55%, transparent)">
                            {{ __('booking.services.book') }}
                            <span class="transition duration-300 group-hover:translate-x-1" aria-hidden="true">→</span>
                        </span>
                    </a>
                @endforeach
            </div>
    @empty
        <div class="mt-8 rounded-2xl border border-slate-200 bg-white px-4 py-10 text-center text-sm text-slate-500">
            {{ __('booking.services.empty') }}
        </div>
    @endforelse
</x-booking.layout>
