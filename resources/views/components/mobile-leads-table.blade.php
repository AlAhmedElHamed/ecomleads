<div class="mobile-list space-y-4">
    @forelse($leads as $lead)
        <div class="mobile-list-item" x-data="{ open: false }">
            <!-- Lead header -->
            <div class="flex items-center justify-between" @click="open = !open">
                <div class="flex items-center space-x-3">
                    <div class="flex-shrink-0">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-800">
                            <span class="text-sm font-medium leading-none text-gray-700 dark:text-gray-200">
                                {{ strtoupper(substr($lead->name, 0, 2)) }}
                            </span>
                        </span>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $lead->name }}</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $lead->email }}</p>
                    </div>
                </div>
                <button type="button" class="p-2">
                    <svg class="h-5 w-5 text-gray-400 transition-transform" :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
            </div>

            <!-- Lead details -->
            <div x-show="open" x-collapse>
                <div class="mt-4 space-y-4">
                    <!-- Status -->
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Status</span>
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $lead->status_color }}">
                            {{ $lead->status }}
                        </span>
                    </div>

                    <!-- Phone -->
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Phone</span>
                        <a href="tel:{{ $lead->phone }}" class="text-sm text-primary hover:text-primary-dark">
                            {{ $lead->phone }}
                        </a>
                    </div>

                    <!-- Source -->
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Source</span>
                        <span class="text-sm text-gray-900 dark:text-gray-100">{{ $lead->source }}</span>
                    </div>

                    <!-- Created -->
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Created</span>
                        <span class="text-sm text-gray-900 dark:text-gray-100">{{ $lead->created_at->diffForHumans() }}</span>
                    </div>

                    <!-- Assigned To -->
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Assigned To</span>
                        <div class="flex items-center">
                            <img class="h-6 w-6 rounded-full" src="{{ $lead->assignedTo->profile_photo_url }}" alt="{{ $lead->assignedTo->name }}">
                            <span class="ml-2 text-sm text-gray-900 dark:text-gray-100">{{ $lead->assignedTo->name }}</span>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-end space-x-3 border-t dark:border-gray-700 pt-4 mt-4">
                        <button
                            type="button"
                            wire:click="edit({{ $lead->id }})"
                            class="inline-flex items-center rounded-md bg-white dark:bg-gray-800 px-3 py-2 text-sm font-semibold text-gray-900 dark:text-gray-100 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700"
                        >
                            <svg class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                            </svg>
                            Edit
                        </button>

                        <button
                            type="button"
                            wire:click="delete({{ $lead->id }})"
                            class="inline-flex items-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600"
                        >
                            <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                            </svg>
                            Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">No leads</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Get started by creating a new lead.</p>
            <div class="mt-6">
                <button
                    type="button"
                    wire:click="create"
                    class="inline-flex items-center rounded-md bg-primary px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-dark focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                >
                    <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    New Lead
                </button>
            </div>
        </div>
    @endforelse

    <!-- Pagination -->
    @if($leads->hasPages())
        <div class="mt-4">
            {{ $leads->links() }}
        </div>
    @endif
</div>
