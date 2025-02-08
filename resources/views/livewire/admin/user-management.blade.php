<div class="bg-gray-50 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">User Management</h2>
                <p class="mt-1 text-sm text-gray-500">Manage users, roles, and permissions</p>
            </div>
            <div class="flex items-center space-x-4">
                <button wire:click="$toggle('showFilters')" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                    <x-heroicon-o-funnel class="-ml-1 mr-2 h-5 w-5 text-gray-500" />
                    Filters
                </button>
                <button wire:click="$toggle('showCreateModal')" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
                    <x-heroicon-o-plus class="-ml-1 mr-2 h-5 w-5" />
                    Add User
                </button>
            </div>
        </div>

        <!-- Filters -->
        <div x-show="$wire.showFilters" x-transition class="mt-4 bg-white shadow rounded-lg p-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700">Search</label>
                    <div class="mt-1">
                        <input type="text" wire:model.debounce.300ms="search" id="search" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md" placeholder="Search users...">
                    </div>
                </div>
                <div>
                    <label for="roleFilter" class="block text-sm font-medium text-gray-700">Role</label>
                    <select wire:model="roleFilter" id="roleFilter" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="">All Roles</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="teamFilter" class="block text-sm font-medium text-gray-700">Team</label>
                    <select wire:model="teamFilter" id="teamFilter" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="">All Teams</option>
                        @foreach($teams as $team)
                            <option value="{{ $team->id }}">{{ $team->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="statusFilter" class="block text-sm font-medium text-gray-700">Status</label>
                    <select wire:model="statusFilter" id="statusFilter" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Users Table -->
        <div class="mt-4 bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="flex flex-col">
                <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                        <div class="overflow-hidden border-b border-gray-200">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            <div class="flex items-center">
                                                <input type="checkbox" wire:model="selectAll" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer" wire:click="sortBy('name')">
                                            <div class="flex items-center">
                                                Name
                                                @if($sortField === 'name')
                                                    <x-heroicon-s-chevron-{{ $sortDirection === 'asc' ? 'up' : 'down' }} class="ml-2 h-4 w-4" />
                                                @endif
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer" wire:click="sortBy('email')">
                                            <div class="flex items-center">
                                                Email
                                                @if($sortField === 'email')
                                                    <x-heroicon-s-chevron-{{ $sortDirection === 'asc' ? 'up' : 'down' }} class="ml-2 h-4 w-4" />
                                                @endif
                                            </div>
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Team</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($users as $user)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <input type="checkbox" wire:model="selectedUsers" value="{{ $user->id }}" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="h-10 w-10 flex-shrink-0">
                                                    <img class="h-10 w-10 rounded-full" src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}">
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $user->email }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @foreach($user->roles as $role)
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                                    {{ $role->name }}
                                                </span>
                                            @endforeach
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @foreach($user->teams as $team)
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                    {{ $team->name }}
                                                </span>
                                            @endforeach
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <button wire:click="toggleUserStatus({{ $user->id }})" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $user->is_active ? 'Active' : 'Inactive' }}
                                            </button>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <div class="flex space-x-2">
                                                <button wire:click="editUser({{ $user->id }})" class="text-indigo-600 hover:text-indigo-900">
                                                    <x-heroicon-o-pencil class="h-5 w-5" />
                                                </button>
                                                <button wire:click="sendPasswordReset({{ $user->id }})" class="text-blue-600 hover:text-blue-900">
                                                    <x-heroicon-o-key class="h-5 w-5" />
                                                </button>
                                                <button wire:click="confirmUserDeletion({{ $user->id }})" class="text-red-600 hover:text-red-900">
                                                    <x-heroicon-o-trash class="h-5 w-5" />
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                            No users found.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="px-4 py-3 bg-gray-50 border-t border-gray-200 sm:px-6">
                {{ $users->links() }}
            </div>
        </div>
    </div>

    <!-- Create User Modal -->
    <x-dialog-modal wire:model="showCreateModal">
        <x-slot name="title">Create New User</x-slot>
        <x-slot name="content">
            <div class="space-y-4">
                <div>
                    <x-label for="name" value="Name" />
                    <x-input id="name" type="text" class="mt-1 block w-full" wire:model="name" />
                    <x-input-error for="name" class="mt-2" />
                </div>

                <div>
                    <x-label for="email" value="Email" />
                    <x-input id="email" type="email" class="mt-1 block w-full" wire:model="email" />
                    <x-input-error for="email" class="mt-2" />
                </div>

                <div>
                    <x-label for="role" value="Role" />
                    <x-select id="role" class="mt-1 block w-full" wire:model="role">
                        <option value="">Select Role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                        @endforeach
                    </x-select>
                    <x-input-error for="role" class="mt-2" />
                </div>

                <div>
                    <x-label for="team" value="Team" />
                    <x-select id="team" class="mt-1 block w-full" wire:model="team">
                        <option value="">Select Team</option>
                        @foreach($teams as $team)
                            <option value="{{ $team->id }}">{{ $team->name }}</option>
                        @endforeach
                    </x-select>
                    <x-input-error for="team" class="mt-2" />
                </div>

                <div>
                    <x-label for="password" value="Password" />
                    <x-input id="password" type="password" class="mt-1 block w-full" wire:model="password" />
                    <x-input-error for="password" class="mt-2" />
                </div>

                <div>
                    <x-label for="password_confirmation" value="Confirm Password" />
                    <x-input id="password_confirmation" type="password" class="mt-1 block w-full" wire:model="password_confirmation" />
                </div>

                <div class="flex items-center">
                    <x-checkbox id="isActive" wire:model="isActive" />
                    <x-label for="isActive" value="Active" class="ml-2" />
                </div>
            </div>
        </x-slot>
        <x-slot name="footer">
            <x-secondary-button wire:click="$toggle('showCreateModal')" wire:loading.attr="disabled">Cancel</x-secondary-button>
            <x-button class="ml-3" wire:click="createUser" wire:loading.attr="disabled">Create</x-button>
        </x-slot>
    </x-dialog-modal>

    <!-- Edit User Modal -->
    <x-dialog-modal wire:model="showEditModal">
        <x-slot name="title">Edit User</x-slot>
        <x-slot name="content">
            <div class="space-y-4">
                <div>
                    <x-label for="name" value="Name" />
                    <x-input id="name" type="text" class="mt-1 block w-full" wire:model="name" />
                    <x-input-error for="name" class="mt-2" />
                </div>

                <div>
                    <x-label for="email" value="Email" />
                    <x-input id="email" type="email" class="mt-1 block w-full" wire:model="email" />
                    <x-input-error for="email" class="mt-2" />
                </div>

                <div>
                    <x-label for="role" value="Role" />
                    <x-select id="role" class="mt-1 block w-full" wire:model="role">
                        <option value="">Select Role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                        @endforeach
                    </x-select>
                    <x-input-error for="role" class="mt-2" />
                </div>

                <div>
                    <x-label for="team" value="Team" />
                    <x-select id="team" class="mt-1 block w-full" wire:model="team">
                        <option value="">Select Team</option>
                        @foreach($teams as $team)
                            <option value="{{ $team->id }}">{{ $team->name }}</option>
                        @endforeach
                    </x-select>
                    <x-input-error for="team" class="mt-2" />
                </div>

                <div>
                    <x-label for="password" value="New Password (optional)" />
                    <x-input id="password" type="password" class="mt-1 block w-full" wire:model="password" />
                    <x-input-error for="password" class="mt-2" />
                </div>

                <div>
                    <x-label for="password_confirmation" value="Confirm New Password" />
                    <x-input id="password_confirmation" type="password" class="mt-1 block w-full" wire:model="password_confirmation" />
                </div>

                <div class="flex items-center">
                    <x-checkbox id="isActive" wire:model="isActive" />
                    <x-label for="isActive" value="Active" class="ml-2" />
                </div>
            </div>
        </x-slot>
        <x-slot name="footer">
            <x-secondary-button wire:click="$toggle('showEditModal')" wire:loading.attr="disabled">Cancel</x-secondary-button>
            <x-button class="ml-3" wire:click="updateUser" wire:loading.attr="disabled">Update</x-button>
        </x-slot>
    </x-dialog-modal>

    <!-- Delete User Modal -->
    <x-confirmation-modal wire:model="showDeleteModal">
        <x-slot name="title">Delete User</x-slot>
        <x-slot name="content">Are you sure you want to delete this user? This action cannot be undone.</x-slot>
        <x-slot name="footer">
            <x-secondary-button wire:click="$toggle('showDeleteModal')" wire:loading.attr="disabled">Cancel</x-secondary-button>
            <x-danger-button class="ml-3" wire:click="deleteUser" wire:loading.attr="disabled">Delete</x-danger-button>
        </x-slot>
    </x-confirmation-modal>

    <!-- Flash Message -->
    <div x-data="{ show: false }"
         x-show="show"
         x-init="@this.on('notify', () => { show = true; setTimeout(() => { show = false }, 2500); })"
         x-transition.opacity.out.duration.1500ms
         style="display: none;"
         class="fixed bottom-0 right-0 m-6 p-4">
        <div class="rounded-lg bg-green-50 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <x-heroicon-s-check-circle class="h-5 w-5 text-green-400" />
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800">{{ session('message') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
