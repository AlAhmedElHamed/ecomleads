<div class="bg-gray-50 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">System Health</h2>
                <p class="mt-1 text-sm text-gray-500">Monitor system performance and health metrics</p>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-500">Auto-refresh: {{ $refreshInterval }}s</span>
                <button wire:click="updateMetrics" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                    <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Refresh
                </button>
            </div>
        </div>

        <!-- Status Cards -->
        <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($metrics as $key => $metric)
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            @switch($metric['icon'])
                                @case('database')
                                    <svg class="h-6 w-6 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
                                    </svg>
                                    @break
                                @case('lightning-bolt')
                                    <svg class="h-6 w-6 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    @break
                                @case('cloud')
                                    <svg class="h-6 w-6 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                                    </svg>
                                    @break
                                @case('folder')
                                    <svg class="h-6 w-6 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                    </svg>
                                    @break
                                @default
                                    <svg class="h-6 w-6 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7" />
                                    </svg>
                            @endswitch
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">{{ ucfirst($key) }}</dt>
                                <dd class="flex items-baseline">
                                    <div class="text-2xl font-semibold 
                                        @if($metric['status'] === 'healthy') text-green-600 
                                        @elseif($metric['status'] === 'warning') text-yellow-600 
                                        @else text-red-600 
                                        @endif">
                                        {{ ucfirst($metric['status']) }}
                                    </div>
                                    @if(isset($metric['details']))
                                    <span class="ml-2 text-sm text-gray-500">
                                        {{ $metric['details']['used'] ?? '' }} / {{ $metric['details']['total'] ?? '' }}
                                    </span>
                                    @endif
                                </dd>
                            </dl>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="text-sm text-gray-500">{{ $metric['message'] }}</div>
                        @if(isset($metric['details']))
                        <div class="mt-2">
                            <div class="relative pt-1">
                                <div class="overflow-hidden h-2 text-xs flex rounded bg-gray-200">
                                    @php
                                        $percentage = 0;
                                        if (isset($metric['details']['used'], $metric['details']['total'])) {
                                            $used = is_numeric($metric['details']['used']) ? $metric['details']['used'] : 0;
                                            $total = is_numeric($metric['details']['total']) ? $metric['details']['total'] : 1;
                                            $percentage = $total > 0 ? ($used / $total) * 100 : 0;
                                        }
                                    @endphp
                                    <div 
                                        style="width: {{ number_format($percentage, 1) }}%"
                                        class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center
                                        @if($percentage > 90) bg-red-500
                                        @elseif($percentage > 70) bg-yellow-500
                                        @else bg-green-500
                                        @endif">
                                    </div>
                                </div>
                            </div>
                            <div class="mt-1 text-xs text-gray-500">
                                @if(isset($metric['details']['used'], $metric['details']['total']))
                                    {{ is_string($metric['details']['used']) ? $metric['details']['used'] : format_bytes($metric['details']['used']) }}
                                    /
                                    {{ is_string($metric['details']['total']) ? $metric['details']['total'] : format_bytes($metric['details']['total']) }}
                                @endif
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- System Alerts -->
        <div class="mt-8">
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Recent System Alerts</h3>
                </div>
                <div class="border-t border-gray-200">
                    <ul role="list" class="divide-y divide-gray-200">
                        @forelse($systemAlerts as $alert)
                        <li class="px-4 py-4">
                            <div class="flex items-center space-x-4">
                                <div class="flex-shrink-0">
                                    @if($alert['level'] === 'error')
                                        <x-heroicon-o-exclamation-circle class="h-6 w-6 text-red-500"/>
                                    @elseif($alert['level'] === 'warning')
                                        <x-heroicon-o-exclamation-triangle class="h-6 w-6 text-yellow-500"/>
                                    @else
                                        <x-heroicon-o-information-circle class="h-6 w-6 text-blue-500"/>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900">{{ $alert['message'] }}</p>
                                    <p class="text-sm text-gray-500">{{ $alert['timestamp']->diffForHumans() }}</p>
                                </div>
                            </div>
                        </li>
                        @empty
                        <li class="px-4 py-4 text-sm text-gray-500">No recent alerts</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('livewire:load', function () {
            let interval = setInterval(() => {
                @this.call('updateMetrics')
            }, {{ $refreshInterval * 1000 }});

            window.addEventListener('beforeunload', () => clearInterval(interval));
        });
    </script>
    @endpush
</div>
