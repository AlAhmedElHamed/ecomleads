<div
    x-data="{
        refreshInterval: @entangle('refreshInterval'),
        timer: null,
        startTimer() {
            this.timer = setInterval(() => {
                $wire.refreshData()
            }, this.refreshInterval * 1000)
        },
        stopTimer() {
            clearInterval(this.timer)
        }
    }"
    x-init="startTimer"
    @refreshIntervalUpdated.window="stopTimer; refreshInterval = $event.detail; startTimer"
    class="space-y-6"
>
    <!-- Header -->
    <div class="sm:flex sm:items-center sm:justify-between">
        <div>
            <h1 class="text-base font-semibold leading-6 text-gray-900">Campaign Monitor</h1>
            <p class="mt-2 text-sm text-gray-700">Real-time monitoring and insights for {{ $campaign->name }}</p>
        </div>
        <div class="mt-4 sm:ml-4 sm:mt-0">
            <div class="flex space-x-3">
                <select wire:model.live="refreshInterval" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                    <option value="10">Refresh: 10s</option>
                    <option value="30">Refresh: 30s</option>
                    <option value="60">Refresh: 1m</option>
                    <option value="300">Refresh: 5m</option>
                </select>
                <button wire:click="toggleAlertsOnly" type="button" @class([
                    'rounded-md px-3 py-2 text-sm font-semibold shadow-sm',
                    'bg-red-600 text-white hover:bg-red-500' => $showAlertsOnly,
                    'bg-white text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50' => !$showAlertsOnly,
                ])>
                    {{ $showAlertsOnly ? 'Showing Alerts Only' : 'Show All Metrics' }}
                </button>
            </div>
        </div>
    </div>

    <!-- Performance Alerts -->
    @if(count($alerts) > 0)
        <div class="rounded-md bg-yellow-50 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-yellow-800">Performance Alerts</h3>
                    <div class="mt-2 text-sm text-yellow-700">
                        <ul role="list" class="list-disc space-y-1 pl-5">
                            @foreach($alerts as $alert)
                                <li>{{ $alert['message'] }} - {{ $alert['suggestion'] }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @unless($showAlertsOnly)
        <!-- Key Metrics -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <!-- Impressions -->
            <div class="relative overflow-hidden rounded-lg bg-white px-4 pb-12 pt-5 shadow sm:px-6 sm:pt-6">
                <dt>
                    <div class="absolute rounded-md bg-indigo-500 p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                        </svg>
                    </div>
                    <p class="ml-16 truncate text-sm font-medium text-gray-500">Impressions</p>
                </dt>
                <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($metrics['impressions']) }}</p>
                </dd>
            </div>

            <!-- CTR -->
            <div class="relative overflow-hidden rounded-lg bg-white px-4 pb-12 pt-5 shadow sm:px-6 sm:pt-6">
                <dt>
                    <div class="absolute rounded-md bg-indigo-500 p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.042 21.672L13.684 16.6m0 0l-2.51 2.225.569-9.47 5.227 7.917-3.286-.672zM12 2.25V4.5m5.834.166l-1.591 1.591M20.25 10.5H18M7.757 14.743l-1.59 1.59M6 10.5H3.75m4.007-4.243l-1.59-1.59" />
                        </svg>
                    </div>
                    <p class="ml-16 truncate text-sm font-medium text-gray-500">CTR</p>
                </dt>
                <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($metrics['ctr'], 2) }}%</p>
                </dd>
            </div>

            <!-- CVR -->
            <div class="relative overflow-hidden rounded-lg bg-white px-4 pb-12 pt-5 shadow sm:px-6 sm:pt-6">
                <dt>
                    <div class="absolute rounded-md bg-indigo-500 p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
                        </svg>
                    </div>
                    <p class="ml-16 truncate text-sm font-medium text-gray-500">CVR</p>
                </dt>
                <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($metrics['cvr'], 2) }}%</p>
                </dd>
            </div>

            <!-- ROAS -->
            <div class="relative overflow-hidden rounded-lg bg-white px-4 pb-12 pt-5 shadow sm:px-6 sm:pt-6">
                <dt>
                    <div class="absolute rounded-md bg-indigo-500 p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <p class="ml-16 truncate text-sm font-medium text-gray-500">ROAS</p>
                </dt>
                <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($metrics['roas'], 2) }}x</p>
                </dd>
            </div>
        </div>

        <!-- Audience Insights -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Top Performing Segments -->
            <div class="rounded-lg bg-white shadow">
                <div class="p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Top Performing Segments</h3>
                    <div class="mt-2">
                        <div class="flex space-x-2">
                            @foreach(['cvr', 'value_per_user'] as $metric)
                                <button
                                    wire:click="updateSelectedMetric('{{ $metric }}')"
                                    @class([
                                        'rounded-md px-2 py-1 text-sm font-medium',
                                        'bg-indigo-600 text-white' => $selectedMetric === $metric,
                                        'text-gray-700 hover:bg-gray-50' => $selectedMetric !== $metric,
                                    ])
                                >
                                    {{ str($metric)->title() }}
                                </button>
                            @endforeach
                        </div>
                        <div class="mt-4 flow-root">
                            <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                                <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                                    <table class="min-w-full divide-y divide-gray-300">
                                        <thead>
                                            <tr>
                                                <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">Segment</th>
                                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Count</th>
                                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">{{ str($selectedMetric)->title() }}</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200">
                                            @foreach($topSegments as $segment)
                                                <tr>
                                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-900 sm:pl-0">
                                                        {{ $segment->country }} / {{ $segment->age_group }}
                                                    </td>
                                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                                        {{ number_format($segment->count) }}
                                                    </td>
                                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                                        {{ $selectedMetric === 'cvr' ? number_format($segment->cvr, 2) . '%' : '$' . number_format($segment->value_per_user, 2) }}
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
            </div>

            <!-- Optimization Suggestions -->
            <div class="rounded-lg bg-white shadow">
                <div class="p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Optimization Suggestions</h3>
                    <div class="mt-6 flow-root">
                        <ul role="list" class="-my-5 divide-y divide-gray-200">
                            @foreach($suggestions as $suggestion)
                                <li class="py-5">
                                    <div class="relative focus-within:ring-2 focus-within:ring-indigo-500">
                                        <h3 class="text-sm font-semibold text-gray-800">
                                            <span class="focus:outline-none">
                                                {{ ucfirst($suggestion['type']) }}
                                                <span class="absolute inset-0" aria-hidden="true"></span>
                                            </span>
                                        </h3>
                                        <p class="mt-1 line-clamp-2 text-sm text-gray-600">
                                            {{ $suggestion['reason'] }} - Expected improvement: {{ number_format($suggestion['expected_improvement'], 1) }}%
                                        </p>
                                        <p class="mt-1 text-sm text-gray-500">
                                            Segment: {{ implode(' / ', $suggestion['segment']) }}
                                        </p>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active A/B Tests -->
        @if(count($metrics['active_tests']) > 0)
            <div class="rounded-lg bg-white shadow">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Active A/B Tests</h3>
                    <div class="mt-6 flow-root">
                        <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                            <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                                <table class="min-w-full divide-y divide-gray-300">
                                    <thead>
                                        <tr>
                                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">Test Name</th>
                                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Type</th>
                                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Improvement</th>
                                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Confidence</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        @foreach($metrics['active_tests'] as $test)
                                            <tr>
                                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-0">
                                                    {{ $test['name'] }}
                                                </td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                                    {{ str($test['type'])->title() }}
                                                </td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm">
                                                    <span @class([
                                                        'inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset',
                                                        'bg-green-50 text-green-700 ring-green-600/20' => $test['improvement'] > 0,
                                                        'bg-red-50 text-red-700 ring-red-600/20' => $test['improvement'] < 0,
                                                        'bg-gray-50 text-gray-700 ring-gray-600/20' => $test['improvement'] == 0,
                                                    ])>
                                                        {{ ($test['improvement'] > 0 ? '+' : '') . number_format($test['improvement'], 1) }}%
                                                    </span>
                                                </td>
                                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                                    {{ number_format($test['confidence'], 1) }}%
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
        @endif
    @endunless
</div>
