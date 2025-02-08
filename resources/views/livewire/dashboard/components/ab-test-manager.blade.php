<div>
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 bg-white border-b border-gray-200">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold text-gray-800">A/B Testing Dashboard</h2>
                <button wire:click="$toggle('showForm')" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                    {{ $showForm ? 'Close Form' : 'Create New Test' }}
                </button>
            </div>

            @if($showForm)
            <div class="bg-gray-50 p-4 rounded-lg mb-6">
                <form wire:submit.prevent="createTest">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Campaign</label>
                            <select wire:model="selectedCampaign" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Select a campaign</option>
                                @foreach($campaigns as $campaign)
                                    <option value="{{ $campaign->id }}">{{ $campaign->name }}</option>
                                @endforeach
                            </select>
                            @error('selectedCampaign') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Test Name</label>
                            <input type="text" wire:model="testName" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('testName') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea wire:model="testDescription" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                            @error('testDescription') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Duration (days)</label>
                            <input type="number" wire:model="duration" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('duration') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Confidence Level (%)</label>
                            <input type="number" wire:model="confidenceLevel" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('confidenceLevel') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mt-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-700">Variants</h3>
                            <button type="button" wire:click="addVariant" class="px-3 py-1 bg-gray-600 text-white rounded-md hover:bg-gray-700">
                                Add Variant
                            </button>
                        </div>

                        @foreach($variants as $index => $variant)
                        <div class="bg-white p-4 rounded-md shadow-sm mb-4">
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex-1">
                                    <input type="text" wire:model="variants.{{ $index }}.name" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" {{ $variant['name'] === 'Control' ? 'readonly' : '' }}>
                                    @error("variants.{$index}.name") <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                @if($index > 0 && count($variants) > 2)
                                <button type="button" wire:click="removeVariant({{ $index }})" class="ml-4 text-red-600 hover:text-red-800">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                                @endif
                            </div>
                            <textarea wire:model="variants.{{ $index }}.content" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Variant content..."></textarea>
                            @error("variants.{$index}.content") <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        @endforeach
                    </div>

                    <div class="mt-6 flex justify-end">
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                            Create Test
                        </button>
                    </div>
                </form>
            </div>
            @endif

            <div class="space-y-6">
                @foreach($activeTests as $test)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="p-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-lg font-medium text-gray-900">{{ $test['name'] }}</h3>
                                <p class="text-sm text-gray-500">Campaign: {{ $test['campaign'] }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-500">Started: {{ $test['start_date'] }}</p>
                                <p class="text-sm {{ $test['days_remaining'] > 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $test['days_remaining'] > 0 ? $test['days_remaining'] . ' days remaining' : 'Test ended' }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-4">
                            <div class="flex space-x-4">
                                <div class="flex-1 bg-gray-50 rounded p-3">
                                    <p class="text-sm text-gray-600">Total Visitors</p>
                                    <p class="text-xl font-semibold">{{ number_format($test['total_visitors']) }}</p>
                                </div>
                                <div class="flex-1 bg-gray-50 rounded p-3">
                                    <p class="text-sm text-gray-600">Best Variant</p>
                                    <p class="text-xl font-semibold">{{ $test['best_variant'] }}</p>
                                </div>
                                <div class="flex-1 bg-gray-50 rounded p-3">
                                    <p class="text-sm text-gray-600">Improvement</p>
                                    <p class="text-xl font-semibold {{ $test['improvement'] > 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $test['improvement'] }}%
                                    </p>
                                </div>
                                <div class="flex-1 bg-gray-50 rounded p-3">
                                    <p class="text-sm text-gray-600">Confidence</p>
                                    <p class="text-xl font-semibold {{ $test['significant'] ? 'text-green-600' : 'text-gray-600' }}">
                                        {{ $test['confidence'] }}%
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <h4 class="text-sm font-medium text-gray-700 mb-2">Variant Performance</h4>
                            <div class="space-y-2">
                                @foreach($test['variants'] as $variant)
                                <div class="flex items-center">
                                    <div class="w-32 text-sm text-gray-600">{{ $variant['name'] }}</div>
                                    <div class="flex-1">
                                        <div class="h-4 bg-gray-200 rounded-full overflow-hidden">
                                            <div class="h-full bg-indigo-600" style="width: {{ $variant['conversion_rate'] }}%"></div>
                                        </div>
                                    </div>
                                    <div class="w-32 text-right">
                                        <span class="text-sm text-gray-600">{{ $variant['conversion_rate'] }}%</span>
                                        <span class="text-xs text-gray-500">({{ $variant['conversions'] }}/{{ $variant['visitors'] }})</span>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        @if($test['days_remaining'] <= 0)
                        <div class="mt-4 flex justify-end">
                            <button wire:click="completeTest({{ $test['id'] }})" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                                Complete Test
                            </button>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
