<div class="h-screen flex overflow-hidden bg-white">
    <!-- Sidebar -->
    <div class="flex flex-col w-64 bg-gray-50 border-r border-gray-200">
        <!-- Search -->
        <div class="px-4 py-3 border-b border-gray-200">
            <div class="relative rounded-md shadow-sm">
                <input type="text" wire:model.live.debounce.300ms="searchQuery" class="block w-full pr-10 sm:text-sm border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" placeholder="{{ __('Search messages...') }}">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                    <x-icon name="search" class="h-5 w-5 text-gray-400" />
                </div>
            </div>
        </div>

        <!-- Channels -->
        <div class="flex-1 overflow-y-auto">
            <nav class="px-2 py-4 space-y-1">
                @foreach($this->channels as $channel)
                    <button wire:click="switchChannel({{ $channel->id }})" 
                        class="flex items-center w-full px-2 py-2 text-sm font-medium rounded-md {{ $currentChannel?->id === $channel->id ? 'bg-gray-200 text-gray-900' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}"
                    >
                        <span class="truncate">
                            # {{ $channel->name }}
                        </span>
                        @if($channel->unread_messages_count > 0)
                            <span class="ml-auto inline-block py-0.5 px-2 text-xs rounded-full bg-indigo-100 text-indigo-700">
                                {{ $channel->unread_messages_count }}
                            </span>
                        @endif
                    </button>
                @endforeach
            </nav>
        </div>

        <!-- Team Members -->
        <div class="flex-shrink-0 p-4 border-t border-gray-200">
            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">
                {{ __('Team Members') }}
            </h3>
            <ul class="mt-3 space-y-3">
                @foreach($this->teamMembers as $member)
                    <li class="flex items-center">
                        <img class="h-6 w-6 rounded-full" src="{{ $member->profile_photo_url }}" alt="{{ $member->name }}">
                        <span class="ml-2 text-sm font-medium text-gray-700">{{ $member->name }}</span>
                        <span class="ml-auto w-2 h-2 rounded-full {{ $member->is_online ? 'bg-green-400' : 'bg-gray-300' }}"></span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <!-- Chat Area -->
    <div class="flex-1 flex flex-col">
        <!-- Channel Header -->
        @if($currentChannel)
            <div class="flex-shrink-0 px-4 py-3 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-medium text-gray-900"># {{ $currentChannel->name }}</h2>
                        <p class="text-sm text-gray-500">{{ $currentChannel->description }}</p>
                    </div>
                    @if(auth()->user()->hasTeamRole($team, 'admin'))
                        <button type="button" x-data @click="$dispatch('open-modal', 'channel-settings')" class="inline-flex items-center p-1 border border-transparent rounded-full text-gray-400 hover:text-gray-500">
                            <x-icon name="cog" class="h-6 w-6" />
                        </button>
                    @endif
                </div>
            </div>
        @endif

        <!-- Messages -->
        <div class="flex-1 overflow-y-auto px-4 py-6" id="messages-container">
            <div class="space-y-6">
                @foreach($this->messages as $message)
                    <div wire:key="message-{{ $message->id }}" class="flex space-x-3 {{ $message->user_id === auth()->id() ? 'justify-end' : '' }}">
                        @if($message->user_id !== auth()->id())
                            <div class="flex-shrink-0">
                                <img class="h-10 w-10 rounded-full" src="{{ $message->user->profile_photo_url }}" alt="">
                            </div>
                        @endif
                        
                        <div class="{{ $message->user_id === auth()->id() ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-900' }} rounded-lg px-4 py-2 max-w-lg">
                            @if($message->user_id !== auth()->id())
                                <div class="font-medium">{{ $message->user->name }}</div>
                            @endif
                            <div class="text-sm">{{ $message->content }}</div>
                            @if($message->attachment_path)
                                <div class="mt-2">
                                    <a href="{{ Storage::url($message->attachment_path) }}" target="_blank" class="inline-flex items-center text-sm {{ $message->user_id === auth()->id() ? 'text-indigo-100' : 'text-indigo-600' }}">
                                        <x-icon name="paper-clip" class="h-5 w-5 mr-1" />
                                        {{ $message->attachment_name }}
                                    </a>
                                </div>
                            @endif
                            <div class="mt-1 text-xs {{ $message->user_id === auth()->id() ? 'text-indigo-100' : 'text-gray-500' }}">
                                {{ $message->created_at->format('g:i A') }}
                                @if($message->read_by_count > 0)
                                    · {{ __('Read by') }} {{ $message->read_by_count }}
                                @endif
                            </div>
                        </div>

                        @if($message->user_id === auth()->id())
                            <div class="flex-shrink-0">
                                <img class="h-10 w-10 rounded-full" src="{{ $message->user->profile_photo_url }}" alt="">
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Message Input -->
        @if($currentChannel)
            <div class="flex-shrink-0 px-4 py-3 border-t border-gray-200">
                <form wire:submit.prevent="sendMessage" class="flex space-x-3">
                    <div class="flex-1">
                        <textarea wire:model="messageText" rows="1" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="{{ __('Type your message...') }}"></textarea>
                        @error('messageText') <span class="mt-1 text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div class="flex-shrink-0 flex items-center space-x-2">
                        <div>
                            <input type="file" wire:model="attachment" class="hidden" id="attachment" accept="image/*,application/pdf">
                            <label for="attachment" class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 cursor-pointer">
                                <x-icon name="paper-clip" class="h-5 w-5" />
                            </label>
                            @error('attachment') <span class="mt-1 text-sm text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Send') }}
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </div>

    <!-- Channel Settings Modal -->
    <x-modal name="channel-settings">
        <div class="p-6">
            <h2 class="text-lg font-medium text-gray-900">{{ __('Channel Settings') }}</h2>
            <div class="mt-6 space-y-4">
                <div>
                    <x-label for="channel_name" value="{{ __('Channel Name') }}" />
                    <x-input id="channel_name" type="text" class="mt-1 block w-full" wire:model="channelName" />
                </div>

                <div>
                    <x-label for="channel_description" value="{{ __('Description') }}" />
                    <x-textarea id="channel_description" class="mt-1 block w-full" wire:model="channelDescription" />
                </div>

                <div class="flex items-center">
                    <input type="checkbox" wire:model="isPrivate" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    <span class="ml-2 text-sm text-gray-600">{{ __('Private Channel') }}</span>
                </div>

                @if($currentChannel && !$currentChannel->is_default)
                    <div class="pt-4 border-t border-gray-200">
                        <button type="button" wire:click="deleteChannel" class="text-red-600 hover:text-red-900">
                            {{ __('Delete Channel') }}
                        </button>
                    </div>
                @endif
            </div>
        </div>
        <div class="flex flex-row justify-end px-6 py-4 bg-gray-100 text-right">
            <x-secondary-button x-on:click="$dispatch('close')" wire:loading.attr="disabled" class="mr-3">
                {{ __('Cancel') }}
            </x-secondary-button>
            <x-button wire:click="saveChannelSettings">
                {{ __('Save Changes') }}
            </x-button>
        </div>
    </x-modal>
</div>

@push('scripts')
<script>
    // Auto-scroll to bottom of messages container
    const messagesContainer = document.getElementById('messages-container');
    messagesContainer.scrollTop = messagesContainer.scrollHeight;

    // Mark messages as read when they come into view
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const messageId = entry.target.getAttribute('data-message-id');
                if (messageId) {
                    @this.call('markMessageAsRead', messageId);
                }
            }
        });
    });

    document.querySelectorAll('[data-message-id]').forEach((element) => {
        observer.observe(element);
    });
</script>
@endpush
