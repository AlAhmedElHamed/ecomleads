<div class="space-y-6">
    <!-- Tasks Section -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-4 sm:p-6 lg:p-8">
            <div class="sm:flex sm:items-center sm:justify-between">
                <h3 class="text-lg font-medium text-gray-900">{{ __('Team Tasks') }}</h3>
                <div class="mt-3 sm:mt-0 sm:ml-4">
                    <button type="button" x-data @click="$dispatch('open-modal', 'new-task-modal')" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <x-icon name="plus" class="h-4 w-4 mr-2" /> {{ __('New Task') }}
                    </button>
                </div>
            </div>

            <div class="mt-6 flow-root">
                <ul role="list" class="-my-5 divide-y divide-gray-200">
                    @forelse($this->tasks as $task)
                        <li class="py-4">
                            <div class="flex items-center space-x-4">
                                <div class="flex-shrink-0">
                                    <button wire:click="toggleTaskStatus({{ $task->id }})" class="flex items-center justify-center h-8 w-8 rounded-full {{ $task->status === 'completed' ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-400' }}">
                                        <x-icon name="check" class="h-5 w-5" />
                                    </button>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate">
                                        {{ $task->title }}
                                    </p>
                                    <div class="mt-1 flex items-center space-x-2 text-sm text-gray-500">
                                        <span>{{ __('Due') }}: {{ $task->due_date->format('M j, Y') }}</span>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ 
                                            $task->priority === 'high' ? 'bg-red-100 text-red-800' : 
                                            ($task->priority === 'medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') 
                                        }}">
                                            {{ __(ucfirst($task->priority)) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <img class="h-8 w-8 rounded-full" src="{{ $task->assignee->profile_photo_url }}" alt="{{ $task->assignee->name }}">
                                    <button wire:click="deleteTask({{ $task->id }})" class="text-gray-400 hover:text-red-600">
                                        <x-icon name="trash" class="h-5 w-5" />
                                    </button>
                                </div>
                            </div>
                            @if($task->comments->isNotEmpty())
                                <div class="mt-4 pl-12">
                                    <h4 class="text-sm font-medium text-gray-900">{{ __('Comments') }}</h4>
                                    <div class="mt-2 space-y-4">
                                        @foreach($task->comments as $comment)
                                            <div class="flex space-x-3">
                                                <div class="flex-shrink-0">
                                                    <img class="h-6 w-6 rounded-full" src="{{ $comment->user->profile_photo_url }}" alt="">
                                                </div>
                                                <div class="flex-1 space-y-1">
                                                    <div class="flex items-center justify-between">
                                                        <h3 class="text-sm font-medium">{{ $comment->user->name }}</h3>
                                                        <p class="text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</p>
                                                    </div>
                                                    <p class="text-sm text-gray-500">{{ $comment->content }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                            <div class="mt-4 pl-12">
                                <form wire:submit.prevent="addComment('task', {{ $task->id }})" class="flex space-x-2">
                                    <div class="flex-1">
                                        <input type="text" wire:model="newComment" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="{{ __('Add a comment...') }}">
                                    </div>
                                    <button type="submit" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        {{ __('Post') }}
                                    </button>
                                </form>
                            </div>
                        </li>
                    @empty
                        <li class="py-4">
                            <div class="text-center text-sm text-gray-500">
                                {{ __('No tasks yet. Create one to get started!') }}
                            </div>
                        </li>
                    @endforelse
                </ul>
                <div class="mt-6">
                    {{ $this->tasks->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Notes Section -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-4 sm:p-6 lg:p-8">
            <div class="sm:flex sm:items-center sm:justify-between">
                <h3 class="text-lg font-medium text-gray-900">{{ __('Team Notes') }}</h3>
                <div class="mt-3 sm:mt-0 sm:ml-4">
                    <button type="button" x-data @click="$dispatch('open-modal', 'new-note-modal')" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <x-icon name="plus" class="h-4 w-4 mr-2" /> {{ __('New Note') }}
                    </button>
                </div>
            </div>

            <div class="mt-6 flow-root">
                <ul role="list" class="-my-5 divide-y divide-gray-200">
                    @forelse($this->notes as $note)
                        <li class="py-5">
                            <div class="relative focus-within:ring-2 focus-within:ring-indigo-500">
                                <h3 class="text-sm font-semibold text-gray-800">
                                    <span class="absolute inset-0" aria-hidden="true"></span>
                                    {{ $note->title }}
                                </h3>
                                <p class="mt-1 text-sm text-gray-600 line-clamp-2">{{ $note->content }}</p>
                                @if($note->attachments->isNotEmpty())
                                    <ul class="mt-2 space-y-1">
                                        @foreach($note->attachments as $attachment)
                                            <li class="flex items-center text-sm">
                                                <x-icon name="paper-clip" class="h-4 w-4 text-gray-400 mr-2" />
                                                <a href="{{ Storage::url($attachment->path) }}" target="_blank" class="text-indigo-600 hover:text-indigo-900">
                                                    {{ $attachment->name }}
                                                </a>
                                                <span class="ml-1 text-gray-500">({{ number_format($attachment->size / 1024, 1) }} KB)</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                            <div class="mt-2 flex items-center space-x-4">
                                <div class="flex items-center text-sm text-gray-500">
                                    <img class="h-6 w-6 rounded-full mr-2" src="{{ $note->user->profile_photo_url }}" alt="">
                                    {{ $note->user->name }}
                                </div>
                                <span class="text-sm text-gray-500">{{ $note->created_at->diffForHumans() }}</span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $note->visibility === 'team' ? 'bg-green-100 text-green-800' : 'bg-purple-100 text-purple-800' }}">
                                    {{ __($note->visibility === 'team' ? 'Team' : 'Private') }}
                                </span>
                                @if($note->user_id === auth()->id())
                                    <button wire:click="deleteNote({{ $note->id }})" class="text-gray-400 hover:text-red-600">
                                        <x-icon name="trash" class="h-5 w-5" />
                                    </button>
                                @endif
                            </div>
                            @if($note->comments->isNotEmpty())
                                <div class="mt-4">
                                    <h4 class="text-sm font-medium text-gray-900">{{ __('Comments') }}</h4>
                                    <div class="mt-2 space-y-4">
                                        @foreach($note->comments as $comment)
                                            <div class="flex space-x-3">
                                                <div class="flex-shrink-0">
                                                    <img class="h-6 w-6 rounded-full" src="{{ $comment->user->profile_photo_url }}" alt="">
                                                </div>
                                                <div class="flex-1 space-y-1">
                                                    <div class="flex items-center justify-between">
                                                        <h3 class="text-sm font-medium">{{ $comment->user->name }}</h3>
                                                        <p class="text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</p>
                                                    </div>
                                                    <p class="text-sm text-gray-500">{{ $comment->content }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                            <div class="mt-4">
                                <form wire:submit.prevent="addComment('note', {{ $note->id }})" class="flex space-x-2">
                                    <div class="flex-1">
                                        <input type="text" wire:model="newComment" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="{{ __('Add a comment...') }}">
                                    </div>
                                    <button type="submit" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        {{ __('Post') }}
                                    </button>
                                </form>
                            </div>
                        </li>
                    @empty
                        <li class="py-4">
                            <div class="text-center text-sm text-gray-500">
                                {{ __('No notes yet. Create one to get started!') }}
                            </div>
                        </li>
                    @endforelse
                </ul>
                <div class="mt-6">
                    {{ $this->notes->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- New Task Modal -->
    <x-modal name="new-task-modal">
        <form wire:submit.prevent="createTask">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">{{ __('Create New Task') }}</h2>
                <div class="mt-6 space-y-4">
                    <div>
                        <x-label for="title" value="{{ __('Title') }}" />
                        <x-input id="title" type="text" wire:model="newTask.title" class="mt-1 block w-full" />
                        <x-input-error for="newTask.title" class="mt-2" />
                    </div>

                    <div>
                        <x-label for="description" value="{{ __('Description') }}" />
                        <x-textarea id="description" wire:model="newTask.description" class="mt-1 block w-full" rows="3" />
                        <x-input-error for="newTask.description" class="mt-2" />
                    </div>

                    <div>
                        <x-label for="due_date" value="{{ __('Due Date') }}" />
                        <x-input id="due_date" type="date" wire:model="newTask.due_date" class="mt-1 block w-full" />
                        <x-input-error for="newTask.due_date" class="mt-2" />
                    </div>

                    <div>
                        <x-label for="assigned_to" value="{{ __('Assign To') }}" />
                        <x-select id="assigned_to" wire:model="newTask.assigned_to" class="mt-1 block w-full">
                            <option value="">{{ __('Select Team Member') }}</option>
                            @foreach($this->teamMembers as $member)
                                <option value="{{ $member->id }}">{{ $member->name }}</option>
                            @endforeach
                        </x-select>
                        <x-input-error for="newTask.assigned_to" class="mt-2" />
                    </div>

                    <div>
                        <x-label for="priority" value="{{ __('Priority') }}" />
                        <x-select id="priority" wire:model="newTask.priority" class="mt-1 block w-full">
                            <option value="low">{{ __('Low') }}</option>
                            <option value="medium">{{ __('Medium') }}</option>
                            <option value="high">{{ __('High') }}</option>
                        </x-select>
                        <x-input-error for="newTask.priority" class="mt-2" />
                    </div>
                </div>
            </div>
            <div class="flex flex-row justify-end px-6 py-4 bg-gray-100 text-right">
                <x-secondary-button x-on:click="$dispatch('close')" wire:loading.attr="disabled" class="mr-3">
                    {{ __('Cancel') }}
                </x-secondary-button>
                <x-button>
                    {{ __('Create Task') }}
                </x-button>
            </div>
        </form>
    </x-modal>

    <!-- New Note Modal -->
    <x-modal name="new-note-modal">
        <form wire:submit.prevent="createNote">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">{{ __('Create New Note') }}</h2>
                <div class="mt-6 space-y-4">
                    <div>
                        <x-label for="note_title" value="{{ __('Title') }}" />
                        <x-input id="note_title" type="text" wire:model="newNote.title" class="mt-1 block w-full" />
                        <x-input-error for="newNote.title" class="mt-2" />
                    </div>

                    <div>
                        <x-label for="note_content" value="{{ __('Content') }}" />
                        <x-textarea id="note_content" wire:model="newNote.content" class="mt-1 block w-full" rows="4" />
                        <x-input-error for="newNote.content" class="mt-2" />
                    </div>

                    <div>
                        <x-label for="visibility" value="{{ __('Visibility') }}" />
                        <x-select id="visibility" wire:model="newNote.visibility" class="mt-1 block w-full">
                            <option value="team">{{ __('Team') }}</option>
                            <option value="private">{{ __('Private') }}</option>
                        </x-select>
                        <x-input-error for="newNote.visibility" class="mt-2" />
                    </div>

                    <div>
                        <x-label for="attachments" value="{{ __('Attachments') }}" />
                        <input type="file" wire:model="attachments" multiple class="mt-1 block w-full" />
                        <x-input-error for="attachments.*" class="mt-2" />
                    </div>
                </div>
            </div>
            <div class="flex flex-row justify-end px-6 py-4 bg-gray-100 text-right">
                <x-secondary-button x-on:click="$dispatch('close')" wire:loading.attr="disabled" class="mr-3">
                    {{ __('Cancel') }}
                </x-secondary-button>
                <x-button>
                    {{ __('Create Note') }}
                </x-button>
            </div>
        </form>
    </x-modal>
</div>
