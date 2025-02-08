<div class="min-h-screen bg-gray-100">
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Test Overview -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
                <div class="px-4 py-5 sm:px-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg leading-6 font-medium text-gray-900">{{ $test->name }}</h3>
                            <p class="mt-1 max-w-2xl text-sm text-gray-500">{{ $test->description }}</p>
                        </div>
                        <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium {{ $test->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst($test->status) }}
                        </span>
                    </div>
                </div>
                <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-3">
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">{{ __('Start Date') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ Carbon\Carbon::parse($test->start_date)->format('M d, Y') }}</dd>
                        </div>
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">{{ __('End Date') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ Carbon\Carbon::parse($test->end_date)->format('M d, Y') }}</dd>
                        </div>
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">{{ __('Traffic Allocation') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $test->traffic_allocation }}%</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
                <div class="px-4 py-5 sm:p-6">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-4">
                        <div>
                            <label for="dateRange" class="block text-sm font-medium text-gray-700">{{ __('Date Range') }}</label>
                            <select wire:model="selectedDateRange" id="dateRange" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                @foreach($this->dateRanges as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        @if($selectedDateRange === 'custom')
                            <div>
                                <label for="customStartDate" class="block text-sm font-medium text-gray-700">{{ __('Start Date') }}</label>
                                <input type="date" wire:model="customStartDate" id="customStartDate" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>
                            <div>
                                <label for="customEndDate" class="block text-sm font-medium text-gray-700">{{ __('End Date') }}</label>
                                <input type="date" wire:model="customEndDate" id="customEndDate" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>
                        @endif

                        <div>
                            <label for="metric" class="block text-sm font-medium text-gray-700">{{ __('Primary Metric') }}</label>
                            <select wire:model="selectedMetric" id="metric" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                @foreach($this->metrics as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="confidenceLevel" class="block text-sm font-medium text-gray-700">{{ __('Confidence Level') }}</label>
                            <select wire:model="confidenceLevel" id="confidenceLevel" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                <option value="90">90%</option>
                                <option value="95">95%</option>
                                <option value="99">99%</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Results Summary -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">{{ __('Results Summary') }}</h3>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($testData as $variant)
                            <div class="bg-gray-50 overflow-hidden shadow rounded-lg">
                                <div class="px-4 py-5 sm:p-6">
                                    <div class="flex items-center justify-between mb-4">
                                        <h4 class="text-base font-medium text-gray-900">{{ $variant['name'] }}</h4>
                                        @if($variant['is_control'])
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                {{ __('Control') }}
                                            </span>
                                        @endif
                                    </div>

                                    <dl>
                                        <div class="flex justify-between py-2 border-t border-gray-200">
                                            <dt class="text-sm font-medium text-gray-500">{{ __('Participants') }}</dt>
                                            <dd class="text-sm text-gray-900">{{ number_format($variant['metrics']['participants']) }}</dd>
                                        </div>
                                        <div class="flex justify-between py-2 border-t border-gray-200">
                                            <dt class="text-sm font-medium text-gray-500">{{ __('Conversions') }}</dt>
                                            <dd class="text-sm text-gray-900">{{ number_format($variant['metrics']['conversions']) }}</dd>
                                        </div>
                                        <div class="flex justify-between py-2 border-t border-gray-200">
                                            <dt class="text-sm font-medium text-gray-500">{{ __('Conversion Rate') }}</dt>
                                            <dd class="text-sm text-gray-900">{{ number_format($variant['metrics']['conversion_rate'], 2) }}%</dd>
                                        </div>
                                        @if(!$variant['is_control'])
                                            @php
                                                $significance = $significanceData->firstWhere('variant_id', $variant['id']);
                                            @endphp
                                            <div class="flex justify-between py-2 border-t border-gray-200">
                                                <dt class="text-sm font-medium text-gray-500">{{ __('Improvement') }}</dt>
                                                <dd class="text-sm {{ $significance['improvement'] > 0 ? 'text-green-600' : 'text-red-600' }}">
                                                    {{ $significance['improvement'] > 0 ? '+' : '' }}{{ number_format($significance['improvement'], 2) }}%
                                                </dd>
                                            </div>
                                            <div class="flex justify-between py-2 border-t border-gray-200">
                                                <dt class="text-sm font-medium text-gray-500">{{ __('Confidence') }}</dt>
                                                <dd class="text-sm {{ $significance['is_significant'] ? 'text-green-600' : 'text-gray-900' }}">
                                                    {{ number_format($significance['confidence'], 2) }}%
                                                </dd>
                                            </div>
                                        @endif
                                    </dl>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Trend Chart -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">{{ __('Conversion Trend') }}</h3>
                    <div class="h-96">
                        <canvas x-data="{
                            chart: null,
                            init() {
                                this.chart = new Chart(this.$el, {
                                    type: 'line',
                                    data: {
                                        labels: @json($chartData['labels']),
                                        datasets: @json($chartData['datasets']->map(fn($dataset) => [
                                            'label' => $dataset['label'],
                                            'data' => $dataset['data'],
                                            'borderColor' => $dataset['label'] === 'Control' ? '#3B82F6' : '#10B981',
                                            'backgroundColor' => 'transparent',
                                            'tension' => 0.4
                                        ]))
                                    },
                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: false,
                                        plugins: {
                                            legend: {
                                                position: 'top'
                                            }
                                        },
                                        scales: {
                                            y: {
                                                beginAtZero: true,
                                                ticks: {
                                                    callback: value => value + '%'
                                                }
                                            }
                                        }
                                    }
                                });
                            }
                        }"></canvas>
                    </div>
                </div>
            </div>

            <!-- Raw Data -->
            @if($showRawData)
                <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">{{ __('Raw Data') }}</h3>
                            <button wire:click="$toggle('showRawData')" class="text-sm text-gray-600 hover:text-gray-900">
                                {{ __('Hide Raw Data') }}
                            </button>
                        </div>
                        <div class="flex flex-col">
                            <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                                <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                                    <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
                                        <table class="min-w-full divide-y divide-gray-200">
                                            <thead class="bg-gray-50">
                                                <tr>
                                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        {{ __('Variant') }}
                                                    </th>
                                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        {{ __('Participants') }}
                                                    </th>
                                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        {{ __('Conversions') }}
                                                    </th>
                                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        {{ __('Conversion Rate') }}
                                                    </th>
                                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        {{ __('Improvement') }}
                                                    </th>
                                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        {{ __('Confidence') }}
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody class="bg-white divide-y divide-gray-200">
                                                @foreach($testData as $variant)
                                                    <tr>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                            {{ $variant['name'] }}
                                                            @if($variant['is_control'])
                                                                <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                                    {{ __('Control') }}
                                                                </span>
                                                            @endif
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                            {{ number_format($variant['metrics']['participants']) }}
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                            {{ number_format($variant['metrics']['conversions']) }}
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                            {{ number_format($variant['metrics']['conversion_rate'], 2) }}%
                                                        </td>
                                                        @if(!$variant['is_control'])
                                                            @php
                                                                $significance = $significanceData->firstWhere('variant_id', $variant['id']);
                                                            @endphp
                                                            <td class="px-6 py-4 whitespace-nowrap text-sm {{ $significance['improvement'] > 0 ? 'text-green-600' : 'text-red-600' }}">
                                                                {{ $significance['improvement'] > 0 ? '+' : '' }}{{ number_format($significance['improvement'], 2) }}%
                                                            </td>
                                                            <td class="px-6 py-4 whitespace-nowrap text-sm {{ $significance['is_significant'] ? 'text-green-600' : 'text-gray-500' }}">
                                                                {{ number_format($significance['confidence'], 2) }}%
                                                            </td>
                                                        @else
                                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">-</td>
                                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">-</td>
                                                        @endif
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
            @else
                <div class="text-center">
                    <button wire:click="$toggle('showRawData')" class="text-sm text-gray-600 hover:text-gray-900">
                        {{ __('Show Raw Data') }}
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>
