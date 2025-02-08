<x-dialog-modal wire:model.live="showBanModal">
    <x-slot name="title">
        {{ __('Ban User') }}
    </x-slot>

    <x-slot name="content">
        <div class="space-y-6">
            <div>
                <x-label for="ban_reason" value="{{ __('Reason for Ban') }}" />
                <textarea
                    id="ban_reason"
                    wire:model="banReason"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    rows="3"
                ></textarea>
                <x-input-error for="banReason" class="mt-2" />
            </div>

            <div>
                <x-label for="ban_duration" value="{{ __('Ban Duration') }}" />
                <select
                    id="ban_duration"
                    wire:model="banDuration"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                >
                    @foreach($banDurationOptions as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
                <x-input-error for="banDuration" class="mt-2" />
            </div>

            @if($banDuration === 'custom')
                <div>
                    <x-label for="custom_ban_duration" value="{{ __('Number of Days') }}" />
                    <x-input
                        id="custom_ban_duration"
                        type="number"
                        class="mt-1 block w-full"
                        wire:model="customBanDuration"
                        min="1"
                    />
                    <x-input-error for="customBanDuration" class="mt-2" />
                </div>
            @endif

            <div class="rounded-md bg-yellow-50 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-yellow-800">
                            {{ __('Warning') }}
                        </h3>
                        <div class="mt-2 text-sm text-yellow-700">
                            <p>
                                {{ __('Banning a user will prevent them from accessing their account and all associated features. This action can be reversed later.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    <x-slot name="footer">
        <x-secondary-button wire:click="$set('showBanModal', false)" wire:loading.attr="disabled">
            {{ __('Cancel') }}
        </x-secondary-button>

        <x-danger-button class="ml-3" wire:click="banUser" wire:loading.attr="disabled">
            {{ __('Ban User') }}
        </x-danger-button>
    </x-slot>
</x-dialog-modal>
