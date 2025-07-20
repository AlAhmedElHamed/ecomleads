<div>
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Notifications</h1>
            <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                You have {{ $unreadCount }} unread notifications
            </p>
        </div>
        <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none space-x-2">
            @if($unreadCount > 0)
                <button wire:click="markAllAsRead" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-primary hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                    Mark All as Read
                </button>
            @endif
            <button wire:click="deleteAllNotifications" wire:confirm="Are you sure you want to delete all notifications?" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                Clear All
            </button>
        </div>
    </div>

    <!-- Filters -->
    <div class="mt-4 sm:flex sm:items-center sm:justify-between">
        <div class="flex items-center space-x-4">
            <select wire:model.live="filter" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 dark:border-gray-700 dark:bg-gray-900 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm rounded-md">
                <option value="all">All Notifications</option>
                <option value="unread">Unread</option>
                <option value="read">Read</option>
            </select>
            <div class="relative rounded-md shadow-sm max-w-xs">
                <input type="text" wire:model.live.debounce.300ms="search" class="block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 pr-10 focus:border-primary focus:ring-primary sm:text-sm" placeholder="Search notifications...">
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                    <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Notifications List -->
    <div class="mt-6 bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-md">
        <ul role="list" class="divide-y divide-gray-200 dark:divide-gray-700">
            @forelse($notifications as $notification)
                <li class="relative {{ is_null($notification->read_at) ? 'bg-blue-50 dark:bg-blue-900/20' : '' }}">
                    <div class="px-4 py-4 sm:px-6">
                        <div class="flex items-center justify-between">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center">
                                    @if(is_null($notification->read_at))
                                        <div class="flex-shrink-0">
                                            <span class="inline-block h-2 w-2 rounded-full bg-blue-400"></span>
                                        </div>
                                    @endif
                                    <p class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ $notification->data['title'] ?? 'Notification' }}
                                    </p>
                                </div>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                    {{ $notification->data['message'] ?? '' }}
                                </p>
                                <div class="mt-2 flex items-center text-xs text-gray-500 dark:text-gray-400">
                                    <time datetime="{{ $notification->created_at->toISOString() }}">
                                        {{ $notification->created_at->diffForHumans() }}
                                    </time>
                                </div>
                            </div>
                            <div class="ml-4 flex items-center space-x-4">
                                @if(is_null($notification->read_at))
                                    <button wire:click="markAsRead('{{ $notification->id }}')" class="text-primary hover:text-primary/90 text-sm font-medium">
                                        Mark as Read
                                    </button>
                                @endif
                                <button wire:click="deleteNotification('{{ $notification->id }}')" wire:confirm="Are you sure you want to delete this notification?" class="text-red-600 hover:text-red-900 text-sm font-medium">
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </li>
            @empty
                <li class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                    No notifications found
                </li>
            @endforelse
        </ul>
    </div>

    <!-- Pagination -->
    @if($notifications->hasPages())
        <div class="mt-6">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
