<div>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <div class="mb-6">
                    <h1 class="text-2xl font-semibold text-gray-900">System Settings</h1>
                    <p class="mt-1 text-sm text-gray-600">
                        Manage your application settings and configurations.
                    </p>
                </div>

                <form wire:submit="save" class="space-y-8">
                    <!-- Site Information -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Site Information</h3>
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <label for="site_name" class="block text-sm font-medium text-gray-700">Site Name</label>
                                <input type="text" wire:model="settings.site_name" id="site_name"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                @error('settings.site_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="site_description" class="block text-sm font-medium text-gray-700">Site Description</label>
                                <textarea wire:model="settings.site_description" id="site_description" rows="3"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"></textarea>
                                @error('settings.site_description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Contact Information</h3>
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <label for="contact_email" class="block text-sm font-medium text-gray-700">Contact Email</label>
                                <input type="email" wire:model="settings.contact_email" id="contact_email"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                @error('settings.contact_email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="support_phone" class="block text-sm font-medium text-gray-700">Support Phone</label>
                                <input type="text" wire:model="settings.support_phone" id="support_phone"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                @error('settings.support_phone') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- System Settings -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">System Settings</h3>
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <label for="session_lifetime" class="block text-sm font-medium text-gray-700">Session Lifetime (minutes)</label>
                                <input type="number" wire:model="settings.session_lifetime" id="session_lifetime"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                @error('settings.session_lifetime') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="max_login_attempts" class="block text-sm font-medium text-gray-700">Max Login Attempts</label>
                                <input type="number" wire:model="settings.max_login_attempts" id="max_login_attempts"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                @error('settings.max_login_attempts') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="password_expiry_days" class="block text-sm font-medium text-gray-700">Password Expiry (days)</label>
                                <input type="number" wire:model="settings.password_expiry_days" id="password_expiry_days"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                @error('settings.password_expiry_days') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="default_role" class="block text-sm font-medium text-gray-700">Default User Role</label>
                                <select wire:model="settings.default_role" id="default_role"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                    <option value="user">User</option>
                                    <option value="editor">Editor</option>
                                    <option value="admin">Admin</option>
                                </select>
                                @error('settings.default_role') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Toggles -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">System Toggles</h3>
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <input type="checkbox" wire:model="settings.maintenance_mode" id="maintenance_mode"
                                    class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <label for="maintenance_mode" class="ml-2 block text-sm text-gray-700">
                                    Maintenance Mode
                                </label>
                            </div>

                            <div class="flex items-center">
                                <input type="checkbox" wire:model="settings.enable_registrations" id="enable_registrations"
                                    class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <label for="enable_registrations" class="ml-2 block text-sm text-gray-700">
                                    Enable User Registrations
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Save Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:initialized', () => {
            @this.on('settings-saved', () => {
                // Show notification
                window.dispatchEvent(new CustomEvent('notify', {
                    detail: {
                        type: 'success',
                        message: 'Settings saved successfully!'
                    }
                }));
            });
        });
    </script>
</div>
