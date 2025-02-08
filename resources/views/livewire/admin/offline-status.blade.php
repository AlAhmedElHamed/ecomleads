<div
    x-data="{
        init() {
            this.setupOfflineListeners();
            this.checkOfflineStatus();
        },
        setupOfflineListeners() {
            window.addEventListener('connection-status-changed', (event) => {
                $wire.isOffline = event.detail.status === 'offline';
                this.updateUI();
            });
        },
        checkOfflineStatus() {
            $wire.isOffline = !navigator.onLine;
            this.updateUI();
        },
        updateUI() {
            if ($wire.isOffline) {
                document.body.classList.add('offline-mode');
            } else {
                document.body.classList.remove('offline-mode');
            }
        }
    }"
    class="fixed bottom-4 left-4 z-50"
    x-show="$wire.isOffline || $wire.showNotification"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 transform translate-y-2"
    x-transition:enter-end="opacity-100 transform translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 transform translate-y-0"
    x-transition:leave-end="opacity-0 transform translate-y-2"
>
    <!-- Offline Status -->
    <div x-show="$wire.isOffline" class="mb-4">
        <div class="rounded-lg bg-yellow-50 dark:bg-yellow-900 p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-yellow-800 dark:text-yellow-100">
                        You're offline
                    </h3>
                    <div class="mt-2 text-sm text-yellow-700 dark:text-yellow-200">
                        <p>Working in offline mode. Changes will be synced when you're back online.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Actions -->
    <div x-show="$wire.showNotification && !$wire.isOffline" class="mb-4">
        <div class="rounded-lg bg-blue-50 dark:bg-blue-900 p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-blue-800 dark:text-blue-100">
                        Pending Changes
                    </h3>
                    <div class="mt-2 text-sm text-blue-700 dark:text-blue-200">
                        <p>{{ $pendingActions }} changes waiting to be synced.</p>
                    </div>
                </div>
                <div class="ml-auto pl-3">
                    <div class="-mx-1.5 -my-1.5">
                        <button
                            wire:click="syncNow"
                            class="inline-flex rounded-md bg-blue-50 dark:bg-blue-900 p-1.5 text-blue-500 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2 focus:ring-offset-blue-50 dark:focus:ring-offset-blue-900"
                        >
                            <span class="sr-only">Sync now</span>
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
