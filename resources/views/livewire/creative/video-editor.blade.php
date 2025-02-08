<div class="p-6 bg-white rounded-lg shadow">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold">Video Editor</h2>
        <div class="flex space-x-4">
            <x-button wire:click="cancel" class="bg-gray-500">
                Cancel
            </x-button>
            <x-button wire:click="createVideo" class="bg-blue-600" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="createVideo">Create Video</span>
                <span wire:loading wire:target="createVideo">Processing...</span>
            </x-button>
        </div>
    </div>

    <!-- Basic Settings -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div>
            <x-label for="videoName" value="Video Name" />
            <x-input wire:model="videoName" type="text" class="w-full" />
            @error('videoName') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>
        <div>
            <x-label value="Resolution" />
            <div class="flex space-x-2">
                <div>
                    <x-input wire:model="resolution.width" type="number" class="w-32" placeholder="Width" />
                    @error('resolution.width') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
                <span class="self-center">x</span>
                <div>
                    <x-input wire:model="resolution.height" type="number" class="w-32" placeholder="Height" />
                    @error('resolution.height') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>
        <div>
            <x-label for="framerate" value="Frame Rate" />
            <x-input wire:model="framerate" type="number" class="w-full" />
            @error('framerate') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>
    </div>

    <!-- Overlays Section -->
    <div class="mb-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-medium">Overlays</h3>
            <x-button wire:click="$set('showOverlayModal', true)" class="bg-green-600">
                Add Overlay
            </x-button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($overlays as $index => $overlay)
                <div class="p-4 border rounded-lg">
                    <div class="flex justify-between items-start">
                        <div>
                            <span class="font-medium">{{ ucfirst($overlay['type']) }}</span>
                            @if($overlay['type'] === 'text')
                                <p class="text-sm text-gray-600 truncate">{{ $overlay['settings']['text'] }}</p>
                            @endif
                        </div>
                        <div class="flex space-x-2">
                            <button wire:click="editOverlay({{ $index }})" class="text-blue-600 hover:text-blue-800">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </button>
                            <button wire:click="removeOverlay({{ $index }})" class="text-red-600 hover:text-red-800">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Audio Section -->
    <div class="mb-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-medium">Audio</h3>
            @if($audio)
                <div class="flex space-x-4">
                    <x-button wire:click="$set('showAudioModal', true)" class="bg-blue-600">
                        Change Audio
                    </x-button>
                    <x-button wire:click="removeAudio" class="bg-red-600">
                        Remove Audio
                    </x-button>
                </div>
            @else
                <x-button wire:click="$set('showAudioModal', true)" class="bg-green-600">
                    Add Audio
                </x-button>
            @endif
        </div>

        @if($audio)
            <div class="p-4 border rounded-lg">
                <div class="flex justify-between items-center">
                    <div>
                        <span class="font-medium">Audio Track</span>
                        <p class="text-sm text-gray-600">Volume: {{ $audio['volume'] }}</p>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Transitions Section -->
    <div class="mb-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-medium">Transitions</h3>
            <x-button wire:click="$set('showTransitionModal', true)" class="bg-green-600">
                Add Transition
            </x-button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            @foreach($transitions as $index => $transition)
                <div class="p-4 border rounded-lg">
                    <div class="flex justify-between items-start">
                        <div>
                            <span class="font-medium">{{ ucfirst($transition['type']) }}</span>
                            <p class="text-sm text-gray-600">
                                Duration: {{ $transition['params']['duration'] ?? '1.0' }}s
                            </p>
                        </div>
                        <button wire:click="removeTransition({{ $index }})" class="text-red-600 hover:text-red-800">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Overlay Modal -->
    <x-modal wire:model="showOverlayModal">
        <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">
                {{ $currentOverlay === null ? 'Add Overlay' : 'Edit Overlay' }}
            </h3>

            <div class="space-y-4">
                <div>
                    <x-label for="overlayType" value="Overlay Type" />
                    <x-select wire:model="overlayType" class="w-full">
                        <option value="text">Text</option>
                        <option value="image">Image</option>
                        <option value="shape">Shape</option>
                    </x-select>
                </div>

                @if($overlayType === 'text')
                    <div>
                        <x-label for="overlaySettings.text" value="Text Content" />
                        <x-textarea wire:model="overlaySettings.text" class="w-full" rows="3" />
                        @error('overlaySettings.text') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <x-label for="overlaySettings.size" value="Font Size" />
                        <x-input wire:model="overlaySettings.size" type="number" class="w-full" />
                    </div>
                    <div>
                        <x-label for="overlaySettings.color" value="Color" />
                        <x-input wire:model="overlaySettings.color" type="text" class="w-full" placeholder="e.g., white, #FFFFFF" />
                    </div>
                @endif

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <x-label for="overlaySettings.x" value="X Position" />
                        <x-input wire:model="overlaySettings.x" type="text" class="w-full" placeholder="e.g., 10, (w-text_w)/2" />
                    </div>
                    <div>
                        <x-label for="overlaySettings.y" value="Y Position" />
                        <x-input wire:model="overlaySettings.y" type="text" class="w-full" placeholder="e.g., 10, (h-text_h)/2" />
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <x-button wire:click="$set('showOverlayModal', false)" class="bg-gray-500">
                    Cancel
                </x-button>
                <x-button wire:click="{{ $currentOverlay === null ? 'addOverlay' : 'updateOverlay' }}" class="bg-blue-600">
                    {{ $currentOverlay === null ? 'Add Overlay' : 'Update Overlay' }}
                </x-button>
            </div>
        </div>
    </x-modal>

    <!-- Audio Modal -->
    <x-modal wire:model="showAudioModal">
        <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Add Audio</h3>

            <div class="space-y-4">
                <div>
                    <x-label for="audioFile" value="Audio File" />
                    <input type="file" wire:model="audioFile" accept=".mp3,.wav,.aac" class="w-full" />
                    @error('audioFile') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <x-label for="audioVolume" value="Volume (0.0 - 2.0)" />
                    <x-input wire:model="audioVolume" type="number" step="0.1" min="0" max="2" class="w-full" />
                    @error('audioVolume') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <x-button wire:click="$set('showAudioModal', false)" class="bg-gray-500">
                    Cancel
                </x-button>
                <x-button wire:click="setAudio" class="bg-blue-600">
                    Add Audio
                </x-button>
            </div>
        </div>
    </x-modal>

    <!-- Transition Modal -->
    <x-modal wire:model="showTransitionModal">
        <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Add Transition</h3>

            <div class="space-y-4">
                <div>
                    <x-label for="transitionType" value="Transition Type" />
                    <x-select wire:model="transitionType" class="w-full">
                        <option value="fade">Fade</option>
                        <option value="dissolve">Dissolve</option>
                        <option value="wipe">Wipe</option>
                    </x-select>
                </div>

                <div>
                    <x-label for="transitionSettings.duration" value="Duration (seconds)" />
                    <x-input wire:model="transitionSettings.duration" type="number" step="0.1" min="0.1" max="5" class="w-full" />
                </div>

                @if($transitionType === 'wipe')
                    <div>
                        <x-label for="transitionSettings.type" value="Wipe Type" />
                        <x-select wire:model="transitionSettings.type" class="w-full">
                            <option value="0">Left to Right</option>
                            <option value="1">Top to Bottom</option>
                            <option value="2">Right to Left</option>
                            <option value="3">Bottom to Top</option>
                        </x-select>
                    </div>
                @endif
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <x-button wire:click="$set('showTransitionModal', false)" class="bg-gray-500">
                    Cancel
                </x-button>
                <x-button wire:click="addTransition" class="bg-blue-600">
                    Add Transition
                </x-button>
            </div>
        </div>
    </x-modal>

    <!-- Processing Overlay -->
    @if($processing)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white p-8 rounded-lg shadow-lg text-center">
                <svg class="animate-spin h-12 w-12 text-blue-600 mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <p class="text-lg font-medium">Processing Video...</p>
                <p class="text-sm text-gray-600">This may take a few minutes.</p>
            </div>
        </div>
    @endif
</div>
