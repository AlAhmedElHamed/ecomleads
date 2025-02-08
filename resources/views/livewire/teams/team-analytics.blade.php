<div class="space-y-6">
    <div class="bg-white shadow-sm rounded-lg">
        <div class="p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-semibold text-gray-900">Team Analytics</h2>
                <div class="flex space-x-4">
                    <select wire:model.live="timeframe" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach($this->getTimeframeOptions() as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <select wire:model.live="selectedMetric" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach($this->getMetricOptions() as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-4">
                @if($selectedMetric === 'leads')
                    <div class="bg-white p-6 rounded-lg shadow">
                        <div class="mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Lead Generation Overview</h3>
                            <p class="text-sm text-gray-500">Number of leads generated over time</p>
                        </div>
                        <div class="h-64">
                            <canvas x-data x-init="
                                const ctx = $el.getContext('2d');
                                new Chart(ctx, {
                                    type: 'line',
                                    data: {
                                        labels: @js($metrics->pluck('date')),
                                        datasets: [{
                                            label: 'Leads',
                                            data: @js($metrics->pluck('value')),
                                            borderColor: 'rgb(79, 70, 229)',
                                            tension: 0.1
                                        }]
                                    },
                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: false,
                                    }
                                });
                            "></canvas>
                        </div>
                    </div>
                @elseif($selectedMetric === 'campaigns')
                    <div class="bg-white p-6 rounded-lg shadow">
                        <div class="mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Campaign Status Distribution</h3>
                            <p class="text-sm text-gray-500">Overview of campaign statuses</p>
                        </div>
                        <div class="h-64">
                            <canvas x-data x-init="
                                const ctx = $el.getContext('2d');
                                new Chart(ctx, {
                                    type: 'doughnut',
                                    data: {
                                        labels: @js($metrics->pluck('label')),
                                        datasets: [{
                                            data: @js($metrics->pluck('value')),
                                            backgroundColor: [
                                                'rgb(59, 130, 246)',
                                                'rgb(16, 185, 129)',
                                                'rgb(245, 158, 11)',
                                                'rgb(239, 68, 68)'
                                            ]
                                        }]
                                    },
                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: false,
                                    }
                                });
                            "></canvas>
                        </div>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($metrics as $metric)
                            <div class="bg-white p-6 rounded-lg shadow">
                                <h4 class="text-sm font-medium text-gray-500">{{ $metric['label'] }}</h4>
                                <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $metric['value'] }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="bg-white shadow-sm rounded-lg p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-medium text-gray-900">Quick Insights</h3>
        </div>

        <dl class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <div class="relative bg-white pt-5 px-4 pb-12 sm:pt-6 sm:px-6 shadow rounded-lg overflow-hidden">
                <dt>
                    <div class="absolute bg-indigo-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                    <p class="ml-16 text-sm font-medium text-gray-500 truncate">Team Performance Score</p>
                </dt>
                <dd class="ml-16 pb-6 flex items-baseline sm:pb-7">
                    <p class="text-2xl font-semibold text-gray-900">92%</p>
                    <p class="ml-2 flex items-baseline text-sm font-semibold text-green-600">
                        <svg class="self-center flex-shrink-0 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="sr-only">Increased by</span>
                        3.2%
                    </p>
                </dd>
            </div>

            <div class="relative bg-white pt-5 px-4 pb-12 sm:pt-6 sm:px-6 shadow rounded-lg overflow-hidden">
                <dt>
                    <div class="absolute bg-indigo-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <p class="ml-16 text-sm font-medium text-gray-500 truncate">Active Team Members</p>
                </dt>
                <dd class="ml-16 pb-6 flex items-baseline sm:pb-7">
                    <p class="text-2xl font-semibold text-gray-900">{{ $team->members()->count() }}</p>
                </dd>
            </div>

            <div class="relative bg-white pt-5 px-4 pb-12 sm:pt-6 sm:px-6 shadow rounded-lg overflow-hidden">
                <dt>
                    <div class="absolute bg-indigo-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <p class="ml-16 text-sm font-medium text-gray-500 truncate">Completed Campaigns</p>
                </dt>
                <dd class="ml-16 pb-6 flex items-baseline sm:pb-7">
                    <p class="text-2xl font-semibold text-gray-900">{{ $team->campaigns()->where('status', 'completed')->count() }}</p>
                </dd>
            </div>
        </dl>
    </div>
</div>
