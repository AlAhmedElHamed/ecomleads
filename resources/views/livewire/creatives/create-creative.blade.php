<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
    <x-form-section submit="save">
        <x-slot name="title">
            Create Creative
        </x-slot>

        <x-slot name="description">
            Create a new creative for your ad set. This will be used to display your ad across Facebook's platforms.
        </x-slot>

        <x-slot name="form">
            <!-- Name -->
            <div class="col-span-6 sm:col-span-4">
                <x-label for="name" value="Creative Name" />
                <x-input id="name" type="text" class="mt-1 block w-full" wire:model="name" />
                <x-input-error for="name" class="mt-2" />
            </div>

            <!-- Type -->
            <div class="col-span-6 sm:col-span-4">
                <x-label for="type" value="Type" />
                <select id="type" wire:model="type" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    <option value="image">Image</option>
                    <option value="video">Video</option>
                    <option value="carousel">Carousel</option>
                </select>
                <x-input-error for="type" class="mt-2" />
            </div>

            <!-- Headline -->
            <div class="col-span-6 sm:col-span-4">
                <x-label for="headline" value="Headline" />
                <x-input id="headline" type="text" class="mt-1 block w-full" wire:model="headline" />
                <x-input-error for="headline" class="mt-2" />
            </div>

            <!-- Description -->
            <div class="col-span-6 sm:col-span-4">
                <x-label for="description" value="Description" />
                <x-textarea id="description" class="mt-1 block w-full" wire:model="description" />
                <x-input-error for="description" class="mt-2" />
            </div>

            <!-- Call to Action -->
            <div class="col-span-6 sm:col-span-4">
                <x-label for="callToAction" value="Call to Action" />
                <select id="callToAction" wire:model="callToAction" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    <option value="LEARN_MORE">Learn More</option>
                    <option value="SHOP_NOW">Shop Now</option>
                    <option value="SIGN_UP">Sign Up</option>
                    <option value="DOWNLOAD">Download</option>
                    <option value="GET_OFFER">Get Offer</option>
                </select>
                <x-input-error for="callToAction" class="mt-2" />
            </div>

            <!-- Media Upload -->
            <div class="col-span-6 sm:col-span-4">
                <x-label for="mediaFile" value="Media" />
                <input type="file" id="mediaFile" wire:model="mediaFile" class="mt-1 block w-full" accept="image/*,video/*" />
                <x-input-error for="mediaFile" class="mt-2" />
            </div>

            <!-- Destination URL -->
            <div class="col-span-6 sm:col-span-4">
                <x-label for="destinationUrl" value="Destination URL" />
                <x-input id="destinationUrl" type="url" class="mt-1 block w-full" wire:model="destinationUrl" />
                <x-input-error for="destinationUrl" class="mt-2" />
            </div>

            <!-- Tracking URL -->
            <div class="col-span-6 sm:col-span-4">
                <x-label for="trackingUrl" value="Tracking URL (Optional)" />
                <x-input id="trackingUrl" type="url" class="mt-1 block w-full" wire:model="trackingUrl" />
                <x-input-error for="trackingUrl" class="mt-2" />
            </div>
        </x-slot>

        <x-slot name="actions">
            <x-button>
                Create Creative
            </x-button>
        </x-slot>
    </x-form-section>
</div>
