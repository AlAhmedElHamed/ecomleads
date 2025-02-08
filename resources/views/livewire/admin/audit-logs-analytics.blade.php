<div>
    <!-- Header -->
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-base font-semibold leading-6 text-gray-900">{{ __('Audit Logs Analytics') }}</h1>
            <p class="mt-2 text-sm text-gray-700">{{ __('Analyze and monitor system activity through audit logs.') }}</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="mt-8 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
        <div class="sm:col-span-2">
            <label for="date-range" class="block text-sm font-medium leading-6 text-gray-900">{{ __('Date Range') }}</label>
            <select
                id="date-range"
                wire:model.live="dateRange"
                class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6"
            >
                <option value="today">{{ __('Today') }}</option>
                <option value="7days">{{ __('Last 7 Days') }}</option>
                <option value="30days">{{ __('Last 30 Days') }}</option>
                <option value="90days">{{ __('Last 90 Days') }}</option>
                <option value="thisMonth">{{ __('This Month') }}</option>
                <option value="lastMonth">{{ __('Last Month') }}</option>
            </select>
        </div>

        <div class="sm:col-span-2">
            <label for="group-by" class="block text-sm font-medium leading-6 text-gray-900">{{ __('Group By') }}</label>
            <select
                id="group-by"
                wire:model.live="groupBy"
                class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6"
            >
                <option value="hourly">{{ __('Hourly') }}</option>
                <option value="daily">{{ __('Daily') }}</option>
                <option value="weekly">{{ __('Weekly') }}</option>
                <option value="monthly">{{ __('Monthly') }}</option>
            </select>
        </div>

        <div class="sm:col-span-2">
            <label for="chart-type" class="block text-sm font-medium leading-6 text-gray-900">{{ __('Chart Type') }}</label>
            <select
                id="chart-type"
                wire:model.live="chartType"
                class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6"
            >
                <option value="activity">{{ __('Activity Over Time') }}</option>
                <option value="events">{{ __('Events Distribution') }}</option>
                <option value="users">{{ __('Top Users') }}</option>
            </select>
        </div>
    </div>

    <!-- Event & Tag Filters -->
    <div class="mt-4 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-2">
        <div>
            <label class="block text-sm font-medium leading-6 text-gray-900">{{ __('Filter by Events') }}</label>
            <div class="mt-2 space-y-2">
                @foreach($events as $event)
                    <label class="inline-flex items-center mr-4">
                        <input
                            type="checkbox"
                            wire:model.live="selectedEvents"
                            value="{{ $event }}"
                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                        >
                        <span class="ml-2 text-sm">{{ $event }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium leading-6 text-gray-900">{{ __('Filter by Tags') }}</label>
            <div class="mt-2 space-y-2">
                @foreach($tags as $tag)
                    <label class="inline-flex items-center mr-4">
                        <input
                            type="checkbox"
                            wire:model.live="selectedTags"
                            value="{{ $tag }}"
                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                        >
                        <span class="ml-2 text-sm">{{ $tag }}</span>
                    </label>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Activity Summary -->
    <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-4">
        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">{{ __('Total Activities') }}</dt>
            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($activitySummary['total']) }}</dd>
        </div>
        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">{{ __('Active Users') }}</dt>
            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($activitySummary['users']) }}</dd>
        </div>
        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">{{ __('Unique Events') }}</dt>
            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($activitySummary['events']) }}</dd>
        </div>
        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">{{ __('Models Affected') }}</dt>
            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($activitySummary['models']) }}</dd>
        </div>
    </div>

    <!-- Chart -->
    <div class="mt-8">
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="p-6">
                <canvas
                    x-data
                    x-init="
                        const ctx = $el.getContext('2d');
                        let chart = new Chart(ctx, {
                            type: @js($chartType === 'events' || $chartType === 'users' ? 'bar' : 'line'),
                            data: @js($chartData),
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        display: false
                                    }
                                },
                                scales: {
                                    y: {
                                        beginAtZero: true
                                    }
                                }
                            }
                        });

                        $wire.on('updateChart', (data) => {
                            chart.data = data;
                            chart.update();
                        });
                    "
                    class="h-96 w-full"
                ></canvas>
            </div>
        </div>
    </div>

    <!-- Logs Table -->
    <div class="mt-8">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h2 class="text-base font-semibold leading-6 text-gray-900">{{ __('Recent Activity') }}</h2>
            </div>
            <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                <div class="relative">
                    <input
                        type="search"
                        wire:model.live.debounce.300ms="search"
                        placeholder="{{ __('Search logs...') }}"
                        class="block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                    >
                </div>
            </div>
        </div>

        <div class="mt-8 flow-root">
            <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                    <table class="min-w-full divide-y divide-gray-300">
                        <thead>
                            <tr>
                                <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">
                                    {{ __('User') }}
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    {{ __('Event') }}
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    {{ __('Model') }}
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    {{ __('Changes') }}
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    {{ __('IP Address') }}
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    {{ __('Time') }}
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($logs as $log)
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-0">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 flex-shrink-0">
                                                <img class="h-10 w-10 rounded-full" src="{{ $log->user?->profile_photo_url }}" alt="">
                                            </div>
                                            <div class="ml-4">
                                                <div class="font-medium text-gray-900">{{ $log->user?->name ?? __('System') }}</div>
                                                <div class="text-gray-500">{{ $log->user?->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        <span class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10">
                                            {{ $log->event }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        {{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}
                                    </td>
                                    <td class="px-3 py-4 text-sm text-gray-500">
                                        <div class="max-w-xs overflow-hidden text-ellipsis">
                                            @foreach($log->changes as $field => $change)
                                                <div class="mb-1">
                                                    <span class="font-medium">{{ $field }}:</span>
                                                    <span class="text-red-600">{{ Str::limit(json_encode($change['old']), 20) }}</span>
                                                    →
                                                    <span class="text-green-600">{{ Str::limit(json_encode($change['new']), 20) }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        {{ $log->ip_address }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        {{ $log->created_at->diffForHumans() }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-3 py-4 text-sm text-gray-500 text-center">
                                        {{ __('No audit logs found.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-4">
                {{ $logs->links() }}
            </div>
        </div>
    </div>
</div>
