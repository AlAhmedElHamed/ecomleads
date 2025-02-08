<div class="space-y-6">
    <!-- Time Range Selector -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-4 sm:p-6 lg:p-8">
            <div class="sm:flex sm:items-center">
                <div class="sm:flex-auto">
                    <h3 class="text-lg font-medium text-gray-900">{{ __('System Metrics') }}</h3>
                    <p class="mt-2 text-sm text-gray-700">{{ __('Monitor system performance, resource usage, and key metrics.') }}</p>
                </div>
                <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
                    <select
                        wire:model.live="timeframe"
                        class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md"
                    >
                        <option value="today">{{ __('Today') }}</option>
                        <option value="yesterday">{{ __('Yesterday') }}</option>
                        <option value="this_week">{{ __('This Week') }}</option>
                        <option value="last_week">{{ __('Last Week') }}</option>
                        <option value="this_month">{{ __('This Month') }}</option>
                        <option value="last_month">{{ __('Last Month') }}</option>
                        <option value="this_year">{{ __('This Year') }}</option>
                        <option value="last_year">{{ __('Last Year') }}</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Key Metrics Grid -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Teams -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <x-icon name="users" class="h-6 w-6 text-gray-400"/>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">{{ __('Teams') }}</dt>
                            <dd>
                                <div class="text-lg font-medium text-gray-900">{{ $metrics['teams']['total'] }}</div>
                                <div class="flex items-baseline text-sm">
                                    <span class="text-green-600">+{{ $metrics['teams']['new'] }}</span>
                                    <span class="ml-2 text-gray-500">{{ __('New') }}</span>
                                </div>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Users -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <x-icon name="user-group" class="h-6 w-6 text-gray-400"/>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">{{ __('Users') }}</dt>
                            <dd>
                                <div class="text-lg font-medium text-gray-900">{{ $metrics['users']['total'] }}</div>
                                <div class="flex items-baseline text-sm">
                                    <span class="text-green-600">+{{ $metrics['users']['new'] }}</span>
                                    <span class="ml-2 text-gray-500">{{ __('New') }}</span>
                                </div>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Campaigns -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <x-icon name="megaphone" class="h-6 w-6 text-gray-400"/>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">{{ __('Campaigns') }}</dt>
                            <dd>
                                <div class="text-lg font-medium text-gray-900">{{ $metrics['campaigns']['total'] }}</div>
                                <div class="flex items-baseline text-sm">
                                    <span class="text-green-600">+{{ $metrics['campaigns']['new'] }}</span>
                                    <span class="ml-2 text-gray-500">{{ __('New') }}</span>
                                </div>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ad Accounts -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <x-icon name="credit-card" class="h-6 w-6 text-gray-400"/>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">{{ __('Ad Accounts') }}</dt>
                            <dd>
                                <div class="text-lg font-medium text-gray-900">{{ $metrics['ad_accounts']['total'] }}</div>
                                <div class="flex items-baseline text-sm">
                                    <span class="text-green-600">+{{ $metrics['ad_accounts']['new'] }}</span>
                                    <span class="ml-2 text-gray-500">{{ __('New') }}</span>
                                </div>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Resource Usage -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <!-- Memory Usage -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-5">
                <h4 class="text-base font-medium text-gray-900">{{ __('Memory Usage') }}</h4>
                <div class="mt-4">
                    <div class="relative pt-1">
                        <div class="flex mb-2 items-center justify-between">
                            <div>
                                <span class="text-xs font-semibold inline-block text-indigo-600">
                                    {{ $resourceUsage['memory']['usage_percentage'] }}%
                                </span>
                            </div>
                            <div class="text-right">
                                <span class="text-xs font-semibold inline-block text-gray-600">
                                    {{ $resourceUsage['memory']['used'] }} / {{ $resourceUsage['memory']['total'] }}
                                </span>
                            </div>
                        </div>
                        <div class="overflow-hidden h-2 mb-4 text-xs flex rounded bg-indigo-200">
                            <div
                                style="width: {{ $resourceUsage['memory']['usage_percentage'] }}%"
                                class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-indigo-500"
                            ></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CPU Usage -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-5">
                <h4 class="text-base font-medium text-gray-900">{{ __('CPU Load Average') }}</h4>
                <div class="mt-4 grid grid-cols-3 gap-4">
                    <div>
                        <p class="text-sm font-medium text-gray-500">1min</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ number_format($resourceUsage['cpu']['load_1min'], 2) }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">5min</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ number_format($resourceUsage['cpu']['load_5min'], 2) }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">15min</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ number_format($resourceUsage['cpu']['load_15min'], 2) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Disk Usage -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-5">
                <h4 class="text-base font-medium text-gray-900">{{ __('Disk Usage') }}</h4>
                <div class="mt-4">
                    <div class="relative pt-1">
                        <div class="flex mb-2 items-center justify-between">
                            <div>
                                <span class="text-xs font-semibold inline-block text-indigo-600">
                                    {{ $resourceUsage['disk']['usage_percentage'] }}%
                                </span>
                            </div>
                            <div class="text-right">
                                <span class="text-xs font-semibold inline-block text-gray-600">
                                    {{ $resourceUsage['disk']['used'] }} / {{ $resourceUsage['disk']['total'] }}
                                </span>
                            </div>
                        </div>
                        <div class="overflow-hidden h-2 mb-4 text-xs flex rounded bg-indigo-200">
                            <div
                                style="width: {{ $resourceUsage['disk']['usage_percentage'] }}%"
                                class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-indigo-500"
                            ></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Redis Info -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-5">
            <h4 class="text-base font-medium text-gray-900">{{ __('Redis Status') }}</h4>
            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <p class="text-sm font-medium text-gray-500">{{ __('Connected Clients') }}</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900">{{ $resourceUsage['redis']['connected_clients'] }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">{{ __('Used Memory') }}</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900">{{ $resourceUsage['redis']['used_memory'] }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">{{ __('Total Connections') }}</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900">{{ $resourceUsage['redis']['total_connections_received'] }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">{{ __('Commands Processed') }}</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900">{{ $resourceUsage['redis']['total_commands_processed'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Performance Metrics -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-5">
            <h4 class="text-base font-medium text-gray-900">{{ __('Performance Metrics') }}</h4>
            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <p class="text-sm font-medium text-gray-500">{{ __('Avg Response Time') }}</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900">{{ $performanceMetrics['average_response_time'] }}ms</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">{{ __('DB Queries') }}</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900">{{ $performanceMetrics['database_queries'] }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">{{ __('Cache Hit Rate') }}</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900">{{ $performanceMetrics['cache_hits'] }}%</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">{{ __('Job Queue Length') }}</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900">{{ $performanceMetrics['job_queue_length'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Error Rates -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-5">
            <h4 class="text-base font-medium text-gray-900">{{ __('Error Rates') }}</h4>
            <div class="mt-4">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-sm font-medium text-gray-500">{{ __('API Errors') }}</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $errorRates['api_errors'] }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">{{ __('System Errors') }}</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $errorRates['system_errors'] }}</p>
                    </div>
                </div>
                <div class="mt-6">
                    <h5 class="text-sm font-medium text-gray-500">{{ __('Top Error Types') }}</h5>
                    <div class="mt-2">
                        @foreach($errorRates['by_type'] as $type => $count)
                            <div class="flex items-center justify-between py-1">
                                <span class="text-sm text-gray-600">{{ $type }}</span>
                                <span class="text-sm font-medium text-gray-900">{{ $count }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Growth Trends -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-5">
            <h4 class="text-base font-medium text-gray-900">{{ __('Growth Trends') }}</h4>
            <div class="mt-4">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <canvas id="userGrowthChart"></canvas>
                    </div>
                    <div>
                        <canvas id="teamGrowthChart"></canvas>
                    </div>
                    <div>
                        <canvas id="campaignGrowthChart"></canvas>
                    </div>
                    <div>
                        <canvas id="activityTrendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('livewire:initialized', () => {
        const createChart = (elementId, label, data, color) => {
            const ctx = document.getElementById(elementId).getContext('2d');
            return new Chart(ctx, {
                type: 'line',
                data: {
                    labels: Object.keys(data),
                    datasets: [{
                        label: label,
                        data: Object.values(data),
                        borderColor: color,
                        tension: 0.4,
                        fill: false
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        };

        // Create charts when component is mounted
        @this.on('trends-updated', (trends) => {
            createChart('userGrowthChart', '{{ __("User Growth") }}', trends.user_growth, '#4F46E5');
            createChart('teamGrowthChart', '{{ __("Team Growth") }}', trends.team_growth, '#10B981');
            createChart('campaignGrowthChart', '{{ __("Campaign Growth") }}', trends.campaign_growth, '#F59E0B');
            createChart('activityTrendChart', '{{ __("Activity Trend") }}', trends.activity_trend, '#6366F1');
        });
    });
</script>
@endpush
