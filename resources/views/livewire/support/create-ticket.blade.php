<div>
    <x-dialog-modal wire:model.live="showModal">
        <x-slot name="title">
            Create New Support Ticket
        </x-slot>

        <x-slot name="content">
            <div class="space-y-4">
                <div>
                    <x-label for="title" value="Title" />
                    <x-input wire:model="title" id="title" type="text" class="mt-1 block w-full" placeholder="Brief description of the issue" />
                    <x-input-error for="title" class="mt-2" />
                </div>

                <div>
                    <x-label for="description" value="Description" />
                    <x-textarea wire:model="description" id="description" class="mt-1 block w-full" rows="4" placeholder="Detailed description of your issue..." />
                    <x-input-error for="description" class="mt-2" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <x-label for="priority" value="Priority" />
                        <x-select wire:model="priority" id="priority" class="mt-1 block w-full">
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </x-select>
                        <x-input-error for="priority" class="mt-2" />
                    </div>

                    <div>
                        <x-label for="category" value="Category" />
                        <x-select wire:model="category" id="category" class="mt-1 block w-full">
                            <option value="">Select Category</option>
                            @foreach($categories as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </x-select>
                        <x-input-error for="category" class="mt-2" />
                    </div>
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <div class="flex justify-end space-x-3">
                <x-secondary-button wire:click="$set('showModal', false)">
                    Cancel
                </x-secondary-button>
                <x-button wire:click="createTicket">
                    Create Ticket
                </x-button>
            </div>
        </x-slot>
    </x-dialog-modal>
</div>
