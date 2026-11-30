<div>
    <label for="title" class="block text-sm font-medium text-slate-800">{{ __('tenant.holidays.title_field') }}</label>
    <input type="text" name="title" id="title" value="{{ old('title', $holiday->title ?? '') }}" required
           class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
    @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
</div>

<div class="mt-4">
    <label for="user_id" class="block text-sm font-medium text-slate-800">{{ __('tenant.holidays.staff_scope') }}</label>
    <select name="user_id" id="user_id"
            class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
        <option value="">{{ __('tenant.holidays.all_staff') }}</option>
        @foreach ($staffUsers as $staffMember)
            <option value="{{ $staffMember->id }}" {{ old('user_id', $holiday->user_id ?? '') == $staffMember->id ? 'selected' : '' }}>
                {{ $staffMember->name }}
            </option>
        @endforeach
    </select>
    @error('user_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
</div>

<div class="mt-4 grid gap-4 sm:grid-cols-2">
    <div>
        <label for="start_date" class="block text-sm font-medium text-slate-800">{{ __('tenant.holidays.start_date') }}</label>
        <input type="date" name="start_date" id="start_date" value="{{ old('start_date', ($holiday->start_date ?? null)?->format('Y-m-d')) }}" required
               class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
        @error('start_date') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="end_date" class="block text-sm font-medium text-slate-800">{{ __('tenant.holidays.end_date') }}</label>
        <input type="date" name="end_date" id="end_date" value="{{ old('end_date', ($holiday->end_date ?? null)?->format('Y-m-d')) }}" required
               class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
        @error('end_date') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
</div>
