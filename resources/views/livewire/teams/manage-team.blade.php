<div>
    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        <!-- Team Members List -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6 flex justify-between items-center">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">
                        Team Members
                    </h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">
                        Manage your team members and their permissions.
                    </p>
                </div>
                <button wire:click="$set('showInviteModal', true)" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Invite Member
                </button>
            </div>
            <div class="border-t border-gray-200">
                <ul role="list" class="divide-y divide-gray-200">
                    @foreach($members as $member)
                        <li class="px-4 py-4 sm:px-6">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <img class="h-8 w-8 rounded-full" src="{{ $member->profile->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode($member->name) }}" alt="{{ $member->name }}">
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $member->name }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ $member->email }}
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $team->isOwner($member) ? 'bg-purple-100 text-purple-800' : ($team->getMemberRole($member) === 'admin' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') }}">
                                        {{ $team->isOwner($member) ? 'Owner' : ucfirst($team->getMemberRole($member)) }}
                                    </span>
                                    @unless($team->isOwner($member))
                                        <div class="flex items-center space-x-2">
                                            <button wire:click="showEditMember({{ $member->id }})" class="text-indigo-600 hover:text-indigo-900">
                                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                            <button wire:click="confirmDeleteMember({{ $member->id }})" class="text-red-600 hover:text-red-900">
                                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    @endunless
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="px-4 py-3 bg-gray-50 border-t border-gray-200 sm:px-6">
                {{ $members->links() }}
            </div>
        </div>

        <!-- Pending Invitations -->
        @if($pendingInvitations->isNotEmpty())
            <div class="mt-8">
                <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">
                            Pending Invitations
                        </h3>
                    </div>
                    <div class="border-t border-gray-200">
                        <ul role="list" class="divide-y divide-gray-200">
                            @foreach($pendingInvitations as $invitation)
                                <li class="px-4 py-4 sm:px-6">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $invitation->email }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                Invited as {{ ucfirst($invitation->role) }}
                                            </div>
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            Expires {{ $invitation->expires_at->diffForHumans() }}
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Invite Member Modal -->
    <x-dialog-modal wire:model="showInviteModal">
        <x-slot name="title">
            Invite Team Member
        </x-slot>

        <x-slot name="content">
            <div class="space-y-4">
                <div>
                    <x-label for="inviteEmail" value="Email Address" />
                    <x-input id="inviteEmail" type="email" class="mt-1 block w-full" wire:model="inviteEmail" />
                    <x-input-error for="inviteEmail" class="mt-2" />
                </div>

                <div>
                    <x-label for="inviteRole" value="Role" />
                    <select id="inviteRole" wire:model="inviteRole" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        @foreach($this->availableRoles as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error for="inviteRole" class="mt-2" />
                </div>

                <div>
                    <x-label value="Permissions" />
                    <div class="mt-2 space-y-2">
                        @foreach($this->availablePermissions as $value => $label)
                            <label class="inline-flex items-center">
                                <input type="checkbox" wire:model="invitePermissions" value="{{ $value }}" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-600">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    <x-input-error for="invitePermissions" class="mt-2" />
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$set('showInviteModal', false)" wire:loading.attr="disabled">
                Cancel
            </x-secondary-button>

            <x-button class="ml-3" wire:click="invite" wire:loading.attr="disabled">
                Send Invitation
            </x-button>
        </x-slot>
    </x-dialog-modal>

    <!-- Edit Member Modal -->
    <x-dialog-modal wire:model="showEditMemberModal">
        <x-slot name="title">
            Edit Team Member
        </x-slot>

        <x-slot name="content">
            <div class="space-y-4">
                <div>
                    <x-label for="editRole" value="Role" />
                    <select id="editRole" wire:model="editRole" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        @foreach($this->availableRoles as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error for="editRole" class="mt-2" />
                </div>

                <div>
                    <x-label value="Permissions" />
                    <div class="mt-2 space-y-2">
                        @foreach($this->availablePermissions as $value => $label)
                            <label class="inline-flex items-center">
                                <input type="checkbox" wire:model="editPermissions" value="{{ $value }}" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-600">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    <x-input-error for="editPermissions" class="mt-2" />
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$set('showEditMemberModal', false)" wire:loading.attr="disabled">
                Cancel
            </x-secondary-button>

            <x-button class="ml-3" wire:click="updateMember" wire:loading.attr="disabled">
                Save Changes
            </x-button>
        </x-slot>
    </x-dialog-modal>

    <!-- Delete Member Confirmation Modal -->
    <x-confirmation-modal wire:model="showDeleteMemberModal">
        <x-slot name="title">
            Remove Team Member
        </x-slot>

        <x-slot name="content">
            Are you sure you want to remove this team member? This action cannot be undone.
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$set('showDeleteMemberModal', false)" wire:loading.attr="disabled">
                Cancel
            </x-secondary-button>

            <x-danger-button class="ml-3" wire:click="deleteMember" wire:loading.attr="disabled">
                Remove Member
            </x-danger-button>
        </x-slot>
    </x-confirmation-modal>
</div>
