@foreach($navigation as $item)
    @if(!isset($item['role']) || auth()->user()->hasRole($item['role']))
        <a href="{{ route($item['route']) }}" 
           class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs($item['route']) ? 'bg-gray-100 text-gray-900 dark:bg-gray-800 dark:text-white' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white' }}">
            <x-heroicon-o-{{ $item['icon'] }} class="mr-3 flex-shrink-0 h-6 w-6 {{ request()->routeIs($item['route']) ? 'text-gray-500 dark:text-gray-400' : 'text-gray-400 group-hover:text-gray-500 dark:text-gray-400 dark:group-hover:text-gray-300' }}" />
            {{ $item['name'] }}
        </a>
    @endif
@endforeach
