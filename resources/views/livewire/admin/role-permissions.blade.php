<div>
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-base font-semibold leading-6 text-gray-900">{{ __('Roles & Permissions') }}</h1>
            <p class="mt-2 text-sm text-gray-700">{{ __('Manage roles and their associated permissions across the platform.') }}</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none space-x-3">
            <button
                wire:click="createPermission"
                type="button"
                class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
            >
                <x-icon name="plus" class="h-5 w-5 mr-2"/>
                {{ __('New Permission') }}
            </button>
            <button
                wire:click="createRole"
                type="button"
                class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
            >
                <x-icon name="plus" class="h-5 w-5 mr-2"/>
                {{ __('New Role') }}
            </button>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="mt-8 flex flex-col sm:flex-row gap-4">
        <div class="sm:w-64">
            <label for="search" class="sr-only">{{ __('Search') }}</label>
            <div class="relative rounded-md shadow-sm">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                    <x-icon name="magnifying-glass" class="h-5 w-5 text-gray-400"/>
                </div>
                <input
                    wire:model.live.debounce.300ms="search"
                    type="search"
                    name="search"
                    id="search"
                    class="block w-full rounded-md border-0 py-1.5 pl-10 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                    placeholder="{{ __('Search roles...') }}"
                >
            </div>
        </div>
        <div class="sm:w-48">
            <select
                wire:model.live="filter"
                class="block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6"
            >
                <option value="">{{ __('All Guards') }}</option>
                @foreach($guards as $guard)
                    <option value="{{ $guard }}">{{ ucfirst($guard) }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Roles Table -->
    <div class="mt-8 flow-root">
        <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
                    <table class="min-w-full divide-y divide-gray-300">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">
                                    {{ __('Role Name') }}
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    {{ __('Guard') }}
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    {{ __('Level') }}
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    {{ __('Permissions') }}
                                </th>
                                <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                    <span class="sr-only">{{ __('Actions') }}</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($roles as $role)
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">
                                        {{ $role->name }}
                                        @if($role->description)
                                            <p class="mt-1 text-xs text-gray-500">{{ $role->description }}</p>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        {{ ucfirst($role->guard_name) }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        {{ $role->level }}
                                    </td>
                                    <td class="px-3 py-4 text-sm text-gray-500">
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($role->permissions as $permission)
                                                <span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800">
                                                    {{ $permission->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                        <div class="flex justify-end gap-2">
                                            <button
                                                wire:click="editRole({{ $role->id }})"
                                                class="text-indigo-600 hover:text-indigo-900"
                                            >
                                                {{ __('Edit') }}
                                            </button>
                                            <button
                                                wire:click="deleteRole({{ $role->id }})"
                                                class="text-red-600 hover:text-red-900"
                                            >
                                                {{ __('Delete') }}
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-3 py-4 text-sm text-gray-500 text-center">
                                        {{ __('No roles found.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-4">
            {{ $roles->links() }}
        </div>
    </div>

    <!-- Role Edit Modal -->
    <x-dialog-modal wire:model.live="editingRole">
        <x-slot name="title">
            {{ isset($editingRole->id) ? __('Edit Role') : __('Create Role') }}
        </x-slot>

        <x-slot name="content">
            <div class="space-y-6">
                <div>
                    <x-label for="name" value="{{ __('Role Name') }}" />
                    <x-input
                        id="name"
                        type="text"
                        class="mt-1 block w-full"
                        wire:model="state.name"
                    />
                    <x-input-error for="state.name" class="mt-2" />
                </div>

                <div>
                    <x-label for="guard_name" value="{{ __('Guard Name') }}" />
                    <select
                        id="guard_name"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        wire:model="state.guard_name"
                    >
                        @foreach($guards as $guard)
                            <option value="{{ $guard }}">{{ ucfirst($guard) }}</option>
                        @endforeach
                    </select>
                    <x-input-error for="state.guard_name" class="mt-2" />
                </div>

                <div>
                    <x-label for="description" value="{{ __('Description') }}" />
                    <textarea
                        id="description"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        wire:model="state.description"
                        rows="3"
                    ></textarea>
                    <x-input-error for="state.description" class="mt-2" />
                </div>

                <div>
                    <x-label for="level" value="{{ __('Level') }}" />
                    <x-input
                        id="level"
                        type="number"
                        class="mt-1 block w-full"
                        wire:model="state.level"
                        min="0"
                    />
                    <x-input-error for="state.level" class="mt-2" />
                </div>

                <div>
                    <x-label value="{{ __('Permissions') }}" />
                    <div class="mt-4 grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-4">
                        @foreach($permissions as $group => $groupPermissions)
                            <div class="space-y-2">
                                <h4 class="text-sm font-medium text-gray-900">{{ ucfirst($group) }}</h4>
                                @foreach($groupPermissions as $permission)
                                    <label class="inline-flex items-center">
                                        <input
                                            type="checkbox"
                                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                            wire:model="selectedPermissions"
                                            value="{{ $permission->id }}"
                                        >
                                        <span class="ml-2 text-sm text-gray-600">{{ $permission->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$set('editingRole', null)" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button class="ml-3" wire:click="saveRole" wire:loading.attr="disabled">
                {{ __('Save') }}
            </x-button>
        </x-slot>
    </x-dialog-modal>

    <!-- Permission Modal -->
    <x-dialog-modal wire:model.live="showPermissionModal">
        <x-slot name="title">
            {{ isset($editingPermission->id) ? __('Edit Permission') : __('Create Permission') }}
        </x-slot>

        <x-slot name="content">
            <div class="space-y-6">
                <div>
                    <x-label for="permission_name" value="{{ __('Permission Name') }}" />
                    <x-input
                        id="permission_name"
                        type="text"
                        class="mt-1 block w-full"
                        wire:model="state.name"
                    />
                    <x-input-error for="state.name" class="mt-2" />
                </div>

                <div>
                    <x-label for="permission_guard_name" value="{{ __('Guard Name') }}" />
                    <select
                        id="permission_guard_name"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        wire:model="state.guard_name"
                    >
                        @foreach($guards as $guard)
                            <option value="{{ $guard }}">{{ ucfirst($guard) }}</option>
                        @endforeach
                    </select>
                    <x-input-error for="state.guard_name" class="mt-2" />
                </div>

                <div>
                    <x-label for="permission_description" value="{{ __('Description') }}" />
                    <textarea
                        id="permission_description"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        wire:model="state.description"
                        rows="3"
                    ></textarea>
                    <x-input-error for="state.description" class="mt-2" />
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$set('showPermissionModal', false)" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button class="ml-3" wire:click="savePermission" wire:loading.attr="disabled">
                {{ __('Save') }}
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
