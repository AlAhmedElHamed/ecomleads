<nav x-data="{ open: false, activeDropdown: null }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    @foreach($menuItems as $item)
                        @if(isset($item['children']))
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" 
                                        @click.away="open = false"
                                        class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out {{ $item['active'] ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                                    <x-icon :name="$item['icon']" class="w-5 h-5 mr-1" />
                                    {{ $item['label'] }}
                                    <svg class="ml-2 -mr-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </button>

                                <div x-show="open"
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="transform opacity-0 scale-95"
                                     x-transition:enter-end="transform opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="transform opacity-100 scale-100"
                                     x-transition:leave-end="transform opacity-0 scale-95"
                                     class="absolute z-50 mt-2 w-48 rounded-md shadow-lg origin-top-right right-0">
                                    <div class="rounded-md ring-1 ring-black ring-opacity-5 py-1 bg-white">
                                        @foreach($item['children'] as $child)
                                            <a href="{{ route($child['route']) }}"
                                               class="block px-4 py-2 text-sm leading-5 text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 {{ $child['active'] ? 'bg-gray-100' : '' }}">
                                                {{ $child['label'] }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @else
                            <x-nav-link :href="route($item['route'])" :active="$item['active']">
                                <x-icon :name="$item['icon']" class="w-5 h-5 mr-1" />
                                {{ $item['label'] }}
                            </x-nav-link>
                        @endif
                    @endforeach
                </div>
            </div>

            <!-- Quick Actions Dropdown -->
            @if(count($quickActions) > 0)
                <div class="hidden sm:flex sm:items-center sm:ml-6">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">
                                <span>Quick Actions</span>
                                <svg class="ml-2 -mr-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            @foreach($quickActions as $action)
                                <x-dropdown-link :href="route($action['route'])">
                                    <div class="flex items-center">
                                        <x-icon :name="$action['icon']" class="w-5 h-5 mr-2" />
                                        {{ $action['label'] }}
                                    </div>
                                </x-dropdown-link>
                            @endforeach
                        </x-slot>
                    </x-dropdown>
                </div>
            @endif

            <!-- Hamburger -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @foreach($menuItems as $item)
                @if(isset($item['children']))
                    <div x-data="{ open: false }">
                        <button @click="open = !open"
                                class="w-full flex items-center pl-3 pr-4 py-2 border-l-4 text-base font-medium transition duration-150 ease-in-out {{ $item['active'] ? 'border-indigo-500 text-indigo-700 bg-indigo-50' : 'border-transparent text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300' }}">
                            <x-icon :name="$item['icon']" class="w-5 h-5 mr-2" />
                            {{ $item['label'] }}
                            <svg class="ml-auto h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        <div x-show="open" class="pl-4">
                            @foreach($item['children'] as $child)
                                <x-responsive-nav-link :href="route($child['route'])" :active="$child['active']">
                                    {{ $child['label'] }}
                                </x-responsive-nav-link>
                            @endforeach
                        </div>
                    </div>
                @else
                    <x-responsive-nav-link :href="route($item['route'])" :active="$item['active']">
                        <div class="flex items-center">
                            <x-icon :name="$item['icon']" class="w-5 h-5 mr-2" />
                            {{ $item['label'] }}
                        </div>
                    </x-responsive-nav-link>
                @endif
            @endforeach
        </div>

        <!-- Quick Actions (Mobile) -->
        @if(count($quickActions) > 0)
            <div class="pt-4 pb-1 border-t border-gray-200">
                <div class="px-4">
                    <div class="font-medium text-base text-gray-800">Quick Actions</div>
                </div>

                <div class="mt-3 space-y-1">
                    @foreach($quickActions as $action)
                        <x-responsive-nav-link :href="route($action['route'])">
                            <div class="flex items-center">
                                <x-icon :name="$action['icon']" class="w-5 h-5 mr-2" />
                                {{ $action['label'] }}
                            </div>
                        </x-responsive-nav-link>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</nav>
