<div>
    <h3 class="text-lg font-medium text-gray-900">
        {{ __('Two Factor Authentication') }}
    </h3>

    <div class="mt-3 max-w-xl text-sm text-gray-600">
        <p>
            {{ __('Add additional security to your account using two factor authentication.') }}
        </p>
    </div>

    @if (!$enabled)
        <div class="mt-5">
            <button type="button" wire:click="enableTwoFactorAuth" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                {{ __('Enable') }}
            </button>
        </div>
    @endif

    @if ($showingQrCode)
        <div class="mt-4 max-w-xl text-sm text-gray-600">
            <p class="font-semibold">
                {{ __('Two factor authentication is now enabled. Scan the following QR code using your phone\'s authenticator application.') }}
            </p>
        </div>

        <div class="mt-4">
            {!! $qrCode !!}
        </div>

        <div class="mt-4 max-w-xl text-sm text-gray-600">
            <p class="font-semibold">
                {{ __('Setup Key') }}: {{ $secret }}
            </p>
        </div>

        <div class="mt-4">
            <x-label for="code" value="{{ __('Code') }}" />
            <x-input id="code" type="text" inputmode="numeric" wire:model="code" class="block mt-1 w-full" autocomplete="one-time-code" />
            @error('code')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mt-4">
            <button type="button" wire:click="confirmTwoFactorAuth" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                {{ __('Confirm') }}
            </button>
        </div>
    @endif

    @if ($enabled)
        <div class="mt-4">
            @if ($showingRecoveryCodes)
                <div class="mt-4 max-w-xl text-sm text-gray-600">
                    <p class="font-semibold">
                        {{ __('Store these recovery codes in a secure password manager. They can be used to recover access to your account if your two factor authentication device is lost.') }}
                    </p>
                </div>

                <div class="grid gap-1 max-w-xl mt-4 px-4 py-4 font-mono text-sm bg-gray-100 rounded-lg">
                    @foreach ($recoveryCodes as $code)
                        <div>{{ $code }}</div>
                    @endforeach
                </div>
            @endif

            <div class="mt-5">
                @if (!$showingRecoveryCodes)
                    <button type="button" wire:click="$set('showingRecoveryCodes', true)" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        {{ __('Show Recovery Codes') }}
                    </button>
                @endif

                <button type="button" wire:click="regenerateRecoveryCodes" class="ml-3 inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    {{ __('Regenerate Recovery Codes') }}
                </button>

                <button type="button" wire:click="$toggle('showingDisableForm')" class="ml-3 inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    {{ __('Disable') }}
                </button>
            </div>
        </div>
    @endif

    <!-- Disable 2FA Form -->
    <x-modal wire:model="showingDisableForm">
        <form wire:submit.prevent="disableTwoFactorAuth" class="p-6">
            <h2 class="text-lg font-medium text-gray-900">
                {{ __('Disable Two Factor Authentication') }}
            </h2>

            <p class="mt-1 text-sm text-gray-600">
                {{ __('Please confirm you would like to disable two factor authentication.') }}
            </p>

            <div class="mt-6">
                <x-label for="disableCode" value="{{ __('Code') }}" />
                <x-input id="disableCode" type="text" inputmode="numeric" wire:model="code" class="mt-1 block w-full" autocomplete="one-time-code" />
                @error('code')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button wire:click="$set('showingDisableForm', false)">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-button class="ml-3">
                    {{ __('Disable') }}
                </x-button>
            </div>
        </form>
    </x-modal>
</div>
