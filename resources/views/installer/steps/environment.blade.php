<x-installer.layout :step="1" :title="__('installer.environment.heading')">
    <p class="mb-6 text-sm text-slate-600">{{ __('installer.environment.description') }}</p>

    <form method="POST" action="{{ route('installer.environment.save') }}" class="space-y-6">
        @csrf

        <fieldset class="space-y-4">
            <legend class="mb-3 text-sm font-semibold tracking-wide text-slate-500 uppercase">{{ __('installer.environment.application_section') }}</legend>
            <div>
                <label for="app_name" class="block text-sm font-medium text-slate-800">{{ __('installer.environment.app_name') }}</label>
                <input type="text" name="app_name" id="app_name" value="{{ old('app_name', config('app.name')) }}" required
                       class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                <p class="mt-1 text-xs text-slate-500">{{ __('installer.environment.app_name_hint') }}</p>
                @error('app_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="app_url" class="block text-sm font-medium text-slate-800">{{ __('installer.environment.app_url') }}</label>
                <input type="url" name="app_url" id="app_url" value="{{ old('app_url', url('/')) }}" required
                       class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                <p class="mt-1 text-xs text-slate-500">{{ __('installer.environment.app_url_hint') }}</p>
                @error('app_url') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
        </fieldset>

        <fieldset class="space-y-4">
            <legend class="mb-3 text-sm font-semibold tracking-wide text-slate-500 uppercase">{{ __('installer.environment.database_section') }}</legend>
            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="db_host" class="block text-sm font-medium text-slate-800">{{ __('installer.environment.db_host') }}</label>
                    <input type="text" name="db_host" id="db_host" value="{{ old('db_host', '127.0.0.1') }}" required
                           class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                    @error('db_host') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="db_port" class="block text-sm font-medium text-slate-800">{{ __('installer.environment.db_port') }}</label>
                    <input type="number" name="db_port" id="db_port" value="{{ old('db_port', 3306) }}" required
                           class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                    @error('db_port') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="db_database" class="block text-sm font-medium text-slate-800">{{ __('installer.environment.db_database') }}</label>
                    <input type="text" name="db_database" id="db_database" value="{{ old('db_database') }}" required
                           class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                    @error('db_database') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
            <p class="text-xs text-slate-500">{{ __('installer.environment.db_database_hint') }}</p>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="db_username" class="block text-sm font-medium text-slate-800">{{ __('installer.environment.db_username') }}</label>
                    <input type="text" name="db_username" id="db_username" value="{{ old('db_username', 'root') }}" required
                           class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                    @error('db_username') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="db_password" class="block text-sm font-medium text-slate-800">{{ __('installer.environment.db_password') }}</label>
                    <input type="password" name="db_password" id="db_password" value=""
                           class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                    <p class="mt-1 text-xs text-slate-500">{{ __('installer.environment.db_password_hint') }}</p>
                    @error('db_password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </fieldset>

        <div class="flex items-center justify-between gap-4 border-t border-slate-200 pt-5">
            <a href="{{ route('installer.requirements') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">
                {{ __('installer.environment.previous') }}
            </a>
            <button type="submit"
                    class="inline-flex items-center justify-center rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700 focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 focus:outline-none">
                {{ __('installer.environment.submit') }}
            </button>
        </div>
    </form>
</x-installer.layout>
