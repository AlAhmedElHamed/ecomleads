<div>
    <!-- Header -->
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-base font-semibold leading-6 text-gray-900">{{ __('System Configuration') }}</h1>
            <p class="mt-2 text-sm text-gray-700">{{ __('Manage system-wide settings and configurations.') }}</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
            <button
                wire:click="optimizeSystem"
                type="button"
                class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500"
            >
                <x-icon name="cog" class="h-5 w-5 mr-2"/>
                {{ __('Optimize System') }}
            </button>
        </div>
    </div>

    <!-- Tabs -->
    <div class="mt-8 border-b border-gray-200">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            @foreach(['general' => 'General', 'mail' => 'Mail', 'social' => 'Social Login', 'api' => 'API', 'cache' => 'Cache', 'queue' => 'Queue'] as $tab => $label)
                <button
                    wire:click="$set('activeTab', '{{ $tab }}')"
                    class="{{ $activeTab === $tab ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }} whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium"
                >
                    {{ __($label) }}
                </button>
            @endforeach
        </nav>
    </div>

    <!-- Tab Content -->
    <div class="mt-8">
        <!-- General Settings -->
        <div x-show="$wire.activeTab === 'general'" class="space-y-6">
            <div class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">
                <div>
                    <x-label for="app_name" value="{{ __('Application Name') }}" />
                    <x-input id="app_name" type="text" class="mt-1 block w-full" wire:model="settings.app_name" />
                    <x-input-error for="settings.app_name" class="mt-2" />
                </div>

                <div>
                    <x-label for="app_url" value="{{ __('Application URL') }}" />
                    <x-input id="app_url" type="url" class="mt-1 block w-full" wire:model="settings.app_url" />
                    <x-input-error for="settings.app_url" class="mt-2" />
                </div>

                <div>
                    <x-label for="timezone" value="{{ __('Timezone') }}" />
                    <select id="timezone" class="mt-1 block w-full" wire:model="settings.timezone">
                        @foreach($timezones as $tz)
                            <option value="{{ $tz }}">{{ $tz }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <x-label for="date_format" value="{{ __('Date Format') }}" />
                    <x-input id="date_format" type="text" class="mt-1 block w-full" wire:model="settings.date_format" />
                </div>
            </div>

            <!-- Maintenance Mode -->
            <div class="rounded-lg bg-white shadow">
                <div class="px-4 py-5 sm:p-6">
                    <div class="sm:flex sm:items-start sm:justify-between">
                        <div>
                            <h3 class="text-base font-semibold leading-6 text-gray-900">{{ __('Maintenance Mode') }}</h3>
                            <div class="mt-2 text-sm text-gray-500">
                                <p>{{ __('When enabled, a maintenance mode page will be shown for all requests.') }}</p>
                            </div>
                        </div>
                        <div class="mt-5 sm:ml-6 sm:mt-0">
                            <button
                                wire:click="toggleMaintenanceMode"
                                type="button"
                                class="{{ $maintenanceMode ? 'bg-red-600 hover:bg-red-500' : 'bg-green-600 hover:bg-green-500' }} rounded-md px-3 py-2 text-sm font-semibold text-white shadow-sm"
                            >
                                {{ $maintenanceMode ? __('Disable Maintenance Mode') : __('Enable Maintenance Mode') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mail Settings -->
        <div x-show="$wire.activeTab === 'mail'" class="space-y-6">
            <div class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">
                <div>
                    <x-label for="mail_driver" value="{{ __('Mail Driver') }}" />
                    <select id="mail_driver" class="mt-1 block w-full" wire:model="settings.mail_driver">
                        <option value="smtp">SMTP</option>
                        <option value="mailgun">Mailgun</option>
                        <option value="ses">Amazon SES</option>
                        <option value="postmark">Postmark</option>
                    </select>
                </div>

                <div>
                    <x-label for="mail_host" value="{{ __('Mail Host') }}" />
                    <x-input id="mail_host" type="text" class="mt-1 block w-full" wire:model="settings.mail_host" />
                </div>

                <div>
                    <x-label for="mail_port" value="{{ __('Mail Port') }}" />
                    <x-input id="mail_port" type="number" class="mt-1 block w-full" wire:model="settings.mail_port" />
                </div>

                <div>
                    <x-label for="mail_encryption" value="{{ __('Encryption') }}" />
                    <select id="mail_encryption" class="mt-1 block w-full" wire:model="settings.mail_encryption">
                        <option value="tls">TLS</option>
                        <option value="ssl">SSL</option>
                        <option value="">None</option>
                    </select>
                </div>
            </div>

            <!-- Test Email -->
            <div class="rounded-lg bg-white shadow">
                <div class="px-4 py-5 sm:p-6">
                    <div class="sm:flex sm:items-start sm:justify-between">
                        <div>
                            <h3 class="text-base font-semibold leading-6 text-gray-900">{{ __('Test Email Configuration') }}</h3>
                            <div class="mt-2 text-sm text-gray-500">
                                <p>{{ __('Send a test email to verify your configuration.') }}</p>
                            </div>
                        </div>
                        <div class="mt-5 sm:ml-6 sm:mt-0">
                            <button
                                wire:click="testEmailConfiguration"
                                type="button"
                                class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500"
                            >
                                {{ __('Send Test Email') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cache Settings -->
        <div x-show="$wire.activeTab === 'cache'" class="space-y-6">
            <div class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">
                <div>
                    <x-label for="cache_driver" value="{{ __('Cache Driver') }}" />
                    <select id="cache_driver" class="mt-1 block w-full" wire:model="settings.cache_driver">
                        <option value="file">File</option>
                        <option value="redis">Redis</option>
                        <option value="memcached">Memcached</option>
                    </select>
                </div>

                <div>
                    <x-label for="cache_prefix" value="{{ __('Cache Prefix') }}" />
                    <x-input id="cache_prefix" type="text" class="mt-1 block w-full" wire:model="settings.cache_prefix" />
                </div>
            </div>

            <!-- Cache Management -->
            <div class="rounded-lg bg-white shadow">
                <div class="px-4 py-5 sm:p-6">
                    <div class="sm:flex sm:items-start sm:justify-between">
                        <div>
                            <h3 class="text-base font-semibold leading-6 text-gray-900">{{ __('Cache Management') }}</h3>
                            <div class="mt-2 text-sm text-gray-500">
                                <p>{{ __('Clear various types of application cache.') }}</p>
                            </div>
                        </div>
                        <div class="mt-5 sm:ml-6 sm:mt-0 space-x-3">
                            <button
                                wire:click="clearCache('config')"
                                type="button"
                                class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                            >
                                {{ __('Clear Config') }}
                            </button>
                            <button
                                wire:click="clearCache('cache')"
                                type="button"
                                class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
                            >
                                {{ __('Clear Cache') }}
                            </button>
                            <button
                                wire:click="clearCache('all')"
                                type="button"
                                class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500"
                            >
                                {{ __('Clear All Cache') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Queue Settings -->
        <div x-show="$wire.activeTab === 'queue'" class="space-y-6">
            <div class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">
                <div>
                    <x-label for="queue_connection" value="{{ __('Queue Connection') }}" />
                    <select id="queue_connection" class="mt-1 block w-full" wire:model="settings.queue_connection">
                        <option value="sync">Sync</option>
                        <option value="database">Database</option>
                        <option value="redis">Redis</option>
                        <option value="beanstalkd">Beanstalkd</option>
                    </select>
                </div>

                <div>
                    <x-label for="queue_failed_driver" value="{{ __('Failed Queue Driver') }}" />
                    <select id="queue_failed_driver" class="mt-1 block w-full" wire:model="settings.queue_failed_driver">
                        <option value="database">Database</option>
                        <option value="dynamodb">DynamoDB</option>
                    </select>
                </div>
            </div>

            <!-- Queue Statistics -->
            <div class="rounded-lg bg-white shadow">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">{{ __('Queue Statistics') }}</h3>
                    <dl class="mt-4 grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
                            <dt class="truncate text-sm font-medium text-gray-500">{{ __('Active Jobs') }}</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">
                                {{ $queueStats['jobs_count'] }}
                            </dd>
                        </div>
                        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
                            <dt class="truncate text-sm font-medium text-gray-500">{{ __('Failed Jobs') }}</dt>
                            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">
                                {{ $queueStats['failed_jobs_count'] }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- Save Button -->
    <div class="mt-6 flex justify-end">
        <button
            wire:click="saveSettings"
            type="button"
            class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
        >
            {{ __('Save Settings') }}
        </button>
    </div>
</div>
