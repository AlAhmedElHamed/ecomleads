<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
    <div class="bg-white shadow-xl sm:rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="mb-8">
                <nav class="flex items-center justify-center" aria-label="Progress">
                    <ol role="list" class="flex items-center">
                        @for ($step = 1; $step <= $totalSteps; $step++)
                            <li class="relative {{ $step < $totalSteps ? 'pr-8 sm:pr-20' : '' }}">
                                <div class="absolute inset-0 flex items-center" aria-hidden="true">
                                    @if ($step < $totalSteps)
                                        <div class="h-0.5 w-full {{ $step < $currentStep ? 'bg-indigo-600' : 'bg-gray-200' }}"></div>
                                    @endif
                                </div>
                                <div class="relative flex h-8 w-8 items-center justify-center rounded-full {{ $step < $currentStep ? 'bg-indigo-600' : ($step === $currentStep ? 'border-2 border-indigo-600' : 'border-2 border-gray-300') }} {{ $step <= $currentStep ? 'hover:bg-indigo-700' : '' }}">
                                    @if ($step < $currentStep)
                                        <svg class="h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    @else
                                        <span class="{{ $step === $currentStep ? 'text-indigo-600' : 'text-gray-500' }}">{{ $step }}</span>
                                    @endif
                                </div>
                            </li>
                        @endfor
                    </ol>
                </nav>
            </div>

            <form wire:submit.prevent="createCampaign">
                <!-- Step 1: Basic Information -->
                @if ($currentStep === 1)
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-lg font-medium leading-6 text-gray-900">Campaign Details</h3>
                            <p class="mt-1 text-sm text-gray-500">Basic information about your campaign.</p>
                        </div>

                        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                            <div class="sm:col-span-4">
                                <x-label for="name" value="Campaign Name" />
                                <x-input id="name" type="text" class="mt-1 block w-full" wire:model="name" />
                                <x-input-error for="name" class="mt-2" />
                            </div>

                            <div class="sm:col-span-3">
                                <x-label for="adAccountId" value="Ad Account" />
                                <select id="adAccountId" wire:model="adAccountId" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">Select an ad account</option>
                                    @foreach($this->adAccounts as $account)
                                        <option value="{{ $account->id }}">{{ $account->name }}</option>
                                    @endforeach
                                </select>
                                <x-input-error for="adAccountId" class="mt-2" />
                            </div>

                            <div class="sm:col-span-3">
                                <x-label for="dailyBudget" value="Daily Budget" />
                                <div class="mt-1 relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 sm:text-sm">$</span>
                                    </div>
                                    <x-input id="dailyBudget" type="number" class="pl-7 block w-full" wire:model="dailyBudget" min="1" step="0.01" />
                                </div>
                                <x-input-error for="dailyBudget" class="mt-2" />
                            </div>

                            <div class="sm:col-span-3">
                                <x-label for="startDate" value="Start Date" />
                                <x-input id="startDate" type="date" class="mt-1 block w-full" wire:model="startDate" />
                                <x-input-error for="startDate" class="mt-2" />
                            </div>

                            <div class="sm:col-span-3">
                                <x-label for="endDate" value="End Date (Optional)" />
                                <x-input id="endDate" type="date" class="mt-1 block w-full" wire:model="endDate" />
                                <x-input-error for="endDate" class="mt-2" />
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Step 2: Targeting -->
                @if ($currentStep === 2)
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-lg font-medium leading-6 text-gray-900">Audience Targeting</h3>
                            <p class="mt-1 text-sm text-gray-500">Define who you want to reach with your campaign.</p>
                        </div>

                        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                            <div class="sm:col-span-6">
                                <x-label value="Age Range" />
                                <div class="mt-1 grid grid-cols-2 gap-4">
                                    <div>
                                        <x-label for="ageMin" value="Minimum Age" class="sr-only" />
                                        <x-input id="ageMin" type="number" wire:model="targetingData.age_range.min" min="18" max="65" class="block w-full" placeholder="Min Age" />
                                    </div>
                                    <div>
                                        <x-label for="ageMax" value="Maximum Age" class="sr-only" />
                                        <x-input id="ageMax" type="number" wire:model="targetingData.age_range.max" min="18" max="65" class="block w-full" placeholder="Max Age" />
                                    </div>
                                </div>
                                <x-input-error for="targetingData.age_range.min" class="mt-2" />
                                <x-input-error for="targetingData.age_range.max" class="mt-2" />
                            </div>

                            <div class="sm:col-span-6">
                                <x-label value="Gender" />
                                <div class="mt-2 space-y-2">
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" wire:model="targetingData.genders" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                        <span class="ml-2">Male</span>
                                    </label>
                                    <label class="inline-flex items-center ml-6">
                                        <input type="checkbox" wire:model="targetingData.genders" value="2" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                        <span class="ml-2">Female</span>
                                    </label>
                                </div>
                                <x-input-error for="targetingData.genders" class="mt-2" />
                            </div>

                            <div class="sm:col-span-6">
                                <x-label value="Location" />
                                <div class="mt-1 space-y-4">
                                    <div>
                                        <x-label for="countries" value="Countries" class="text-sm" />
                                        <select id="countries" wire:model="targetingData.countries" class="mt-1 block w-full" multiple>
                                            @foreach(config('countries') as $code => $name)
                                                <option value="{{ $code }}">{{ $name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <x-label for="cities" value="Cities (Optional)" class="text-sm" />
                                        <x-input id="cities" type="text" wire:model="targetingData.cities" class="mt-1 block w-full" placeholder="Enter cities separated by commas" />
                                    </div>
                                </div>
                                <x-input-error for="targetingData.countries" class="mt-2" />
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Step 3: Creative -->
                @if ($currentStep === 3)
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-lg font-medium leading-6 text-gray-900">Ad Creative</h3>
                            <p class="mt-1 text-sm text-gray-500">Design how your ad will look.</p>
                        </div>

                        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                            <div class="sm:col-span-6">
                                <x-label for="message" value="Ad Message" />
                                <textarea id="message" wire:model="creativeData.message" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                                <x-input-error for="creativeData.message" class="mt-2" />
                            </div>

                            <div class="sm:col-span-6">
                                <x-label for="headline" value="Headline" />
                                <x-input id="headline" type="text" wire:model="creativeData.headline" class="mt-1 block w-full" />
                                <x-input-error for="creativeData.headline" class="mt-2" />
                            </div>

                            <div class="sm:col-span-6">
                                <x-label for="description" value="Description" />
                                <textarea id="description" wire:model="creativeData.description" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                                <x-input-error for="creativeData.description" class="mt-2" />
                            </div>

                            <div class="sm:col-span-4">
                                <x-label for="image" value="Ad Image" />
                                <input type="file" wire:model="creativeData.image" id="image" class="mt-1 block w-full" accept="image/*" />
                                <x-input-error for="creativeData.image" class="mt-2" />
                            </div>

                            <div class="sm:col-span-4">
                                <x-label for="link" value="Destination URL" />
                                <x-input id="link" type="url" wire:model="creativeData.link" class="mt-1 block w-full" />
                                <x-input-error for="creativeData.link" class="mt-2" />
                            </div>

                            <div class="sm:col-span-3">
                                <x-label for="ctaType" value="Call to Action" />
                                <select id="ctaType" wire:model="creativeData.cta_type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    @foreach($this->availableCtaTypes as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                <x-input-error for="creativeData.cta_type" class="mt-2" />
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Step 4: Lead Form -->
                @if ($currentStep === 4)
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-lg font-medium leading-6 text-gray-900">Lead Form</h3>
                            <p class="mt-1 text-sm text-gray-500">Create your lead generation form.</p>
                        </div>

                        <div class="space-y-6">
                            <div>
                                <x-label for="formName" value="Form Name" />
                                <x-input id="formName" type="text" wire:model="formData.name" class="mt-1 block w-full" />
                                <x-input-error for="formData.name" class="mt-2" />
                            </div>

                            <div>
                                <div class="flex items-center justify-between">
                                    <x-label value="Form Questions" />
                                    <button type="button" wire:click="addQuestion" class="inline-flex items-center px-3 py-1 border border-transparent text-sm leading-4 font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        Add Question
                                    </button>
                                </div>

                                <div class="mt-4 space-y-4">
                                    @foreach($formData['questions'] as $index => $question)
                                        <div class="relative border rounded-lg p-4 bg-gray-50">
                                            <button type="button" wire:click="removeQuestion({{ $index }})" class="absolute top-2 right-2 text-gray-400 hover:text-red-500">
                                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>

                                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                                <div>
                                                    <x-label value="Question Type" />
                                                    <select wire:model="formData.questions.{{ $index }}.type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                        @foreach($this->availableQuestionTypes as $value => $label)
                                                            <option value="{{ $value }}">{{ $label }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div>
                                                    <x-label value="Question Label" />
                                                    <x-input type="text" wire:model="formData.questions.{{ $index }}.label" class="mt-1 block w-full" />
                                                </div>

                                                <div class="sm:col-span-2">
                                                    <label class="inline-flex items-center">
                                                        <input type="checkbox" wire:model="formData.questions.{{ $index }}.required" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                                        <span class="ml-2 text-sm text-gray-600">Required field</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <x-input-error for="formData.questions" class="mt-2" />
                            </div>

                            <div>
                                <x-label for="privacyPolicyUrl" value="Privacy Policy URL" />
                                <x-input id="privacyPolicyUrl" type="url" wire:model="formData.privacy_policy_url" class="mt-1 block w-full" />
                                <x-input-error for="formData.privacy_policy_url" class="mt-2" />
                            </div>

                            <div>
                                <div class="flex items-start">
                                    <div class="flex items-center h-5">
                                        <input type="checkbox" wire:model="formData.context_card.enabled" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    </div>
                                    <div class="ml-3 text-sm">
                                        <label class="font-medium text-gray-700">Enable Context Card</label>
                                        <p class="text-gray-500">Add additional information about your offer</p>
                                    </div>
                                </div>

                                @if($formData['context_card']['enabled'])
                                    <div class="mt-4 space-y-4">
                                        <div>
                                            <x-label for="contextCardTitle" value="Context Card Title" />
                                            <x-input id="contextCardTitle" type="text" wire:model="formData.context_card.title" class="mt-1 block w-full" />
                                            <x-input-error for="formData.context_card.title" class="mt-2" />
                                        </div>

                                        <div>
                                            <x-label for="contextCardContent" value="Context Card Content" />
                                            <textarea id="contextCardContent" wire:model="formData.context_card.content" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                                            <x-input-error for="formData.context_card.content" class="mt-2" />
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                <div class="mt-8 flex justify-between">
                    @if ($currentStep > 1)
                        <button type="button" wire:click="previousStep" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Previous
                        </button>
                    @else
                        <div></div>
                    @endif

                    @if ($currentStep < $totalSteps)
                        <button type="button" wire:click="nextStep" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Next
                        </button>
                    @else
                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Create Campaign
                        </button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
