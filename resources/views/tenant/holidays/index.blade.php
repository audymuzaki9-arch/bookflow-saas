<x-tenant.layout :title="__('tenant.holidays.title')">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">{{ __('tenant.holidays.title') }}</h1>
            <p class="mt-1 text-sm text-slate-500">{{ __('tenant.holidays.subtitle') }}</p>
        </div>
        <a href="{{ route('tenant.holidays.create') }}"
           class="inline-flex items-center rounded-xl bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
            {{ __('tenant.holidays.create') }}
        </a>
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs tracking-wide text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('tenant.holidays.title_field') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('tenant.holidays.staff_scope') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('tenant.holidays.start_date') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('tenant.holidays.end_date') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('tenant.common.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($holidays as $holiday)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $holiday->title }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $holiday->staff?->name ?? __('tenant.holidays.all_staff') }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $holiday->start_date->locale(app()->getLocale())->translatedFormat('M j, Y') }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $holiday->end_date->locale(app()->getLocale())->translatedFormat('M j, Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('tenant.holidays.edit', $holiday) }}" class="text-xs font-medium text-brand-600 hover:text-brand-700">{{ __('tenant.common.edit') }}</a>
                            <form method="POST" action="{{ route('tenant.holidays.destroy', $holiday) }}" class="inline"
                                  onsubmit="return confirm('{{ __('tenant.holidays.delete_confirm') }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-2 text-xs font-medium text-red-600 hover:text-red-700">{{ __('tenant.holidays.delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-slate-500">{{ __('tenant.holidays.empty') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-tenant.layout>
