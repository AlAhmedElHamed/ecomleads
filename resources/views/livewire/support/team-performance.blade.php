<div class="space-y-6">
    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 sm:p-6 lg:p-8">
        <div class="flex flex-col sm:flex-row gap-4">
            <x-select wire:model.live="timeframe" class="sm:w-1/3">
                <option value="today">{{ __('Today') }}</option>
                <option value="this_week">{{ __('This Week') }}</option>
                <option value="last_week">{{ __('Last Week') }}</option>
                <option value="this_month">{{ __('This Month') }}</option>
                <option value="last_month">{{ __('Last Month') }}</option>
                <option value="this_year">{{ __('This Year') }}</option>
            </x-select>
        </div>
    </div>

    <!-- Team Metrics -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <x-metric-card 
            title="{{ __('Total Tickets') }}" 
            value="{{ number_format($metrics['total_tickets']) }}" 
            icon="ticket"
            class="bg-blue-50"
        />
        <x-metric-card 
            title="{{ __('Resolved Tickets') }}" 
            value="{{ number_format($metrics['resolved_tickets']) }}" 
            icon="check-circle"
            class="bg-green-50"
        />
        <x-metric-card 
            title="{{ __('Resolution Rate') }}" 
            value="{{ number_format($metrics['resolution_rate'], 1) }}%" 
            icon="chart-bar"
            class="bg-indigo-50"
        />
        <x-metric-card 
            title="{{ __('Avg Response Time') }}" 
            value="{{ number_format($metrics['avg_response_time'] / 60, 1) }}m" 
            icon="clock"
            class="bg-yellow-50"
        />
        <x-metric-card 
            title="{{ __('Avg Resolution Time') }}" 
            value="{{ number_format($metrics['avg_resolution_time'] / 3600, 1) }}h" 
            icon="clock"
            class="bg-purple-50"
        />
        <x-metric-card 
            title="{{ __('Satisfaction Score') }}" 
            value="{{ number_format($metrics['satisfaction_score'], 1) }}/5" 
            icon="star"
            class="bg-pink-50"
        />
    </div>

    <!-- Performance Trends -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Ticket Volume Trend -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 sm:p-6 lg:p-8">
                <h3 class="text-lg font-medium text-gray-900">{{ __('Ticket Volume Trend') }}</h3>
                <div class="mt-4 h-72">
                    <canvas x-data x-init="
                        new Chart($el, {
                            type: 'bar',
                            data: {
                                labels: {{ json_encode(array_keys($trends)) }},
                                datasets: [{
                                    label: '{{ __('Tickets') }}',
                                    data: {{ json_encode(array_column($trends, 'tickets')) }},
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

        <!-- Response Time Trend -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 sm:p-6 lg:p-8">
                <h3 class="text-lg font-medium text-gray-900">{{ __('Response Time Trend') }}</h3>
                <div class="mt-4 h-72">
                    <canvas x-data x-init="
                        new Chart($el, {
                            type: 'line',
                            data: {
                                labels: {{ json_encode(array_keys($trends)) }},
                                datasets: [{
                                    label: '{{ __('Minutes') }}',
                                    data: {{ json_encode(array_map(fn($t) => $t['response_time'] / 60, $trends)) }},
                                    borderColor: '#F59E0B',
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
    </div>

    <!-- Team Members Performance -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-4 sm:p-6 lg:p-8">
            <h3 class="text-lg font-medium text-gray-900">{{ __('Team Members Performance') }}</h3>
            <div class="mt-6">
                <div class="flex flex-col">
                    <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                        <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                            <div class="overflow-hidden border border-gray-200 sm:rounded-lg">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                {{ __('Agent') }}
                                            </th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                {{ __('Tickets') }}
                                            </th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                {{ __('Resolution Rate') }}
                                            </th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                {{ __('Avg Response') }}
                                            </th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                {{ __('Satisfaction') }}
                                            </th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                {{ __('Trend') }}
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($teamMembers as $member)
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="flex items-center">
                                                        <div class="flex-shrink-0 h-10 w-10">
                                                            <img class="h-10 w-10 rounded-full" src="{{ $member['photo'] }}" alt="">
                                                        </div>
                                                        <div class="ml-4">
                                                            <div class="text-sm font-medium text-gray-900">
                                                                {{ $member['name'] }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="text-sm text-gray-900">{{ number_format($member['metrics']['tickets_handled']) }}</div>
                                                    <div class="text-sm text-gray-500">{{ number_format($member['metrics']['tickets_resolved']) }} resolved</div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="text-sm text-gray-900">{{ number_format($member['metrics']['resolution_rate'], 1) }}%</div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="text-sm text-gray-900">{{ number_format($member['metrics']['average_response_time'] / 60, 1) }}m</div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="flex items-center">
                                                        <span class="text-sm text-gray-900">{{ number_format($member['metrics']['customer_satisfaction_score'], 1) }}</span>
                                                        <div class="ml-2">
                                                            @for($i = 1; $i <= 5; $i++)
                                                                <x-icon 
                                                                    name="star" 
                                                                    class="w-4 h-4 inline {{ $i <= round($member['metrics']['customer_satisfaction_score']) ? 'text-yellow-400' : 'text-gray-300' }}"
                                                                />
                                                            @endfor
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <span class="px-2 py-1 text-xs font-medium rounded-full
                                                        @if($member['trend'] === 'improving') bg-green-100 text-green-800
                                                        @elseif($member['trend'] === 'declining') bg-red-100 text-red-800
                                                        @else bg-gray-100 text-gray-800
                                                        @endif"
                                                    >
                                                        {{ __(ucfirst($member['trend'])) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Insights -->
    @if(count($insights) > 0)
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 sm:p-6 lg:p-8">
                <h3 class="text-lg font-medium text-gray-900">{{ __('Performance Insights') }}</h3>
                <div class="mt-6 space-y-4">
                    @foreach($insights as $insight)
                        <div class="rounded-md p-4
                            @if($insight['type'] === 'success') bg-green-50 border border-green-200
                            @elseif($insight['type'] === 'warning') bg-yellow-50 border border-yellow-200
                            @else bg-blue-50 border border-blue-200
                            @endif"
                        >
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <x-icon 
                                        name="{{ $insight['type'] === 'success' ? 'check-circle' : ($insight['type'] === 'warning' ? 'exclamation' : 'information-circle') }}"
                                        class="h-5 w-5
                                            @if($insight['type'] === 'success') text-green-400
                                            @elseif($insight['type'] === 'warning') text-yellow-400
                                            @else text-blue-400
                                            @endif"
                                    />
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium
                                        @if($insight['type'] === 'success') text-green-800
                                        @elseif($insight['type'] === 'warning') text-yellow-800
                                        @else text-blue-800
                                        @endif"
                                    >
                                        {{ $insight['title'] }}
                                    </h3>
                                    <div class="mt-2 text-sm
                                        @if($insight['type'] === 'success') text-green-700
                                        @elseif($insight['type'] === 'warning') text-yellow-700
                                        @else text-blue-700
                                        @endif"
                                    >
                                        {{ $insight['description'] }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush
