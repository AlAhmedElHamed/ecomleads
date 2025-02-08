<div>
    <!-- Header -->
    <div class="mb-6">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-xl font-semibold text-gray-900">{{ __('Advanced Analytics') }}</h1>
                <p class="mt-2 text-sm text-gray-700">
                    {{ __('Detailed analytics and reporting for user activity, team performance, and system usage.') }}
                </p>
            </div>
            <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none space-x-3">
                <button
                    type="button"
                    wire:click="$toggle('showFilters')"
                    class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                >
                    <svg class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M2.628 1.601C5.028 1.206 7.49 1 10 1s4.973.206 7.372.601a.75.75 0 01.628.74v2.288a2.25 2.25 0 01-.659 1.59l-4.682 4.683a2.25 2.25 0 00-.659 1.59v3.037c0 .684-.31 1.33-.844 1.757l-1.937 1.55A.75.75 0 018 18.25v-5.757a2.25 2.25 0 00-.659-1.591L2.659 6.22A2.25 2.25 0 012 4.629V2.34a.75.75 0 01.628-.74z" clip-rule="evenodd" />
                    </svg>
                    {{ __('Filters') }}
                </button>
                <button
                    type="button"
                    wire:click="exportReport"
                    class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                >
                    <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M10.75 2.75a.75.75 0 00-1.5 0v8.614L6.295 8.235a.75.75 0 10-1.09 1.03l4.25 4.5a.75.75 0 001.09 0l4.25-4.5a.75.75 0 00-1.09-1.03l-2.955 3.129V2.75z" />
                        <path d="M3.5 12.75a.75.75 0 00-1.5 0v2.5A2.75 2.75 0 004.75 18h10.5A2.75 2.75 0 0018 15.25v-2.5a.75.75 0 00-1.5 0v2.5c0 .69-.56 1.25-1.25 1.25H4.75c-.69 0-1.25-.56-1.25-1.25v-2.5z" />
                    </svg>
                    {{ __('Export') }}
                </button>
            </div>
        </div>

        <!-- Filters Panel -->
        <div x-show="$wire.showFilters" x-cloak class="mt-4">
            <div class="rounded-lg bg-white shadow-sm ring-1 ring-gray-900/5">
                <div class="px-4 py-5 sm:p-6">
                    <div class="grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-3">
                        <!-- Date Range -->
                        <div>
                            <label for="dateRange" class="block text-sm font-medium leading-6 text-gray-900">
                                {{ __('Date Range') }}
                            </label>
                            <select
                                id="dateRange"
                                wire:model.live="dateRange"
                                class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6"
                            >
                                <option value="today">{{ __('Today') }}</option>
                                <option value="7days">{{ __('Last 7 Days') }}</option>
                                <option value="30days">{{ __('Last 30 Days') }}</option>
                                <option value="90days">{{ __('Last 90 Days') }}</option>
                                <option value="thisMonth">{{ __('This Month') }}</option>
                                <option value="lastMonth">{{ __('Last Month') }}</option>
                                <option value="thisYear">{{ __('This Year') }}</option>
                            </select>
                        </div>

                        <!-- Metric Type -->
                        <div>
                            <label for="selectedMetric" class="block text-sm font-medium leading-6 text-gray-900">
                                {{ __('Metric Type') }}
                            </label>
                            <select
                                id="selectedMetric"
                                wire:model.live="selectedMetric"
                                class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6"
                            >
                                <option value="user_activity">{{ __('User Activity') }}</option>
                                <option value="team_performance">{{ __('Team Performance') }}</option>
                                <option value="system_usage">{{ __('System Usage') }}</option>
                            </select>
                        </div>

                        <!-- Chart Type -->
                        <div>
                            <label for="chartType" class="block text-sm font-medium leading-6 text-gray-900">
                                {{ __('Chart Type') }}
                            </label>
                            <select
                                id="chartType"
                                wire:model.live="chartType"
                                class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6"
                            >
                                <option value="line">{{ __('Line Chart') }}</option>
                                <option value="bar">{{ __('Bar Chart') }}</option>
                                <option value="pie">{{ __('Pie Chart') }}</option>
                            </select>
                        </div>

                        <!-- Additional Filters -->
                        <div class="sm:col-span-3">
                            <div class="mt-4 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-3">
                                <!-- Roles Filter -->
                                <div>
                                    <label class="block text-sm font-medium leading-6 text-gray-900">
                                        {{ __('Roles') }}
                                    </label>
                                    <div class="mt-2 space-y-2">
                                        @foreach($filters['roles'] as $role)
                                            <label class="inline-flex items-center">
                                                <input
                                                    type="checkbox"
                                                    wire:model.live="filters.roles"
                                                    value="{{ $role }}"
                                                    class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-600"
                                                >
                                                <span class="ml-2 text-sm text-gray-600">{{ $role }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Teams Filter -->
                                <div>
                                    <label class="block text-sm font-medium leading-6 text-gray-900">
                                        {{ __('Teams') }}
                                    </label>
                                    <div class="mt-2 space-y-2">
                                        @foreach($filters['teams'] as $id => $name)
                                            <label class="inline-flex items-center">
                                                <input
                                                    type="checkbox"
                                                    wire:model.live="filters.teams"
                                                    value="{{ $id }}"
                                                    class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-600"
                                                >
                                                <span class="ml-2 text-sm text-gray-600">{{ $name }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Actions Filter -->
                                <div>
                                    <label class="block text-sm font-medium leading-6 text-gray-900">
                                        {{ __('Actions') }}
                                    </label>
                                    <div class="mt-2 space-y-2">
                                        @foreach($filters['actions'] as $action)
                                            <label class="inline-flex items-center">
                                                <input
                                                    type="checkbox"
                                                    wire:model.live="filters.actions"
                                                    value="{{ $action }}"
                                                    class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-600"
                                                >
                                                <span class="ml-2 text-sm text-gray-600">{{ $action }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Metrics Display -->
    <div class="space-y-6">
        <!-- Loading State -->
        <div wire:loading class="w-full">
            <div class="animate-pulse flex space-x-4">
                <div class="flex-1 space-y-4 py-1">
                    <div class="h-4 bg-gray-200 rounded w-3/4"></div>
                    <div class="space-y-2">
                        <div class="h-4 bg-gray-200 rounded"></div>
                        <div class="h-4 bg-gray-200 rounded w-5/6"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Activity Metrics -->
        @if($selectedMetric === 'user_activity' && isset($reportData['timeline']))
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <!-- Activity Timeline -->
                <div class="bg-white rounded-lg shadow-sm ring-1 ring-gray-900/5 p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">{{ __('Activity Timeline') }}</h3>
                    <div class="mt-6" style="height: 300px;">
                        <canvas x-data x-init="
                            const ctx = $el.getContext('2d');
                            new Chart(ctx, {
                                type: @js($chartType),
                                data: {
                                    labels: @js($reportData['timeline']->pluck('date')->map(fn($date) => Carbon\Carbon::parse($date)->format('M j'))),
                                    datasets: [{
                                        label: '{{ __('Activities') }}',
                                        data: @js($reportData['timeline']->pluck('count')),
                                        borderColor: 'rgb(79, 70, 229)',
                                        tension: 0.1
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                }
                            });
                        "></canvas>
                    </div>
                </div>

                <!-- Top Users -->
                <div class="bg-white rounded-lg shadow-sm ring-1 ring-gray-900/5 p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">{{ __('Top Users') }}</h3>
                    <div class="mt-6">
                        <ul role="list" class="divide-y divide-gray-100">
                            @foreach($reportData['topUsers'] as $user)
                                <li class="flex items-center justify-between gap-x-6 py-3">
                                    <div class="min-w-0">
                                        <div class="flex items-start gap-x-3">
                                            <p class="text-sm font-semibold leading-6 text-gray-900">{{ $user->causer->name }}</p>
                                        </div>
                                        <div class="mt-1 flex items-center gap-x-2 text-xs leading-5 text-gray-500">
                                            <p class="truncate">{{ $user->causer->email }}</p>
                                        </div>
                                    </div>
                                    <div class="flex flex-col items-end">
                                        <p class="text-sm leading-6 text-gray-900">{{ $user->count }} {{ __('activities') }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Activity by Type -->
                <div class="bg-white rounded-lg shadow-sm ring-1 ring-gray-900/5 p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">{{ __('Activity by Type') }}</h3>
                    <div class="mt-6" style="height: 300px;">
                        <canvas x-data x-init="
                            const ctx = $el.getContext('2d');
                            new Chart(ctx, {
                                type: 'pie',
                                data: {
                                    labels: @js($reportData['byType']->pluck('description')),
                                    datasets: [{
                                        data: @js($reportData['byType']->pluck('count')),
                                        backgroundColor: [
                                            'rgb(79, 70, 229)',
                                            'rgb(59, 130, 246)',
                                            'rgb(16, 185, 129)',
                                            'rgb(245, 158, 11)',
                                            'rgb(239, 68, 68)',
                                        ]
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                }
                            });
                        "></canvas>
                    </div>
                </div>

                <!-- Summary Stats -->
                <div class="bg-white rounded-lg shadow-sm ring-1 ring-gray-900/5 p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">{{ __('Summary') }}</h3>
                    <dl class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-3">
                        <div>
                            <dt class="text-sm font-medium leading-6 text-gray-500">{{ __('Total Activities') }}</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($reportData['summary']['total']) }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium leading-6 text-gray-500">{{ __('Unique Users') }}</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($reportData['summary']['unique_users']) }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium leading-6 text-gray-500">{{ __('Avg per User') }}</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($reportData['summary']['avg_per_user'], 1) }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        @endif

        <!-- Team Performance Metrics -->
        @if($selectedMetric === 'team_performance' && isset($reportData['teams']))
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <!-- Team Size Distribution -->
                <div class="bg-white rounded-lg shadow-sm ring-1 ring-gray-900/5 p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">{{ __('Team Size Distribution') }}</h3>
                    <div class="mt-6" style="height: 300px;">
                        <canvas x-data x-init="
                            const ctx = $el.getContext('2d');
                            new Chart(ctx, {
                                type: @js($chartType),
                                data: {
                                    labels: @js($reportData['teams']->pluck('name')),
                                    datasets: [{
                                        label: '{{ __('Members') }}',
                                        data: @js($reportData['teams']->pluck('members_count')),
                                        backgroundColor: 'rgba(79, 70, 229, 0.5)',
                                        borderColor: 'rgb(79, 70, 229)',
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                }
                            });
                        "></canvas>
                    </div>
                </div>

                <!-- Team Activity -->
                <div class="bg-white rounded-lg shadow-sm ring-1 ring-gray-900/5 p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">{{ __('Team Activity') }}</h3>
                    <div class="mt-6" style="height: 300px;">
                        <canvas x-data x-init="
                            const ctx = $el.getContext('2d');
                            new Chart(ctx, {
                                type: @js($chartType),
                                data: {
                                    labels: @js($reportData['teams']->pluck('name')),
                                    datasets: [{
                                        label: '{{ __('Activities') }}',
                                        data: @js($reportData['teams']->pluck('activities_count')),
                                        backgroundColor: 'rgba(59, 130, 246, 0.5)',
                                        borderColor: 'rgb(59, 130, 246)',
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                }
                            });
                        "></canvas>
                    </div>
                </div>

                <!-- Team Performance Summary -->
                <div class="lg:col-span-2 bg-white rounded-lg shadow-sm ring-1 ring-gray-900/5 p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">{{ __('Team Performance Summary') }}</h3>
                    <dl class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-4">
                        <div>
                            <dt class="text-sm font-medium leading-6 text-gray-500">{{ __('Total Teams') }}</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($reportData['summary']['total_teams']) }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium leading-6 text-gray-500">{{ __('Active Teams') }}</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($reportData['summary']['active_teams']) }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium leading-6 text-gray-500">{{ __('Avg Members') }}</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($reportData['summary']['avg_members'], 1) }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium leading-6 text-gray-500">{{ __('Avg Activities') }}</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($reportData['summary']['avg_activities'], 1) }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        @endif

        <!-- System Usage Metrics -->
        @if($selectedMetric === 'system_usage' && isset($reportData['database']))
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <!-- Database Metrics -->
                <div class="bg-white rounded-lg shadow-sm ring-1 ring-gray-900/5 p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">{{ __('Database Metrics') }}</h3>
                    <dl class="mt-6 space-y-6">
                        <div>
                            <dt class="text-sm font-medium leading-6 text-gray-500">{{ __('Total Records') }}</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($reportData['database']['total_records']) }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium leading-6 text-gray-500">{{ __('Growth Rate') }}</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($reportData['database']['growth_rate'], 1) }}%</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium leading-6 text-gray-500">{{ __('Storage Size') }}</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($reportData['database']['storage_size'] / 1024 / 1024, 1) }} MB</dd>
                        </div>
                    </dl>
                </div>

                <!-- Cache Metrics -->
                <div class="bg-white rounded-lg shadow-sm ring-1 ring-gray-900/5 p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">{{ __('Cache Metrics') }}</h3>
                    <dl class="mt-6 space-y-6">
                        <div>
                            <dt class="text-sm font-medium leading-6 text-gray-500">{{ __('Hit Rate') }}</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($reportData['cache']['hit_rate'], 1) }}%</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium leading-6 text-gray-500">{{ __('Miss Rate') }}</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($reportData['cache']['miss_rate'], 1) }}%</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium leading-6 text-gray-500">{{ __('Memory Usage') }}</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($reportData['cache']['memory_usage'] / 1024 / 1024, 1) }} MB</dd>
                        </div>
                    </dl>
                </div>

                <!-- Performance Metrics -->
                <div class="bg-white rounded-lg shadow-sm ring-1 ring-gray-900/5 p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">{{ __('Performance Metrics') }}</h3>
                    <dl class="mt-6 space-y-6">
                        <div>
                            <dt class="text-sm font-medium leading-6 text-gray-500">{{ __('Avg Response Time') }}</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($reportData['performance']['avg_response_time'], 2) }}s</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium leading-6 text-gray-500">{{ __('Error Rate') }}</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($reportData['performance']['error_rate'], 2) }}%</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium leading-6 text-gray-500">{{ __('Request Rate') }}</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($reportData['performance']['request_rate'], 0) }}/min</dd>
                        </div>
                    </dl>
                </div>
            </div>
        @endif
    </div>
</div>
