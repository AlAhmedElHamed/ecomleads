<div class="relative z-50" x-data="{ 
    open: @entangle('showResults'),
    selected: @entangle('selectedIndex'),
    init() {
        $watch('open', value => {
            if (value) {
                this.$nextTick(() => {
                    this.$refs.searchInput.focus()
                })
            }
        })
    }
}" @keydown.window.prevent.cmd.k.exact="open = !open"
   @keydown.window.prevent.cmd.slash.exact="open = !open">
    <!-- Search button -->
    <button @click="open = !open"
            class="flex items-center text-sm px-3 py-2 leading-5 text-gray-500 rounded-md hover:bg-gray-100 hover:text-gray-600 focus:outline-none focus:bg-gray-100 focus:text-gray-600 transition duration-150 ease-in-out">
        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <span class="ml-2">Search</span>
        <span class="ml-2 text-sm text-gray-400 hidden sm:block">
            <span class="sr-only">Press</span>
            <kbd class="font-sans">⌘</kbd>
            <span class="sr-only">and</span>
            <kbd class="font-sans">K</kbd>
            <span class="sr-only">to search</span>
        </span>
    </button>

    <!-- Search modal -->
    <div x-show="open" class="fixed inset-0 overflow-hidden z-50" x-cloak>
        <!-- Background overlay -->
        <div class="absolute inset-0 bg-gray-500 bg-opacity-25 transition-opacity"
             @click="open = false"
             x-transition:enter="ease-in-out duration-500"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in-out duration-500"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
        </div>

        <!-- Search panel -->
        <div class="fixed inset-0 flex items-start justify-center pt-16 px-4 sm:px-6"
             @click.away="open = false">
            <div class="bg-white rounded-lg shadow-xl overflow-hidden max-w-2xl w-full"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95">
                <!-- Search input -->
                <div class="relative">
                    <svg class="pointer-events-none absolute top-3.5 left-4 h-5 w-5 text-gray-400"
                         xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                              d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                              clip-rule="evenodd"/>
                    </svg>
                    <input type="text"
                           wire:model.debounce.300ms="query"
                           x-ref="searchInput"
                           @keydown.arrow-down.prevent="$wire.incrementSelected()"
                           @keydown.arrow-up.prevent="$wire.decrementSelected()"
                           @keydown.enter.prevent="$wire.selectResult($wire.results[$wire.selectedIndex].url)"
                           @keydown.escape.prevent="open = false"
                           class="h-12 w-full border-0 bg-transparent pl-11 pr-4 text-gray-800 placeholder-gray-400 focus:ring-0 sm:text-sm"
                           placeholder="Search everything...">
                </div>

                <!-- Divider -->
                <div class="border-t border-gray-100"></div>

                <!-- Results -->
                <div class="max-h-[32rem] overflow-y-auto">
                    @if(strlen($query) >= 2)
                        @forelse($groupedResults as $group => $items)
                            @if(count($items) > 0)
                                <div class="px-4 py-3">
                                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                        {{ $group }}
                                    </h3>
                                    <div class="mt-2 space-y-1">
                                        @foreach($items as $index => $result)
                                            <button wire:click="selectResult('{{ $result['url'] }}')"
                                                    class="block w-full px-3 py-2 rounded-lg text-left hover:bg-gray-100 focus:outline-none focus:bg-gray-100 {{ $loop->parent->index * 3 + $loop->index === $selectedIndex ? 'bg-gray-100' : '' }}">
                                                <div class="flex items-center">
                                                    <x-icon :name="$result['icon']"
                                                            class="flex-shrink-0 h-5 w-5 text-gray-400"/>
                                                    <div class="ml-3">
                                                        <p class="text-sm font-medium text-gray-900">
                                                            {{ $result['title'] }}
                                                        </p>
                                                        <p class="text-sm text-gray-500">
                                                            {{ $result['subtitle'] }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @empty
                            <div class="py-14 px-6 text-center text-sm sm:px-14">
                                <svg class="mx-auto h-6 w-6 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none"
                                     viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="mt-4 font-semibold text-gray-900">No results found</p>
                                <p class="mt-2 text-gray-500">We couldn't find anything with that term. Please try again.</p>
                            </div>
                        @endforelse

                        @if(count($results) > 0)
                            <div class="border-t border-gray-100 py-3 px-4">
                                <div class="flex space-x-4 justify-end">
                                    <p class="text-xs text-gray-500 leading-5">
                                        Press
                                        <kbd class="font-sans">↑</kbd>
                                        <kbd class="font-sans">↓</kbd>
                                        to navigate,
                                        <kbd class="font-sans">↵</kbd>
                                        to select
                                    </p>
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="border-t border-gray-100 py-14 px-6 text-center text-sm sm:px-14">
                            <svg class="mx-auto h-6 w-6 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <p class="mt-4 font-semibold text-gray-900">Search everything</p>
                            <p class="mt-2 text-gray-500">Type at least 2 characters to start searching.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
