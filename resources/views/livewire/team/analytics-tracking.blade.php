<div>
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="md:grid md:grid-cols-3 md:gap-6">
            <div class="md:col-span-1">
                <div class="px-4 sm:px-0">
                    <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100">Analytics & Tracking</h3>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Configure your analytics and tracking settings to monitor your team's performance.
                    </p>
                </div>
            </div>

            <div class="mt-5 md:mt-0 md:col-span-2">
                <div class="shadow sm:rounded-md sm:overflow-hidden">
                    <div class="px-4 py-5 bg-white dark:bg-gray-800 space-y-6 sm:p-6">
                        <!-- Google Analytics -->
                        <div>
                            <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100">Google Analytics</h4>
                            <div class="mt-4 flex items-end space-x-4">
                                <div class="flex-grow">
                                    <label for="google_analytics_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                        Measurement ID (G-XXXXXXXXXX)
                                    </label>
                                    <input type="text" wire:model="analytics.google_analytics_id" id="google_analytics_id"
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                        placeholder="G-XXXXXXXXXX">
                                </div>
                                <button type="button" wire:click="verifyGoogleAnalytics"
                                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    Verify
                                </button>
                            </div>
                        </div>

                        <!-- Google Tag Manager -->
                        <div class="mt-6">
                            <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100">Google Tag Manager</h4>
                            <div class="mt-4">
                                <label for="google_tag_manager_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Container ID (GTM-XXXXXX)
                                </label>
                                <input type="text" wire:model="analytics.google_tag_manager_id" id="google_tag_manager_id"
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                    placeholder="GTM-XXXXXX">
                            </div>
                        </div>

                        <!-- Facebook Pixel -->
                        <div class="mt-6">
                            <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100">Facebook Pixel</h4>
                            <div class="mt-4 flex items-end space-x-4">
                                <div class="flex-grow">
                                    <label for="facebook_pixel_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                        Pixel ID
                                    </label>
                                    <input type="text" wire:model="analytics.facebook_pixel_id" id="facebook_pixel_id"
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                        placeholder="XXXXXXXXXXXXXXXXXX">
                                </div>
                                <button type="button" wire:click="verifyFacebookPixel"
                                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    Verify
                                </button>
                            </div>
                        </div>

                        <!-- LinkedIn Insight -->
                        <div class="mt-6">
                            <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100">LinkedIn Insight</h4>
                            <div class="mt-4">
                                <label for="linkedin_insight_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Insight Tag ID
                                </label>
                                <input type="text" wire:model="analytics.linkedin_insight_id" id="linkedin_insight_id"
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                    placeholder="XXXXXXXXXX">
                            </div>
                        </div>

                        <!-- TikTok Pixel -->
                        <div class="mt-6">
                            <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100">TikTok Pixel</h4>
                            <div class="mt-4">
                                <label for="tiktok_pixel_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Pixel ID
                                </label>
                                <input type="text" wire:model="analytics.tiktok_pixel_id" id="tiktok_pixel_id"
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                    placeholder="XXXXXXXXXXXXXXXXXX">
                            </div>
                        </div>

                        <!-- Tracking Options -->
                        <div class="mt-6">
                            <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100">Tracking Options</h4>
                            <div class="mt-4 space-y-4">
                                <div class="flex items-start">
                                    <div class="flex items-center h-5">
                                        <input wire:model="tracking.enable_utm_tracking" id="enable_utm_tracking" type="checkbox"
                                            class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                    </div>
                                    <div class="ml-3 text-sm">
                                        <label for="enable_utm_tracking" class="font-medium text-gray-700 dark:text-gray-300">Enable UTM Tracking</label>
                                        <p class="text-gray-500 dark:text-gray-400">Track campaign source, medium, and other UTM parameters</p>
                                    </div>
                                </div>

                                <div class="flex items-start">
                                    <div class="flex items-center h-5">
                                        <input wire:model="tracking.track_user_events" id="track_user_events" type="checkbox"
                                            class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                    </div>
                                    <div class="ml-3 text-sm">
                                        <label for="track_user_events" class="font-medium text-gray-700 dark:text-gray-300">Track User Events</label>
                                        <p class="text-gray-500 dark:text-gray-400">Monitor user interactions and behavior</p>
                                    </div>
                                </div>

                                <div class="flex items-start">
                                    <div class="flex items-center h-5">
                                        <input wire:model="tracking.track_conversions" id="track_conversions" type="checkbox"
                                            class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                    </div>
                                    <div class="ml-3 text-sm">
                                        <label for="track_conversions" class="font-medium text-gray-700 dark:text-gray-300">Track Conversions</label>
                                        <p class="text-gray-500 dark:text-gray-400">Monitor form submissions and goal completions</p>
                                    </div>
                                </div>

                                <div class="flex items-start">
                                    <div class="flex items-center h-5">
                                        <input wire:model="tracking.track_page_views" id="track_page_views" type="checkbox"
                                            class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                    </div>
                                    <div class="ml-3 text-sm">
                                        <label for="track_page_views" class="font-medium text-gray-700 dark:text-gray-300">Track Page Views</label>
                                        <p class="text-gray-500 dark:text-gray-400">Monitor which pages users visit</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="px-4 py-3 bg-gray-50 dark:bg-gray-700 text-right sm:px-6">
                        <button type="button" wire:click="updateAnalytics"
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
