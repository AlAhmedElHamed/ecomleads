<div>
    <!-- Header -->
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Analytics</h1>
            <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                Track and analyze your campaign performance across all platforms
            </p>
        </div>
    </div>

    <!-- Filters -->
    <div class="mt-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="sm:w-48">
            <select wire:model.live="dateRange" class="block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 focus:border-primary focus:ring-primary sm:text-sm">
                @foreach($dateRanges as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="sm:w-48">
            <select wire:model.live="platform" class="block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 focus:border-primary focus:ring-primary sm:text-sm">
                <option value="">All Platforms</option>
                @foreach($platforms as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="sm:w-64">
            <select wire:model.live="campaignId" class="block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 focus:border-primary focus:ring-primary sm:text-sm">
                <option value="">All Campaigns</option>
                @foreach($campaigns as $campaign)
                    <option value="{{ $campaign->id }}">{{ $campaign->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Stats Overview -->
    <dl class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-3">
        <div class="overflow-hidden rounded-lg bg-white dark:bg-gray-800 px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500 dark:text-gray-400">Total Budget</dt>
            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900 dark:text-gray-100">${{ number_format($spendingStats['total_budget'], 2) }}</dd>
        </div>

        <div class="overflow-hidden rounded-lg bg-white dark:bg-gray-800 px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500 dark:text-gray-400">Average Daily Spend</dt>
            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900 dark:text-gray-100">${{ number_format($spendingStats['avg_daily_spend'], 2) }}</dd>
        </div>

        <div class="overflow-hidden rounded-lg bg-white dark:bg-gray-800 px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500 dark:text-gray-400">Active Campaigns</dt>
            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900 dark:text-gray-100">{{ $spendingStats['campaign_count'] }}</dd>
        </div>
    </dl>

    <!-- Charts -->
    <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-2">
        <!-- Daily Spending Chart -->
        <div class="rounded-lg bg-white dark:bg-gray-800 shadow">
            <div class="p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100">Daily Spending</h3>
                <div class="mt-2">
                    <div class="min-h-[300px]">
                        <!-- Chart will be rendered here by Alpine.js -->
                        <div x-data="dailySpendingChart(@js($dailySpending))" x-init="initChart()">
                            <canvas x-ref="canvas"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Platform Breakdown Chart -->
        <div class="rounded-lg bg-white dark:bg-gray-800 shadow">
            <div class="p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100">Platform Breakdown</h3>
                <div class="mt-2">
                    <div class="min-h-[300px]">
                        <!-- Chart will be rendered here by Alpine.js -->
                        <div x-data="platformBreakdownChart(@js($platformBreakdown))" x-init="initChart()">
                            <canvas x-ref="canvas"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Campaigns -->
    <div class="mt-8">
        <div class="rounded-lg bg-white dark:bg-gray-800 shadow">
            <div class="p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100">Top Performing Campaigns</h3>
                <div class="mt-6">
                    <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
                        <table class="min-w-full divide-y divide-gray-300 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-900">
                                <tr>
                                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 dark:text-gray-100 sm:pl-6">Campaign</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">Platform</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">Budget</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">Duration</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800">
                                @foreach($topCampaigns as $campaign)
                                    <tr>
                                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 dark:text-gray-100 sm:pl-6">
                                            {{ $campaign->name }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 dark:text-gray-400">
                                            {{ $platforms[$campaign->platform] ?? $campaign->platform }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 dark:text-gray-400">
                                            ${{ number_format($campaign->budget, 2) }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 dark:text-gray-400">
                                            {{ $campaign->start_date->format('M d') }} - {{ $campaign->end_date->format('M d, Y') }}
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

    @push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('dailySpendingChart', (data) => ({
                chart: null,
                initChart() {
                    const ctx = this.$refs.canvas.getContext('2d');
                    const labels = data.map(item => item.date);
                    const values = data.map(item => item.spend);

                    this.chart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Daily Spend',
                                data: values,
                                borderColor: '#6366F1',
                                backgroundColor: '#6366F1',
                                tension: 0.4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function(value) {
                                            return '$' + value;
                                        }
                                    }
                                }
                            },
                            plugins: {
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            return '$' + context.parsed.y.toFixed(2);
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            }));

            Alpine.data('platformBreakdownChart', (data) => ({
                chart: null,
                initChart() {
                    const ctx = this.$refs.canvas.getContext('2d');
                    const labels = data.map(item => item.platform);
                    const values = data.map(item => item.total_spend);

                    this.chart = new Chart(ctx, {
                        type: 'doughnut',
                        data: {
                            labels: labels,
                            datasets: [{
                                data: values,
                                backgroundColor: [
                                    '#6366F1',
                                    '#F43F5E',
                                    '#10B981',
                                    '#F59E0B',
                                    '#8B5CF6',
                                    '#EC4899'
                                ]
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            const value = context.parsed;
                                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                            const percentage = ((value * 100) / total).toFixed(1);
                                            return `$${value.toFixed(2)} (${percentage}%)`;
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            }));
        });
    </script>
    @endpush
</div>
