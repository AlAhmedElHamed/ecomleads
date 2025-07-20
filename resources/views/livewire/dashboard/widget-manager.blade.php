<div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
     x-data="{ 
        draggedWidget: null,
        isDragging: false,
        createModal: false,
        editModal: false,
        initialize() {
            new Sortable(this.$refs.widgetGrid, {
                animation: 150,
                ghostClass: 'opacity-50',
                onEnd: (evt) => {
                    const positions = Array.from(this.$refs.widgetGrid.children).map((el, index) => ({
                        id: el.dataset.widgetId,
                        position: index
                    }));
                    @this.updateWidgetOrder(positions);
                }
            });
        }
     }"
     x-init="initialize">

    <!-- Mobile-optimized header -->
    <div class="mb-6 md:mb-8 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                Dashboard Widgets
            </h2>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Customize your dashboard with widgets
            </p>
        </div>
        <button type="button"
                @click="createModal = true"
                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            Add Widget
        </button>
    </div>

    <!-- Widget Grid -->
    <div x-ref="widgetGrid" 
         class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($widgets as $widget)
            <div class="relative group" 
                 data-widget-id="{{ $widget->id }}"
                 :class="{
                    'col-span-1': @js($widget->size === 'small'),
                    'col-span-2': @js($widget->size === 'medium'),
                    'col-span-2 row-span-2': @js($widget->size === 'large')
                 }">
                <div class="h-full bg-white dark:bg-gray-800 shadow-sm rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <!-- Widget Header -->
                    <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
                        <h3 class="text-sm font-medium text-gray-900 dark:text-white">{{ $widget->name }}</h3>
                        <div class="flex items-center space-x-2">
                            <button type="button"
                                    wire:click="refreshWidget({{ $widget->id }})"
                                    class="text-gray-400 hover:text-gray-500">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                            </button>
                            <button type="button"
                                    wire:click="editWidget({{ $widget->id }})"
                                    class="text-gray-400 hover:text-gray-500">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </button>
                            <button type="button"
                                    wire:click="deleteWidget({{ $widget->id }})"
                                    class="text-gray-400 hover:text-red-500">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Widget Content -->
                    <div class="p-4">
                        @switch($widget->type)
                            @case('chart')
                                <div class="h-64">
                                    <canvas x-data="{ 
                                        chart: null,
                                        init() {
                                            this.chart = new Chart(this.$el, @js($widget->data));
                                        }
                                    }"
                                    x-init="init"></canvas>
                                </div>
                                @break

                            @case('metric')
                                <div class="text-center">
                                    <div class="text-3xl font-bold text-gray-900 dark:text-white">
                                        {{ $widget->data['value'] }}
                                    </div>
                                    @if($widget->data['trend'])
                                        <div class="mt-2 flex justify-center items-center">
                                            @if($widget->data['value'] > $widget->data['previous_value'])
                                                <svg class="h-4 w-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                                </svg>
                                            @else
                                                <svg class="h-4 w-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0v-8m0 8l-8-8-4 4-6-6" />
                                                </svg>
                                            @endif
                                            <span class="ml-1 text-sm text-gray-500">vs previous period</span>
                                        </div>
                                    @endif
                                </div>
                                @break

                            @case('list')
                                <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($widget->data['items'] as $item)
                                        <li class="py-3">
                                            <div class="flex items-center space-x-4">
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-sm font-medium text-gray-900 dark:text-white truncate">
                                                        {{ $item->title }}
                                                    </p>
                                                    <p class="text-sm text-gray-500 dark:text-gray-400 truncate">
                                                        {{ $item->description }}
                                                    </p>
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                                @break

                            @case('table')
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                        <thead>
                                            <tr>
                                                @foreach($widget->data['columns'] as $column)
                                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                                        {{ $column['label'] }}
                                                    </th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                            @foreach($widget->data['rows'] as $row)
                                                <tr>
                                                    @foreach($widget->data['columns'] as $column)
                                                        <td class="px-3 py-2 text-sm text-gray-500 dark:text-gray-400">
                                                            {{ $row->{$column['field']} }}
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @break

                            @case('status')
                                <div class="text-center">
                                    <div class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @switch($widget->data['status'])
                                            @case('success')
                                                bg-green-100 text-green-800
                                                @break
                                            @case('warning')
                                                bg-yellow-100 text-yellow-800
                                                @break
                                            @case('error')
                                                bg-red-100 text-red-800
                                                @break
                                            @default
                                                bg-gray-100 text-gray-800
                                        @endswitch
                                    ">
                                        {{ $widget->data['status'] }}
                                    </div>
                                    <div class="mt-2 text-xs text-gray-500">
                                        Last updated: {{ $widget->data['last_updated'] }}
                                    </div>
                                </div>
                                @break
                        @endswitch
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Create Widget Modal -->
    <div x-show="createModal"
         class="fixed inset-0 z-10 overflow-y-auto"
         x-cloak>
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                 x-show="createModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="createModal = false"></div>

            <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6"
                 x-show="createModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">
                        Create Widget
                    </h3>
                    <form wire:submit.prevent="createWidget" class="mt-6 space-y-6">
                        @include('livewire.dashboard.widget-form')
                        
                        <div class="mt-6 flex justify-end space-x-3">
                            <button type="button"
                                    @click="createModal = false"
                                    class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:hover:bg-gray-600">
                                Cancel
                            </button>
                            <button type="submit"
                                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Create Widget
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Widget Modal -->
    <div x-show="$wire.showEditModal"
         class="fixed inset-0 z-10 overflow-y-auto"
         x-cloak>
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                 x-show="$wire.showEditModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="$wire.showEditModal = false"></div>

            <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6"
                 x-show="$wire.showEditModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">
                        Edit Widget
                    </h3>
                    <form wire:submit.prevent="updateWidget" class="mt-6 space-y-6">
                        @include('livewire.dashboard.widget-form')
                        
                        <div class="mt-6 flex justify-end space-x-3">
                            <button type="button"
                                    @click="$wire.showEditModal = false"
                                    class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:hover:bg-gray-600">
                                Cancel
                            </button>
                            <button type="submit"
                                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Update Widget
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
