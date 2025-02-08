@props([
    'type' => 'info',
    'position' => app()->getLocale() === 'ar' ? 'left' : 'right'
])

@php
    $typeClasses = match($type) {
        'success' => 'bg-green-50 text-green-800',
        'error' => 'bg-red-50 text-red-800',
        'warning' => 'bg-yellow-50 text-yellow-800',
        default => 'bg-blue-50 text-blue-800'
    };

    $iconClasses = match($type) {
        'success' => 'text-green-400',
        'error' => 'text-red-400',
        'warning' => 'text-yellow-400',
        default => 'text-blue-400'
    };

    $positionClasses = match($position) {
        'left' => 'left-0 ml-4',
        'right' => 'right-0 mr-4',
        default => 'right-0 mr-4'
    };
@endphp

<div
    x-data="{ show: false, message: '' }"
    x-show="show"
    x-on:notify.window="show = true; message = $event.detail; setTimeout(() => { show = false }, 3000)"
    class="fixed top-4 {{ $positionClasses }} z-50"
    x-transition:enter="transform ease-out duration-300 transition"
    x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
    x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
    x-transition:leave="transition ease-in duration-100"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    style="display: none;"
>
    <div class="max-w-sm w-full shadow-lg rounded-lg pointer-events-auto {{ $typeClasses }} ring-1 ring-black ring-opacity-5 overflow-hidden">
        <div class="p-4">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    @if($type === 'success')
                        <svg class="h-6 w-6 {{ $iconClasses }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    @elseif($type === 'error')
                        <svg class="h-6 w-6 {{ $iconClasses }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    @elseif($type === 'warning')
                        <svg class="h-6 w-6 {{ $iconClasses }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    @else
                        <svg class="h-6 w-6 {{ $iconClasses }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    @endif
                </div>
                <div class="ml-3 rtl:mr-3 rtl:ml-0 w-0 flex-1 pt-0.5">
                    <p class="text-sm font-medium" x-text="message"></p>
                </div>
                <div class="ml-4 rtl:mr-4 rtl:ml-0 flex-shrink-0 flex">
                    <button type="button" @click="show = false" class="inline-flex text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <span class="sr-only">{{ __('Close') }}</span>
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
