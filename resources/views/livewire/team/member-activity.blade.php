<div class="space-y-6">
    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 sm:p-6 lg:p-8">
        <div class="flex flex-col sm:flex-row gap-4">
            <x-select wire:model.live="timeframe" class="sm:w-1/3">
                <option value="today">{{ __('Today') }}</option>
                <option value="this_week">{{ __('This Week') }}</option>
                <option value="last_week">{{ __('Last Week') }}</option>
                <option value="this_month">{{ __('This Month') }}</option>
            </x-select>

            <x-select wire:model.live="memberId" class="sm:w-1/3">
                <option value="">{{ __('All Members') }}</option>
                @foreach($this->teamMembers as $member)
                    <option value="{{ $member->id }}">{{ $member->name }}</option>
                @endforeach
            </x-select>

            <x-select wire:model.live="activityType" class="sm:w-1/3">
                <option value="">{{ __('All Activities') }}</option>
                @foreach($this->activityTypes as $type)
                    <option value="{{ $type }}">{{ __(ucwords(str_replace('_', ' ', $type))) }}</option>
                @endforeach
            </x-select>
        </div>
    </div>

    <!-- Activity Summary -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <x-metric-card 
            title="{{ __('Total Activities') }}" 
            value="{{ number_format($summary['total_activities']) }}" 
            icon="clipboard-list"
            class="bg-blue-50"
        />
        <x-metric-card 
            title="{{ __('Active Members') }}" 
            value="{{ number_format($summary['active_members']) }}" 
            icon="users"
            class="bg-green-50"
        />
        <x-metric-card 
            title="{{ __('Most Common Activity') }}" 
            value="{{ $summary['activity_types']->first()?->type ? __(ucwords(str_replace('_', ' ', $summary['activity_types']->first()->type))) : '-' }}" 
            icon="chart-bar"
            class="bg-purple-50"
        />
        <x-metric-card 
            title="{{ __('Top Contributor') }}" 
            value="{{ $summary['most_active_members']->first()['user']->name ?? '-' }}" 
            icon="star"
            class="bg-yellow-50"
        />
    </div>

    <!-- Activity Trends -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-4 sm:p-6 lg:p-8">
            <h3 class="text-lg font-medium text-gray-900">{{ __('Activity Trends') }}</h3>
            <div class="mt-4 h-72">
                <canvas x-data x-init="
                    new Chart($el, {
                        type: 'line',
                        data: {
                            labels: {{ json_encode(array_keys($trends)) }},
                            datasets: [
                                @foreach($this->activityTypes as $type)
                                    {
                                        label: '{{ __(ucwords(str_replace('_', ' ', $type))) }}',
                                        data: {{ json_encode(array_map(fn($day) => $day[$type] ?? 0, $trends)) }},
                                        borderColor: '{{ ['#3B82F6', '#10B981', '#6366F1', '#F59E0B', '#EC4899'][$loop->index % 5] }}',
                                        tension: 0.4
                                    },
                                @endforeach
                            ]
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
                    })
                "></canvas>
            </div>
        </div>
    </div>

    <!-- Most Active Members -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-4 sm:p-6 lg:p-8">
            <h3 class="text-lg font-medium text-gray-900">{{ __('Most Active Members') }}</h3>
            <div class="mt-6">
                <div class="flex flex-col">
                    <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                        <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                            <div class="overflow-hidden border border-gray-200 sm:rounded-lg">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                {{ __('Member') }}
                                            </th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                {{ __('Activities') }}
                                            </th>
                                            <th scope="col" class="relative px-6 py-3">
                                                <span class="sr-only">{{ __('View') }}</span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($summary['most_active_members'] as $member)
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="flex items-center">
                                                        <div class="flex-shrink-0 h-10 w-10">
                                                            <img class="h-10 w-10 rounded-full" src="{{ $member['user']->profile_photo_url }}" alt="">
                                                        </div>
                                                        <div class="ml-4">
                                                            <div class="text-sm font-medium text-gray-900">
                                                                {{ $member['user']->name }}
                                                            </div>
                                                            <div class="text-sm text-gray-500">
                                                                {{ $member['user']->email }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                    {{ number_format($member['count']) }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                    <button 
                                                        wire:click="$set('memberId', '{{ $member['user']->id }}')"
                                                        class="text-indigo-600 hover:text-indigo-900"
                                                    >
                                                        {{ __('View Details') }}
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity Feed -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-4 sm:p-6 lg:p-8">
            <h3 class="text-lg font-medium text-gray-900">{{ __('Activity Feed') }}</h3>
            <div class="mt-6 flow-root">
                <ul role="list" class="-mb-8">
                    @foreach($activities as $activity)
                        <li>
                            <div class="relative pb-8">
                                @if(!$loop->last)
                                    <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                @endif
                                <div class="relative flex space-x-3">
                                    <div>
                                        <span class="h-8 w-8 rounded-full bg-gray-400 flex items-center justify-center ring-8 ring-white">
                                            <img class="h-8 w-8 rounded-full" src="{{ $activity->causer->profile_photo_url }}" alt="">
                                        </span>
                                    </div>
                                    <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                        <div>
                                            <p class="text-sm text-gray-500">
                                                <a href="#" class="font-medium text-gray-900">{{ $activity->causer->name }}</a>
                                                {{ __(ucwords(str_replace('_', ' ', $activity->type))) }}
                                                @if($activity->subject)
                                                    <a href="#" class="font-medium text-gray-900">{{ $activity->subject->name ?? class_basename($activity->subject) }}</a>
                                                @endif
                                            </p>
                                        </div>
                                        <div class="text-right text-sm whitespace-nowrap text-gray-500">
                                            <time datetime="{{ $activity->created_at->toIso8601String() }}">
                                                {{ $activity->created_at->diffForHumans() }}
                                            </time>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="mt-6">
                {{ $activities->links() }}
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush
