<div class="space-y-6">
    <!-- Widget Name -->
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
            Widget Name
        </label>
        <input type="text"
               id="name"
               wire:model.defer="name"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
        @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Widget Type -->
    <div>
        <label for="type" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
            Widget Type
        </label>
        <select id="type"
                wire:model="type"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            @foreach($widgetTypes as $widgetType)
                <option value="{{ $widgetType['value'] }}">{{ $widgetType['label'] }}</option>
            @endforeach
        </select>
        @error('type')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Data Source -->
    <div>
        <label for="dataSource" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
            Data Source
        </label>
        <select id="dataSource"
                wire:model.defer="dataSource"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            <option value="">Select Data Source</option>
            @foreach($dataSources as $value => $label)
                <option value="{{ $value }}">{{ $label }}</option>
            @endforeach
        </select>
        @error('dataSource')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Widget Size -->
    <div>
        <label for="size" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
            Widget Size
        </label>
        <select id="size"
                wire:model.defer="size"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            @foreach($widgetSizes as $widgetSize)
                <option value="{{ $widgetSize['value'] }}">{{ $widgetSize['label'] }}</option>
            @endforeach
        </select>
        @error('size')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Refresh Interval -->
    <div>
        <label for="refreshInterval" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
            Refresh Interval (seconds)
        </label>
        <input type="number"
               id="refreshInterval"
               wire:model.defer="refreshInterval"
               min="60"
               max="3600"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
        @error('refreshInterval')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Dynamic Settings based on Widget Type -->
    <div x-data="{ showSettings: false }" x-show="showSettings">
        @switch($type)
            @case('chart')
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Chart Type
                        </label>
                        <select wire:model="settings.chart_type"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="line">Line Chart</option>
                            <option value="bar">Bar Chart</option>
                            <option value="pie">Pie Chart</option>
                            <option value="doughnut">Doughnut Chart</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Time Range
                        </label>
                        <select wire:model="settings.time_range"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="today">Today</option>
                            <option value="this_week">This Week</option>
                            <option value="this_month">This Month</option>
                            <option value="this_year">This Year</option>
                        </select>
                    </div>
                </div>
                @break

            @case('metric')
                <div class="space-y-4">
                    <div class="flex items-center">
                        <input type="checkbox"
                               wire:model="settings.show_trend"
                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label class="ml-2 block text-sm text-gray-700 dark:text-gray-300">
                            Show Trend
                        </label>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Format
                        </label>
                        <select wire:model="settings.format"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="number">Number</option>
                            <option value="currency">Currency</option>
                            <option value="percentage">Percentage</option>
                        </select>
                    </div>
                </div>
                @break

            @case('list')
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Number of Items
                        </label>
                        <input type="number"
                               wire:model="settings.limit"
                               min="1"
                               max="10"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Sort By
                        </label>
                        <select wire:model="settings.order_by"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="created_at">Date Created</option>
                            <option value="updated_at">Date Updated</option>
                            <option value="name">Name</option>
                        </select>
                    </div>
                </div>
                @break

            @case('table')
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Rows Per Page
                        </label>
                        <input type="number"
                               wire:model="settings.per_page"
                               min="5"
                               max="20"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Sort By
                        </label>
                        <select wire:model="settings.order_by"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="created_at">Date Created</option>
                            <option value="updated_at">Date Updated</option>
                            <option value="name">Name</option>
                        </select>
                    </div>
                </div>
                @break

            @case('status')
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Status Field
                        </label>
                        <input type="text"
                               wire:model="settings.status_field"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                </div>
                @break
        @endswitch
    </div>
</div>
