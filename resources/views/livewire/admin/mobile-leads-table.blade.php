<div>
    <!-- Search and filters -->
    <div class="space-y-4 mb-6">
        <!-- Search -->
        <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                </svg>
            </div>
            <input
                type="search"
                wire:model.debounce.300ms="search"
                class="block w-full rounded-md border-0 py-3 pl-10 text-gray-900 dark:text-gray-100 ring-1 ring-inset ring-gray-300 dark:ring-gray-700 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6 bg-white dark:bg-gray-800"
                placeholder="Search leads..."
            >
        </div>

        <!-- Filters -->
        <div class="flex flex-wrap gap-2" x-data="{ open: false }">
            <button
                type="button"
                @click="open = !open"
                class="inline-flex items-center gap-x-1.5 rounded-md bg-white dark:bg-gray-800 px-3 py-2 text-sm font-semibold text-gray-900 dark:text-gray-100 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700"
            >
                <svg class="-ml-0.5 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M2.628 1.601C5.028 1.206 7.49 1 10 1s4.973.206 7.372.601a.75.75 0 01.628.74v2.288a2.25 2.25 0 01-.659 1.59l-4.682 4.683a2.25 2.25 0 00-.659 1.59v3.037c0 .684-.31 1.33-.844 1.757l-1.937 1.55A.75.75 0 018 18.25v-5.757a2.25 2.25 0 00-.659-1.591L2.659 6.22A2.25 2.25 0 012 4.629V2.34a.75.75 0 01.628-.74z" clip-rule="evenodd" />
                </svg>
                Filters
            </button>

            <!-- Filter badges -->
            @if($filters['status'])
                <span class="inline-flex items-center gap-x-0.5 rounded-md bg-primary px-2 py-1 text-sm font-medium text-white">
                    Status: {{ $filters['status'] }}
                    <button type="button" wire:click="$set('filters.status', '')" class="group relative -mr-1 h-3.5 w-3.5 hover:text-white/80">
                        <span class="sr-only">Remove status filter</span>
                        <svg viewBox="0 0 14 14" class="h-3.5 w-3.5">
                            <path d="M4 4l6 6m0-6l-6 6" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </span>
            @endif

            @if($filters['source'])
                <span class="inline-flex items-center gap-x-0.5 rounded-md bg-primary px-2 py-1 text-sm font-medium text-white">
                    Source: {{ $filters['source'] }}
                    <button type="button" wire:click="$set('filters.source', '')" class="group relative -mr-1 h-3.5 w-3.5 hover:text-white/80">
                        <span class="sr-only">Remove source filter</span>
                        <svg viewBox="0 0 14 14" class="h-3.5 w-3.5">
                            <path d="M4 4l6 6m0-6l-6 6" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </span>
            @endif

            @if($filters['assignedTo'])
                <span class="inline-flex items-center gap-x-0.5 rounded-md bg-primary px-2 py-1 text-sm font-medium text-white">
                    Assigned To: {{ $filters['assignedTo'] }}
                    <button type="button" wire:click="$set('filters.assignedTo', '')" class="group relative -mr-1 h-3.5 w-3.5 hover:text-white/80">
                        <span class="sr-only">Remove assigned to filter</span>
                        <svg viewBox="0 0 14 14" class="h-3.5 w-3.5">
                            <path d="M4 4l6 6m0-6l-6 6" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </span>
            @endif

            <!-- Filter panel -->
            <div
                x-show="open"
                x-transition:enter="transition ease-out duration-100"
                x-transition:enter-start="transform opacity-0 scale-95"
                x-transition:enter-end="transform opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-75"
                x-transition:leave-start="transform opacity-100 scale-100"
                x-transition:leave-end="transform opacity-0 scale-95"
                class="absolute left-0 right-0 mt-2 origin-top-right rounded-md bg-white dark:bg-gray-800 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none z-50 mx-4"
                @click.away="open = false"
            >
                <div class="p-4 space-y-4">
                    <!-- Status filter -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                        <select
                            id="status"
                            wire:model="filters.status"
                            class="mt-1 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 dark:text-gray-100 ring-1 ring-inset ring-gray-300 dark:ring-gray-700 focus:ring-2 focus:ring-primary sm:text-sm sm:leading-6 bg-white dark:bg-gray-800"
                        >
                            <option value="">All</option>
                            <option value="New">New</option>
                            <option value="Contacted">Contacted</option>
                            <option value="Qualified">Qualified</option>
                            <option value="Lost">Lost</option>
                            <option value="Won">Won</option>
                        </select>
                    </div>

                    <!-- Source filter -->
                    <div>
                        <label for="source" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Source</label>
                        <select
                            id="source"
                            wire:model="filters.source"
                            class="mt-1 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 dark:text-gray-100 ring-1 ring-inset ring-gray-300 dark:ring-gray-700 focus:ring-2 focus:ring-primary sm:text-sm sm:leading-6 bg-white dark:bg-gray-800"
                        >
                            <option value="">All</option>
                            <option value="Website">Website</option>
                            <option value="Referral">Referral</option>
                            <option value="Social Media">Social Media</option>
                            <option value="Email">Email</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <!-- Assigned To filter -->
                    <div>
                        <label for="assignedTo" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Assigned To</label>
                        <select
                            id="assignedTo"
                            wire:model="filters.assignedTo"
                            class="mt-1 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 dark:text-gray-100 ring-1 ring-inset ring-gray-300 dark:ring-gray-700 focus:ring-2 focus:ring-primary sm:text-sm sm:leading-6 bg-white dark:bg-gray-800"
                        >
                            <option value="">All</option>
                            @foreach(\App\Models\User::all() as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Reset filters -->
                    <div class="flex justify-end">
                        <button
                            type="button"
                            wire:click="resetFilters"
                            class="rounded bg-white dark:bg-gray-800 px-2 py-1 text-sm font-semibold text-gray-900 dark:text-gray-100 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700"
                        >
                            Reset Filters
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile leads list -->
    <x-mobile-leads-table :leads="$leads" />

    <!-- Create lead button -->
    <div class="fixed right-4 bottom-20">
        <button
            type="button"
            wire:click="create"
            class="inline-flex items-center rounded-full bg-primary p-3 text-white shadow-sm hover:bg-primary-dark focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
        >
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
        </button>
    </div>
</div>
