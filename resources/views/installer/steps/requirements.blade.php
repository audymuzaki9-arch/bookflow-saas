<x-installer-layout :step="0" :title="__('installer/requirements.heading')">
    <p class="mb-6 text-sm text-slate-600">{{ __('installer/requirements.description') }}</p>

    <h2 class="mb-3 text-sm font-semibold tracking-wide text-slate-500 uppercase">{{ __('installer/requirements.php_section') }}</h2>
    <ul class="mb-6 divide-y divide-slate-100 rounded-xl border border-slate-200">
        <li class="flex items-center justify-between gap-4 px-4 py-3">
            <div>
                <span class="text-sm font-medium text-slate-800">{{ __('installer/requirements.php_version_label') }}</span>
                <span class="block text-xs text-slate-500">{{ __('installer/requirements.current', ['value' => $phpVersion['current']]) }}</span>
            </div>
            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $phpVersion['ok'] ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                {{ $phpVersion['label'] }}
            </span>
        </li>
        @foreach ($extensions as $extension)
            <li class="flex items-center justify-between gap-4 px-4 py-3">
                <span class="text-sm font-medium text-slate-800">{{ $extension['label'] }}</span>
                <span class="text-sm font-semibold {{ $extension['ok'] ? 'text-emerald-600' : 'text-red-600' }}">
                    {{ $extension['ok'] ? '✓' : '✗' }}
                </span>
            </li>
        @endforeach
    </ul>

    <h2 class="mb-3 text-sm font-semibold tracking-wide text-slate-500 uppercase">{{ __('installer/requirements.permissions_section') }}</h2>
    <ul class="mb-6 divide-y divide-slate-100 rounded-xl border border-slate-200">
        @foreach ($permissions as $permission)
            <li class="flex items-center justify-between gap-4 px-4 py-3">
                <div>
                    <span class="text-sm font-medium text-slate-800">{{ $permission['label'] }}</span>
                    <span class="block text-xs text-slate-500">{{ __('installer/requirements.path', ['value' => $permission['path']]) }}</span>
                </div>
                <span class="text-sm font-semibold {{ $permission['ok'] ? 'text-emerald-600' : 'text-red-600' }}">
                    {{ $permission['ok'] ? '✓' : '✗' }}
                </span>
            </li>
        @endforeach
    </ul>

    @if ($allPassed)
        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ __('installer/requirements.passed') }}
        </div>
        <a href="{{ route('installer.environment') }}"
           class="inline-flex w-full items-center justify-center rounded-xl bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700 focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 focus:outline-none">
            {{ __('installer/requirements.next') }}
        </a>
    @else
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            {{ __('installer/requirements.failed') }}
        </div>
        <a href="{{ route('installer.requirements') }}"
           class="inline-flex w-full items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
            {{ __('installer/requirements.refresh') }}
        </a>
    @endif
</x-installer-layout>
