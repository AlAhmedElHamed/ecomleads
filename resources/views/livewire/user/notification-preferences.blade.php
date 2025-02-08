<div class="min-h-screen bg-gray-100">
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">
                        {{ __('Notification Preferences') }}
                    </h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">
                        {{ __('Manage how and when you receive notifications.') }}
                    </p>
                </div>

                <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
                    @if (session()->has('message'))
                        <div class="mb-4 rounded-md bg-green-50 p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <x-icon name="check-circle" class="h-5 w-5 text-green-400" />
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-green-800">
                                        {{ session('message') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form wire:submit.prevent="updatePreferences">
                        <!-- Notification Channels -->
                        <div class="space-y-6">
                            <div>
                                <h4 class="text-lg font-medium text-gray-900">{{ __('Notification Channels') }}</h4>
                                <p class="mt-1 text-sm text-gray-500">{{ __('Choose how you want to receive notifications.') }}</p>
                                <div class="mt-4 space-y-4">
                                    @foreach($this->channelTypes as $key => $channel)
                                        <div class="relative flex items-start">
                                            <div class="flex items-center h-5">
                                                <input type="checkbox" 
                                                    wire:model="channels.{{ $key }}"
                                                    wire:click="toggleChannel('{{ $key }}')"
                                                    class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                            </div>
                                            <div class="ml-3">
                                                <label class="font-medium text-gray-700">{{ $channel['label'] }}</label>
                                                <p class="text-gray-500">{{ $channel['description'] }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Email Frequency -->
                            @if($channels['email'])
                                <div>
                                    <h4 class="text-lg font-medium text-gray-900">{{ __('Email Frequency') }}</h4>
                                    <p class="mt-1 text-sm text-gray-500">{{ __('Choose how often you want to receive email notifications.') }}</p>
                                    <div class="mt-4">
                                        <select wire:model="emailFrequency" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                            @foreach($this->emailFrequencies as $value => $label)
                                                <option value="{{ $value }}">{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endif

                            <!-- Notification Types -->
                            <div>
                                <div class="flex items-center justify-between">
                                    <h4 class="text-lg font-medium text-gray-900">{{ __('Notification Types') }}</h4>
                                    <div class="flex items-center space-x-4">
                                        <button type="button" wire:click="toggleAllPreferences(true)" class="text-sm text-indigo-600 hover:text-indigo-900">
                                            {{ __('Enable all') }}
                                        </button>
                                        <button type="button" wire:click="toggleAllPreferences(false)" class="text-sm text-indigo-600 hover:text-indigo-900">
                                            {{ __('Disable all') }}
                                        </button>
                                    </div>
                                </div>
                                <p class="mt-1 text-sm text-gray-500">{{ __('Select which notifications you want to receive.') }}</p>
                                <div class="mt-4 space-y-4">
                                    @foreach($this->notificationTypes as $key => $label)
                                        <div class="relative flex items-start">
                                            <div class="flex items-center h-5">
                                                <input type="checkbox" 
                                                    wire:model="preferences.{{ $key }}"
                                                    class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                            </div>
                                            <div class="ml-3 text-sm">
                                                <label class="font-medium text-gray-700">{{ $label }}</label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <button type="submit" class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                {{ __('Save Changes') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
