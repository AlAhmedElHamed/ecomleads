<div class="space-y-6">
    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 sm:p-6 lg:p-8">
        <div class="flex flex-col sm:flex-row gap-4">
            <x-select wire:model.live="timeframe" class="sm:w-1/3">
                <option value="today">{{ __('Today') }}</option>
                <option value="yesterday">{{ __('Yesterday') }}</option>
                <option value="this_week">{{ __('This Week') }}</option>
                <option value="last_week">{{ __('Last Week') }}</option>
                <option value="this_month">{{ __('This Month') }}</option>
                <option value="last_month">{{ __('Last Month') }}</option>
                <option value="this_year">{{ __('This Year') }}</option>
                <option value="last_year">{{ __('Last Year') }}</option>
            </x-select>

            <x-select wire:model.live="agentId" class="sm:w-1/3">
                <option value="">{{ __('All Agents') }}</option>
                @foreach($agents as $agent)
                    <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                @endforeach
            </x-select>
        </div>
    </div>

    <!-- Key Metrics -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <x-metric-card 
            title="{{ __('Total Tickets') }}" 
            value="{{ $metrics['total_tickets'] }}" 
            icon="ticket"
            class="bg-blue-50"
        />
        <x-metric-card 
            title="{{ __('Open Tickets') }}" 
            value="{{ $metrics['open_tickets'] }}" 
            icon="exclamation-circle"
            class="bg-yellow-50"
        />
        <x-metric-card 
            title="{{ __('Resolved Tickets') }}" 
            value="{{ $metrics['resolved_tickets'] }}" 
            icon="check-circle"
            class="bg-green-50"
        />
        <x-metric-card 
            title="{{ __('Avg Response Time') }}" 
            value="{{ number_format($metrics['avg_response_time'], 0) }} min" 
            icon="clock"
            class="bg-purple-50"
        />
    </div>

    <!-- Performance Metrics -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Response Time Trends -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 sm:p-6 lg:p-8">
                <h3 class="text-lg font-medium text-gray-900">{{ __('Response Time Trends') }}</h3>
                <div class="mt-4 h-72">
                    <canvas x-data x-init="
                        new Chart($el, {
                            type: 'line',
                            data: {
                                labels: {{ json_encode(array_keys($trends['response_times'])) }},
                                datasets: [{
                                    label: '{{ __('Average Response Time (minutes)') }}',
                                    data: {{ json_encode(array_values($trends['response_times'])) }},
                                    borderColor: '#6366F1',
                                    tension: 0.4
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                scales: {
                                    y: {
                                        beginAtZero: true
                                    }
                                }
                            }
                        })
                    "></canvas>
                </div>
            </div>
        </div>

        <!-- Ticket Volume Trends -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 sm:p-6 lg:p-8">
                <h3 class="text-lg font-medium text-gray-900">{{ __('Ticket Volume Trends') }}</h3>
                <div class="mt-4 h-72">
                    <canvas x-data x-init="
                        new Chart($el, {
                            type: 'bar',
                            data: {
                                labels: {{ json_encode(array_keys($trends['ticket_volume'])) }},
                                datasets: [{
                                    label: '{{ __('Number of Tickets') }}',
                                    data: {{ json_encode(array_values($trends['ticket_volume'])) }},
                                    backgroundColor: '#818CF8'
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                scales: {
                                    y: {
                                        beginAtZero: true
                                    }
                                }
                            }
                        })
                    "></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Customer Satisfaction -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-4 sm:p-6 lg:p-8">
            <h3 class="text-lg font-medium text-gray-900">{{ __('Customer Satisfaction') }}</h3>
            
            <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
                <!-- Satisfaction Distribution -->
                <div>
                    <h4 class="text-base font-medium text-gray-700">{{ __('Rating Distribution') }}</h4>
                    <div class="mt-4 h-64">
                        <canvas x-data x-init="
                            new Chart($el, {
                                type: 'doughnut',
                                data: {
                                    labels: ['1 ⭐', '2 ⭐', '3 ⭐', '4 ⭐', '5 ⭐'],
                                    datasets: [{
                                        data: {{ json_encode(array_values($satisfaction['ratings_distribution'])) }},
                                        backgroundColor: [
                                            '#EF4444',
                                            '#F97316',
                                            '#FBBF24',
                                            '#34D399',
                                            '#10B981'
                                        ]
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                    plugins: {
                                        legend: {
                                            position: 'bottom'
                                        }
                                    }
                                }
                            })
                        "></canvas>
                    </div>
                </div>

                <!-- Satisfaction Trend -->
                <div>
                    <h4 class="text-base font-medium text-gray-700">{{ __('Satisfaction Trend') }}</h4>
                    <div class="mt-4 h-64">
                        <canvas x-data x-init="
                            new Chart($el, {
                                type: 'line',
                                data: {
                                    labels: {{ json_encode(array_keys($satisfaction['trending'])) }},
                                    datasets: [{
                                        label: '{{ __('Average Rating') }}',
                                        data: {{ json_encode(array_values($satisfaction['trending'])) }},
                                        borderColor: '#10B981',
                                        tension: 0.4
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                    scales: {
                                        y: {
                                            min: 1,
                                            max: 5
                                        }
                                    }
                                }
                            })
                        "></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Agent Performance -->
    @if(!$agentId)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="p-4 sm:p-6 lg:p-8">
                <h3 class="text-lg font-medium text-gray-900">{{ __('Agent Performance') }}</h3>
                <div class="mt-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    {{ __('Agent') }}
                                </th>
                                <th class="px-6 py-3 bg-gray-50 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    {{ __('Tickets') }}
                                </th>
                                <th class="px-6 py-3 bg-gray-50 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    {{ __('Avg Response') }}
                                </th>
                                <th class="px-6 py-3 bg-gray-50 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    {{ __('Resolution Rate') }}
                                </th>
                                <th class="px-6 py-3 bg-gray-50 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    {{ __('Satisfaction') }}
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($performance as $agentId => $data)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $data['name'] }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-500">
                                        {{ $data['metrics']['ticket_volume'] }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-500">
                                        {{ number_format($data['metrics']['response_time'], 0) }} min
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-500">
                                        {{ number_format($data['metrics']['resolution_rate'], 1) }}%
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-500">
                                        {{ number_format($data['metrics']['satisfaction_rate'], 1) }}%
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- Knowledge Base Metrics -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
        <x-metric-card 
            title="{{ __('KB Article Views') }}" 
            value="{{ $metrics['kb_article_views'] }}" 
            icon="document-text"
            class="bg-indigo-50"
        />
        <x-metric-card 
            title="{{ __('KB Article Helpfulness') }}" 
            value="{{ number_format($metrics['kb_article_helpfulness'], 1) }}%" 
            icon="thumb-up"
            class="bg-indigo-50"
        />
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush
