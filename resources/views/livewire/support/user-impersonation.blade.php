<div class="space-y-6">
    <!-- Active Impersonation Banner -->
    @if(!empty($userContext))
        <div class="bg-indigo-600">
            <div class="max-w-7xl mx-auto py-3 px-3 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between flex-wrap">
                    <div class="w-0 flex-1 flex items-center">
                        <span class="flex p-2 rounded-lg bg-indigo-800">
                            <x-icon name="user-switch" class="h-6 w-6 text-white"/>
                        </span>
                        <p class="ml-3 font-medium text-white truncate">
                            <span class="md:hidden">
                                {{ __('Impersonating :user', ['user' => $userContext['impersonated_user']['name']]) }}
                            </span>
                            <span class="hidden md:inline">
                                {{ __('You (:original) are currently impersonating :user', [
                                    'original' => $userContext['original_user']['name'],
                                    'user' => $userContext['impersonated_user']['name'],
                                ]) }}
                            </span>
                        </p>
                    </div>
                    <div class="order-3 mt-2 flex-shrink-0 w-full sm:order-2 sm:mt-0 sm:w-auto">
                        <button
                            wire:click="stopImpersonation"
                            class="flex items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-indigo-600 bg-white hover:bg-indigo-50"
                        >
                            {{ __('Stop Impersonating') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-4 sm:p-6 lg:p-8">
            <!-- Search and Filters -->
            <div class="flex flex-col sm:flex-row gap-4 mb-6">
                <x-input 
                    wire:model.live.debounce.300ms="search"
                    type="search"
                    placeholder="{{ __('Search users...') }}"
                    class="sm:w-1/3"
                />
            </div>

            <!-- Users List -->
            <div class="mt-6">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('User') }}
                            </th>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('Email') }}
                            </th>
                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('Roles') }}
                            </th>
                            <th class="px-6 py-3 bg-gray-50 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('Actions') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($users as $user)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <img class="h-10 w-10 rounded-full" src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}">
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $user->name }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $user->email }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($user->roles as $role)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                {{ $role->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <button
                                        wire:click="startImpersonation({{ $user->id }})"
                                        class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                    >
                                        <x-icon name="user-switch" class="h-4 w-4 mr-2"/>
                                        {{ __('Impersonate') }}
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                    {{ __('No users found.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Session Recordings -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-4 sm:p-6 lg:p-8">
            <h3 class="text-lg font-medium text-gray-900">{{ __('Session Recordings') }}</h3>

            <div class="mt-6">
                <div class="flex flex-col">
                    <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                        <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr>
                                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            {{ __('Session ID') }}
                                        </th>
                                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            {{ __('Support Agent') }}
                                        </th>
                                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            {{ __('Impersonated User') }}
                                        </th>
                                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            {{ __('Duration') }}
                                        </th>
                                        <th class="px-6 py-3 bg-gray-50 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            {{ __('Actions') }}
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($recordedSessions as $session)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $session['id'] }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $session['impersonator'] }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $session['impersonated'] }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                @if($session['duration'])
                                                    {{ gmdate('H:i:s', $session['duration']) }}
                                                @else
                                                    {{ __('Active') }}
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                @if($activeSession === $session['id'])
                                                    <button
                                                        wire:click="stopPlayback"
                                                        class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                                                    >
                                                        <x-icon name="stop" class="h-4 w-4 mr-2"/>
                                                        {{ __('Stop Playback') }}
                                                    </button>
                                                @else
                                                    <button
                                                        wire:click="playbackSession('{{ $session['id'] }}')"
                                                        class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
                                                    >
                                                        <x-icon name="play" class="h-4 w-4 mr-2"/>
                                                        {{ __('Play Session') }}
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                                {{ __('No recorded sessions found.') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Session Playback -->
            @if($activeSession)
                <div class="mt-8">
                    <h4 class="text-lg font-medium text-gray-900">{{ __('Session Playback') }}</h4>
                    <div class="mt-4 bg-gray-50 rounded-lg p-4">
                        <div class="space-y-4">
                            @foreach($recordedSessions as $session)
                                @if($session['id'] === $activeSession)
                                    @foreach($session['events'] as $event)
                                        <div class="flex items-start space-x-4">
                                            <div class="flex-shrink-0">
                                                <span class="inline-flex items-center justify-center h-8 w-8 rounded-full {{ $event['type'] === 'impersonation' ? 'bg-indigo-100' : 'bg-gray-100' }}">
                                                    <x-icon name="{{ $event['type'] === 'impersonation' ? 'user-switch' : 'cursor-click' }}" class="h-5 w-5 {{ $event['type'] === 'impersonation' ? 'text-indigo-600' : 'text-gray-600' }}"/>
                                                </span>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <p class="text-sm font-medium text-gray-900">
                                                    {{ __(ucfirst(str_replace('_', ' ', $event['description']))) }}
                                                </p>
                                                <p class="mt-1 text-sm text-gray-500">
                                                    {{ $event['timestamp']->diffForHumans() }}
                                                </p>
                                                @if(!empty($event['properties']['context']))
                                                    <div class="mt-2">
                                                        <button
                                                            type="button"
                                                            x-data="{ open: false }"
                                                            @click="open = !open"
                                                            class="inline-flex items-center px-2.5 py-1.5 border border-gray-300 shadow-sm text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                                        >
                                                            <span x-text="open ? '{{ __('Hide Context') }}' : '{{ __('Show Context') }}'"></span>
                                                            <x-icon name="chevron-down" class="ml-1.5 h-4 w-4" ::class="{ 'transform rotate-180': open }"/>
                                                        </button>
                                                        <div x-show="open" class="mt-2">
                                                            <pre class="text-xs text-gray-600 bg-gray-100 rounded p-2 overflow-auto">{{ json_encode($event['properties']['context'], JSON_PRETTY_PRINT) }}</pre>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
