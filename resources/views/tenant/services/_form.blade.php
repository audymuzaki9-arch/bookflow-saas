<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label for="name" class="block text-sm font-medium text-slate-800">{{ __('tenant.services.name') }}</label>
        <input type="text" name="name" id="name" value="{{ old('name', $service->name ?? '') }}" required
               class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="category_id" class="block text-sm font-medium text-slate-800">{{ __('tenant.services.category') }}</label>
        <select name="category_id" id="category_id"
                class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
            <option value="">{{ __('tenant.services.no_category') }}</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id', $service->category_id ?? '') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-4">
    <label for="description" class="block text-sm font-medium text-slate-800">{{ __('tenant.services.description') }}</label>
    <textarea name="description" id="description" rows="2"
              class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">{{ old('description', $service->description ?? '') }}</textarea>
    @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
</div>

<div class="mt-4 grid gap-4 sm:grid-cols-3">
    <div>
        <label for="duration_mins" class="block text-sm font-medium text-slate-800">{{ __('tenant.services.duration') }}</label>
        <input type="number" min="5" max="720" step="5" name="duration_mins" id="duration_mins" value="{{ old('duration_mins', $service->duration_mins ?? 30) }}" required
               class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
        @error('duration_mins') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="buffer_before_mins" class="block text-sm font-medium text-slate-800">{{ __('tenant.services.buffer_before') }}</label>
        <input type="number" min="0" max="240" step="5" name="buffer_before_mins" id="buffer_before_mins" value="{{ old('buffer_before_mins', $service->buffer_before_mins ?? 0) }}"
               class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
        @error('buffer_before_mins') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="buffer_after_mins" class="block text-sm font-medium text-slate-800">{{ __('tenant.services.buffer_after') }}</label>
        <input type="number" min="0" max="240" step="5" name="buffer_after_mins" id="buffer_after_mins" value="{{ old('buffer_after_mins', $service->buffer_after_mins ?? 0) }}"
               class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
        @error('buffer_after_mins') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-4 grid gap-4 sm:grid-cols-3">
    <div>
        <label for="price" class="block text-sm font-medium text-slate-800">{{ __('tenant.services.price') }}</label>
        <input type="number" step="0.01" min="0" name="price" id="price" value="{{ old('price', $service->price ?? '0.00') }}" required
               class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
        @error('price') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="deposit_amount" class="block text-sm font-medium text-slate-800">{{ __('tenant.services.deposit') }}</label>
        <input type="number" step="0.01" min="0" name="deposit_amount" id="deposit_amount" value="{{ old('deposit_amount', $service->deposit_amount ?? '0.00') }}"
               class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
        @error('deposit_amount') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
    <div class="flex items-end">
        <label class="flex items-center gap-2 text-sm text-slate-700">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}
                   class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
            {{ __('tenant.services.is_active') }}
        </label>
    </div>
</div>

<div class="mt-4">
    <label for="image" class="block text-sm font-medium text-slate-800">{{ __('tenant.services.image') }}</label>
    <input type="file" name="image" id="image" accept=".jpg,.jpeg,.png,.webp"
           class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-brand-700">
    @error('image') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
</div>

<fieldset class="mt-4">
    <legend class="block text-sm font-medium text-slate-800">{{ __('tenant.services.staff_assignment') }}</legend>
    <p class="text-xs text-slate-500">{{ __('tenant.services.staff_hint') }}</p>
    <div class="mt-2 grid gap-2 sm:grid-cols-3">
        @foreach ($staff as $staffMember)
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="staff[]" value="{{ $staffMember->id }}"
                       @checked(in_array($staffMember->id, old('staff', isset($service) ? $service->staff->pluck('id')->all() : [])))
                       class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                {{ $staffMember->name }}
            </label>
        @endforeach
    </div>
    @error('staff.*') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
</fieldset>
