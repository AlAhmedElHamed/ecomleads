<div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
     x-data="{ 
        chart: null,
        initChart() {
            if (this.chart) {
                this.chart.destroy();
            }
            
            const ctx = this.$refs.performanceChart.getContext('2d');
            this.chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @entangle('metrics.summary.metrics_by_date').map(m => m.date),
                    datasets: [
                        {
                            label: 'Tickets Resolved',
                            data: @entangle('metrics.summary.metrics_by_date').map(m => m.total_tickets),
                            borderColor: '#4F46E5',
                            tension: 0.1
                        },
                        {
                            label: 'Satisfaction Score',
                            data: @entangle('metrics.summary.metrics_by_date').map(m => m.avg_satisfaction),
                            borderColor: '#10B981',
                            tension: 0.1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }
     }"
     x-init="initChart"
     @metrics-updated.window="initChart">

    <!-- Header -->
    <div class="mb-6 md:mb-8">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
            Support Performance Metrics
        </h2>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            Monitor and analyze support team performance
        </p>
    </div>

    <!-- Filters -->
    <div class="mb-6 grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="dateRange" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Date Range
            </label>
            <select id="dateRange"
                    wire:model="dateRange"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                <option value="today">Today</option>
                <option value="week">This Week</option>
                <option value="month">This Month</option>
                <option value="quarter">This Quarter</option>
            </select>
        </div>

        <div>
            <label for="agent" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Agent
            </label>
            <select id="agent"
                    wire:model="selectedAgent"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                <option value="">All Agents</option>
                @foreach($agents as $agent)
                    <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Performance Overview -->
    <div class="mb-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Tickets Resolved</div>
            <div class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                {{ $metrics['summary']['total_tickets'] ?? 0 }}
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Avg Response Time</div>
            <div class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                {{ gmdate('H:i:s', $metrics['summary']['avg_response_time'] ?? 0) }}
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Satisfaction Score</div>
            <div class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                {{ number_format($metrics['summary']['avg_satisfaction'] ?? 0, 1) }}/5
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Quality Score</div>
            <div class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                {{ number_format($metrics['summary']['avg_quality'] ?? 0, 1) }}/100
            </div>
        </div>
    </div>

    <!-- Performance Chart -->
    <div class="mb-8 bg-white dark:bg-gray-800 shadow rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Performance Trends</h3>
        <div class="h-80">
            <canvas x-ref="performanceChart"></canvas>
        </div>
    </div>

    <!-- Top Performers -->
    @if($metrics['type'] === 'team' && isset($metrics['summary']['top_performers']))
        <div class="mb-8 bg-white dark:bg-gray-800 shadow rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white">Top Performers</h3>
            </div>
            <div class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach($metrics['summary']['top_performers'] as $performer)
                    <div class="px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $performer->user->name }}
                                </div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ $performer->total_tickets }} tickets resolved
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-medium text-gray-900 dark:text-white">
                                    Quality: {{ number_format($performer->avg_quality_score, 1) }}
                                </div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                    CSAT: {{ number_format($performer->avg_satisfaction_score, 1) }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Quality Assessments -->
    @if($selectedAgent)
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white">Quality Assessments</h3>
            </div>
            <div class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($qualityAssessments as $assessment)
                    <div class="px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-sm font-medium text-gray-900 dark:text-white">
                                    Ticket #{{ $assessment->ticket->id }}
                                </div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                    Assessed by {{ $assessment->assessor->name }}
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-medium text-gray-900 dark:text-white">
                                    Overall: {{ number_format($assessment->getOverallScore(), 1) }}
                                </div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ $assessment->created_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                        No quality assessments found for this period.
                    </div>
                @endforelse
            </div>
        </div>
    @endif

    <!-- Quality Assessment Modal -->
    <div x-show="$wire.showQualityAssessmentModal"
         class="fixed inset-0 z-10 overflow-y-auto"
         x-cloak>
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                 x-show="$wire.showQualityAssessmentModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"></div>

            <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6"
                 x-show="$wire.showQualityAssessmentModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">
                        Quality Assessment
                    </h3>
                    <form wire:submit.prevent="recordQualityAssessment" class="mt-6 space-y-6">
                        <div>
                            <label for="communicationScore" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Communication Score (0-100)
                            </label>
                            <input type="number"
                                   id="communicationScore"
                                   wire:model.defer="communicationScore"
                                   min="0"
                                   max="100"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            @error('communicationScore')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="technicalScore" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Technical Score (0-100)
                            </label>
                            <input type="number"
                                   id="technicalScore"
                                   wire:model.defer="technicalScore"
                                   min="0"
                                   max="100"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            @error('technicalScore')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="processScore" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Process Score (0-100)
                            </label>
                            <input type="number"
                                   id="processScore"
                                   wire:model.defer="processScore"
                                   min="0"
                                   max="100"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            @error('processScore')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="resolutionScore" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Resolution Score (0-100)
                            </label>
                            <input type="number"
                                   id="resolutionScore"
                                   wire:model.defer="resolutionScore"
                                   min="0"
                                   max="100"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            @error('resolutionScore')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="assessmentFeedback" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Feedback
                            </label>
                            <textarea id="assessmentFeedback"
                                      wire:model.defer="assessmentFeedback"
                                      rows="3"
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                            @error('assessmentFeedback')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mt-6 flex justify-end space-x-3">
                            <button type="button"
                                    wire:click="$set('showQualityAssessmentModal', false)"
                                    class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:hover:bg-gray-600">
                                Cancel
                            </button>
                            <button type="submit"
                                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Submit Assessment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Satisfaction Modal -->
    <div x-show="$wire.showSatisfactionModal"
         class="fixed inset-0 z-10 overflow-y-auto"
         x-cloak>
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                 x-show="$wire.showSatisfactionModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"></div>

            <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6"
                 x-show="$wire.showSatisfactionModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">
                        Customer Satisfaction Survey
                    </h3>
                    <form wire:submit.prevent="recordSatisfaction" class="mt-6 space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Rating
                            </label>
                            <div class="mt-2 flex items-center space-x-3">
                                @for($i = 1; $i <= 5; $i++)
                                    <button type="button"
                                            wire:click="$set('satisfactionRating', {{ $i }})"
                                            class="p-2 rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500
                                                   {{ $satisfactionRating === $i ? 'text-yellow-400' : 'text-gray-400' }}">
                                        <svg class="h-8 w-8" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    </button>
                                @endfor
                            </div>
                            @error('satisfactionRating')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="satisfactionFeedback" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Feedback
                            </label>
                            <textarea id="satisfactionFeedback"
                                      wire:model.defer="satisfactionFeedback"
                                      rows="3"
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                            @error('satisfactionFeedback')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mt-6 flex justify-end space-x-3">
                            <button type="button"
                                    wire:click="$set('showSatisfactionModal', false)"
                                    class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:hover:bg-gray-600">
                                Cancel
                            </button>
                            <button type="submit"
                                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Submit Rating
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
