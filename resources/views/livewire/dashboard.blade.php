<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <!-- Total Leads -->
            <div wire:loading.class="opacity-50" class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @error('totalLeads') 
                        <div class="text-red-500 text-sm">{{ $message }}</div>
                    @else
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-indigo-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">
                                        {{ __('Total Leads') }}
                                    </dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-gray-900">
                                            {{ number_format($totalLeads) }}
                                        </div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    @enderror
                </div>
            </div>

            <!-- Active Campaigns -->
            <div wire:loading.class="opacity-50" class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @error('activeCampaigns') 
                        <div class="text-red-500 text-sm">{{ $message }}</div>
                    @else
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">
                                        {{ __('Active Campaigns') }}
                                    </dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-gray-900">
                                            {{ number_format($activeCampaigns) }}
                                        </div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    @enderror
                </div>
            </div>

            <!-- Lead Forms -->
            <div wire:loading.class="opacity-50" class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @error('leadForms') 
                        <div class="text-red-500 text-sm">{{ $message }}</div>
                    @else
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">
                                        {{ __('Lead Forms') }}
                                    </dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-gray-900">
                                            {{ number_format($leadForms) }}
                                        </div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    @enderror
                </div>
            </div>

            <!-- Leads by Status -->
            <div wire:loading.class="opacity-50" class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @error('leadsByStatus') 
                        <div class="text-red-500 text-sm">{{ $message }}</div>
                    @else
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-purple-500 rounded-md p-3">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">
                                        {{ __('Lead Conversion Rate') }}
                                    </dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-gray-900">
                                            @if(isset($leadsByStatus['converted']) && array_sum($leadsByStatus) > 0)
                                                {{ number_format(($leadsByStatus['converted'] / array_sum($leadsByStatus)) * 100, 1) }}%
                                            @else
                                                0%
                                            @endif
                                        </div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <!-- Recent Leads -->
            <div wire:loading.class="opacity-50" class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @error('recentLeads') 
                        <div class="text-red-500 text-sm">{{ $message }}</div>
                    @else
                        <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Recent Leads') }}</h3>
                        <div class="flow-root">
                            <ul role="list" class="-mb-8">
                                @forelse($recentLeads as $lead)
                                    <li>
                                        <div class="relative pb-8">
                                            @if(!$loop->last)
                                                <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                            @endif
                                            <div class="relative flex space-x-3">
                                                <div>
                                                    <span class="h-8 w-8 rounded-full bg-gray-400 flex items-center justify-center ring-8 ring-white">
                                                        <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                                    <div>
                                                        <p class="text-sm text-gray-500">
                                                            {{ $lead->first_name }} {{ $lead->last_name }}
                                                            <span class="font-medium text-gray-900">{{ $lead->email }}</span>
                                                        </p>
                                                    </div>
                                                    <div class="text-right text-sm whitespace-nowrap text-gray-500">
                                                        <time datetime="{{ $lead->created_at->format('Y-m-d') }}">
                                                            {{ $lead->created_at->diffForHumans() }}
                                                        </time>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                @empty
                                    <li class="text-gray-500 text-sm">{{ __('No recent leads') }}</li>
                                @endforelse
                            </ul>
                        </div>
                    @enderror
                </div>
            </div>

            <!-- Leads Trend -->
            <div wire:loading.class="opacity-50" class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @error('leadsTrend') 
                        <div class="text-red-500 text-sm">{{ $message }}</div>
                    @else
                        <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Leads Trend (Last 7 Days)') }}</h3>
                        <div class="relative" style="height: 300px;">
                            <canvas id="leadsChart"></canvas>
                        </div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        @vite(['resources/js/chart.js'])
        <script>
            document.addEventListener('livewire:initialized', () => {
                const ctx = document.getElementById('leadsChart').getContext('2d');
                const data = @json($leadsTrend);
                
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: Object.keys(data),
                        datasets: [{
                            label: '{{ __("Leads") }}',
                            data: Object.values(data),
                            borderColor: 'rgb(79, 70, 229)',
                            tension: 0.1
                        }]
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
                });
            });
        </script>
    @endpush
</div>
