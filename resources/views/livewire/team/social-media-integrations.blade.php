<div>
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Social Media Integrations</h1>
            <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                Connect your social media business accounts to manage ads and leads.
            </p>
        </div>
    </div>

    <div class="mt-8 grid gap-5 sm:grid-cols-2">
        @foreach ($platforms as $platformId => $platform)
            <div class="rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 px-6 py-5 shadow-sm flex items-center space-x-3 hover:border-gray-400">
                <div class="flex-shrink-0">
                    <x-dynamic-component :component="'social-icons.' . $platform['icon']" class="h-10 w-10" />
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                        {{ $platform['name'] }}
                    </p>
                    <p class="text-sm text-gray-500 dark:text-gray-400 truncate">
                        {{ $platform['description'] }}
                    </p>
                </div>
                <div class="flex-shrink-0">
                    @if(isset($connectedAccounts[$platformId]))
                        <button wire:click="disconnectPlatform('{{ $platformId }}')" type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-red-700 dark:text-red-500 bg-red-100 dark:bg-red-900 hover:bg-red-200 dark:hover:bg-red-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            Disconnect
                        </button>
                    @else
                        <button wire:click="connectPlatform('{{ $platformId }}')" type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Connect
                        </button>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <!-- Connected Accounts -->
    @if(count($connectedAccounts) > 0)
        <div class="mt-8">
            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">Connected Accounts</h2>
            <div class="mt-4 space-y-4">
                @foreach($connectedAccounts as $platform => $account)
                    <div class="rounded-lg bg-white dark:bg-gray-800 shadow px-5 py-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <x-dynamic-component :component="'social-icons.' . $platforms[$platform]['icon']" class="h-6 w-6 mr-3" />
                                <div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ $account['name'] }}
                                    </p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ $account['email'] }}
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $account['status'] === 'active' ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200' : 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200' }}">
                                    {{ ucfirst($account['status']) }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <x-notification />
</div>
