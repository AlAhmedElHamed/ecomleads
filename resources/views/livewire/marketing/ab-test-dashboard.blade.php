<div class="space-y-6">
    <!-- Metrics -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
        <x-metric-card 
            title="{{ __('Total Tests') }}" 
            value="{{ $metrics['total_tests'] }}" 
            icon="beaker" 
        />
        <x-metric-card 
            title="{{ __('Active Tests') }}" 
            value="{{ $metrics['active_tests'] }}" 
            icon="play"
            class="bg-green-50"
        />
        <x-metric-card 
            title="{{ __('Completed Tests') }}" 
            value="{{ $metrics['completed_tests'] }}" 
            icon="check-circle"
            class="bg-blue-50"
        />
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 sm:p-6 lg:p-8">
        <div class="flex flex-col sm:flex-row gap-4">
            <x-select wire:model.live="filters.status" class="sm:w-1/3">
                <option value="">{{ __('All Statuses') }}</option>
                <option value="draft">{{ __('Draft') }}</option>
                <option value="running">{{ __('Running') }}</option>
                <option value="completed">{{ __('Completed') }}</option>
                <option value="stopped">{{ __('Stopped') }}</option>
            </x-select>

            <x-select wire:model.live="filters.campaign_id" class="sm:w-1/3">
                <option value="">{{ __('All Campaigns') }}</option>
                @foreach($campaigns as $campaign)
                    <option value="{{ $campaign->id }}">{{ $campaign->name }}</option>
                @endforeach
            </x-select>

            <x-date-range-picker wire:model.live="filters.dateRange" class="sm:w-1/3" />
        </div>
    </div>

    <!-- Tests Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-4 sm:p-6 lg:p-8">
            <div class="sm:flex sm:items-center">
                <div class="sm:flex-auto">
                    <h2 class="text-xl font-semibold text-gray-900">{{ __('A/B Tests') }}</h2>
                </div>
                <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
                    <x-button wire:click="createTest">
                        {{ __('New Test') }}
                    </x-button>
                </div>
            </div>
            
            <div class="mt-8 flow-root">
                <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="inline-block min-w-full py-2 align-middle">
                        <table class="min-w-full divide-y divide-gray-300">
                            <thead>
                                <tr>
                                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900">
                                        {{ __('Name') }}
                                    </th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                        {{ __('Campaign') }}
                                    </th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                        {{ __('Metric') }}
                                    </th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                        {{ __('Status') }}
                                    </th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                        {{ __('Progress') }}
                                    </th>
                                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                        <span class="sr-only">{{ __('Actions') }}</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($tests as $test)
                                    <tr wire:key="test-{{ $test->id }}">
                                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm">
                                            <div class="font-medium text-gray-900">{{ $test->name }}</div>
                                            <div class="text-gray-500">{{ $test->variants_count }} variants</div>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                            {{ $test->campaign->name }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                            {{ ucfirst($test->metric) }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm">
                                            <x-badge :type="$this->getStatusColor($test->status)">
                                                {{ ucfirst($test->status) }}
                                            </x-badge>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm">
                                            <div class="flex items-center">
                                                <div class="w-full bg-gray-200 rounded-full h-2.5">
                                                    <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $test->progress }}%"></div>
                                                </div>
                                                <span class="ml-2 text-gray-500">{{ number_format($test->progress) }}%</span>
                                            </div>
                                        </td>
                                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                            <div class="flex justify-end gap-2">
                                                @if($test->status !== 'completed')
                                                    <x-button 
                                                        wire:click="toggleTestStatus({{ $test->id }})"
                                                        variant="{{ $test->status === 'running' ? 'warning' : 'success' }}"
                                                    >
                                                        {{ $test->status === 'running' ? __('Stop') : __('Start') }}
                                                    </x-button>
                                                @endif
                                                <x-button wire:click="editTest({{ $test->id }})">
                                                    {{ __('Edit') }}
                                                </x-button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-3 py-4 text-sm text-gray-500 text-center">
                                            {{ __('No tests found') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-6">
                {{ $tests->links() }}
            </div>
        </div>
    </div>

    <!-- Test Form Modal -->
    <x-modal name="ab-test-form" :show="false">
        <form wire:submit="saveTest" class="p-6">
            <h2 class="text-lg font-medium text-gray-900">
                {{ $editingTest?->exists ? __('Edit A/B Test') : __('Create A/B Test') }}
            </h2>

            <div class="mt-6 space-y-6">
                <div>
                    <x-label for="name" value="{{ __('Test Name') }}" />
                    <x-input id="name" wire:model="editingTest.name" class="mt-1 block w-full" type="text" />
                    <x-input-error for="editingTest.name" class="mt-2" />
                </div>

                <div>
                    <x-label for="campaign" value="{{ __('Campaign') }}" />
                    <x-select id="campaign" wire:model="editingTest.campaign_id" class="mt-1 block w-full">
                        <option value="">{{ __('Select Campaign') }}</option>
                        @foreach($campaigns as $campaign)
                            <option value="{{ $campaign->id }}">{{ $campaign->name }}</option>
                        @endforeach
                    </x-select>
                    <x-input-error for="editingTest.campaign_id" class="mt-2" />
                </div>

                <div>
                    <x-label for="metric" value="{{ __('Success Metric') }}" />
                    <x-select id="metric" wire:model="editingTest.metric" class="mt-1 block w-full">
                        <option value="">{{ __('Select Metric') }}</option>
                        <option value="clicks">{{ __('Click Rate') }}</option>
                        <option value="conversions">{{ __('Conversion Rate') }}</option>
                        <option value="engagement">{{ __('Engagement Rate') }}</option>
                    </x-select>
                    <x-input-error for="editingTest.metric" class="mt-2" />
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <x-label for="start_date" value="{{ __('Start Date') }}" />
                        <x-input id="start_date" wire:model="editingTest.start_date" class="mt-1 block w-full" type="date" />
                        <x-input-error for="editingTest.start_date" class="mt-2" />
                    </div>

                    <div>
                        <x-label for="end_date" value="{{ __('End Date') }}" />
                        <x-input id="end_date" wire:model="editingTest.end_date" class="mt-1 block w-full" type="date" />
                        <x-input-error for="editingTest.end_date" class="mt-2" />
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center">
                        <x-label value="{{ __('Variants') }}" />
                        <x-button type="button" wire:click="addVariant" size="sm">
                            {{ __('Add Variant') }}
                        </x-button>
                    </div>

                    <div class="mt-4 space-y-4">
                        @foreach($variants as $index => $variant)
                            <div wire:key="variant-{{ $index }}" class="bg-gray-50 p-4 rounded-lg">
                                <div class="flex justify-between items-start">
                                    <h4 class="text-sm font-medium text-gray-900">{{ __('Variant') }} {{ $index + 1 }}</h4>
                                    @if(count($variants) > 2)
                                        <x-button type="button" wire:click="removeVariant({{ $index }})" size="sm" variant="danger">
                                            {{ __('Remove') }}
                                        </x-button>
                                    @endif
                                </div>

                                <div class="mt-4 space-y-4">
                                    <div>
                                        <x-label for="variant-{{ $index }}-name" value="{{ __('Name') }}" />
                                        <x-input id="variant-{{ $index }}-name" wire:model="variants.{{ $index }}.name" class="mt-1 block w-full" type="text" />
                                        <x-input-error for="variants.{{ $index }}.name" class="mt-2" />
                                    </div>

                                    <div>
                                        <x-label for="variant-{{ $index }}-content" value="{{ __('Content') }}" />
                                        <x-textarea id="variant-{{ $index }}-content" wire:model="variants.{{ $index }}.content" class="mt-1 block w-full" rows="3" />
                                        <x-input-error for="variants.{{ $index }}.content" class="mt-2" />
                                    </div>

                                    <div>
                                        <x-label for="variant-{{ $index }}-traffic" value="{{ __('Traffic Percentage') }}" />
                                        <div class="mt-1 flex items-center gap-2">
                                            <x-input 
                                                id="variant-{{ $index }}-traffic" 
                                                wire:model="variants.{{ $index }}.traffic_percentage" 
                                                type="number" 
                                                min="1" 
                                                max="100" 
                                                class="block w-full" 
                                            />
                                            <span class="text-gray-500">%</span>
                                        </div>
                                        <x-input-error for="variants.{{ $index }}.traffic_percentage" class="mt-2" />
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        @error('variants')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-x-4">
                <x-button type="button" variant="secondary" x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-button>
                <x-button type="submit">
                    {{ __('Save') }}
                </x-button>
            </div>
        </form>
    </x-modal>
</div>

@push('scripts')
<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('notify', ({ type, message }) => {
            // Implement your notification system here
            console.log(type, message);
        });
    });
</script>
@endpush
