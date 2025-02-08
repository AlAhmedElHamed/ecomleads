@props(['active' => false, 'label'])

<div x-data="{ open: @json($active) }" class="space-y-1">
    <!-- Trigger -->
    <button
        type="button"
        class="group w-full flex items-center pl-2 pr-1 py-2 text-left text-sm font-medium rounded-md {{ $active ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}"
        x-on:click="open = !open"
    >
        <span class="flex-1">
            {{ $label }}
        </span>
        <svg
            class="ml-3 h-5 w-5 transform transition-colors duration-150 ease-in-out"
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
        {{ $slot }}
    </div>
</div>
