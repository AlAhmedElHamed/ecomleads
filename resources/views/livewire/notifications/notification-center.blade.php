<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white shadow rounded-lg">
        <!-- Header -->
        <div class="px-4 py-5 sm:px-6 flex justify-between items-center">
            <div>
                <h3 class="text-lg leading-6 font-medium text-gray-900">Notifications</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Manage your notifications and preferences</p>
            </div>
            <div class="flex space-x-4">
                <button wire:click="markAllAsRead" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Mark All as Read
                </button>
                <button wire:click="$toggle('showPreferences')" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Preferences
                </button>
            </div>
        </div>

        <!-- Filters -->
        <div class="px-4 py-5 sm:px-6 border-t border-gray-200 space-y-4">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Type</label>
                    <select wire:model.live="selectedType" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="all">All Types</option>
                        <option value="system">System</option>
                        <option value="security">Security</option>
                        <option value="updates">Updates</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Date Range</label>
                    <select wire:model.live="dateRange" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="all">All Time</option>
                        <option value="today">Today</option>
                        <option value="week">Last 7 Days</option>
                        <option value="month">Last 30 Days</option>
                        <option value="custom">Custom Range</option>
                    </select>
                </div>

                <div class="flex items-end">
                    <label class="flex items-center">
                        <input type="checkbox" wire:model.live="unreadOnly" class="form-checkbox h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <span class="ml-2 text-sm text-gray-600">Show Unread Only</span>
                    </label>
                </div>
            </div>

            @if($dateRange === 'custom')
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Start Date</label>
                        <input type="date" wire:model.live="customStartDate" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">End Date</label>
                        <input type="date" wire:model.live="customEndDate" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    </div>
                </div>
            @endif
        </div>

        <!-- Notifications List -->
        <div class="border-t border-gray-200 divide-y divide-gray-200">
            @forelse($notifications as $notification)
                <div wire:key="notification-{{ $notification->id }}" class="p-4 sm:px-6 hover:bg-gray-50 {{ $notification->read_at ? 'bg-white' : 'bg-gray-50' }}">
                    <div class="flex items-center justify-between">
                        <div class="flex-1 min-w-0">
                            <h4 class="text-sm font-medium text-gray-900">
                                {{ $notification->title }}
                            </h4>
                            <p class="mt-1 text-sm text-gray-500">
                                {{ $notification->body }}
                            </p>
                            <div class="mt-2 flex items-center space-x-4 text-xs text-gray-500">
                                <span>{{ $notification->created_at->diffForHumans() }}</span>
                                <span>{{ ucfirst($notification->type) }}</span>
                                <span>{{ ucfirst($notification->channel) }}</span>
                            </div>
                        </div>
                        <div class="ml-4 flex-shrink-0">
                            @unless($notification->read_at)
                                <button wire:click="markAsRead('{{ $notification->id }}')" class="text-sm text-indigo-600 hover:text-indigo-900">
                                    Mark as Read
                                </button>
                            @endunless
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-4 sm:px-6 text-center text-gray-500">
                    No notifications found.
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="px-4 py-3 border-t border-gray-200 sm:px-6">
            {{ $notifications->links() }}
        </div>
    </div>

    <!-- Preferences Modal -->
    @if($showPreferences)
        <div class="fixed z-10 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                    <div>
                        <div class="mt-3 text-center sm:mt-5">
                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                Notification Preferences
                            </h3>
                        </div>
                    </div>

                    <div class="mt-5 space-y-6">
                        @foreach($preferences as $type => $settings)
                            <div class="border-t border-gray-200 pt-4">
                                <div class="flex items-center justify-between">
                                    <h4 class="text-sm font-medium text-gray-900">{{ ucfirst($type) }}</h4>
                                    <button type="button" class="ml-4 relative inline-flex flex-shrink-0 h-6 w-11 border-2 border-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 {{ $settings['enabled'] ? 'bg-indigo-600' : 'bg-gray-200' }}" role="switch" aria-checked="{{ $settings['enabled'] ? 'true' : 'false' }}" wire:click="$set('preferences.{{ $type }}.enabled', {{ !$settings['enabled'] }})">
                                        <span aria-hidden="true" class="pointer-events-none inline-block h-5 w-5 rounded-full bg-white shadow transform ring-0 transition ease-in-out duration-200 {{ $settings['enabled'] ? 'translate-x-5' : 'translate-x-0' }}"></span>
                                    </button>
                                </div>

                                <div class="mt-4 space-y-4">
                                    <div>
                                        <label class="text-sm font-medium text-gray-700">Channels</label>
                                        <div class="mt-2 space-y-2">
                                            @foreach(['database', 'mail', 'slack', 'sms'] as $channel)
                                                <label class="inline-flex items-center mr-4">
                                                    <input type="checkbox" wire:model.live="preferences.{{ $type }}.channels" value="{{ $channel }}" class="form-checkbox h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" {{ !$settings['enabled'] ? 'disabled' : '' }}>
                                                    <span class="ml-2 text-sm text-gray-600">{{ ucfirst($channel) }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-5 sm:mt-6 sm:grid sm:grid-cols-2 sm:gap-3 sm:grid-flow-row-dense">
                        <button type="button" wire:click="savePreferences" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:col-start-2 sm:text-sm">
                            Save Changes
                        </button>
                        <button type="button" wire:click="$set('showPreferences', false)" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:col-start-1 sm:text-sm">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
