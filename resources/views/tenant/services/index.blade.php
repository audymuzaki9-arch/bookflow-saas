<x-tenant.layout :title="__('tenant.services.title')">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">{{ __('tenant.services.title') }}</h1>
            <p class="mt-1 text-sm text-slate-500">{{ __('tenant.services.subtitle') }}</p>
        </div>
        <a href="{{ route('tenant.services.create') }}"
           class="inline-flex items-center rounded-xl bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
            {{ __('tenant.services.create') }}
        </a>
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs tracking-wide text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('tenant.services.name') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('tenant.services.category') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('tenant.services.duration') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('tenant.services.price') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('tenant.services.staff_assignment') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('tenant.common.status') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('tenant.common.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($services as $service)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <span class="font-medium text-slate-900">{{ $service->name }}</span>
                        </td>
                        <td class="px-4 py-3 text-slate-700">{{ $service->category?->name ?? __('tenant.services.no_category') }}</td>
                        <td class="px-4 py-3 text-slate-700">
                            {{ $service->duration_mins }} {{ __('tenant.services.minutes') }}
                            @if ($service->buffer_before_mins > 0 || $service->buffer_after_mins > 0)
                                <span class="block text-xs text-slate-500">
                                    +{{ $service->buffer_before_mins }} / +{{ $service->buffer_after_mins }} {{ __('tenant.services.minutes') }}
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-slate-700">{{ number_format((float) $service->price, 2) }}</td>
                        <td class="px-4 py-3 text-xs text-slate-600">
                            {{ $service->staff->count() > 0 ? $service->staff->pluck('name')->implode(', ') : __('tenant.services.unassigned') }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $service->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $service->is_active ? __('tenant.services.status_active') : __('tenant.services.status_inactive') }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('tenant.services.edit', $service) }}" class="text-xs font-medium text-brand-600 hover:text-brand-700">{{ __('tenant.common.edit') }}</a>
                            <form method="POST" action="{{ route('tenant.services.destroy', $service) }}" class="inline"
                                  onsubmit="return confirm('{{ __('tenant.services.delete_confirm') }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-2 text-xs font-medium text-red-600 hover:text-red-700">{{ __('tenant.services.delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-slate-500">{{ __('tenant.services.empty') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $services->links() }}</div>
</x-tenant.layout>
