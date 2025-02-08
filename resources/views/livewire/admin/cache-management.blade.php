<div>
    <!-- Header -->
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-base font-semibold leading-6 text-gray-900">{{ __('Cache Management') }}</h1>
            <p class="mt-2 text-sm text-gray-700">{{ __('Monitor and manage application cache and Redis storage.') }}</p>
        </div>
    </div>

    <!-- Tabs -->
    <div class="mt-6 border-b border-gray-200">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <button
                wire:click="$set('activeTab', 'overview')"
                class="{{ $activeTab === 'overview' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }} whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium"
            >
                {{ __('Overview') }}
            </button>
            <button
                wire:click="$set('activeTab', 'keys')"
                class="{{ $activeTab === 'keys' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }} whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium"
            >
                {{ __('Cache Keys') }}
            </button>
            <button
                wire:click="$set('activeTab', 'maintenance')"
                class="{{ $activeTab === 'maintenance' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }} whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium"
            >
                {{ __('Maintenance') }}
            </button>
        </nav>
    </div>

    <!-- Overview Tab -->
    <div x-show="$wire.activeTab === 'overview'" class="mt-8">
        <dl class="grid grid-cols-1 gap-5 sm:grid-cols-3">
            <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
                <dt class="truncate text-sm font-medium text-gray-500">{{ __('Memory Usage') }}</dt>
                <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ $cacheStats['used_memory'] }}</dd>
            </div>
            <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
                <dt class="truncate text-sm font-medium text-gray-500">{{ __('Total Keys') }}</dt>
                <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($cacheStats['total_keys']) }}</dd>
            </div>
            <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
                <dt class="truncate text-sm font-medium text-gray-500">{{ __('Connected Clients') }}</dt>
                <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($cacheStats['connected_clients']) }}</dd>
            </div>
            <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
                <dt class="truncate text-sm font-medium text-gray-500">{{ __('Uptime') }}</dt>
                <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ $cacheStats['uptime'] }}</dd>
            </div>
            <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
                <dt class="truncate text-sm font-medium text-gray-500">{{ __('Cache Hits/Misses') }}</dt>
                <dd class="mt-1">
                    <div class="text-3xl font-semibold tracking-tight text-gray-900">{{ $cacheStats['hit_ratio'] }}</div>
                    <div class="text-sm text-gray-500">
                        {{ number_format($cacheStats['hits']) }} hits / {{ number_format($cacheStats['misses']) }} misses
                    </div>
                </dd>
            </div>
        </dl>
    </div>

    <!-- Cache Keys Tab -->
    <div x-show="$wire.activeTab === 'keys'" class="mt-8">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <div class="max-w-md">
                    <input
                        type="search"
                        wire:model.live.debounce.300ms="searchKey"
                        placeholder="{{ __('Search cache keys...') }}"
                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                    >
                </div>
            </div>
            <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                <button
                    wire:click="$set('showCreateModal', true)"
                    type="button"
                    class="block rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                >
                    {{ __('Create Cache Key') }}
                </button>
            </div>
        </div>

        <div class="mt-8 flow-root">
            <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                    <table class="min-w-full divide-y divide-gray-300">
                        <thead>
                            <tr>
                                <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">
                                    {{ __('Key') }}
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    {{ __('Type') }}
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    {{ __('Size') }}
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    {{ __('TTL') }}
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    {{ __('Expires') }}
                                </th>
                                <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-0">
                                    <span class="sr-only">{{ __('Actions') }}</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($cacheKeys as $item)
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-0">
                                        {{ Str::limit($item['key'], 50) }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        <span class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10">
                                            {{ $item['type'] }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        {{ $item['size'] }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        {{ $item['ttl'] === -1 ? __('No expiry') : $item['ttl'] . 's' }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        {{ $item['expires_at']?->diffForHumans() ?? __('Never') }}
                                    </td>
                                    <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-0">
                                        <button
                                            wire:click="viewKey('{{ $item['key'] }}')"
                                            type="button"
                                            class="text-indigo-600 hover:text-indigo-900 mr-4"
                                        >
                                            {{ __('View') }}
                                        </button>
                                        <button
                                            wire:click="deleteKey('{{ $item['key'] }}')"
                                            type="button"
                                            class="text-red-600 hover:text-red-900"
                                        >
                                            {{ __('Delete') }}
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-3 py-4 text-sm text-gray-500 text-center">
                                        {{ $searchKey ? __('No cache keys found matching your search.') : __('Enter a search term to view cache keys.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Maintenance Tab -->
    <div x-show="$wire.activeTab === 'maintenance'" class="mt-8">
        <div class="divide-y divide-gray-200 overflow-hidden rounded-lg bg-white shadow">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">{{ __('Application Cache') }}</h3>
                <div class="mt-2 max-w-xl text-sm text-gray-500">
                    <p>{{ __('Clear various caches used by the application.') }}</p>
                </div>
                <div class="mt-5 space-y-4">
                    <button
                        wire:click="clearApplicationCache"
                        type="button"
                        class="rounded-md bg-white px-3.5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                    >
                        {{ __('Clear Application Cache') }}
                    </button>

                    <button
                        wire:click="clearConfigCache"
                        type="button"
                        class="rounded-md bg-white px-3.5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                    >
                        {{ __('Clear & Cache Config') }}
                    </button>

                    <button
                        wire:click="clearRouteCache"
                        type="button"
                        class="rounded-md bg-white px-3.5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                    >
                        {{ __('Clear & Cache Routes') }}
                    </button>

                    <button
                        wire:click="clearViewCache"
                        type="button"
                        class="rounded-md bg-white px-3.5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                    >
                        {{ __('Clear View Cache') }}
                    </button>

                    <button
                        wire:click="clearCompiledCache"
                        type="button"
                        class="rounded-md bg-white px-3.5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                    >
                        {{ __('Clear Compiled Cache') }}
                    </button>
                </div>
            </div>

            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">{{ __('Optimization') }}</h3>
                <div class="mt-2 max-w-xl text-sm text-gray-500">
                    <p>{{ __('Optimize the application for better performance.') }}</p>
                </div>
                <div class="mt-5">
                    <button
                        wire:click="optimizeCache"
                        type="button"
                        class="rounded-md bg-white px-3.5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                    >
                        {{ __('Optimize Application') }}
                    </button>
                </div>
            </div>

            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">{{ __('Redis Cache') }}</h3>
                <div class="mt-2 max-w-xl text-sm text-gray-500">
                    <p>{{ __('Manage Redis cache storage.') }}</p>
                </div>
                <div class="mt-5">
                    <button
                        wire:click="flushRedis"
                        type="button"
                        class="rounded-md bg-red-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600"
                    >
                        {{ __('Flush Redis Cache') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Cache Key Modal -->
    <x-dialog-modal wire:model.live="showCreateModal">
        <x-slot name="title">
            {{ __('Create Cache Key') }}
        </x-slot>

        <x-slot name="content">
            <div class="space-y-6">
                <div>
                    <x-label for="custom_key" value="{{ __('Key') }}" />
                    <x-input
                        id="custom_key"
                        type="text"
                        class="mt-1 block w-full"
                        wire:model="customKey"
                    />
                    <x-input-error for="customKey" class="mt-2" />
                </div>

                <div>
                    <x-label for="custom_value" value="{{ __('Value') }}" />
                    <textarea
                        id="custom_value"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        wire:model="customValue"
                        rows="3"
                    ></textarea>
                    <x-input-error for="customValue" class="mt-2" />
                </div>

                <div>
                    <x-label for="custom_ttl" value="{{ __('Time To Live (seconds)') }}" />
                    <x-input
                        id="custom_ttl"
                        type="number"
                        class="mt-1 block w-full"
                        wire:model="customTtl"
                        min="0"
                    />
                    <x-input-error for="customTtl" class="mt-2" />
                    <p class="mt-1 text-sm text-gray-500">
                        {{ __('Set to 0 for no expiration') }}
                    </p>
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$set('showCreateModal', false)" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button class="ml-3" wire:click="createKey" wire:loading.attr="disabled">
                {{ __('Create') }}
            </x-button>
        </x-slot>
    </x-dialog-modal>

    <!-- View Cache Key Modal -->
    <x-dialog-modal wire:model.live="showViewModal">
        <x-slot name="title">
            {{ __('View Cache Key') }}
        </x-slot>

        <x-slot name="content">
            <div class="space-y-6">
                <div>
                    <h3 class="text-sm font-medium text-gray-900">{{ __('Key') }}</h3>
                    <p class="mt-2 text-sm text-gray-500">{{ $currentKey }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-900">{{ __('Value') }}</h3>
                    <pre class="mt-2 whitespace-pre-wrap text-sm text-gray-500">{{ json_encode($currentValue, JSON_PRETTY_PRINT) }}</pre>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-900">{{ __('Time To Live') }}</h3>
                    <p class="mt-2 text-sm text-gray-500">
                        {{ $currentTtl === -1 ? __('No expiry') : $currentTtl . ' seconds' }}
                    </p>
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-button wire:click="$set('showViewModal', false)" wire:loading.attr="disabled">
                {{ __('Close') }}
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
