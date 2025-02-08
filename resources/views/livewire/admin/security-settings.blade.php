<div>
    <!-- Header -->
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-base font-semibold leading-6 text-gray-900">{{ __('Security Settings') }}</h1>
            <p class="mt-2 text-sm text-gray-700">{{ __('Configure security policies and manage API keys.') }}</p>
        </div>
    </div>

    <!-- Tabs -->
    <div class="mt-8 border-b border-gray-200">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <button @click="$wire.activeTab = 'general'" 
                class="{{ $activeTab === 'general' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }} whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
                {{ __('General') }}
            </button>
            <button @click="$wire.activeTab = 'password'" 
                class="{{ $activeTab === 'password' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }} whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
                {{ __('Password Policy') }}
            </button>
            <button @click="$wire.activeTab = 'headers'" 
                class="{{ $activeTab === 'headers' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }} whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
                {{ __('Security Headers') }}
            </button>
            <button @click="$wire.activeTab = 'cors'" 
                class="{{ $activeTab === 'cors' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }} whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
                {{ __('CORS') }}
            </button>
            <button @click="$wire.activeTab = 'api'" 
                class="{{ $activeTab === 'api' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' }} whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium">
                {{ __('API Keys') }}
            </button>
        </nav>
    </div>

    <!-- General Settings Tab -->
    <div x-show="$wire.activeTab === 'general'" class="mt-8 space-y-6">
        <div class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">
            <div>
                <x-label for="session_lifetime" value="{{ __('Session Lifetime') }}" />
                <div class="mt-1 flex rounded-md shadow-sm">
                    <x-input id="session_lifetime" type="number" class="block w-full rounded-none rounded-l-md"
                        wire:model="settings.session_lifetime" min="1" />
                    <span class="inline-flex items-center rounded-r-md border border-l-0 border-gray-300 px-3 text-gray-500 sm:text-sm">
                        minutes
                    </span>
                </div>
                <x-input-error for="settings.session_lifetime" class="mt-2" />
            </div>

            <div class="space-y-4">
                <label class="flex items-center">
                    <input type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                        wire:model="settings.session_secure">
                    <span class="ml-2">{{ __('Secure Session Cookies') }}</span>
                </label>

                <label class="flex items-center">
                    <input type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                        wire:model="settings.session_http_only">
                    <span class="ml-2">{{ __('HTTP Only Cookies') }}</span>
                </label>
            </div>

            <div>
                <x-label for="session_same_site" value="{{ __('SameSite Cookie Policy') }}" />
                <select id="session_same_site" wire:model="settings.session_same_site"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="lax">Lax</option>
                    <option value="strict">Strict</option>
                    <option value="none">None</option>
                </select>
                <x-input-error for="settings.session_same_site" class="mt-2" />
            </div>
        </div>
    </div>

    <!-- Password Policy Tab -->
    <div x-show="$wire.activeTab === 'password'" class="mt-8 space-y-6">
        <div class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">
            <div>
                <x-label for="min_length" value="{{ __('Minimum Length') }}" />
                <x-input id="min_length" type="number" class="mt-1 block w-full" wire:model="passwordPolicy.min_length" min="8" />
                <x-input-error for="passwordPolicy.min_length" class="mt-2" />
            </div>

            <div class="space-y-4">
                <label class="flex items-center">
                    <input type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                        wire:model="passwordPolicy.require_uppercase">
                    <span class="ml-2">{{ __('Require Uppercase Letter') }}</span>
                </label>

                <label class="flex items-center">
                    <input type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                        wire:model="passwordPolicy.require_numeric">
                    <span class="ml-2">{{ __('Require Number') }}</span>
                </label>

                <label class="flex items-center">
                    <input type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                        wire:model="passwordPolicy.require_special_char">
                    <span class="ml-2">{{ __('Require Special Character') }}</span>
                </label>
            </div>

            <div>
                <x-label for="password_history" value="{{ __('Password History') }}" />
                <div class="mt-1 flex rounded-md shadow-sm">
                    <x-input id="password_history" type="number" class="block w-full rounded-none rounded-l-md"
                        wire:model="passwordPolicy.password_history" min="0" />
                    <span class="inline-flex items-center rounded-r-md border border-l-0 border-gray-300 px-3 text-gray-500 sm:text-sm">
                        passwords
                    </span>
                </div>
                <x-input-error for="passwordPolicy.password_history" class="mt-2" />
                <p class="mt-1 text-sm text-gray-500">
                    {{ __('Number of previous passwords to remember (0 to disable)') }}
                </p>
            </div>

            <div>
                <x-label for="password_expiry" value="{{ __('Password Expiry') }}" />
                <div class="mt-1 flex rounded-md shadow-sm">
                    <x-input id="password_expiry" type="number" class="block w-full rounded-none rounded-l-md"
                        wire:model="passwordPolicy.password_expiry_days" min="0" />
                    <span class="inline-flex items-center rounded-r-md border border-l-0 border-gray-300 px-3 text-gray-500 sm:text-sm">
                        days
                    </span>
                </div>
                <x-input-error for="passwordPolicy.password_expiry_days" class="mt-2" />
                <p class="mt-1 text-sm text-gray-500">
                    {{ __('Days before password expires (0 to disable)') }}
                </p>
            </div>
        </div>
    </div>

    <!-- Security Headers Tab -->
    <div x-show="$wire.activeTab === 'headers'" class="mt-8 space-y-6">
        <div class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">
            <div>
                <x-label for="x_frame_options" value="{{ __('X-Frame-Options') }}" />
                <select id="x_frame_options" wire:model="securityHeaders.x_frame_options"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="DENY">DENY</option>
                    <option value="SAMEORIGIN">SAMEORIGIN</option>
                    <option value="ALLOW-FROM">ALLOW-FROM</option>
                </select>
                <x-input-error for="securityHeaders.x_frame_options" class="mt-2" />
            </div>

            <div>
                <x-label for="x_content_type_options" value="{{ __('X-Content-Type-Options') }}" />
                <select id="x_content_type_options" wire:model="securityHeaders.x_content_type_options"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="nosniff">nosniff</option>
                </select>
                <x-input-error for="securityHeaders.x_content_type_options" class="mt-2" />
            </div>

            <div>
                <x-label for="x_xss_protection" value="{{ __('X-XSS-Protection') }}" />
                <select id="x_xss_protection" wire:model="securityHeaders.x_xss_protection"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="0">0 (Disabled)</option>
                    <option value="1">1 (Enabled)</option>
                    <option value="1; mode=block">1; mode=block</option>
                </select>
                <x-input-error for="securityHeaders.x_xss_protection" class="mt-2" />
            </div>

            <div>
                <x-label for="referrer_policy" value="{{ __('Referrer-Policy') }}" />
                <select id="referrer_policy" wire:model="securityHeaders.referrer_policy"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="no-referrer">no-referrer</option>
                    <option value="no-referrer-when-downgrade">no-referrer-when-downgrade</option>
                    <option value="origin">origin</option>
                    <option value="origin-when-cross-origin">origin-when-cross-origin</option>
                    <option value="same-origin">same-origin</option>
                    <option value="strict-origin">strict-origin</option>
                    <option value="strict-origin-when-cross-origin">strict-origin-when-cross-origin</option>
                    <option value="unsafe-url">unsafe-url</option>
                </select>
                <x-input-error for="securityHeaders.referrer_policy" class="mt-2" />
            </div>

            <div class="sm:col-span-2">
                <x-label for="content_security_policy" value="{{ __('Content Security Policy') }}" />
                <textarea id="content_security_policy" wire:model="securityHeaders.content_security_policy" rows="3"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    placeholder="default-src 'self'; script-src 'self' 'unsafe-inline';"></textarea>
                <x-input-error for="securityHeaders.content_security_policy" class="mt-2" />
                <p class="mt-2 text-sm text-gray-500">
                    {{ __('Enter your Content Security Policy directives. Leave empty to disable.') }}
                </p>
            </div>
        </div>
    </div>

    <!-- CORS Settings Tab -->
    <div x-show="$wire.activeTab === 'cors'" class="mt-8 space-y-6">
        <div class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <x-label for="allowed_origins" value="{{ __('Allowed Origins') }}" />
                <div class="mt-2 space-y-2">
                    @foreach($corsSettings['allowed_origins'] ?? [] as $index => $origin)
                        <div class="flex items-center gap-2">
                            <x-input type="text" class="flex-1" wire:model="corsSettings.allowed_origins.{{ $index }}" />
                            <button type="button" wire:click="removeOrigin({{ $index }})"
                                class="text-red-600 hover:text-red-900">
                                <span class="sr-only">{{ __('Remove') }}</span>
                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    @endforeach
                    <button type="button" wire:click="addOrigin"
                        class="mt-2 inline-flex items-center text-sm text-indigo-600 hover:text-indigo-900">
                        <svg class="mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd" />
                        </svg>
                        {{ __('Add Origin') }}
                    </button>
                </div>
                <x-input-error for="corsSettings.allowed_origins" class="mt-2" />
            </div>

            <div>
                <x-label for="max_age" value="{{ __('Max Age') }}" />
                <div class="mt-1 flex rounded-md shadow-sm">
                    <x-input id="max_age" type="number" class="block w-full rounded-none rounded-l-md"
                        wire:model="corsSettings.max_age" min="0" />
                    <span class="inline-flex items-center rounded-r-md border border-l-0 border-gray-300 px-3 text-gray-500 sm:text-sm">
                        seconds
                    </span>
                </div>
                <x-input-error for="corsSettings.max_age" class="mt-2" />
            </div>

            <div>
                <label class="flex items-center">
                    <input type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                        wire:model="corsSettings.supports_credentials">
                    <span class="ml-2">{{ __('Support Credentials') }}</span>
                </label>
            </div>
        </div>
    </div>

    <!-- API Keys Tab -->
    <div x-show="$wire.activeTab === 'api'" class="mt-8">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h2 class="text-base font-semibold leading-6 text-gray-900">{{ __('API Keys') }}</h2>
                <p class="mt-2 text-sm text-gray-700">
                    {{ __('Create and manage API keys for external integrations.') }}
                </p>
            </div>
            <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                <x-button wire:click="createApiKey">
                    {{ __('Create API Key') }}
                </x-button>
            </div>
        </div>

        <div class="mt-8 flow-root">
            <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                    <table class="min-w-full divide-y divide-gray-300">
                        <thead>
                            <tr>
                                <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">
                                    {{ __('Name') }}
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    {{ __('Created') }}
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    {{ __('Expires') }}
                                </th>
                                <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-0">
                                    <span class="sr-only">{{ __('Actions') }}</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($apiKeys as $key)
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-0">
                                        {{ $key->name }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        {{ $key->created_at->format('M j, Y') }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        {{ $key->expires_at?->format('M j, Y') ?? __('Never') }}
                                    </td>
                                    <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-0">
                                        <button type="button" wire:click="editApiKey({{ $key->id }})"
                                            class="text-indigo-600 hover:text-indigo-900">
                                            {{ __('Edit') }}
                                        </button>
                                        <button type="button" wire:click="deleteApiKey({{ $key->id }})"
                                            class="ml-3 text-red-600 hover:text-red-900">
                                            {{ __('Delete') }}
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-3 py-4 text-sm text-gray-500 text-center">
                                        {{ __('No API keys found.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Save Button -->
    <div class="mt-6 flex justify-end">
        <x-button wire:click="saveSettings" class="ml-3">
            {{ __('Save Changes') }}
        </x-button>
    </div>

    <!-- API Key Modal -->
    <x-modal wire:model="showApiKeyModal">
        <div class="p-6">
            <h2 class="text-lg font-medium text-gray-900">
                {{ $editingApiKey ? __('Edit API Key') : __('Create API Key') }}
            </h2>

            <div class="mt-6 space-y-6">
                <div>
                    <x-label for="api_key_name" value="{{ __('Name') }}" />
                    <x-input id="api_key_name" type="text" class="mt-1 block w-full" wire:model="state.name" />
                    <x-input-error for="state.name" class="mt-2" />
                </div>

                <div>
                    <x-label for="api_key_expires_at" value="{{ __('Expires At') }}" />
                    <x-input id="api_key_expires_at" type="date" class="mt-1 block w-full"
                        wire:model="state.expires_at" min="{{ date('Y-m-d') }}" />
                    <x-input-error for="state.expires_at" class="mt-2" />
                </div>

                <div>
                    <x-label value="{{ __('Permissions') }}" />
                    <div class="mt-2 space-y-2">
                        @foreach(\App\Models\Role::getAllPermissions() as $group => $permissions)
                            <div>
                                <h4 class="text-sm font-medium text-gray-900 capitalize">{{ $group }}</h4>
                                <div class="mt-2 grid grid-cols-1 gap-y-2 sm:grid-cols-2 lg:grid-cols-3">
                                    @foreach($permissions as $permission => $label)
                                        <label class="flex items-center">
                                            <input type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                                wire:model="state.permissions" value="{{ $permission }}">
                                            <span class="ml-2 text-sm text-gray-600">{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <x-input-error for="state.permissions" class="mt-2" />
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <x-button type="button" wire:click="$set('showApiKeyModal', false)">
                    {{ __('Cancel') }}
                </x-button>
                <x-button type="button" wire:click="saveApiKey">
                    {{ __('Save') }}
                </x-button>
            </div>
        </div>
    </x-modal>
</div>
