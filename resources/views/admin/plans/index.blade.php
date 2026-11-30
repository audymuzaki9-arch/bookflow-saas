<x-admin.layout :title="__('admin.plans.title')">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">{{ __('admin.plans.title') }}</h1>
            <p class="mt-1 text-sm text-slate-500">{{ __('admin.plans.subtitle') }}</p>
        </div>
        <a href="{{ route('admin.plans.create') }}"
           class="inline-flex items-center rounded-xl bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
            {{ __('admin.plans.create') }}
        </a>
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs tracking-wide text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('admin.plans.name') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('admin.plans.pricing') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('admin.plans.quotas') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('admin.plans.status') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('admin.common.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($plans as $plan)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <span class="font-medium text-slate-900">{{ $plan->name }}</span>
                            <span class="block text-xs text-slate-500">{{ $plan->slug }}</span>
                        </td>
                        <td class="px-4 py-3 text-slate-700">
                            ${{ number_format((float) $plan->price_monthly, 2) }} / mo
                            <span class="block text-xs text-slate-500">${{ number_format((float) $plan->price_yearly, 2) }} / yr</span>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-600">
                            {{ __('admin.plans.max_staff') }}: {{ $plan->max_staff }} ·
                            {{ __('admin.plans.max_services') }}: {{ $plan->max_services }} ·
                            {{ __('admin.plans.max_bookings_month') }}: {{ $plan->max_bookings_month }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $plan->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $plan->is_active ? __('admin.plans.status_active') : __('admin.plans.status_inactive') }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.plans.edit', $plan) }}" class="text-xs font-medium text-brand-600 hover:text-brand-700">{{ __('admin.common.edit') }}</a>
                            <form method="POST" action="{{ route('admin.plans.destroy', $plan) }}" class="inline"
                                  onsubmit="return confirm('{{ __('admin.plans.delete_confirm') }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-2 text-xs font-medium text-red-600 hover:text-red-700">{{ __('admin.plans.delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-slate-500">{{ __('admin.plans.empty') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $plans->links() }}</div>
</x-admin.layout>
