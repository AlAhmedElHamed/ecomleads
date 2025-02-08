<div class="relative">
    <button 
        wire:click="toggleDropdown"
        class="relative p-2 text-gray-600 hover:text-gray-900 focus:outline-none"
    >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
        </svg>
        @if($unreadCount > 0)
            <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">
                {{ $unreadCount }}
            </span>
        @endif
    </button>

    @if($showDropdown)
        <div 
            class="absolute right-0 z-50 w-80 mt-2 overflow-hidden bg-white rounded-lg shadow-xl dark:bg-gray-800"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="transform opacity-0 scale-95"
            x-transition:enter-end="transform opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-75"
            x-transition:leave-start="transform opacity-100 scale-100"
            x-transition:leave-end="transform opacity-0 scale-95"
        >
            <div class="p-3 bg-gray-100 dark:bg-gray-700 border-b dark:border-gray-600">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white">
                        Notifications
                    </h3>
                    @if($unreadCount > 0)
                        <button 
                            wire:click="markAllAsRead"
                            class="text-sm text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300"
                        >
                            Mark all as read
                        </button>
                    @endif
                </div>
            </div>

            <div class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse($notifications as $notification)
                    <div class="relative flex items-start p-4 {{ $notification->read_at ? 'bg-white' : 'bg-blue-50' }} hover:bg-gray-50 dark:hover:bg-gray-700">
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                {{ $notification->data['message'] }}
                            </div>
                            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                {{ $notification->created_at->diffForHumans() }}
                            </div>
                            @if($notification->data['campaign_id'])
                                <a 
                                    href="{{ route('campaigns.show', $notification->data['campaign_id']) }}"
                                    class="mt-2 text-xs text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300"
                                >
                                    View Campaign
                                </a>
                            @endif
                        </div>
                        @unless($notification->read_at)
                            <button 
                                wire:click="markAsRead('{{ $notification->id }}')"
                                class="absolute top-4 right-4 text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300"
                            >
                                <span class="sr-only">Mark as read</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </button>
                        @endunless
                    </div>
                @empty
                    <div class="p-4 text-sm text-center text-gray-500 dark:text-gray-400">
                        No notifications
                    </div>
                @endforelse
            </div>

            @if($notifications->hasPages())
                <div class="p-2 bg-gray-50 dark:bg-gray-700 border-t dark:border-gray-600">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    @endif
</div>
