<div>
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="md:grid md:grid-cols-3 md:gap-6">
            <div class="md:col-span-1">
                <div class="px-4 sm:px-0">
                    <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100">Communication Hub</h3>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Configure your team's communication preferences and notification settings.
                    </p>
                </div>
            </div>

            <div class="mt-5 md:mt-0 md:col-span-2">
                <div class="shadow sm:rounded-md sm:overflow-hidden">
                    <!-- Slack Integration -->
                    <div class="px-4 py-5 bg-white dark:bg-gray-800 space-y-6 sm:p-6">
                        <div>
                            <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100">Slack Integration</h4>
                            <div class="mt-4 space-y-4">
                                <div class="flex items-start">
                                    <div class="flex items-center h-5">
                                        <input wire:model="slackConfig.enabled" id="slack_enabled" type="checkbox"
                                            class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                    </div>
                                    <div class="ml-3 text-sm">
                                        <label for="slack_enabled" class="font-medium text-gray-700 dark:text-gray-300">Enable Slack Integration</label>
                                        <p class="text-gray-500 dark:text-gray-400">Receive notifications and updates in your Slack workspace</p>
                                    </div>
                                </div>

                                <div class="space-y-4" x-show="$wire.slackConfig.enabled">
                                    <div>
                                        <label for="webhook_url" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                            Webhook URL
                                        </label>
                                        <input type="text" wire:model="slackConfig.webhook_url" id="webhook_url"
                                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                            placeholder="https://hooks.slack.com/services/...">
                                    </div>

                                    <div>
                                        <label for="channel" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                            Channel
                                        </label>
                                        <input type="text" wire:model="slackConfig.channel" id="channel"
                                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                            placeholder="#marketing">
                                    </div>

                                    <div>
                                        <label for="username" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                            Bot Username (Optional)
                                        </label>
                                        <input type="text" wire:model="slackConfig.username" id="username"
                                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                            placeholder="EcomLeads Bot">
                                    </div>

                                    <div>
                                        <label for="icon_emoji" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                            Bot Icon Emoji (Optional)
                                        </label>
                                        <input type="text" wire:model="slackConfig.icon_emoji" id="icon_emoji"
                                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                            placeholder=":robot_face:">
                                    </div>

                                    <div class="flex justify-end">
                                        <button type="button" wire:click="testSlackWebhook"
                                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                            Test Webhook
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Email Notifications -->
                        <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100">Email Notifications</h4>
                            <div class="mt-4 space-y-4">
                                <div>
                                    <label for="notification_email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                        Notification Email
                                    </label>
                                    <div class="mt-1 flex rounded-md shadow-sm">
                                        <input type="email" wire:model="emailConfig.notification_email" id="notification_email"
                                            class="flex-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                            placeholder="team@example.com">
                                        <button type="button" wire:click="testEmailNotifications"
                                            class="ml-3 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                            Test
                                        </button>
                                    </div>
                                </div>

                                <div class="space-y-4">
                                    <div class="flex items-start">
                                        <div class="flex items-center h-5">
                                            <input wire:model="emailConfig.daily_digest" id="daily_digest" type="checkbox"
                                                class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                        </div>
                                        <div class="ml-3 text-sm">
                                            <label for="daily_digest" class="font-medium text-gray-700 dark:text-gray-300">Daily Digest</label>
                                            <p class="text-gray-500 dark:text-gray-400">Receive a daily summary of activities</p>
                                        </div>
                                    </div>

                                    <div class="flex items-start">
                                        <div class="flex items-center h-5">
                                            <input wire:model="emailConfig.weekly_report" id="weekly_report" type="checkbox"
                                                class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                        </div>
                                        <div class="ml-3 text-sm">
                                            <label for="weekly_report" class="font-medium text-gray-700 dark:text-gray-300">Weekly Report</label>
                                            <p class="text-gray-500 dark:text-gray-400">Receive detailed weekly performance reports</p>
                                        </div>
                                    </div>

                                    <div class="flex items-start">
                                        <div class="flex items-center h-5">
                                            <input wire:model="emailConfig.campaign_alerts" id="campaign_alerts" type="checkbox"
                                                class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                        </div>
                                        <div class="ml-3 text-sm">
                                            <label for="campaign_alerts" class="font-medium text-gray-700 dark:text-gray-300">Campaign Alerts</label>
                                            <p class="text-gray-500 dark:text-gray-400">Get notified about campaign status changes</p>
                                        </div>
                                    </div>

                                    <div class="flex items-start">
                                        <div class="flex items-center h-5">
                                            <input wire:model="emailConfig.lead_notifications" id="lead_notifications" type="checkbox"
                                                class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                        </div>
                                        <div class="ml-3 text-sm">
                                            <label for="lead_notifications" class="font-medium text-gray-700 dark:text-gray-300">Lead Notifications</label>
                                            <p class="text-gray-500 dark:text-gray-400">Receive notifications for new leads</p>
                                        </div>
                                    </div>

                                    <div class="flex items-start">
                                        <div class="flex items-center h-5">
                                            <input wire:model="emailConfig.team_updates" id="team_updates" type="checkbox"
                                                class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                        </div>
                                        <div class="ml-3 text-sm">
                                            <label for="team_updates" class="font-medium text-gray-700 dark:text-gray-300">Team Updates</label>
                                            <p class="text-gray-500 dark:text-gray-400">Get notified about team changes</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Team Notification Preferences -->
                        <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100">Team Notification Preferences</h4>
                            <div class="mt-4 space-y-4">
                                <div class="flex items-start">
                                    <div class="flex items-center h-5">
                                        <input wire:model="teamNotifications.enable_in_app" id="enable_in_app" type="checkbox"
                                            class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                    </div>
                                    <div class="ml-3 text-sm">
                                        <label for="enable_in_app" class="font-medium text-gray-700 dark:text-gray-300">In-App Notifications</label>
                                        <p class="text-gray-500 dark:text-gray-400">Show notifications within the application</p>
                                    </div>
                                </div>

                                <div class="flex items-start">
                                    <div class="flex items-center h-5">
                                        <input wire:model="teamNotifications.enable_desktop" id="enable_desktop" type="checkbox"
                                            class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                    </div>
                                    <div class="ml-3 text-sm">
                                        <label for="enable_desktop" class="font-medium text-gray-700 dark:text-gray-300">Desktop Notifications</label>
                                        <p class="text-gray-500 dark:text-gray-400">Show browser notifications on desktop</p>
                                    </div>
                                </div>

                                <div class="flex items-start">
                                    <div class="flex items-center h-5">
                                        <input wire:model="teamNotifications.enable_mobile" id="enable_mobile" type="checkbox"
                                            class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                    </div>
                                    <div class="ml-3 text-sm">
                                        <label for="enable_mobile" class="font-medium text-gray-700 dark:text-gray-300">Mobile Notifications</label>
                                        <p class="text-gray-500 dark:text-gray-400">Receive push notifications on mobile devices</p>
                                    </div>
                                </div>

                                <div class="flex items-start">
                                    <div class="flex items-center h-5">
                                        <input wire:model="teamNotifications.important_only" id="important_only" type="checkbox"
                                            class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                    </div>
                                    <div class="ml-3 text-sm">
                                        <label for="important_only" class="font-medium text-gray-700 dark:text-gray-300">Important Notifications Only</label>
                                        <p class="text-gray-500 dark:text-gray-400">Only receive high-priority notifications</p>
                                    </div>
                                </div>

                                <div class="flex items-start">
                                    <div class="flex items-center h-5">
                                        <input wire:model="teamNotifications.quiet_hours_enabled" id="quiet_hours_enabled" type="checkbox"
                                            class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                    </div>
                                    <div class="ml-3 text-sm">
                                        <label for="quiet_hours_enabled" class="font-medium text-gray-700 dark:text-gray-300">Enable Quiet Hours</label>
                                        <p class="text-gray-500 dark:text-gray-400">Mute notifications during specific hours</p>
                                    </div>
                                </div>

                                <div class="space-y-4" x-show="$wire.teamNotifications.quiet_hours_enabled">
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label for="quiet_hours_start" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                Start Time
                                            </label>
                                            <input type="time" wire:model="teamNotifications.quiet_hours_start" id="quiet_hours_start"
                                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                        </div>
                                        <div>
                                            <label for="quiet_hours_end" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                End Time
                                            </label>
                                            <input type="time" wire:model="teamNotifications.quiet_hours_end" id="quiet_hours_end"
                                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="px-4 py-3 bg-gray-50 dark:bg-gray-700 text-right sm:px-6">
                        <button type="button" wire:click="updateCommunicationSettings"
                            class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Save Changes
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-notification />
</div>
