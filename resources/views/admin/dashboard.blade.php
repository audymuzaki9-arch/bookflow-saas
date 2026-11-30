<x-admin.layout :title="__('admin.dashboard.title')">
    <h1 class="text-2xl font-semibold text-slate-900">{{ __('admin.dashboard.title') }}</h1>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium tracking-wide text-slate-500 uppercase">{{ __('admin.dashboard.mrr') }}</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">${{ number_format($mrr, 2) }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium tracking-wide text-slate-500 uppercase">{{ __('admin.dashboard.arr') }}</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">${{ number_format($arr, 2) }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium tracking-wide text-slate-500 uppercase">{{ __('admin.dashboard.active_tenants') }}</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($activeTenantsCount) }}
                <span class="text-sm font-normal text-slate-500">/ {{ number_format($totalTenantsCount) }}</span>
            </p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium tracking-wide text-slate-500 uppercase">{{ __('admin.dashboard.total_bookings') }}</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($totalBookingsCount) }}</p>
        </div>
    </div>

    <div class="mt-4 grid gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium tracking-wide text-slate-500 uppercase">{{ __('admin.dashboard.total_users') }}</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($totalUsersCount) }}</p>
        </div>
        <a href="{{ route('admin.subscriptions.index') }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-brand-500">
            <p class="text-xs font-medium tracking-wide text-slate-500 uppercase">{{ __('admin.dashboard.pending_verifications') }}</p>
            <p class="mt-2 text-2xl font-bold {{ $pendingVerificationsCount > 0 ? 'text-amber-600' : 'text-slate-900' }}">{{ number_format($pendingVerificationsCount) }}</p>
        </a>
    </div>

    <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="text-sm font-semibold tracking-wide text-slate-500 uppercase">{{ __('admin.dashboard.growth_title') }}</h2>
        <div class="mt-4 h-72">
            @if ($totalTenantsCount === 0 && $totalBookingsCount === 0)
                <p class="pt-16 text-center text-sm text-slate-500">{{ __('admin.dashboard.no_data') }}</p>
            @else
                <canvas id="growth-chart"
                        data-labels='@json($growth["labels"])'
                        data-tenants='@json($growth["tenants"])'
                        data-bookings='@json($growth["bookings"])'
                        data-tenants-label="{{ __('admin.dashboard.tenants_series') }}"
                        data-bookings-label="{{ __('admin.dashboard.bookings_series') }}"></canvas>
            @endif
        </div>
    </div>
</x-admin.layout>

@push('scripts')
    @vite(['resources/js/admin-dashboard.js'])
@endpush
