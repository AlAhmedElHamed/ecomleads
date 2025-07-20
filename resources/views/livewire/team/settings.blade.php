<div>
    <div class="space-y-6">
        <!-- Team Profile -->
        <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100">Team Profile</h3>
                <div class="mt-2 max-w-xl text-sm text-gray-500 dark:text-gray-400">
                    <p>Update your team's basic information.</p>
                </div>
                <form wire:submit="updateTeamProfile" class="mt-5 space-y-6">
                    <div>
                        <label for="teamName" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Team Name</label>
                        <div class="mt-1">
                            <input type="text" wire:model="teamName" id="teamName" class="block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 shadow-sm focus:border-primary focus:ring-primary sm:text-sm">
                        </div>
                        <x-input-error for="teamName" class="mt-2" />
                    </div>

                    <div>
                        <label for="teamLogo" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Team Logo</label>
                        <div class="mt-1 flex items-center space-x-6">
                            <div class="flex-shrink-0 h-16 w-16 rounded-full overflow-hidden bg-gray-100 dark:bg-gray-900">
                                @if($team->logo_path)
                                    <img src="{{ Storage::url($team->logo_path) }}" alt="{{ $team->name }}" class="h-full w-full object-cover">
                                @else
                                    <svg class="h-full w-full text-gray-300 dark:text-gray-600" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                @endif
                            </div>
                            <div>
                                <input type="file" wire:model="teamLogo" id="teamLogo" class="sr-only">
                                <label for="teamLogo" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary cursor-pointer">
                                    Change Logo
                                </label>
                            </div>
                        </div>
                        <x-input-error for="teamLogo" class="mt-2" />
                    </div>

                    <div class="flex justify-end">
                        <x-button>
                            Save Changes
                        </x-button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Notification Settings -->
        <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100">Notification Settings</h3>
                <div class="mt-2 max-w-xl text-sm text-gray-500 dark:text-gray-400">
                    <p>Configure how and when you want to receive notifications.</p>
                </div>
                <form wire:submit="updateNotificationSettings" class="mt-5 space-y-6">
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="flex items-center h-5">
                                <input wire:model="notifications.email_notifications" type="checkbox" class="focus:ring-primary h-4 w-4 text-primary border-gray-300 dark:border-gray-700 rounded">
                            </div>
                            <div class="ml-3 text-sm">
                                <label for="notifications.email_notifications" class="font-medium text-gray-700 dark:text-gray-300">Email Notifications</label>
                                <p class="text-gray-500 dark:text-gray-400">Receive email notifications for important updates.</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="flex items-center h-5">
                                <input wire:model="notifications.slack_notifications" type="checkbox" class="focus:ring-primary h-4 w-4 text-primary border-gray-300 dark:border-gray-700 rounded">
                            </div>
                            <div class="ml-3 text-sm">
                                <label for="notifications.slack_notifications" class="font-medium text-gray-700 dark:text-gray-300">Slack Notifications</label>
                                <p class="text-gray-500 dark:text-gray-400">Receive notifications in your Slack workspace.</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="flex items-center h-5">
                                <input wire:model="notifications.campaign_alerts" type="checkbox" class="focus:ring-primary h-4 w-4 text-primary border-gray-300 dark:border-gray-700 rounded">
                            </div>
                            <div class="ml-3 text-sm">
                                <label for="notifications.campaign_alerts" class="font-medium text-gray-700 dark:text-gray-300">Campaign Alerts</label>
                                <p class="text-gray-500 dark:text-gray-400">Get notified about campaign status changes.</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="flex items-center h-5">
                                <input wire:model="notifications.budget_alerts" type="checkbox" class="focus:ring-primary h-4 w-4 text-primary border-gray-300 dark:border-gray-700 rounded">
                            </div>
                            <div class="ml-3 text-sm">
                                <label for="notifications.budget_alerts" class="font-medium text-gray-700 dark:text-gray-300">Budget Alerts</label>
                                <p class="text-gray-500 dark:text-gray-400">Receive alerts when campaigns approach budget limits.</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <x-button>
                            Save Preferences
                        </x-button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Integrations -->
        <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100">Integrations</h3>
                <div class="mt-2 max-w-xl text-sm text-gray-500 dark:text-gray-400">
                    <p>Connect your team with external services.</p>
                </div>
                <form wire:submit="updateIntegrations" class="mt-5 space-y-6">
                    <div>
                        <label for="integrations.slack_webhook" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Slack Webhook URL</label>
                        <div class="mt-1">
                            <input type="url" wire:model="integrations.slack_webhook" id="integrations.slack_webhook" class="block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 shadow-sm focus:border-primary focus:ring-primary sm:text-sm">
                        </div>
                        <x-input-error for="integrations.slack_webhook" class="mt-2" />
                    </div>

                    <div>
                        <label for="integrations.google_analytics" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Google Analytics ID</label>
                        <div class="mt-1">
                            <input type="text" wire:model="integrations.google_analytics" id="integrations.google_analytics" class="block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 shadow-sm focus:border-primary focus:ring-primary sm:text-sm">
                        </div>
                        <x-input-error for="integrations.google_analytics" class="mt-2" />
                    </div>

                    <div>
                        <label for="integrations.facebook_pixel" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Facebook Pixel ID</label>
                        <div class="mt-1">
                            <input type="text" wire:model="integrations.facebook_pixel" id="integrations.facebook_pixel" class="block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 shadow-sm focus:border-primary focus:ring-primary sm:text-sm">
                        </div>
                        <x-input-error for="integrations.facebook_pixel" class="mt-2" />
                    </div>

                    <div class="flex justify-end">
                        <x-button>
                            Save Integrations
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
