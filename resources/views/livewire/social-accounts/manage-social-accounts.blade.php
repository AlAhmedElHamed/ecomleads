<div>
    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        <!-- Connected Accounts -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6 flex justify-between items-center">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">
                        Connected Social Accounts
                    </h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">
                        Manage your connected social media accounts and ad platforms.
                    </p>
                </div>
                <button wire:click="$set('showConnectModal', true)" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Connect Account
                </button>
            </div>

            <div class="border-t border-gray-200">
                @if($accounts->isEmpty())
                    <div class="p-4 text-center text-gray-500">
                        No social accounts connected yet. Click "Connect Account" to get started.
                    </div>
                @else
                    <ul role="list" class="divide-y divide-gray-200">
                        @foreach($accounts as $account)
                            <li class="px-4 py-4 sm:px-6">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0">
                                            <img class="h-10 w-10 rounded-full" src="{{ $account->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($account->name) }}" alt="{{ $account->name }}">
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $account->name }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                {{ $account->email }}
                                            </div>
                                            <div class="text-xs text-gray-400">
                                                Connected {{ $account->created_at->diffForHumans() }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $syncStatus[$account->id] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $syncStatus[$account->id] ? 'Connected' : 'Invalid Token' }}
                                        </span>
                                        <div class="flex items-center space-x-2">
                                            <button wire:click="validateAccount({{ $account->id }})" class="text-indigo-600 hover:text-indigo-900">
                                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                                </svg>
                                            </button>
                                            <button wire:click="confirmDisconnect({{ $account->id }})" class="text-red-600 hover:text-red-900">
                                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                @if($account->adAccounts->isNotEmpty())
                                    <div class="mt-4 pl-14">
                                        <h4 class="text-sm font-medium text-gray-900">Ad Accounts</h4>
                                        <div class="mt-2 grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-3">
                                            @foreach($account->adAccounts as $adAccount)
                                                <div class="flex items-center space-x-3 text-sm bg-gray-50 rounded-md p-2">
                                                    <span class="font-medium">{{ $adAccount->name }}</span>
                                                    <span class="text-gray-500">{{ $adAccount->campaigns_count }} campaigns</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            @if($accounts->hasPages())
                <div class="px-4 py-3 bg-gray-50 border-t border-gray-200 sm:px-6">
                    {{ $accounts->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Connect Account Modal -->
    <x-dialog-modal wire:model="showConnectModal">
        <x-slot name="title">
            Connect Social Account
        </x-slot>

        <x-slot name="content">
            <div class="space-y-6">
                @foreach($this->availablePlatforms as $platform => $details)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0">
                                <i class="{{ $details['icon'] }} text-2xl"></i>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-900">{{ $details['name'] }}</h4>
                                <p class="text-sm text-gray-500">{{ $details['description'] }}</p>
                            </div>
                        </div>
                        <button wire:click="initiateConnection('{{ $platform }}')" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Connect
                        </button>
                    </div>
                @endforeach
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$set('showConnectModal', false)" wire:loading.attr="disabled">
                Close
            </x-secondary-button>
        </x-slot>
    </x-dialog-modal>

    <!-- Disconnect Account Confirmation Modal -->
    <x-confirmation-modal wire:model="showDisconnectModal">
        <x-slot name="title">
            Disconnect Account
        </x-slot>

        <x-slot name="content">
            Are you sure you want to disconnect this account? This will remove access to all associated ad accounts and campaigns.
            
            @if($selectedAccount && $selectedAccount->adAccounts->whereHas('campaigns', function($query) { $query->where('status', 'active'); })->count() > 0)
                <div class="mt-4 p-4 bg-yellow-50 rounded-md">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-yellow-800">
                                Warning
                            </h3>
                            <div class="mt-2 text-sm text-yellow-700">
                                <p>
                                    This account has active campaigns. Please pause or delete them before disconnecting the account.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$set('showDisconnectModal', false)" wire:loading.attr="disabled">
                Cancel
            </x-secondary-button>

            <x-danger-button class="ml-3" wire:click="disconnect" wire:loading.attr="disabled">
                Disconnect Account
            </x-danger-button>
        </x-slot>
    </x-confirmation-modal>
</div>
