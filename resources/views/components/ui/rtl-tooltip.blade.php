@props([
    'content' => '',
    'position' => app()->getLocale() === 'ar' ? 'left' : 'right',
    'color' => 'dark',
    'size' => 'md'
])

@php
    $baseClasses = 'absolute z-10 inline-block px-3 py-2 text-sm font-medium rounded-lg shadow-sm tooltip';
    
    $positions = [
        'top' => 'bottom-full left-1/2 mb-2 -translate-x-1/2',
        'right' => 'left-full top-1/2 ml-2 -translate-y-1/2',
        'bottom' => 'top-full left-1/2 mt-2 -translate-x-1/2',
        'left' => 'right-full top-1/2 mr-2 -translate-y-1/2',
    ];
    
    $arrows = [
        'top' => 'bottom-[-4px] left-1/2 -ml-1 border-t-[4px] border-x-[4px] border-x-transparent',
        'right' => 'left-[-4px] top-1/2 -mt-1 border-r-[4px] border-y-[4px] border-y-transparent',
        'bottom' => 'top-[-4px] left-1/2 -ml-1 border-b-[4px] border-x-[4px] border-x-transparent',
        'left' => 'right-[-4px] top-1/2 -mt-1 border-l-[4px] border-y-[4px] border-y-transparent',
    ];
    
    $colors = [
        'dark' => 'bg-gray-900 text-white',
        'light' => 'bg-white text-gray-900 border border-gray-200',
        'primary' => 'bg-primary-600 text-white',
        'success' => 'bg-green-600 text-white',
        'warning' => 'bg-yellow-500 text-white',
        'error' => 'bg-red-600 text-white',
    ];
    
    $arrowColors = [
        'dark' => 'border-gray-900',
        'light' => 'border-gray-200',
        'primary' => 'border-primary-600',
        'success' => 'border-green-600',
        'warning' => 'border-yellow-500',
        'error' => 'border-red-600',
    ];
    
    $sizes = [
        'sm' => 'text-xs px-2 py-1',
        'md' => 'text-sm px-3 py-2',
        'lg' => 'text-base px-4 py-3',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'relative inline-block']) }} x-data="{ show: false }">
    {{-- Trigger --}}
    <div @mouseenter="show = true" @mouseleave="show = false" @focus="show = true" @blur="show = false">
        {{ $slot }}
    </div>

    {{-- Tooltip --}}
    <div x-show="show"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="{{ $baseClasses }} {{ $positions[$position] }} {{ $colors[$color] }} {{ $sizes[$size] }}"
         x-cloak
         role="tooltip">
        {{-- Arrow --}}
        <div class="tooltip-arrow absolute w-2 h-2 {{ $arrows[$position] }} {{ $arrowColors[$color] }}"></div>
        
        {{-- Content --}}
        {{ $content }}
    </div>
</div>

@once
    @push('styles')
        <style>
            [x-cloak] {
                display: none !important;
            }

            .tooltip {
                word-wrap: break-word;
                max-width: 200px;
            }

            /* RTL Specific Styles */
            .rtl .tooltip {
                text-align: right;
            }

            /* RTL Position Adjustments */
            html[dir="rtl"] .tooltip[data-position="right"] {
                right: 100%;
                left: auto;
                margin-right: 0.5rem;
                margin-left: 0;
            }

            html[dir="rtl"] .tooltip[data-position="left"] {
                left: 100%;
                right: auto;
                margin-left: 0.5rem;
                margin-right: 0;
            }

            /* RTL Arrow Adjustments */
            html[dir="rtl"] .tooltip-arrow[data-position="right"] {
                right: -4px;
                left: auto;
                border-left-color: currentColor;
                border-right-color: transparent;
            }

            html[dir="rtl"] .tooltip-arrow[data-position="left"] {
                left: -4px;
                right: auto;
                border-right-color: currentColor;
                border-left-color: transparent;
            }
        </style>
    @endpush
@endonce
