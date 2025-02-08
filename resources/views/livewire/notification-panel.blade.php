<div 
    x-data="{ 
        show: @entangle('showPanel'),
        direction: '{{ config('app.direction', 'ltr') }}',
        isRtl: '{{ config('app.direction') }}' === 'rtl'
    }"
    class="relative"
    @click.away="show = false"
>
    <!-- Notification Bell -->
    <button 
        @click="show = !show"
        class="relative p-2 text-gray-600 hover:text-gray-800 focus:outline-none"
        :class="{ 'rtl:ml-2 ltr:mr-2': true }"
    >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>
        
        @if($unreadCount > 0)
            <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">
                {{ $unreadCount }}
            </span>
        @endif
    </button>

    <!-- Notification Panel -->
    <div 
        x-show="show"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute mt-2 w-80 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50"
        :class="isRtl ? 'right-0' : 'left-0'"
    >
        <div class="p-4">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">
                    {{ __('Notifications') }}
                </h3>
                @if($notifications->isNotEmpty())
                    <button 
                        wire:click="clearAll"
                        class="text-sm text-gray-500 hover:text-gray-700"
                    >
                        {{ __('Clear All') }}
                    </button>
                @endif
            </div>

            <div class="space-y-4 max-h-96 overflow-y-auto">
                @forelse($notifications as $notification)
                    <div 
                        wire:key="notification-{{ $notification['id'] }}"
                        class="flex items-start space-x-4 p-3 rounded-lg hover:bg-gray-50 transition-colors duration-200"
                        :class="{ 'rtl:space-x-reverse': isRtl }"
                    >
                        <!-- Notification Icon -->
                        <div class="flex-shrink-0">
                            @switch($notification['type'])
                                @case('lead_created')
                                    <svg class="h-6 w-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                                    </svg>
                                    @break
                                @case('campaign_updated')
                                    <svg class="h-6 w-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    @break
                                @case('ad_account_status_changed')
                                    <svg class="h-6 w-6 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    @break
                                @default
                                    <svg class="h-6 w-6 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                            @endswitch
                        </div>

                        <!-- Notification Content -->
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900">
                                {{ $notification['data']['message'] ?? '' }}
                            </p>
                            <p class="mt-1 text-xs text-gray-500">
                                {{ \Carbon\Carbon::parse($notification['created_at'])->diffForHumans() }}
                            </p>
                        </div>

                        <!-- Mark as Read Button -->
                        @if(!$notification['read_at'])
                            <button 
                                wire:click="markAsRead('{{ $notification['id'] }}')"
                                class="flex-shrink-0 p-1 rounded-full text-gray-400 hover:text-gray-500 focus:outline-none"
                            >
                                <span class="sr-only">{{ __('Mark as read') }}</span>
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </button>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-4">
                        <p class="text-sm text-gray-500">
                            {{ __('No notifications') }}
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
