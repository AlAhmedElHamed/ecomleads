<div>
    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        <x-form-section submit="save">
            <x-slot name="title">
                Create A/B Test
            </x-slot>

            <x-slot name="description">
                Set up a new A/B test to compare two variants.
            </x-slot>

            <x-slot name="form">
                <!-- Test Details -->
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="name" value="Test Name" />
                    <x-input id="name" type="text" class="mt-1 block w-full" wire:model="name" />
                    <x-input-error for="name" class="mt-2" />
                </div>

                <div class="col-span-6 sm:col-span-4">
                    <x-label for="description" value="Description" />
                    <x-textarea id="description" class="mt-1 block w-full" wire:model="description" />
                    <x-input-error for="description" class="mt-2" />
                </div>

                <!-- Success Metric -->
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="successMetric" value="Success Metric" />
                    <select id="successMetric" wire:model="successMetric" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        @foreach($this->metrics as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error for="successMetric" class="mt-2" />
                </div>

                <!-- Secondary Metrics -->
                <div class="col-span-6 sm:col-span-4">
                    <x-label value="Secondary Metrics" />
                    <div class="mt-2 space-y-2">
                        @foreach($this->metrics as $value => $label)
                            @if($value !== $successMetric)
                                <label class="inline-flex items-center">
                                    <input type="checkbox" wire:model="secondaryMetrics" value="{{ $value }}" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <span class="ml-2 text-sm text-gray-600">{{ $label }}</span>
                                </label>
                            @endif
                        @endforeach
                    </div>
                    <x-input-error for="secondaryMetrics" class="mt-2" />
                </div>

                <!-- Statistical Settings -->
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="confidenceLevel" value="Confidence Level" />
                    <select id="confidenceLevel" wire:model="confidenceLevel" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="0.90">90%</option>
                        <option value="0.95">95%</option>
                        <option value="0.99">99%</option>
                    </select>
                    <x-input-error for="confidenceLevel" class="mt-2" />
                </div>

                <div class="col-span-6 sm:col-span-4">
                    <x-label for="minSampleSize" value="Minimum Sample Size" />
                    <x-input id="minSampleSize" type="number" class="mt-1 block w-full" wire:model="minSampleSize" min="100" />
                    <x-input-error for="minSampleSize" class="mt-2" />
                </div>

                <!-- Date Range -->
                <div class="col-span-6 sm:col-span-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <x-label for="startDate" value="Start Date" />
                            <x-input id="startDate" type="date" class="mt-1 block w-full" wire:model="startDate" />
                            <x-input-error for="startDate" class="mt-2" />
                        </div>
                        <div>
                            <x-label for="endDate" value="End Date" />
                            <x-input id="endDate" type="date" class="mt-1 block w-full" wire:model="endDate" />
                            <x-input-error for="endDate" class="mt-2" />
                        </div>
                    </div>
                </div>

                <!-- Control Variant -->
                <div class="col-span-6">
                    <h3 class="text-lg font-medium text-gray-900">Control Variant</h3>
                </div>

                <div class="col-span-6 sm:col-span-4">
                    <x-label for="controlType" value="Control Type" />
                    <select id="controlType" wire:model="controlType" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">Select Type</option>
                        @foreach($this->testableTypes as $type => $label)
                            <option value="{{ $type }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error for="controlType" class="mt-2" />
                </div>

                <div class="col-span-6 sm:col-span-4">
                    <x-label for="controlId" value="Control Item" />
                    <select id="controlId" wire:model="controlId" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">Select Item</option>
                        @foreach($this->availableControls as $item)
                            <option value="{{ $item['id'] }}">{{ $item['name'] }}</option>
                        @endforeach
                    </select>
                    <x-input-error for="controlId" class="mt-2" />
                </div>

                <!-- Test Variant -->
                <div class="col-span-6">
                    <h3 class="text-lg font-medium text-gray-900">Test Variant</h3>
                </div>

                <div class="col-span-6 sm:col-span-4">
                    <x-label for="testType" value="Test Type" />
                    <select id="testType" wire:model="testType" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">Select Type</option>
                        @foreach($this->testableTypes as $type => $label)
                            <option value="{{ $type }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error for="testType" class="mt-2" />
                </div>

                <div class="col-span-6 sm:col-span-4">
                    <x-label for="testId" value="Test Item" />
                    <select id="testId" wire:model="testId" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">Select Item</option>
                        @foreach($this->availableTests as $item)
                            <option value="{{ $item['id'] }}">{{ $item['name'] }}</option>
                        @endforeach
                    </select>
                    <x-input-error for="testId" class="mt-2" />
                </div>
            </x-slot>

            <x-slot name="actions">
                <x-button>
                    Create A/B Test
                </x-button>
            </x-slot>
        </x-form-section>
    </div>
</div>
