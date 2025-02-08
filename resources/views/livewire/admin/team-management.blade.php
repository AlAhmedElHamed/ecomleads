<div>
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-base font-semibold leading-6 text-gray-900">{{ __('Team Management') }}</h1>
            <p class="mt-2 text-sm text-gray-700">{{ __('Manage teams, their roles, and permissions across the platform.') }}</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
            <button
                wire:click="createTeam"
                type="button"
                class="block rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
            >
                {{ __('Add Team') }}
            </button>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="mt-8 flex flex-col sm:flex-row gap-4">
        <div class="sm:w-64">
            <label for="search" class="sr-only">{{ __('Search teams') }}</label>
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
                    placeholder="{{ __('Search teams...') }}"
                >
            </div>
        </div>
    </div>

    <!-- Teams Table -->
    <div class="mt-8 flow-root">
        <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
                    <table class="min-w-full divide-y divide-gray-300">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">
                                    <button wire:click="sortBy('name')" class="group inline-flex">
                                        {{ __('Team Name') }}
                                        <span class="ml-2 flex-none rounded text-gray-400 group-hover:visible group-focus:visible">
                                            @if($sortField === 'name')
                                                <x-icon name="{{ $sortDirection === 'asc' ? 'chevron-up' : 'chevron-down' }}" class="h-5 w-5"/>
                                            @else
                                                <x-icon name="chevron-up" class="h-5 w-5"/>
                                            @endif
                                        </span>
                                    </button>
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    {{ __('Owner') }}
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    {{ __('Members') }}
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    {{ __('Roles') }}
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    {{ __('Status') }}
                                </th>
                                <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                    <span class="sr-only">{{ __('Actions') }}</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($teams as $team)
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">
                                        {{ $team->name }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        {{ $team->owner->name }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        {{ $team->users_count }}
                                    </td>
                                    <td class="px-3 py-4 text-sm text-gray-500">
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($team->roles as $role)
                                                <span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800">
                                                    {{ $role->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        <span @class([
                                            'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                            'bg-green-100 text-green-800' => $team->status === 'active',
                                            'bg-yellow-100 text-yellow-800' => $team->status === 'inactive',
                                            'bg-red-100 text-red-800' => $team->status === 'suspended',
                                        ])>
                                            {{ ucfirst($team->status) }}
                                        </span>
                                    </td>
                                    <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                        <div class="flex justify-end gap-2">
                                            <button
                                                wire:click="editTeam({{ $team->id }})"
                                                class="text-indigo-600 hover:text-indigo-900"
                                            >
                                                {{ __('Edit') }}
                                            </button>
                                            <button
                                                wire:click="showRoleManager({{ $team->id }})"
                                                class="text-blue-600 hover:text-blue-900"
                                            >
                                                {{ __('Roles') }}
                                            </button>
                                            <button
                                                wire:click="toggleTeamStatus({{ $team->id }})"
                                                @class([
                                                    'hover:text-gray-900',
                                                    'text-green-600' => $team->status !== 'active',
                                                    'text-red-600' => $team->status === 'active',
                                                ])
                                            >
                                                {{ $team->status === 'active' ? __('Deactivate') : __('Activate') }}
                                            </button>
                                            <button
                                                wire:click="confirmTeamDeletion({{ $team->id }})"
                                                class="text-red-600 hover:text-red-900"
                                            >
                                                {{ __('Delete') }}
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-3 py-4 text-sm text-gray-500 text-center">
                                        {{ __('No teams found.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-4">
            {{ $teams->links() }}
        </div>
    </div>

    <!-- Team Edit Modal -->
    <x-dialog-modal wire:model.live="editingTeam">
        <x-slot name="title">
            {{ isset($editingTeam->id) ? __('Edit Team') : __('Create Team') }}
        </x-slot>

        <x-slot name="content">
            <div class="space-y-6">
                <div>
                    <x-label for="name" value="{{ __('Team Name') }}" />
                    <x-input
                        id="name"
                        type="text"
                        class="mt-1 block w-full"
                        wire:model="state.name"
                    />
                    <x-input-error for="state.name" class="mt-2" />
                </div>

                <div>
                    <x-label for="email" value="{{ __('Team Email') }}" />
                    <x-input
                        id="email"
                        type="email"
                        class="mt-1 block w-full"
                        wire:model="state.email"
                    />
                    <x-input-error for="state.email" class="mt-2" />
                </div>

                <div>
                    <x-label for="owner_id" value="{{ __('Team Owner') }}" />
                    <select
                        id="owner_id"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        wire:model="state.owner_id"
                    >
                        <option value="">{{ __('Select Owner') }}</option>
                        @foreach(\App\Models\User::orderBy('name')->get() as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error for="state.owner_id" class="mt-2" />
                </div>

                <div>
                    <x-label for="status" value="{{ __('Status') }}" />
                    <select
                        id="status"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        wire:model="state.status"
                    >
                        <option value="active">{{ __('Active') }}</option>
                        <option value="inactive">{{ __('Inactive') }}</option>
                        <option value="suspended">{{ __('Suspended') }}</option>
                    </select>
                    <x-input-error for="state.status" class="mt-2" />
                </div>

                <div>
                    <x-label value="{{ __('Team Roles') }}" />
                    <div class="mt-2 space-y-2">
                        @foreach($teamRoles as $role)
                            <label class="inline-flex items-center">
                                <input
                                    type="checkbox"
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                    wire:model="selectedRoles"
                                    value="{{ $role['id'] }}"
                                >
                                <span class="ml-2 text-sm text-gray-600">{{ $role['name'] }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$set('editingTeam', null)" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button class="ml-3" wire:click="saveTeam" wire:loading.attr="disabled">
                {{ __('Save') }}
            </x-button>
        </x-slot>
    </x-dialog-modal>

    <!-- Delete Team Confirmation Modal -->
    <x-confirmation-modal wire:model.live="confirmingTeamDeletion">
        <x-slot name="title">
            {{ __('Delete Team') }}
        </x-slot>

        <x-slot name="content">
            {{ __('Are you sure you want to delete this team? All team data will be permanently archived. This action cannot be undone.') }}
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$set('confirmingTeamDeletion', false)" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-danger-button class="ml-3" wire:click="deleteTeam" wire:loading.attr="disabled">
                {{ __('Delete Team') }}
            </x-danger-button>
        </x-slot>
    </x-confirmation-modal>

    <!-- Role Management Modal -->
    <x-dialog-modal wire:model.live="showRoleModal">
        <x-slot name="title">
            {{ __('Manage Team Roles') }}
        </x-slot>

        <x-slot name="content">
            <div class="space-y-6">
                <div class="space-y-2">
                    @foreach($teamRoles as $role)
                        <div class="flex items-start">
                            <div class="flex items-center h-5">
                                <input
                                    type="checkbox"
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                    wire:model="selectedRoles"
                                    value="{{ $role['id'] }}"
                                >
                            </div>
                            <div class="ml-3 text-sm">
                                <label class="font-medium text-gray-700">{{ $role['name'] }}</label>
                                <p class="text-gray-500">{{ $role['description'] }}</p>
                                @if(!empty($role['permissions']))
                                    <div class="mt-1 flex flex-wrap gap-1">
                                        @foreach($teamPermissions as $permission)
                                            @if(in_array($permission['id'], $role['permissions']))
                                                <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-800">
                                                    {{ $permission['name'] }}
                                                </span>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$set('showRoleModal', false)" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button class="ml-3" wire:click="updateTeamRoles" wire:loading.attr="disabled">
                {{ __('Save') }}
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
