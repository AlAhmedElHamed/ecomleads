<div>
    <div class="p-4 sm:p-6 lg:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
        <div class="max-w-xl">
            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                {{ __('Theme Settings') }}
            </h2>

            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                {{ __('Customize your dashboard appearance and layout preferences.') }}
            </p>
        </div>

        <div class="mt-6 max-w-xl">
            <div class="space-y-6">
                <!-- Theme Selection -->
                <div>
                    <h3 class="text-sm font-medium text-gray-900 dark:text-gray-100">
                        {{ __('Color Theme') }}
                    </h3>

                    <div class="mt-4 grid grid-cols-2 gap-4">
                        @foreach ($availableThemes as $themeKey => $theme)
                            <button
                                wire:click="updateTheme('{{ $themeKey }}')"
                                class="relative rounded-lg p-3 ring-2 hover:ring-primary-500 {{ $currentTheme === $themeKey ? 'ring-primary-500' : 'ring-transparent' }}"
                            >
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ $theme['name'] }}
                                    </span>
                                    @if ($currentTheme === $themeKey)
                                        <svg class="h-5 w-5 text-primary-500" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                    @endif
                                </div>
                                <div class="mt-3 flex space-x-2">
                                    @foreach (['primary', 'secondary', 'success', 'danger', 'warning'] as $color)
                                        <div class="h-6 w-6 rounded-full" style="background-color: {{ $theme['colors'][$color] }}"></div>
                                    @endforeach
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Dashboard Layout -->
                <div>
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-medium text-gray-900 dark:text-gray-100">
                            {{ __('Dashboard Layout') }}
                        </h3>
                        <button
                            wire:click="$toggle('showCustomizeModal')"
                            class="text-sm text-primary-600 hover:text-primary-500 dark:text-primary-400"
                        >
                            {{ __('Customize') }}
                        </button>
                    </div>

                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($dashboardLayout as $widget)
                            @if($widget['visible'])
                                <div class="relative rounded-lg border border-gray-200 dark:border-gray-700 p-4">
                                    <h4 class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ $customizableWidgets[$widget['id']]['title'] }}
                                    </h4>
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                        {{ $customizableWidgets[$widget['id']]['description'] }}
                                    </p>
                                    @if($customizableWidgets[$widget['id']]['removable'])
                                        <button
                                            wire:click="toggleWidget('{{ $widget['id'] }}')"
                                            class="absolute top-2 right-2 text-gray-400 hover:text-gray-500 dark:text-gray-500 dark:hover:text-gray-400"
                                        >
                                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Customize Modal -->
    <div
        x-data="{ show: @entangle('showCustomizeModal') }"
        x-show="show"
        x-cloak
        class="fixed inset-0 z-50 overflow-y-auto"
        aria-labelledby="modal-title"
        role="dialog"
        aria-modal="true"
    >
        <div class="flex min-h-screen items-end justify-center px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div
                x-show="show"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                aria-hidden="true"
            ></div>

            <span class="hidden sm:inline-block sm:h-screen sm:align-middle" aria-hidden="true">&#8203;</span>

            <div
                x-show="show"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                class="relative inline-block transform overflow-hidden rounded-lg bg-white dark:bg-gray-800 px-4 pt-5 pb-4 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6"
            >
                <div>
                    <div class="mt-3 sm:mt-5">
                        <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100" id="modal-title">
                            {{ __('Customize Dashboard Layout') }}
                        </h3>
                        <div class="mt-4">
                            <div class="space-y-4">
                                @foreach ($customizableWidgets as $id => $widget)
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h4 class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                                {{ $widget['title'] }}
                                            </h4>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ $widget['description'] }}
                                            </p>
                                        </div>
                                        <div class="flex items-center space-x-4">
                                            @if($widget['removable'])
                                                <button
                                                    wire:click="toggleWidget('{{ $id }}')"
                                                    class="text-sm text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-100"
                                                >
                                                    {{ collect($dashboardLayout)->firstWhere('id', $id)['visible'] ? __('Hide') : __('Show') }}
                                                </button>
                                            @endif
                                            <select
                                                wire:change="updateWidgetPosition('{{ $id }}', $event.target.value)"
                                                class="block w-20 rounded-md border-gray-300 dark:border-gray-700 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm dark:bg-gray-700"
                                            >
                                                @for ($i = 1; $i <= count($customizableWidgets); $i++)
                                                    <option
                                                        value="{{ $i }}"
                                                        {{ collect($dashboardLayout)->firstWhere('id', $id)['position'] === $i ? 'selected' : '' }}
                                                    >
                                                        {{ $i }}
                                                    </option>
                                                @endfor
                                            </select>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-5 sm:mt-6">
                    <button
                        wire:click="$toggle('showCustomizeModal')"
                        class="inline-flex w-full justify-center rounded-md border border-transparent bg-primary-600 px-4 py-2 text-base font-medium text-white shadow-sm hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 sm:text-sm"
                    >
                        {{ __('Done') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
