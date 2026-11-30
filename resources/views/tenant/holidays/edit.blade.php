<x-tenant.layout :title="__('tenant.holidays.edit')">
    <h1 class="text-2xl font-semibold text-slate-900">{{ __('tenant.holidays.edit') }} — {{ $holiday->title }}</h1>

    <form method="POST" action="{{ route('tenant.holidays.update', $holiday) }}" class="mt-6 max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        @include('tenant.holidays._form')
        <div class="mt-6 flex items-center gap-3 border-t border-slate-200 pt-5">
            <button type="submit"
                    class="inline-flex items-center rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
                {{ __('tenant.holidays.save') }}
            </button>
            <a href="{{ route('tenant.holidays.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">{{ __('tenant.holidays.cancel') }}</a>
        </div>
    </form>
</x-tenant.layout>
