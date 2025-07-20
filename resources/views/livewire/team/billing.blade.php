<div>
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Billing & Subscription</h1>
            <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                Manage your team's billing information and subscription details.
            </p>
        </div>
    </div>

    <!-- Current Plan -->
    <div class="mt-8">
        <div class="rounded-lg bg-white dark:bg-gray-800 shadow">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100">Current Plan</h3>
                
                @if($subscription)
                    <div class="mt-5">
                        <div class="rounded-md bg-gray-50 dark:bg-gray-900 p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    @if($subscription->cancelled())
                                        <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                                        </svg>
                                    @else
                                        <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                                        </svg>
                                    @endif
                                </div>
                                <div class="ml-3 flex-1 md:flex md:justify-between">
                                    <p class="text-sm text-gray-700 dark:text-gray-300">
                                        @if($subscription->cancelled())
                                            Your subscription will end on {{ $subscription->ends_at->format('F j, Y') }}.
                                        @else
                                            Your subscription renews on {{ $subscription->renews_at->format('F j, Y') }}.
                                        @endif
                                    </p>
                                    <p class="mt-3 text-sm md:mt-0 md:ml-6">
                                        @if($subscription->cancelled())
                                            <button wire:click="$set('showResumeSubscriptionModal', true)" class="whitespace-nowrap font-medium text-primary hover:text-primary/90">
                                                Resume Subscription
                                            </button>
                                        @else
                                            <button wire:click="$set('showCancelSubscriptionModal', true)" class="whitespace-nowrap font-medium text-red-600 hover:text-red-500">
                                                Cancel Subscription
                                            </button>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="mt-5">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            You don't have an active subscription.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Payment Method -->
    <div class="mt-8">
        <div class="rounded-lg bg-white dark:bg-gray-800 shadow">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100">Payment Method</h3>
                
                @if($defaultPaymentMethod)
                    <div class="mt-5">
                        <div class="rounded-md bg-gray-50 dark:bg-gray-900 p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    @switch($defaultPaymentMethod->card_type)
                                        @case('visa')
                                            <svg class="h-8 w-8" viewBox="0 0 36 36" fill="none">
                                                <path d="M33.385 0H2.615A2.615 2.615 0 0 0 0 2.615v30.77A2.615 2.615 0 0 0 2.615 36h30.77A2.615 2.615 0 0 0 36 33.385V2.615A2.615 2.615 0 0 0 33.385 0Z" fill="#1A1F71"/>
                                            </svg>
                                            @break
                                        @case('mastercard')
                                            <svg class="h-8 w-8" viewBox="0 0 36 36" fill="none">
                                                <path d="M33.385 0H2.615A2.615 2.615 0 0 0 0 2.615v30.77A2.615 2.615 0 0 0 2.615 36h30.77A2.615 2.615 0 0 0 36 33.385V2.615A2.615 2.615 0 0 0 33.385 0Z" fill="#EB001B"/>
                                            </svg>
                                            @break
                                        @default
                                            <svg class="h-8 w-8" viewBox="0 0 36 36" fill="none">
                                                <path d="M33.385 0H2.615A2.615 2.615 0 0 0 0 2.615v30.77A2.615 2.615 0 0 0 2.615 36h30.77A2.615 2.615 0 0 0 36 33.385V2.615A2.615 2.615 0 0 0 33.385 0Z" fill="#000"/>
                                            </svg>
                                    @endswitch
                                </div>
                                <div class="ml-4 flex-1">
                                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ ucfirst($defaultPaymentMethod->card_type) }} ending in {{ $defaultPaymentMethod->last_four }}
                                    </p>
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                        Expires {{ sprintf('%02d/%d', $defaultPaymentMethod->expiry_month, $defaultPaymentMethod->expiry_year) }}
                                    </p>
                                </div>
                                <div class="ml-4">
                                    <button wire:click="updateBillingInfo" class="inline-flex items-center rounded-md border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 px-3 py-2 text-sm font-medium leading-4 text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
                                        Update
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="mt-5">
                        <button wire:click="updateBillingInfo" class="inline-flex items-center rounded-md border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
                            Add Payment Method
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Billing History -->
    <div class="mt-8">
        <div class="rounded-lg bg-white dark:bg-gray-800 shadow">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100">Billing History</h3>
                
                @if($invoices->isNotEmpty())
                    <div class="mt-5">
                        <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
                            <table class="min-w-full divide-y divide-gray-300 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-900">
                                    <tr>
                                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 dark:text-gray-100 sm:pl-6">Date</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">Amount</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">Status</th>
                                        <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                            <span class="sr-only">Download</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800">
                                    @foreach($invoices as $invoice)
                                        <tr>
                                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-900 dark:text-gray-100 sm:pl-6">
                                                {{ $invoice->date()->format('F j, Y') }}
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 dark:text-gray-400">
                                                {{ $invoice->total() }}
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 dark:text-gray-400">
                                                <span class="inline-flex rounded-full px-2 text-xs font-semibold leading-5 {{ $invoice->paid ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200' }}">
                                                    {{ $invoice->paid ? 'Paid' : 'Pending' }}
                                                </span>
                                            </td>
                                            <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                                <button wire:click="downloadInvoice('{{ $invoice->id }}')" class="text-primary hover:text-primary/90">
                                                    Download
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @else
                    <div class="mt-5">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            No billing history available.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Cancel Subscription Modal -->
    <x-dialog-modal wire:model="showCancelSubscriptionModal">
        <x-slot name="title">
            Cancel Subscription
        </x-slot>

        <x-slot name="content">
            <div class="sm:flex sm:items-start">
                <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 dark:bg-red-900 sm:mx-0 sm:h-10 sm:w-10">
                    <svg class="h-6 w-6 text-red-600 dark:text-red-200" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                </div>
                <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                    <h3 class="text-base font-semibold leading-6 text-gray-900 dark:text-gray-100">
                        Are you sure you want to cancel your subscription?
                    </h3>
                    <div class="mt-2">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Your subscription will be cancelled at the end of your current billing period. You'll still have access to all features until then.
                        </p>
                    </div>
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$set('showCancelSubscriptionModal', false)" wire:loading.attr="disabled">
                Nevermind
            </x-secondary-button>

            <x-danger-button class="ml-3" wire:click="cancelSubscription" wire:loading.attr="disabled">
                Cancel Subscription
            </x-danger-button>
        </x-slot>
    </x-dialog-modal>

    <!-- Resume Subscription Modal -->
    <x-dialog-modal wire:model="showResumeSubscriptionModal">
        <x-slot name="title">
            Resume Subscription
        </x-slot>

        <x-slot name="content">
            <div class="sm:flex sm:items-start">
                <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-green-100 dark:bg-green-900 sm:mx-0 sm:h-10 sm:w-10">
                    <svg class="h-6 w-6 text-green-600 dark:text-green-200" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                    <h3 class="text-base font-semibold leading-6 text-gray-900 dark:text-gray-100">
                        Resume your subscription?
                    </h3>
                    <div class="mt-2">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Your subscription will be resumed and you'll continue to be billed according to your previous billing cycle.
                        </p>
                    </div>
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="$set('showResumeSubscriptionModal', false)" wire:loading.attr="disabled">
                Cancel
            </x-secondary-button>

            <x-button class="ml-3" wire:click="resumeSubscription" wire:loading.attr="disabled">
                Resume Subscription
            </x-button>
        </x-slot>
    </x-dialog-modal>
</div>
