<x-tenant.layout :title="__('tenant.dashboard.title')">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h1 class="text-2xl font-semibold text-slate-900">{{ __('tenant.dashboard.title') }}</h1>
        <p class="text-xs text-slate-500">{{ __('tenant.dashboard.timezone_note', ['timezone' => $timezone]) }}</p>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium tracking-wide text-slate-500 uppercase">{{ __('tenant.dashboard.today') }}</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($todayAppointments->count()) }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium tracking-wide text-slate-500 uppercase">{{ __('tenant.dashboard.pending') }}</p>
            <p class="mt-2 text-2xl font-bold {{ $pendingCount > 0 ? 'text-amber-600' : 'text-slate-900' }}">{{ number_format($pendingCount) }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium tracking-wide text-slate-500 uppercase">{{ __('tenant.dashboard.upcoming') }}</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($upcomingCount) }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium tracking-wide text-slate-500 uppercase">{{ __('tenant.dashboard.customers') }}</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($customersCount) }}</p>
        </div>
    </div>

    @if (isset($usage))
        <div class="mt-6 grid gap-4 sm:grid-cols-3">
            @foreach ([
                \App\Services\Billing\PlanLimiter::KEY_SERVICES => __('tenant.plan.quota_services'),
                \App\Services\Billing\PlanLimiter::KEY_STAFF => __('tenant.plan.quota_staff'),
                \App\Services\Billing\PlanLimiter::KEY_BOOKINGS => __('tenant.plan.quota_bookings'),
            ] as $key => $label)
                @php($used = $usage[$key]['used'])
                @php($limit = $usage[$key]['limit'])
                @php($percent = $limit > 0 ? (int) floor($used / $limit * 100) : 0)
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between text-sm">
                        <span class="font-medium text-slate-700">{{ $label }}</span>
                        <span class="text-slate-500">{{ $used }} / {{ $limit }}</span>
                    </div>
                    <div class="mt-2 h-2 rounded-full bg-slate-100">
                        <div class="h-2 rounded-full {{ $percent >= 100 ? 'bg-red-500' : 'bg-brand-600' }}" style="width: {{ min($percent, 100) }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <h2 class="px-4 pt-4 text-sm font-semibold tracking-wide text-slate-500 uppercase">{{ __('tenant.dashboard.today_list') }}</h2>
        <table class="mt-2 min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs tracking-wide text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('tenant.dashboard.time') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('tenant.dashboard.service') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('tenant.dashboard.customer') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('tenant.dashboard.staff') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('tenant.dashboard.status') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('tenant.appointments.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($todayAppointments as $appointment)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium text-slate-900">
                            {{ $appointment->start_at->setTimezone($timezone)->format('H:i') }}
                        </td>
                        <td class="px-4 py-3 text-slate-700">{{ $appointment->service?->name }}</td>
                        <td class="px-4 py-3 text-slate-700">
                            {{ $appointment->customer?->name }}
                            <span class="block text-xs text-slate-500">{{ $appointment->customer?->phone }}</span>
                        </td>
                        <td class="px-4 py-3 text-slate-700">{{ $appointment->staff?->name }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $appointment->status === \App\Models\Appointment::STATUS_PENDING ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700' }}">
                                {{ Str::of($appointment->status)->replace('_', ' ')->ucfirst() }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            @if ($appointment->status === \App\Models\Appointment::STATUS_PENDING)
                                <form method="POST" action="{{ route('tenant.appointments.confirm', $appointment) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-xs font-medium text-emerald-600 hover:text-emerald-700">{{ __('tenant.appointments.confirm') }}</button>
                                </form>
                            @endif
                            @if ($appointment->status === \App\Models\Appointment::STATUS_CONFIRMED)
                                <form method="POST" action="{{ route('tenant.appointments.complete', $appointment) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-xs font-medium text-brand-600 hover:text-brand-700">{{ __('tenant.appointments.complete') }}</button>
                                </form>
                            @endif
                            @if (in_array($appointment->status, [\App\Models\Appointment::STATUS_PENDING, \App\Models\Appointment::STATUS_CONFIRMED], true))
                                <form method="POST" action="{{ route('tenant.appointments.cancel', $appointment) }}" class="inline"
                                      onsubmit="return confirm('{{ __('tenant.appointments.cancel_confirm') }}')">
                                    @csrf
                                    <button type="submit" class="ml-2 text-xs font-medium text-red-600 hover:text-red-700">{{ __('tenant.appointments.cancel') }}</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-slate-500">{{ __('tenant.dashboard.empty_today') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-tenant.layout>
