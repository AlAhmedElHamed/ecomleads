<div>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Performance Metrics') }}
            </h2>
            <div class="flex items-center space-x-4">
                <select wire:model="dateRange" class="rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                    <option value="week">This Week</option>
                    <option value="month">This Month</option>
                    <option value="quarter">This Quarter</option>
                    <option value="year">This Year</option>
                </select>
                <select wire:model="selectedMember" class="rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                    <option value="">All Members</option>
                    @foreach($teamMembers as $member)
                        <option value="{{ $member->id }}">{{ $member->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- ROI Metrics -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 lg:p-8">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-6">ROI Tracking</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <x-metric-card title="Overall ROI" value="{{ $roiMetrics['overall'] }}%" />
                        <x-metric-card title="Best Channel ROI" value="{{ $roiMetrics['channel']['best'] }}%" />
                        <x-metric-card title="Best Campaign ROI" value="{{ $roiMetrics['campaign']['best'] }}%" />
                        <x-metric-card title="Monthly Trend" value="{{ $roiMetrics['trends']['monthly'] }}%" />
                    </div>
                    <div class="mt-6" x-data="{}" x-init="$nextTick(() => {
                        new ApexCharts($refs.roiChart, {
                            chart: { type: 'line', height: 300 },
                            series: {{ json_encode($roiMetrics['trends']['data']) }},
                            xaxis: { type: 'datetime' }
                        }).render()
                    })">
                        <div x-ref="roiChart"></div>
                    </div>
                </div>
            </div>

            <!-- Campaign Performance -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 lg:p-8">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-6">Campaign Performance</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <x-metric-card title="Cost Per Lead" value="${{ number_format($campaignMetrics['cpl'], 2) }}" />
                        <x-metric-card title="Cost Per Click" value="${{ number_format($campaignMetrics['cpc'], 2) }}" />
                        <x-metric-card title="Conversion Rate" value="{{ $campaignMetrics['conversion_rates']['overall'] }}%" />
                        <x-metric-card title="Engagement Rate" value="{{ $campaignMetrics['engagement']['rate'] }}%" />
                    </div>
                    <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Conversion Trends -->
                        <div x-data="{}" x-init="$nextTick(() => {
                            new ApexCharts($refs.conversionChart, {
                                chart: { type: 'area', height: 300 },
                                series: {{ json_encode($campaignMetrics['trends']['conversion']) }},
                                xaxis: { type: 'datetime' }
                            }).render()
                        })">
                            <div x-ref="conversionChart"></div>
                        </div>
                        <!-- Engagement Metrics -->
                        <div x-data="{}" x-init="$nextTick(() => {
                            new ApexCharts($refs.engagementChart, {
                                chart: { type: 'bar', height: 300 },
                                series: {{ json_encode($campaignMetrics['trends']['engagement']) }},
                                xaxis: { categories: ['Clicks', 'Comments', 'Shares', 'Time Spent'] }
                            }).render()
                        })">
                            <div x-ref="engagementChart"></div>
                        </div>
                    </div>

                            <!-- Conversion Rate Card -->
                            <div class="bg-white dark:bg-gray-700 overflow-hidden shadow rounded-lg">
                                <div class="p-5">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0">
                                            <svg class="h-6 w-6 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                            </svg>
                                        </div>
                                        <div class="ml-5 w-0 flex-1">
                                            <dl>
                                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                                    {{ __('Conversion Rate') }}
                                                </dt>
                                                <dd class="flex items-baseline">
                                                    <div class="text-2xl font-semibold text-gray-900 dark:text-gray-100">
                                                        0%
                                                    </div>
                                                </dd>
                                            </dl>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Cost per Lead Card -->
                            <div class="bg-white dark:bg-gray-700 overflow-hidden shadow rounded-lg">
                                <div class="p-5">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0">
                                            <svg class="h-6 w-6 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <div class="ml-5 w-0 flex-1">
                                            <dl>
                                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                                    {{ __('Cost per Lead') }}
                                                </dt>
                                                <dd class="flex items-baseline">
                                                    <div class="text-2xl font-semibold text-gray-900 dark:text-gray-100">
                                                        $0.00
                                                    </div>
                                                </dd>
                                            </dl>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Performance Chart -->
                    <div class="mt-8">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            {{ __('Performance Trends') }}
                        </h3>
                        <div class="mt-4">
                            <div class="h-96 bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                                <!-- Add Alpine.js chart component here -->
                                <div x-data="{ chart: null }" x-init="chart = new ApexCharts($refs.chart, options); chart.render()" class="h-full">
                                    <div x-ref="chart" class="h-full"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        const options = {
            chart: {
                type: 'line',
                height: '100%',
                toolbar: {
                    show: false
                },
                zoom: {
                    enabled: false
                }
            },
            series: [{
                name: 'ROI',
                data: []
            }],
            xaxis: {
                categories: [],
                labels: {
                    style: {
                        colors: '#9ca3af'
                    }
                }
            },
            yaxis: {
                labels: {
                    style: {
                        colors: '#9ca3af'
                    }
                }
            },
            theme: {
                mode: 'dark'
            }
        };
    </script>
    @endpush
</div>
