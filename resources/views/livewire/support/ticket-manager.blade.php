<div class="space-y-6">
    <!-- Metrics -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-4">
        <x-metric-card 
            title="{{ __('Open Tickets') }}" 
            value="{{ $metrics['total_open'] }}" 
            icon="ticket" 
            class="bg-blue-50"
        />
        <x-metric-card 
            title="{{ __('Waiting Customer') }}" 
            value="{{ $metrics['waiting_customer'] }}" 
            icon="clock"
            class="bg-yellow-50"
        />
        <x-metric-card 
            title="{{ __('Resolved Today') }}" 
            value="{{ $metrics['resolved_today'] }}" 
            icon="check-circle"
            class="bg-green-50"
        />
        <x-metric-card 
            title="{{ __('Urgent Tickets') }}" 
            value="{{ $metrics['urgent_tickets'] }}" 
            icon="exclamation-circle"
            class="bg-red-50"
        />
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 sm:p-6 lg:p-8">
        <div class="space-y-4">
            <div class="flex flex-col sm:flex-row gap-4">
                <x-input 
                    wire:model.live.debounce.300ms="filters.search" 
                    type="search" 
                    placeholder="{{ __('Search tickets...') }}"
                    class="sm:w-1/3"
                />

                <x-select wire:model.live="filters.status" class="sm:w-1/3">
                    <option value="">{{ __('All Statuses') }}</option>
                    <option value="open">{{ __('Open') }}</option>
                    <option value="in_progress">{{ __('In Progress') }}</option>
                    <option value="waiting_customer">{{ __('Waiting Customer') }}</option>
                    <option value="resolved">{{ __('Resolved') }}</option>
                    <option value="closed">{{ __('Closed') }}</option>
                </x-select>

                <x-select wire:model.live="filters.priority" class="sm:w-1/3">
                    <option value="">{{ __('All Priorities') }}</option>
                    <option value="low">{{ __('Low') }}</option>
                    <option value="medium">{{ __('Medium') }}</option>
                    <option value="high">{{ __('High') }}</option>
                    <option value="urgent">{{ __('Urgent') }}</option>
                </x-select>
            </div>

            <div class="flex flex-col sm:flex-row gap-4">
                <x-select wire:model.live="filters.category" class="sm:w-1/3">
                    <option value="">{{ __('All Categories') }}</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}">{{ $category }}</option>
                    @endforeach
                </x-select>

                <x-select wire:model.live="filters.assigned_to" class="sm:w-1/3">
                    <option value="">{{ __('All Agents') }}</option>
                    @foreach($supportTeam as $agent)
                        <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                    @endforeach
                </x-select>

                <div class="sm:w-1/3 flex justify-end">
                    <x-button wire:click="createTicket">
                        {{ __('New Ticket') }}
                    </x-button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tickets List -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="min-w-full align-middle">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('Ticket') }}
                        </th>
                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('Status') }}
                        </th>
                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('Priority') }}
                        </th>
                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('Category') }}
                        </th>
                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('Assigned To') }}
                        </th>
                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('Last Updated') }}
                        </th>
                        <th class="px-6 py-3 bg-gray-50 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('Actions') }}
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($tickets as $ticket)
                        <tr wire:key="ticket-{{ $ticket->id }}" class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $ticket->subject }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ Str::limit($ticket->description, 50) }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <x-dropdown>
                                    <x-slot name="trigger">
                                        <button type="button" class="inline-flex items-center px-2.5 py-1.5 border border-transparent text-xs font-medium rounded shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 {{ $this->getStatusColor($ticket->status) }}">
                                            {{ __(ucfirst(str_replace('_', ' ', $ticket->status))) }}
                                            <x-icon name="chevron-down" class="ml-2 h-4 w-4" />
                                        </button>
                                    </x-slot>
                                    <x-slot name="content">
                                        <x-dropdown-link wire:click="updateStatus({{ $ticket->id }}, 'open')">
                                            {{ __('Open') }}
                                        </x-dropdown-link>
                                        <x-dropdown-link wire:click="updateStatus({{ $ticket->id }}, 'in_progress')">
                                            {{ __('In Progress') }}
                                        </x-dropdown-link>
                                        <x-dropdown-link wire:click="updateStatus({{ $ticket->id }}, 'waiting_customer')">
                                            {{ __('Waiting Customer') }}
                                        </x-dropdown-link>
                                        <x-dropdown-link wire:click="updateStatus({{ $ticket->id }}, 'resolved')">
                                            {{ __('Resolved') }}
                                        </x-dropdown-link>
                                        <x-dropdown-link wire:click="updateStatus({{ $ticket->id }}, 'closed')">
                                            {{ __('Closed') }}
                                        </x-dropdown-link>
                                    </x-slot>
                                </x-dropdown>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <x-dropdown>
                                    <x-slot name="trigger">
                                        <button type="button" class="inline-flex items-center px-2.5 py-1.5 border border-transparent text-xs font-medium rounded shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 {{ $this->getPriorityColor($ticket->priority) }}">
                                            {{ __(ucfirst($ticket->priority)) }}
                                            <x-icon name="chevron-down" class="ml-2 h-4 w-4" />
                                        </button>
                                    </x-slot>
                                    <x-slot name="content">
                                        <x-dropdown-link wire:click="updatePriority({{ $ticket->id }}, 'low')">
                                            {{ __('Low') }}
                                        </x-dropdown-link>
                                        <x-dropdown-link wire:click="updatePriority({{ $ticket->id }}, 'medium')">
                                            {{ __('Medium') }}
                                        </x-dropdown-link>
                                        <x-dropdown-link wire:click="updatePriority({{ $ticket->id }}, 'high')">
                                            {{ __('High') }}
                                        </x-dropdown-link>
                                        <x-dropdown-link wire:click="updatePriority({{ $ticket->id }}, 'urgent')">
                                            {{ __('Urgent') }}
                                        </x-dropdown-link>
                                    </x-slot>
                                </x-dropdown>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $ticket->category }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <x-dropdown>
                                    <x-slot name="trigger">
                                        <button type="button" class="inline-flex items-center text-sm text-gray-500 hover:text-gray-700">
                                            @if($ticket->assignee)
                                                {{ $ticket->assignee->name }}
                                            @else
                                                {{ __('Unassigned') }}
                                            @endif
                                            <x-icon name="chevron-down" class="ml-2 h-4 w-4" />
                                        </button>
                                    </x-slot>
                                    <x-slot name="content">
                                        @foreach($supportTeam as $agent)
                                            <x-dropdown-link wire:click="assignTicket({{ $ticket->id }}, {{ $agent->id }})">
                                                {{ $agent->name }}
                                            </x-dropdown-link>
                                        @endforeach
                                    </x-slot>
                                </x-dropdown>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $ticket->updated_at->diffForHumans() }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <x-button wire:click="editTicket({{ $ticket->id }})" size="sm" variant="secondary">
                                    {{ __('Edit') }}
                                </x-button>
                                <x-button wire:click="addReply({{ $ticket->id }})" size="sm">
                                    {{ __('Reply') }}
                                </x-button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                {{ __('No tickets found.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-gray-200">
            {{ $tickets->links() }}
        </div>
    </div>

    <!-- Ticket Form Modal -->
    <x-modal name="ticket-form" :show="false" max-width="2xl">
        <form wire:submit="saveTicket" class="p-6">
            <h2 class="text-lg font-medium text-gray-900">
                {{ $editingTicket?->exists ? __('Edit Ticket') : __('Create Ticket') }}
            </h2>

            <div class="mt-6 space-y-6">
                <div>
                    <x-label for="subject" value="{{ __('Subject') }}" />
                    <x-input id="subject" wire:model="editingTicket.subject" class="mt-1 block w-full" type="text" />
                    <x-input-error for="editingTicket.subject" class="mt-2" />
                </div>

                <div>
                    <x-label for="description" value="{{ __('Description') }}" />
                    <x-textarea id="description" wire:model="editingTicket.description" class="mt-1 block w-full" rows="4" />
                    <x-input-error for="editingTicket.description" class="mt-2" />
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <x-label for="category" value="{{ __('Category') }}" />
                        <x-input id="category" wire:model="editingTicket.category" class="mt-1 block w-full" type="text" />
                        <x-input-error for="editingTicket.category" class="mt-2" />
                    </div>

                    <div>
                        <x-label for="priority" value="{{ __('Priority') }}" />
                        <x-select id="priority" wire:model="editingTicket.priority" class="mt-1 block w-full">
                            <option value="low">{{ __('Low') }}</option>
                            <option value="medium">{{ __('Medium') }}</option>
                            <option value="high">{{ __('High') }}</option>
                            <option value="urgent">{{ __('Urgent') }}</option>
                        </x-select>
                        <x-input-error for="editingTicket.priority" class="mt-2" />
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <x-label for="assigned_to" value="{{ __('Assign To') }}" />
                        <x-select id="assigned_to" wire:model="editingTicket.assigned_to" class="mt-1 block w-full">
                            <option value="">{{ __('Unassigned') }}</option>
                            @foreach($supportTeam as $agent)
                                <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                            @endforeach
                        </x-select>
                        <x-input-error for="editingTicket.assigned_to" class="mt-2" />
                    </div>

                    <div>
                        <x-label for="due_date" value="{{ __('Due Date') }}" />
                        <x-input id="due_date" wire:model="editingTicket.due_date" class="mt-1 block w-full" type="date" />
                        <x-input-error for="editingTicket.due_date" class="mt-2" />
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

                @if($editingTicket?->exists && $editingTicket->attachments->isNotEmpty())
                    <div>
                        <x-label value="{{ __('Current Attachments') }}" />
                        <div class="mt-1 space-y-2">
                            @foreach($editingTicket->attachments as $attachment)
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

    <!-- Reply Form Modal -->
    <x-modal name="reply-form" :show="false" max-width="2xl">
        <form wire:submit="saveReply" class="p-6">
            <h2 class="text-lg font-medium text-gray-900">
                {{ __('Add Reply') }}
            </h2>

            <div class="mt-4">
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="text-sm font-medium text-gray-900">{{ $editingTicket?->subject }}</h3>
                    <p class="mt-1 text-sm text-gray-500">{{ Str::limit($editingTicket?->description, 200) }}</p>
                </div>
            </div>

            <div class="mt-6 space-y-6">
                <div>
                    <x-label for="reply" value="{{ __('Reply') }}" />
                    <x-textarea id="reply" wire:model="newReply.content" class="mt-1 block w-full" rows="4" />
                    <x-input-error for="newReply.content" class="mt-2" />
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
                    {{ __('Send Reply') }}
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
