<x-admin.layout :title="__('admin.gateways.title')">
    <h1 class="text-2xl font-semibold text-slate-900">{{ __('admin.gateways.title') }}</h1>
    <p class="mt-1 text-sm text-slate-500">{{ __('admin.gateways.subtitle') }}</p>

    <form method="POST" action="{{ route('admin.gateways.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('PUT')

        @php($settings = app(App\Services\Settings\SettingsRepository::class))

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-sm font-semibold tracking-wide text-slate-500 uppercase">{{ __('admin.gateways.stripe') }}</h2>
            <label class="mt-3 flex items-center gap-2 text-sm text-slate-700">
                <input type="hidden" name="stripe_enabled" value="0">
                <input type="checkbox" name="stripe_enabled" value="1" {{ $settings->get('stripe_enabled') === '1' ? 'checked' : '' }}
                       class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                {{ __('admin.gateways.stripe_enabled') }}
            </label>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="stripe_publishable_key" class="block text-sm font-medium text-slate-800">{{ __('admin.gateways.stripe_publishable_key') }}</label>
                    <input type="text" name="stripe_publishable_key" id="stripe_publishable_key" value="{{ old('stripe_publishable_key', $settings->get('stripe_publishable_key')) }}"
                           class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                </div>
                <div>
                    <label for="stripe_secret_key" class="block text-sm font-medium text-slate-800">{{ __('admin.gateways.stripe_secret_key') }}</label>
                    <input type="password" name="stripe_secret_key" id="stripe_secret_key" value="{{ old('stripe_secret_key', $settings->get('stripe_secret_key')) }}"
                           class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-sm font-semibold tracking-wide text-slate-500 uppercase">{{ __('admin.gateways.paypal') }}</h2>
            <label class="mt-3 flex items-center gap-2 text-sm text-slate-700">
                <input type="hidden" name="paypal_enabled" value="0">
                <input type="checkbox" name="paypal_enabled" value="1" {{ $settings->get('paypal_enabled') === '1' ? 'checked' : '' }}
                       class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                {{ __('admin.gateways.paypal_enabled') }}
            </label>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="paypal_client_id" class="block text-sm font-medium text-slate-800">{{ __('admin.gateways.paypal_client_id') }}</label>
                    <input type="text" name="paypal_client_id" id="paypal_client_id" value="{{ old('paypal_client_id', $settings->get('paypal_client_id')) }}"
                           class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                </div>
                <div>
                    <label for="paypal_secret" class="block text-sm font-medium text-slate-800">{{ __('admin.gateways.paypal_secret') }}</label>
                    <input type="password" name="paypal_secret" id="paypal_secret" value="{{ old('paypal_secret', $settings->get('paypal_secret')) }}"
                           class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-sm font-semibold tracking-wide text-slate-500 uppercase">{{ __('admin.gateways.manual') }}</h2>
            <label class="mt-3 flex items-center gap-2 text-sm text-slate-700">
                <input type="hidden" name="manual_enabled" value="0">
                <input type="checkbox" name="manual_enabled" value="1" {{ $settings->get('manual_enabled') === '1' ? 'checked' : '' }}
                       class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                {{ __('admin.gateways.manual_enabled') }}
            </label>
            <div class="mt-4 grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="manual_bank_name" class="block text-sm font-medium text-slate-800">{{ __('admin.gateways.manual_bank_name') }}</label>
                    <input type="text" name="manual_bank_name" id="manual_bank_name" value="{{ old('manual_bank_name', $settings->get('manual_bank_name')) }}"
                           class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                </div>
                <div>
                    <label for="manual_account_number" class="block text-sm font-medium text-slate-800">{{ __('admin.gateways.manual_account_number') }}</label>
                    <input type="text" name="manual_account_number" id="manual_account_number" value="{{ old('manual_account_number', $settings->get('manual_account_number')) }}"
                           class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                </div>
                <div>
                    <label for="manual_account_name" class="block text-sm font-medium text-slate-800">{{ __('admin.gateways.manual_account_name') }}</label>
                    <input type="text" name="manual_account_name" id="manual_account_name" value="{{ old('manual_account_name', $settings->get('manual_account_name')) }}"
                           class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                </div>
            </div>
            <div class="mt-4">
                <label for="manual_instructions" class="block text-sm font-medium text-slate-800">{{ __('admin.gateways.manual_instructions') }}</label>
                <textarea name="manual_instructions" id="manual_instructions" rows="3"
                          class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">{{ old('manual_instructions', $settings->get('manual_instructions')) }}</textarea>
            </div>
        </section>

        <button type="submit"
                class="inline-flex items-center rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
            {{ __('admin.gateways.save') }}
        </button>
    </form>
</x-admin.layout>
