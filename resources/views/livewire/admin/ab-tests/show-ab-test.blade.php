<div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">{{ $abTest->name }}</h1>
            <div class="flex space-x-3">
                <a href="{{ route('admin.ab-tests.edit', $abTest) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Edit
                </a>
                <a href="{{ route('admin.ab-tests.index') }}" class="text-indigo-600 hover:text-indigo-900">Back to A/B Tests</a>
            </div>
        </div>

        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900">A/B Test Details</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">{{ $abTest->description }}</p>
            </div>
            <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
                <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($abTest->status === 'running')
                                    bg-green-100 text-green-800
                                @elseif($abTest->status === 'completed')
                                    bg-blue-100 text-blue-800
                                @else
                                    bg-gray-100 text-gray-800
                                @endif
                            ">
                                {{ ucfirst($abTest->status) }}
                            </span>
                        </dd>
                    </div>

                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Campaign</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $abTest->campaign->name }}</dd>
                    </div>

                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Start Date</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $abTest->start_date->format('M d, Y') }}</dd>
                    </div>

                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">End Date</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $abTest->end_date->format('M d, Y') }}</dd>
                    </div>

                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Confidence Level</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $abTest->confidence_level }}%</dd>
                    </div>

                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Minimum Sample Size</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ number_format($abTest->minimum_sample_size) }}</dd>
                    </div>

                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Test Type</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ ucfirst($abTest->type) }}</dd>
                    </div>

                    @if($abTest->winning_variant_id)
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Winner</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <span class="text-green-600 font-medium">{{ $abTest->winner }}</span>
                            <span class="text-gray-500">({{ number_format($abTest->improvement_percentage, 1) }}% improvement)</span>
                        </dd>
                    </div>
                    @endif

                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Metrics</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <ul class="border border-gray-200 rounded-md divide-y divide-gray-200">
                                @foreach($abTest->metrics as $metric => $value)
                                    <li class="pl-3 pr-4 py-3 flex items-center justify-between text-sm">
                                        <div class="w-0 flex-1 flex items-center">
                                            <span class="ml-2 flex-1 w-0 truncate">{{ ucfirst($metric) }}</span>
                                        </div>
                                        <div class="ml-4 flex-shrink-0">
                                            <span class="font-medium">{{ $value }}</span>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</div>
