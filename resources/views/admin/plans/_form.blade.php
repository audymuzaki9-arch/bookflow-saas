@php($plan = $plan ?? null)

<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label for="name" class="block text-sm font-medium text-slate-800">{{ __('admin.plans.name') }}</label>
        <input type="text" name="name" id="name" value="{{ old('name', $plan->name ?? '') }}" required
               class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="slug" class="block text-sm font-medium text-slate-800">{{ __('admin.plans.slug') }}</label>
        <input type="text" name="slug" id="slug" value="{{ old('slug', $plan->slug ?? '') }}" required
               class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
        @error('slug') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-4">
    <label for="description" class="block text-sm font-medium text-slate-800">{{ __('admin.plans.description') }}</label>
    <textarea name="description" id="description" rows="2"
              class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">{{ old('description', $plan->description ?? '') }}</textarea>
    @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
</div>

<h3 class="mt-6 text-sm font-semibold tracking-wide text-slate-500 uppercase">{{ __('admin.plans.pricing') }}</h3>
<div class="mt-2 grid gap-4 sm:grid-cols-2">
    <div>
        <label for="price_monthly" class="block text-sm font-medium text-slate-800">{{ __('admin.plans.price_monthly') }}</label>
        <input type="number" step="0.01" min="0" name="price_monthly" id="price_monthly" value="{{ old('price_monthly', $plan->price_monthly ?? '0.00') }}" required
               class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
        @error('price_monthly') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="price_yearly" class="block text-sm font-medium text-slate-800">{{ __('admin.plans.price_yearly') }}</label>
        <input type="number" step="0.01" min="0" name="price_yearly" id="price_yearly" value="{{ old('price_yearly', $plan->price_yearly ?? '0.00') }}" required
               class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
        @error('price_yearly') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

<h3 class="mt-6 text-sm font-semibold tracking-wide text-slate-500 uppercase">{{ __('admin.plans.quotas') }}</h3>
<div class="mt-2 grid gap-4 sm:grid-cols-3">
    <div>
        <label for="max_staff" class="block text-sm font-medium text-slate-800">{{ __('admin.plans.max_staff') }}</label>
        <input type="number" min="1" name="max_staff" id="max_staff" value="{{ old('max_staff', $plan->max_staff ?? 1) }}" required
               class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
        @error('max_staff') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="max_services" class="block text-sm font-medium text-slate-800">{{ __('admin.plans.max_services') }}</label>
        <input type="number" min="1" name="max_services" id="max_services" value="{{ old('max_services', $plan->max_services ?? 1) }}" required
               class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
        @error('max_services') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="max_bookings_month" class="block text-sm font-medium text-slate-800">{{ __('admin.plans.max_bookings_month') }}</label>
        <input type="number" min="1" name="max_bookings_month" id="max_bookings_month" value="{{ old('max_bookings_month', $plan->max_bookings_month ?? 100) }}" required
               class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
        @error('max_bookings_month') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-4">
    <label for="features_list" class="block text-sm font-medium text-slate-800">{{ __('admin.plans.features_list') }}</label>
    <input type="text" name="features_list" id="features_list" value="{{ old('features_list', isset($plan) ? implode(', ', $plan->features ?? []) : '') }}"
           class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
    @error('features_list') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
</div>

<div class="mt-4 flex items-center gap-6">
    <label class="flex items-center gap-2 text-sm text-slate-700">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $plan->is_active ?? true) ? 'checked' : '' }}
               class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
        {{ __('admin.plans.is_active') }}
    </label>
    <div>
        <label for="sort_order" class="block text-sm font-medium text-slate-800">{{ __('admin.plans.sort_order') }}</label>
        <input type="number" min="0" name="sort_order" id="sort_order" value="{{ old('sort_order', $plan->sort_order ?? 0) }}"
               class="mt-1 block w-24 rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
    </div>
</div>
