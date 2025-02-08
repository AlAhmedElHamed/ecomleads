<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ $team->name }}
            </h2>
            <div class="flex items-center space-x-4">
                <a href="{{ route('admin.teams.edit', $team) }}" class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                    {{ __('Edit') }}
                </a>
                <form action="{{ route('admin.teams.destroy', $team) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('{{ __('Are you sure you want to delete this team?') }}')" 
                        class="inline-flex items-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                        {{ __('Delete') }}
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-xl sm:rounded-lg">
                <div class="p-6">
                    <!-- Team Details -->
                    <div class="mb-8">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('Team Details') }}</h3>
                        <dl class="mt-4 grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">{{ __('Name') }}</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $team->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">{{ __('Owner') }}</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $team->owner->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">{{ __('Status') }}</dt>
                                <dd class="mt-1">
                                    <span @class([
                                        'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                        'bg-green-100 text-green-800' => $team->status === 'active',
                                        'bg-gray-100 text-gray-800' => $team->status === 'inactive',
                                    ])>
                                        {{ ucfirst($team->status) }}
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">{{ __('Created') }}</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $team->created_at->diffForHumans() }}</dd>
                            </div>
                            @if($team->description)
                                <div class="sm:col-span-2">
                                    <dt class="text-sm font-medium text-gray-500">{{ __('Description') }}</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $team->description }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>

                    <!-- Team Members -->
                    <div>
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-medium text-gray-900">{{ __('Team Members') }}</h3>
                            <button type="button" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                {{ __('Add Member') }}
                            </button>
                        </div>
                        <div class="mt-4">
                            @if($team->members->isEmpty())
                                <p class="text-sm text-gray-500">{{ __('No members in this team yet.') }}</p>
                            @else
                                <ul role="list" class="divide-y divide-gray-200">
                                    @foreach($team->members as $member)
                                        <li class="flex items-center justify-between py-4">
                                            <div class="flex items-center">
                                                <img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode($member->name) }}" alt="">
                                                <div class="ml-3">
                                                    <p class="text-sm font-medium text-gray-900">{{ $member->name }}</p>
                                                    <p class="text-sm text-gray-500">{{ $member->email }}</p>
                                                </div>
                                            </div>
                                            <div class="flex items-center space-x-4">
                                                <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-800">
                                                    {{ ucfirst($member->pivot->role) }}
                                                </span>
                                                @if($member->id !== $team->owner_id)
                                                    <form action="{{ route('admin.teams.members.destroy', [$team, $member]) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" onclick="return confirm('{{ __('Are you sure you want to remove this member?') }}')"
                                                            class="text-sm font-medium text-red-600 hover:text-red-500">
                                                            {{ __('Remove') }}
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
