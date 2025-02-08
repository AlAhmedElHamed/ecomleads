<div>
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6">
            <div class="flex justify-between items-center">
                <h3 class="text-lg leading-6 font-medium text-gray-900">{{ __('Statistical Analysis') }}</h3>
                <button wire:click="exportAnalysis" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    {{ __('Export Analysis') }}
                </button>
            </div>
        </div>

        <div class="border-t border-gray-200 px-4 py-5 sm:p-6">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <!-- Metric Selection -->
                <div>
                    <label for="metric" class="block text-sm font-medium text-gray-700">{{ __('Metric') }}</label>
                    <select wire:model="metric" id="metric" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        @foreach($this->metrics as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Timeframe -->
                <div>
                    <label for="timeframe" class="block text-sm font-medium text-gray-700">{{ __('Timeframe') }}</label>
                    <select wire:model="timeframe" id="timeframe" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        @foreach($this->timeframes as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Confidence Level -->
                <div>
                    <label for="confidenceLevel" class="block text-sm font-medium text-gray-700">{{ __('Confidence Level') }}</label>
                    <select wire:model="confidenceLevel" id="confidenceLevel" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        @foreach($this->confidenceLevels as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Advanced Metrics Toggle -->
                <div class="flex items-center">
                    <button type="button" wire:click="$toggle('showAdvancedMetrics')" class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        {{ $showAdvancedMetrics ? __('Hide Advanced Metrics') : __('Show Advanced Metrics') }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Results Table -->
        <div class="px-4 py-5 sm:p-6">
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
                                            {{ __('Sample Size') }}
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            {{ $this->metrics[$metric] }}
                                        </th>
                                        @if($showAdvancedMetrics)
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                {{ __('Standard Error') }}
                                            </th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                {{ __('Confidence Interval') }}
                                            </th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                {{ __('Improvement') }}
                                            </th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                {{ __('Statistical Significance') }}
                                            </th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($results as $result)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $result['name'] }}
                                                @if($result['is_control'])
                                                    <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                        {{ __('Control') }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ number_format($result['sample_size']) }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                @if(str_contains($metric, 'rate'))
                                                    {{ number_format($result[$metric] * 100, 2) }}%
                                                @else
                                                    {{ number_format($result[$metric], 2) }}
                                                @endif
                                            </td>
                                            @if($showAdvancedMetrics)
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                    {{ number_format($result['standard_error'], 4) }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                    {{ number_format($result['confidence_interval']['lower'] * 100, 2) }}% - {{ number_format($result['confidence_interval']['upper'] * 100, 2) }}%
                                                </td>
                                                @if(!$result['is_control'])
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm {{ $result['improvement'] > 0 ? 'text-green-600' : 'text-red-600' }}">
                                                        {{ $result['improvement'] > 0 ? '+' : '' }}{{ number_format($result['improvement'] * 100, 2) }}%
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $result['significant'] ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                                            {{ $result['significant'] ? __('Significant') : __('Not Significant') }}
                                                            (p = {{ number_format($result['p_value'], 4) }})
                                                        </span>
                                                    </td>
                                                @else
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">-</td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">-</td>
                                                @endif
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

        <!-- Visualization -->
        @if($showAdvancedMetrics)
            <div class="px-4 py-5 sm:p-6">
                <h4 class="text-lg font-medium text-gray-900 mb-4">{{ __('Visualization') }}</h4>
                <div class="h-96">
                    <canvas x-data="{
                        chart: null,
                        init() {
                            const ctx = this.$el.getContext('2d');
                            const datasets = @js($results->map(fn($result) => [
                                'label' => $result['name'],
                                'data' => [
                                    $result[$metric],
                                    $result['confidence_interval']['lower'],
                                    $result['confidence_interval']['upper']
                                ],
                                'backgroundColor' => $result['is_control'] ? 'rgba(59, 130, 246, 0.5)' : 'rgba(16, 185, 129, 0.5)',
                                'borderColor' => $result['is_control'] ? 'rgb(59, 130, 246)' : 'rgb(16, 185, 129)',
                                'borderWidth' => 1
                            ]));

                            this.chart = new Chart(ctx, {
                                type: 'bar',
                                data: {
                                    labels: ['Value', 'CI Lower', 'CI Upper'],
                                    datasets: datasets
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                    scales: {
                                        y: {
                                            beginAtZero: true,
                                            ticks: {
                                                callback: value => value + (value % 1 === 0 ? '' : '%')
                                            }
                                        }
                                    },
                                    plugins: {
                                        legend: {
                                            position: 'top'
                                        }
                                    }
                                }
                            });
                        }
                    }"></canvas>
                </div>
            </div>
        @endif
    </div>
</div>
