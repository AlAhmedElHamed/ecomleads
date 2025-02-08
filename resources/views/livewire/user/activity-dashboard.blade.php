<div class="min-h-screen bg-gray-100">
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="md:flex md:items-center md:justify-between mb-6">
                <div class="flex-1 min-w-0">
                    <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
                        {{ __('Activity Dashboard') }}
                    </h2>
                </div>
            </div>

            <!-- Filters -->
            <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-4">
                <div>
                    <x-select wire:model.live="timeframe" class="w-full">
                        <option value="today">{{ __('Today') }}</option>
                        <option value="this_week">{{ __('This Week') }}</option>
                        <option value="this_month">{{ __('This Month') }}</option>
                    </x-select>
                </div>
                <div>
                    <x-select wire:model.live="activityType" class="w-full">
                        <option value="all">{{ __('All Activities') }}</option>
                        <option value="leads">{{ __('Leads') }}</option>
                        <option value="tasks">{{ __('Tasks') }}</option>
                        <option value="messages">{{ __('Messages') }}</option>
                    </x-select>
                </div>
                <div>
                    <x-input type="date" wire:model.live="selectedDate" class="w-full" />
                </div>
                <div>
                    <x-input type="text" wire:model.live.debounce.300ms="searchQuery" placeholder="{{ __('Search activities...') }}" class="w-full" />
                </div>
            </div>

            <!-- Metrics -->
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-6">
                <!-- Lead Metrics -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <x-icon name="users" class="h-6 w-6 text-gray-400" />
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">{{ __('Leads') }}</dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-gray-900">{{ $this->metrics['leads']['total'] }}</div>
                                        <div class="ml-2 flex items-baseline text-sm font-semibold">
                                            <span class="text-green-600">{{ $this->metrics['leads']['converted'] }} {{ __('converted') }}</span>
                                            <span class="mx-2 text-gray-500">/</span>
                                            <span class="text-yellow-600">{{ $this->metrics['leads']['pending'] }} {{ __('pending') }}</span>
                                        </div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Task Metrics -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <x-icon name="check-circle" class="h-6 w-6 text-gray-400" />
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">{{ __('Tasks') }}</dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-gray-900">{{ $this->metrics['tasks']['total'] }}</div>
                                        <div class="ml-2 flex items-baseline text-sm font-semibold">
                                            <span class="text-green-600">{{ $this->metrics['tasks']['completed'] }} {{ __('completed') }}</span>
                                            <span class="mx-2 text-gray-500">/</span>
                                            <span class="text-yellow-600">{{ $this->metrics['tasks']['pending'] }} {{ __('pending') }}</span>
                                        </div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Message Metrics -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <x-icon name="chat" class="h-6 w-6 text-gray-400" />
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">{{ __('Messages') }}</dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-gray-900">{{ $this->metrics['messages']['total'] }}</div>
                                        @if($this->metrics['messages']['unread_responses'] > 0)
                                            <div class="ml-2 flex items-baseline text-sm font-semibold text-red-600">
                                                {{ $this->metrics['messages']['unread_responses'] }} {{ __('unread responses') }}
                                            </div>
                                        @endif
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Response Time -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <x-icon name="clock" class="h-6 w-6 text-gray-400" />
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">{{ __('Avg Response Time') }}</dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-gray-900">{{ $this->metrics['response_time'] }}m</div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Activity Timeline -->
            <div class="bg-white shadow overflow-hidden sm:rounded-md">
                <ul role="list" class="divide-y divide-gray-200">
                    @forelse($this->activities as $activity)
                        <li>
                            <div class="px-4 py-4 sm:px-6">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0">
                                            @switch($activity['type'])
                                                @case('lead')
                                                    <x-icon name="user" class="h-5 w-5 text-gray-400" />
                                                    @break
                                                @case('task')
                                                    <x-icon name="check-circle" class="h-5 w-5 text-gray-400" />
                                                    @break
                                                @case('message')
                                                    <x-icon name="chat" class="h-5 w-5 text-gray-400" />
                                                    @break
                                            @endswitch
                                        </div>
                                        <p class="ml-2 text-sm font-medium text-indigo-600 truncate">
                                            {{ $activity['title'] }}
                                        </p>
                                    </div>
                                    <div class="ml-2 flex-shrink-0 flex">
                                        <p class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                            @switch($activity['status'])
                                                @case('converted')
                                                    bg-green-100 text-green-800
                                                    @break
                                                @case('completed')
                                                    bg-green-100 text-green-800
                                                    @break
                                                @case('pending')
                                                    bg-yellow-100 text-yellow-800
                                                    @break
                                                @case('read')
                                                    bg-gray-100 text-gray-800
                                                    @break
                                                @default
                                                    bg-gray-100 text-gray-800
                                            @endswitch
                                        ">
                                            {{ __(ucfirst($activity['status'])) }}
                                        </p>
                                    </div>
                                </div>
                                <div class="mt-2 sm:flex sm:justify-between">
                                    <div class="sm:flex">
                                        <p class="text-sm text-gray-500">
                                            {{ $activity['description'] }}
                                        </p>
                                    </div>
                                    <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                                        <x-icon name="clock" class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" />
                                        <p>
                                            {{ $activity['created_at']->diffForHumans() }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </li>
                    @empty
                        <li class="px-4 py-5 sm:px-6">
                            <div class="text-center text-sm text-gray-500">
                                {{ __('No activities found.') }}
                            </div>
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
