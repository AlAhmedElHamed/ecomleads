<div class="rounded-md bg-red-50 dark:bg-red-900/10 p-4">
    <div class="flex">
        <div class="flex-shrink-0">
            <x-heroicon-s-x-circle class="h-5 w-5 text-red-400 dark:text-red-500" />
        </div>
        <div class="ml-3">
            <h3 class="text-sm font-medium text-red-800 dark:text-red-200">
                {{ __('An error occurred while loading this component') }}
            </h3>
            <div class="mt-2 text-sm text-red-700 dark:text-red-300">
                <p>{{ $message }}</p>
                @if($details)
                    <details class="mt-2">
                        <summary class="cursor-pointer text-sm text-red-600 dark:text-red-400">
                            {{ __('View Details') }}
                        </summary>
                        <pre class="mt-2 whitespace-pre-wrap text-xs">{{ $details }}</pre>
                    </details>
                @endif
            </div>
        </div>
    </div>
</div>
