<div>
    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="flex-1 min-w-0">
                <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
                    {{ $abTest->name }} Results
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    {{ $abTest->description }}
                </p>
            </div>
            <div class="mt-4 flex md:mt-0 md:ml-4">
                <a href="{{ route('ab-tests.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Back to Tests
                </a>
            </div>
        </div>

        <!-- Test Status -->
        <div class="mt-8 bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900">
                    Test Information
                </h3>
            </div>
            <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
                <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ 
                                $abTest->status === 'active' ? 'bg-green-100 text-green-800' : 
                                ($abTest->status === 'paused' ? 'bg-yellow-100 text-yellow-800' : 
                                ($abTest->status === 'completed' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800'))
                            }}">
                                {{ ucfirst($abTest->status) }}
                            </span>
                        </dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Duration</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ $abTest->start_date->format('M d, Y') }} - {{ $abTest->end_date->format('M d, Y') }}
                        </dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Confidence Level</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ number_format($abTest->confidence_level * 100, 0) }}%
                        </dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Sample Size</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ number_format($abTest->variants->sum('conversions_count')) }} / {{ number_format($abTest->min_sample_size) }}
                        </dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Metric Selection -->
        <div class="mt-8">
            <div class="sm:flex sm:items-center">
                <div class="sm:flex-auto">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">
                        Results
                    </h3>
                </div>
                <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
                    <select wire:model="selectedMetric" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        @foreach($this->metrics as $metric)
                            <option value="{{ $metric }}">{{ ucwords(str_replace('_', ' ', $metric)) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Results Table -->
        <div class="mt-4 flex flex-col">
            <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                    <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Variant
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ ucwords(str_replace('_', ' ', $selectedMetric)) }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Improvement
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Confidence
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Conversions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($this->resultsForMetric as $result)
                                    <tr class="{{ $result['is_winner'] ? 'bg-green-50' : '' }}">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $result['name'] }}
                                                    @if($result['is_control'])
                                                        <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                            Control
                                                        </span>
                                                    @endif
                                                    @if($result['is_winner'])
                                                        <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                            Winner
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ number_format($result['value'], 2) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="{{ $result['improvement'] > 0 ? 'text-green-600' : ($result['improvement'] < 0 ? 'text-red-600' : 'text-gray-500') }}">
                                                {{ $result['is_control'] ? '-' : sprintf('%+.1f%%', $result['improvement'] * 100) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $result['is_control'] ? '-' : number_format($result['confidence'] * 100, 1) . '%' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ number_format($result['conversions']) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistical Significance Notice -->
        <div class="mt-8">
            @if($this->hasSignificantResult)
                <div class="rounded-md bg-green-50 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <x-icon name="check-circle" class="h-5 w-5 text-green-400" />
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-green-800">
                                Statistically Significant Result
                            </h3>
                            <div class="mt-2 text-sm text-green-700">
                                <p>
                                    The test has reached statistical significance at the {{ number_format($abTest->confidence_level * 100, 0) }}% confidence level.
                                    You can confidently make decisions based on these results.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="rounded-md bg-yellow-50 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <x-icon name="exclamation" class="h-5 w-5 text-yellow-400" />
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-yellow-800">
                                Awaiting Statistical Significance
                            </h3>
                            <div class="mt-2 text-sm text-yellow-700">
                                <p>
                                    The test has not yet reached statistical significance at the {{ number_format($abTest->confidence_level * 100, 0) }}% confidence level.
                                    Continue collecting data to reach more conclusive results.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
