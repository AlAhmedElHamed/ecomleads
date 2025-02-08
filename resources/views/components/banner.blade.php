<div x-data="{ show: true }" 
     x-show="show" 
     x-transition:enter="transform ease-out duration-300 transition"
     x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
     x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
     x-transition:leave="transition ease-in duration-100"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-x-0 bottom-0 pb-2 sm:pb-5">
    <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
        <div class="rounded-lg p-2 shadow-lg sm:p-3
            @if($style === 'success')
                bg-green-600
            @elseif($style === 'info')
                bg-blue-600
            @elseif($style === 'warning')
                bg-yellow-500
            @elseif($style === 'error')
                bg-red-600
            @endif">
            <div class="flex flex-wrap items-center justify-between">
                <div class="flex w-0 flex-1 items-center">
                    <span class="flex rounded-lg p-2
                        @if($style === 'success')
                            bg-green-800
                        @elseif($style === 'info')
                            bg-blue-800
                        @elseif($style === 'warning')
                            bg-yellow-600
                        @elseif($style === 'error')
                            bg-red-800
                        @endif">
                        @if($style === 'success')
                            <x-heroicon name="check-circle" class="h-6 w-6 text-white" />
                        @elseif($style === 'info')
                            <x-heroicon name="information-circle" class="h-6 w-6 text-white" />
                        @elseif($style === 'warning')
                            <x-heroicon name="exclamation" class="h-6 w-6 text-white" />
                        @elseif($style === 'error')
                            <x-heroicon name="x-circle" class="h-6 w-6 text-white" />
                        @endif
                    </span>
                    <p class="ml-3 truncate font-medium text-white">
                        <span class="md:hidden">{{ $message }}</span>
                        <span class="hidden md:inline">{{ $message }}</span>
                    </p>
                </div>
                <div class="order-2 flex-shrink-0 sm:order-3 sm:ml-2">
                    <button @click="show = false" type="button" class="-mr-1 flex rounded-md p-2 hover:bg-opacity-20 hover:bg-black focus:outline-none focus:ring-2 focus:ring-white">
                        <span class="sr-only">Dismiss</span>
                        <x-heroicon name="x-mark" class="h-6 w-6 text-white" />
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
