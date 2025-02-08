<div class="space-y-6">
    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 sm:p-6 lg:p-8">
        <div class="flex flex-col sm:flex-row gap-4">
            <x-select wire:model.live="filters.priority" class="sm:w-1/3">
                <option value="">{{ __('All Priorities') }}</option>
                <option value="low">{{ __('Low') }}</option>
                <option value="medium">{{ __('Medium') }}</option>
                <option value="high">{{ __('High') }}</option>
                <option value="urgent">{{ __('Urgent') }}</option>
            </x-select>

            <x-select wire:model.live="filters.category" class="sm:w-1/3">
                <option value="">{{ __('All Categories') }}</option>
                @foreach($this->categories as $category)
                    <option value="{{ $category }}">{{ $category }}</option>
                @endforeach
            </x-select>

            <x-select wire:model.live="filters.assigned_to" class="sm:w-1/3">
                <option value="">{{ __('All Agents') }}</option>
                @foreach($this->teamMembers as $member)
                    <option value="{{ $member->id }}">{{ $member->name }}</option>
                @endforeach
            </x-select>
        </div>
    </div>

    <!-- Status Board -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-4">
        @foreach($this->statusColumns as $status => $column)
            <div class="bg-white rounded-lg shadow">
                <div class="p-4 border-b border-gray-200 bg-{{ $column['color'] }}-50">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900 flex items-center gap-2">
                            <x-icon name="{{ $column['icon'] }}" class="w-5 h-5 text-{{ $column['color'] }}-500" />
                            {{ $column['title'] }}
                        </h3>
                        <span class="px-2.5 py-0.5 rounded-full text-sm font-medium bg-{{ $column['color'] }}-100 text-{{ $column['color'] }}-800">
                            {{ $this->ticketsByStatus->get($status, collect())->count() }}
                        </span>
                    </div>
                </div>

                <div class="p-4 space-y-4 min-h-[24rem] max-h-[32rem] overflow-y-auto">
                    @forelse($this->ticketsByStatus->get($status, collect()) as $ticket)
                        <div 
                            wire:key="ticket-{{ $ticket->id }}"
                            class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition-shadow duration-200 p-4 space-y-3"
                            draggable="true"
                            x-data
                            x-on:dragstart="$event.dataTransfer.setData('ticketId', '{{ $ticket->id }}')"
                            x-on:dragover.prevent
                            x-on:drop.prevent="
                                const ticketId = $event.dataTransfer.getData('ticketId');
                                const newStatus = '{{ $status }}';
                                $wire.updateTicketStatus(ticketId, newStatus);
                            "
                        >
                            <div class="flex items-start justify-between">
                                <div class="space-y-1">
                                    <h4 class="text-sm font-medium text-gray-900">{{ $ticket->subject }}</h4>
                                    <p class="text-sm text-gray-500">#{{ $ticket->id }}</p>
                                </div>
                                <span class="px-2 py-1 text-xs font-medium rounded-full
                                    @if($ticket->priority === 'urgent') bg-red-100 text-red-800
                                    @elseif($ticket->priority === 'high') bg-orange-100 text-orange-800
                                    @elseif($ticket->priority === 'medium') bg-yellow-100 text-yellow-800
                                    @else bg-green-100 text-green-800
                                    @endif"
                                >
                                    {{ ucfirst($ticket->priority) }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between text-sm">
                                <div class="flex items-center gap-2">
                                    @if($ticket->assignee)
                                        <img src="{{ $ticket->assignee->profile_photo_url }}" alt="{{ $ticket->assignee->name }}" class="w-6 h-6 rounded-full">
                                        <span class="text-gray-600">{{ $ticket->assignee->name }}</span>
                                    @else
                                        <span class="text-gray-400">{{ __('Unassigned') }}</span>
                                    @endif
                                </div>
                                <span class="text-gray-500" title="{{ $ticket->updated_at }}">
                                    {{ $ticket->updated_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="flex items-center justify-center h-32 text-gray-400">
                            {{ __('No tickets') }}
                        </div>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
</div>
