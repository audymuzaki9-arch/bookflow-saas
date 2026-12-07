<x-admin.layout :title="__('admin.subscriptions.title')">
    <h1 class="text-2xl font-semibold text-slate-900">{{ __('admin.subscriptions.title') }}</h1>
    <p class="mt-1 text-sm text-slate-500">{{ __('admin.subscriptions.subtitle') }}</p>

    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs tracking-wide text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('admin.subscriptions.tenant') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('admin.subscriptions.plan') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('admin.subscriptions.gateway') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('admin.subscriptions.status') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('admin.subscriptions.ends_at') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('admin.common.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($subscriptions as $subscription)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $subscription->tenant?->name }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $subscription->plan?->name }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ Str::ucfirst($subscription->gateway) }}</td>
                        <td class="px-4 py-3">
                            @php($badges = [
                                Subscription::STATUS_ACTIVE => 'bg-emerald-50 text-emerald-700',
                                Subscription::STATUS_TRIAL => 'bg-sky-50 text-sky-700',
                                Subscription::STATUS_PENDING => 'bg-amber-50 text-amber-700',
                                Subscription::STATUS_EXPIRED => 'bg-slate-100 text-slate-500',
                            ])
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $badges[$subscription->status] ?? 'bg-slate-100 text-slate-500' }}">
                                {{ __('admin.subscriptions.status_'.str_replace('-', '_', $subscription->status)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $subscription->ends_at?->locale(app()->getLocale())->translatedFormat('M j, Y') ?? '—' }}</td>
                        <td class="px-4 py-3 text-right">
                            @if ($subscription->status === Subscription::STATUS_PENDING)
                                @if ($subscription->proof_path)
                                    <a href="{{ Storage::url($subscription->proof_path) }}" target="_blank" class="text-xs font-medium text-brand-600 hover:text-brand-700">{{ __('admin.subscriptions.view_proof') }}</a>
                                @endif
                                <form method="POST" action="{{ route('admin.subscriptions.verify', $subscription) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="ml-2 text-xs font-semibold text-emerald-600 hover:text-emerald-700">{{ __('admin.subscriptions.verify') }}</button>
                                </form>
                                <form method="POST" action="{{ route('admin.subscriptions.reject', $subscription) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="ml-2 text-xs font-medium text-red-600 hover:text-red-700">{{ __('admin.subscriptions.reject') }}</button>
                                </form>
                            @else
                                <span class="text-xs text-slate-400">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-slate-500">{{ __('admin.subscriptions.empty') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $subscriptions->links() }}</div>
</x-admin.layout>
