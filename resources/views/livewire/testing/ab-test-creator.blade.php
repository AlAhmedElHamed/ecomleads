<div class="min-h-screen bg-gray-100">
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">
                        {{ $isEditing ? __('Edit A/B Test') : __('Create A/B Test') }}
                    </h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">
                        {{ __('Configure your A/B test parameters and variants.') }}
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

                    <form wire:submit.prevent="save">
                        <div class="space-y-6">
                            <!-- Basic Information -->
                            <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2">
                                <div class="sm:col-span-2">
                                    <label for="name" class="block text-sm font-medium text-gray-700">{{ __('Test Name') }}</label>
                                    <div class="mt-1">
                                        <input type="text" wire:model="name" id="name" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                    </div>
                                    @error('name') <span class="mt-1 text-sm text-red-600">{{ $message }}</span> @enderror
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="description" class="block text-sm font-medium text-gray-700">{{ __('Description') }}</label>
                                    <div class="mt-1">
                                        <textarea wire:model="description" id="description" rows="3" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md"></textarea>
                                    </div>
                                    @error('description') <span class="mt-1 text-sm text-red-600">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label for="startDate" class="block text-sm font-medium text-gray-700">{{ __('Start Date') }}</label>
                                    <div class="mt-1">
                                        <input type="date" wire:model="startDate" id="startDate" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                    </div>
                                    @error('startDate') <span class="mt-1 text-sm text-red-600">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label for="endDate" class="block text-sm font-medium text-gray-700">{{ __('End Date') }}</label>
                                    <div class="mt-1">
                                        <input type="date" wire:model="endDate" id="endDate" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                    </div>
                                    @error('endDate') <span class="mt-1 text-sm text-red-600">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <!-- Test Configuration -->
                            <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2">
                                <div>
                                    <label for="testType" class="block text-sm font-medium text-gray-700">{{ __('Test Type') }}</label>
                                    <select wire:model="testType" id="testType" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                        @foreach($this->testTypes as $value => $label)
                                            <option value="{{ $value }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('testType') <span class="mt-1 text-sm text-red-600">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label for="targetAudience" class="block text-sm font-medium text-gray-700">{{ __('Target Audience') }}</label>
                                    <select wire:model="targetAudience" id="targetAudience" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                        @foreach($this->targetAudiences as $value => $label)
                                            <option value="{{ $value }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('targetAudience') <span class="mt-1 text-sm text-red-600">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label for="conversionMetric" class="block text-sm font-medium text-gray-700">{{ __('Conversion Metric') }}</label>
                                    <select wire:model="conversionMetric" id="conversionMetric" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                        @foreach($this->conversionMetrics as $value => $label)
                                            <option value="{{ $value }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('conversionMetric') <span class="mt-1 text-sm text-red-600">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label for="status" class="block text-sm font-medium text-gray-700">{{ __('Status') }}</label>
                                    <select wire:model="status" id="status" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                        @foreach($this->statuses as $value => $label)
                                            <option value="{{ $value }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('status') <span class="mt-1 text-sm text-red-600">{{ $message }}</span> @enderror
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="trafficAllocation" class="block text-sm font-medium text-gray-700">{{ __('Traffic Allocation (%)') }}</label>
                                    <div class="mt-1">
                                        <input type="number" wire:model="trafficAllocation" wire:change="updateTrafficAllocation" id="trafficAllocation" min="1" max="100" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                    </div>
                                    @error('trafficAllocation') <span class="mt-1 text-sm text-red-600">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <!-- Variants -->
                            <div>
                                <div class="flex items-center justify-between">
                                    <h4 class="text-lg font-medium text-gray-900">{{ __('Test Variants') }}</h4>
                                    <button type="button" wire:click="addVariant" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        {{ __('Add Variant') }}
                                    </button>
                                </div>

                                <div class="mt-4 space-y-4">
                                    @foreach($variants as $index => $variant)
                                        <div class="border rounded-lg p-4 bg-gray-50">
                                            <div class="flex items-center justify-between mb-4">
                                                <h5 class="text-sm font-medium text-gray-900">{{ $variant['is_control'] ? __('Control Group') : __('Variant') . ' ' . chr(64 + $index) }}</h5>
                                                @if(!$variant['is_control'])
                                                    <button type="button" wire:click="removeVariant({{ $index }})" class="text-red-600 hover:text-red-900">
                                                        <x-icon name="trash" class="h-5 w-5" />
                                                    </button>
                                                @endif
                                            </div>

                                            <div class="grid grid-cols-1 gap-y-4">
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700">{{ __('Name') }}</label>
                                                    <input type="text" wire:model="variants.{{ $index }}.name" class="mt-1 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                                    @error("variants.{$index}.name") <span class="mt-1 text-sm text-red-600">{{ $message }}</span> @enderror
                                                </div>

                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700">{{ __('Description') }}</label>
                                                    <textarea wire:model="variants.{{ $index }}.description" rows="2" class="mt-1 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md"></textarea>
                                                    @error("variants.{$index}.description") <span class="mt-1 text-sm text-red-600">{{ $message }}</span> @enderror
                                                </div>

                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700">{{ __('Traffic Percentage') }}</label>
                                                    <div class="mt-1 relative rounded-md shadow-sm">
                                                        <input type="number" wire:model="variants.{{ $index }}.traffic_percentage" min="0" max="100" class="focus:ring-indigo-500 focus:border-indigo-500 block w-full pr-12 sm:text-sm border-gray-300 rounded-md">
                                                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                                            <span class="text-gray-500 sm:text-sm">%</span>
                                                        </div>
                                                    </div>
                                                    @error("variants.{$index}.traffic_percentage") <span class="mt-1 text-sm text-red-600">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end space-x-3">
                            <a href="{{ route('testing.dashboard') }}" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                {{ __('Cancel') }}
                            </a>
                            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                {{ $isEditing ? __('Update Test') : __('Create Test') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
