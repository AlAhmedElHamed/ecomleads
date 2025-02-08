<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
    <div class="p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white">{{ __('Recent Teams') }}</h3>
            <a href="{{ route('admin.teams.index') }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300">
                {{ __('View all') }} →
            </a>
        </div>

        <div class="flow-root">
            <ul role="list" class="-my-5 divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($recentTeams as $team)
                    <li class="py-4">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0">
                                <img class="h-8 w-8 rounded-full" src="{{ $team->profile_photo_url }}" alt="{{ $team->name }}">
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $team->name }}
                                </p>
                                <p class="truncate text-sm text-gray-500 dark:text-gray-400">
                                    {{ __('Created by') }} {{ $team->owner->name }}
                                </p>
                            </div>
                            <div class="flex flex-col items-end text-sm">
                                <span class="inline-flex items-center rounded-full bg-green-50 dark:bg-green-900/20 px-2 py-1 text-xs font-medium text-green-700 dark:text-green-400 ring-1 ring-inset ring-green-600/20">
                                    {{ $team->users_count }} {{ __('members') }}
                                </span>
                                <time class="mt-1 text-gray-500 dark:text-gray-400" datetime="{{ $team->created_at->toISOString() }}">
                                    {{ $team->created_at->diffForHumans() }}
                                </time>
                            </div>
                        </div>
                    </li>
                @empty
                    <li class="py-4">
                        <div class="text-center text-sm text-gray-500 dark:text-gray-400">
                            {{ __('No teams found.') }}
                        </div>
                    </li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
