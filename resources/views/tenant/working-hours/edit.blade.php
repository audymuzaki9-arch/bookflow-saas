<x-tenant.layout :title="__('tenant.schedule.title')">
    <h1 class="text-2xl font-semibold text-slate-900">{{ __('tenant.schedule.title') }}</h1>
    <p class="mt-1 text-sm text-slate-500">{{ __('tenant.schedule.subtitle') }}</p>

    <form method="GET" action="{{ route('tenant.working-hours.edit') }}" class="mt-6 max-w-sm">
        <label for="staff" class="block text-sm font-medium text-slate-800">{{ __('tenant.schedule.select_staff') }}</label>
        <select name="staff" id="staff" onchange="this.form.submit()"
                class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
            <option value="">{{ __('tenant.schedule.business_wide') }}</option>
            @foreach ($staffUsers as $staffMember)
                <option value="{{ $staffMember->id }}" {{ $staffUser?->id === $staffMember->id ? 'selected' : '' }}>
                    {{ $staffMember->name }}
                </option>
            @endforeach
        </select>
    </form>

    <h2 class="mt-6 text-sm font-semibold tracking-wide text-slate-500 uppercase">
        {{ $staffUser === null ? __('tenant.schedule.business_hours') : __('tenant.schedule.staff_hours', ['name' => $staffUser->name]) }}
    </h2>

    <form method="POST" action="{{ route('tenant.working-hours.update') }}" class="mt-3 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        @csrf
        @method('PUT')
        <input type="hidden" name="staff" value="{{ $staffUser?->id }}">

        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-xs tracking-wide text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('tenant.schedule.day') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('tenant.schedule.open') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('tenant.schedule.start') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('tenant.schedule.end') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('tenant.schedule.break_start') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('tenant.schedule.break_end') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach (range(0, 6) as $day)
                    @php($row = $rows->get($day))
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-2 font-medium text-slate-900">{{ __('tenant.schedule.days.'.$day) }}</td>
                        <td class="px-4 py-2">
                            <input type="hidden" name="days[{{ $day }}][is_open]" value="0">
                            <input type="checkbox" name="days[{{ $day }}][is_open]" value="1" id="days_{{ $day }}_is_open"
                                   @checked(! ($row->is_closed ?? false))
                                   class="rounded border-slate-300 text-brand-600 focus:ring-brand-500 days-toggle" data-day="{{ $day }}">
                        </td>
                        <td class="px-4 py-2">
                            <input type="time" name="days[{{ $day }}][start_time]" value="{{ $row?->start_time?->format('H:i') ?? '09:00' }}"
                                   @disabled($row->is_closed ?? false)
                                   class="w-28 rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                            @error("days.{$day}.start_time") <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </td>
                        <td class="px-4 py-2">
                            <input type="time" name="days[{{ $day }}][end_time]" value="{{ $row?->end_time?->format('H:i') ?? '17:00' }}"
                                   @disabled($row->is_closed ?? false)
                                   class="w-28 rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                            @error("days.{$day}.end_time") <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </td>
                        <td class="px-4 py-2">
                            <input type="time" name="days[{{ $day }}][break_start]" value="{{ $row?->break_start?->format('H:i') }}"
                                   @disabled($row->is_closed ?? false)
                                   class="w-28 rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                            @error("days.{$day}.break_start") <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </td>
                        <td class="px-4 py-2">
                            <input type="time" name="days[{{ $day }}][break_end]" value="{{ $row?->break_end?->format('H:i') }}"
                                   @disabled($row->is_closed ?? false)
                                   class="w-28 rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                            @error("days.{$day}.break_end") <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="flex items-center justify-between border-t border-slate-200 px-4 py-4">
            <p class="text-xs text-slate-500">{{ __('tenant.schedule.break_hint') }}</p>
            <button type="submit"
                    class="inline-flex items-center rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
                {{ __('tenant.schedule.save') }}
            </button>
        </div>
    </form>
</x-tenant.layout>
