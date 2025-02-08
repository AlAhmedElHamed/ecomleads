<div>
    <div class="space-y-6">
        <!-- Base Creative Form -->
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900">Base Creative</h3>
                <div class="mt-5 space-y-6">
                    <div>
                        <label for="headline" class="block text-sm font-medium text-gray-700">Headline</label>
                        <input type="text" wire:model="baseCreative.headline" id="headline" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        @error('baseCreative.headline') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea wire:model="baseCreative.description" id="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                        @error('baseCreative.description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="call_to_action" class="block text-sm font-medium text-gray-700">Call to Action</label>
                        <input type="text" wire:model="baseCreative.call_to_action" id="call_to_action" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        @error('baseCreative.call_to_action') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Image</label>
                        <div class="mt-1 flex items-center">
                            @if($baseCreative->image_url)
                                <div class="relative">
                                    <img src="{{ Storage::url($baseCreative->image_url) }}" alt="Ad Image" class="h-32 w-32 object-cover rounded-lg">
                                    <button type="button" wire:click="$set('baseCreative.image_url', null)" class="absolute -top-2 -right-2 rounded-full bg-red-500 p-1 text-white hover:bg-red-600">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </div>
                            @endif
                            <input type="file" wire:model="newImage" class="ml-5 rounded-md border border-gray-300 bg-white py-2 px-3 text-sm font-medium leading-4 text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        </div>
                        @error('newImage') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex justify-end">
                        <button type="button" wire:click="saveBaseCreative" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Save Base Creative
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Variants Section -->
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">Ad Variants</h3>
                    <div class="space-x-3">
                        <button type="button" wire:click="testVariants" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Test Variants
                        </button>
                        <button type="button" wire:click="generateVariants" @class([
                            'inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500',
                            'opacity-50 cursor-not-allowed' => $generatingVariants
                        ]) @disabled($generatingVariants)>
                            @if($generatingVariants)
                                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Generating...
                            @else
                                Generate Variants
                            @endif
                        </button>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($variants as $variant)
                        <div class="relative bg-white border rounded-lg shadow-sm overflow-hidden">
                            @if($variant['image_url'])
                                <img src="{{ Storage::url($variant['image_url']) }}" alt="Variant Image" class="w-full h-48 object-cover">
                            @endif
                            <div class="p-4">
                                <h4 class="text-lg font-medium text-gray-900">{{ $variant['headline'] }}</h4>
                                <p class="mt-1 text-sm text-gray-500">{{ $variant['description'] }}</p>
                                <div class="mt-4 flex items-center justify-between">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $variant['call_to_action'] }}
                                    </span>
                                    <div class="flex space-x-2">
                                        <button type="button" wire:click="optimizeForPlatform({{ $variant['id'] }})" class="inline-flex items-center p-1 border border-transparent rounded-full shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg>
                                        </button>
                                        <button type="button" wire:click="deleteVariant({{ $variant['id'] }})" class="inline-flex items-center p-1 border border-transparent rounded-full shadow-sm text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                @if(isset($variant['test_results']))
                                    <div class="mt-4 border-t pt-4">
                                        <h5 class="text-sm font-medium text-gray-900">Test Results</h5>
                                        <div class="mt-2 space-y-2">
                                            <div class="flex justify-between text-xs">
                                                <span class="text-gray-500">CTR Improvement</span>
                                                <span class="font-medium @if($variant['test_results']['improvement']['ctr'] > 0) text-green-600 @else text-red-600 @endif">
                                                    {{ number_format($variant['test_results']['improvement']['ctr'], 1) }}%
                                                </span>
                                            </div>
                                            <div class="flex justify-between text-xs">
                                                <span class="text-gray-500">Conversion Rate</span>
                                                <span class="font-medium @if($variant['test_results']['improvement']['conversion_rate'] > 0) text-green-600 @else text-red-600 @endif">
                                                    {{ number_format($variant['test_results']['improvement']['conversion_rate'], 1) }}%
                                                </span>
                                            </div>
                                            <div class="flex justify-between text-xs">
                                                <span class="text-gray-500">Confidence Level</span>
                                                <span class="font-medium">
                                                    {{ number_format($variant['test_results']['confidence_level'] * 100, 1) }}%
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Platform Optimization Modal -->
    <div x-data="{ show: @entangle('showOptimizationModal') }"
         x-show="show"
         x-cloak
         class="fixed inset-0 z-10 overflow-y-auto"
         aria-labelledby="modal-title"
         role="dialog"
         aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="show"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                 aria-hidden="true"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="show"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                <div>
                    <div class="mt-3 sm:mt-5">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                            Platform Optimization
                        </h3>
                        <div class="mt-2">
                            <div class="space-y-4">
                                <div>
                                    <label for="platform" class="block text-sm font-medium text-gray-700">Platform</label>
                                    <select wire:model="selectedPlatform" id="platform" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                        @foreach($platforms as $value => $label)
                                            <option value="{{ $value }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                @if(isset($optimizedVersions[$selectedPlatform]))
                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Optimized Headline</label>
                                            <p class="mt-1 text-sm text-gray-900">{{ $optimizedVersions[$selectedPlatform]['headline'] }}</p>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Optimized Description</label>
                                            <p class="mt-1 text-sm text-gray-900">{{ $optimizedVersions[$selectedPlatform]['description'] }}</p>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Optimized Call to Action</label>
                                            <p class="mt-1 text-sm text-gray-900">{{ $optimizedVersions[$selectedPlatform]['call_to_action'] }}</p>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Image Specifications</label>
                                            <div class="mt-1 text-sm text-gray-900">
                                                <p>Aspect Ratio: {{ $optimizedVersions[$selectedPlatform]['image_specs']['aspect_ratio'] }}</p>
                                                <p>Recommended Size: {{ $optimizedVersions[$selectedPlatform]['image_specs']['recommended_size'] }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-5 sm:mt-6">
                    <button type="button"
                            wire:click="$set('showOptimizationModal', false)"
                            class="inline-flex justify-center w-full rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:text-sm">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
