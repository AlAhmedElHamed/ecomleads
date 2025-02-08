<x-mobile-layout>
    <x-slot name="header">
        Settings
    </x-slot>

    <div class="space-y-6">
        <!-- Profile Settings -->
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg">
            <div class="p-4 sm:p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="flex-shrink-0">
                            <img class="h-10 w-10 rounded-full" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}">
                        </div>
                        <div>
                            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ Auth::user()->name }}</h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ Auth::user()->email }}</p>
                        </div>
                    </div>
                    <a href="{{ route('profile.show') }}" class="text-sm font-medium text-primary hover:text-primary-dark">
                        Edit
                    </a>
                </div>
            </div>
        </div>

        <!-- App Settings -->
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg divide-y divide-gray-200 dark:divide-gray-700">
            <!-- Theme -->
            <div class="p-4 sm:p-6" x-data="{ darkMode: localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches) }">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-medium text-gray-900 dark:text-gray-100">Dark Mode</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Toggle between light and dark themes</p>
                    </div>
                    <button 
                        type="button" 
                        class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2"
                        :class="darkMode ? 'bg-primary' : 'bg-gray-200'"
                        @click="darkMode = !darkMode; if (darkMode) { document.documentElement.classList.add('dark'); localStorage.theme = 'dark'; } else { document.documentElement.classList.remove('dark'); localStorage.theme = 'light'; }"
                        role="switch"
                    >
                        <span class="sr-only">Toggle dark mode</span>
                        <span 
                            class="pointer-events-none relative inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
                            :class="darkMode ? 'translate-x-5' : 'translate-x-0'"
                        >
                            <span
                                class="absolute inset-0 flex h-full w-full items-center justify-center transition-opacity"
                                :class="darkMode ? 'opacity-0 ease-out duration-100' : 'opacity-100 ease-in duration-200'"
                            >
                                <svg class="h-3 w-3 text-gray-400" fill="none" viewBox="0 0 12 12">
                                    <path d="M4 8l2-2m0 0l2-2M6 6L4 4m2 2l2 2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span
                                class="absolute inset-0 flex h-full w-full items-center justify-center transition-opacity"
                                :class="darkMode ? 'opacity-100 ease-in duration-200' : 'opacity-0 ease-out duration-100'"
                            >
                                <svg class="h-3 w-3 text-primary" fill="currentColor" viewBox="0 0 12 12">
                                    <path d="M3.707 5.293a1 1 0 00-1.414 1.414l1.414-1.414zM5 8l-.707.707a1 1 0 001.414 0L5 8zm4.707-3.293a1 1 0 00-1.414-1.414l1.414 1.414zm-7.414 2l2 2 1.414-1.414-2-2-1.414 1.414zm3.414 2l4-4-1.414-1.414-4 4 1.414 1.414z" />
                                </svg>
                            </span>
                        </span>
                    </button>
                </div>
            </div>

            <!-- Notifications -->
            <div class="p-4 sm:p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-medium text-gray-900 dark:text-gray-100">Push Notifications</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Receive notifications about new leads and campaign updates</p>
                    </div>
                    <button
                        type="button"
                        x-data="{ enabled: false }"
                        @click="enabled = !enabled"
                        class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2"
                        :class="enabled ? 'bg-primary' : 'bg-gray-200'"
                        role="switch"
                    >
                        <span class="sr-only">Enable notifications</span>
                        <span
                            class="pointer-events-none relative inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
                            :class="enabled ? 'translate-x-5' : 'translate-x-0'"
                        ></span>
                    </button>
                </div>
            </div>

            <!-- Language -->
            <div class="p-4 sm:p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-medium text-gray-900 dark:text-gray-100">Language</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Choose your preferred language</p>
                    </div>
                    <select class="block w-24 rounded-md border-0 py-1.5 pl-3 pr-10 text-gray-900 dark:text-gray-100 ring-1 ring-inset ring-gray-300 dark:ring-gray-700 focus:ring-2 focus:ring-primary sm:text-sm sm:leading-6 bg-white dark:bg-gray-800">
                        <option value="en">English</option>
                        <option value="es">Español</option>
                        <option value="fr">Français</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Danger Zone -->
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg">
            <div class="p-4 sm:p-6">
                <h3 class="text-base font-medium text-red-600">Danger Zone</h3>
                <div class="mt-4 space-y-4">
                    <div>
                        <button type="button" class="text-sm text-red-600 hover:text-red-500">
                            Delete Account
                        </button>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Once you delete your account, there is no going back. Please be certain.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- App Info -->
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg">
            <div class="p-4 sm:p-6">
                <h3 class="text-base font-medium text-gray-900 dark:text-gray-100">About</h3>
                <div class="mt-4 space-y-4">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Version 1.0.0</p>
                        <div class="mt-4 flex space-x-4">
                            <a href="#" class="text-sm text-primary hover:text-primary-dark">Privacy Policy</a>
                            <a href="#" class="text-sm text-primary hover:text-primary-dark">Terms of Service</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-mobile-layout>
