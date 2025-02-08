<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Filters -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Team</label>
                        <select wire:model.live="selectedTeam" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All Teams</option>
                            @foreach($teams as $team)
                                <option value="{{ $team->id }}">{{ $team->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">User</label>
                        <select wire:model.live="selectedUser" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All Users</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Date Range</label>
                        <select wire:model.live="dateRange" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="today">Today</option>
                            <option value="yesterday">Yesterday</option>
                            <option value="week">Last 7 Days</option>
                            <option value="month">Last 30 Days</option>
                            <option value="custom">Custom Range</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">View</label>
                        <select wire:model.live="view" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="overview">Overview</option>
                            <option value="activities">Activities</option>
                            <option value="sessions">Sessions</option>
                        </select>
                    </div>
                </div>

                @if($dateRange === 'custom')
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 mt-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Start Date</label>
                            <input type="date" wire:model.live="customStartDate" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">End Date</label>
                            <input type="date" wire:model.live="customEndDate" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>
                @endif
            </div>

            @if($activityData)
                <!-- Overview Stats -->
                <div class="grid grid-cols-1 gap-6 mb-6 md:grid-cols-4">
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-medium text-gray-900">Total Activities</h3>
                        <p class="mt-2 text-3xl font-bold text-indigo-600">{{ number_format($activityData['total_activities']) }}</p>
                    </div>

                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-medium text-gray-900">Total Sessions</h3>
                        <p class="mt-2 text-3xl font-bold text-indigo-600">{{ number_format($activityData['total_sessions']) }}</p>
                    </div>

                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-medium text-gray-900">Total Duration</h3>
                        <p class="mt-2 text-3xl font-bold text-indigo-600">{{ gmdate('H:i:s', $activityData['total_duration']) }}</p>
                    </div>

                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-medium text-gray-900">Avg Session Duration</h3>
                        <p class="mt-2 text-3xl font-bold text-indigo-600">{{ gmdate('H:i:s', $activityData['average_session_duration']) }}</p>
                    </div>
                </div>

                @if($view === 'overview')
                    <!-- Activity Charts -->
                    <div class="grid grid-cols-1 gap-6 mb-6 lg:grid-cols-2">
                        <!-- Activity by Hour -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-medium text-gray-900">Activity by Hour</h3>
                                <div class="flex space-x-2">
                                    <button wire:click="$set('chartType', 'hourly')" class="px-3 py-1 text-sm rounded-md {{ $chartType === 'hourly' ? 'bg-indigo-100 text-indigo-700' : 'text-gray-600 hover:bg-gray-100' }}">
                                        Hourly
                                    </button>
                                    <button wire:click="$set('chartType', 'daily')" class="px-3 py-1 text-sm rounded-md {{ $chartType === 'daily' ? 'bg-indigo-100 text-indigo-700' : 'text-gray-600 hover:bg-gray-100' }}">
                                        Daily
                                    </button>
                                </div>
                            </div>
                            <div class="h-64">
                                <!-- Add your chart component here -->
                                <div class="flex h-full items-end space-x-2">
                                    @foreach($activityData['hourly_pattern'] as $hour => $count)
                                        @php
                                            $height = $count > 0 ? ($count / max($activityData['hourly_pattern']) * 100) : 0;
                                        @endphp
                                        <div class="flex-1 flex flex-col items-center">
                                            <div class="w-full bg-indigo-100 rounded-t" style="height: {{ $height }}%"></div>
                                            <span class="text-xs text-gray-600 mt-1">{{ sprintf('%02d', $hour) }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Most Active Sections -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Most Active Sections</h3>
                            <div class="space-y-4">
                                @foreach($activityData['most_active_sections'] as $section => $duration)
                                    <div>
                                        <div class="flex justify-between text-sm font-medium text-gray-900">
                                            <span>{{ ucfirst($section) }}</span>
                                            <span>{{ gmdate('H:i:s', $duration) }}</span>
                                        </div>
                                        <div class="mt-1 w-full bg-gray-200 rounded-full h-2">
                                            @php
                                                $percentage = ($duration / max($activityData['section_durations'])) * 100;
                                            @endphp
                                            <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Peak Hours and Common Activities -->
                    <div class="grid grid-cols-1 gap-6 mb-6 lg:grid-cols-2">
                        <!-- Peak Hours -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Peak Hours</h3>
                            <div class="space-y-4">
                                @foreach($activityData['peak_hours'] as $peak)
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-medium text-gray-900">{{ $peak['formatted_hour'] }}</span>
                                        <span class="text-sm text-gray-600">{{ number_format($peak['activity_count']) }} activities</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Common Activities -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Most Common Activities</h3>
                            <div class="space-y-4">
                                @foreach($activityData['most_common_activities'] as $activity => $count)
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-medium text-gray-900">{{ ucfirst($activity) }}</span>
                                        <span class="text-sm text-gray-600">{{ number_format($count) }} times</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                @if($view === 'activities')
                    <!-- Recent Activities -->
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Recent Activities</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Section</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Duration</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($recentActivities as $activity)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $activity->user->name }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ ucfirst($activity->type) }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ ucfirst($activity->action) }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ ucfirst($activity->section) }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $activity->started_at->diffForHumans() }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $activity->duration ? gmdate('H:i:s', $activity->duration) : '-' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="px-6 py-4 border-t border-gray-200">
                            {{ $recentActivities->links() }}
                        </div>
                    </div>
                @endif

                @if($view === 'sessions')
                    <!-- Active Sessions -->
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Active Sessions</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Device</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Browser</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Platform</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Started</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Activity</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($activeSessions as $session)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $session->user->name }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ ucfirst($session->device_type) }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $session->browser }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $session->platform }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $session->started_at->diffForHumans() }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $session->last_activity_at->diffForHumans() }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            @else
                <div class="bg-white rounded-lg shadow p-6 text-center">
                    <p class="text-gray-500">Select a team or user to view activity data.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
