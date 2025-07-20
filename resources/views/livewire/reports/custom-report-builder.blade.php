<div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
     x-data="{ 
        activeTab: 'metrics',
        showPreview: false,
        processing: false
     }"
     @preview-ready.window="showPreview = true"
     @report-saved.window="showPreview = false">

    <!-- Mobile-optimized header -->
    <div class="mb-6 md:mb-8">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
            {{ $isEditing ? 'Edit Report' : 'Create Custom Report' }}
        </h2>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            Build custom reports to analyze your data
        </p>
    </div>

    <!-- Report Form -->
    <form wire:submit.prevent="save" class="space-y-6">
        <!-- Basic Info Section -->
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-4 sm:p-6">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Report Name
                    </label>
                    <input type="text"
                           id="name"
                           wire:model.defer="name"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white h-12">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Report Type
                    </label>
                    <select id="type"
                            wire:model="type"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white h-12">
                        <option value="leads">Leads Report</option>
                        <option value="campaigns">Campaigns Report</option>
                        <option value="conversions">Conversions Report</option>
                        <option value="revenue">Revenue Report</option>
                    </select>
                    @error('type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6">
                <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Description
                </label>
                <textarea id="description"
                          wire:model.defer="description"
                          rows="3"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Mobile-friendly Tabs -->
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg overflow-hidden">
            <div class="border-b border-gray-200 dark:border-gray-700">
                <nav class="-mb-px flex space-x-4 sm:space-x-8 overflow-x-auto p-4" aria-label="Tabs">
                    <button type="button"
                            @click="activeTab = 'metrics'"
                            :class="{ 'border-indigo-500 text-indigo-600': activeTab === 'metrics', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'metrics' }"
                            class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Metrics
                    </button>
                    <button type="button"
                            @click="activeTab = 'filters'"
                            :class="{ 'border-indigo-500 text-indigo-600': activeTab === 'filters', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'filters' }"
                            class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Filters
                    </button>
                    <button type="button"
                            @click="activeTab = 'schedule'"
                            :class="{ 'border-indigo-500 text-indigo-600': activeTab === 'schedule', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'schedule' }"
                            class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Schedule
                    </button>
                </nav>
            </div>

            <div class="p-4 sm:p-6">
                <!-- Metrics Tab -->
                <div x-show="activeTab === 'metrics'" x-cloak>
                    <div class="space-y-4">
                        @foreach($metrics as $index => $metric)
                            <div class="flex flex-col sm:flex-row sm:space-x-4 space-y-4 sm:space-y-0 items-start sm:items-center bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                <div class="w-full sm:w-1/4">
                                    <select wire:model="metrics.{{ $index }}.type"
                                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-600 dark:border-gray-500 dark:text-white h-12">
                                        @foreach($metricTypes as $type)
                                            <option value="{{ $type['value'] }}">{{ $type['label'] }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="w-full sm:w-1/4">
                                    <select wire:model="metrics.{{ $index }}.field"
                                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-600 dark:border-gray-500 dark:text-white h-12">
                                        <option value="">Select Field</option>
                                        @foreach($availableMetrics as $metric)
                                            <option value="{{ $metric['field'] }}">{{ $metric['label'] }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="w-full sm:w-1/4">
                                    <input type="text"
                                           wire:model="metrics.{{ $index }}.name"
                                           placeholder="Metric Name"
                                           class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-600 dark:border-gray-500 dark:text-white h-12">
                                </div>

                                <div class="w-full sm:w-auto flex justify-end">
                                    <button type="button"
                                            wire:click="removeMetric({{ $index }})"
                                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                        Remove
                                    </button>
                                </div>
                            </div>
                        @endforeach

                        <button type="button"
                                wire:click="addMetric"
                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Add Metric
                        </button>

                        @error('metrics')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Filters Tab -->
                <div x-show="activeTab === 'filters'" x-cloak>
                    <div class="space-y-4">
                        @foreach($filters as $index => $filter)
                            <div class="flex flex-col sm:flex-row sm:space-x-4 space-y-4 sm:space-y-0 items-start sm:items-center bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                <div class="w-full sm:w-1/4">
                                    <select wire:model="filters.{{ $index }}.field"
                                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-600 dark:border-gray-500 dark:text-white h-12">
                                        <option value="">Select Field</option>
                                        @foreach($availableMetrics as $metric)
                                            <option value="{{ $metric['field'] }}">{{ $metric['label'] }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="w-full sm:w-1/4">
                                    <select wire:model="filters.{{ $index }}.operator"
                                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-600 dark:border-gray-500 dark:text-white h-12">
                                        @foreach($filterOperators as $operator)
                                            <option value="{{ $operator['value'] }}">{{ $operator['label'] }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="w-full sm:w-1/4">
                                    <input type="text"
                                           wire:model="filters.{{ $index }}.value"
                                           placeholder="Filter Value"
                                           class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-600 dark:border-gray-500 dark:text-white h-12">
                                </div>

                                <div class="w-full sm:w-auto flex justify-end">
                                    <button type="button"
                                            wire:click="removeFilter({{ $index }})"
                                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                        Remove
                                    </button>
                                </div>
                            </div>
                        @endforeach

                        <button type="button"
                                wire:click="addFilter"
                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Add Filter
                        </button>
                    </div>
                </div>

                <!-- Schedule Tab -->
                <div x-show="activeTab === 'schedule'" x-cloak>
                    <div class="space-y-4">
                        <div>
                            <label for="schedule" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Schedule Report
                            </label>
                            <select id="schedule"
                                    wire:model.defer="schedule"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white h-12">
                                <option value="">No Schedule</option>
                                <option value="daily">Daily</option>
                                <option value="weekly">Weekly</option>
                                <option value="monthly">Monthly</option>
                            </select>
                        </div>

                        <div>
                            <label for="exportFormat" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Export Format
                            </label>
                            <select id="exportFormat"
                                    wire:model.defer="exportFormat"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white h-12">
                                <option value="csv">CSV</option>
                                <option value="xlsx">Excel</option>
                                <option value="pdf">PDF</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row sm:space-x-4 space-y-4 sm:space-y-0 justify-end">
            <button type="button"
                    wire:click="preview"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:hover:bg-gray-600 h-12">
                Preview Report
            </button>

            <button type="button"
                    wire:click="export"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:hover:bg-gray-600 h-12">
                Export
            </button>

            <button type="submit"
                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 h-12"
                    :disabled="processing">
                {{ $isEditing ? 'Update Report' : 'Create Report' }}
            </button>
        </div>
    </form>

    <!-- Preview Modal -->
    <div x-show="showPreview"
         class="fixed inset-0 z-10 overflow-y-auto"
         aria-labelledby="modal-title"
         role="dialog"
         aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                 aria-hidden="true"
                 @click="showPreview = false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full sm:p-6">
                <div>
                    <div class="mt-3 sm:mt-5">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white" id="modal-title">
                            Report Preview
                        </h3>
                        <div class="mt-2">
                            @if($previewData)
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                        <thead class="bg-gray-50 dark:bg-gray-700">
                                            <tr>
                                                @foreach($previewData['data'][0] ?? [] as $key => $value)
                                                    <th scope="col"
                                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                                        {{ $key }}
                                                    </th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                            @foreach($previewData['data'] as $row)
                                                <tr>
                                                    @foreach($row as $value)
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                                            {{ $value }}
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    No preview data available
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="mt-5 sm:mt-6">
                    <button type="button"
                            class="inline-flex justify-center w-full rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:text-sm"
                            @click="showPreview = false">
                        Close Preview
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
