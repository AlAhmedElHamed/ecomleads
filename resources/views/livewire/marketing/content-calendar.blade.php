<div class="space-y-6">
    <!-- Metrics -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
        <x-metric-card 
            title="{{ __('Scheduled') }}" 
            value="{{ $metrics['total_scheduled'] }}" 
            icon="clock" 
            class="bg-blue-50"
        />
        <x-metric-card 
            title="{{ __('Published') }}" 
            value="{{ $metrics['total_published'] }}" 
            icon="check-circle"
            class="bg-green-50"
        />
        <x-metric-card 
            title="{{ __('Failed') }}" 
            value="{{ $metrics['total_failed'] }}" 
            icon="exclamation-circle"
            class="bg-red-50"
        />
    </div>

    <!-- Calendar Header -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-4 sm:p-6 lg:p-8">
            <div class="md:flex md:items-center md:justify-between">
                <div class="flex items-center">
                    <h2 class="text-xl font-semibold text-gray-900">{{ $currentMonth }}</h2>
                    <div class="ml-6 flex items-center space-x-4">
                        <x-button wire:click="previousPeriod" size="sm" variant="secondary">
                            <x-icon name="chevron-left" class="w-5 h-5" />
                        </x-button>
                        <x-button wire:click="today" size="sm" variant="secondary">
                            {{ __('Today') }}
                        </x-button>
                        <x-button wire:click="nextPeriod" size="sm" variant="secondary">
                            <x-icon name="chevron-right" class="w-5 h-5" />
                        </x-button>
                    </div>
                </div>
                <div class="mt-4 flex space-x-4 md:mt-0">
                    <x-select wire:model.live="view" class="w-32">
                        <option value="month">{{ __('Month') }}</option>
                        <option value="week">{{ __('Week') }}</option>
                    </x-select>
                    <x-select wire:model.live="filters.campaign_id">
                        <option value="">{{ __('All Campaigns') }}</option>
                        @foreach($campaigns as $campaign)
                            <option value="{{ $campaign->id }}">{{ $campaign->name }}</option>
                        @endforeach
                    </x-select>
                    <x-select wire:model.live="filters.platform">
                        <option value="">{{ __('All Platforms') }}</option>
                        <option value="facebook">{{ __('Facebook') }}</option>
                        <option value="instagram">{{ __('Instagram') }}</option>
                        <option value="tiktok">{{ __('TikTok') }}</option>
                    </x-select>
                </div>
            </div>

            <!-- Calendar Grid -->
            <div class="mt-6">
                <div class="grid grid-cols-7 gap-px rounded-lg bg-gray-200 text-center text-xs font-semibold leading-6 text-gray-700">
                    <div class="bg-white py-2">{{ __('Sun') }}</div>
                    <div class="bg-white py-2">{{ __('Mon') }}</div>
                    <div class="bg-white py-2">{{ __('Tue') }}</div>
                    <div class="bg-white py-2">{{ __('Wed') }}</div>
                    <div class="bg-white py-2">{{ __('Thu') }}</div>
                    <div class="bg-white py-2">{{ __('Fri') }}</div>
                    <div class="bg-white py-2">{{ __('Sat') }}</div>
                </div>
                <div class="grid grid-cols-7 gap-px bg-gray-200">
                    @foreach($days as $day)
                        <div class="min-h-[120px] bg-white p-2 {{ !$day['isCurrentMonth'] ? 'bg-gray-50' : '' }}">
                            <div class="flex items-center justify-between">
                                <span class="text-sm {{ $day['isToday'] ? 'rounded-full bg-blue-600 text-white w-7 h-7 flex items-center justify-center' : '' }}">
                                    {{ \Carbon\Carbon::parse($day['date'])->format('j') }}
                                </span>
                                <x-button 
                                    wire:click="createSchedule('{{ $day['date'] }}')" 
                                    size="xs" 
                                    variant="secondary"
                                >
                                    <x-icon name="plus" class="w-4 h-4" />
                                </x-button>
                            </div>
                            <div class="mt-2 space-y-1">
                                @foreach($day['schedules'] as $schedule)
                                    <div 
                                        wire:key="schedule-{{ $schedule->id }}"
                                        class="group relative rounded-lg px-2 py-1 text-xs {{ $this->getScheduleColor($schedule->status) }}"
                                    >
                                        <div class="flex items-center justify-between">
                                            <span class="font-medium truncate">{{ $schedule->creative->name }}</span>
                                            <div class="hidden group-hover:flex items-center space-x-1">
                                                <button wire:click="editSchedule({{ $schedule->id }})" class="text-gray-600 hover:text-gray-900">
                                                    <x-icon name="pencil" class="w-3 h-3" />
                                                </button>
                                                <button wire:click="deleteSchedule({{ $schedule->id }})" class="text-red-600 hover:text-red-900">
                                                    <x-icon name="trash" class="w-3 h-3" />
                                                </button>
                                            </div>
                                        </div>
                                        <div class="text-gray-500">
                                            {{ \Carbon\Carbon::parse($schedule->scheduled_at)->format('H:i') }}
                                            · {{ ucfirst($schedule->platform) }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Schedule Form Modal -->
    <x-modal name="schedule-form" :show="false">
        <form wire:submit="saveSchedule" class="p-6">
            <h2 class="text-lg font-medium text-gray-900">
                {{ $editingSchedule?->exists ? __('Edit Schedule') : __('Create Schedule') }}
            </h2>

            <div class="mt-6 space-y-6">
                <div>
                    <x-label for="campaign" value="{{ __('Campaign') }}" />
                    <x-select id="campaign" wire:model="editingSchedule.campaign_id" class="mt-1 block w-full">
                        <option value="">{{ __('Select Campaign') }}</option>
                        @foreach($campaigns as $campaign)
                            <option value="{{ $campaign->id }}">{{ $campaign->name }}</option>
                        @endforeach
                    </x-select>
                    <x-input-error for="editingSchedule.campaign_id" class="mt-2" />
                </div>

                <div>
                    <x-label for="creative" value="{{ __('Creative') }}" />
                    <x-select id="creative" wire:model="editingSchedule.creative_id" class="mt-1 block w-full">
                        <option value="">{{ __('Select Creative') }}</option>
                        @foreach($creatives as $creative)
                            <option value="{{ $creative->id }}">{{ $creative->name }} ({{ ucfirst($creative->type) }})</option>
                        @endforeach
                    </x-select>
                    <x-input-error for="editingSchedule.creative_id" class="mt-2" />
                </div>

                <div>
                    <x-label for="platform" value="{{ __('Platform') }}" />
                    <x-select id="platform" wire:model="editingSchedule.platform" class="mt-1 block w-full">
                        <option value="">{{ __('Select Platform') }}</option>
                        <option value="facebook">{{ __('Facebook') }}</option>
                        <option value="instagram">{{ __('Instagram') }}</option>
                        <option value="tiktok">{{ __('TikTok') }}</option>
                    </x-select>
                    <x-input-error for="editingSchedule.platform" class="mt-2" />
                </div>

                <div>
                    <x-label for="scheduled_at" value="{{ __('Schedule Date & Time') }}" />
                    <x-input 
                        id="scheduled_at" 
                        wire:model="editingSchedule.scheduled_at" 
                        class="mt-1 block w-full" 
                        type="datetime-local" 
                    />
                    <x-input-error for="editingSchedule.scheduled_at" class="mt-2" />
                </div>

                @if($editingSchedule?->exists)
                    <div>
                        <x-label for="status" value="{{ __('Status') }}" />
                        <x-select id="status" wire:model="editingSchedule.status" class="mt-1 block w-full">
                            <option value="scheduled">{{ __('Scheduled') }}</option>
                            <option value="published">{{ __('Published') }}</option>
                            <option value="failed">{{ __('Failed') }}</option>
                        </x-select>
                        <x-input-error for="editingSchedule.status" class="mt-2" />
                    </div>
                @endif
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
