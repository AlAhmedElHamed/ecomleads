<div x-data="{ open: true }" class="flex h-screen">
    <!-- Sidebar -->
    <div x-show="open" class="flex w-64 flex-col bg-gray-800">
        <!-- Sidebar header -->
        <div class="flex h-16 shrink-0 items-center border-b border-gray-700 px-4">
            <span class="text-xl font-bold text-white">{{ config('app.name') }}</span>
        </div>

        <!-- User Menu -->
        <div class="border-b border-gray-700 px-4 py-4">
            <div class="flex items-center space-x-3">
                <img class="h-10 w-10 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}" alt="">
                <div>
                    <p class="text-sm font-medium text-white">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-300">{{ auth()->user()->email }}</p>
                </div>
            </div>
            <div class="mt-auto">
                <livewire:auth.logout />
            </div>
        </div>

        <!-- Sidebar content -->
        <nav class="flex-1 space-y-1 px-2 py-4">
            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}" @class([
                'group flex items-center rounded-md px-2 py-2 text-sm font-medium',
                'bg-gray-900 text-white' => request()->routeIs('admin.dashboard'),
                'text-gray-300 hover:bg-gray-700 hover:text-white' => !request()->routeIs('admin.dashboard'),
            ])>
                @svg('heroicon-o-home', 'mr-3 h-6 w-6 flex-shrink-0')
                {{ __('Dashboard') }}
            </a>

            <!-- Teams -->
            <a href="{{ route('admin.teams.index') }}" @class([
                'group flex items-center rounded-md px-2 py-2 text-sm font-medium',
                'bg-gray-900 text-white' => request()->routeIs('admin.teams.*'),
                'text-gray-300 hover:bg-gray-700 hover:text-white' => !request()->routeIs('admin.teams.*'),
            ])>
                @svg('heroicon-o-user-group', 'mr-3 h-6 w-6 flex-shrink-0')
                {{ __('Teams') }}
            </a>

            <!-- Users -->
            <a href="{{ route('admin.users.index') }}" @class([
                'group flex items-center rounded-md px-2 py-2 text-sm font-medium',
                'bg-gray-900 text-white' => request()->routeIs('admin.users.*'),
                'text-gray-300 hover:bg-gray-700 hover:text-white' => !request()->routeIs('admin.users.*'),
            ])>
                @svg('heroicon-o-users', 'mr-3 h-6 w-6 flex-shrink-0')
                {{ __('Users') }}
            </a>

            <!-- Analytics -->
            <a href="{{ route('admin.analytics') }}" @class([
                'group flex items-center rounded-md px-2 py-2 text-sm font-medium',
                'bg-gray-900 text-white' => request()->routeIs('admin.analytics'),
                'text-gray-300 hover:bg-gray-700 hover:text-white' => !request()->routeIs('admin.analytics'),
            ])>
                @svg('heroicon-o-chart-bar', 'mr-3 h-6 w-6 flex-shrink-0')
                {{ __('Analytics') }}
            </a>

            <!-- System Health -->
            <a href="{{ route('admin.system-health') }}" @class([
                'group flex items-center rounded-md px-2 py-2 text-sm font-medium',
                'bg-gray-900 text-white' => request()->routeIs('admin.system-health'),
                'text-gray-300 hover:bg-gray-700 hover:text-white' => !request()->routeIs('admin.system-health'),
            ])>
                @svg('heroicon-o-server', 'mr-3 h-6 w-6 flex-shrink-0')
                {{ __('System Health') }}
            </a>

            <!-- Settings -->
            <a href="{{ route('admin.settings') }}" @class([
                'group flex items-center rounded-md px-2 py-2 text-sm font-medium',
                'bg-gray-900 text-white' => request()->routeIs('admin.settings'),
                'text-gray-300 hover:bg-gray-700 hover:text-white' => !request()->routeIs('admin.settings'),
            ])>
                @svg('heroicon-o-cog', 'mr-3 h-6 w-6 flex-shrink-0')
                {{ __('Settings') }}
            </a>

            <!-- Role Permissions -->
            <a href="{{ route('admin.roles.index') }}" @class([
                'group flex items-center rounded-md px-2 py-2 text-sm font-medium',
                'bg-gray-900 text-white' => request()->routeIs('admin.roles.*'),
                'text-gray-300 hover:bg-gray-700 hover:text-white' => !request()->routeIs('admin.roles.*'),
            ])>
                @svg('heroicon-o-key', 'mr-3 h-6 w-6 flex-shrink-0')
                {{ __('Role Permissions') }}
            </a>

            <!-- Security -->
            <a href="{{ route('admin.security') }}" @class([
                'group flex items-center rounded-md px-2 py-2 text-sm font-medium',
                'bg-gray-900 text-white' => request()->routeIs('admin.security'),
                'text-gray-300 hover:bg-gray-700 hover:text-white' => !request()->routeIs('admin.security'),
            ])>
                @svg('heroicon-o-shield-check', 'mr-3 h-6 w-6 flex-shrink-0')
                {{ __('Security') }}
            </a>

            <!-- Audit Log -->
            <a href="{{ route('admin.audit-log') }}" @class([
                'group flex items-center rounded-md px-2 py-2 text-sm font-medium',
                'bg-gray-900 text-white' => request()->routeIs('admin.audit-log'),
                'text-gray-300 hover:bg-gray-700 hover:text-white' => !request()->routeIs('admin.audit-log'),
            ])>
                @svg('heroicon-o-clipboard-document-list', 'mr-3 h-6 w-6 flex-shrink-0')
                {{ __('Audit Log') }}
            </a>
        </nav>
    </div>

    <!-- Toggle button -->
    <button @click="open = !open" class="absolute left-0 top-0 mt-4 ml-4 flex h-8 w-8 items-center justify-center rounded-full bg-gray-800 text-white focus:outline-none focus:ring-2 focus:ring-white">
        <svg x-show="!open" class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
        </svg>
        <svg x-show="open" class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>

    <!-- Main content -->
    <div class="flex-1">
        {{ $slot }}
    </div>
</div>
