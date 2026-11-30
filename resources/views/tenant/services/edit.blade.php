<x-tenant.layout :title="__('tenant.services.edit')">
    <h1 class="text-2xl font-semibold text-slate-900">{{ __('tenant.services.edit') }} — {{ $service->name }}</h1>

    <form method="POST" action="{{ route('tenant.services.update', $service) }}" enctype="multipart/form-data"
          class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        @include('tenant.services._form')
        <div class="mt-6 flex items-center gap-3 border-t border-slate-200 pt-5">
            <button type="submit"
                    class="inline-flex items-center rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
                {{ __('tenant.services.save') }}
            </button>
            <a href="{{ route('tenant.services.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">{{ __('tenant.services.cancel') }}</a>
        </div>
    </form>
</x-tenant.layout>
