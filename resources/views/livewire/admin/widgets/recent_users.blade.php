<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
    <div class="p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white">{{ __('Recent Users') }}</h3>
            <a href="{{ route('admin.users.index') }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300">
                {{ __('View all') }} →
            </a>
        </div>

        <div class="flow-root">
            <ul role="list" class="-my-5 divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($recentUsers as $user)
                    <li class="py-4">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0">
                                <img class="h-8 w-8 rounded-full" src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}">
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $user->name }}
                                </p>
                                <p class="truncate text-sm text-gray-500 dark:text-gray-400">
                                    {{ $user->email }}
                                </p>
                            </div>
                            <div class="flex flex-col items-end text-sm">
                                @if($user->currentTeam)
                                    <span class="inline-flex items-center rounded-full bg-blue-50 dark:bg-blue-900/20 px-2 py-1 text-xs font-medium text-blue-700 dark:text-blue-400 ring-1 ring-inset ring-blue-600/20">
                                        {{ $user->currentTeam->name }}
                                    </span>
                                @endif
                                <div class="mt-1 flex items-center gap-1">
                                    <span @class([
                                        'flex-shrink-0 h-2 w-2 rounded-full',
                                        'bg-green-400' => $user->last_active_at >= now()->subMinutes(5),
                                        'bg-gray-300' => $user->last_active_at < now()->subMinutes(5)
                                    ])></span>
                                    <time class="text-gray-500 dark:text-gray-400" datetime="{{ $user->created_at->toISOString() }}">
                                        {{ $user->created_at->diffForHumans() }}
                                    </time>
                                </div>
                            </div>
                        </div>
                    </li>
                @empty
                    <li class="py-4">
                        <div class="text-center text-sm text-gray-500 dark:text-gray-400">
                            {{ __('No users found.') }}
                        </div>
                    </li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
