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
            @foreach($layout['top'] as $widget)
                @if($widget === 'metrics')
                    <livewire:admin.dashboard.metrics />
                @endif
            @endforeach

            <!-- Middle Section -->
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                @foreach($layout['middle'] as $widget)
                    @if($widget === 'quick_actions')
                        <livewire:admin.dashboard.quick-actions />
                    @elseif($widget === 'activity_timeline')
                        <livewire:admin.dashboard.activity-timeline />
                    @endif
                @endforeach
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

            <div class="space-y-4">
                @foreach(['top', 'middle', 'right'] as $section)
                    <div>
                        <h3 class="text-sm font-medium text-foreground mb-2">{{ __(ucfirst($section) . ' Section') }}</h3>
                        <div class="bg-muted p-4 rounded-lg min-h-[100px]">
                            <div class="space-y-2">
                                @foreach($layout[$section] ?? [] as $widget)
                                    <div class="flex items-center justify-between bg-card p-3 rounded-md shadow-sm">
                                        <div>
                                            <h4 class="text-sm font-medium text-foreground">{{ $availableWidgets[$widget]['name'] }}</h4>
                                            <p class="text-xs text-muted-foreground">{{ $availableWidgets[$widget]['description'] }}</p>
                                        </div>
                                        <button type="button" class="text-muted-foreground hover:text-foreground">
                                            @svg('heroicon-m-arrows-pointing-out', 'h-5 w-5')
                                        </button>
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
                <x-button wire:click="updateLayout">
                    {{ __('Save Changes') }}
                </x-button>
            </div>
        </div>
    </x-modal>
</div>

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('dashboard', () => ({
            init() {
                this.$wire.on('refreshDashboard', () => {
                    this.$wire.$refresh();
                });
            }
        }));
    });
</script>
@endpush
