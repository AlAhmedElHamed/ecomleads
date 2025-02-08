<div class="p-6 space-y-6" x-data="{ activeTab: 'general' }">
    <div class="border-b border-gray-200">
        <nav class="-mb-px flex space-x-8">
            <button @click="activeTab = 'general'" :class="{'border-blue-500 text-blue-600': activeTab === 'general'}" class="border-transparent text-gray-500 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                General
            </button>
            <button @click="activeTab = 'leads'" :class="{'border-blue-500 text-blue-600': activeTab === 'leads'}" class="border-transparent text-gray-500 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Leads
            </button>
            <button @click="activeTab = 'teams'" :class="{'border-blue-500 text-blue-600': activeTab === 'teams'}" class="border-transparent text-gray-500 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Teams
            </button>
        </nav>
    </div>

    <form wire:submit="save" class="space-y-6">
        <!-- General Settings -->
        <div x-show="activeTab === 'general'" class="space-y-6">
            <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                <!-- Company Logo -->
                <div class="sm:col-span-6">
                    <label class="block text-sm font-medium text-gray-700">Company Logo</label>
                    <div class="mt-1 flex items-center">
                        @if ($logo)
                            <img src="{{ $logo->temporaryUrl() }}" alt="Preview" class="h-12 w-auto">
                        @endif
                        <input type="file" wire:model="logo" class="ml-5 bg-white py-2 px-3 border border-gray-300 rounded-md shadow-sm text-sm leading-4 font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    </div>
                    @error('logo') <span class="mt-2 text-sm text-red-600">{{ $message }}</span> @enderror
                </div>

                <!-- Company Name -->
                <div class="sm:col-span-3">
                    <label class="block text-sm font-medium text-gray-700">Company Name</label>
                    <div class="mt-1">
                        <input type="text" wire:model="companyName" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                    </div>
                    @error('companyName') <span class="mt-2 text-sm text-red-600">{{ $message }}</span> @enderror
                </div>

                <!-- Support Email -->
                <div class="sm:col-span-3">
                    <label class="block text-sm font-medium text-gray-700">Support Email</label>
                    <div class="mt-1">
                        <input type="email" wire:model="supportEmail" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                    </div>
                    @error('supportEmail') <span class="mt-2 text-sm text-red-600">{{ $message }}</span> @enderror
                </div>

                <!-- Website URL -->
                <div class="sm:col-span-3">
                    <label class="block text-sm font-medium text-gray-700">Website URL</label>
                    <div class="mt-1">
                        <input type="url" wire:model="websiteUrl" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                    </div>
                    @error('websiteUrl') <span class="mt-2 text-sm text-red-600">{{ $message }}</span> @enderror
                </div>

                <!-- Time Zone -->
                <div class="sm:col-span-3">
                    <label class="block text-sm font-medium text-gray-700">Time Zone</label>
                    <div class="mt-1">
                        <select wire:model="timeZone" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                            @foreach($availableTimeZones as $tz)
                                <option value="{{ $tz }}">{{ $tz }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('timeZone') <span class="mt-2 text-sm text-red-600">{{ $message }}</span> @enderror
                </div>

                <!-- Date Format -->
                <div class="sm:col-span-3">
                    <label class="block text-sm font-medium text-gray-700">Date Format</label>
                    <div class="mt-1">
                        <select wire:model="dateFormat" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                            @foreach($availableDateFormats as $format => $example)
                                <option value="{{ $format }}">{{ $example }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('dateFormat') <span class="mt-2 text-sm text-red-600">{{ $message }}</span> @enderror
                </div>

                <!-- Items Per Page -->
                <div class="sm:col-span-3">
                    <label class="block text-sm font-medium text-gray-700">Items Per Page</label>
                    <div class="mt-1">
                        <input type="number" wire:model="itemsPerPage" min="10" max="100" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                    </div>
                    @error('itemsPerPage') <span class="mt-2 text-sm text-red-600">{{ $message }}</span> @enderror
                </div>

                <!-- Default Currency -->
                <div class="sm:col-span-3">
                    <label class="block text-sm font-medium text-gray-700">Default Currency</label>
                    <div class="mt-1">
                        <select wire:model="defaultCurrency" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                            @foreach($availableCurrencies as $code => $name)
                                <option value="{{ $code }}">{{ $name }} ({{ $code }})</option>
                            @endforeach
                        </select>
                    </div>
                    @error('defaultCurrency') <span class="mt-2 text-sm text-red-600">{{ $message }}</span> @enderror
                </div>

                <!-- Enable Notifications -->
                <div class="sm:col-span-6">
                    <div class="flex items-start">
                        <div class="flex items-center h-5">
                            <input type="checkbox" wire:model="enableNotifications" class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded">
                        </div>
                        <div class="ml-3 text-sm">
                            <label class="font-medium text-gray-700">Enable Notifications</label>
                            <p class="text-gray-500">Receive notifications for important updates and events.</p>
                        </div>
                    </div>
                    @error('enableNotifications') <span class="mt-2 text-sm text-red-600">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- Lead Settings -->
        <div x-show="activeTab === 'leads'" class="space-y-6">
            <div class="sm:col-span-6">
                <label class="block text-sm font-medium text-gray-700">Lead Statuses</label>
                <p class="mt-1 text-sm text-gray-500">Define the statuses that a lead can have in your pipeline.</p>
                <div class="mt-4 space-y-4">
                    @foreach($leadStatuses as $index => $status)
                        <div class="flex items-center space-x-4">
                            <input type="text" wire:model="leadStatuses.{{ $index }}.key" placeholder="Key" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-1/3 sm:text-sm border-gray-300 rounded-md">
                            <input type="text" wire:model="leadStatuses.{{ $index }}.value" placeholder="Display Name" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-1/3 sm:text-sm border-gray-300 rounded-md">
                            <button type="button" wire:click="removeLeadStatus({{ $index }})" class="text-red-600 hover:text-red-900">Remove</button>
                        </div>
                    @endforeach
                    <button type="button" wire:click="addLeadStatus" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Add Status
                    </button>
                </div>
                @error('leadStatuses') <span class="mt-2 text-sm text-red-600">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Team Settings -->
        <div x-show="activeTab === 'teams'" class="space-y-6">
            <div class="sm:col-span-6">
                <label class="block text-sm font-medium text-gray-700">Team Roles</label>
                <p class="mt-1 text-sm text-gray-500">Define the roles that team members can have.</p>
                <div class="mt-4 space-y-4">
                    @foreach($teamRoles as $index => $role)
                        <div class="flex items-center space-x-4">
                            <input type="text" wire:model="teamRoles.{{ $index }}.key" placeholder="Key" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-1/3 sm:text-sm border-gray-300 rounded-md">
                            <input type="text" wire:model="teamRoles.{{ $index }}.value" placeholder="Display Name" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-1/3 sm:text-sm border-gray-300 rounded-md">
                            <button type="button" wire:click="removeTeamRole({{ $index }})" class="text-red-600 hover:text-red-900">Remove</button>
                        </div>
                    @endforeach
                    <button type="button" wire:click="addTeamRole" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Add Role
                    </button>
                </div>
                @error('teamRoles') <span class="mt-2 text-sm text-red-600">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Save Button -->
        <div class="flex justify-end">
            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Save Settings
            </button>
        </div>
    </form>

    <!-- Notification -->
    <div x-data="{ show: false, message: '' }"
         x-on:settings-saved.window="show = true; message = 'Settings saved successfully!'; setTimeout(() => show = false, 3000)"
         x-show="show"
         x-transition:enter="transform ease-out duration-300 transition"
         x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
         x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed bottom-0 right-0 mb-4 mr-4 bg-green-50 p-4 rounded-lg border border-green-200"
         style="display: none;">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <p x-text="message" class="text-sm font-medium text-green-800"></p>
            </div>
        </div>
    </div>
</div>
