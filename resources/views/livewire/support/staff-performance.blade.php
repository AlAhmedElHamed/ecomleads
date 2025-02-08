<div class="bg-white shadow-sm rounded-lg">
    <div class="p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-semibold text-gray-900">Support Staff Performance</h2>
            <div class="flex space-x-4">
                <!-- Staff Filter -->
                <select wire:model.live="selectedStaff" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">All Staff</option>
                    @foreach($supportStaff as $staff)
                        <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                    @endforeach
                </select>

                <!-- Date Range -->
                <div class="flex items-center space-x-2">
                    <select wire:model.live="dateRange" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach($dateRangeOptions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>

                    @if($dateRange === 'custom')
                        <input type="date" wire:model.live="customStartDate" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <span class="text-gray-500">to</span>
                        <input type="date" wire:model.live="customEndDate" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @endif
                </div>

                <!-- Metric Filter -->
                <select wire:model.live="metric" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @foreach($metricOptions as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Performance Cards -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 mb-8">
            @foreach($performanceData as $data)
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <img class="h-10 w-10 rounded-full" src="{{ $data['user']->profile_photo_url }}" alt="{{ $data['user']->name }}">
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900">{{ $data['user']->name }}</h3>
                                <p class="text-sm text-gray-500">Support Staff</p>
                            </div>
                        </div>

                        <div class="mt-4">
                            @switch($metric)
                                @case('tickets')
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <p class="text-sm font-medium text-gray-500">Handled</p>
                                            <p class="mt-1 text-3xl font-semibold text-gray-900">{{ $data['metrics']['tickets_handled'] }}</p>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-500">Resolved</p>
                                            <p class="mt-1 text-3xl font-semibold text-gray-900">{{ $data['metrics']['tickets_resolved'] }}</p>
                                        </div>
                                    </div>
                                    @break

                                @case('response_time')
                                    <div>
                                        <p class="text-sm font-medium text-gray-500">Average Response Time</p>
                                        <p class="mt-1 text-3xl font-semibold text-gray-900">{{ round($data['metrics']['average_response_time'] / 60, 1) }}m</p>
                                    </div>
                                    @break

                                @case('resolution_time')
                                    <div>
                                        <p class="text-sm font-medium text-gray-500">Average Resolution Time</p>
                                        <p class="mt-1 text-3xl font-semibold text-gray-900">{{ round($data['metrics']['average_resolution_time'] / 3600, 1) }}h</p>
                                    </div>
                                    @break

                                @case('satisfaction')
                                    <div>
                                        <p class="text-sm font-medium text-gray-500">Customer Satisfaction</p>
                                        <div class="flex items-center mt-1">
                                            <p class="text-3xl font-semibold text-gray-900">{{ number_format($data['metrics']['customer_satisfaction_score'], 1) }}</p>
                                            <div class="ml-2 flex text-yellow-400">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= round($data['metrics']['customer_satisfaction_score']))
                                                        <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20">
                                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                        </svg>
                                                    @else
                                                        <svg class="h-5 w-5 fill-current text-gray-300" viewBox="0 0 20 20">
                                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                        </svg>
                                                    @endif
                                                @endfor
                                            </div>
                                        </div>
                                    </div>
                                    @break

                                @case('resolution_rate')
                                    <div>
                                        <p class="text-sm font-medium text-gray-500">Resolution Rate</p>
                                        <p class="mt-1 text-3xl font-semibold text-gray-900">{{ number_format($data['metrics']['resolution_rate'], 1) }}%</p>
                                    </div>
                                    @break
                            @endswitch
                        </div>

                        <div class="mt-4 flex items-center">
                            @switch($data['trend'])
                                @case('improving')
                                    <div class="flex items-center text-green-600">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                        </svg>
                                        <span class="ml-1.5 text-sm font-medium">Improving</span>
                                    </div>
                                    @break

                                @case('declining')
                                    <div class="flex items-center text-red-600">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0v-8m0 8l-8-8-4 4-6-6"></path>
                                        </svg>
                                        <span class="ml-1.5 text-sm font-medium">Declining</span>
                                    </div>
                                    @break

                                @default
                                    <div class="flex items-center text-gray-600">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14"></path>
                                        </svg>
                                        <span class="ml-1.5 text-sm font-medium">Stable</span>
                                    </div>
                            @endswitch
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Performance Details -->
        @if($performanceData->count() > 0)
            <div class="mt-8">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Detailed Performance</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Staff</th>
                                <th class="px-6 py-3 bg-gray-50 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Tickets Handled</th>
                                <th class="px-6 py-3 bg-gray-50 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Tickets Resolved</th>
                                <th class="px-6 py-3 bg-gray-50 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Avg Response</th>
                                <th class="px-6 py-3 bg-gray-50 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Avg Resolution</th>
                                <th class="px-6 py-3 bg-gray-50 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">CSAT</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($performanceData as $data)
                                @foreach($data['details'] as $detail)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $detail->date->format('M j, Y') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $data['user']->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">{{ $detail->tickets_handled }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">{{ $detail->tickets_resolved }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">{{ round($detail->average_response_time / 60, 1) }}m</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">{{ round($detail->average_resolution_time / 3600, 1) }}h</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">{{ number_format($detail->customer_satisfaction_score, 1) }}</td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</div>
