<div>
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <div class="flex items-center">
                <h1 class="text-xl font-semibold text-gray-900 dark:text-gray-100">
                    {{ $member->name }}
                </h1>
                <span class="ml-3 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $member->pivot->role === 'admin' ? 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200' : 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' }}">
                    {{ $roles[$member->pivot->role] }}
                </span>
            </div>
            <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                {{ $member->email }}
            </p>
        </div>
        @can('updateTeamMember', [$team, $member])
            <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
                <div class="sm:w-48">
                    <select wire:model.live="role" wire:change="updateRole($event.target.value)" class="block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 focus:border-primary focus:ring-primary sm:text-sm">
                        @foreach($roles as $value => $label)
                            <option value="{{ $value }}" {{ $member->pivot->role === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        @endcan
    </div>

    <!-- Member Stats -->
    <dl class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
        <div class="relative overflow-hidden rounded-lg bg-white dark:bg-gray-800 px-4 pt-5 pb-12 shadow sm:px-6 sm:pt-6">
            <dt>
                <div class="absolute rounded-md bg-primary p-3">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <p class="ml-16 truncate text-sm font-medium text-gray-500 dark:text-gray-400">Time as Member</p>
            </dt>
            <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                <p class="text-2xl font-semibold text-gray-900 dark:text-gray-100">
                    {{ $member->pivot->created_at->diffForHumans(null, true) }}
                </p>
            </dd>
        </div>

        <div class="relative overflow-hidden rounded-lg bg-white dark:bg-gray-800 px-4 pt-5 pb-12 shadow sm:px-6 sm:pt-6">
            <dt>
                <div class="absolute rounded-md bg-primary p-3">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </div>
                <p class="ml-16 truncate text-sm font-medium text-gray-500 dark:text-gray-400">Last Active</p>
            </dt>
            <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                <p class="text-2xl font-semibold text-gray-900 dark:text-gray-100">
                    {{ $member->last_active_at?->diffForHumans() ?? 'Never' }}
                </p>
            </dd>
        </div>

        <div class="relative overflow-hidden rounded-lg bg-white dark:bg-gray-800 px-4 pt-5 pb-12 shadow sm:px-6 sm:pt-6">
            <dt>
                <div class="absolute rounded-md bg-primary p-3">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <p class="ml-16 truncate text-sm font-medium text-gray-500 dark:text-gray-400">Total Activities</p>
            </dt>
            <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
                <p class="text-2xl font-semibold text-gray-900 dark:text-gray-100">
                    {{ $activities->count() }}
                </p>
            </dd>
        </div>
    </dl>

    <!-- Recent Activity -->
    <div class="mt-8">
        <div class="border-b border-gray-200 dark:border-gray-700 pb-5">
            <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100">Recent Activity</h3>
        </div>
        <ul role="list" class="mt-6 space-y-6">
            @forelse($activities as $activity)
                <li class="relative flex gap-x-4">
                    <div class="absolute left-0 top-0 flex w-6 justify-center -bottom-6">
                        <div class="w-px bg-gray-200 dark:bg-gray-700"></div>
                    </div>
                    <div class="relative flex h-6 w-6 flex-none items-center justify-center bg-white dark:bg-gray-900">
                        <div class="h-1.5 w-1.5 rounded-full bg-gray-100 dark:bg-gray-700 ring-1 ring-gray-300 dark:ring-gray-600"></div>
                    </div>
                    <div class="flex-auto py-0.5 text-sm leading-5">
                        <span class="font-medium text-gray-900 dark:text-gray-100">{{ $activity->description }}</span>
                        <span class="text-gray-500 dark:text-gray-400">{{ $activity->created_at->diffForHumans() }}</span>
                    </div>
                </li>
            @empty
                <li class="text-center text-sm text-gray-500 dark:text-gray-400">
                    No recent activity
                </li>
            @endforelse
        </ul>
    </div>
</div>
