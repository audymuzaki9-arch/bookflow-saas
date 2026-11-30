<x-installer.layout :step="3" :title="__('installer.complete.heading')">
    <div class="py-8 text-center">
        <span class="mx-auto flex size-16 items-center justify-center rounded-full bg-emerald-100 text-3xl text-emerald-600">✓</span>
        <h2 class="mt-5 text-2xl font-bold text-slate-900">{{ __('installer.complete.heading') }}</h2>
        <p class="mx-auto mt-3 max-w-md text-sm text-slate-600">{{ __('installer.complete.description') }}</p>
        @if ($adminEmail !== '')
            <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">
                {{ __('installer.complete.admin_hint', ['email' => $adminEmail]) }}
            </p>
        @endif
    </div>

    <div class="mx-auto flex max-w-md flex-col gap-3">
        <a href="/admin"
           class="inline-flex w-full items-center justify-center rounded-xl bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
            {{ __('installer.complete.admin_login') }}
        </a>
        <a href="{{ route('home') }}"
           class="inline-flex w-full items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
            {{ __('installer.complete.visit_site') }}
        </a>
    </div>

    <p class="mt-8 text-center text-xs text-slate-500">{{ __('installer.complete.details') }}</p>
</x-installer.layout>
