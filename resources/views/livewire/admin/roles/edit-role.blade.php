<div class="bg-gray-50 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Edit Role</h2>
            <p class="mt-1 text-sm text-gray-500">Modify role information and permissions</p>
        </div>

        <!-- Form -->
        <form wire:submit="save" class="mt-6 space-y-6 bg-white shadow px-4 py-5 sm:rounded-lg sm:p-6">
            <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                <!-- Name -->
                <div class="sm:col-span-4">
                    <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                    <div class="mt-1">
                        <input type="text" wire:model="name" id="name" @if(in_array($role->name, ['admin', 'team_owner'])) disabled @endif
                            class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md 
                            @if(in_array($role->name, ['admin', 'team_owner'])) bg-gray-100 cursor-not-allowed @endif">
                    </div>
                    @if(in_array($role->name, ['admin', 'team_owner']))
                        <p class="mt-2 text-sm text-gray-500">System role names cannot be modified.</p>
                    @endif
                    @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Description -->
                <div class="sm:col-span-6">
                    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                    <div class="mt-1">
                        <textarea wire:model="description" id="description" rows="3" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border border-gray-300 rounded-md"></textarea>
                    </div>
                    @error('description') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Level -->
                <div class="sm:col-span-2">
                    <label for="level" class="block text-sm font-medium text-gray-700">Level</label>
                    <div class="mt-1">
                        <input type="number" wire:model="level" id="level" min="0" max="100" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
                    </div>
                    <p class="mt-2 text-sm text-gray-500">Role level (0-100). Higher levels have more permissions.</p>
                    @error('level') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Permissions -->
                <div class="sm:col-span-6">
                    <label class="block text-sm font-medium text-gray-700">Permissions</label>
                    <div class="mt-4 space-y-6">
                        @foreach(\App\Models\Role::getAllPermissions() as $group => $permissions)
                            <div>
                                <h4 class="text-sm font-medium text-gray-900 capitalize">{{ $group }}</h4>
                                <div class="mt-2 grid grid-cols-1 gap-y-2 sm:grid-cols-2 lg:grid-cols-3">
                                    @foreach($permissions as $permission => $label)
                                        <div class="relative flex items-start">
                                            <div class="flex h-5 items-center">
                                                <input type="checkbox" wire:model="selectedPermissions" value="{{ $permission }}" 
                                                    @if(in_array($role->name, ['admin', 'team_owner'])) disabled @endif
                                                    class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 
                                                    @if(in_array($role->name, ['admin', 'team_owner'])) opacity-50 cursor-not-allowed @endif">
                                            </div>
                                            <div class="ml-3 text-sm">
                                                <label class="font-medium text-gray-700">{{ $label }}</label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if(in_array($role->name, ['admin', 'team_owner']))
                        <p class="mt-2 text-sm text-gray-500">System role permissions cannot be modified.</p>
                    @endif
                    @error('selectedPermissions') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.roles.show', $role) }}" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Cancel
                </a>
                <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
