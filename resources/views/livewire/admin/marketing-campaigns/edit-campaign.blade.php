<div>
    <form wire:submit="save" class="space-y-6">
        <div>
            <x-label for="name" value="Campaign Name" />
            <x-input id="name" type="text" class="mt-1 block w-full" wire:model="name" />
            <x-input-error for="name" class="mt-2" />
        </div>

        <div>
            <x-label for="description" value="Description" />
            <x-textarea id="description" class="mt-1 block w-full" wire:model="description" rows="3" />
            <x-input-error for="description" class="mt-2" />
        </div>

        <div>
            <x-label for="status" value="Status" />
            <x-select id="status" class="mt-1 block w-full" wire:model="status">
                <option value="draft">Draft</option>
                <option value="active">Active</option>
                <option value="paused">Paused</option>
                <option value="completed">Completed</option>
            </x-select>
            <x-input-error for="status" class="mt-2" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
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

        <div>
            <x-label for="budget" value="Budget" />
            <x-input id="budget" type="number" step="0.01" class="mt-1 block w-full" wire:model="budget" />
            <x-input-error for="budget" class="mt-2" />
        </div>

        <div>
            <x-label for="targetAudience" value="Target Audience" />
            <x-textarea id="targetAudience" class="mt-1 block w-full" wire:model="targetAudience" rows="3" />
            <x-input-error for="targetAudience" class="mt-2" />
        </div>

        <div>
            <x-label for="successMetrics" value="Success Metrics" />
            <x-textarea id="successMetrics" class="mt-1 block w-full" wire:model="successMetrics" rows="3" />
            <x-input-error for="successMetrics" class="mt-2" />
        </div>

        <div>
            <x-label for="assets" value="Additional Assets" />
            <x-file-input id="assets" class="mt-1 block w-full" wire:model="assets" multiple />
            <x-input-error for="assets" class="mt-2" />
            <p class="mt-2 text-sm text-gray-500">Upload additional campaign files (max 10MB each)</p>
        </div>

        <div class="flex justify-end gap-x-4">
            <x-secondary-button type="button" onclick="window.history.back()">
                Cancel
            </x-secondary-button>
            <x-button type="submit">
                Update Campaign
            </x-button>
        </div>
    </form>
</div>
