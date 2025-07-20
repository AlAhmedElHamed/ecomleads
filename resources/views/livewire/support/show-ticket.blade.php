<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="md:flex md:items-center md:justify-between">
        <div class="flex-1 min-w-0">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 dark:text-gray-100 sm:text-3xl sm:truncate">
                {{ $ticket->ticket_id }} - {{ $ticket->title }}
            </h2>
            <div class="mt-1 flex flex-col sm:flex-row sm:flex-wrap sm:mt-0 sm:space-x-6">
                <div class="mt-2 flex items-center text-sm text-gray-500">
                    <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Created {{ $ticket->created_at->diffForHumans() }}
                </div>
                <div class="mt-2 flex items-center text-sm text-gray-500">
                    <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    {{ $ticket->creator->name }}
                </div>
            </div>
        </div>
        <div class="mt-4 flex md:mt-0 md:ml-4">
            @if(!$editingTicket)
                <button wire:click="$set('editingTicket', true)" class="ml-3 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                    Edit Ticket
                </button>
            @endif
        </div>
    </div>

    <!-- Status and Priority Badges -->
    <div class="mt-4 flex space-x-3">
        <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium {{ $ticket->status === 'open' ? 'bg-green-100 text-green-800' : ($ticket->status === 'in_progress' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
            {{ ucfirst($ticket->status) }}
        </span>
        <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium {{ $ticket->priority === 'high' ? 'bg-red-100 text-red-800' : ($ticket->priority === 'medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
            {{ ucfirst($ticket->priority) }}
        </span>
    </div>

    <!-- Main Content -->
    <div class="mt-6 bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg">
        @if($editingTicket)
            <!-- Edit Form -->
            <div class="px-4 py-5 sm:p-6">
                <div class="space-y-6">
                    <div>
                        <x-label for="title" value="Title" />
                        <x-input wire:model="title" id="title" type="text" class="mt-1 block w-full" />
                        <x-input-error for="title" class="mt-2" />
                    </div>

                    <div>
                        <x-label for="description" value="Description" />
                        <x-textarea wire:model="description" id="description" class="mt-1 block w-full" rows="4" />
                        <x-input-error for="description" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <x-label for="priority" value="Priority" />
                            <x-select wire:model="priority" id="priority" class="mt-1 block w-full">
                                @foreach($priorities as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </x-select>
                            <x-input-error for="priority" class="mt-2" />
                        </div>

                        <div>
                            <x-label for="status" value="Status" />
                            <x-select wire:model="status" id="status" class="mt-1 block w-full">
                                @foreach($statuses as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </x-select>
                            <x-input-error for="status" class="mt-2" />
                        </div>

                        <div>
                            <x-label for="assignedTo" value="Assign To" />
                            <x-select wire:model="assignedTo" id="assignedTo" class="mt-1 block w-full">
                                <option value="">Unassigned</option>
                                @foreach($teamMembers as $member)
                                    <option value="{{ $member->id }}">{{ $member->name }}</option>
                                @endforeach
                            </x-select>
                            <x-input-error for="assignedTo" class="mt-2" />
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <x-secondary-button wire:click="$set('editingTicket', false)">
                            Cancel
                        </x-secondary-button>
                        <x-button wire:click="updateTicket">
                            Save Changes
                        </x-button>
                    </div>
                </div>
            </div>
        @else
            <!-- View Mode -->
            <div class="px-4 py-5 sm:p-6">
                <div class="prose dark:prose-invert max-w-none">
                    {!! nl2br(e($ticket->description)) !!}
                </div>
            </div>
        @endif
    </div>

    <!-- Comments Section -->
    <div class="mt-8">
        <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100">
                    Comments
                </h3>
                <div class="mt-6 space-y-6">
                    @foreach($ticket->comments()->latest()->get() as $comment)
                        <div class="flex space-x-3">
                            <div class="flex-shrink-0">
                                <img class="h-10 w-10 rounded-full" src="{{ $comment->user->profile_photo_url }}" alt="{{ $comment->user->name }}">
                            </div>
                            <div class="flex-grow">
                                <div class="text-sm">
                                    <span class="font-medium text-gray-900 dark:text-gray-100">{{ $comment->user->name }}</span>
                                </div>
                                <div class="mt-1 text-sm text-gray-700 dark:text-gray-300">
                                    <p>{{ $comment->content }}</p>
                                </div>
                                <div class="mt-2 text-sm space-x-2">
                                    <span class="text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <!-- New Comment Form -->
                    <div class="mt-6">
                        <div class="flex space-x-3">
                            <div class="flex-shrink-0">
                                <img class="h-10 w-10 rounded-full" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}">
                            </div>
                            <div class="min-w-0 flex-1">
                                <div>
                                    <x-textarea wire:model="newComment" id="newComment" class="block w-full" rows="3" placeholder="Add a comment..." />
                                    <x-input-error for="newComment" class="mt-2" />
                                </div>
                                <div class="mt-3 flex items-center justify-end">
                                    <x-button wire:click="addComment">
                                        Comment
                                    </x-button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
