<div>
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-base font-semibold leading-6 text-gray-900">Team Management</h1>
                <p class="mt-2 text-sm text-gray-700">Manage your team members, roles, and permissions.</p>
            </div>
            @if ($team->canManageMembers(auth()->user()))
                <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                    <x-button wire:click="$set('showingInviteModal', true)">
                        Invite Member
                    </x-button>
                </div>
            @endif
        </div>

        <!-- Team Members List -->
        <div class="mt-8 flow-root">
            <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                    <table class="min-w-full divide-y divide-gray-300">
                        <thead>
                            <tr>
                                <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">Name</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Role</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Campaigns</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">A/B Tests</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Joined</th>
                                <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-0">
                                    <span class="sr-only">Actions</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($members as $member)
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-0">
                                        {{ $member->name }}
                                        @if ($team->isOwner($member))
                                            <span class="ml-1 inline-flex items-center rounded-md bg-purple-50 px-2 py-1 text-xs font-medium text-purple-700 ring-1 ring-inset ring-purple-700/10">Owner</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        @if (!$team->isOwner($member))
                                            @if ($team->canManageMembers(auth()->user()))
                                                <select wire:change="updateMemberRole({{ $member->id }}, $event.target.value)" class="block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                                                    <option value="member" @selected($team->getMemberRole($member) === 'member')>Member</option>
                                                    <option value="admin" @selected($team->getMemberRole($member) === 'admin')>Admin</option>
                                                </select>
                                            @else
                                                {{ ucfirst($team->getMemberRole($member)) }}
                                            @endif
                                        @else
                                            Owner
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        {{ $member->campaigns_count }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        {{ $member->ab_tests_count }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        {{ $member->pivot->created_at->diffForHumans() }}
                                    </td>
                                    <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-0">
                                        @if (!$team->isOwner($member) && $team->canManageMembers(auth()->user()))
                                            <button wire:click="$set('selectedMember', {{ $member->id }})" class="text-indigo-600 hover:text-indigo-900">
                                                Manage<span class="sr-only">, {{ $member->name }}</span>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $members->links() }}
                </div>
            </div>
        </div>

        <!-- Pending Invitations -->
        @if ($invitations->isNotEmpty() && $team->canManageMembers(auth()->user()))
            <div class="mt-8">
                <h2 class="text-base font-semibold leading-6 text-gray-900">Pending Invitations</h2>
                <div class="mt-4 divide-y divide-gray-200">
                    @foreach ($invitations as $invitation)
                        <div class="flex items-center justify-between py-4">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $invitation->email }}</p>
                                <p class="text-sm text-gray-500">Invited {{ $invitation->created_at->diffForHumans() }}</p>
                            </div>
                            <div>
                                <span class="inline-flex items-center rounded-md bg-yellow-50 px-2 py-1 text-xs font-medium text-yellow-800 ring-1 ring-inset ring-yellow-600/20">
                                    Pending
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4">
                    {{ $invitations->links() }}
                </div>
            </div>
        @endif
    </div>

    <!-- Invite Member Modal -->
    <x-modal wire:model="showingInviteModal">
        <div class="p-6">
            <h2 class="text-lg font-medium text-gray-900">
                Invite Team Member
            </h2>

            <div class="mt-6">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email address</label>
                    <div class="mt-1">
                        <input type="email" wire:model="inviteEmail" id="email" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                    </div>
                    @error('inviteEmail') <span class="mt-2 text-sm text-red-600">{{ $message }}</span> @enderror
                </div>

                <div class="mt-4">
                    <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
                    <select wire:model="inviteRole" id="role" class="mt-1 block w-full rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6">
                        <option value="member">Member</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700">Permissions</label>
                    <div class="mt-2 space-y-2">
                        <div class="flex items-center">
                            <input type="checkbox" wire:model="invitePermissions" value="manage_campaigns" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600">
                            <label class="ml-2 text-sm text-gray-700">Manage Campaigns</label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" wire:model="invitePermissions" value="manage_budgets" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600">
                            <label class="ml-2 text-sm text-gray-700">Manage Budgets</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <x-button wire:click="invite">
                    Send Invitation
                </x-button>
            </div>
        </div>
    </x-modal>

    <!-- Member Management Modal -->
    @if ($selectedMember)
        <x-modal wire:model="showingMemberModal">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">
                    Manage Member
                </h2>

                <div class="mt-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Permissions</label>
                        <div class="mt-2 space-y-2">
                            @php
                                $member = $members->firstWhere('id', $selectedMember);
                                $permissions = $team->getMemberPermissions($member);
                            @endphp
                            <div class="flex items-center">
                                <input type="checkbox" wire:change="updateMemberPermissions({{ $selectedMember }}, $event.target.checked ? ['manage_campaigns'] : [])" @checked(in_array('manage_campaigns', $permissions)) class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600">
                                <label class="ml-2 text-sm text-gray-700">Manage Campaigns</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" wire:change="updateMemberPermissions({{ $selectedMember }}, $event.target.checked ? ['manage_budgets'] : [])" @checked(in_array('manage_budgets', $permissions)) class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600">
                                <label class="ml-2 text-sm text-gray-700">Manage Budgets</label>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6">
                        <x-button wire:click="removeMember({{ $selectedMember }})" class="bg-red-600 hover:bg-red-500">
                            Remove Member
                        </x-button>
                    </div>
                </div>
            </div>
        </x-modal>
    @endif
</div>
