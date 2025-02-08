<div class="space-y-6">
    <!-- Metrics -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
        <x-metric-card 
            title="{{ __('Total Creatives') }}" 
            value="{{ $metrics['total_creatives'] }}" 
            icon="photograph" 
        />
        <x-metric-card 
            title="{{ __('Active Creatives') }}" 
            value="{{ $metrics['active_creatives'] }}" 
            icon="check-circle"
            class="bg-green-50"
        />
        <x-metric-card 
            title="{{ __('Draft Creatives') }}" 
            value="{{ $metrics['draft_creatives'] }}" 
            icon="pencil"
            class="bg-yellow-50"
        />
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 sm:p-6 lg:p-8">
        <div class="space-y-4">
            <div class="flex flex-col sm:flex-row gap-4">
                <x-input 
                    wire:model.live.debounce.300ms="filters.search" 
                    type="search" 
                    placeholder="{{ __('Search creatives...') }}"
                    class="sm:w-1/3"
                />

                <x-select wire:model.live="filters.campaign_id" class="sm:w-1/3">
                    <option value="">{{ __('All Campaigns') }}</option>
                    @foreach($campaigns as $campaign)
                        <option value="{{ $campaign->id }}">{{ $campaign->name }}</option>
                    @endforeach
                </x-select>

                <x-select wire:model.live="filters.template_id" class="sm:w-1/3">
                    <option value="">{{ __('All Templates') }}</option>
                    @foreach($templates as $template)
                        <option value="{{ $template->id }}">{{ $template->name }}</option>
                    @endforeach
                </x-select>
            </div>

            <div class="flex flex-col sm:flex-row gap-4">
                <x-select wire:model.live="filters.type" class="sm:w-1/2">
                    <option value="">{{ __('All Types') }}</option>
                    <option value="image">{{ __('Image') }}</option>
                    <option value="video">{{ __('Video') }}</option>
                    <option value="carousel">{{ __('Carousel') }}</option>
                </x-select>

                <x-select wire:model.live="filters.status" class="sm:w-1/2">
                    <option value="">{{ __('All Statuses') }}</option>
                    <option value="draft">{{ __('Draft') }}</option>
                    <option value="active">{{ __('Active') }}</option>
                    <option value="archived">{{ __('Archived') }}</option>
                </x-select>
            </div>
        </div>
    </div>

    <!-- Creatives Grid -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-4 sm:p-6 lg:p-8">
            <div class="sm:flex sm:items-center">
                <div class="sm:flex-auto">
                    <h2 class="text-xl font-semibold text-gray-900">{{ __('Creatives') }}</h2>
                </div>
                <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
                    <x-button wire:click="createCreative">
                        {{ __('New Creative') }}
                    </x-button>
                </div>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @forelse($creatives as $creative)
                    <div wire:key="creative-{{ $creative->id }}" class="relative group">
                        <div class="aspect-w-16 aspect-h-9 rounded-lg bg-gray-100 overflow-hidden">
                            @if($creative->type === 'image')
                                <img 
                                    src="{{ Storage::url($creative->content['file']) }}" 
                                    alt="{{ $creative->name }}"
                                    class="object-cover"
                                >
                            @elseif($creative->type === 'video')
                                <video 
                                    src="{{ Storage::url($creative->content['file']) }}"
                                    class="object-cover"
                                    controls
                                ></video>
                            @else
                                <div class="flex items-center justify-center h-full">
                                    <x-icon name="photograph" class="w-12 h-12 text-gray-400" />
                                </div>
                            @endif

                            <!-- Overlay -->
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-opacity">
                                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100">
                                    <div class="space-x-2">
                                        <x-button wire:click="editCreative({{ $creative->id }})" size="sm">
                                            {{ __('Edit') }}
                                        </x-button>
                                        <x-button wire:click="duplicateCreative({{ $creative->id }})" size="sm" variant="secondary">
                                            {{ __('Duplicate') }}
                                        </x-button>
                                        @if($creative->status !== 'archived')
                                            <x-button wire:click="archiveCreative({{ $creative->id }})" size="sm" variant="danger">
                                                {{ __('Archive') }}
                                            </x-button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-2">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h3 class="text-sm font-medium text-gray-900">{{ $creative->name }}</h3>
                                    <p class="text-sm text-gray-500">{{ $creative->campaign?->name }}</p>
                                </div>
                                <x-badge :type="$creative->status">
                                    {{ ucfirst($creative->status) }}
                                </x-badge>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">
                                {{ $creative->created_at->format('M d, Y') }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <div class="text-center py-12">
                            <x-icon name="photograph" class="mx-auto h-12 w-12 text-gray-400" />
                            <h3 class="mt-2 text-sm font-medium text-gray-900">{{ __('No creatives') }}</h3>
                            <p class="mt-1 text-sm text-gray-500">{{ __('Get started by creating a new creative.') }}</p>
                            <div class="mt-6">
                                <x-button wire:click="createCreative">
                                    {{ __('New Creative') }}
                                </x-button>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $creatives->links() }}
            </div>
        </div>
    </div>

    <!-- Creative Form Modal -->
    <x-modal name="creative-form" :show="false" max-width="2xl">
        <form wire:submit="saveCreative" class="p-6">
            <h2 class="text-lg font-medium text-gray-900">
                {{ $editingCreative?->exists ? __('Edit Creative') : __('Create Creative') }}
            </h2>

            <div class="mt-6 space-y-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <x-label for="name" value="{{ __('Name') }}" />
                        <x-input id="name" wire:model="editingCreative.name" class="mt-1 block w-full" type="text" />
                        <x-input-error for="editingCreative.name" class="mt-2" />
                    </div>

                    <div>
                        <x-label for="type" value="{{ __('Type') }}" />
                        <x-select id="type" wire:model="editingCreative.type" class="mt-1 block w-full">
                            <option value="">{{ __('Select Type') }}</option>
                            <option value="image">{{ __('Image') }}</option>
                            <option value="video">{{ __('Video') }}</option>
                            <option value="carousel">{{ __('Carousel') }}</option>
                        </x-select>
                        <x-input-error for="editingCreative.type" class="mt-2" />
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <x-label for="campaign" value="{{ __('Campaign') }}" />
                        <x-select id="campaign" wire:model="editingCreative.campaign_id" class="mt-1 block w-full">
                            <option value="">{{ __('Select Campaign') }}</option>
                            @foreach($campaigns as $campaign)
                                <option value="{{ $campaign->id }}">{{ $campaign->name }}</option>
                            @endforeach
                        </x-select>
                        <x-input-error for="editingCreative.campaign_id" class="mt-2" />
                    </div>

                    <div>
                        <x-label for="template" value="{{ __('Template') }}" />
                        <x-select id="template" wire:model="editingCreative.template_id" class="mt-1 block w-full">
                            <option value="">{{ __('Select Template') }}</option>
                            @foreach($templates as $template)
                                <option value="{{ $template->id }}">{{ $template->name }}</option>
                            @endforeach
                        </x-select>
                        <x-input-error for="editingCreative.template_id" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-label for="status" value="{{ __('Status') }}" />
                    <x-select id="status" wire:model="editingCreative.status" class="mt-1 block w-full">
                        <option value="draft">{{ __('Draft') }}</option>
                        <option value="active">{{ __('Active') }}</option>
                        <option value="archived">{{ __('Archived') }}</option>
                    </x-select>
                    <x-input-error for="editingCreative.status" class="mt-2" />
                </div>

                <div>
                    <x-label for="file" value="{{ __('File') }}" />
                    <div class="mt-1 flex items-center">
                        <input 
                            type="file" 
                            wire:model="uploadedFile" 
                            class="block w-full text-sm text-gray-500
                                file:mr-4 file:py-2 file:px-4
                                file:rounded-full file:border-0
                                file:text-sm file:font-semibold
                                file:bg-blue-50 file:text-blue-700
                                hover:file:bg-blue-100"
                        />
                    </div>
                    <x-input-error for="uploadedFile" class="mt-2" />
                </div>

                @if($editingCreative?->exists && isset($editingCreative->content['file']))
                    <div>
                        <x-label value="{{ __('Current File') }}" />
                        <div class="mt-1">
                            @if($editingCreative->type === 'image')
                                <img 
                                    src="{{ Storage::url($editingCreative->content['file']) }}" 
                                    alt="{{ $editingCreative->name }}"
                                    class="max-h-48 rounded-lg"
                                >
                            @elseif($editingCreative->type === 'video')
                                <video 
                                    src="{{ Storage::url($editingCreative->content['file']) }}"
                                    class="max-h-48 rounded-lg"
                                    controls
                                ></video>
                            @endif
                        </div>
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
