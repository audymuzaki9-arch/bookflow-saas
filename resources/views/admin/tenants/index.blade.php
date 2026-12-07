<x-admin.layout :title="__('admin.tenants.title')">
    <h1 class="text-2xl font-semibold text-slate-900">{{ __('admin.tenants.title') }}</h1>
    <p class="mt-1 text-sm text-slate-500">{{ __('admin.tenants.subtitle') }}</p>

    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs tracking-wide text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('admin.tenants.name') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('admin.tenants.owner') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('admin.tenants.plan') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('admin.tenants.staff_count') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('admin.tenants.bookings_count') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('admin.tenants.joined') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($tenants as $tenant)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <span class="font-medium text-slate-900">{{ $tenant->name }}</span>
                            <span class="block text-xs text-slate-500">{{ $tenant->bookingUrl }}</span>
                        </td>
                        <td class="px-4 py-3 text-slate-700">
                            {{ $tenant->owner?->name }}
                            <span class="block text-xs text-slate-500">{{ $tenant->owner?->email }}</span>
                        </td>
                        <td class="px-4 py-3 text-slate-700">
                            {{ $tenant->activeSubscription?->plan?->name ?? __('admin.tenants.no_plan') }}
                        </td>
                        <td class="px-4 py-3 text-slate-700">{{ number_format($tenant->users_count) }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ number_format($tenant->appointments_count) }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $tenant->created_at->locale(app()->getLocale())->translatedFormat('M j, Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-slate-500">{{ __('admin.tenants.empty') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $tenants->links() }}</div>
</x-admin.layout>
