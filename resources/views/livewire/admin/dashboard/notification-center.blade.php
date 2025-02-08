<div 
    x-data="{ open: false }" 
    @keydown.escape.stop="open = false"
    @click.away="open = false"
    class="relative"
>
    <button
        @click="open = !open"
        type="button"
        class="relative rounded-full bg-background p-2 hover:bg-muted focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2"
    >
        <span class="sr-only">View notifications</span>
        @svg('heroicon-o-bell', 'h-6 w-6 text-foreground')
        @if($this->unreadCount > 0)
            <span class="absolute top-0 right-0 block h-2.5 w-2.5 rounded-full bg-red-400 ring-2 ring-background"></span>
        @endif
    </button>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute right-0 z-10 mt-2 w-96 origin-top-right rounded-md bg-card py-2 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none"
        role="menu"
        aria-orientation="vertical"
        aria-labelledby="notifications-menu-button"
        tabindex="-1"
    >
        <div class="px-4 py-2 flex justify-between items-center border-b border-muted">
            <h3 class="text-sm font-semibold text-foreground">Notifications</h3>
            @if($this->unreadCount > 0)
                <button
                    wire:click="markAllAsRead"
                    type="button"
                    class="text-xs text-primary hover:text-primary/80 focus:outline-none"
                >
                    Mark all as read
                </button>
            @endif
        </div>

        <div class="max-h-96 overflow-y-auto">
            @forelse($this->notifications as $notification)
                <div 
                    wire:key="notification-{{ $notification['id'] }}"
                    class="relative px-4 py-3 hover:bg-muted/50 {{ !$notification['read_at'] ? 'bg-primary/5' : '' }}"
                >
                    <div class="flex justify-between items-start">
                        <div class="flex-1 pr-4">
                            <p class="text-sm text-foreground">{{ $notification['message'] }}</p>
                            @if($notification['action_url'])
                                <a 
                                    href="{{ $notification['action_url'] }}"
                                    class="mt-1 text-xs text-primary hover:text-primary/80"
                                >
                                    {{ $notification['action_text'] }}
                                </a>
                            @endif
                            <p class="mt-1 text-xs text-muted-foreground">{{ $notification['created_at'] }}</p>
                        </div>
                        @if(!$notification['read_at'])
                            <button
                                wire:click="markAsRead('{{ $notification['id'] }}')"
                                class="text-xs text-primary hover:text-primary/80 focus:outline-none"
                            >
                                Mark as read
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-4 py-8 text-center">
                    @svg('heroicon-o-bell', 'mx-auto h-12 w-12 text-muted-foreground')
                    <p class="mt-2 text-sm text-muted-foreground">No notifications</p>
                </div>
            @endforelse
        </div>

        @if($this->notifications->count() > 0)
            <div class="border-t border-muted px-4 py-2">
                <button
                    wire:click="toggleShowAll"
                    type="button"
                    class="text-xs text-primary hover:text-primary/80 focus:outline-none"
                >
                    {{ $showAll ? 'Show less' : 'View all notifications' }}
                </button>
            </div>
        @endif
    </div>
</div>
