<div>
    <!-- Header -->
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-base font-semibold leading-6 text-gray-900">{{ __('User Profile Management') }}</h1>
            <p class="mt-2 text-sm text-gray-700">{{ __('Manage user profiles, roles, and account settings.') }}</p>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="mt-8">
        <div class="flex flex-1 items-center">
            <div class="w-full max-w-lg">
                <label for="search" class="sr-only">{{ __('Search') }}</label>
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <input
                        id="search"
                        type="search"
                        wire:model.live.debounce.300ms="search"
                        class="block w-full rounded-md border-0 py-1.5 pl-10 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                        placeholder="{{ __('Search users...') }}"
                    >
                </div>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="mt-8 flow-root">
        <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                <table class="min-w-full divide-y divide-gray-300">
                    <thead>
                        <tr>
                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">
                                <button wire:click="sortBy('name')" class="group inline-flex">
                                    {{ __('User') }}
                                    <span class="ml-2 flex-none rounded {{ $sortField === 'name' ? 'bg-gray-100' : '' }} text-gray-400 group-hover:visible group-focus:visible">
                                        @if($sortField === 'name')
                                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M10 5a.75.75 0 01.75.75v6.638l1.96-2.158a.75.75 0 111.08 1.04l-3.25 3.5a.75.75 0 01-1.08 0l-3.25-3.5a.75.75 0 111.08-1.04l1.96 2.158V5.75A.75.75 0 0110 5z" clip-rule="evenodd" />
                                            </svg>
                                        @endif
                                    </span>
                                </button>
                            </th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                <button wire:click="sortBy('email')" class="group inline-flex">
                                    {{ __('Email') }}
                                    <span class="ml-2 flex-none rounded {{ $sortField === 'email' ? 'bg-gray-100' : '' }} text-gray-400 group-hover:visible group-focus:visible">
                                        @if($sortField === 'email')
                                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M10 5a.75.75 0 01.75.75v6.638l1.96-2.158a.75.75 0 111.08 1.04l-3.25 3.5a.75.75 0 01-1.08 0l-3.25-3.5a.75.75 0 111.08-1.04l1.96 2.158V5.75A.75.75 0 0110 5z" clip-rule="evenodd" />
                                            </svg>
                                        @endif
                                    </span>
                                </button>
                            </th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">{{ __('Roles') }}</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">{{ __('Status') }}</th>
                            <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-0">
                                <span class="sr-only">{{ __('Actions') }}</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($users as $user)
                            <tr>
                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm sm:pl-0">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 flex-shrink-0">
                                            <img class="h-10 w-10 rounded-full" src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}">
                                        </div>
                                        <div class="ml-4">
                                            <div class="font-medium text-gray-900">{{ $user->name }}</div>
                                            <div class="text-gray-500">{{ __('Member since') }} {{ $user->created_at->format('M Y') }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $user->email }}</td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    @foreach($user->roles as $role)
                                        <span class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10">
                                            {{ $role->name }}
                                        </span>
                                    @endforeach
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    @if($user->isBanned())
                                        <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/20">
                                            {{ __('Banned') }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">
                                            {{ __('Active') }}
                                        </span>
                                    @endif
                                </td>
                                <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-0">
                                    <button
                                        wire:click="editUser({{ $user->id }})"
                                        type="button"
                                        class="text-indigo-600 hover:text-indigo-900 mr-4"
                                    >
                                        {{ __('Edit') }}
                                    </button>
                                    @if($user->isBanned())
                                        <button
                                            wire:click="unbanUser({{ $user->id }})"
                                            type="button"
                                            class="text-green-600 hover:text-green-900 mr-4"
                                        >
                                            {{ __('Unban') }}
                                        </button>
                                    @else
                                        <button
                                            wire:click="confirmUserBan({{ $user->id }})"
                                            type="button"
                                            class="text-yellow-600 hover:text-yellow-900 mr-4"
                                        >
                                            {{ __('Ban') }}
                                        </button>
                                    @endif
                                    <button
                                        wire:click="confirmUserDeletion({{ $user->id }})"
                                        type="button"
                                        class="text-red-600 hover:text-red-900"
                                    >
                                        {{ __('Delete') }}
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-3 py-4 text-sm text-gray-500 text-center">
                                    {{ __('No users found matching your criteria.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </div>

    @include('livewire.admin.partials.user-profile-edit-modal')
    @include('livewire.admin.partials.user-profile-ban-modal')
    @include('livewire.admin.partials.user-profile-delete-modal')
</div>
