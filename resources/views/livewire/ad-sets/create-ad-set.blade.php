<div>
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-2xl font-semibold text-gray-900">Create Ad Set</h1>
                <p class="mt-2 text-sm text-gray-700">Create a new ad set for campaign: {{ $campaign->name }}</p>
            </div>
        </div>

        <form wire:submit="save" class="mt-8 space-y-8">
            @error('general')
                <div class="rounded-md bg-red-50 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">{{ $message }}</h3>
                        </div>
                    </div>
                </div>
            @enderror

            <div class="space-y-8 divide-y divide-gray-200">
                <div class="space-y-6">
                    <div>
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Basic Information</h3>
                        <p class="mt-1 text-sm text-gray-500">Set the basic details for your ad set.</p>
                    </div>

                    <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                        <!-- Name -->
                        <div class="sm:col-span-4">
                            <label for="name" class="block text-sm font-medium text-gray-700">Ad Set Name</label>
                            <div class="mt-1">
                                <input type="text" wire:model="name" id="name" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            </div>
                            @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <!-- Optimization Goal -->
                        <div class="sm:col-span-3">
                            <label for="optimization_goal" class="block text-sm font-medium text-gray-700">Optimization Goal</label>
                            <div class="mt-1">
                                <select wire:model="optimization_goal" id="optimization_goal" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    <option value="">Select Goal</option>
                                    @foreach($optimizationGoals as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('optimization_goal') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <!-- Billing Event -->
                        <div class="sm:col-span-3">
                            <label for="billing_event" class="block text-sm font-medium text-gray-700">Billing Event</label>
                            <div class="mt-1">
                                <select wire:model="billing_event" id="billing_event" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    <option value="">Select Event</option>
                                    @foreach($billingEvents as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('billing_event') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="pt-8 space-y-6">
                    <div>
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Budget & Schedule</h3>
                        <p class="mt-1 text-sm text-gray-500">Set your budget and schedule preferences.</p>
                    </div>

                    <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                        <!-- Daily Budget -->
                        <div class="sm:col-span-3">
                            <label for="daily_budget" class="block text-sm font-medium text-gray-700">Daily Budget</label>
                            <div class="mt-1">
                                <div class="relative rounded-md shadow-sm">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                        <span class="text-gray-500 sm:text-sm">$</span>
                                    </div>
                                    <input type="number" wire:model="daily_budget" id="daily_budget" step="0.01" class="block w-full rounded-md border-gray-300 pl-7 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="0.00">
                                </div>
                            </div>
                            @error('daily_budget') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <!-- Lifetime Budget -->
                        <div class="sm:col-span-3">
                            <label for="lifetime_budget" class="block text-sm font-medium text-gray-700">Lifetime Budget</label>
                            <div class="mt-1">
                                <div class="relative rounded-md shadow-sm">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                        <span class="text-gray-500 sm:text-sm">$</span>
                                    </div>
                                    <input type="number" wire:model="lifetime_budget" id="lifetime_budget" step="0.01" class="block w-full rounded-md border-gray-300 pl-7 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="0.00">
                                </div>
                            </div>
                            @error('lifetime_budget') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <!-- Start Time -->
                        <div class="sm:col-span-3">
                            <label for="start_time" class="block text-sm font-medium text-gray-700">Start Date</label>
                            <div class="mt-1">
                                <input type="date" wire:model="start_time" id="start_time" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            </div>
                            @error('start_time') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <!-- End Time -->
                        <div class="sm:col-span-3">
                            <label for="end_time" class="block text-sm font-medium text-gray-700">End Date</label>
                            <div class="mt-1">
                                <input type="date" wire:model="end_time" id="end_time" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            </div>
                            @error('end_time') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="pt-8 space-y-6">
                    <div>
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Bidding</h3>
                        <p class="mt-1 text-sm text-gray-500">Configure your bidding strategy and amount.</p>
                    </div>

                    <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                        <!-- Bid Strategy -->
                        <div class="sm:col-span-3">
                            <label for="bid_strategy" class="block text-sm font-medium text-gray-700">Bid Strategy</label>
                            <div class="mt-1">
                                <select wire:model="bid_strategy" id="bid_strategy" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    @foreach($bidStrategies as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('bid_strategy') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <!-- Bid Amount -->
                        <div class="sm:col-span-3">
                            <label for="bid_amount" class="block text-sm font-medium text-gray-700">Bid Amount</label>
                            <div class="mt-1">
                                <div class="relative rounded-md shadow-sm">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                        <span class="text-gray-500 sm:text-sm">$</span>
                                    </div>
                                    <input type="number" wire:model="bid_amount" id="bid_amount" step="0.01" class="block w-full rounded-md border-gray-300 pl-7 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="0.00">
                                </div>
                            </div>
                            @error('bid_amount') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="pt-8 space-y-6">
                    <div>
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Targeting</h3>
                        <p class="mt-1 text-sm text-gray-500">Define your target audience.</p>
                    </div>

                    <div class="space-y-6">
                        <!-- Age Range -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Age Range</label>
                            <div class="mt-2 flex items-center space-x-4">
                                <div>
                                    <label for="age_min" class="sr-only">Minimum Age</label>
                                    <input type="number" wire:model="targeting.age_min" id="age_min" min="13" max="65" class="block w-20 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                </div>
                                <span class="text-gray-500">to</span>
                                <div>
                                    <label for="age_max" class="sr-only">Maximum Age</label>
                                    <input type="number" wire:model="targeting.age_max" id="age_max" min="13" max="65" class="block w-20 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                </div>
                            </div>
                        </div>

                        <!-- Gender -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Gender</label>
                            <div class="mt-2 space-x-4">
                                <label class="inline-flex items-center">
                                    <input type="checkbox" wire:model="targeting.genders" value="1" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                    <span class="ml-2">Men</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="checkbox" wire:model="targeting.genders" value="2" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                    <span class="ml-2">Women</span>
                                </label>
                            </div>
                        </div>

                        <!-- Locations -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Locations</label>
                            <div class="mt-2 space-y-4">
                                <!-- Countries -->
                                <div>
                                    <label for="countries" class="block text-sm font-medium text-gray-700">Countries</label>
                                    <div class="mt-1">
                                        <input type="text" id="countries" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Enter a country">
                                    </div>
                                    <div class="mt-2 flex flex-wrap gap-2">
                                        @foreach($targeting['geo_locations']['countries'] as $index => $country)
                                            <span class="inline-flex items-center rounded-full bg-indigo-100 py-0.5 pl-2 pr-0.5 text-sm font-medium text-indigo-700">
                                                {{ $country }}
                                                <button type="button" wire:click="removeLocation('countries', {{ $index }})" class="ml-0.5 inline-flex h-4 w-4 flex-shrink-0 items-center justify-center rounded-full text-indigo-400 hover:bg-indigo-200 hover:text-indigo-500 focus:bg-indigo-500 focus:text-white focus:outline-none">
                                                    <span class="sr-only">Remove country</span>
                                                    <svg class="h-2 w-2" stroke="currentColor" fill="none" viewBox="0 0 8 8">
                                                        <path stroke-linecap="round" stroke-width="1.5" d="M1 1l6 6m0-6L1 7" />
                                                    </svg>
                                                </button>
                                            </span>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Cities -->
                                <div>
                                    <label for="cities" class="block text-sm font-medium text-gray-700">Cities</label>
                                    <div class="mt-1">
                                        <input type="text" id="cities" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Enter a city">
                                    </div>
                                    <div class="mt-2 flex flex-wrap gap-2">
                                        @foreach($targeting['geo_locations']['cities'] as $index => $city)
                                            <span class="inline-flex items-center rounded-full bg-indigo-100 py-0.5 pl-2 pr-0.5 text-sm font-medium text-indigo-700">
                                                {{ $city }}
                                                <button type="button" wire:click="removeLocation('cities', {{ $index }})" class="ml-0.5 inline-flex h-4 w-4 flex-shrink-0 items-center justify-center rounded-full text-indigo-400 hover:bg-indigo-200 hover:text-indigo-500 focus:bg-indigo-500 focus:text-white focus:outline-none">
                                                    <span class="sr-only">Remove city</span>
                                                    <svg class="h-2 w-2" stroke="currentColor" fill="none" viewBox="0 0 8 8">
                                                        <path stroke-linecap="round" stroke-width="1.5" d="M1 1l6 6m0-6L1 7" />
                                                    </svg>
                                                </button>
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Interests -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Interests</label>
                            <div class="mt-2">
                                <input type="text" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Enter an interest">
                            </div>
                            <div class="mt-2 flex flex-wrap gap-2">
                                @foreach($targeting['interests'] as $index => $interest)
                                    <span class="inline-flex items-center rounded-full bg-indigo-100 py-0.5 pl-2 pr-0.5 text-sm font-medium text-indigo-700">
                                        {{ $interest }}
                                        <button type="button" wire:click="removeInterest({{ $index }})" class="ml-0.5 inline-flex h-4 w-4 flex-shrink-0 items-center justify-center rounded-full text-indigo-400 hover:bg-indigo-200 hover:text-indigo-500 focus:bg-indigo-500 focus:text-white focus:outline-none">
                                            <span class="sr-only">Remove interest</span>
                                            <svg class="h-2 w-2" stroke="currentColor" fill="none" viewBox="0 0 8 8">
                                                <path stroke-linecap="round" stroke-width="1.5" d="M1 1l6 6m0-6L1 7" />
                                            </svg>
                                        </button>
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <!-- Behaviors -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Behaviors</label>
                            <div class="mt-2">
                                <input type="text" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Enter a behavior">
                            </div>
                            <div class="mt-2 flex flex-wrap gap-2">
                                @foreach($targeting['behaviors'] as $index => $behavior)
                                    <span class="inline-flex items-center rounded-full bg-indigo-100 py-0.5 pl-2 pr-0.5 text-sm font-medium text-indigo-700">
                                        {{ $behavior }}
                                        <button type="button" wire:click="removeBehavior({{ $index }})" class="ml-0.5 inline-flex h-4 w-4 flex-shrink-0 items-center justify-center rounded-full text-indigo-400 hover:bg-indigo-200 hover:text-indigo-500 focus:bg-indigo-500 focus:text-white focus:outline-none">
                                            <span class="sr-only">Remove behavior</span>
                                            <svg class="h-2 w-2" stroke="currentColor" fill="none" viewBox="0 0 8 8">
                                                <path stroke-linecap="round" stroke-width="1.5" d="M1 1l6 6m0-6L1 7" />
                                            </svg>
                                        </button>
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-5">
                <div class="flex justify-end gap-x-3">
                    <a href="{{ route('campaigns.show', $campaign) }}" class="rounded-md bg-white py-2 px-3 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex justify-center rounded-md bg-indigo-600 py-2 px-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                        Create Ad Set
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
