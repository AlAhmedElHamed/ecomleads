<x-dialog-modal wire:model.live="showCustomizeModal">
    <x-slot name="title">
        {{ __('Customize Dashboard') }}
    </x-slot>

    <x-slot name="content">
        <div class="space-y-6">
            <!-- Date Range -->
            <div>
                <x-label for="dateRange" value="{{ __('Date Range') }}" />
                <select
                    id="dateRange"
                    wire:model.live="dateRange"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                >
                    <option value="today">{{ __('Today') }}</option>
                    <option value="7days">{{ __('Last 7 Days') }}</option>
                    <option value="30days">{{ __('Last 30 Days') }}</option>
                    <option value="90days">{{ __('Last 90 Days') }}</option>
                    <option value="thisMonth">{{ __('This Month') }}</option>
                    <option value="lastMonth">{{ __('Last Month') }}</option>
                </select>
            </div>

            <!-- Auto Refresh -->
            <div>
                <x-label for="refreshInterval" value="{{ __('Auto Refresh Interval') }}" />
                <select
                    id="refreshInterval"
                    wire:model.live="refreshInterval"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                >
                    <option value="0">{{ __('Manual Refresh') }}</option>
                    <option value="30">{{ __('Every 30 seconds') }}</option>
                    <option value="60">{{ __('Every minute') }}</option>
                    <option value="300">{{ __('Every 5 minutes') }}</option>
                    <option value="600">{{ __('Every 10 minutes') }}</option>
                </select>
            </div>

            <!-- Widget Layout -->
            <div>
                <x-label value="{{ __('Widget Layout') }}" />
                <div class="mt-4 space-y-4">
                    <!-- Top Section -->
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">{{ __('Top Section (Full Width)') }}</h4>
                        <div class="mt-2 grid grid-cols-2 gap-4">
                            @foreach($availableWidgets as $id => $widget)
                                @if($widget['width'] === 'full')
                                    <label class="relative flex cursor-pointer rounded-lg border bg-white p-4 shadow-sm focus:outline-none">
                                        <input
                                            type="checkbox"
                                            value="{{ $id }}"
                                            wire:model.live="layout.top"
                                            class="sr-only"
                                            aria-labelledby="widget-{{ $id }}-label"
                                        >
                                        <span class="flex flex-1">
                                            <span class="flex flex-col">
                                                <span id="widget-{{ $id }}-label" class="block text-sm font-medium text-gray-900">
                                                    {{ $widget['name'] }}
                                                </span>
                                                <span class="mt-1 flex items-center text-sm text-gray-500">
                                                    {{ $widget['description'] }}
                                                </span>
                                            </span>
                                        </span>
                                        <svg class="h-5 w-5 text-indigo-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                                        </svg>
                                        <span class="pointer-events-none absolute -inset-px rounded-lg border-2" aria-hidden="true"></span>
                                    </label>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <!-- Left Section -->
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">{{ __('Left Section (Half Width)') }}</h4>
                        <div class="mt-2 grid grid-cols-2 gap-4">
                            @foreach($availableWidgets as $id => $widget)
                                @if($widget['width'] === 'half')
                                    <label class="relative flex cursor-pointer rounded-lg border bg-white p-4 shadow-sm focus:outline-none">
                                        <input
                                            type="checkbox"
                                            value="{{ $id }}"
                                            wire:model.live="layout.left"
                                            class="sr-only"
                                            aria-labelledby="widget-{{ $id }}-label"
                                        >
                                        <span class="flex flex-1">
                                            <span class="flex flex-col">
                                                <span id="widget-{{ $id }}-label" class="block text-sm font-medium text-gray-900">
                                                    {{ $widget['name'] }}
                                                </span>
                                                <span class="mt-1 flex items-center text-sm text-gray-500">
                                                    {{ $widget['description'] }}
                                                </span>
                                            </span>
                                        </span>
                                        <svg class="h-5 w-5 text-indigo-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                                        </svg>
                                        <span class="pointer-events-none absolute -inset-px rounded-lg border-2" aria-hidden="true"></span>
                                    </label>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <!-- Right Section -->
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">{{ __('Right Section (Half Width)') }}</h4>
                        <div class="mt-2 grid grid-cols-2 gap-4">
                            @foreach($availableWidgets as $id => $widget)
                                @if($widget['width'] === 'half')
                                    <label class="relative flex cursor-pointer rounded-lg border bg-white p-4 shadow-sm focus:outline-none">
                                        <input
                                            type="checkbox"
                                            value="{{ $id }}"
                                            wire:model.live="layout.right"
                                            class="sr-only"
                                            aria-labelledby="widget-{{ $id }}-label"
                                        >
                                        <span class="flex flex-1">
                                            <span class="flex flex-col">
                                                <span id="widget-{{ $id }}-label" class="block text-sm font-medium text-gray-900">
                                                    {{ $widget['name'] }}
                                                </span>
                                                <span class="mt-1 flex items-center text-sm text-gray-500">
                                                    {{ $widget['description'] }}
                                                </span>
                                            </span>
                                        </span>
                                        <svg class="h-5 w-5 text-indigo-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                                        </svg>
                                        <span class="pointer-events-none absolute -inset-px rounded-lg border-2" aria-hidden="true"></span>
                                    </label>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    <x-slot name="footer">
        <x-secondary-button wire:click="$set('showCustomizeModal', false)" wire:loading.attr="disabled">
            {{ __('Cancel') }}
        </x-secondary-button>

        <x-button class="ml-3" wire:click="updateLayout(layout)" wire:loading.attr="disabled">
            {{ __('Save Changes') }}
        </x-button>
    </x-slot>
</x-dialog-modal>
