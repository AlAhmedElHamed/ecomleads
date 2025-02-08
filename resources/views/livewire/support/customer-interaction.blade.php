<div class="space-y-6">
    <!-- Metrics -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-4">
        <x-metric-card 
            title="{{ __('Pending') }}" 
            value="{{ $metrics['total_pending'] }}" 
            icon="clock" 
            class="bg-yellow-50"
        />
        <x-metric-card 
            title="{{ __('In Progress') }}" 
            value="{{ $metrics['total_in_progress'] }}" 
            icon="refresh"
            class="bg-blue-50"
        />
        <x-metric-card 
            title="{{ __('Completed Today') }}" 
            value="{{ $metrics['completed_today'] }}" 
            icon="check-circle"
            class="bg-green-50"
        />
        <x-metric-card 
            title="{{ __('Follow Ups') }}" 
            value="{{ $metrics['follow_ups'] }}" 
            icon="calendar"
            class="bg-purple-50"
        />
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 sm:p-6 lg:p-8">
        <div class="space-y-4">
            <div class="flex flex-col sm:flex-row gap-4">
                <x-input 
                    wire:model.live.debounce.300ms="filters.search" 
                    type="search" 
                    placeholder="{{ __('Search interactions...') }}"
                    class="sm:w-1/3"
                />

                <x-select wire:model.live="filters.type" class="sm:w-1/3">
                    <option value="">{{ __('All Types') }}</option>
                    <option value="call">{{ __('Call') }}</option>
                    <option value="email">{{ __('Email') }}</option>
                    <option value="chat">{{ __('Chat') }}</option>
                    <option value="meeting">{{ __('Meeting') }}</option>
                    <option value="other">{{ __('Other') }}</option>
                </x-select>

                <x-select wire:model.live="filters.status" class="sm:w-1/3">
                    <option value="">{{ __('All Statuses') }}</option>
                    <option value="pending">{{ __('Pending') }}</option>
                    <option value="in_progress">{{ __('In Progress') }}</option>
                    <option value="completed">{{ __('Completed') }}</option>
                    <option value="follow_up">{{ __('Follow Up') }}</option>
                </x-select>
            </div>

            <div class="flex flex-col sm:flex-row gap-4">
                <x-select wire:model.live="filters.assigned_to" class="sm:w-1/3">
                    <option value="">{{ __('All Agents') }}</option>
                    @foreach($supportTeam as $agent)
                        <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                    @endforeach
                </x-select>

                <div class="sm:w-2/3 flex justify-end">
                    <x-button wire:click="createInteraction">
                        {{ __('New Interaction') }}
                    </x-button>
                </div>
            </div>
        </div>
    </div>

    <!-- Interactions List -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="min-w-full align-middle">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('Customer') }}
                        </th>
                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('Type') }}
                        </th>
                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('Subject') }}
                        </th>
                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('Status') }}
                        </th>
                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('Assigned To') }}
                        </th>
                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('Scheduled') }}
                        </th>
                        <th class="px-6 py-3 bg-gray-50 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('Actions') }}
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($interactions as $interaction)
                        <tr wire:key="interaction-{{ $interaction->id }}" class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <img class="h-10 w-10 rounded-full" src="{{ $interaction->customer->profile_photo_url }}" alt="">
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $interaction->customer->name }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ $interaction->customer->email }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $this->getTypeColor($interaction->type) }}">
                                    {{ __(ucfirst($interaction->type)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">{{ $interaction->subject }}</div>
                                <div class="text-sm text-gray-500">{{ Str::limit($interaction->description, 50) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <x-dropdown>
                                    <x-slot name="trigger">
                                        <button type="button" class="inline-flex items-center px-2.5 py-1.5 border border-transparent text-xs font-medium rounded shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 {{ $this->getStatusColor($interaction->status) }}">
                                            {{ __(ucfirst(str_replace('_', ' ', $interaction->status))) }}
                                            <x-icon name="chevron-down" class="ml-2 h-4 w-4" />
                                        </button>
                                    </x-slot>
                                    <x-slot name="content">
                                        <x-dropdown-link wire:click="updateStatus({{ $interaction->id }}, 'pending')">
                                            {{ __('Pending') }}
                                        </x-dropdown-link>
                                        <x-dropdown-link wire:click="updateStatus({{ $interaction->id }}, 'in_progress')">
                                            {{ __('In Progress') }}
                                        </x-dropdown-link>
                                        <x-dropdown-link wire:click="updateStatus({{ $interaction->id }}, 'completed')">
                                            {{ __('Completed') }}
                                        </x-dropdown-link>
                                        <x-dropdown-link wire:click="updateStatus({{ $interaction->id }}, 'follow_up')">
                                            {{ __('Follow Up') }}
                                        </x-dropdown-link>
                                    </x-slot>
                                </x-dropdown>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <x-dropdown>
                                    <x-slot name="trigger">
                                        <button type="button" class="inline-flex items-center text-sm text-gray-500 hover:text-gray-700">
                                            @if($interaction->assignee)
                                                {{ $interaction->assignee->name }}
                                            @else
                                                {{ __('Unassigned') }}
                                            @endif
                                            <x-icon name="chevron-down" class="ml-2 h-4 w-4" />
                                        </button>
                                    </x-slot>
                                    <x-slot name="content">
                                        @foreach($supportTeam as $agent)
                                            <x-dropdown-link wire:click="assignInteraction({{ $interaction->id }}, {{ $agent->id }})">
                                                {{ $agent->name }}
                                            </x-dropdown-link>
                                        @endforeach
                                    </x-slot>
                                </x-dropdown>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $interaction->scheduled_at?->format('M d, Y H:i') ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <x-button wire:click="editInteraction({{ $interaction->id }})" size="sm" variant="secondary">
                                    {{ __('Edit') }}
                                </x-button>
                                <x-button wire:click="addNote({{ $interaction->id }})" size="sm">
                                    {{ __('Add Note') }}
                                </x-button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                {{ __('No interactions found.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-gray-200">
            {{ $interactions->links() }}
        </div>
    </div>

    <!-- Interaction Form Modal -->
    <x-modal name="interaction-form" :show="false" max-width="2xl">
        <form wire:submit="saveInteraction" class="p-6">
            <h2 class="text-lg font-medium text-gray-900">
                {{ $editingInteraction?->exists ? __('Edit Interaction') : __('Create Interaction') }}
            </h2>

            <div class="mt-6 space-y-6">
                <div>
                    <x-label for="customer" value="{{ __('Customer') }}" />
                    <x-select id="customer" wire:model="editingInteraction.customer_id" class="mt-1 block w-full">
                        <option value="">{{ __('Select Customer') }}</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                        @endforeach
                    </x-select>
                    <x-input-error for="editingInteraction.customer_id" class="mt-2" />
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <x-label for="type" value="{{ __('Type') }}" />
                        <x-select id="type" wire:model="editingInteraction.type" class="mt-1 block w-full">
                            <option value="call">{{ __('Call') }}</option>
                            <option value="email">{{ __('Email') }}</option>
                            <option value="chat">{{ __('Chat') }}</option>
                            <option value="meeting">{{ __('Meeting') }}</option>
                            <option value="other">{{ __('Other') }}</option>
                        </x-select>
                        <x-input-error for="editingInteraction.type" class="mt-2" />
                    </div>

                    <div>
                        <x-label for="status" value="{{ __('Status') }}" />
                        <x-select id="status" wire:model="editingInteraction.status" class="mt-1 block w-full">
                            <option value="pending">{{ __('Pending') }}</option>
                            <option value="in_progress">{{ __('In Progress') }}</option>
                            <option value="completed">{{ __('Completed') }}</option>
                            <option value="follow_up">{{ __('Follow Up') }}</option>
                        </x-select>
                        <x-input-error for="editingInteraction.status" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-label for="subject" value="{{ __('Subject') }}" />
                    <x-input id="subject" wire:model="editingInteraction.subject" class="mt-1 block w-full" type="text" />
                    <x-input-error for="editingInteraction.subject" class="mt-2" />
                </div>

                <div>
                    <x-label for="description" value="{{ __('Description') }}" />
                    <x-textarea id="description" wire:model="editingInteraction.description" class="mt-1 block w-full" rows="4" />
                    <x-input-error for="editingInteraction.description" class="mt-2" />
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <x-label for="assigned_to" value="{{ __('Assign To') }}" />
                        <x-select id="assigned_to" wire:model="editingInteraction.assigned_to" class="mt-1 block w-full">
                            <option value="">{{ __('Unassigned') }}</option>
                            @foreach($supportTeam as $agent)
                                <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                            @endforeach
                        </x-select>
                        <x-input-error for="editingInteraction.assigned_to" class="mt-2" />
                    </div>

                    <div>
                        <x-label for="scheduled_at" value="{{ __('Schedule Date & Time') }}" />
                        <x-input id="scheduled_at" wire:model="editingInteraction.scheduled_at" class="mt-1 block w-full" type="datetime-local" />
                        <x-input-error for="editingInteraction.scheduled_at" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-label for="attachments" value="{{ __('Attachments') }}" />
                    <input 
                        type="file" 
                        wire:model="attachments" 
                        multiple 
                        class="mt-1 block w-full text-sm text-gray-500
                            file:mr-4 file:py-2 file:px-4
                            file:rounded-full file:border-0
                            file:text-sm file:font-semibold
                            file:bg-blue-50 file:text-blue-700
                            hover:file:bg-blue-100"
                    />
                    <x-input-error for="attachments.*" class="mt-2" />
                </div>

                @if($editingInteraction?->exists && $editingInteraction->attachments->isNotEmpty())
                    <div>
                        <x-label value="{{ __('Current Attachments') }}" />
                        <div class="mt-1 space-y-2">
                            @foreach($editingInteraction->attachments as $attachment)
                                <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg">
                                    <div class="flex items-center">
                                        <x-icon name="paper-clip" class="h-5 w-5 text-gray-400" />
                                        <span class="ml-2 text-sm text-gray-900">{{ $attachment->name }}</span>
                                    </div>
                                    <a href="{{ Storage::url($attachment->path) }}" target="_blank" class="text-sm text-blue-600 hover:text-blue-500">
                                        {{ __('Download') }}
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="mt-6 flex justify-end gap-x-4">
                <x-button type="button" variant="secondary" x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-button>
                <x-button type="submit">
                    {{ __('Save') }}
                </x-button>
            </div>
        </form>
    </x-modal>

    <!-- Note Form Modal -->
    <x-modal name="note-form" :show="false" max-width="2xl">
        <form wire:submit="saveNote" class="p-6">
            <h2 class="text-lg font-medium text-gray-900">
                {{ __('Add Note') }}
            </h2>

            <div class="mt-4">
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="text-sm font-medium text-gray-900">{{ $editingInteraction?->subject }}</h3>
                    <p class="mt-1 text-sm text-gray-500">{{ Str::limit($editingInteraction?->description, 200) }}</p>
                </div>
            </div>

            <div class="mt-6 space-y-6">
                <div>
                    <x-label for="note" value="{{ __('Note') }}" />
                    <x-textarea id="note" wire:model="newNote.content" class="mt-1 block w-full" rows="4" />
                    <x-input-error for="newNote.content" class="mt-2" />
                </div>

                <div>
                    <x-label for="attachments" value="{{ __('Attachments') }}" />
                    <input 
                        type="file" 
                        wire:model="attachments" 
                        multiple 
                        class="mt-1 block w-full text-sm text-gray-500
                            file:mr-4 file:py-2 file:px-4
                            file:rounded-full file:border-0
                            file:text-sm file:font-semibold
                            file:bg-blue-50 file:text-blue-700
                            hover:file:bg-blue-100"
                    />
                    <x-input-error for="attachments.*" class="mt-2" />
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-x-4">
                <x-button type="button" variant="secondary" x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-button>
                <x-button type="submit">
                    {{ __('Add Note') }}
                </x-button>
            </div>
        </form>
    </x-modal>
</div>

@push('scripts')
<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('notify', ({ type, message }) => {
            // Implement your notification system here
            console.log(type, message);
        });
    });
</script>
@endpush
