<div class="space-y-6">
    <form wire:submit.prevent="saveAssignmentRules">
        <!-- Distribution Method -->
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900">Lead Distribution Method</h3>
                <div class="mt-2 max-w-xl text-sm text-gray-500">
                    <p>Choose how new leads should be distributed among team members.</p>
                </div>
                <div class="mt-5 space-y-4">
                    <div class="flex items-center">
                        <input type="radio" id="round-robin" wire:model="assignmentRules.distribution_method" value="round-robin"
                            class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300">
                        <label for="round-robin" class="ml-3">
                            <span class="block text-sm font-medium text-gray-700">Round Robin</span>
                            <span class="block text-sm text-gray-500">Distribute leads equally among team members in sequence</span>
                        </label>
                    </div>
                    <div class="flex items-center">
                        <input type="radio" id="load-balancing" wire:model="assignmentRules.distribution_method" value="load-balancing"
                            class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300">
                        <label for="load-balancing" class="ml-3">
                            <span class="block text-sm font-medium text-gray-700">Load Balancing</span>
                            <span class="block text-sm text-gray-500">Assign leads based on team member's current workload</span>
                        </label>
                    </div>
                    <div class="flex items-center">
                        <input type="radio" id="manual" wire:model="assignmentRules.distribution_method" value="manual"
                            class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300">
                        <label for="manual" class="ml-3">
                            <span class="block text-sm font-medium text-gray-700">Manual Assignment</span>
                            <span class="block text-sm text-gray-500">Manually assign leads to team members</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Auto Assignment Settings -->
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900">Auto Assignment Settings</h3>
                <div class="mt-2 max-w-xl text-sm text-gray-500">
                    <p>Configure automatic lead assignment settings and limitations.</p>
                </div>
                <div class="mt-5 space-y-4">
                    <div class="flex items-center">
                        <input type="checkbox" id="auto-assign" wire:model="assignmentRules.auto_assign"
                            class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="auto-assign" class="ml-2 block text-sm text-gray-900">
                            Enable Automatic Lead Assignment
                        </label>
                    </div>

                    <div class="sm:col-span-4">
                        <label for="max-leads" class="block text-sm font-medium text-gray-700">
                            Maximum Leads Per Day
                        </label>
                        <div class="mt-1">
                            <input type="number" id="max-leads" wire:model="assignmentRules.max_leads_per_day"
                                class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
                        </div>
                        @error('assignmentRules.max_leads_per_day') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Working Hours -->
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900">Working Hours</h3>
                <div class="mt-2 max-w-xl text-sm text-gray-500">
                    <p>Set working hours for lead assignment.</p>
                </div>
                <div class="mt-5 space-y-4">
                    <div class="flex items-center">
                        <input type="checkbox" id="working-hours-enabled" wire:model="assignmentRules.working_hours.enabled"
                            class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="working-hours-enabled" class="ml-2 block text-sm text-gray-900">
                            Enable Working Hours
                        </label>
                    </div>

                    @if($assignmentRules['working_hours']['enabled'])
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="start-time" class="block text-sm font-medium text-gray-700">Start Time</label>
                                <input type="time" id="start-time" wire:model="assignmentRules.working_hours.start"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @error('assignmentRules.working_hours.start') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="end-time" class="block text-sm font-medium text-gray-700">End Time</label>
                                <input type="time" id="end-time" wire:model="assignmentRules.working_hours.end"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @error('assignmentRules.working_hours.end') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Working Days</label>
                            <div class="mt-2 space-y-2">
                                @foreach(['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'] as $day)
                                    <div class="flex items-center">
                                        <input type="checkbox" id="day-{{ $day }}" 
                                            wire:model="assignmentRules.working_hours.workdays" value="{{ $day }}"
                                            class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                        <label for="day-{{ $day }}" class="ml-2 block text-sm text-gray-900">
                                            {{ ucfirst($day) }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Save Button -->
        <div class="flex justify-end">
            <button type="submit"
                class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Save Assignment Rules
            </button>
        </div>
    </form>
</div>
