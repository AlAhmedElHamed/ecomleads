<div class="w-full max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
     x-data="{ 
        showConfirmation: false,
        processing: false,
        success: false,
        error: null
     }"
     @refund-success.window="success = true; processing = false"
     @refund-error.window="error = $event.detail.message; processing = false">

    <!-- Mobile-optimized header -->
    <div class="mb-6 md:mb-8">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
            Process Refund
        </h2>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            Please fill in the refund details below
        </p>
    </div>

    <!-- Form with touch-friendly inputs -->
    <form wire:submit.prevent="processRefund" class="space-y-6">
        <!-- Transaction ID -->
        <div>
            <label for="transactionId" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Transaction ID
            </label>
            <input type="text"
                   id="transactionId"
                   wire:model="transactionId"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white h-12"
                   readonly>
        </div>

        <!-- Refund Amount -->
        <div>
            <label for="refundAmount" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Refund Amount
            </label>
            <div class="mt-1 relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <span class="text-gray-500 sm:text-sm">$</span>
                </div>
                <input type="number"
                       id="refundAmount"
                       wire:model="refundAmount"
                       class="pl-7 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white h-12"
                       placeholder="0.00"
                       step="0.01">
            </div>
            @error('refundAmount')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Reason -->
        <div>
            <label for="reason" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Reason for Refund
            </label>
            <textarea id="reason"
                      wire:model="reason"
                      rows="4"
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                      placeholder="Please provide a detailed reason for the refund"></textarea>
            @error('reason')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end space-x-3">
            <button type="button"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 h-12"
                    @click="$dispatch('close-modal')">
                Cancel
            </button>
            <button type="submit"
                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 h-12"
                    :disabled="processing"
                    x-text="processing ? 'Processing...' : 'Process Refund'">
            </button>
        </div>
    </form>

    <!-- Success Message -->
    <div x-show="success"
         x-transition
         class="fixed inset-0 flex items-center justify-center px-4 py-6 pointer-events-none sm:p-0 z-50"
         role="alert">
        <div class="max-w-sm w-full bg-white shadow-lg rounded-lg pointer-events-auto ring-1 ring-black ring-opacity-5 overflow-hidden">
            <div class="p-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div class="ml-3 w-0 flex-1">
                        <p class="text-sm font-medium text-gray-900">
                            Refund processed successfully!
                        </p>
                    </div>
                    <div class="ml-4 flex-shrink-0 flex">
                        <button @click="success = false"
                                class="bg-white rounded-md inline-flex text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <span class="sr-only">Close</span>
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Error Message -->
    <div x-show="error"
         x-transition
         class="fixed inset-0 flex items-center justify-center px-4 py-6 pointer-events-none sm:p-0 z-50"
         role="alert">
        <div class="max-w-sm w-full bg-white shadow-lg rounded-lg pointer-events-auto ring-1 ring-black ring-opacity-5 overflow-hidden">
            <div class="p-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </div>
                    <div class="ml-3 w-0 flex-1">
                        <p class="text-sm font-medium text-gray-900" x-text="error"></p>
                    </div>
                    <div class="ml-4 flex-shrink-0 flex">
                        <button @click="error = null"
                                class="bg-white rounded-md inline-flex text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <span class="sr-only">Close</span>
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
