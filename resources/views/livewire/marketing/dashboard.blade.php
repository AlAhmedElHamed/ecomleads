<div>
    <div class="md:flex md:items-center md:justify-between mb-8">
        <div class="min-w-0 flex-1">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">Marketing Dashboard</h2>
        </div>
        <div class="mt-4 flex md:ml-4 md:mt-0">
            <button wire:click="$refresh" class="ml-3 inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M15.312 11.424a5.5 5.5 0 01-9.201 2.466l-.312-.311h2.433a.75.75 0 000-1.5H3.989a.75.75 0 00-.75.75v4.242a.75.75 0 001.5 0v-2.43l.31.31a7 7 0 0011.712-3.138.75.75 0 00-1.449-.39zm1.23-3.723a.75.75 0 00.219-.53V2.929a.75.75 0 00-1.5 0V5.36l-.31-.31A7 7 0 003.239 8.188a.75.75 0 101.448.389A5.5 5.5 0 0113.89 6.11l.311.31h-2.432a.75.75 0 000 1.5h4.243a.75.75 0 00.53-.219z" clip-rule="evenodd" />
                </svg>
                Refresh
            </button>
        </div>
    </div>

    <div wire:loading.delay class="w-full h-96 flex items-center justify-center">
        <div class="animate-spin rounded-full h-16 w-16 border-t-2 border-b-2 border-indigo-600"></div>
    </div>

    <div wire:loading.remove>
        <div class="grid grid-cols-1 gap-x-6 gap-y-8 lg:grid-cols-2 xl:grid-cols-4">
            @foreach($metrics as $label => $value)
                <div class="bg-white overflow-hidden rounded-lg shadow">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                @switch($label)
                                    @case('total_leads')
                                        <div class="bg-blue-100 rounded-md p-3">
                                            <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                                            </svg>
                                        </div>
                                        @break
                                    @case('conversion_rate')
                                        <div class="bg-green-100 rounded-md p-3">
                                            <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
                                            </svg>
                                        </div>
                                        @break
                                    @case('active_campaigns')
                                        <div class="bg-purple-100 rounded-md p-3">
                                            <svg class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5" />
                                            </svg>
                                        </div>
                                        @break
                                    @case('total_spend')
                                        <div class="bg-yellow-100 rounded-md p-3">
                                            <svg class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        @break
                                @endswitch
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">
                                        {{ Str::title(str_replace('_', ' ', $label)) }}
                                    </dt>
                                    <dd class="flex items-baseline">
                                        <div class="text-2xl font-semibold text-gray-900">
                                            @if($label === 'conversion_rate')
                                                {{ number_format($value, 1) }}%
                                            @elseif($label === 'total_spend')
                                                ${{ number_format($value, 2) }}
                                            @else
                                                {{ number_format($value) }}
                                            @endif
                                        </div>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div x-data="{ chartDataLoaded: false }" x-init="$wire.loadChartData(); chartDataLoaded = true" class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-2">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Campaign Performance</h3>
                    <div class="mt-6">
                        <div x-show="!chartDataLoaded" class="h-64 flex items-center justify-center">
                            <div class="animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-indigo-600"></div>
                        </div>
                        <div x-show="chartDataLoaded" x-init="
                            setTimeout(() => {
                                const ctx = document.getElementById('campaignChart').getContext('2d');
                                new Chart(ctx, {
                                    type: 'bar',
                                    data: {
                                        labels: @json($campaignPerformance->pluck('name')),
                                        datasets: [{
                                            label: 'Leads',
                                            data: @json($campaignPerformance->pluck('leads')),
                                            backgroundColor: 'rgba(79, 70, 229, 0.2)',
                                            borderColor: 'rgb(79, 70, 229)',
                                            borderWidth: 1
                                        }]
                                    },
                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: false,
                                        plugins: {
                                            legend: {
                                                display: false
                                            }
                                        }
                                    }
                                });
                                $wire.emit('chartRendered', 'campaign');
                            }, 100);
                        ">
                            <canvas id="campaignChart" class="h-64"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Lead Sources</h3>
                    <div class="mt-6">
                        <div x-show="!chartDataLoaded" class="h-64 flex items-center justify-center">
                            <div class="animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-indigo-600"></div>
                        </div>
                        <div x-show="chartDataLoaded" x-init="
                            setTimeout(() => {
                                const ctx = document.getElementById('sourcesChart').getContext('2d');
                                new Chart(ctx, {
                                    type: 'doughnut',
                                    data: {
                                        labels: @json($leadSources->pluck('source')),
                                        datasets: [{
                                            data: @json($leadSources->pluck('count')),
                                            backgroundColor: [
                                                'rgba(79, 70, 229, 0.2)',
                                                'rgba(16, 185, 129, 0.2)',
                                                'rgba(245, 158, 11, 0.2)',
                                                'rgba(239, 68, 68, 0.2)',
                                                'rgba(167, 139, 250, 0.2)'
                                            ],
                                            borderColor: [
                                                'rgb(79, 70, 229)',
                                                'rgb(16, 185, 129)',
                                                'rgb(245, 158, 11)',
                                                'rgb(239, 68, 68)',
                                                'rgb(167, 139, 250)'
                                            ],
                                            borderWidth: 1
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
                                });
                                $wire.emit('chartRendered', 'sources');
                            }, 100);
                        ">
                            <canvas id="sourcesChart" class="h-64"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div x-data="{ creativesLoaded: false }" x-init="$wire.loadCreatives(); creativesLoaded = true" class="mt-8">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Recent Creatives</h3>
                    <div class="mt-6 flow-root">
                        <div x-show="!creativesLoaded" class="h-32 flex items-center justify-center">
                            <div class="animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-indigo-600"></div>
                        </div>
                        <div x-show="creativesLoaded" class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                            <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                                <table class="min-w-full divide-y divide-gray-300">
                                    <thead>
                                        <tr>
                                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">Name</th>
                                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Type</th>
                                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Created</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        @foreach($recentCreatives as $creative)
                                            <tr>
                                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-0">{{ $creative->name }}</td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $creative->type }}</td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ \Carbon\Carbon::parse($creative->created_at)->diffForHumans() }}</td>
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
