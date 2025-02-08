<div>
    <div class="md:flex md:items-center md:justify-between">
        <div class="min-w-0 flex-1">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">{{ $this->getTitle() }}</h2>
        </div>
        <div class="mt-4 flex md:ml-4 md:mt-0">
            <div class="relative">
                <select wire:model="selectedTimeRange" class="mt-2 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                    @foreach($timeRanges as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button type="button" wire:click="refresh" class="ml-3 inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M15.312 11.424a5.5 5.5 0 01-9.201 2.466l-.312-.311h2.433a.75.75 0 000-1.5H3.989a.75.75 0 00-.75.75v4.242a.75.75 0 001.5 0v-2.43l.31.31a7 7 0 0011.712-3.138.75.75 0 00-1.449-.39zm1.23-3.723a.75.75 0 00.219-.53V2.929a.75.75 0 00-1.5 0V5.36l-.31-.31A7 7 0 003.239 8.188a.75.75 0 101.448.389A5.5 5.5 0 0113.89 6.11l.311.31h-2.432a.75.75 0 000 1.5h4.243a.75.75 0 00.53-.219z" clip-rule="evenodd" />
                </svg>
                Refresh
            </button>
        </div>
    </div>

    <div class="mt-8">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($metrics as $key => $metric)
                <x-dashboard.metric-card 
                    :title="$metric['title']"
                    :value="$metric['value']"
                    :description="$metric['description'] ?? null"
                    :icon="$metric['icon'] ?? null"
                    :trend="$metric['trend'] ?? null"
                    :trend-color="$metric['trendColor'] ?? null"
                />
            @endforeach
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-4 lg:grid-cols-2">
        <!-- Recent Tickets -->
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Recent Tickets</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Latest support requests</p>
            </div>
            <div class="border-t border-gray-200">
                <ul role="list" class="divide-y divide-gray-200">
                    @foreach($recentTickets as $ticket)
                        <li class="px-4 py-4 sm:px-6">
                            <div class="flex items-center justify-between">
                                <div class="flex min-w-0 flex-1 items-center">
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-medium text-indigo-600">{{ $ticket->title }}</p>
                                        <div class="mt-1 flex items-center gap-2">
                                            <img class="h-6 w-6 flex-shrink-0 rounded-full" src="{{ $ticket->user->profile_photo_url }}" alt="">
                                            <p class="truncate text-sm text-gray-500">{{ $ticket->user->name }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="ml-4 flex-shrink-0">
                                    <div class="flex items-center gap-2">
                                        <span @class([
                                            'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                            'bg-yellow-100 text-yellow-800' => $ticket->status === 'open',
                                            'bg-green-100 text-green-800' => $ticket->status === 'resolved',
                                            'bg-blue-100 text-blue-800' => $ticket->status === 'in_progress'
                                        ])>
                                            {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                        </span>
                                        @if($ticket->priority === 'high')
                                            <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-800">
                                                High Priority
                                            </span>
                                        @endif
                                    </div>
                                    <div class="mt-1 text-sm text-gray-500">
                                        @if($ticket->assignedTo)
                                            Assigned to {{ $ticket->assignedTo->name }}
                                        @else
                                            Unassigned
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <div class="bg-gray-50 px-4 py-4 sm:px-6">
                    <a href="{{ route('support.tickets') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">View all tickets<span class="sr-only">, active</span></a>
                </div>
            </div>
        </div>

        <!-- Popular Knowledge Base Articles -->
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Popular Articles</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Most viewed knowledge base articles</p>
            </div>
            <div class="border-t border-gray-200">
                <ul role="list" class="divide-y divide-gray-200">
                    @foreach($popularArticles as $article)
                        <li class="px-4 py-4 sm:px-6">
                            <div class="flex items-center justify-between">
                                <div class="flex min-w-0 flex-1 items-center">
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-medium text-indigo-600">{{ $article->title }}</p>
                                        <p class="truncate text-sm text-gray-500">{{ $article->category }} • {{ number_format($article->views) }} views</p>
                                    </div>
                                </div>
                                <div class="ml-4 flex-shrink-0">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('support.knowledge.edit', $article) }}" class="text-indigo-600 hover:text-indigo-900">
                                            <span class="sr-only">Edit</span>
                                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M5.433 13.917l1.262-3.155A4 4 0 017.58 9.42l6.92-6.918a2.121 2.121 0 013 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 01-.65-.65z" />
                                                <path d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0010 3H4.75A2.75 2.75 0 002 5.75v9.5A2.75 2.75 0 004.75 18h9.5A2.75 2.75 0 0017 15.25V10a.75.75 0 00-1.5 0v5.25c0 .69-.56 1.25-1.25 1.25h-9.5c-.69 0-1.25-.56-1.25-1.25v-9.5z" />
                                            </svg>
                                        </a>
                                        <a href="{{ route('support.knowledge.show', $article) }}" target="_blank" class="text-gray-400 hover:text-gray-500">
                                            <span class="sr-only">View</span>
                                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M10 12.5a2.5 2.5 0 100-5 2.5 2.5 0 000 5z" />
                                                <path fill-rule="evenodd" d="M.664 10.59a1.651 1.651 0 010-1.186A10.004 10.004 0 0110 3c4.257 0 7.893 2.66 9.336 6.41.147.381.146.804 0 1.186A10.004 10.004 0 0110 17c-4.257 0-7.893-2.66-9.336-6.41zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                            </svg>
                                        </a>
                                    </div>
                                    <div class="mt-1 text-sm text-gray-500">Updated {{ $article->updated_at->diffForHumans() }}</div>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <div class="bg-gray-50 px-4 py-4 sm:px-6">
                    <a href="{{ route('support.knowledge') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">View all articles<span class="sr-only">, completed</span></a>
                </div>
            </div>
        </div>
    </div>

    <!-- User Activity -->
    <div class="mt-8">
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">User Activity</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Users with recent support tickets</p>
            </div>
            <div class="border-t border-gray-200">
                <ul role="list" class="divide-y divide-gray-200">
                    @foreach($userActivity as $user)
                        <li class="px-4 py-4 sm:px-6">
                            <div class="flex items-center justify-between">
                                <div class="flex min-w-0 items-center">
                                    <img class="h-10 w-10 flex-shrink-0 rounded-full" src="{{ $user->profile_photo_url }}" alt="">
                                    <div class="min-w-0 flex-1 px-4">
                                        <p class="truncate text-sm font-medium text-indigo-600">{{ $user->name }}</p>
                                        <p class="truncate text-sm text-gray-500">{{ $user->email }}</p>
                                    </div>
                                </div>
                                <div class="ml-4 flex-shrink-0">
                                    <div class="flex items-center gap-4">
                                        <div class="text-sm text-gray-900">{{ $user->support_tickets_count }} tickets</div>
                                        <button wire:click="impersonateUser({{ $user->id }})" class="rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                                            Impersonate
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <div class="bg-gray-50 px-4 py-4 sm:px-6">
                    <a href="{{ route('support.users') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">View all users<span class="sr-only">, active</span></a>
                </div>
            </div>
        </div>
    </div>
</div>
