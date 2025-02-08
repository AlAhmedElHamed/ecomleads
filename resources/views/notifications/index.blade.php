<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Notifications') }}
            </h2>
            @if($notifications->where('read_at', null)->count() > 0)
                <form action="{{ route('notifications.mark-all-read') }}" method="POST" class="inline">
                    @csrf
                    <x-button>
                        {{ __('Mark All as Read') }}
                    </x-button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    @forelse($notifications as $notification)
                        <div class="flex items-start py-6 {{ !$loop->last ? 'border-b border-gray-200' : '' }} {{ $notification->read_at ? 'opacity-75' : '' }}">
                            <div class="flex-shrink-0">
                                @if($notification->priority === 'high')
                                    <span class="h-4 w-4 rounded-full bg-red-400"></span>
                                @elseif($notification->priority === 'normal')
                                    <span class="h-4 w-4 rounded-full bg-blue-400"></span>
                                @else
                                    <span class="h-4 w-4 rounded-full bg-gray-400"></span>
                                @endif
                            </div>
                            <div class="ml-4 flex-1">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ $notification->data['message'] ?? '' }}
                                    </p>
                                    <div class="ml-4 flex-shrink-0 flex">
                                        @if(!$notification->read_at)
                                            <form action="{{ route('notifications.mark-read', $notification) }}" method="POST" class="mr-2">
                                                @csrf
                                                <button type="submit" class="text-sm text-blue-600 hover:text-blue-500">
                                                    {{ __('Mark as read') }}
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('notifications.destroy', $notification) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm text-red-600 hover:text-red-500">
                                                {{ __('Delete') }}
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <p class="mt-1 text-sm text-gray-500">
                                    {{ $notification->created_at->diffForHumans() }}
                                </p>
                                @if($notification->action_url)
                                    <div class="mt-4">
                                        <a href="{{ $notification->action_url }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                            {{ $notification->action_text ?? __('View') }}
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <p class="text-gray-500">{{ __('No notifications found.') }}</p>
                        </div>
                    @endforelse

                    <div class="mt-6">
                        {{ $notifications->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
