<div>
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-3xl font-bold tracking-tight text-gray-900">
            {{ __('Two Factor Authentication') }}
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600">
            {{ $recovery 
                ? __('Please enter one of your recovery codes to access your account.') 
                : __('Please enter the verification code from your authenticator app.') 
            }}
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
            <form wire:submit="verify" class="space-y-6">
                <div>
                    <label for="code" class="block text-sm font-medium text-gray-700">
                        {{ $recovery ? __('Recovery Code') : __('Authentication Code') }}
                    </label>
                    <div class="mt-1">
                        <input
                            wire:model="code"
                            id="code"
                            name="code"
                            type="text"
                            inputmode="{{ $recovery ? 'text' : 'numeric' }}"
                            autocomplete="one-time-code"
                            required
                            class="block w-full appearance-none rounded-md border border-gray-300 px-3 py-2 placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm"
                        />
                    </div>
                    @error('code')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <button
                        type="button"
                        wire:click="{{ $recovery ? 'useAuthenticator' : 'useRecoveryCode' }}"
                        class="text-sm font-medium text-indigo-600 hover:text-indigo-500"
                    >
                        {{ $recovery
                            ? __('Use authenticator code')
                            : __('Use recovery code')
                        }}
                    </button>
                </div>

                <div>
                    <button
                        type="submit"
                        class="flex w-full justify-center rounded-md border border-transparent bg-indigo-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        {{ __('Verify') }}
                    </button>
                </div>
            </form>

            <div class="mt-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="bg-white px-2 text-gray-500">{{ __('Or') }}</span>
                    </div>
                </div>

                <div class="mt-6">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button
                            type="submit"
                            class="flex w-full justify-center rounded-md border border-gray-300 bg-white py-2 px-4 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                        >
                            {{ __('Sign out') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
