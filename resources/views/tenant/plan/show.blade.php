<x-tenant.layout :title="__('tenant.plan.title')">
    <h1 class="text-2xl font-semibold text-slate-900">{{ __('tenant.plan.title') }}</h1>
    <p class="mt-1 text-sm text-slate-500">{{ __('tenant.plan.subtitle') }}</p>

    <div class="mt-6 grid gap-4 lg:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-medium tracking-wide text-slate-500 uppercase">{{ __('tenant.plan.current_plan') }}</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $plan?->name ?? __('tenant.plan.no_plan') }}</p>
            @if ($plan !== null)
                <p class="mt-1 text-sm text-slate-500">
                    {{ money((float) $plan->price_monthly, config('bookflow.currency')) }} {{ __('tenant.plan.price_monthly') }}
                    · {{ money((float) $plan->price_yearly, config('bookflow.currency')) }} {{ __('tenant.plan.price_yearly') }}
                </p>
                @if ($plan->description)
                    <p class="mt-3 text-sm text-slate-600">{{ $plan->description }}</p>
                @endif
                @if ($plan->features)
                    <h3 class="mt-4 text-xs font-semibold tracking-wide text-slate-500 uppercase">{{ __('tenant.plan.features') }}</h3>
                    <ul class="mt-2 space-y-1 text-sm text-slate-700">
                        @foreach ($plan->features as $feature)
                            <li class="flex items-center gap-2">
                                <span class="text-emerald-600">✓</span> {{ Str::of($feature)->replace('_', ' ')->ucfirst() }}
                            </li>
                        @endforeach
                    </ul>
                @endif
            @endif
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-medium tracking-wide text-slate-500 uppercase">{{ __('tenant.plan.usage') }}</p>
            <div class="mt-4 space-y-5">
                @foreach ($usage as $key => $quota)
                    @php($percent = $quota['limit'] > 0 ? (int) floor($quota['used'] / $quota['limit'] * 100) : 0)
                    <div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-medium text-slate-700">{{ __('tenant.plan.quota_'.str_replace('max_', '', $key)) }}</span>
                            <span class="text-slate-500">{{ $quota['used'] }} / {{ $quota['limit'] }}</span>
                        </div>
                        <div class="mt-2 h-2 rounded-full bg-slate-100">
                            <div class="h-2 rounded-full {{ $percent >= 100 ? 'bg-red-500' : 'bg-brand-600' }}" style="width: {{ min($percent, 100) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @if ($pendingSubscription !== null)
        <div class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
            {{ __('tenant.plan.pending_note', ['plan' => $pendingSubscription->plan?->name]) }}
        </div>
    @endif

    <h2 class="mt-8 text-sm font-semibold tracking-wide text-slate-500 uppercase">{{ __('tenant.plan.available_plans') }}</h2>
    <div class="mt-3 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($plans as $availablePlan)
            <div class="flex flex-col rounded-2xl border p-6 shadow-sm {{ $plan?->is($availablePlan) ? 'border-brand-600 ring-2 ring-brand-100 bg-white' : 'border-slate-200 bg-white' }}">
                <div class="flex items-center justify-between">
                    <p class="text-base font-semibold text-slate-900">{{ $availablePlan->name }}</p>
                    @if ($plan?->is($availablePlan))
                        <span class="rounded-full bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-700">{{ __('tenant.plan.current') }}</span>
                    @elseif ($pendingSubscription?->plan_id === $availablePlan->id)
                        <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">{{ __('tenant.plan.pending') }}</span>
                    @endif
                </div>
                <p class="mt-1 text-sm text-slate-500">
                    {{ money((float) $availablePlan->price_monthly, config('bookflow.currency')) }} {{ __('tenant.plan.price_monthly') }}
                </p>
                @if ($availablePlan->description)
                    <p class="mt-2 text-sm text-slate-600">{{ $availablePlan->description }}</p>
                @endif
                <ul class="mt-3 flex-1 space-y-1 text-sm text-slate-700">
                    <li class="flex items-center gap-2"><span class="text-emerald-600">✓</span> {{ $availablePlan->max_services }} {{ __('tenant.plan.quota_services') }}</li>
                    <li class="flex items-center gap-2"><span class="text-emerald-600">✓</span> {{ $availablePlan->max_staff }} {{ __('tenant.plan.quota_staff') }}</li>
                    <li class="flex items-center gap-2"><span class="text-emerald-600">✓</span> {{ $availablePlan->max_bookings_month }} {{ __('tenant.plan.quota_bookings_month') }}</li>
                </ul>
                <form method="POST" action="{{ route('tenant.plan.subscribe') }}" class="mt-4">
                    @csrf
                    <input type="hidden" name="plan_id" value="{{ $availablePlan->id }}">
                    <button type="submit" @disabled($plan?->is($availablePlan))
                            class="inline-flex w-full items-center justify-center rounded-xl px-4 py-2.5 text-sm font-semibold shadow-sm transition
                                {{ $plan?->is($availablePlan)
                                    ? 'bg-slate-100 text-slate-400'
                                    : 'bg-brand-600 text-white hover:bg-brand-700' }}">
                        {{ $plan?->is($availablePlan) ? __('tenant.plan.current') : __('tenant.plan.subscribe') }}
                    </button>
                </form>
            </div>
        @endforeach
    </div>
</x-tenant.layout>
