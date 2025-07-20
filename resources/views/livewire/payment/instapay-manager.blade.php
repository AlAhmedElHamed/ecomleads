<div class="w-full max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
     x-data="{ 
        showPaymentModal: false,
        processing: false,
        verifying: false,
        success: false,
        error: null,
        paymentUrl: null,
        initializePayment() {
            $wire.initializePayment()
        },
        handlePaymentCallback(status) {
            if (status === 'success') {
                this.success = true;
                this.showPaymentModal = false;
            }
        }
     }"
     @payment-initialized.window="paymentUrl = $event.detail.url; showPaymentModal = true"
     @payment-error.window="error = $event.detail.message; processing = false"
     @payment-verified.window="handlePaymentCallback($event.detail.status)">

    <!-- Mobile-optimized header -->
    <div class="mb-6 md:mb-8">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
            Make Payment
        </h2>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            Secure payment processing with Instapay
        </p>
    </div>

    <!-- Form with touch-friendly inputs -->
    <form wire:submit.prevent="initializePayment" class="space-y-6">
        <!-- Amount -->
        <div>
            <label for="amount" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Amount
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
                       step="0.01">
            </div>
            @error('amount')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Currency -->
        <div>
            <label for="currency" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Currency
            </label>
            <select id="currency"
                    wire:model.defer="currency"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white h-12">
                <option value="USD">USD</option>
                <option value="EUR">EUR</option>
                <option value="GBP">GBP</option>
            </select>
            @error('currency')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Email
            </label>
            <input type="email"
                   id="email"
                   wire:model.defer="email"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white h-12"
                   placeholder="your@email.com">
            @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Purpose -->
        <div>
            <label for="purpose" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Payment Purpose (Optional)
            </label>
            <input type="text"
                   id="purpose"
                   wire:model.defer="purpose"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white h-12"
                   placeholder="What is this payment for?">
            @error('purpose')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end">
            <button type="submit"
                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 h-12 disabled:opacity-50"
                    :disabled="processing"
                    x-text="processing ? 'Processing...' : 'Pay Now'">
            </button>
        </div>
    </form>

    <!-- Payment Modal -->
    <div x-show="showPaymentModal"
         x-transition
         class="fixed inset-0 z-50 overflow-y-auto"
         aria-labelledby="modal-title"
         role="dialog"
         aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                 aria-hidden="true"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                  aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                <div>
                    <div class="mt-3 text-center sm:mt-5">
                        <h3 class="text-lg leading-6 font-medium text-gray-900"
                            id="modal-title">
                            Complete Your Payment
                        </h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500">
                                You will be redirected to Instapay to complete your payment.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="mt-5 sm:mt-6 sm:grid sm:grid-cols-2 sm:gap-3 sm:grid-flow-row-dense">
                    <button type="button"
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:col-start-2 sm:text-sm"
                            @click="window.location.href = paymentUrl">
                        Proceed to Payment
                    </button>
                    <button type="button"
                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:col-start-1 sm:text-sm"
                            @click="showPaymentModal = false">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Message -->
    <div x-show="success"
         x-transition
         class="fixed bottom-0 inset-x-0 pb-2 sm:pb-5"
         x-transition:enter="transform ease-out duration-300 transition"
         x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
         x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0">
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
                            Payment Successful!
                        </p>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Your payment has been processed successfully.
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
                            Payment Error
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
