<div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-gray-900">
    <div class="w-full sm:max-w-2xl mt-6 px-6 py-4 bg-white dark:bg-gray-800 shadow-md overflow-hidden sm:rounded-lg">
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-center text-gray-800 dark:text-gray-200">
                Create Your Account
            </h2>
            <div class="mt-3 flex justify-center">
                <div class="flex items-center">
                    @for ($i = 1; $i <= $totalSteps; $i++)
                        <div class="flex items-center {{ $i <= $currentStep ? 'text-blue-600 dark:text-blue-400' : 'text-gray-400' }}">
                            <div class="rounded-full transition duration-500 ease-in-out h-8 w-8 border-2 {{ $i <= $currentStep ? 'border-blue-600 dark:border-blue-400' : 'border-gray-300' }} flex items-center justify-center">
                                @if ($i < $currentStep)
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @else
                                    {{ $i }}
                                @endif
                            </div>
                            @if ($i < $totalSteps)
                                <div class="flex-auto border-t-2 transition duration-500 ease-in-out {{ $i < $currentStep ? 'border-blue-600 dark:border-blue-400' : 'border-gray-300' }}"></div>
                            @endif
                        </div>
                    @endfor
                </div>
            </div>
        </div>

        <form wire:submit="register" class="space-y-6">
            @if ($currentStep === 1)
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="firstName" class="block text-sm font-medium text-gray-700 dark:text-gray-300">First Name</label>
                            <input wire:model="firstName" type="text" id="firstName" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            @error('firstName') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="lastName" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Last Name</label>
                            <input wire:model="lastName" type="text" id="lastName" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            @error('lastName') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                        <input wire:model="email" type="email" id="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Password</label>
                        <input wire:model="password" type="password" id="password" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        @error('password') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Confirm Password</label>
                        <input wire:model="password_confirmation" type="password" id="password_confirmation" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                </div>
            @elseif ($currentStep === 2)
                <div class="space-y-4">
                    <div>
                        <label for="companyName" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Company Name</label>
                        <input wire:model="companyName" type="text" id="companyName" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        @error('companyName') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="position" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Position</label>
                        <input wire:model="position" type="text" id="position" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        @error('position') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="industry" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Industry</label>
                        <input wire:model="industry" type="text" id="industry" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        @error('industry') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
            @else
                <div class="space-y-4">
                    <div>
                        <label for="avatar" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Profile Picture</label>
                        <input wire:model="avatar" type="file" id="avatar" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:text-gray-400 dark:file:bg-gray-700 dark:file:text-gray-300">
                        @error('avatar') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="bio" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Bio</label>
                        <textarea wire:model="bio" id="bio" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                        @error('bio') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Business Type</label>
                        <div class="mt-2 space-y-2">
                            <div class="flex items-center">
                                <input wire:model="businessType" type="radio" id="agency" value="agency" class="h-4 w-4 text-blue-600 focus:ring-blue-500 dark:focus:ring-blue-400">
                                <label for="agency" class="ml-3 block text-sm font-medium text-gray-700 dark:text-gray-300">Agency</label>
                            </div>
                            <div class="flex items-center">
                                <input wire:model="businessType" type="radio" id="freelancer" value="freelancer" class="h-4 w-4 text-blue-600 focus:ring-blue-500 dark:focus:ring-blue-400">
                                <label for="freelancer" class="ml-3 block text-sm font-medium text-gray-700 dark:text-gray-300">Freelancer</label>
                            </div>
                            <div class="flex items-center">
                                <input wire:model="businessType" type="radio" id="business" value="business" class="h-4 w-4 text-blue-600 focus:ring-blue-500 dark:focus:ring-blue-400">
                                <label for="business" class="ml-3 block text-sm font-medium text-gray-700 dark:text-gray-300">Business</label>
                            </div>
                        </div>
                        @error('businessType') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
            @endif

            <div class="flex justify-between pt-4">
                @if ($currentStep > 1)
                    <button type="button" wire:click="previousStep" class="inline-flex justify-center rounded-md border border-transparent bg-gray-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                        Previous
                    </button>
                @else
                    <div></div>
                @endif

                @if ($currentStep < $totalSteps)
                    <button type="button" wire:click="nextStep" class="inline-flex justify-center rounded-md border border-transparent bg-blue-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Next
                    </button>
                @else
                    <button type="submit" class="inline-flex justify-center rounded-md border border-transparent bg-blue-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Create Account
                    </button>
                @endif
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

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    {{ __('Already have an account?') }}
                    <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                        {{ __('Login') }}
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
