<div class="p-6 space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-semibold text-gray-900">System Health</h2>
        <div class="flex items-center space-x-4">
            <span class="text-sm text-gray-500">Last refreshed: {{ $lastRefreshed->diffForHumans() }}</span>
            <button wire:click="refresh" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Refresh
            </button>
        </div>
    </div>

    <!-- System Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- CPU Usage -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">CPU Usage</h3>
                <span class="text-2xl font-bold {{ $metrics['cpu_usage'] > 80 ? 'text-red-600' : 'text-green-600' }}">
                    {{ $metrics['cpu_usage'] }}%
                </span>
            </div>
            <div class="mt-4 w-full bg-gray-200 rounded-full h-2.5">
                <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $metrics['cpu_usage'] }}%"></div>
            </div>
        </div>

        <!-- Memory Usage -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">Memory Usage</h3>
                <span class="text-2xl font-bold {{ $metrics['memory_usage']['percentage'] > 80 ? 'text-red-600' : 'text-green-600' }}">
                    {{ $metrics['memory_usage']['percentage'] }}%
                </span>
            </div>
            <div class="mt-2 text-sm text-gray-600">
                {{ round($metrics['memory_usage']['used'] / 1024, 2) }}GB / {{ round($metrics['memory_usage']['total'] / 1024, 2) }}GB
            </div>
            <div class="mt-4 w-full bg-gray-200 rounded-full h-2.5">
                <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $metrics['memory_usage']['percentage'] }}%"></div>
            </div>
        </div>

        <!-- Disk Usage -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">Disk Usage</h3>
                <span class="text-2xl font-bold {{ $metrics['disk_usage']['percentage'] > 80 ? 'text-red-600' : 'text-green-600' }}">
                    {{ $metrics['disk_usage']['percentage'] }}%
                </span>
            </div>
            <div class="mt-2 text-sm text-gray-600">
                {{ $metrics['disk_usage']['used'] }}GB / {{ $metrics['disk_usage']['total'] }}GB
            </div>
            <div class="mt-4 w-full bg-gray-200 rounded-full h-2.5">
                <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $metrics['disk_usage']['percentage'] }}%"></div>
            </div>
        </div>

        <!-- Queue Size -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">Queue Size</h3>
                <span class="text-2xl font-bold {{ $metrics['queue_size'] > 50 ? 'text-yellow-600' : 'text-green-600' }}">
                    {{ $metrics['queue_size'] }}
                </span>
            </div>
            <div class="mt-4 w-full bg-gray-200 rounded-full h-2.5">
                <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ min(($metrics['queue_size'] / 100) * 100, 100) }}%"></div>
            </div>
        </div>
    </div>

    <!-- System Services -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">System Services</h3>
        </div>
        <div class="divide-y divide-gray-200">
            @foreach ($services as $service => $status)
                <div class="px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center">
                        <span class="h-2.5 w-2.5 rounded-full mr-2 {{ $status['status'] === 'operational' ? 'bg-green-600' : 'bg-red-600' }}"></span>
                        <span class="text-sm font-medium text-gray-900">{{ ucfirst($service) }}</span>
                    </div>
                    <div class="flex items-center space-x-4">
                        @if($status['status'] === 'operational')
                            <span class="text-sm text-gray-500">{{ $status['latency'] }}ms</span>
                        @else
                            <span class="text-sm text-red-600">{{ $status['message'] }}</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- System Alerts -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Critical Alerts -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 bg-red-50 border-b border-red-100">
                <h3 class="text-lg font-medium text-red-900">Critical Alerts</h3>
            </div>
            <div class="divide-y divide-gray-200">
                @forelse ($alerts['critical'] as $alert)
                    <div class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ $alert->description }}</div>
                        <div class="text-xs text-gray-500">{{ $alert->created_at->diffForHumans() }}</div>
                    </div>
                @empty
                    <div class="px-6 py-4 text-sm text-gray-500">No critical alerts</div>
                @endforelse
            </div>
        </div>

        <!-- Warning Alerts -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 bg-yellow-50 border-b border-yellow-100">
                <h3 class="text-lg font-medium text-yellow-900">Warning Alerts</h3>
            </div>
            <div class="divide-y divide-gray-200">
                @forelse ($alerts['warning'] as $alert)
                    <div class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ $alert->description }}</div>
                        <div class="text-xs text-gray-500">{{ $alert->created_at->diffForHumans() }}</div>
                    </div>
                @empty
                    <div class="px-6 py-4 text-sm text-gray-500">No warning alerts</div>
                @endforelse
            </div>
        </div>

        <!-- Info Alerts -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 bg-blue-50 border-b border-blue-100">
                <h3 class="text-lg font-medium text-blue-900">Info Alerts</h3>
            </div>
            <div class="divide-y divide-gray-200">
                @forelse ($alerts['info'] as $alert)
                    <div class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ $alert->description }}</div>
                        <div class="text-xs text-gray-500">{{ $alert->created_at->diffForHumans() }}</div>
                    </div>
                @empty
                    <div class="px-6 py-4 text-sm text-gray-500">No info alerts</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
