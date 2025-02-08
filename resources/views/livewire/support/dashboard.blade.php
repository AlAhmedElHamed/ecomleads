<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div>
                <div class="md:flex md:items-center md:justify-between mb-8">
                    <div class="min-w-0 flex-1">
                        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">Support Overview</h2>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-x-6 gap-y-8 lg:grid-cols-2 xl:grid-cols-4">
                    @foreach($metrics as $label => $value)
                        <div class="bg-white overflow-hidden rounded-lg shadow">
                            <div class="p-5">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        @switch($label)
                                            @case('open_tickets')
                                                <div class="bg-yellow-100 rounded-md p-3">
                                                    <svg class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                                                    </svg>
                                                </div>
                                                @break
                                            @case('tickets_today')
                                                <div class="bg-blue-100 rounded-md p-3">
                                                    <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0121 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008zM9.75 15h.008v.008H9.75V15zm0 2.25h.008v.008H9.75v-.008zM7.5 15h.008v.008H7.5V15zm0 2.25h.008v.008H7.5v-.008zm6.75-4.5h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V15zm0 2.25h.008v.008h-.008v-.008zm2.25-4.5h.008v.008H16.5v-.008zm0 2.25h.008v.008H16.5V15z" />
                                                    </svg>
                                                </div>
                                                @break
                                            @case('avg_response_time')
                                                <div class="bg-green-100 rounded-md p-3">
                                                    <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                </div>
                                                @break
                                            @case('satisfaction_rate')
                                                <div class="bg-purple-100 rounded-md p-3">
                                                    <svg class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.182 15.182a4.5 4.5 0 01-6.364 0M21 12a9 9 0 11-18 0 9 9 0 0118 0zM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75zm-.375 0h.008v.015h-.008V9.75zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75zm-.375 0h.008v.015h-.008V9.75z" />
                                                    </svg>
                                                </div>
                                                @break
                                        @endswitch
                                    </div>
                                    <div class="ml-5 w-0 flex-1">
                                        <dl>
                                            <dt class="text-sm font-medium text-gray-500 truncate">
                                                {{ Str::title(str_replace('_', ' ', $label)) }}
                                            </dt>
                                            <dd class="flex items-baseline">
                                                <div class="text-2xl font-semibold text-gray-900">
                                                    @if($label === 'avg_response_time')
                                                        {{ $value }} min
                                                    @elseif($label === 'satisfaction_rate')
                                                        {{ number_format($value, 1) }}%
                                                    @else
                                                        {{ number_format($value) }}
                                                    @endif
                                                </div>
                                            </dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-2">
                    <!-- Ticket Trend Chart -->
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="p-6">
                            <h3 class="text-base font-semibold leading-6 text-gray-900">Ticket Volume Trend</h3>
                            <div class="mt-2">
                                <div x-data="{
                                    chart: null,
                                    init() {
                                        this.chart = new Chart(this.$refs.canvas.getContext('2d'), {
                                            type: 'line',
                                            data: {
                                                labels: {{ Js::from($ticketTrend->pluck('date')) }},
                                                datasets: [{
                                                    label: 'Tickets',
                                                    data: {{ Js::from($ticketTrend->pluck('count')) }},
                                                    borderColor: '#4F46E5',
                                                    backgroundColor: '#4F46E5',
                                                    tension: 0.4
                                                }]
                                            },
                                            options: {
                                                responsive: true,
                                                maintainAspectRatio: false,
                                                scales: {
                                                    y: {
                                                        beginAtZero: true,
                                                        ticks: {
                                                            precision: 0
                                                        }
                                                    }
                                                },
                                                plugins: {
                                                    legend: {
                                                        display: false
                                                    }
                                                }
                                            }
                                        })
                                    }
                                }">
                                    <canvas x-ref="canvas" height="300"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tickets by Type Chart -->
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="p-6">
                            <h3 class="text-base font-semibold leading-6 text-gray-900">Tickets by Type</h3>
                            <div class="mt-2">
                                <div x-data="{
                                    chart: null,
                                    init() {
                                        this.chart = new Chart(this.$refs.canvas.getContext('2d'), {
                                            type: 'doughnut',
                                            data: {
                                                labels: {{ Js::from($ticketsByType->pluck('type')) }},
                                                datasets: [{
                                                    data: {{ Js::from($ticketsByType->pluck('count')) }},
                                                    backgroundColor: ['#4F46E5', '#10B981', '#F59E0B', '#EF4444', '#6366F1']
                                                }]
                                            },
                                            options: {
                                                responsive: true,
                                                maintainAspectRatio: false,
                                                plugins: {
                                                    legend: {
                                                        position: 'bottom'
                                                    }
                                                }
                                            }
                                        })
                                    }
                                }">
                                    <canvas x-ref="canvas" height="300"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Tickets -->
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="p-6">
                            <h3 class="text-base font-semibold leading-6 text-gray-900">Recent Tickets</h3>
                            <div class="mt-6 flow-root">
                                <ul role="list" class="-my-5 divide-y divide-gray-200">
                                    @foreach($recentTickets as $ticket)
                                        <li class="py-4">
                                            <div class="flex items-center space-x-4">
                                                <div class="flex-shrink-0">
                                                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full 
                                                        @switch($ticket->status)
                                                            @case('open')
                                                                bg-yellow-500
                                                                @break
                                                            @case('in_progress')
                                                                bg-blue-500
                                                                @break
                                                            @case('resolved')
                                                                bg-green-500
                                                                @break
                                                            @default
                                                                bg-gray-500
                                                        @endswitch
                                                    ">
                                                        <span class="text-sm font-medium leading-none text-white">{{ substr($ticket->type, 0, 2) }}</span>
                                                    </span>
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <p class="truncate text-sm font-medium text-gray-900">{{ $ticket->title }}</p>
                                                    <p class="truncate text-sm text-gray-500">{{ $ticket->user->name }} - {{ $ticket->team->name }}</p>
                                                </div>
                                                <div>
                                                    <a href="{{ route('support.tickets.show', $ticket) }}" class="inline-flex items-center rounded-full bg-white px-2.5 py-1 text-xs font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">View</a>
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mt-6">
                                <a href="{{ route('support.tickets') }}" class="block w-full rounded-md bg-white px-3 py-2 text-center text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">View all</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function ticketTrendChart(data) {
            return {
                init() {
                    const ctx = this.$refs.canvas.getContext('2d');
                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: data.map(item => item.date),
                            datasets: [{
                                label: 'Tickets',
                                data: data.map(item => item.count),
                                borderColor: '#3B82F6',
                                backgroundColor: '#93C5FD',
                                fill: true,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1
                                    }
                                }
                            }
                        }
                    });
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
