<x-booking.layout :tenant="$tenant" :title="$service->name">
    <div class="pb-28 sm:pb-0">
        <a href="{{ route('booking.home', $tenant) }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">
            ← {{ __('booking.slots.back') }}
        </a>

        {{-- Step indicator --}}
        <ol class="mt-4 flex items-center gap-1.5 text-[11px] font-semibold sm:gap-2 sm:text-xs">
            <li class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1.5 text-slate-500 sm:px-3">
                <span class="flex size-4 items-center justify-center rounded-full bg-slate-300 text-[9px] text-white">✓</span>
                {{ __('booking.slots.step_services') }}
            </li>
            <li class="text-slate-300" aria-hidden="true">→</li>
            <li class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1.5 text-white shadow-sm sm:px-3"
                style="background: {{ $tenant->primary_color ?? '#4f46e5' }}">
                <span class="flex size-4 items-center justify-center rounded-full bg-white/25 text-[9px]">2</span>
                {{ __('booking.slots.step_time') }}
            </li>
            <li class="text-slate-300" aria-hidden="true">→</li>
            <li class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-2.5 py-1.5 text-slate-400 sm:px-3">
                <span class="flex size-4 items-center justify-center rounded-full bg-slate-200 text-[9px] text-slate-600">3</span>
                {{ __('booking.slots.step_details') }}
            </li>
        </ol>

        <h1 class="mt-4 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $service->name }}</h1>
        <p class="mt-1 text-sm text-slate-500 sm:text-base">
            {{ __('booking.slots.duration_note', ['mins' => $service->duration_mins]) }}
            · {{ money((float) $service->price) }}
        </p>

        {{-- Step 1: day — snap-scrolling strip, edges bleed to the screen border --}}
        <h2 class="mt-7 text-sm font-semibold tracking-wide text-slate-500 uppercase">{{ __('booking.slots.choose_day') }}</h2>
        <div class="-mx-4 mt-3 flex snap-x snap-mandatory gap-2 overflow-x-auto px-4 pb-2 no-scrollbar sm:mx-0 sm:px-0">
            @foreach ($days as $day)
                <a href="{{ route('booking.slots', array_filter([
                    $tenant,
                    $service,
                    'date' => $day->toDateString(),
                    'staff' => $selectedStaff?->id,
                ])) }}"
                   class="shrink-0 snap-start rounded-xl border px-4 py-2.5 text-center text-sm font-medium transition
                       {{ $day->isSameDay($selectedDate)
                           ? 'border-transparent text-white shadow-lg'
                           : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300' }}"
                   @if ($day->isSameDay($selectedDate)) style="background: {{ $tenant->primary_color ?? '#4f46e5' }}; box-shadow: 0 8px 20px -8px color-mix(in oklab, {{ $tenant->primary_color ?? '#4f46e5' }} 60%, transparent)" @endif>
                    <span class="block text-xs text-current opacity-70">{{ $day->locale(app()->getLocale())->minDayName }}</span>
                    {{ $day->locale(app()->getLocale())->translatedFormat('M j') }}
                </a>
            @endforeach
        </div>

        {{-- Step 2: staff (only when several can deliver) --}}
        @if ($staffMembers->count() > 1)
            <h2 class="mt-6 text-sm font-semibold tracking-wide text-slate-500 uppercase sm:mt-8">{{ __('booking.slots.choose_staff') }}</h2>
            <div class="mt-3 flex flex-wrap gap-2">
                <a href="{{ route('booking.slots', [$tenant, $service, 'date' => $selectedDate->toDateString()]) }}"
                   class="rounded-xl border px-4 py-2.5 text-sm font-medium transition
                       {{ $selectedStaff === null
                           ? 'border-transparent text-white shadow-lg'
                           : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300' }}"
                   @if ($selectedStaff === null) style="background: {{ $tenant->primary_color ?? '#4f46e5' }}" @endif>
                    {{ __('booking.slots.any_staff') }}
                </a>
                @foreach ($staffMembers as $staffMember)
                    <a href="{{ route('booking.slots', [$tenant, $service, 'date' => $selectedDate->toDateString(), 'staff' => $staffMember->id]) }}"
                       class="rounded-xl border px-4 py-2.5 text-sm font-medium transition
                           {{ $selectedStaff?->id === $staffMember->id
                               ? 'border-transparent text-white shadow-lg'
                               : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300' }}"
                       @if ($selectedStaff?->id === $staffMember->id) style="background: {{ $tenant->primary_color ?? '#4f46e5' }}" @endif>
                        {{ $staffMember->name }}
                    </a>
                @endforeach
            </div>
        @endif

        {{-- Step 3: time + details --}}
        <h2 class="mt-6 text-sm font-semibold tracking-wide text-slate-500 uppercase sm:mt-8">
            {{ __('booking.slots.choose_time', ['date' => $selectedDate->locale(app()->getLocale())->isoFormat('dddd, MMM D')]) }}
        </h2>

        @if ($slots->isEmpty())
            <div class="mt-3 rounded-2xl border border-slate-200 bg-white px-4 py-10 text-center text-sm text-slate-500">
                {{ __('booking.slots.no_slots') }}
            </div>
        @else
            <form id="booking-form" method="POST" action="{{ route('booking.slots.store', [$tenant, $service]) }}" class="mt-3">
                @csrf

                <input type="hidden" name="date" value="{{ $selectedDate->toDateString() }}">
                @if ($selectedStaff !== null)
                    <input type="hidden" name="staff" value="{{ $selectedStaff->id }}">
                @endif

                <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                    @foreach ($slots as $slot)
                        <label class="slot-chip cursor-pointer" style="--slot-color: {{ $tenant->primary_color ?? '#4f46e5' }}">
                            <input type="radio" name="time" value="{{ $slot['start_at']->setTimezone($timezone)->format('H:i') }}"
                                   required
                                   class="peer sr-only">
                            <span class="block rounded-xl border border-slate-200 bg-white px-3 py-3.5 text-center text-base font-semibold text-slate-700 transition hover:border-slate-300 sm:py-2.5 sm:text-sm sm:font-medium">
                                {{ $slot['start_at']->setTimezone($timezone)->format('H:i') }}
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('time') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror

                {{-- Desktop summary of the chosen time --}}
                <div id="chosen-bar"
                     class="mt-6 hidden items-center justify-between gap-4 rounded-2xl px-5 py-4 text-white sm:flex"
                     style="background: {{ $tenant->primary_color ?? '#4f46e5' }}; box-shadow: 0 12px 28px -12px color-mix(in oklab, {{ $tenant->primary_color ?? '#4f46e5' }} 60%, transparent)">
                    <span class="text-xs font-semibold uppercase tracking-wider opacity-80">{{ __('booking.slots.selected_slot') }}</span>
                    <span id="chosen-time" class="text-2xl font-bold tabular-nums"></span>
                </div>

                <div id="details-card" class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
                    <h3 class="text-sm font-semibold tracking-wide text-slate-500 uppercase">{{ __('booking.details.heading') }}</h3>

                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="name" class="block text-sm font-medium text-slate-800">{{ __('booking.details.name') }}</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required autocomplete="name"
                                   class="mt-1 block w-full">
                            @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-slate-800">{{ __('booking.details.phone') }}</label>
                            <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" required inputmode="tel" autocomplete="tel"
                                   class="mt-1 block w-full">
                            @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="mt-4">
                        <label for="email" class="block text-sm font-medium text-slate-800">{{ __('booking.details.email') }}</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="email" inputmode="email"
                               class="mt-1 block w-full">
                        @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="mt-4">
                        <label for="notes" class="block text-sm font-medium text-slate-800">{{ __('booking.details.notes') }}</label>
                        <textarea name="notes" id="notes" rows="2"
                                  class="mt-1 block w-full">{{ old('notes') }}</textarea>
                        @error('notes') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    {{-- Submit inside the page flow on larger screens --}}
                    <div class="mt-6 hidden flex-wrap items-center gap-3 sm:flex">
                        <button type="submit"
                                class="inline-flex items-center gap-2 rounded-xl px-6 py-3 text-sm font-bold text-white transition hover:opacity-90"
                                style="background: {{ $tenant->primary_color ?? '#4f46e5' }}; box-shadow: 0 10px 24px -10px color-mix(in oklab, {{ $tenant->primary_color ?? '#4f46e5' }} 60%, transparent)">
                            {{ __('booking.details.submit') }} →
                        </button>
                        <p class="text-xs text-slate-500">{{ __('booking.details.consent') }}</p>
                    </div>
                </div>
            </form>
        @endif
    </div>

    {{-- Mobile sticky action bar: always-reachable next step, like a native app --}}
    @if (! $slots->isEmpty())
        <div id="mobile-bar" class="fixed inset-x-0 bottom-0 z-30 border-t border-slate-200 bg-white/90 px-4 py-3 backdrop-blur-xl sm:hidden">
            <div class="mx-auto flex max-w-3xl items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">{{ __('booking.slots.selected_slot') }}</p>
                    <p id="chosen-time-mobile" class="text-lg font-bold tabular-nums text-slate-900">—</p>
                </div>
                <button type="submit" form="booking-form" id="mobile-submit" disabled
                        class="shrink-0 rounded-xl px-6 py-3 text-sm font-bold text-white transition disabled:opacity-40"
                        style="background: {{ $tenant->primary_color ?? '#4f46e5' }}; box-shadow: 0 10px 24px -10px color-mix(in oklab, {{ $tenant->primary_color ?? '#4f46e5' }} 60%, transparent)">
                    {{ __('booking.slots.continue') }} →
                </button>
            </div>
        </div>
    @endif

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const bar = document.getElementById('chosen-bar');
                const label = document.getElementById('chosen-time');
                const mobileTime = document.getElementById('chosen-time-mobile');
                const mobileSubmit = document.getElementById('mobile-submit');

                document.querySelectorAll('input[name="time"]').forEach((radio) => {
                    radio.addEventListener('change', () => {
                        if (bar && label) {
                            label.textContent = radio.value;
                            // The desktop bar keeps `hidden` as its mobile default;
                            // only the sm:flex override is added.
                            bar.classList.add('sm:flex');
                        }
                        if (mobileTime) mobileTime.textContent = radio.value;
                        if (mobileSubmit) mobileSubmit.disabled = false;

                        // On phones, glide the customer down to their details once the time is chosen.
                        const details = document.getElementById('details-card');
                        if (details && window.innerWidth < 640) {
                            details.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        }
                    });
                });
            });
        </script>
    @endpush
</x-booking.layout>
