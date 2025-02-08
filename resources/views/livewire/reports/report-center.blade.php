<div class="min-h-screen bg-gray-100">
    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Report Type Selection -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-semibold text-gray-800">Reports</h2>
                        <div class="flex space-x-4">
                            <x-button wire:click="$toggle('showFilters')" class="bg-white">
                                <x-icon name="filter" class="w-5 h-5 mr-2" />
                                {{ $showFilters ? 'Hide Filters' : 'Show Filters' }}
                            </x-button>
                            <x-button wire:click="$toggle('showScheduleModal')" class="bg-white">
                                <x-icon name="clock" class="w-5 h-5 mr-2" />
                                Schedule
                            </x-button>
                            <x-button wire:click="$toggle('showSnapshotModal')" class="bg-white">
                                <x-icon name="camera" class="w-5 h-5 mr-2" />
                                Snapshot
                            </x-button>
                        </div>
                    </div>

                    <div class="grid grid-cols-4 gap-4 mb-6">
                        <div>
                            <x-label for="selectedType" value="Report Type" />
                            <x-select id="selectedType" wire:model.live="selectedType" class="w-full">
                                <option value="leads">Leads Reports</option>
                                <option value="activities">Activity Reports</option>
                                <option value="performance">Performance Reports</option>
                                <option value="financial">Financial Reports</option>
                            </x-select>
                        </div>
                        <div>
                            <x-label for="selectedCategory" value="Category" />
                            <x-select id="selectedCategory" wire:model.live="selectedCategory" class="w-full">
                                @if($selectedType === 'leads')
                                    <option value="conversion">Conversion Reports</option>
                                    <option value="source">Source Analysis</option>
                                @elseif($selectedType === 'activities')
                                    <option value="engagement">Engagement Reports</option>
                                    <option value="performance">Performance Reports</option>
                                @elseif($selectedType === 'performance')
                                    <option value="team_metrics">Team Metrics</option>
                                    <option value="efficiency_metrics">Efficiency Metrics</option>
                                @elseif($selectedType === 'financial')
                                    <option value="revenue">Revenue Reports</option>
                                    <option value="roi">ROI Analysis</option>
                                @endif
                            </x-select>
                        </div>
                        <div>
                            <x-label for="exportFormat" value="Export Format" />
                            <x-select id="exportFormat" wire:model="exportFormat" class="w-full">
                                <option value="csv">CSV</option>
                                <option value="xlsx">Excel</option>
                                <option value="pdf">PDF</option>
                                <option value="json">JSON</option>
                            </x-select>
                        </div>
                        <div class="flex items-end">
                            <x-button wire:click="generateReport" class="w-full justify-center">
                                Generate Report
                            </x-button>
                        </div>
                    </div>

                    @if($showFilters && $selectedTemplate)
                        <div class="border-t pt-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Filters</h3>
                            <div class="grid grid-cols-3 gap-4">
                                @foreach($selectedTemplate->filters as $filter)
                                    <div>
                                        <x-label :for="$filter['key']" :value="$filter['label']" />
                                        @if($filter['type'] === 'date')
                                            <x-input type="date" :id="$filter['key']" 
                                                    wire:model="filterValues.{{ $filter['key'] }}" 
                                                    class="w-full" />
                                        @elseif($filter['type'] === 'select')
                                            <x-select :id="$filter['key']" 
                                                     wire:model="filterValues.{{ $filter['key'] }}" 
                                                     class="w-full">
                                                <option value="">Select {{ $filter['label'] }}</option>
                                                @foreach($filter['options'] ?? [] as $option)
                                                    <option value="{{ $option['value'] }}">
                                                        {{ $option['label'] }}
                                                    </option>
                                                @endforeach
                                            </x-select>
                                        @else
                                            <x-input type="text" :id="$filter['key']" 
                                                    wire:model="filterValues.{{ $filter['key'] }}" 
                                                    class="w-full" />
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Favorites and Recent Exports -->
            <div class="grid grid-cols-2 gap-6">
                <!-- Favorites -->
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Favorite Reports</h3>
                        @if($favorites->isEmpty())
                            <p class="text-gray-500">No favorite reports yet.</p>
                        @else
                            <ul class="divide-y divide-gray-200">
                                @foreach($favorites as $favorite)
                                    <li class="py-4">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <h4 class="text-sm font-medium text-gray-900">
                                                    {{ $favorite->template->name }}
                                                </h4>
                                                <p class="text-sm text-gray-500">
                                                    {{ $favorite->template->description }}
                                                </p>
                                            </div>
                                            <x-button wire:click="generateReport({{ $favorite->template->id }}, {{ json_encode($favorite->filter_values) }})" 
                                                     class="bg-white">
                                                Generate
                                            </x-button>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>

                <!-- Recent Exports -->
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Recent Exports</h3>
                        @if($recentExports->isEmpty())
                            <p class="text-gray-500">No recent exports.</p>
                        @else
                            <ul class="divide-y divide-gray-200">
                                @foreach($recentExports as $export)
                                    <li class="py-4">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <h4 class="text-sm font-medium text-gray-900">
                                                    {{ $export->template->name }}
                                                </h4>
                                                <p class="text-sm text-gray-500">
                                                    {{ $export->created_at->diffForHumans() }} • 
                                                    {{ ucfirst($export->format) }}
                                                </p>
                                            </div>
                                            <div class="flex items-center space-x-4">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                    {{ $export->status === 'completed' ? 'bg-green-100 text-green-800' :
                                                       ($export->status === 'failed' ? 'bg-red-100 text-red-800' :
                                                        'bg-yellow-100 text-yellow-800') }}">
                                                    {{ ucfirst($export->status) }}
                                                </span>
                                                @if($export->isComplete())
                                                    <x-button tag="a" href="{{ $export->getDownloadUrl() }}" 
                                                             class="bg-white">
                                                        Download
                                                    </x-button>
                                                @endif
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Schedule Modal -->
    <x-modal wire:model="showScheduleModal">
        <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Schedule Report</h3>
            <div class="space-y-4">
                <div>
                    <x-label for="schedule-name" value="Name" />
                    <x-input id="schedule-name" type="text" wire:model="scheduleConfig.name" class="w-full" />
                </div>
                <div>
                    <x-label for="schedule-frequency" value="Frequency" />
                    <x-select id="schedule-frequency" wire:model="scheduleConfig.frequency" class="w-full">
                        <option value="hourly">Hourly</option>
                        <option value="daily">Daily</option>
                        <option value="weekly">Weekly</option>
                        <option value="monthly">Monthly</option>
                        <option value="custom">Custom</option>
                    </x-select>
                </div>
                <div>
                    <x-label for="schedule-format" value="Export Format" />
                    <x-select id="schedule-format" wire:model="scheduleConfig.delivery.format" class="w-full">
                        <option value="csv">CSV</option>
                        <option value="xlsx">Excel</option>
                        <option value="pdf">PDF</option>
                        <option value="json">JSON</option>
                    </x-select>
                </div>
                <div class="flex items-center space-x-4">
                    <label class="flex items-center">
                        <x-checkbox wire:model="scheduleConfig.delivery.email" />
                        <span class="ml-2">Email Report</span>
                    </label>
                    <label class="flex items-center">
                        <x-checkbox wire:model="scheduleConfig.delivery.storage" />
                        <span class="ml-2">Save to Storage</span>
                    </label>
                </div>
            </div>
            <div class="mt-6 flex justify-end space-x-4">
                <x-button wire:click="$toggle('showScheduleModal')" class="bg-white">
                    Cancel
                </x-button>
                <x-button wire:click="scheduleReport">
                    Schedule Report
                </x-button>
            </div>
        </div>
    </x-modal>

    <!-- Snapshot Modal -->
    <x-modal wire:model="showSnapshotModal">
        <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Create Snapshot</h3>
            <div>
                <x-label for="snapshot-name" value="Name" />
                <x-input id="snapshot-name" type="text" wire:model="snapshotConfig.name" class="w-full" />
            </div>
            <div class="mt-6 flex justify-end space-x-4">
                <x-button wire:click="$toggle('showSnapshotModal')" class="bg-white">
                    Cancel
                </x-button>
                <x-button wire:click="createSnapshot">
                    Create Snapshot
                </x-button>
            </div>
        </div>
    </x-modal>
</div>
