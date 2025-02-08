<div class="space-y-6">
    <!-- Time Filter -->
    <div class="bg-white rounded-lg shadow p-4">
        <div class="sm:flex sm:items-center">
            <div class="w-full">
                <x-select wire:model.live="timeframe" class="w-full sm:w-48">
                    <option value="today">{{ __('Today') }}</option>
                    <option value="this_week">{{ __('This Week') }}</option>
                    <option value="this_month">{{ __('This Month') }}</option>
                </x-select>
            </div>
        </div>
    </div>

    <!-- Key Metrics -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Total Leads -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <x-icon name="users" class="h-6 w-6 text-gray-400" />
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">{{ __('Total Leads') }}</dt>
                            <dd class="flex items-baseline">
                                <div class="text-2xl font-semibold text-gray-900">
                                    {{ number_format($metrics['current']['total_leads']) }}
                                </div>
                                <div class="ml-2 flex items-baseline text-sm font-semibold {{ $metrics['changes']['total_leads'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $metrics['changes']['total_leads'] >= 0 ? '+' : '' }}{{ number_format($metrics['changes']['total_leads'], 1) }}%
                                </div>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Conversion Rate -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <x-icon name="chart-bar" class="h-6 w-6 text-gray-400" />
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">{{ __('Conversion Rate') }}</dt>
                            <dd class="flex items-baseline">
                                <div class="text-2xl font-semibold text-gray-900">
                                    {{ number_format($metrics['current']['conversion_rate'], 1) }}%
                                </div>
                                <div class="ml-2 flex items-baseline text-sm font-semibold {{ $metrics['changes']['converted_leads'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $metrics['changes']['converted_leads'] >= 0 ? '+' : '' }}{{ number_format($metrics['changes']['converted_leads'], 1) }}%
                                </div>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Task Completion -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <x-icon name="check-circle" class="h-6 w-6 text-gray-400" />
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">{{ __('Task Completion Rate') }}</dt>
                            <dd class="flex items-baseline">
                                <div class="text-2xl font-semibold text-gray-900">
                                    {{ number_format($metrics['current']['task_completion_rate'], 1) }}%
                                </div>
                                <div class="ml-2 flex items-baseline text-sm font-semibold {{ $metrics['changes']['completed_tasks'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $metrics['changes']['completed_tasks'] >= 0 ? '+' : '' }}{{ number_format($metrics['changes']['completed_tasks'], 1) }}%
                                </div>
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
                                <div class="text-2xl font-semibold text-gray-900">
                                    {{ number_format($metrics['current']['avg_response_time'] / 60, 1) }}m
                                </div>
                                <div class="ml-2 flex items-baseline text-sm font-semibold {{ $metrics['changes']['avg_response_time'] <= 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $metrics['changes']['avg_response_time'] <= 0 ? '' : '+' }}{{ number_format($metrics['changes']['avg_response_time'], 1) }}%
                                </div>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
        <!-- Lead Trends -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6">
                <h3 class="text-lg font-medium text-gray-900">{{ __('Lead Trends') }}</h3>
                <div class="mt-4">
                    <canvas x-data x-init="
                        new Chart($el, {
                            type: 'line',
                            data: {
                                labels: {{ json_encode($trends['leads']->pluck('date')) }},
                                datasets: [
                                    {
                                        label: '{{ __('Total Leads') }}',
                                        data: {{ json_encode($trends['leads']->pluck('total_leads')) }},
                                        borderColor: '#3B82F6',
                                        tension: 0.4
                                    },
                                    {
                                        label: '{{ __('Converted Leads') }}',
                                        data: {{ json_encode($trends['leads']->pluck('converted_leads')) }},
                                        borderColor: '#10B981',
                                        tension: 0.4
                                    }
                                ]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        ticks: {
                                            stepSize: 1
                                        }
                                    }
                                }
                            }
                        })
                    " class="h-72"></canvas>
                </div>
            </div>
        </div>

        <!-- Task Trends -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6">
                <h3 class="text-lg font-medium text-gray-900">{{ __('Task Trends') }}</h3>
                <div class="mt-4">
                    <canvas x-data x-init="
                        new Chart($el, {
                            type: 'line',
                            data: {
                                labels: {{ json_encode($trends['tasks']->pluck('date')) }},
                                datasets: [
                                    {
                                        label: '{{ __('Total Tasks') }}',
                                        data: {{ json_encode($trends['tasks']->pluck('total_tasks')) }},
                                        borderColor: '#6366F1',
                                        tension: 0.4
                                    },
                                    {
                                        label: '{{ __('Completed Tasks') }}',
                                        data: {{ json_encode($trends['tasks']->pluck('completed_tasks')) }},
                                        borderColor: '#F59E0B',
                                        tension: 0.4
                                    }
                                ]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        ticks: {
                                            stepSize: 1
                                        }
                                    }
                                }
                            }
                        })
                    " class="h-72"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Team Member Performance -->
    <div class="bg-white shadow rounded-lg">
        <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900">{{ __('Team Member Performance') }}</h3>
            <div class="mt-6">
                <div class="flex flex-col">
                    <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                        <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                            <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                {{ __('Member') }}
                                            </th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                {{ __('Total Leads') }}
                                            </th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                {{ __('Conversion Rate') }}
                                            </th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                {{ __('Task Completion') }}
                                            </th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                {{ __('Avg Response') }}
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($memberMetrics as $data)
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="flex items-center">
                                                        <div class="flex-shrink-0 h-10 w-10">
                                                            <img class="h-10 w-10 rounded-full" src="{{ $data['member']['profile_photo_url'] }}" alt="">
                                                        </div>
                                                        <div class="ml-4">
                                                            <div class="text-sm font-medium text-gray-900">
                                                                {{ $data['member']['name'] }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                    {{ number_format($data['metrics']['total_leads']) }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="flex items-center">
                                                        <div class="w-full bg-gray-200 rounded-full h-2.5 mr-2">
                                                            <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ min($data['metrics']['conversion_rate'], 100) }}%"></div>
                                                        </div>
                                                        <span class="text-sm text-gray-500">{{ number_format($data['metrics']['conversion_rate'], 1) }}%</span>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="flex items-center">
                                                        <div class="w-full bg-gray-200 rounded-full h-2.5 mr-2">
                                                            <div class="bg-green-600 h-2.5 rounded-full" style="width: {{ min($data['metrics']['task_completion_rate'], 100) }}%"></div>
                                                        </div>
                                                        <span class="text-sm text-gray-500">{{ number_format($data['metrics']['task_completion_rate'], 1) }}%</span>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                    {{ number_format($data['metrics']['avg_response_time'] / 60, 1) }}m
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
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush
