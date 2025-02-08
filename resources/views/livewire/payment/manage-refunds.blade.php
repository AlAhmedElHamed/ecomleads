<div>
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-semibold">Manage Refunds</h2>
        <div class="flex space-x-4">
            <x-button wire:click="resetFilters" class="bg-gray-500">
                Reset Filters
            </x-button>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 mb-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <x-label for="status" value="Status" />
                <x-select wire:model="filters.status" class="w-full">
                    <option value="">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="processing">Processing</option>
                    <option value="completed">Completed</option>
                    <option value="failed">Failed</option>
                    <option value="rejected">Rejected</option>
                </x-select>
            </div>

            <div>
                <x-label for="payment_id" value="Payment ID" />
                <x-input wire:model="filters.payment_id" type="text" class="w-full" placeholder="Enter Payment ID" />
            </div>

            <div>
                <x-label for="date_from" value="Date From" />
                <x-input wire:model="filters.date_from" type="date" class="w-full" />
            </div>

            <div>
                <x-label for="date_to" value="Date To" />
                <x-input wire:model="filters.date_to" type="date" class="w-full" />
            </div>
        </div>
    </div>

    <!-- Refunds Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        ID
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Payment ID
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Amount
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Status
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Requested By
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Created At
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($refunds as $refund)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $refund->id }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $refund->payment_id }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ number_format($refund->amount, 2) }} {{ $refund->currency }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($refund->status === 'completed') bg-green-100 text-green-800
                                @elseif($refund->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($refund->status === 'processing') bg-blue-100 text-blue-800
                                @elseif($refund->status === 'failed') bg-red-100 text-red-800
                                @elseif($refund->status === 'rejected') bg-gray-100 text-gray-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ ucfirst($refund->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $refund->requester->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $refund->created_at->format('Y-m-d H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            @if($refund->status === 'pending')
                                @can('approve', $refund)
                                    <x-button wire:click="approveRefund({{ $refund->id }})" class="bg-green-600">
                                        Approve
                                    </x-button>
                                @endcan
                                @can('reject', $refund)
                                    <x-button wire:click="initiateReject({{ $refund->id }})" class="bg-red-600">
                                        Reject
                                    </x-button>
                                @endcan
                            @endif
                            @if($refund->status === 'approved')
                                @can('process', $refund)
                                    <x-button wire:click="processRefund({{ $refund->id }})" class="bg-blue-600">
                                        Process
                                    </x-button>
                                @endcan
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                            No refunds found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-200">
            {{ $refunds->links() }}
        </div>
    </div>

    <!-- Refund Modal -->
    <x-modal wire:model="showRefundModal">
        <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Request Refund</h3>
            <div class="space-y-4">
                <div>
                    <x-label for="amount" value="Amount (Optional - defaults to full amount)" />
                    <x-input wire:model="amount" type="number" step="0.01" class="w-full" />
                    @error('amount') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <x-label for="reason" value="Reason" />
                    <x-input wire:model="reason" type="text" class="w-full" />
                    @error('reason') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <x-label for="notes" value="Additional Notes (Optional)" />
                    <x-textarea wire:model="notes" class="w-full" rows="3" />
                    @error('notes') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <x-button wire:click="$set('showRefundModal', false)" class="bg-gray-500">
                    Cancel
                </x-button>
                <x-button wire:click="submitRefund" class="bg-blue-600">
                    Submit Refund
                </x-button>
            </div>
        </div>
    </x-modal>

    <!-- Reject Modal -->
    <x-modal wire:model="showRejectModal">
        <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Reject Refund</h3>
            <div>
                <x-label for="rejectionReason" value="Rejection Reason" />
                <x-textarea wire:model="rejectionReason" class="w-full" rows="3" />
                @error('rejectionReason') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <x-button wire:click="$set('showRejectModal', false)" class="bg-gray-500">
                    Cancel
                </x-button>
                <x-button wire:click="submitReject" class="bg-red-600">
                    Reject Refund
                </x-button>
            </div>
        </div>
    </x-modal>

    <!-- Notifications -->
    <div
        x-data="{ show: false, message: '', type: 'success' }"
        x-on:notify.window="show = true; message = $event.detail.message; type = $event.detail.type; setTimeout(() => { show = false }, 3000)"
        x-show="show"
        x-transition
        class="fixed bottom-4 right-4"
    >
        <div
            x-bind:class="{
                'bg-green-500': type === 'success',
                'bg-red-500': type === 'error'
            }"
            class="rounded-lg p-4 text-white shadow-lg"
        >
            <span x-text="message"></span>
        </div>
    </div>
</div>
