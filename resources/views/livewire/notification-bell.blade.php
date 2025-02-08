<div class="relative" x-data="{ open: @entangle('showDropdown') }" @click.away="open = false">
    <button @click="$wire.toggleDropdown()"
            class="relative p-1 text-gray-400 hover:text-gray-500 focus:outline-none focus:text-gray-500">
        <span class="sr-only">View notifications</span>
        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
        @if($unreadCount > 0)
            <span class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-red-400 ring-2 ring-white"></span>
        @endif
    </button>

    <div x-show="open"
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="transform opacity-0 scale-95"
         x-transition:enter-end="transform opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="transform opacity-100 scale-100"
         x-transition:leave-end="transform opacity-0 scale-95"
         class="absolute right-0 mt-2 w-80 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-50"
         role="menu"
         aria-orientation="vertical"
         aria-labelledby="notifications-menu">
        <div class="py-1" role="none">
            <div class="px-4 py-2 border-b border-gray-100">
                <div class="flex justify-between items-center">
                    <h3 class="text-sm font-medium text-gray-900">Notifications</h3>
                    @if($unreadCount > 0)
                        <button wire:click="markAllAsRead"
                                class="text-xs text-blue-600 hover:text-blue-500">
                            Mark all as read
                        </button>
                    @endif
                </div>
            </div>

            @forelse($notifications as $notification)
                <div class="px-4 py-3 hover:bg-gray-50 transition-colors duration-150 ease-in-out {{ $notification['read'] ? 'opacity-75' : '' }}"
                     role="menuitem">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 pt-0.5">
                            @if($notification['priority'] === 'high')
                                <span class="h-2 w-2 rounded-full bg-red-400"></span>
                            @elseif($notification['priority'] === 'normal')
                                <span class="h-2 w-2 rounded-full bg-blue-400"></span>
                            @else
                                <span class="h-2 w-2 rounded-full bg-gray-400"></span>
                            @endif
                        </div>
                        <div class="ml-3 w-0 flex-1">
                            <p class="text-sm text-gray-900">
                                {{ $notification['message'] }}
                            </p>
                            <div class="mt-1 flex items-center justify-between">
                                <p class="text-xs text-gray-500">
                                    {{ $notification['created_at'] }}
                                </p>
                                @if(!$notification['read'])
                                    <button wire:click="markAsRead('{{ $notification['id'] }}')"
                                            class="text-xs text-blue-600 hover:text-blue-500">
                                        Mark as read
                                    </button>
                                @endif
                            </div>
                            @if($notification['action_url'])
                                <a href="{{ $notification['action_url'] }}"
                                   class="mt-2 inline-flex items-center text-xs font-medium text-blue-600 hover:text-blue-500">
                                    {{ $notification['action_text'] ?? 'View' }}
                                    <svg class="ml-1.5 h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none"
                                         viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="px-4 py-3 text-sm text-gray-500 text-center">
                    No notifications
                </div>
            @endforelse

            @if(count($notifications) > 0)
                <div class="border-t border-gray-100 px-4 py-2">
                    <a href="{{ route('notifications.index') }}"
                       class="block text-sm text-center text-blue-600 hover:text-blue-500">
                        View all notifications
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    window.addEventListener('new-notification', event => {
        // Play notification sound
        const audio = new Audio('/audio/notification.mp3');
        audio.play();

        // Show browser notification if permitted
        if (Notification.permission === "granted") {
            new Notification("New Notification", {
                body: "You have a new notification",
                icon: "/images/notification-icon.png"
            });
        }
    });
</script>
@endpush
