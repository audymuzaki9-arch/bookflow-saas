<x-tenant.layout :title="__('tenant.staff.title')">
    <h1 class="text-2xl font-semibold text-slate-900">{{ __('tenant.staff.title') }}</h1>
    <p class="mt-1 text-sm text-slate-500">{{ __('tenant.staff.subtitle') }}</p>

    <form method="POST" action="{{ route('tenant.staff.store') }}" class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        @csrf
        <div class="grid gap-4 sm:grid-cols-4">
            <div>
                <label for="name" class="block text-sm font-medium text-slate-800">{{ __('tenant.staff.name') }}</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                       class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-slate-800">{{ __('tenant.staff.email') }}</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                       class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-slate-800">{{ __('tenant.staff.password') }}</label>
                <input type="text" name="password" id="password" required minlength="8"
                       class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="flex items-end">
                <button type="submit"
                        class="inline-flex w-full items-center justify-center rounded-xl bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
                    {{ __('tenant.staff.add') }}
                </button>
            </div>
        </div>
        <p class="mt-2 text-xs text-slate-500">{{ __('tenant.staff.add_hint') }}</p>
    </form>

    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs tracking-wide text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('tenant.staff.name') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('tenant.staff.email') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('tenant.staff.role') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('tenant.common.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($users as $user)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $user->name }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $user->email }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $user->isWorkspaceOwner() ? 'bg-brand-50 text-brand-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $user->isWorkspaceOwner() ? __('tenant.staff.owner') : __('tenant.staff.staff_member') }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            @unless ($user->isWorkspaceOwner())
                                <form method="POST" action="{{ route('tenant.staff.destroy', $user) }}" class="inline"
                                      onsubmit="return confirm('{{ __('tenant.staff.delete_confirm') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-medium text-red-600 hover:text-red-700">{{ __('tenant.staff.delete') }}</button>
                                </form>
                            @endunless
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-10 text-center text-slate-500">{{ __('tenant.staff.empty') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-tenant.layout>
