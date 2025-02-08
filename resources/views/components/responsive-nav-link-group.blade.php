@props(['active' => false, 'icon' => null, 'label'])

<div x-data="{ open: @json($active) }" class="space-y-1">
    <!-- Trigger -->
    <button
        type="button"
        class="w-full flex items-center pl-3 pr-4 py-2 border-l-4 {{ $active ? 'border-indigo-400 text-indigo-700 bg-indigo-50 focus:outline-none focus:text-indigo-800 focus:bg-indigo-100 focus:border-indigo-700' : 'border-transparent text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300' }} text-base font-medium focus:outline-none transition duration-150 ease-in-out"
        x-on:click="open = !open"
    >
        @if($icon)
            <span class="mr-3">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    {!! $icon !!}
                </svg>
            </span>
        @endif
        
        <span class="flex-1 text-left">
            {{ $label }}
        </span>

        <svg
            class="ml-3 flex-shrink-0 h-5 w-5 transform transition-colors duration-150 ease-in-out"
            :class="{ 'rotate-90': open }"
            viewBox="0 0 20 20"
            fill="currentColor"
        >
            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
        </svg>
    </button>

    <!-- Content -->
    <div
        class="space-y-1"
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
    >
        <div class="pl-6">
            {{ $slot }}
        </div>
    </div>
</div>
