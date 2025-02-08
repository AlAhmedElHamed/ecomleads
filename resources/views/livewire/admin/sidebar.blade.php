<div 
    x-data="{ 
        open: localStorage.getItem('sidebar-expanded') === 'true',
        setOpen(value) {
            this.open = value
            localStorage.setItem('sidebar-expanded', value)
        }
    }"
    class="min-h-screen flex flex-col flex-auto flex-shrink-0 antialiased bg-gray-50 text-gray-800"
>
    <div 
        x-bind:class="{'w-64': open, 'w-20': !open}"
        class="fixed flex flex-col top-0 left-0 bg-white h-full border-r transition-all duration-300"
    >
        <div class="flex items-center justify-between h-14 border-b px-4">
            <div 
                x-show="open"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 transform scale-90"
                x-transition:enter-end="opacity-100 transform scale-100"
                class="text-xl font-bold text-indigo-600"
            >
                EcomLeads Admin
            </div>
            <button 
                @click="setOpen(!open)" 
                class="p-1 rounded-lg bg-gray-50 hover:bg-gray-100"
                :aria-label="open ? 'Collapse Sidebar' : 'Expand Sidebar'"
            >
                <svg 
                    class="w-6 h-6 text-gray-500 transform"
                    :class="{'rotate-180': !open}"
                    fill="none" 
                    stroke="currentColor" 
                    viewBox="0 0 24 24"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                </svg>
            </button>
        </div>

        <div class="overflow-y-auto overflow-x-hidden flex-grow">
            <ul class="flex flex-col py-4 space-y-1">
                @foreach($menuItems as $item)
                    <li wire:key="{{ $item['route'] }}">
                        <a 
                            href="{{ route($item['route']) }}"
                            wire:navigate
                            @click="$wire.setActiveMenu('{{ $item['route'] }}')"
                            class="relative flex flex-row items-center h-11 focus:outline-none hover:bg-gray-50 text-gray-600 hover:text-gray-800 border-l-4 {{ $activeMenu === $item['route'] ? 'border-indigo-500' : 'border-transparent' }} hover:border-indigo-500 pr-6"
                            x-bind:class="{'justify-center': !open}"
                        >
                            <span class="inline-flex justify-center items-center ml-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"></path>
                                </svg>
                            </span>
                            <span 
                                x-show="open"
                                x-transition:enter="transition ease-out duration-300"
                                x-transition:enter-start="opacity-0 transform -translate-x-3"
                                x-transition:enter-end="opacity-100 transform translate-x-0"
                                class="ml-2 text-sm tracking-wide truncate"
                            >
                                {{ __($item['label']) }}
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
