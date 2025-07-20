<div class="flex flex-col h-full">
    <div class="flex-1 min-h-0 overflow-y-auto p-4 space-y-4" id="chat-messages">
        @foreach($this->messages as $message)
            <div class="flex items-start {{ $message['user_id'] === auth()->id() ? 'justify-end' : 'justify-start' }}">
                <div class="flex items-start space-x-4 max-w-3xl {{ $message['user_id'] === auth()->id() ? 'flex-row-reverse space-x-reverse' : '' }}">
                    <div class="flex-shrink-0">
                        <img class="h-10 w-10 rounded-full" src="{{ $message['user']['profile_photo_url'] }}" alt="">
                    </div>
                    <div>
                        <div class="flex items-center space-x-2">
                            <span class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $message['user']['name'] }}</span>
                            <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($message['created_at'])->diffForHumans() }}</span>
                        </div>
                        <div class="mt-1 text-sm text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg px-4 py-2">
                            {{ $message['content'] }}
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="border-t border-gray-200 dark:border-gray-700 px-4 py-4 sm:px-6">
        <div class="flex space-x-3">
            <div class="flex-shrink-0">
                <img class="h-10 w-10 rounded-full" src="{{ auth()->user()->profile_photo_url }}" alt="">
            </div>
            <div class="min-w-0 flex-1">
                <form wire:submit.prevent="sendMessage">
                    <div>
                        <label for="messageText" class="sr-only">Message</label>
                        <textarea wire:model="messageText" id="messageText" rows="1" class="block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 shadow-sm focus:border-primary focus:ring-primary sm:text-sm" placeholder="Type your message..."></textarea>
                        @error('messageText') <span class="mt-1 text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div class="mt-3 flex items-center justify-between">
                        <div class="flex-shrink-0">
                            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                                Send
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Scroll to bottom of chat messages on load and when new messages arrive
    const scrollToBottom = () => {
        const chatMessages = document.getElementById('chat-messages');
        chatMessages.scrollTop = chatMessages.scrollHeight;
    };

    document.addEventListener('livewire:initialized', () => {
        scrollToBottom();
    });

    Livewire.on('messageAdded', () => {
        scrollToBottom();
    });
</script>
@endpush
