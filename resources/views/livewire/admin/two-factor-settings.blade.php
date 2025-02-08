<div>
    <!-- Header -->
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-base font-semibold leading-6 text-gray-900">{{ __('Two-Factor Authentication') }}</h1>
            <p class="mt-2 text-sm text-gray-700">{{ __('Manage two-factor authentication settings and user enrollment.') }}</p>
        </div>
    </div>

    <!-- Global Settings -->
    <div class="mt-8">
        <div class="divide-y divide-gray-200 overflow-hidden rounded-lg bg-white shadow">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">{{ __('Global Settings') }}</h3>
                
                <div class="mt-4 max-w-xl space-y-6">
                    <div>
                        <label class="flex items-center">
                            <input
                                type="checkbox"
                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                wire:model="settings.enforce_2fa_admin"
                            >
                            <span class="ml-2">{{ __('Enforce 2FA for Admin Users') }}</span>
                        </label>
                        <p class="mt-1 text-sm text-gray-500">
                            {{ __('Require all users with admin privileges to enable two-factor authentication.') }}
                        </p>
                    </div>

                    <div>
                        <label class="flex items-center">
                            <input
                                type="checkbox"
                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                wire:model="settings.enforce_2fa_all"
                            >
                            <span class="ml-2">{{ __('Enforce 2FA for All Users') }}</span>
                        </label>
                        <p class="mt-1 text-sm text-gray-500">
                            {{ __('Require all users to enable two-factor authentication.') }}
                        </p>
                    </div>

                    <div>
                        <label for="grace_period" class="block text-sm font-medium leading-6 text-gray-900">
                            {{ __('Grace Period') }}
                        </label>
                        <div class="mt-2 flex rounded-md shadow-sm">
                            <input
                                type="number"
                                id="grace_period"
                                wire:model="settings.grace_period_days"
                                class="block w-full rounded-none rounded-l-md border-0 py-1.5 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                                min="1"
                                max="30"
                            >
                            <span class="inline-flex items-center rounded-r-md border border-l-0 border-gray-300 px-3 text-gray-500 sm:text-sm">
                                {{ __('days') }}
                            </span>
                        </div>
                        <p class="mt-2 text-sm text-gray-500">
                            {{ __('Number of days users have to enable 2FA after enforcement is enabled.') }}
                        </p>
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button
                        wire:click="saveSettings"
                        type="button"
                        class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                    >
                        {{ __('Save Settings') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- User List -->
    <div class="mt-8">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h3 class="text-base font-semibold leading-6 text-gray-900">{{ __('User 2FA Status') }}</h3>
                <p class="mt-2 text-sm text-gray-700">
                    {{ __('View and manage two-factor authentication status for all users.') }}
                </p>
            </div>
        </div>

        <div class="mt-4">
            <div class="flex items-center">
                <x-input
                    type="search"
                    wire:model.live.debounce.300ms="search"
                    placeholder="{{ __('Search users...') }}"
                    class="block w-full sm:w-96"
                />
            </div>
        </div>

        <div class="mt-4 flow-root">
            <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                    <table class="min-w-full divide-y divide-gray-300">
                        <thead>
                            <tr>
                                <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">
                                    {{ __('User') }}
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    {{ __('Role') }}
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    {{ __('Status') }}
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    {{ __('Enabled At') }}
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    {{ __('Required By') }}
                                </th>
                                <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-0">
                                    <span class="sr-only">{{ __('Actions') }}</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($users as $user)
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-0">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 flex-shrink-0">
                                                <img class="h-10 w-10 rounded-full" src="{{ $user->profile_photo_url }}" alt="">
                                            </div>
                                            <div class="ml-4">
                                                <div class="font-medium text-gray-900">{{ $user->name }}</div>
                                                <div class="text-gray-500">{{ $user->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        {{ $user->roles_count ? __(':count roles', ['count' => $user->roles_count]) : __('No roles') }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm">
                                        @if($user->two_factor_confirmed_at)
                                            <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">
                                                {{ __('Enabled') }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">
                                                {{ __('Disabled') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        {{ $user->two_factor_confirmed_at?->diffForHumans() ?? __('Never') }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        @if($user->two_factor_required_at)
                                            <span class="text-red-600">
                                                {{ $user->two_factor_required_at->diffForHumans() }}
                                            </span>
                                        @else
                                            {{ __('Not required') }}
                                        @endif
                                    </td>
                                    <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-0">
                                        @if($user->two_factor_confirmed_at)
                                            <button
                                                wire:click="confirmDisable({{ $user->id }})"
                                                type="button"
                                                class="text-red-600 hover:text-red-900"
                                            >
                                                {{ __('Disable') }}
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-3 py-4 text-sm text-gray-500 text-center">
                                        {{ __('No users found.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-4">
                {{ $users->links() }}
            </div>
        </div>
    </div>

    <!-- Disable 2FA Confirmation Modal -->
    <x-dialog-modal wire:model.live="showDisableModal">
        <x-slot name="title">
            {{ __('Disable Two-Factor Authentication') }}
        </x-slot>

        <x-slot name="content">
            <div class="text-sm text-gray-600">
                {{ __('Are you sure you want to disable two-factor authentication for this user? This will immediately remove their 2FA protection.') }}
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$set('showDisableModal', false)" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-danger-button class="ml-3" wire:click="disable2FA" wire:loading.attr="disabled">
                {{ __('Disable') }}
            </x-danger-button>
        </x-slot>
    </x-dialog-modal>
</div>
