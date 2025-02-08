<div class="relative" x-data="{ open: false }" @click.away="open = false">
    <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
        <span class="text-lg">{{ $languages[$currentLocale]['flag'] }}</span>
        <span class="hidden md:inline-block">{{ $languages[$currentLocale]['name'] }}</span>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <div x-show="open" 
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="transform opacity-0 scale-95"
         x-transition:enter-end="transform opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="transform opacity-100 scale-100"
         x-transition:leave-end="transform opacity-0 scale-95"
         class="absolute right-0 mt-2 py-2 w-48 bg-white rounded-md shadow-xl z-50">
        @foreach($languages as $code => $lang)
            <button wire:click="switchLocale('{{ $code }}')"
                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 w-full text-left {{ $code === $currentLocale ? 'bg-gray-100' : '' }}">
                <span class="mr-2">{{ $lang['flag'] }}</span>
                {{ $lang['name'] }}
            </button>
        @endforeach
    </div>
</div>
