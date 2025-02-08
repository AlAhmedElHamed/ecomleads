<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-card shadow-sm rounded-lg">
                <div class="p-6">
                    <h2 class="text-2xl font-semibold text-foreground mb-6">Create Report</h2>

                    <form action="{{ route('admin.reports.store') }}" method="POST">
                        @csrf

                        <div class="space-y-6">
                            <!-- Report Name -->
                            <div>
                                <x-label for="name" value="Report Name" />
                                <x-input id="name" type="text" name="name" class="mt-1 block w-full" required />
                                <x-input-error for="name" class="mt-2" />
                            </div>

                            <!-- Report Type -->
                            <div>
                                <x-label for="type" value="Report Type" />
                                <x-select id="type" name="type" class="mt-1 block w-full" required>
                                    <option value="">Select Type</option>
                                    <option value="analytics">Analytics Report</option>
                                    <option value="leads">Leads Report</option>
                                    <option value="campaigns">Campaign Performance</option>
                                    <option value="performance">Overall Performance</option>
                                </x-select>
                                <x-input-error for="type" class="mt-2" />
                            </div>

                            <!-- Description -->
                            <div>
                                <x-label for="description" value="Description" />
                                <x-textarea id="description" name="description" class="mt-1 block w-full" rows="3" />
                                <x-input-error for="description" class="mt-2" />
                            </div>

                            <!-- Date Range -->
                            <div>
                                <x-label for="date_range" value="Date Range" />
                                <x-select id="date_range" name="date_range" class="mt-1 block w-full" required
                                    x-data="{ showCustomDates: false }"
                                    x-on:change="showCustomDates = $event.target.value === 'custom'">
                                    <option value="">Select Range</option>
                                    <option value="today">Today</option>
                                    <option value="week">Last 7 Days</option>
                                    <option value="month">Last 30 Days</option>
                                    <option value="quarter">Last Quarter</option>
                                    <option value="year">Last Year</option>
                                    <option value="custom">Custom Range</option>
                                </x-select>
                                <x-input-error for="date_range" class="mt-2" />

                                <!-- Custom Date Range -->
                                <div x-show="showCustomDates" class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <x-label for="custom_start_date" value="Start Date" />
                                        <x-input id="custom_start_date" type="date" name="custom_start_date" class="mt-1 block w-full" />
                                        <x-input-error for="custom_start_date" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-label for="custom_end_date" value="End Date" />
                                        <x-input id="custom_end_date" type="date" name="custom_end_date" class="mt-1 block w-full" />
                                        <x-input-error for="custom_end_date" class="mt-2" />
                                    </div>
                                </div>
                            </div>

                            <!-- Schedule -->
                            <div>
                                <x-label for="schedule" value="Schedule Report" />
                                <x-select id="schedule" name="schedule" class="mt-1 block w-full">
                                    <option value="">No Schedule</option>
                                    <option value="daily">Daily</option>
                                    <option value="weekly">Weekly</option>
                                    <option value="monthly">Monthly</option>
                                </x-select>
                                <x-input-error for="schedule" class="mt-2" />
                            </div>

                            <!-- Recipients -->
                            <div x-data="{ emails: [] }">
                                <x-label value="Recipients" />
                                <div class="mt-1 space-y-2">
                                    <template x-for="(email, index) in emails" :key="index">
                                        <div class="flex items-center space-x-2">
                                            <x-input type="email" x-model="email" :name="'recipients['+index+']'" class="block w-full" required />
                                            <button type="button" @click="emails.splice(index, 1)" class="text-red-500 hover:text-red-700">
                                                @svg('heroicon-o-trash', 'h-5 w-5')
                                            </button>
                                        </div>
                                    </template>
                                    <button type="button" @click="emails.push('')" class="text-primary hover:text-primary/80">
                                        + Add Recipient
                                    </button>
                                </div>
                                <x-input-error for="recipients" class="mt-2" />
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end space-x-3">
                            <x-button type="button" variant="outline" onclick="window.history.back()">
                                Cancel
                            </x-button>
                            <x-button type="submit">
                                Create Report
                            </x-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
