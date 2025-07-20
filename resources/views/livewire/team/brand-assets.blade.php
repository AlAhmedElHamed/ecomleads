<div>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Brand Assets') }}
            </h2>
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <input 
                        type="text"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Search assets..."
                        class="rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 w-64">
                </div>
                <select 
                    wire:model.live="filter"
                    class="rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                    <option value="all">All Types</option>
                    @foreach($assetTypes as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
                <button 
                    type="button"
                    wire:click="$set('showUploadModal', true)"
                    class="inline-flex items-center px-4 py-2 bg-primary border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-dark active:bg-primary-dark focus:outline-none focus:border-primary-dark focus:ring focus:ring-primary focus:ring-opacity-50 transition">
                    {{ __('Upload Asset') }}
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- Asset Categories -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 lg:p-8">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
                        @foreach($assetTypes as $type => $label)
                            <button
                                wire:click="$set('filter', '{{ $type }}')"
                                class="{{ $filter === $type ? 'bg-primary-light border-primary' : 'bg-white dark:bg-gray-700 border-gray-300 dark:border-gray-600' }} relative rounded-lg border px-6 py-5 shadow-sm flex items-center space-x-3 hover:border-primary-light transition-colors">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ $label }}
                                    </p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                        {{ $assets->where('type', $type)->count() }} items
                                    </p>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Asset Grid -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 lg:p-8">
                    @if($assets->isEmpty())
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">No assets found</h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Get started by uploading your first asset.</p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                            @foreach($assets as $asset)
                                <div class="relative group">
                                    <div class="aspect-w-10 aspect-h-7 block w-full overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-700">
                                        @if(in_array($asset->file_type, ['image/jpeg', 'image/png', 'image/gif']))
                                            <img src="{{ Storage::url($asset->file_path) }}" alt="{{ $asset->title }}" class="object-cover pointer-events-none">
                                        @else
                                            <div class="flex items-center justify-center h-full">
                                                <svg class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                        @endif
                                        <div class="absolute inset-0 focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-primary">
                                            <div class="absolute inset-0 bg-gray-900 bg-opacity-0 group-hover:bg-opacity-75 transition-opacity"></div>
                                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100">
                                                <div class="flex space-x-2">
                                                    <button
                                                        wire:click="downloadAsset({{ $asset->id }})"
                                                        class="inline-flex items-center p-2 border border-transparent rounded-full shadow-sm text-white bg-primary hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                                        </svg>
                                                    </button>
                                                    <button
                                                        wire:click="confirmDelete({{ $asset->id }})"
                                                        class="inline-flex items-center p-2 border border-transparent rounded-full shadow-sm text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <p class="block text-sm font-medium text-gray-900 dark:text-gray-100 truncate pointer-events-none">{{ $asset->title }}</p>
                                        <p class="block text-sm font-medium text-gray-500 dark:text-gray-400 pointer-events-none">{{ $assetTypes[$asset->type] }}</p>
                                        @if($asset->social_media_platforms)
                                            <div class="mt-1 flex flex-wrap gap-1">
                                                @foreach($asset->social_media_platforms as $platform)
                                                    <span class="inline-flex items-center rounded-full bg-primary-100 px-2 py-0.5 text-xs font-medium text-primary-800">
                                                        {{ $platforms[$platform] ?? $platform }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                        @if($asset->campaigns->isNotEmpty())
                                            <div class="mt-1">
                                                <p class="text-xs text-gray-500 dark:text-gray-400">Used in campaigns:</p>
                                                <div class="mt-1 flex flex-wrap gap-1">
                                                    @foreach($asset->campaigns as $campaign)
                                                        <span class="inline-flex items-center rounded-full bg-gray-100 dark:bg-gray-700 px-2 py-0.5 text-xs font-medium text-gray-800 dark:text-gray-200">
                                                            {{ $campaign->name }}
                                                            <span class="ml-1 text-gray-500 dark:text-gray-400">({{ $campaign->pivot->platform }})</span>
                                                        </span>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6">
                            {{ $assets->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Upload Modal -->
    <x-dialog-modal wire:model.live="showUploadModal">
        <x-slot name="title">
            {{ __('Upload Asset') }}
        </x-slot>

        <x-slot name="content">
            <div class="space-y-6">
                <div>
                    <x-label for="title" value="{{ __('Title') }}" />
                    <x-input id="title" type="text" class="mt-1 block w-full" wire:model="title" />
                    <x-input-error for="title" class="mt-2" />
                </div>

                <div>
                    <x-label for="description" value="{{ __('Description') }}" />
                    <x-textarea id="description" class="mt-1 block w-full" wire:model="description" />
                    <x-input-error for="description" class="mt-2" />
                </div>

                <div>
                    <x-label for="assetType" value="{{ __('Asset Type') }}" />
                    <x-select id="assetType" class="mt-1 block w-full" wire:model="assetType">
                        @foreach($assetTypes as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </x-select>
                    <x-input-error for="assetType" class="mt-2" />
                </div>

                <div>
                    <x-label value="{{ __('Social Media Platforms') }}" />
                    <div class="mt-2 grid grid-cols-2 gap-4">
                        @foreach($platforms as $value => $label)
                            <label class="inline-flex items-center">
                                <input type="checkbox" wire:model="selectedPlatforms" value="{{ $value }}" class="rounded border-gray-300 text-primary shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-600 dark:text-gray-400">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    <x-input-error for="selectedPlatforms" class="mt-2" />
                </div>

                <div>
                    <x-label value="{{ __('Link to Campaigns') }}" />
                    <div class="mt-2 grid grid-cols-2 gap-4">
                        @foreach($campaigns as $campaign)
                            <label class="inline-flex items-center">
                                <input type="checkbox" wire:model="selectedCampaigns" value="{{ $campaign->id }}" class="rounded border-gray-300 text-primary shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-600 dark:text-gray-400">{{ $campaign->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    <x-input-error for="selectedCampaigns" class="mt-2" />
                </div>ach
                    </x-select>
                    <x-input-error for="assetType" class="mt-2" />
                </div>

                <div>
                    <x-label for="guidelineId" value="{{ __('Brand Guideline') }}" />
                    <x-select id="guidelineId" class="mt-1 block w-full" wire:model="guidelineId">
                        <option value="">None</option>
                        @foreach($guidelines as $guideline)
                            <option value="{{ $guideline->id }}">{{ $guideline->title }}</option>
                        @endforeach
                    </x-select>
                    <x-input-error for="guidelineId" class="mt-2" />
                </div>

                <div>
                    <x-label for="assetFile" value="{{ __('File') }}" />
                    <input
                        type="file"
                        id="assetFile"
                        wire:model="assetFile"
                        class="mt-1 block w-full text-sm text-gray-500 dark:text-gray-400
                            file:mr-4 file:py-2 file:px-4
                            file:rounded-md file:border-0
                            file:text-sm file:font-semibold
                            file:bg-primary file:text-white
                            hover:file:bg-primary-dark"
                    />
                    <x-input-error for="assetFile" class="mt-2" />
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$set('showUploadModal', false)" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-button class="ml-3" wire:click="uploadAsset" wire:loading.attr="disabled">
                {{ __('Upload') }}
            </x-button>
        </x-slot>
    </x-dialog-modal>

    <!-- Delete Confirmation Modal -->
    <x-confirmation-modal wire:model.live="showDeleteModal">
        <x-slot name="title">
            {{ __('Delete Asset') }}
        </x-slot>

        <x-slot name="content">
            {{ __('Are you sure you want to delete this asset? This action cannot be undone.') }}
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$set('showDeleteModal', false)" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-secondary-button>

            <x-danger-button class="ml-3" wire:click="deleteAsset" wire:loading.attr="disabled">
                {{ __('Delete Asset') }}
            </x-danger-button>
        </x-slot>
    </x-confirmation-modal>
et-0" aria-hidden="true"></span>
                                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">Logos</p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400 truncate">Brand logos and icons</p>
                                    </a>
                                </div>
                            </div>

                            <!-- Images -->
                            <div class="relative rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-6 py-5 shadow-sm flex items-center space-x-3 hover:border-gray-400">
                                <div class="flex-shrink-0">
                                    <svg class="h-6 w-6 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <a href="#" class="focus:outline-none">
                                        <span class="absolute inset-0" aria-hidden="true"></span>
                                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">Images</p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400 truncate">Marketing and promotional images</p>
                                    </a>
                                </div>
                            </div>

                            <!-- Documents -->
                            <div class="relative rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-6 py-5 shadow-sm flex items-center space-x-3 hover:border-gray-400">
                                <div class="flex-shrink-0">
                                    <svg class="h-6 w-6 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <a href="#" class="focus:outline-none">
                                        <span class="absolute inset-0" aria-hidden="true"></span>
                                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">Documents</p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400 truncate">Brand guidelines and documentation</p>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Assets -->
                    <div class="mt-8">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            {{ __('Recent Assets') }}
                        </h3>
                        <div class="mt-4">
                            <ul role="list" class="grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 sm:gap-x-6 lg:grid-cols-4 xl:gap-x-8">
                                <li class="relative">
                                    <div class="group aspect-w-10 aspect-h-7 block w-full overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-700">
                                        <div class="flex items-center justify-center h-full">
                                            <svg class="h-12 w-12 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    </div>
                                    <p class="pointer-events-none mt-2 block truncate text-sm font-medium text-gray-900 dark:text-gray-100">Example Asset</p>
                                    <p class="pointer-events-none block text-sm font-medium text-gray-500 dark:text-gray-400">3.9 MB</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
