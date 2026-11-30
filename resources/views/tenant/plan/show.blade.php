<x-tenant.layout :title="__('tenant.plan.title')">
    <h1 class="text-2xl font-semibold text-slate-900">{{ __('tenant.plan.title') }}</h1>
    <p class="mt-1 text-sm text-slate-500">{{ __('tenant.plan.subtitle') }}</p>

    <div class="mt-6 grid gap-4 lg:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-medium tracking-wide text-slate-500 uppercase">{{ __('tenant.plan.current_plan') }}</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $plan?->name ?? __('tenant.plan.no_plan') }}</p>
            @if ($plan !== null)
                <p class="mt-1 text-sm text-slate-500">
                    ${{ number_format((float) $plan->price_monthly, 2) }} {{ __('tenant.plan.price_monthly') }}
                    · ${{ number_format((float) $plan->price_yearly, 2) }} {{ __('tenant.plan.price_yearly') }}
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
</x-tenant.layout>
