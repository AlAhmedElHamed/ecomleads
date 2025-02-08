<div>
    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        <x-form-section submit="save">
            <x-slot name="title">
                Create Schedule
            </x-slot>

            <x-slot name="description">
                Set up a new schedule for a campaign or ad set.
            </x-slot>

            <x-slot name="form">
                <!-- Schedulable Type -->
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="schedulableType" value="Item Type" />
                    <select id="schedulableType" wire:model="schedulableType" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">Select Type</option>
                        @foreach($this->schedulableTypes as $type => $label)
                            <option value="{{ $type }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error for="schedulableType" class="mt-2" />
                </div>

                <!-- Schedulable Item -->
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="schedulableId" value="Item" />
                    <select id="schedulableId" wire:model="schedulableId" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">Select Item</option>
                        @foreach($this->availableSchedulables as $item)
                            <option value="{{ $item['id'] }}">{{ $item['name'] }}</option>
                        @endforeach
                    </select>
                    <x-input-error for="schedulableId" class="mt-2" />
                </div>

                <!-- Schedule Type -->
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="type" value="Schedule Type" />
                    <select id="type" wire:model="type" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="recurring">Recurring</option>
                        <option value="one-time">One-time</option>
                    </select>
                    <x-input-error for="type" class="mt-2" />
                </div>

                <!-- Frequency (for recurring schedules) -->
                @if($type === 'recurring')
                    <div class="col-span-6 sm:col-span-4">
                        <x-label for="frequency" value="Frequency" />
                        <select id="frequency" wire:model="frequency" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="daily">Daily</option>
                            <option value="weekly">Weekly</option>
                            <option value="monthly">Monthly</option>
                        </select>
                        <x-input-error for="frequency" class="mt-2" />
                    </div>

                    <!-- Days of Week (for weekly frequency) -->
                    @if($frequency === 'weekly')
                        <div class="col-span-6 sm:col-span-4">
                            <x-label value="Days of Week" />
                            <div class="mt-2 space-y-2">
                                @foreach($this->daysOfWeekOptions as $value => $label)
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" wire:model="daysOfWeek" value="{{ $value }}" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                        <span class="ml-2 text-sm text-gray-600">{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <x-input-error for="daysOfWeek" class="mt-2" />
                        </div>
                    @endif
                @endif

                <!-- Time Range -->
                <div class="col-span-6 sm:col-span-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <x-label for="startTime" value="Start Time" />
                            <x-input id="startTime" type="time" class="mt-1 block w-full" wire:model="startTime" />
                            <x-input-error for="startTime" class="mt-2" />
                        </div>
                        <div>
                            <x-label for="endTime" value="End Time" />
                            <x-input id="endTime" type="time" class="mt-1 block w-full" wire:model="endTime" />
                            <x-input-error for="endTime" class="mt-2" />
                        </div>
                    </div>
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

                <!-- Timezone -->
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="timezone" value="Timezone" />
                    <select id="timezone" wire:model="timezone" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        @foreach($this->timezones as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error for="timezone" class="mt-2" />
                </div>

                <!-- Status -->
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="status" value="Status" />
                    <select id="status" wire:model="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="active">Active</option>
                        <option value="paused">Paused</option>
                    </select>
                    <x-input-error for="status" class="mt-2" />
                </div>
            </x-slot>

            <x-slot name="actions">
                <x-button>
                    Create Schedule
                </x-button>
            </x-slot>
        </x-form-section>
    </div>
</div>
