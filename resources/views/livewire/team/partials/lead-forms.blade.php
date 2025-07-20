<div>
    <!-- Header with Create Button -->
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-lg font-medium text-gray-900">Lead Forms</h3>
        <button wire:click="$set('showFormModal', true)" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:outline-none focus:border-indigo-700 focus:ring focus:ring-indigo-200 active:bg-indigo-600 disabled:opacity-25 transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Create Form
        </button>
    </div>

    <!-- Forms List -->
    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul class="divide-y divide-gray-200">
            @forelse($forms ?? [] as $form)
                <li class="px-6 py-4 hover:bg-gray-50">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="text-lg font-medium text-gray-900">{{ $form->name }}</h4>
                            <p class="mt-1 text-sm text-gray-500">{{ $form->description }}</p>
                            <div class="mt-2 flex items-center text-sm text-gray-500">
                                <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                Created {{ $form->created_at->diffForHumans() }}
                            </div>
                        </div>
                        <div class="flex space-x-3">
                            <button wire:click="editForm({{ $form->id }})" class="text-indigo-600 hover:text-indigo-900">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </button>
                            <button wire:click="deleteForm({{ $form->id }})" class="text-red-600 hover:text-red-900">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </li>
            @empty
                <li class="px-6 py-12">
                    <div class="text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No forms created</h3>
                        <p class="mt-1 text-sm text-gray-500">Get started by creating a new lead form.</p>
                    </div>
                </li>
            @endforelse
        </ul>
    </div>

    <!-- Form Modal -->
    <x-modal wire:model="showFormModal">
        <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">
                {{ isset($formData['id']) ? 'Edit Form' : 'Create New Form' }}
            </h3>
            
            <form wire:submit.prevent="saveForm">
                <div class="space-y-4">
                    <!-- Form Name -->
                    <div>
                        <label for="formName" class="block text-sm font-medium text-gray-700">Form Name</label>
                        <input type="text" id="formName" wire:model="formData.name" 
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        @error('formData.name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Form Description -->
                    <div>
                        <label for="formDescription" class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea id="formDescription" wire:model="formData.description" rows="3"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                        @error('formData.description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Form Settings -->
                    <div class="space-y-4">
                        <h4 class="font-medium text-gray-900">Form Settings</h4>
                        
                        <!-- Redirect URL -->
                        <div>
                            <label for="redirectUrl" class="block text-sm font-medium text-gray-700">Redirect URL</label>
                            <input type="url" id="redirectUrl" wire:model="formData.settings.redirect_url"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            @error('formData.settings.redirect_url') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <!-- Success Message -->
                        <div>
                            <label for="successMessage" class="block text-sm font-medium text-gray-700">Success Message</label>
                            <textarea id="successMessage" wire:model="formData.settings.success_message" rows="2"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                            @error('formData.settings.success_message') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <!-- Toggle Settings -->
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <input type="checkbox" id="emailNotification" wire:model="formData.settings.email_notification"
                                    class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                <label for="emailNotification" class="ml-2 block text-sm text-gray-900">
                                    Enable Email Notifications
                                </label>
                            </div>

                            <div class="flex items-center">
                                <input type="checkbox" id="autoResponder" wire:model="formData.settings.auto_responder"
                                    class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                <label for="autoResponder" class="ml-2 block text-sm text-gray-900">
                                    Enable Auto Responder
                                </label>
                            </div>

                            <div class="flex items-center">
                                <input type="checkbox" id="captcha" wire:model="formData.settings.captcha_enabled"
                                    class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                <label for="captcha" class="ml-2 block text-sm text-gray-900">
                                    Enable CAPTCHA
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" wire:click="$set('showFormModal', false)"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Cancel
                    </button>
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        {{ isset($formData['id']) ? 'Update Form' : 'Create Form' }}
                    </button>
                </div>
            </form>
        </div>
    </x-modal>
</div>
