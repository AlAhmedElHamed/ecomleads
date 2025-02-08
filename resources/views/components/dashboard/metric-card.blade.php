@props([
    'title',
    'value',
    'description' => null,
    'icon' => null,
    'trend' => null,
    'trendColor' => null,
])

<div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
    <div class="flex items-center">
        @if($icon)
            <div class="flex-shrink-0">
                <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    {{ $icon }}
                </svg>
            </div>
        @endif
        <div class="ml-5 w-0 flex-1">
            <dt class="truncate text-sm font-medium text-gray-500">{{ $title }}</dt>
            <dd class="flex items-baseline">
                <div class="text-2xl font-semibold text-gray-900">{{ $value }}</div>
                @if($trend)
                    <div class="ml-2 flex items-baseline text-sm font-semibold {{ $trendColor ?? 'text-green-600' }}">
                        @if(str_starts_with($trend, '+'))
                            <svg class="h-5 w-5 flex-shrink-0 self-center text-green-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 17a.75.75 0 01-.75-.75V5.612L5.29 9.77a.75.75 0 01-1.08-1.04l5.25-5.5a.75.75 0 011.08 0l5.25 5.5a.75.75 0 11-1.08 1.04l-3.96-4.158V16.25A.75.75 0 0110 17z" clip-rule="evenodd" />
                            </svg>
                        @else
                            <svg class="h-5 w-5 flex-shrink-0 self-center text-red-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 3a.75.75 0 01.75.75v10.638l3.96-4.158a.75.75 0 111.08 1.04l-5.25 5.5a.75.75 0 01-1.08 0l-5.25-5.5a.75.75 0 111.08-1.04l3.96 4.158V3.75A.75.75 0 0110 3z" clip-rule="evenodd" />
                            </svg>
                        @endif
                        <span class="sr-only">
                            {{ str_starts_with($trend, '+') ? 'Increased' : 'Decreased' }} by
                        </span>
                        {{ $trend }}
                    </div>
                @endif
            </dd>
            @if($description)
                <p class="mt-1 text-sm text-gray-500">{{ $description }}</p>
            @endif
        </div>
    </div>
</div>
