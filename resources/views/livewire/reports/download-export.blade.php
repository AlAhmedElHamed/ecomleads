<div>
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Download Report: {{ $report->name }}</h1>
            <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                Configure your export options below
            </p>
        </div>
    </div>

    <form wire:submit="downloadReport" class="mt-6 space-y-6">
        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2">
            <!-- Export Format -->
            <div>
                <label for="format" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Export Format
                </label>
                <select wire:model="format" id="format" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 py-2 pl-3 pr-10 text-base focus:border-primary focus:outline-none focus:ring-primary sm:text-sm">
                    @foreach($availableFormats as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Date Range -->
            <div>
                <label for="dateRange" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Date Range (Optional)
                </label>
                <input type="text" wire:model="dateRange" id="dateRange" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 shadow-sm focus:border-primary focus:ring-primary sm:text-sm" placeholder="Select date range">
            </div>

            <!-- Additional Filters -->
            @if($report->available_filters)
                @foreach($report->available_filters as $filter)
                    <div>
                        <label for="filter_{{ $filter['key'] }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ $filter['label'] }}
                        </label>
                        @switch($filter['type'])
                            @case('select')
                                <select wire:model="filters.{{ $filter['key'] }}" id="filter_{{ $filter['key'] }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 py-2 pl-3 pr-10 text-base focus:border-primary focus:outline-none focus:ring-primary sm:text-sm">
                                    <option value="">Select {{ $filter['label'] }}</option>
                                    @foreach($filter['options'] as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                @break
                            @case('text')
                                <input type="text" wire:model="filters.{{ $filter['key'] }}" id="filter_{{ $filter['key'] }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 shadow-sm focus:border-primary focus:ring-primary sm:text-sm" placeholder="{{ $filter['placeholder'] ?? '' }}">
                                @break
                            @case('number')
                                <input type="number" wire:model="filters.{{ $filter['key'] }}" id="filter_{{ $filter['key'] }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 shadow-sm focus:border-primary focus:ring-primary sm:text-sm" placeholder="{{ $filter['placeholder'] ?? '' }}">
                                @break
                            @default
                                <input type="text" wire:model="filters.{{ $filter['key'] }}" id="filter_{{ $filter['key'] }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 shadow-sm focus:border-primary focus:ring-primary sm:text-sm" placeholder="{{ $filter['placeholder'] ?? '' }}">
                        @endswitch
                    </div>
                @endforeach
            @endif
        </div>

        <div class="flex justify-end space-x-3">
            <x-secondary-button type="button" onclick="history.back()">
                Cancel
            </x-secondary-button>
            <x-button type="submit">
                Download Report
            </x-button>
        </div>
    </form>

    <div class="mt-6">
        <div class="rounded-md bg-blue-50 dark:bg-blue-900/20 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3 flex-1 md:flex md:justify-between">
                    <p class="text-sm text-blue-700 dark:text-blue-300">
                        Large reports may take a few moments to generate. Please wait for the download to start automatically.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
