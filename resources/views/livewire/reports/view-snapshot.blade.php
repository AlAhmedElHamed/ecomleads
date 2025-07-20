<div>
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <div class="flex items-center">
                <h1 class="text-xl font-semibold text-gray-900 dark:text-gray-100">
                    {{ $snapshot->name }}
                </h1>
                <span class="ml-3 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                    {{ $report->category }}
                </span>
            </div>
            <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                {{ $snapshot->description }}
            </p>
        </div>
        <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
            <button wire:click="downloadSnapshot" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Download JSON
            </button>
        </div>
    </div>

    <!-- Metadata -->
    <div class="mt-8 bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100">
                Snapshot Information
            </h3>
        </div>
        <div class="border-t border-gray-200 dark:border-gray-700 px-4 py-5 sm:px-6">
            <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                @foreach($metadata as $label => $value)
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">
                            {{ $label }}
                        </dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                            {{ $value }}
                        </dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </div>

    <!-- Data View Toggle -->
    <div class="mt-8">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                Snapshot Data
            </h3>
            <button wire:click="toggleRawData" class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                {{ $showRawData ? 'Show Formatted' : 'Show Raw' }}
            </button>
        </div>

        @if($showRawData)
            <div class="mt-4">
                <pre class="block p-4 bg-gray-800 text-gray-100 rounded-lg overflow-x-auto text-sm font-mono">{{ json_encode($data, JSON_PRETTY_PRINT) }}</pre>
            </div>
        @else
            <div class="mt-4">
                @if(isset($data['charts']))
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($data['charts'] as $chart)
                            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                                <div class="p-5">
                                    <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                                        {{ $chart['title'] }}
                                    </h4>
                                    <div class="aspect-w-16 aspect-h-9">
                                        <!-- Chart would be rendered here using your preferred charting library -->
                                        <div class="w-full h-full bg-gray-100 dark:bg-gray-700 rounded flex items-center justify-center text-sm text-gray-500 dark:text-gray-400">
                                            Chart Placeholder
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if(isset($data['tables']))
                    <div class="mt-6 space-y-6">
                        @foreach($data['tables'] as $table)
                            <div class="bg-white dark:bg-gray-800 shadow overflow-x-auto sm:rounded-lg">
                                <div class="px-4 py-5 sm:px-6">
                                    <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                        {{ $table['title'] }}
                                    </h4>
                                </div>
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                    <thead class="bg-gray-50 dark:bg-gray-700">
                                        <tr>
                                            @foreach($table['headers'] as $header)
                                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                                    {{ $header }}
                                                </th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                        @foreach($table['rows'] as $row)
                                            <tr>
                                                @foreach($row as $cell)
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                                        {{ $cell }}
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if(!isset($data['charts']) && !isset($data['tables']))
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">No formatted data available</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Switch to raw view to see the data in JSON format.
                        </p>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
