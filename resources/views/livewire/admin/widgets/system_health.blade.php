<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
    <div class="p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white">{{ __('System Health') }}</h3>
            <span @class([
                'px-3 py-1 rounded-full text-sm font-medium',
                'bg-green-100 text-green-800' => $systemHealth['status'] === 'healthy',
                'bg-yellow-100 text-yellow-800' => $systemHealth['status'] === 'warning',
                'bg-red-100 text-red-800' => $systemHealth['status'] === 'critical'
            ])>
                {{ __(ucfirst($systemHealth['status'])) }}
            </span>
        </div>

        <div class="space-y-6">
            <!-- System Metrics -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- CPU Usage -->
                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('CPU Usage') }}</h4>
                        <span @class([
                            'text-sm font-medium',
                            'text-green-600' => $systemHealth['metrics']->cpu_usage < 70,
                            'text-yellow-600' => $systemHealth['metrics']->cpu_usage >= 70 && $systemHealth['metrics']->cpu_usage < 90,
                            'text-red-600' => $systemHealth['metrics']->cpu_usage >= 90
                        ])>
                            {{ $systemHealth['metrics']->cpu_usage }}%
                        </span>
                    </div>
                    <div class="mt-2 relative pt-1">
                        <div class="overflow-hidden h-2 text-xs flex rounded bg-gray-200 dark:bg-gray-600">
                            <div @class([
                                'shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center',
                                'bg-green-500' => $systemHealth['metrics']->cpu_usage < 70,
                                'bg-yellow-500' => $systemHealth['metrics']->cpu_usage >= 70 && $systemHealth['metrics']->cpu_usage < 90,
                                'bg-red-500' => $systemHealth['metrics']->cpu_usage >= 90
                            ]) style="width: {{ $systemHealth['metrics']->cpu_usage }}%"></div>
                        </div>
                    </div>
                </div>

                <!-- Memory Usage -->
                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Memory Usage') }}</h4>
                        <span @class([
                            'text-sm font-medium',
                            'text-green-600' => $systemHealth['metrics']->memory_usage < 70,
                            'text-yellow-600' => $systemHealth['metrics']->memory_usage >= 70 && $systemHealth['metrics']->memory_usage < 90,
                            'text-red-600' => $systemHealth['metrics']->memory_usage >= 90
                        ])>
                            {{ $systemHealth['metrics']->memory_usage }}%
                        </span>
                    </div>
                    <div class="mt-2 relative pt-1">
                        <div class="overflow-hidden h-2 text-xs flex rounded bg-gray-200 dark:bg-gray-600">
                            <div @class([
                                'shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center',
                                'bg-green-500' => $systemHealth['metrics']->memory_usage < 70,
                                'bg-yellow-500' => $systemHealth['metrics']->memory_usage >= 70 && $systemHealth['metrics']->memory_usage < 90,
                                'bg-red-500' => $systemHealth['metrics']->memory_usage >= 90
                            ]) style="width: {{ $systemHealth['metrics']->memory_usage }}%"></div>
                        </div>
                    </div>
                </div>

                <!-- Storage Usage -->
                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Storage Usage') }}</h4>
                        <span @class([
                            'text-sm font-medium',
                            'text-green-600' => $systemHealth['metrics']->storage_usage < 70,
                            'text-yellow-600' => $systemHealth['metrics']->storage_usage >= 70 && $systemHealth['metrics']->storage_usage < 90,
                            'text-red-600' => $systemHealth['metrics']->storage_usage >= 90
                        ])>
                            {{ $systemHealth['metrics']->storage_usage }}%
                        </span>
                    </div>
                    <div class="mt-2 relative pt-1">
                        <div class="overflow-hidden h-2 text-xs flex rounded bg-gray-200 dark:bg-gray-600">
                            <div @class([
                                'shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center',
                                'bg-green-500' => $systemHealth['metrics']->storage_usage < 70,
                                'bg-yellow-500' => $systemHealth['metrics']->storage_usage >= 70 && $systemHealth['metrics']->storage_usage < 90,
                                'bg-red-500' => $systemHealth['metrics']->storage_usage >= 90
                            ]) style="width: {{ $systemHealth['metrics']->storage_usage }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Service Status -->
            <div>
                <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-3">{{ __('Service Status') }}</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($systemHealth['services'] as $service => $status)
                        <div class="flex items-center justify-between bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $service }}</span>
                            <span @class([
                                'px-2 py-1 text-xs font-medium rounded-full',
                                'bg-green-100 text-green-800' => $status === 'operational',
                                'bg-yellow-100 text-yellow-800' => $status === 'degraded',
                                'bg-red-100 text-red-800' => $status === 'down'
                            ])>
                                {{ __(ucfirst($status)) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Recent Alerts -->
            @if(count($systemHealth['alerts']) > 0)
                <div>
                    <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-3">{{ __('Recent Alerts') }}</h4>
                    <div class="space-y-3">
                        @foreach($systemHealth['alerts'] as $alert)
                            <div @class([
                                'flex items-center p-4 rounded-lg',
                                'bg-yellow-50 text-yellow-800' => $alert['level'] === 'warning',
                                'bg-red-50 text-red-800' => $alert['level'] === 'critical'
                            ])>
                                <div class="flex-shrink-0">
                                    @if($alert['level'] === 'warning')
                                        <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                        </svg>
                                    @else
                                        <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                        </svg>
                                    @endif
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium">{{ $alert['message'] }}</h3>
                                    <div class="mt-1 text-sm opacity-80">
                                        {{ $alert['timestamp']->diffForHumans() }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
