<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
    <x-form-section submit="save">
        <x-slot name="title">
            Create Lead Form
        </x-slot>

        <x-slot name="description">
            Create a new lead form for your Facebook ads. This form will be shown to users when they interact with your ad.
        </x-slot>

        <x-slot name="form">
            <!-- Name -->
            <div class="col-span-6 sm:col-span-4">
                <x-label for="name" value="Form Name" />
                <x-input id="name" type="text" class="mt-1 block w-full" wire:model="name" />
                <x-input-error for="name" class="mt-2" />
            </div>

            <!-- Privacy Policy URL -->
            <div class="col-span-6 sm:col-span-4">
                <x-label for="privacyPolicyUrl" value="Privacy Policy URL" />
                <x-input id="privacyPolicyUrl" type="url" class="mt-1 block w-full" wire:model="privacyPolicyUrl" />
                <x-input-error for="privacyPolicyUrl" class="mt-2" />
            </div>

            <!-- Context Card -->
            <div class="col-span-6 sm:col-span-4">
                <x-label value="Context Card (Optional)" />
                <p class="text-sm text-gray-500">This information will be shown to users before they see the form.</p>
                
                <div class="mt-4">
                    <x-label for="contextCardHeading" value="Heading" />
                    <x-input id="contextCardHeading" type="text" class="mt-1 block w-full" wire:model="contextCardHeading" />
                    <x-input-error for="contextCardHeading" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-label for="contextCardDescription" value="Description" />
                    <x-textarea id="contextCardDescription" class="mt-1 block w-full" wire:model="contextCardDescription" />
                    <x-input-error for="contextCardDescription" class="mt-2" />
                </div>
            </div>

            <!-- Standard Fields -->
            <div class="col-span-6">
                <x-label value="Standard Fields" />
                <p class="text-sm text-gray-500 mb-4">Select the fields you want to include in your form.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach ($fields as $key => $label)
                        <label class="flex items-center">
                            <x-checkbox wire:model="selectedFields" value="{{ $key }}" />
                            <span class="ml-2 text-sm text-gray-600">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                <x-input-error for="selectedFields" class="mt-2" />
            </div>

            <!-- Custom Questions -->
            <div class="col-span-6">
                <x-label value="Custom Questions" />
                <p class="text-sm text-gray-500 mb-4">Add your own custom questions to the form.</p>

                @foreach ($customQuestions as $index => $question)
                    <div class="bg-gray-50 p-4 rounded-lg mb-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <x-label value="Question Key" />
                                <x-input type="text" class="mt-1 block w-full" wire:model="customQuestions.{{ $index }}.key" />
                                <x-input-error for="customQuestions.{{ $index }}.key" class="mt-2" />
                            </div>

                            <div>
                                <x-label value="Question Label" />
                                <x-input type="text" class="mt-1 block w-full" wire:model="customQuestions.{{ $index }}.label" />
                                <x-input-error for="customQuestions.{{ $index }}.label" class="mt-2" />
                            </div>

                            <div>
                                <x-label value="Question Type" />
                                <select class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" 
                                    wire:model="customQuestions.{{ $index }}.type">
                                    <option value="text">Text</option>
                                    <option value="multiple_choice">Multiple Choice</option>
                                    <option value="dropdown">Dropdown</option>
                                </select>
                                <x-input-error for="customQuestions.{{ $index }}.type" class="mt-2" />
                            </div>
                        </div>

                        @if (in_array($question['type'], ['multiple_choice', 'dropdown']))
                            <div class="mt-4">
                                <x-label value="Options" />
                                @foreach ($question['options'] as $optionIndex => $option)
                                    <div class="flex items-center mt-2">
                                        <x-input type="text" class="block w-full" 
                                            wire:model="customQuestions.{{ $index }}.options.{{ $optionIndex }}" />
                                        <button type="button" class="ml-2 text-red-600 hover:text-red-900"
                                            wire:click="removeOption({{ $index }}, {{ $optionIndex }})">
                                            <x-icon name="trash" class="w-5 h-5" />
                                        </button>
                                    </div>
                                @endforeach
                                <button type="button" class="mt-2 text-sm text-indigo-600 hover:text-indigo-900"
                                    wire:click="addOption({{ $index }})">
                                    Add Option
                                </button>
                            </div>
                        @endif

                        <div class="mt-4 flex justify-end">
                            <button type="button" class="text-red-600 hover:text-red-900"
                                wire:click="removeCustomQuestion({{ $index }})">
                                Remove Question
                            </button>
                        </div>
                    </div>
                @endforeach

                <div class="mt-4">
                    <x-button type="button" wire:click="addCustomQuestion">
                        Add Custom Question
                    </x-button>
                </div>
            </div>

            <!-- Thank You Page -->
            <div class="col-span-6 sm:col-span-4">
                <x-label value="Thank You Page (Optional)" />
                <p class="text-sm text-gray-500">This will be shown to users after they submit the form.</p>
                
                <div class="mt-4">
                    <x-label for="thankYouHeading" value="Heading" />
                    <x-input id="thankYouHeading" type="text" class="mt-1 block w-full" wire:model="thankYouHeading" />
                    <x-input-error for="thankYouHeading" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-label for="thankYouDescription" value="Description" />
                    <x-textarea id="thankYouDescription" class="mt-1 block w-full" wire:model="thankYouDescription" />
                    <x-input-error for="thankYouDescription" class="mt-2" />
                </div>
            </div>
        </x-slot>

        <x-slot name="actions">
            <x-button>
                Create Form
            </x-button>
        </x-slot>
    </x-form-section>
</div>
