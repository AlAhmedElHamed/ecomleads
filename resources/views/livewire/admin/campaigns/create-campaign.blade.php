<div>
    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        <x-heading>
            Create Campaign
        </x-heading>

        <!-- Campaign creation form will go here -->
        <div class="mt-5 md:mt-0 md:col-span-2">
            <form wire:submit.prevent="save">
                <div class="shadow sm:rounded-md sm:overflow-hidden">
                    <div class="px-4 py-5 bg-white space-y-6 sm:p-6">
                        <!-- Form fields will go here -->
                    </div>
                    <div class="px-4 py-3 bg-gray-50 text-right sm:px-6">
                        <x-button type="submit">
                            Create Campaign
                        </x-button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
