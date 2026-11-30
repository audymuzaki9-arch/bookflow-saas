<x-installer.layout :step="2" :title="__('installer.account.heading')">
    <p class="mb-6 text-sm text-slate-600">{{ __('installer.account.description') }}</p>

    @error('general')
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            {{ $message }}
        </div>
    @enderror

    <form method="POST" action="{{ route('installer.account.save') }}" class="space-y-5">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-slate-800">{{ __('installer.account.name') }}</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                   class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
            @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="email" class="block text-sm font-medium text-slate-800">{{ __('installer.account.email') }}</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                   class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
            <p class="mt-1 text-xs text-slate-500">{{ __('installer.account.email_hint') }}</p>
            @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="password" class="block text-sm font-medium text-slate-800">{{ __('installer.account.password') }}</label>
                <input type="password" name="password" id="password" required
                       class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-800">{{ __('installer.account.password_confirmation') }}</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required
                       class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
            </div>
        </div>

        <div class="rounded-xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-800">
            {{ __('installer.account.installing_note') }}
        </div>

        <div class="flex items-center justify-between gap-4 border-t border-slate-200 pt-5">
            <a href="{{ route('installer.environment') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">
                {{ __('installer.account.previous') }}
            </a>
            <button type="submit"
                    class="inline-flex items-center justify-center rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700 focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 focus:outline-none">
                {{ __('installer.account.submit') }}
            </button>
        </div>
    </form>
</x-installer.layout>
