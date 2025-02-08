<div class="min-h-screen bg-gray-100">
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">
                        {{ __('Activity Reports') }}
                    </h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">
                        {{ __('Generate detailed reports of your activities.') }}
                    </p>
                </div>

                <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
                    @if (session()->has('message'))
                        <div class="mb-4 rounded-md bg-green-50 p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <x-icon name="check-circle" class="h-5 w-5 text-green-400" />
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-green-800">
                                        {{ session('message') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if (session()->has('error'))
                        <div class="mb-4 rounded-md bg-red-50 p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <x-icon name="x-circle" class="h-5 w-5 text-red-400" />
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-red-800">
                                        {{ session('error') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form wire:submit.prevent="generateReport">
                        <div class="space-y-6">
                            <!-- Report Type -->
                            <div>
                                <label for="reportType" class="block text-sm font-medium text-gray-700">{{ __('Report Type') }}</label>
                                <select wire:model="reportType" id="reportType" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                    @foreach($this->reportTypes as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Date Range -->
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="startDate" class="block text-sm font-medium text-gray-700">{{ __('Start Date') }}</label>
                                    <input type="date" wire:model="startDate" id="startDate" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    @error('startDate') <span class="mt-1 text-sm text-red-600">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label for="endDate" class="block text-sm font-medium text-gray-700">{{ __('End Date') }}</label>
                                    <input type="date" wire:model="endDate" id="endDate" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    @error('endDate') <span class="mt-1 text-sm text-red-600">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <!-- Group By -->
                            <div>
                                <label for="groupBy" class="block text-sm font-medium text-gray-700">{{ __('Group By') }}</label>
                                <select wire:model="groupBy" id="groupBy" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                    @foreach($this->groupByOptions as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Export Format -->
                            <div>
                                <label for="exportFormat" class="block text-sm font-medium text-gray-700">{{ __('Export Format') }}</label>
                                <select wire:model="exportFormat" id="exportFormat" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                    @foreach($this->exportFormats as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mt-6">
                            <button type="submit" class="w-full inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" wire:loading.attr="disabled">
                                <span wire:loading.remove>{{ __('Generate Report') }}</span>
                                <span wire:loading>
                                    <x-icon name="refresh" class="animate-spin h-5 w-5 mr-2" />
                                    {{ __('Generating...') }}
                                </span>
                            </button>
                        </div>
                    </form>

                    <!-- Preview -->
                    <div class="mt-8">
                        <h4 class="text-lg font-medium text-gray-900 mb-4">{{ __('Preview') }}</h4>
                        <div class="flex flex-col">
                            <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                                <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                                    <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
                                        <table class="min-w-full divide-y divide-gray-200">
                                            <thead class="bg-gray-50">
                                                <tr>
                                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        {{ __('Date') }}
                                                    </th>
                                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        {{ __('Total') }}
                                                    </th>
                                                    @if($reportType === 'leads' || $reportType === 'all')
                                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            {{ __('Converted') }}
                                                        </th>
                                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            {{ __('Pending') }}
                                                        </th>
                                                    @endif
                                                    @if($reportType === 'tasks' || $reportType === 'all')
                                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            {{ __('Completed') }}
                                                        </th>
                                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            {{ __('Pending') }}
                                                        </th>
                                                    @endif
                                                    @if($reportType === 'messages' || $reportType === 'all')
                                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                            {{ __('Channels') }}
                                                        </th>
                                                    @endif
                                                </tr>
                                            </thead>
                                            <tbody class="bg-white divide-y divide-gray-200">
                                                @forelse($this->reportData as $row)
                                                    <tr>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                            {{ $row->date }}
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                            {{ $row->total }}
                                                        </td>
                                                        @if($reportType === 'leads' || $reportType === 'all')
                                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                                {{ $row->converted ?? 0 }}
                                                            </td>
                                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                                {{ $row->pending ?? 0 }}
                                                            </td>
                                                        @endif
                                                        @if($reportType === 'tasks' || $reportType === 'all')
                                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                                {{ $row->completed ?? 0 }}
                                                            </td>
                                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                                {{ $row->pending ?? 0 }}
                                                            </td>
                                                        @endif
                                                        @if($reportType === 'messages' || $reportType === 'all')
                                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                                {{ $row->channels ?? 0 }}
                                                            </td>
                                                        @endif
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                                            {{ __('No data available for the selected period.') }}
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
