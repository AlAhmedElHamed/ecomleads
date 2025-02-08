<div
    x-data="{
        init() {
            this.setupWebSocketListeners();
            this.checkConnectionPeriodically();
        },
        setupWebSocketListeners() {
            window.addEventListener('websocket:status', (event) => {
                $wire.updateStatus(event.detail.status);
            });
        },
        checkConnectionPeriodically() {
            setInterval(() => {
                $wire.checkConnection();
            }, 30000); // Check every 30 seconds
        }
    }"
    class="fixed bottom-4 right-4 z-50"
    x-show="$wire.showStatus"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 transform translate-y-2"
    x-transition:enter-end="opacity-100 transform translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 transform translate-y-0"
    x-transition:leave-end="opacity-0 transform translate-y-2"
>
    <div class="rounded-lg shadow-lg p-4 flex items-center space-x-3"
        :class="{
            'bg-yellow-100 dark:bg-yellow-800': $wire.connectionStatus === 'disconnected',
            'bg-red-100 dark:bg-red-800': $wire.connectionStatus === 'error',
            'bg-blue-100 dark:bg-blue-800': $wire.connectionStatus === 'reconnecting'
        }"
    >
        <!-- Status Icon -->
        <div class="flex-shrink-0">
            <div x-show="$wire.connectionStatus === 'disconnected'"
                class="text-yellow-400 dark:text-yellow-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <div x-show="$wire.connectionStatus === 'error'"
                class="text-red-400 dark:text-red-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div x-show="$wire.connectionStatus === 'reconnecting'"
                class="text-blue-400 dark:text-blue-200">
                <svg class="w-6 h-6 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
            </div>
        </div>

        <!-- Status Message -->
        <div class="flex-1">
            <p class="text-sm font-medium"
                :class="{
                    'text-yellow-800 dark:text-yellow-200': $wire.connectionStatus === 'disconnected',
                    'text-red-800 dark:text-red-200': $wire.connectionStatus === 'error',
                    'text-blue-800 dark:text-blue-200': $wire.connectionStatus === 'reconnecting'
                }"
            >
                <span x-show="$wire.connectionStatus === 'disconnected'">
                    Connection lost. Attempting to reconnect...
                </span>
                <span x-show="$wire.connectionStatus === 'error'">
                    Connection error. Please check your internet connection.
                </span>
                <span x-show="$wire.connectionStatus === 'reconnecting'">
                    Reconnecting to server...
                </span>
            </p>
        </div>

        <!-- Retry Button -->
        <button
            @click="window.websocketService.forceReconnect()"
            class="flex-shrink-0 bg-white dark:bg-gray-700 rounded-md p-2 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
        >
            <span class="sr-only">Retry connection</span>
            <svg class="w-5 h-5 text-gray-400 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
        </button>
    </div>
</div>
