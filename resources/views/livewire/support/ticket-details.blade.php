<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-6">
                <nav class="sm:hidden" aria-label="Back">
                    <a href="{{ route('support.tickets.index') }}" class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700">
                        <svg class="flex-shrink-0 -ml-1 mr-1 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Back to Tickets
                    </a>
                </nav>
                <nav class="hidden sm:flex" aria-label="Breadcrumb">
                    <ol role="list" class="flex items-center space-x-4">
                        <li>
                            <div class="flex">
                                <a href="{{ route('support.tickets.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-700">Support Tickets</a>
                            </div>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="flex-shrink-0 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                                <span class="ml-4 text-sm font-medium text-gray-500">{{ $ticket->title }}</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>

            <div class="lg:grid lg:grid-cols-12 lg:gap-x-5">
                <!-- Main Content -->
                <div class="lg:col-span-8">
                    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                        <!-- Ticket Header -->
                        <div class="px-4 py-5 sm:px-6">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h2 class="text-2xl font-bold text-gray-900">{{ $ticket->title }}</h2>
                                    <div class="mt-1 flex items-center text-sm text-gray-500">
                                        <span class="mr-4">
                                            <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                            {{ $ticket->user->name }}
                                        </span>
                                        <span>
                                            <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            Created {{ $ticket->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                </div>
                                <div class="flex space-x-2">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $ticket->status === 'open' ? 'bg-green-100 text-green-800' : ($ticket->status === 'in_progress' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                                        {{ ucfirst($ticket->status) }}
                                    </span>
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $ticket->priority === 'high' ? 'bg-red-100 text-red-800' : ($ticket->priority === 'medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                                        {{ ucfirst($ticket->priority) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Ticket Description -->
                        <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
                            <div class="prose max-w-none">
                                {{ $ticket->description }}
                            </div>

                            @if($ticket->attachments->count() > 0)
                            <div class="mt-6">
                                <h3 class="text-lg font-medium text-gray-900">Attachments</h3>
                                <ul role="list" class="mt-2 divide-y divide-gray-200">
                                    @foreach($ticket->attachments as $attachment)
                                    <li class="py-3 flex justify-between items-center">
                                        <div class="flex items-center">
                                            <svg class="flex-shrink-0 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                            </svg>
                                            <span class="ml-2 flex-1 w-0 truncate">{{ $attachment->file_name }}</span>
                                        </div>
                                        <div class="ml-4 flex-shrink-0">
                                            <a href="{{ Storage::url($attachment->file_path) }}" target="_blank" class="font-medium text-blue-600 hover:text-blue-500">Download</a>
                                        </div>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                        </div>

                        <!-- Replies -->
                        <div class="border-t border-gray-200">
                            <div class="px-4 py-5 sm:px-6">
                                <h3 class="text-lg font-medium text-gray-900">Replies</h3>
                                <div class="mt-6 space-y-6">
                                    @foreach($ticket->replies as $reply)
                                    <div class="flex space-x-3">
                                        <div class="flex-shrink-0">
                                            <img class="h-10 w-10 rounded-full" src="{{ $reply->user->profile_photo_url }}" alt="">
                                        </div>
                                        <div class="flex-1 bg-gray-50 rounded-lg px-4 py-3">
                                            <div class="text-sm">
                                                <span class="font-medium text-gray-900">{{ $reply->user->name }}</span>
                                                @if($reply->is_internal)
                                                <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                    Internal Note
                                                </span>
                                                @endif
                                            </div>
                                            <div class="mt-1 text-sm text-gray-700">
                                                <p>{{ $reply->content }}</p>
                                            </div>
                                            <div class="mt-2 text-sm text-gray-500">
                                                <span>{{ $reply->created_at->diffForHumans() }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Reply Form -->
                        <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
                            <form wire:submit.prevent="addReply">
                                <div>
                                    <label for="reply" class="sr-only">Reply</label>
                                    <textarea wire:model.defer="replyContent" rows="3" class="shadow-sm block w-full focus:ring-blue-500 focus:border-blue-500 sm:text-sm border border-gray-300 rounded-md" placeholder="Add a reply..."></textarea>
                                </div>
                                @error('replyContent') <span class="mt-2 text-sm text-red-600">{{ $message }}</span> @enderror

                                <div class="mt-3 flex items-center justify-between">
                                    <div class="flex items-center">
                                        <input wire:model.defer="isInternal" type="checkbox" class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded">
                                        <label for="internal" class="ml-2 block text-sm text-gray-900">
                                            Internal Note
                                        </label>
                                    </div>
                                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        Add Reply
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-4">
                    <div class="space-y-5">
                        <!-- Status & Priority -->
                        <div class="bg-white shadow rounded-lg">
                            <div class="px-4 py-5 sm:p-6">
                                <h3 class="text-lg font-medium text-gray-900">Ticket Details</h3>
                                <div class="mt-4 space-y-4">
                                    <div>
                                        <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                                        <select wire:model="ticket.status" id="status" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                                            <option value="open">Open</option>
                                            <option value="in_progress">In Progress</option>
                                            <option value="resolved">Resolved</option>
                                            <option value="closed">Closed</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="priority" class="block text-sm font-medium text-gray-700">Priority</label>
                                        <select wire:model="ticket.priority" id="priority" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                                            <option value="low">Low</option>
                                            <option value="medium">Medium</option>
                                            <option value="high">High</option>
                                            <option value="urgent">Urgent</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="assigned_to" class="block text-sm font-medium text-gray-700">Assigned To</label>
                                        <select wire:model="ticket.assigned_to" id="assigned_to" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                                            <option value="">Unassigned</option>
                                            @foreach($teamMembers as $member)
                                            <option value="{{ $member->id }}">{{ $member->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Response Templates -->
                        <div class="bg-white shadow rounded-lg">
                            <div class="px-4 py-5 sm:p-6">
                                <h3 class="text-lg font-medium text-gray-900">Response Templates</h3>
                                <div class="mt-4">
                                    <select wire:model="selectedTemplate" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                                        <option value="">Select a template</option>
                                        @foreach($responseTemplates as $template)
                                        <option value="{{ $template->id }}">{{ $template->title }}</option>
                                        @endforeach
                                    </select>
                                    <button wire:click="applyTemplate" class="mt-2 w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        Apply Template
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Related Articles -->
                        <div class="bg-white shadow rounded-lg">
                            <div class="px-4 py-5 sm:p-6">
                                <h3 class="text-lg font-medium text-gray-900">Related Articles</h3>
                                <div class="mt-4">
                                    <ul role="list" class="divide-y divide-gray-200">
                                        @forelse($relatedArticles as $article)
                                        <li class="py-4">
                                            <a href="{{ route('support.kb.show', $article) }}" class="block hover:bg-gray-50">
                                                <p class="text-sm font-medium text-blue-600">{{ $article->title }}</p>
                                                <p class="mt-1 text-sm text-gray-500">
                                                    {{ Str::limit(strip_tags($article->content), 100) }}
                                                </p>
                                            </a>
                                        </li>
                                        @empty
                                        <li class="py-4 text-sm text-gray-500">
                                            No related articles found.
                                        </li>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
