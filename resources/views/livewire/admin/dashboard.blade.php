<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-6 sm:flex sm:items-center sm:justify-between">
            <div class="flex items-center">
                <h3 class="text-2xl font-semibold text-foreground">{{ __('Admin Dashboard') }}</h3>
                <livewire:admin.dashboard.notification-center />
            </div>
            <div class="mt-3 sm:ml-4 sm:mt-0">
                <div class="flex space-x-3">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button type="button" class="inline-flex items-center rounded-md bg-card px-3 py-2 text-sm font-semibold text-foreground shadow-sm ring-1 ring-inset ring-border hover:bg-muted">
                                {{ match($dateRange) {
                                    'today' => __('Today'),
                                    '7days' => __('Last 7 Days'),
                                    '30days' => __('Last 30 Days'),
                                    '90days' => __('Last 90 Days'),
                                    'thisMonth' => __('This Month'),
                                    'lastMonth' => __('Last Month'),
                                    default => __('Last 30 Days')
                                } }}
                                @svg('heroicon-m-chevron-down', 'h-5 w-5 text-muted-foreground -mr-1 ml-1.5')
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link wire:click="$set('dateRange', 'today')" role="button">
                                {{ __('Today') }}
                            </x-dropdown-link>
                            <x-dropdown-link wire:click="$set('dateRange', '7days')" role="button">
                                {{ __('Last 7 Days') }}
                            </x-dropdown-link>
                            <x-dropdown-link wire:click="$set('dateRange', '30days')" role="button">
                                {{ __('Last 30 Days') }}
                            </x-dropdown-link>
                            <x-dropdown-link wire:click="$set('dateRange', '90days')" role="button">
                                {{ __('Last 90 Days') }}
                            </x-dropdown-link>
                            <x-dropdown-link wire:click="$set('dateRange', 'thisMonth')" role="button">
                                {{ __('This Month') }}
                            </x-dropdown-link>
                            <x-dropdown-link wire:click="$set('dateRange', 'lastMonth')" role="button">
                                {{ __('Last Month') }}
                            </x-dropdown-link>
                        </x-slot>
                    </x-dropdown>

                    <button
                        type="button"
                        wire:click="toggleCustomizeModal"
                        class="inline-flex items-center rounded-md bg-card px-3 py-2 text-sm font-semibold text-foreground shadow-sm ring-1 ring-inset ring-border hover:bg-muted"
                    >
                        @svg('heroicon-m-cog-6-tooth', '-ml-0.5 mr-1.5 h-5 w-5 text-muted-foreground')
                        {{ __('Customize') }}
                    </button>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <!-- Top Section -->
            <div class="w-full">
                @foreach($layout['top'] as $widget)
                    @if($widget === 'metrics')
                        <livewire:admin.dashboard.metrics />
                    @endif
                @endforeach
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Middle Section -->
                <div class="lg:col-span-2 space-y-6">
                    @foreach($layout['middle'] as $widget)
                        @if($widget === 'quick_actions')
                            <livewire:admin.dashboard.quick-actions />
                        @elseif($widget === 'activity_timeline')
                            <livewire:admin.dashboard.activity-timeline />
                        @endif
                    @endforeach
                </div>

                <!-- Right Section -->
                <div>
                    @foreach($layout['right'] as $widget)
                        @if($widget === 'notification_center')
                            <livewire:admin.dashboard.notification-center />
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Customize Modal -->
    <x-modal wire:model="showCustomizeModal">
        <div class="p-6">
            <div class="mb-4">
                <h2 class="text-lg font-medium text-foreground">{{ __('Customize Dashboard') }}</h2>
                <p class="mt-1 text-sm text-muted-foreground">{{ __('Drag and drop widgets to customize your dashboard layout.') }}</p>
            </div>

            <div class="space-y-4" x-data="customizeDashboard()">
                @foreach(['top', 'middle', 'right'] as $section)
                    <div>
                        <h3 class="text-sm font-medium text-foreground mb-2">{{ __(ucfirst($section) . ' Section') }}</h3>
                        <div 
                            class="bg-muted p-4 rounded-lg min-h-[100px] sortable-container" 
                            data-section="{{ $section }}"
                        >
                            <div class="space-y-2 sortable-widgets">
                                @foreach($layout[$section] ?? [] as $widget)
                                    <div 
                                        class="flex items-center justify-between bg-card p-3 rounded-md shadow-sm cursor-move"
                                        data-widget="{{ $widget }}"
                                    >
                                        <div class="flex-1">
                                            <h4 class="text-sm font-medium text-foreground">{{ $availableWidgets[$widget]['name'] }}</h4>
                                            <p class="text-xs text-muted-foreground">{{ $availableWidgets[$widget]['description'] }}</p>
                                        </div>
                                        <div class="ml-4 flex-shrink-0">
                                            @svg('heroicon-m-arrows-pointing-out', 'h-5 w-5 text-muted-foreground')
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <x-button wire:click="toggleCustomizeModal" variant="outline">
                    {{ __('Cancel') }}
                </x-button>
                <x-button wire:click="saveLayout">
                    {{ __('Save Changes') }}
                </x-button>
            </div>
        </div>
    </x-modal>

    @push('scripts')
    <script>
    function customizeDashboard() {
        return {
            init() {
                this.$nextTick(() => {
                    const containers = document.querySelectorAll('.sortable-container');
                    containers.forEach(container => {
                        const widgetsContainer = container.querySelector('.sortable-widgets');
                        if (widgetsContainer) {
                            new Sortable(widgetsContainer, {
                                group: 'widgets',
                                animation: 150,
                                ghostClass: 'opacity-50',
                                dragClass: 'bg-primary/5',
                                handle: '.cursor-move',
                                onEnd: (evt) => {
                                    const widget = evt.item.dataset.widget;
                                    const newSection = evt.to.closest('.sortable-container').dataset.section;
                                    const newIndex = [...evt.to.children].indexOf(evt.item);
                                    @this.call('handleWidgetMove', widget, newSection, newIndex);
                                }
                            });
                        }
                    });
                });
            }
        }
    }
    </script>
    @endpush
