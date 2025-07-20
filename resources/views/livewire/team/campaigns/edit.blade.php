<div>
    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        <x-form-section submit="save">
            <x-slot name="title">
                Edit Campaign
            </x-slot>

            <x-slot name="description">
                Update your campaign details.
            </x-slot>

            <x-slot name="form">
                <!-- Campaign Name -->
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="name" value="Campaign Name" />
                    <x-input id="name" type="text" class="mt-1 block w-full" wire:model="name" />
                    <x-input-error for="name" class="mt-2" />
                </div>

                <!-- Description -->
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="description" value="Description" />
                    <x-textarea id="description" class="mt-1 block w-full" wire:model="description" />
                    <x-input-error for="description" class="mt-2" />
                </div>

                <!-- Budget -->
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="budget" value="Budget" />
                    <x-input id="budget" type="number" step="0.01" class="mt-1 block w-full" wire:model="budget" />
                    <x-input-error for="budget" class="mt-2" />
                </div>

                <!-- Start Date -->
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="startDate" value="Start Date" />
                    <x-input id="startDate" type="date" class="mt-1 block w-full" wire:model="startDate" />
                    <x-input-error for="startDate" class="mt-2" />
                </div>

                <!-- End Date -->
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="endDate" value="End Date" />
                    <x-input id="endDate" type="date" class="mt-1 block w-full" wire:model="endDate" />
                    <x-input-error for="endDate" class="mt-2" />
                </div>

                <!-- Status -->
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="status" value="Status" />
                    <select id="status" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-primary dark:focus:border-primary focus:ring-primary dark:focus:ring-primary rounded-md shadow-sm" wire:model="status">
                        <option value="draft">Draft</option>
                        <option value="active">Active</option>
                        <option value="paused">Paused</option>
                        <option value="completed">Completed</option>
                    </select>
                    <x-input-error for="status" class="mt-2" />
                </div>
            </x-slot>

            <x-slot name="actions">
                <x-button>
                    Save Changes
                </x-button>
            </x-slot>
        </x-form-section>
    </div>
</div>
