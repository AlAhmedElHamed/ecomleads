<div class="min-h-screen bg-gray-100">
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Test Info -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">
                        {{ $test->name }} - {{ __('Results Analysis') }}
                    </h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">
                        {{ $test->description }}
                    </p>
                </div>
            </div>

            <!-- Analysis Controls -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
                <div class="px-4 py-5 sm:p-6">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <!-- Metrics Selection -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('Metrics') }}</label>
                            <div class="mt-2 space-y-2">
                                @foreach($this->metrics as $value => $label)
                                    <div class="flex items-center">
                                        <input type="checkbox" 
                                            wire:model="selectedMetrics" 
                                            value="{{ $value }}"
                                            class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                        <label class="ml-2 text-sm text-gray-700">{{ $label }}</label>
                                    </div>
                                @endforeach
                            </div>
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

                        <!-- Segmentation -->
                        <div>
                            <label for="segmentBy" class="block text-sm font-medium text-gray-700">{{ __('Segment By') }}</label>
                            <select wire:model="segmentBy" id="segmentBy" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                @foreach($this->segmentOptions as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Advanced Stats Toggle -->
                        <div class="flex items-center">
                            <button type="button" wire:click="$toggle('showAdvancedStats')" class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                {{ $showAdvancedStats ? __('Hide Advanced Stats') : __('Show Advanced Stats') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Results Table -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
                <div class="px-4 py-5 sm:p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="text-lg font-medium text-gray-900">{{ __('Results') }}</h4>
                        <div class="flex items-center space-x-2">
                            <select wire:model="exportFormat" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                <option value="csv">CSV</option>
                                <option value="xlsx">Excel</option>
                                <option value="pdf">PDF</option>
                            </select>
                            <button wire:click="exportResults" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                {{ __('Export') }}
                            </button>
                        </div>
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
                                                @if($segmentBy !== 'none')
                                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        {{ $this->segmentOptions[$segmentBy] }}
                                                    </th>
                                                @endif
                                                @foreach($selectedMetrics as $metric)
                                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        {{ $this->metrics[$metric] }}
                                                    </th>
                                                @endforeach
                                                @if($showAdvancedStats)
                                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        {{ __('Improvement') }}
                                                    </th>
                                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        {{ __('Confidence') }}
                                                    </th>
                                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        {{ __('Sample Size') }}
                                                    </th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach($results as $result)
                                                <tr>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                        {{ $test->variants->find($result['variant_id'])->name }}
                                                        @if($test->variants->find($result['variant_id'])->is_control)
                                                            <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                                {{ __('Control') }}
                                                            </span>
                                                        @endif
                                                    </td>
                                                    @if($segmentBy !== 'none')
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                            {{ $result['segment'] ?? __('All') }}
                                                        </td>
                                                    @endif
                                                    @foreach($selectedMetrics as $metric)
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                            @if(str_contains($metric, 'rate'))
                                                                {{ number_format($result['metrics'][$metric], 2) }}%
                                                            @else
                                                                {{ number_format($result['metrics'][$metric], 2) }}
                                                            @endif
                                                        </td>
                                                    @endforeach
                                                    @if($showAdvancedStats)
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm {{ $result['metrics']['improvement'] > 0 ? 'text-green-600' : 'text-red-600' }}">
                                                            {{ $result['metrics']['improvement'] > 0 ? '+' : '' }}{{ number_format($result['metrics']['improvement'], 2) }}%
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm {{ $result['metrics']['confidence'] >= 95 ? 'text-green-600' : 'text-gray-500' }}">
                                                            {{ number_format($result['metrics']['confidence'], 2) }}%
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                            {{ number_format($result['metrics']['sample_size']) }}
                                                        </td>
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

            <!-- Visualization -->
            @if(count($selectedMetrics) > 0)
                <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-4">{{ __('Visualization') }}</h4>
                        <div class="h-96">
                            <canvas x-data="{
                                chart: null,
                                init() {
                                    const ctx = this.$el.getContext('2d');
                                    const datasets = @js($results->map(fn($result) => [
                                        'label' => $test->variants->find($result['variant_id'])->name,
                                        'data' => collect($selectedMetrics)->map(fn($metric) => $result['metrics'][$metric])->values(),
                                        'backgroundColor' => $test->variants->find($result['variant_id'])->is_control ? 'rgba(59, 130, 246, 0.5)' : 'rgba(16, 185, 129, 0.5)',
                                        'borderColor' => $test->variants->find($result['variant_id'])->is_control ? 'rgb(59, 130, 246)' : 'rgb(16, 185, 129)',
                                        'borderWidth' => 1
                                    ]));

                                    this.chart = new Chart(ctx, {
                                        type: 'bar',
                                        data: {
                                            labels: @js(collect($selectedMetrics)->map(fn($metric) => $this->metrics[$metric])->values()),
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
                </div>
            @endif
        </div>
    </div>
</div>
