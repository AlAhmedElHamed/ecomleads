<div>
    <div class="bg-white shadow-sm rounded-lg">
        <form wire:submit="save" class="divide-y divide-gray-200">
            <!-- Basic Information -->
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">Basic Information</h2>
                <p class="mt-1 text-sm text-gray-500">Update your team's basic information.</p>

                <div class="mt-6 grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                    <div class="sm:col-span-4">
                        <x-label for="name" value="Team Name" />
                        <x-input id="name" type="text" wire:model="name" class="mt-1 block w-full" />
                        <x-input-error for="name" class="mt-2" />
                    </div>

                    <div class="sm:col-span-6">
                        <x-label for="description" value="Description" />
                        <x-textarea id="description" wire:model="description" rows="3" class="mt-1 block w-full" />
                        <x-input-error for="description" class="mt-2" />
                    </div>

                    <div class="sm:col-span-6">
                        <x-label for="logo" value="Team Logo" />
                        <div class="mt-2 flex items-center">
                            @if ($team->logo)
                                <div class="mr-4">
                                    <img src="{{ Storage::url($team->logo) }}" alt="Team logo" class="h-12 w-12 rounded-full">
                                </div>
                            @endif
                            <input type="file" wire:model="logo" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        </div>
                        <x-input-error for="logo" class="mt-2" />
                    </div>
                </div>
            </div>

            <!-- Notification Preferences -->
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">Notification Preferences</h2>
                <p class="mt-1 text-sm text-gray-500">Configure how and when you want to receive notifications.</p>

                <div class="mt-6 space-y-6">
                    @foreach(['campaign_status', 'lead_assignment', 'budget_alerts', 'team_updates'] as $type)
                        <div class="flex items-center justify-between">
                            <label class="text-sm font-medium text-gray-700">{{ str_replace('_', ' ', ucfirst($type)) }}</label>
                            <select wire:model="settings.notification_preferences.{{ $type }}" class="mt-1 block w-48 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @foreach($this->getNotificationOptions() as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Campaign Settings -->
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">Default Campaign Settings</h2>
                <p class="mt-1 text-sm text-gray-500">Set default thresholds and behaviors for campaigns.</p>

                <div class="mt-6 space-y-6">
                    <div>
                        <x-label for="budget_warning" value="Budget Warning Threshold (%)" />
                        <x-input type="number" id="budget_warning" wire:model="settings.default_campaign_settings.budget_warning_threshold" class="mt-1 block w-full" min="0" max="100" />
                        <x-input-error for="settings.default_campaign_settings.budget_warning_threshold" class="mt-2" />
                    </div>

                    <div>
                        <x-label for="auto_pause" value="Auto-Pause Threshold (%)" />
                        <x-input type="number" id="auto_pause" wire:model="settings.default_campaign_settings.auto_pause_threshold" class="mt-1 block w-full" min="0" max="100" />
                        <x-input-error for="settings.default_campaign_settings.auto_pause_threshold" class="mt-2" />
                    </div>
                </div>
            </div>

            <!-- Lead Assignment -->
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">Lead Assignment</h2>
                <p class="mt-1 text-sm text-gray-500">Configure how leads are assigned to team members.</p>

                <div class="mt-6 space-y-6">
                    <div>
                        <x-label for="assignment_mode" value="Assignment Mode" />
                        <select id="assignment_mode" wire:model="settings.lead_assignment.mode" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @foreach($this->getLeadAssignmentModes() as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" wire:model="settings.lead_assignment.auto_assign" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        <label class="ml-2 block text-sm text-gray-900">Enable automatic assignment</label>
                    </div>
                </div>
            </div>

            <!-- Working Hours -->
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-medium text-gray-900">Working Hours</h2>
                        <p class="mt-1 text-sm text-gray-500">Set your team's working hours for lead assignment and notifications.</p>
                    </div>
                    <button type="button" wire:click="addWorkingHours" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Add Hours
                    </button>
                </div>

                <div class="mt-6 space-y-4">
                    @foreach($settings['working_hours'] as $index => $hours)
                        <div class="flex items-center space-x-4">
                            <select wire:model="settings.working_hours.{{ $index }}.day" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @foreach($this->getDays() as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>

                            <input type="time" wire:model="settings.working_hours.{{ $index }}.start" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <span class="text-gray-500">to</span>
                            <input type="time" wire:model="settings.working_hours.{{ $index }}.end" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                            <button type="button" wire:click="removeWorkingHours({{ $index }})" class="text-red-600 hover:text-red-900">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Integrations -->
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">Integrations</h2>
                <p class="mt-1 text-sm text-gray-500">Connect your team with external services.</p>

                <div class="mt-6 space-y-6">
                    <div>
                        <x-label for="slack_webhook" value="Slack Webhook URL" />
                        <x-input type="url" id="slack_webhook" wire:model="settings.integrations.slack_webhook" class="mt-1 block w-full" />
                        <x-input-error for="settings.integrations.slack_webhook" class="mt-2" />
                    </div>

                    <div>
                        <x-label for="crm_api_key" value="CRM API Key" />
                        <x-input type="password" id="crm_api_key" wire:model="settings.integrations.crm_api_key" class="mt-1 block w-full" />
                        <x-input-error for="settings.integrations.crm_api_key" class="mt-2" />
                    </div>
                </div>
            </div>

            <!-- Performance Metrics -->
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">Performance Targets</h2>
                <p class="mt-1 text-sm text-gray-500">Set target metrics for your team's performance.</p>

                <div class="mt-6 space-y-6">
                    <div>
                        <x-label for="target_cpl" value="Target Cost per Lead ($)" />
                        <x-input type="number" id="target_cpl" wire:model="settings.performance_metrics.target_cpl" class="mt-1 block w-full" step="0.01" min="0" />
                        <x-input-error for="settings.performance_metrics.target_cpl" class="mt-2" />
                    </div>

                    <div>
                        <x-label for="target_conversion_rate" value="Target Conversion Rate (%)" />
                        <x-input type="number" id="target_conversion_rate" wire:model="settings.performance_metrics.target_conversion_rate" class="mt-1 block w-full" min="0" max="100" />
                        <x-input-error for="settings.performance_metrics.target_conversion_rate" class="mt-2" />
                    </div>
                </div>
            </div>

            <!-- Save Button -->
            <div class="p-6">
                <div class="flex justify-end space-x-3">
                    <x-danger-button type="button" wire:click="confirmDelete">
                        Delete Team
                    </x-danger-button>
                    <x-button>
                        Save Changes
                    </x-button>
                </div>
            </div>
        </form>
    </div>

    <!-- Delete Team Modal -->
    <x-modal wire:model="showDeleteModal">
        <div class="p-6">
            <h2 class="text-lg font-medium text-gray-900">Delete Team</h2>
            <p class="mt-1 text-sm text-gray-600">
                Are you sure you want to delete this team? This action cannot be undone.
            </p>
            <div class="mt-6 flex justify-end space-x-3">
                <x-secondary-button wire:click="$set('showDeleteModal', false)">
                    Cancel
                </x-secondary-button>
                <x-danger-button wire:click="deleteTeam">
                    Delete Team
                </x-danger-button>
            </div>
        </div>
    </x-modal>
</div>
