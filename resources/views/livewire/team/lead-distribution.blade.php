<div class="space-y-6">
    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 sm:p-6 lg:p-8">
        <div class="flex flex-col sm:flex-row gap-4">
            <x-select wire:model.live="timeframe" class="sm:w-1/3">
                <option value="today">{{ __('Today') }}</option>
                <option value="this_week">{{ __('This Week') }}</option>
                <option value="last_week">{{ __('Last Week') }}</option>
                <option value="this_month">{{ __('This Month') }}</option>
            </x-select>

            <x-select wire:model.live="memberId" class="sm:w-1/3">
                <option value="">{{ __('All Members') }}</option>
                @foreach($this->teamMembers as $member)
                    <option value="{{ $member->id }}">{{ $member->name }}</option>
                @endforeach
            </x-select>

            <x-select wire:model.live="source" class="sm:w-1/3">
                <option value="">{{ __('All Sources') }}</option>
                @foreach($this->leadSources as $source)
                    <option value="{{ $source }}">{{ __(ucwords(str_replace('_', ' ', $source))) }}</option>
                @endforeach
            </x-select>
        </div>
    </div>

    <!-- Lead Metrics -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <x-metric-card 
            title="{{ __('Total Leads') }}" 
            value="{{ number_format($metrics['total_leads']) }}" 
            icon="users"
            class="bg-blue-50"
        />
        <x-metric-card 
            title="{{ __('Assigned Leads') }}" 
            value="{{ number_format($metrics['assigned_leads']) }}" 
            icon="user-group"
            class="bg-green-50"
        />
        <x-metric-card 
            title="{{ __('Conversion Rate') }}" 
            value="{{ number_format($metrics['conversion_rate'], 1) }}%" 
            icon="chart-bar"
            class="bg-purple-50"
        />
        <x-metric-card 
            title="{{ __('Avg Response Time') }}" 
            value="{{ number_format($metrics['avg_response_time'] / 60, 1) }}m" 
            icon="clock"
            class="bg-yellow-50"
        />
    </div>

    <!-- Distribution Charts -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Lead Sources -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 sm:p-6 lg:p-8">
                <h3 class="text-lg font-medium text-gray-900">{{ __('Lead Sources') }}</h3>
                <div class="mt-4 h-72">
                    <canvas x-data x-init="
                        new Chart($el, {
                            type: 'doughnut',
                            data: {
                                labels: {{ json_encode($metrics['leads_by_source']->pluck('source')) }},
                                datasets: [{
                                    data: {{ json_encode($metrics['leads_by_source']->pluck('count')) }},
                                    backgroundColor: [
                                        '#3B82F6',
                                        '#10B981',
                                        '#6366F1',
                                        '#F59E0B',
                                        '#EC4899'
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
        </div>

        <!-- Daily Distribution -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 sm:p-6 lg:p-8">
                <h3 class="text-lg font-medium text-gray-900">{{ __('Daily Distribution') }}</h3>
                <div class="mt-4 h-72">
                    <canvas x-data x-init="
                        new Chart($el, {
                            type: 'bar',
                            data: {
                                labels: {{ json_encode(array_keys($distribution['daily']->toArray())) }},
                                datasets: [
                                    @foreach($this->teamMembers as $member)
                                        {
                                            label: '{{ $member->name }}',
                                            data: {{ json_encode($distribution['daily']->map(fn($day) => 
                                                collect($day)->where('assigned_to', $member->id)->sum('count')
                                            )) }},
                                            backgroundColor: '{{ ['#3B82F6', '#10B981', '#6366F1', '#F59E0B', '#EC4899'][$loop->index % 5] }}'
                                        },
                                    @endforeach
                                ]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                scales: {
                                    x: {
                                        stacked: true
                                    },
                                    y: {
                                        stacked: true,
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

    <!-- Team Member Performance -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-4 sm:p-6 lg:p-8">
            <h3 class="text-lg font-medium text-gray-900">{{ __('Team Member Performance') }}</h3>
            <div class="mt-6">
                <div class="flex flex-col">
                    <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                        <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                            <div class="overflow-hidden border border-gray-200 sm:rounded-lg">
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
                                                {{ __('Converted') }}
                                            </th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                {{ __('Conversion Rate') }}
                                            </th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                {{ __('Avg Response') }}
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($distribution['by_member'] as $data)
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="flex items-center">
                                                        <div class="flex-shrink-0 h-10 w-10">
                                                            <img class="h-10 w-10 rounded-full" src="{{ $data['member']->profile_photo_url }}" alt="">
                                                        </div>
                                                        <div class="ml-4">
                                                            <div class="text-sm font-medium text-gray-900">
                                                                {{ $data['member']->name }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                    {{ number_format($data['total']) }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                    {{ number_format($data['converted']) }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="flex items-center">
                                                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                                                            <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ min($data['conversion_rate'], 100) }}%"></div>
                                                        </div>
                                                        <span class="ml-2 text-sm text-gray-500">{{ number_format($data['conversion_rate'], 1) }}%</span>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                    {{ number_format($data['avg_response_time'] / 60, 1) }}m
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

    <!-- Recent Leads -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-4 sm:p-6 lg:p-8">
            <h3 class="text-lg font-medium text-gray-900">{{ __('Recent Leads') }}</h3>
            <div class="mt-6">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('Lead') }}
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('Source') }}
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('Assigned To') }}
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('Status') }}
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('Created') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($leads as $lead)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $lead->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $lead->email }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ __(ucwords(str_replace('_', ' ', $lead->source))) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($lead->assignee)
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-8 w-8">
                                                <img class="h-8 w-8 rounded-full" src="{{ $lead->assignee->profile_photo_url }}" alt="">
                                            </div>
                                            <div class="ml-3">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $lead->assignee->name }}
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-sm text-gray-500">{{ __('Unassigned') }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                        @if($lead->status === 'converted') bg-green-100 text-green-800
                                        @elseif($lead->status === 'in_progress') bg-blue-100 text-blue-800
                                        @elseif($lead->status === 'lost') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800
                                        @endif"
                                    >
                                        {{ __(ucwords(str_replace('_', ' ', $lead->status))) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $lead->created_at->diffForHumans() }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-6">
                    {{ $leads->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush
