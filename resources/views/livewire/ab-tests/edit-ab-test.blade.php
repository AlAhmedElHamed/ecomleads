<div>
    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        <x-form-section submit="save">
            <x-slot name="title">
                Edit A/B Test
            </x-slot>

            <x-slot name="description">
                Update your A/B test settings and manage variants.
            </x-slot>

            <x-slot name="form">
                <!-- Test Details -->
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="name" value="Test Name" />
                    <x-input id="name" type="text" class="mt-1 block w-full" wire:model="name" />
                    <x-input-error for="name" class="mt-2" />
                </div>

                <div class="col-span-6 sm:col-span-4">
                    <x-label for="description" value="Description" />
                    <x-textarea id="description" class="mt-1 block w-full" wire:model="description" />
                    <x-input-error for="description" class="mt-2" />
                </div>

                <!-- Success Metric -->
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="successMetric" value="Success Metric" />
                    <select id="successMetric" wire:model="successMetric" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        @foreach($this->metrics as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error for="successMetric" class="mt-2" />
                </div>

                <!-- Secondary Metrics -->
                <div class="col-span-6 sm:col-span-4">
                    <x-label value="Secondary Metrics" />
                    <div class="mt-2 space-y-2">
                        @foreach($this->metrics as $value => $label)
                            @if($value !== $successMetric)
                                <label class="inline-flex items-center">
                                    <input type="checkbox" wire:model="secondaryMetrics" value="{{ $value }}" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <span class="ml-2 text-sm text-gray-600">{{ $label }}</span>
                                </label>
                            @endif
                        @endforeach
                    </div>
                    <x-input-error for="secondaryMetrics" class="mt-2" />
                </div>

                <!-- Statistical Settings -->
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="confidenceLevel" value="Confidence Level" />
                    <select id="confidenceLevel" wire:model="confidenceLevel" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="0.90">90%</option>
                        <option value="0.95">95%</option>
                        <option value="0.99">99%</option>
                    </select>
                    <x-input-error for="confidenceLevel" class="mt-2" />
                </div>

                <div class="col-span-6 sm:col-span-4">
                    <x-label for="minSampleSize" value="Minimum Sample Size" />
                    <x-input id="minSampleSize" type="number" class="mt-1 block w-full" wire:model="minSampleSize" min="100" />
                    <x-input-error for="minSampleSize" class="mt-2" />
                </div>

                <!-- Date Range -->
                <div class="col-span-6 sm:col-span-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <x-label for="startDate" value="Start Date" />
                            <x-input id="startDate" type="date" class="mt-1 block w-full" wire:model="startDate" />
                            <x-input-error for="startDate" class="mt-2" />
                        </div>
                        <div>
                            <x-label for="endDate" value="End Date" />
                            <x-input id="endDate" type="date" class="mt-1 block w-full" wire:model="endDate" />
                            <x-input-error for="endDate" class="mt-2" />
                        </div>
                    </div>
                </div>
            </x-slot>

            <x-slot name="actions">
                <x-button>
                    Update Test
                </x-button>
            </x-slot>
        </x-form-section>

        <!-- Variants Section -->
        <div class="mt-10 sm:mt-0">
            <x-section-border />

            <div class="mt-10 sm:mt-0">
                <x-action-section>
                    <x-slot name="title">
                        Test Variants
                    </x-slot>

                    <x-slot name="description">
                        Manage the variants in your A/B test.
                    </x-slot>

                    <x-slot name="content">
                        <div class="space-y-6">
                            @foreach ($abTest->variants as $variant)
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="text-sm">
                                            <div class="font-medium text-gray-900">
                                                {{ $variant->name }}
                                                @if($variant->is_control)
                                                    <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                        Control
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="text-gray-500">
                                                Traffic Allocation: {{ number_format($variant->traffic_allocation * 100, 1) }}%
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex items-center space-x-2">
                                        <x-button type="button" wire:click="showVariantEditModal({{ $variant->id }})" class="bg-white">
                                            Edit
                                        </x-button>

                                        @unless($variant->is_control)
                                            <x-danger-button wire:click="deleteVariant({{ $variant->id }})" wire:loading.attr="disabled">
                                                Delete
                                            </x-danger-button>
                                        @endunless
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </x-slot>
                </x-action-section>
            </div>
        </div>
    </div>

    <!-- Edit Variant Modal -->
    <x-dialog-modal wire:model="showEditVariantModal">
        <x-slot name="title">
            Edit Variant
        </x-slot>

        <x-slot name="content">
            <div class="space-y-4">
                <div>
                    <x-label for="editingVariant.name" value="Name" />
                    <x-input id="editingVariant.name" type="text" class="mt-1 block w-full" wire:model="editingVariant.name" />
                    <x-input-error for="editingVariant.name" class="mt-2" />
                </div>

                <div>
                    <x-label for="editingVariant.description" value="Description" />
                    <x-textarea id="editingVariant.description" class="mt-1 block w-full" wire:model="editingVariant.description" />
                    <x-input-error for="editingVariant.description" class="mt-2" />
                </div>

                <div>
                    <x-label for="editingVariant.traffic_allocation" value="Traffic Allocation (%)" />
                    <x-input id="editingVariant.traffic_allocation" type="number" step="0.1" class="mt-1 block w-full" wire:model="editingVariant.traffic_allocation" />
                    <x-input-error for="editingVariant.traffic_allocation" class="mt-2" />
                    <p class="mt-2 text-sm text-gray-500">
                        Traffic allocation must be between 10% and 90%. Other variants will be adjusted proportionally.
                    </p>
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$set('showEditVariantModal', false)" wire:loading.attr="disabled">
                Cancel
            </x-secondary-button>

            <x-button class="ml-3" wire:click="updateVariant" wire:loading.attr="disabled">
                Save Changes
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
