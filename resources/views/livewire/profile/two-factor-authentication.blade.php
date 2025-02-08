<div>
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Two Factor Authentication</h3>
                <p class="mt-2 text-sm text-gray-700">Add additional security to your account using two factor authentication.</p>
            </div>
        </div>

        @if (!auth()->user()->two_factor_confirmed_at)
            <div class="mt-4">
                <div class="rounded-md bg-yellow-50 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-yellow-800">Two factor authentication is not enabled yet.</h3>
                            <div class="mt-2 text-sm text-yellow-700">
                                <p>When two factor authentication is enabled, you will be prompted for a secure, random token during authentication. You may retrieve this token from your phone's Google Authenticator application.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if (!$showingQrCode)
                <div class="mt-4">
                    <x-button wire:click="enableTwoFactorAuth">
                        Enable Two Factor Authentication
                    </x-button>
                </div>
            @endif
        @else
            <div class="mt-4">
                <div class="rounded-md bg-green-50 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-green-800">Two factor authentication is enabled.</h3>
                            <div class="mt-2 text-sm text-green-700">
                                <p>Two factor authentication is now enabled. Scan the following QR code using your phone's authenticator application.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 flex space-x-4">
                <x-button wire:click="showRecoveryCodes">
                    Show Recovery Codes
                </x-button>

                <x-button wire:click="regenerateRecoveryCodes">
                    Regenerate Recovery Codes
                </x-button>

                <x-button wire:click="disableTwoFactorAuth" class="bg-red-600 hover:bg-red-500">
                    Disable Two Factor Authentication
                </x-button>
            </div>
        @endif

        @if ($showingQrCode)
            <div class="mt-4 max-w-xl text-sm text-gray-600">
                <p class="font-semibold">Two factor authentication is now enabled. Scan the following QR code using your phone's authenticator application.</p>
            </div>

            <div class="mt-4">
                {!! $this->qrCodeSvg !!}
            </div>

            <div class="mt-4 max-w-xl text-sm text-gray-600">
                <p class="font-semibold">To finish enabling two factor authentication, scan the QR code with your phone's authenticator application and enter the generated code below:</p>
            </div>

            <form wire:submit="confirmTwoFactorAuth" class="mt-4">
                <div>
                    <label for="code" class="block text-sm font-medium text-gray-700">Code</label>
                    <div class="mt-1">
                        <input type="text" wire:model="confirmationCode" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                    </div>
                    @error('confirmationCode') <span class="mt-2 text-sm text-red-600">{{ $message }}</span> @enderror
                </div>

                <div class="mt-4">
                    <x-button type="submit">
                        Confirm
                    </x-button>
                </div>
            </form>
        @endif

        @if ($showingRecoveryCodes)
            <div class="mt-4 max-w-xl text-sm text-gray-600">
                <p class="font-semibold">Store these recovery codes in a secure password manager. They can be used to recover access to your account if your two factor authentication device is lost.</p>
            </div>

            <div class="mt-4 grid gap-1 max-w-xl rounded-lg bg-gray-100 px-4 py-4 font-mono text-sm">
                @foreach ($this->recoveryCodes as $code)
                    <div>{{ $code }}</div>
                @endforeach
            </div>
        @endif
    </div>
</div>
