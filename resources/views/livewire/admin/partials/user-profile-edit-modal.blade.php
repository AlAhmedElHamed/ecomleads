<x-dialog-modal wire:model.live="showEditModal">
    <x-slot name="title">
        {{ __('Edit User Profile') }}
    </x-slot>

    <x-slot name="content">
        <div class="space-y-6">
            <!-- Profile Photo -->
            <div>
                <label class="block text-sm font-medium text-gray-700">
                    {{ __('Photo') }}
                </label>
                <div class="mt-2 flex items-center">
                    <div class="h-12 w-12 flex-shrink-0 overflow-hidden rounded-full">
                        @if ($photo)
                            <img src="{{ $photo->temporaryUrl() }}" class="h-full w-full object-cover">
                        @else
                            <img src="{{ optional($selectedUser)->profile_photo_url }}" class="h-full w-full object-cover">
                        @endif
                    </div>
                    <div class="ml-4">
                        <input
                            type="file"
                            wire:model="photo"
                            class="hidden"
                            id="photo"
                            accept="image/*"
                        >
                        <label
                            for="photo"
                            class="rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                        >
                            {{ __('Change') }}
                        </label>
                    </div>
                </div>
                <x-input-error for="photo" class="mt-2" />
            </div>

            <!-- Basic Information -->
            <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                <div class="sm:col-span-3">
                    <x-label for="name" value="{{ __('Name') }}" />
                    <x-input
                        id="name"
                        type="text"
                        class="mt-1 block w-full"
                        wire:model="state.name"
                    />
                    <x-input-error for="state.name" class="mt-2" />
                </div>

                <div class="sm:col-span-3">
                    <x-label for="email" value="{{ __('Email') }}" />
                    <x-input
                        id="email"
                        type="email"
                        class="mt-1 block w-full"
                        wire:model="state.email"
                    />
                    <x-input-error for="state.email" class="mt-2" />
                </div>

                <div class="sm:col-span-3">
                    <x-label for="phone" value="{{ __('Phone') }}" />
                    <x-input
                        id="phone"
                        type="tel"
                        class="mt-1 block w-full"
                        wire:model="state.phone"
                    />
                    <x-input-error for="state.phone" class="mt-2" />
                </div>

                <div class="sm:col-span-3">
                    <x-label for="timezone" value="{{ __('Timezone') }}" />
                    <select
                        id="timezone"
                        wire:model="state.timezone"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    >
                        @foreach($timezoneOptions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error for="state.timezone" class="mt-2" />
                </div>

                <div class="sm:col-span-3">
                    <x-label for="language" value="{{ __('Language') }}" />
                    <select
                        id="language"
                        wire:model="state.language"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    >
                        @foreach($languageOptions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error for="state.language" class="mt-2" />
                </div>
            </div>

            <!-- Roles -->
            <div>
                <x-label value="{{ __('Roles') }}" />
                <div class="mt-2 space-y-2">
                    @foreach($availableRoles as $role)
                        <label class="inline-flex items-center mr-4">
                            <input
                                type="checkbox"
                                wire:model="roles"
                                value="{{ $role->name }}"
                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                @if($role->name === 'super-admin' && !auth()->user()->hasRole('super-admin')) disabled @endif
                            >
                            <span class="ml-2 text-sm text-gray-600">{{ $role->name }}</span>
                        </label>
                    @endforeach
                </div>
                <x-input-error for="roles" class="mt-2" />
            </div>

            <!-- Password -->
            <div>
                <x-label for="password" value="{{ __('New Password') }}" />
                <x-input
                    id="password"
                    type="password"
                    class="mt-1 block w-full"
                    wire:model="password"
                    autocomplete="new-password"
                />
                <x-input-error for="password" class="mt-2" />
                <p class="mt-1 text-sm text-gray-500">
                    {{ __('Leave blank to keep current password') }}
                </p>
            </div>

            <div>
                <x-label for="password_confirmation" value="{{ __('Confirm Password') }}" />
                <x-input
                    id="password_confirmation"
                    type="password"
                    class="mt-1 block w-full"
                    wire:model="password_confirmation"
                    autocomplete="new-password"
                />
            </div>

            <!-- Notification Preferences -->
            <div>
                <x-label value="{{ __('Notification Preferences') }}" />
                <div class="mt-2 space-y-2">
                    <label class="inline-flex items-center">
                        <input
                            type="checkbox"
                            wire:model="state.notification_preferences.email"
                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                        >
                        <span class="ml-2 text-sm text-gray-600">{{ __('Email Notifications') }}</span>
                    </label>
                    <label class="inline-flex items-center ml-6">
                        <input
                            type="checkbox"
                            wire:model="state.notification_preferences.push"
                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                        >
                        <span class="ml-2 text-sm text-gray-600">{{ __('Push Notifications') }}</span>
                    </label>
                </div>
            </div>
        </div>
    </x-slot>

    <x-slot name="footer">
        <x-secondary-button wire:click="$set('showEditModal', false)" wire:loading.attr="disabled">
            {{ __('Cancel') }}
        </x-secondary-button>

        <x-button class="ml-3" wire:click="updateUser" wire:loading.attr="disabled">
            {{ __('Save') }}
        </x-button>
    </x-slot>
</x-dialog-modal>
