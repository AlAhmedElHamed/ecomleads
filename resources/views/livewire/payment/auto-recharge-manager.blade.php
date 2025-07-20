<div class="w-full max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
     x-data="{ 
        showConfirmation: false,
        processing: false,
        success: false,
        error: null
     }"
     @settings-updated.window="success = true; setTimeout(() => success = false, 3000)"
     @settings-error.window="error = $event.detail.message"
     @auto-recharge-enabled.window="success = true; setTimeout(() => success = false, 3000)"
     @auto-recharge-disabled.window="success = true; setTimeout(() => success = false, 3000)">

    <!-- Mobile-optimized header -->
    <div class="mb-6 md:mb-8">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
            Auto-Recharge Settings
        </h2>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            Configure automatic balance recharge for your account
        </p>
    </div>

    <!-- Enable/Disable Toggle -->
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-4 sm:p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-medium text-gray-900 dark:text-white">
                    Auto-Recharge
                </h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Automatically recharge your balance when it falls below the threshold
                </p>
            </div>
            <div class="flex items-center">
                <button type="button"
                        class="relative inline-flex flex-shrink-0 h-6 w-11 border-2 border-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                        :class="{ 'bg-indigo-600': @entangle('enabled'), 'bg-gray-200': !@entangle('enabled') }"
                        wire:click="toggleAutoRecharge"
                        :disabled="processing">
                    <span class="sr-only">Enable auto-recharge</span>
                    <span aria-hidden="true"
                          class="pointer-events-none inline-block h-5 w-5 rounded-full bg-white shadow transform ring-0 transition ease-in-out duration-200"
                          :class="{ 'translate-x-5': @entangle('enabled'), 'translate-x-0': !@entangle('enabled') }">
                    </span>
                </button>
            </div>
        </div>
    </div>

    <!-- Settings Form -->
    <form wire:submit.prevent="updateSettings" class="space-y-6 bg-white dark:bg-gray-800 shadow rounded-lg p-4 sm:p-6">
        <!-- Threshold Amount -->
        <div>
            <label for="threshold" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Recharge Threshold
            </label>
            <div class="mt-1 relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <span class="text-gray-500 sm:text-sm">$</span>
                </div>
                <input type="number"
                       id="threshold"
                       wire:model.defer="threshold"
                       class="pl-7 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white h-12"
                       placeholder="0.00"
                       :disabled="!@entangle('enabled')"
                       step="0.01">
            </div>
            @error('threshold')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Recharge Amount -->
        <div>
            <label for="amount" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Recharge Amount
            </label>
            <div class="mt-1 relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <span class="text-gray-500 sm:text-sm">$</span>
                </div>
                <input type="number"
                       id="amount"
                       wire:model.defer="amount"
                       class="pl-7 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white h-12"
                       placeholder="0.00"
                       :disabled="!@entangle('enabled')"
                       step="0.01">
            </div>
            @error('amount')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Payment Method -->
        <div>
            <label for="paymentMethod" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Payment Method
            </label>
            <select id="paymentMethod"
                    wire:model.defer="paymentMethod"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white h-12"
                    :disabled="!@entangle('enabled')">
                <option value="">Select a payment method</option>
                @foreach($paymentMethods as $method)
                    <option value="{{ $method['id'] }}">{{ $method['name'] }}</option>
                @endforeach
            </select>
            @error('paymentMethod')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end">
            <button type="submit"
                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 h-12 disabled:opacity-50"
                    :disabled="processing || !@entangle('enabled')"
                    x-text="processing ? 'Saving...' : 'Save Settings'">
            </button>
        </div>
    </form>

    <!-- Success Message -->
    <div x-show="success"
         x-transition
         class="fixed bottom-0 inset-x-0 pb-2 sm:pb-5">
        <div class="max-w-md w-full mx-auto shadow-lg rounded-lg pointer-events-auto flex ring-1 ring-black ring-opacity-5 bg-white dark:bg-gray-800">
            <div class="w-0 flex-1 p-4">
                <div class="flex items-start">
                    <div class="flex-shrink-0 pt-0.5">
                        <svg class="h-10 w-10 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div class="ml-3 w-0 flex-1">
                        <p class="text-sm font-medium text-gray-900 dark:text-white">
                            Settings Updated Successfully
                        </p>
                    </div>
                </div>
            </div>
            <div class="flex border-l border-gray-200">
                <button class="w-full border border-transparent rounded-none rounded-r-lg p-4 flex items-center justify-center text-sm font-medium text-indigo-600 hover:text-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        @click="success = false">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- Error Message -->
    <div x-show="error"
         x-transition
         class="fixed bottom-0 inset-x-0 pb-2 sm:pb-5">
        <div class="max-w-md w-full mx-auto shadow-lg rounded-lg pointer-events-auto flex ring-1 ring-black ring-opacity-5 bg-white dark:bg-gray-800">
            <div class="w-0 flex-1 p-4">
                <div class="flex items-start">
                    <div class="flex-shrink-0 pt-0.5">
                        <svg class="h-10 w-10 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div class="ml-3 w-0 flex-1">
                        <p class="text-sm font-medium text-gray-900 dark:text-white">
                            Error
                        </p>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400" x-text="error">
                        </p>
                    </div>
                </div>
            </div>
            <div class="flex border-l border-gray-200">
                <button class="w-full border border-transparent rounded-none rounded-r-lg p-4 flex items-center justify-center text-sm font-medium text-indigo-600 hover:text-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        @click="error = null">
                    Dismiss
                </button>
            </div>
        </div>
    </div>
</div>
