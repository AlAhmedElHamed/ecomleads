<div>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Communication Hub') }}
            </h2>
            <div class="flex items-center space-x-4">
                <select wire:model="selectedChannel" class="rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                    @foreach($channels as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- Team Chat -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 lg:p-8">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            {{ $channels[$selectedChannel] }}
                        </h3>
                        <div class="flex items-center space-x-2">
                            <span class="text-sm text-gray-500 dark:text-gray-400">
                                {{ $teamMembers->count() }} members online
                            </span>
                        </div>
                    </div>

                    <div class="flex flex-col h-96 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <!-- Chat Messages -->
                        <div class="flex-1 p-4 overflow-y-auto" id="chat-messages">
                            <div class="space-y-4">
                                @foreach($messages as $message)
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0">
                                            <img class="h-10 w-10 rounded-full" src="{{ $message->user->profile_photo_url }}" alt="{{ $message->user->name }}">
                                        </div>
                                        <div class="ml-3">
                                            <div class="text-sm">
                                                <span class="font-medium text-gray-900 dark:text-gray-100">{{ $message->user->name }}</span>
                                                <span class="text-gray-500 dark:text-gray-400 ml-2">{{ $message->content }}</span>
                                            </div>
                                            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                                {{ $message->created_at->diffForHumans() }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Chat Input -->
                        <div class="border-t border-gray-200 dark:border-gray-600 p-4">
                            <form wire:submit.prevent="sendMessage" class="flex space-x-3">
                                <div class="flex-1">
                                    <input type="text" wire:model.defer="messageText"ext" class="block w-full rounded-md border-0 py-1.5 text-gray-900 dark:text-gray-100 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 dark:focus:ring-indigo-500 sm:text-sm sm:leading-6 bg-white dark:bg-gray-700" placeholder="Type your message...">
                                    </div>
                                    <button type="submit" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                        Send
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Team Calendar -->
                </div>
            </div>

            <!-- Team Calendar -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 lg:p-8">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            {{ __('Team Calendar') }}
                        </h3>
                        <button 
                            type="button"
                            x-data
                            x-on:click="$dispatch('open-modal', 'create-event')"
                            class="inline-flex items-center px-4 py-2 bg-primary border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-dark active:bg-primary-dark focus:outline-none focus:border-primary-dark focus:ring focus:ring-primary focus:ring-opacity-50 transition">
                            {{ __('Add Event') }}
                        </button>
                    </div>

                    <div class="mt-4 bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                        <div x-data="calendar()" x-init="init()" class="">
                            <!-- Calendar Header -->
                            <div class="flex items-center justify-between mb-4">
                                <button 
                                    x-on:click="previousMonth()"
                                    class="p-2 hover:bg-gray-100 dark:hover:bg-gray-600 rounded-full">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                    </svg>
                                </button>
                                <h4 x-text="currentMonthName + ' ' + currentYear" class="text-lg font-medium"></h4>
                                <button 
                                    x-on:click="nextMonth()"
                                    class="p-2 hover:bg-gray-100 dark:hover:bg-gray-600 rounded-full">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </div>

                            <!-- Calendar Grid -->
                            <div class="grid grid-cols-7 gap-1">
                                <!-- Days of Week -->
                                <template x-for="day in ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']">
                                    <div class="text-center py-2 text-sm font-medium text-gray-500 dark:text-gray-400" x-text="day"></div>
                                </template>

                                <!-- Calendar Days -->
                                <template x-for="day in calendarDays" :key="day.date">
                                    <div 
                                        :class="{
                                            'bg-primary text-white': isToday(day.date),
                                            'bg-gray-100 dark:bg-gray-600': !isToday(day.date) && day.isCurrentMonth,
                                            'text-gray-400 dark:text-gray-500': !day.isCurrentMonth
                                        }"
                                        class="aspect-square p-2 rounded-lg">
                                        <div class="text-sm" x-text="day.dayOfMonth"></div>
                                        <template x-if="day.events.length > 0">
                                            <div class="mt-1 space-y-1">
                                                <template x-for="event in day.events.slice(0, 2)" :key="event.id">
                                                    <div 
                                                        class="text-xs px-1 py-0.5 rounded bg-primary-light text-primary-dark truncate"
                                                        x-text="event.title"></div>
                                                </template>
                                                <template x-if="day.events.length > 2">
                                                    <div class="text-xs text-gray-500 dark:text-gray-400">+<span x-text="day.events.length - 2"></span> more</div>
                                                </template>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                                <!-- Add Alpine.js calendar component here -->
                                <div x-data="calendar()" x-init="init()" class="w-full">
                                    <div class="flex items-center justify-between mb-4">
                                        <button @click="previousMonth" class="p-2 hover:bg-gray-100 dark:hover:bg-gray-600 rounded">
                                            <svg class="h-6 w-6 text-gray-500 dark:text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                            </svg>
                                        </button>
                                        <h4 x-text="currentMonthName" class="text-lg font-medium text-gray-900 dark:text-gray-100"></h4>
                                        <button @click="nextMonth" class="p-2 hover:bg-gray-100 dark:hover:bg-gray-600 rounded">
                                            <svg class="h-6 w-6 text-gray-500 dark:text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="grid grid-cols-7 gap-1">
                                        <template x-for="day in ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']">
                                            <div class="text-center text-sm font-medium text-gray-500 dark:text-gray-400 py-2" x-text="day"></div>
                                        </template>
                                        <template x-for="date in dates">
                                            <div 
                                                @click="selectDate(date)"
                                                :class="{ 
                                                    'bg-indigo-600 text-white': isSelected(date),
                                                    'hover:bg-gray-100 dark:hover:bg-gray-600': !isSelected(date)
                                                }"
                                                class="text-center py-2 cursor-pointer rounded"
                                            >
                                                <span x-text="date.getDate()"></span>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function calendar() {
            return {
                currentDate: new Date(),
                selectedDate: null,
                dates: [],
                init() {
                    this.generateDates();
                },
                generateDates() {
                    const year = this.currentDate.getFullYear();
                    const month = this.currentDate.getMonth();
                    const firstDay = new Date(year, month, 1);
                    const lastDay = new Date(year, month + 1, 0);
                    const dates = [];

                    // Add previous month's days
                    for (let i = firstDay.getDay(); i > 0; i--) {
                        dates.push(new Date(year, month, -i + 1));
                    }

                    // Add current month's days
                    for (let i = 1; i <= lastDay.getDate(); i++) {
                        dates.push(new Date(year, month, i));
                    }

                    // Add next month's days
                    const remainingDays = 42 - dates.length;
                    for (let i = 1; i <= remainingDays; i++) {
                        dates.push(new Date(year, month + 1, i));
                    }

                    this.dates = dates;
                },
                get currentMonthName() {
                    return this.currentDate.toLocaleString('default', { month: 'long', year: 'numeric' });
                },
                previousMonth() {
                    this.currentDate = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth() - 1);
                    this.generateDates();
                },
                nextMonth() {
                    this.currentDate = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth() + 1);
                    this.generateDates();
                },
                selectDate(date) {
                    this.selectedDate = date;
                },
                isSelected(date) {
                    if (!this.selectedDate) return false;
                    return date.toDateString() === this.selectedDate.toDateString();
                }
            }
        }
    </script>
    @endpush
</div>
