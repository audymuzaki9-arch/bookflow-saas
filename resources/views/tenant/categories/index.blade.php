<x-tenant.layout :title="__('tenant.categories.title')">
    <h1 class="text-2xl font-semibold text-slate-900">{{ __('tenant.categories.title') }}</h1>
    <p class="mt-1 text-sm text-slate-500">{{ __('tenant.categories.subtitle') }}</p>

    <form method="POST" action="{{ route('tenant.categories.store') }}" class="mt-6 flex items-end gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        @csrf
        <div class="flex-1">
            <label for="name" class="block text-sm font-medium text-slate-800">{{ __('tenant.categories.name') }}</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                   class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
            @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <button type="submit"
                class="inline-flex items-center rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
            {{ __('tenant.categories.add') }}
        </button>
    </form>

    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs tracking-wide text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('tenant.categories.name') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('tenant.categories.services_count') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('tenant.common.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($categories as $category)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-2">
                            <form method="POST" action="{{ route('tenant.categories.update', $category) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <input type="text" name="name" value="{{ $category->name }}" required
                                       class="block w-64 rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                                <button type="submit" class="text-xs font-medium text-brand-600 hover:text-brand-700">{{ __('tenant.categories.edit') }}</button>
                            </form>
                            @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </td>
                        <td class="px-4 py-3 text-slate-700">{{ number_format($category->services_count) }}</td>
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="{{ route('tenant.categories.destroy', $category) }}" class="inline"
                                  onsubmit="return confirm('{{ __('tenant.categories.delete_confirm') }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-medium text-red-600 hover:text-red-700">{{ __('tenant.categories.delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-10 text-center text-slate-500">{{ __('tenant.categories.empty') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-tenant.layout>
