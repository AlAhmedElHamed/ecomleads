<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name') . ' - ' . __('Documentation') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50" x-data="{ menuOpen: false }">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <!-- Logo -->
                        <div class="flex-shrink-0 flex items-center">
                            <a href="{{ route('dashboard') }}" class="text-xl font-bold text-gray-800">
                                {{ config('app.name') }}
                            </a>
                        </div>
                    </div>

                    <!-- Language Switcher -->
                    <div class="flex items-center">
                        <livewire:language-switcher />
                    </div>
                </div>
            </div>
        </nav>

        <div class="py-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="lg:grid lg:grid-cols-12 lg:gap-8">
                    <!-- Sidebar -->
                    <div class="hidden lg:block lg:col-span-3">
                        <nav class="sticky top-4 space-y-4" aria-label="Sidebar">
                            <div class="bg-white shadow sm:rounded-lg p-4">
                                {{ $sidebar ?? '' }}
                            </div>
                        </nav>
                    </div>

                    <!-- Mobile menu button -->
                    <div class="lg:hidden fixed bottom-4 right-4" x-cloak>
                        <button @click="menuOpen = !menuOpen" class="bg-primary-600 text-white p-3 rounded-full shadow-lg">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    </div>

                    <!-- Mobile sidebar -->
                    <div x-show="menuOpen" 
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 transform translate-x-full"
                         x-transition:enter-end="opacity-100 transform translate-x-0"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 transform translate-x-0"
                         x-transition:leave-end="opacity-0 transform translate-x-full"
                         class="fixed inset-0 z-40 lg:hidden"
                         @click.away="menuOpen = false"
                         x-cloak>
                        <div class="fixed inset-0 bg-gray-600 bg-opacity-75"></div>
                        <div class="fixed inset-y-0 {{ app()->getLocale() === 'ar' ? 'right-0' : 'left-0' }} max-w-xs w-full bg-white shadow-xl flex flex-col">
                            <div class="flex-1 overflow-y-auto">
                                <div class="p-4">
                                    {{ $sidebar ?? '' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Main content -->
                    <main class="lg:col-span-9">
                        <div class="bg-white shadow sm:rounded-lg">
                            <div class="p-6">
                                <!-- Breadcrumbs -->
                                <nav class="text-sm font-medium mb-6" aria-label="Breadcrumb">
                                    <ol class="list-none p-0 inline-flex">
                                        <li class="flex items-center">
                                            <a href="{{ route('docs.index') }}" class="text-gray-500 hover:text-gray-700">
                                                {{ __('docs.navigation.documentation') }}
                                            </a>
                                        </li>
                                        {{ $breadcrumbs ?? '' }}
                                    </ol>
                                </nav>

                                <!-- Title -->
                                <h1 class="text-3xl font-bold text-gray-900 mb-6">
                                    {{ $title ?? '' }}
                                </h1>

                                <!-- Content -->
                                <div class="prose max-w-none">
                                    {{ $slot }}
                                </div>

                                <!-- Navigation -->
                                @if(isset($previousPage) || isset($nextPage))
                                    <div class="mt-8 border-t border-gray-200 pt-6 flex justify-between">
                                        @if(isset($previousPage))
                                            <a href="{{ $previousPage['url'] }}" class="text-primary-600 hover:text-primary-700">
                                                <span class="text-sm">{{ __('docs.navigation.previous') }}</span>
                                                <div class="mt-1">{{ $previousPage['title'] }}</div>
                                            </a>
                                        @endif

                                        @if(isset($nextPage))
                                            <a href="{{ $nextPage['url'] }}" class="text-primary-600 hover:text-primary-700 {{ app()->getLocale() === 'ar' ? 'text-left' : 'text-right' }}">
                                                <span class="text-sm">{{ __('docs.navigation.next') }}</span>
                                                <div class="mt-1">{{ $nextPage['title'] }}</div>
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </main>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
