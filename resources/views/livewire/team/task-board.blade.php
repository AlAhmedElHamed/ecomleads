<div class="min-h-screen bg-gray-100">
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-semibold text-gray-900">{{ __('Task Board') }}</h2>
                <button type="button" x-data @click="$dispatch('open-modal', 'create-list')" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700">
                    {{ __('New List') }}
                </button>
            </div>

            <!-- Filters -->
            <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-4">
                <div>
                    <x-input type="text" wire:model.live.debounce.300ms="searchQuery" placeholder="{{ __('Search tasks...') }}" class="w-full" />
                </div>
                <div>
                    <x-select wire:model.live="filterStatus" class="w-full">
                        <option value="">{{ __('All Statuses') }}</option>
                        <option value="pending">{{ __('Pending') }}</option>
                        <option value="in_progress">{{ __('In Progress') }}</option>
                        <option value="completed">{{ __('Completed') }}</option>
                    </x-select>
                </div>
                <div>
                    <x-select wire:model.live="filterMember" class="w-full">
                        <option value="">{{ __('All Members') }}</option>
                        @foreach($this->teamMembers as $member)
                            <option value="{{ $member->id }}">{{ $member->name }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div>
                    <x-select wire:model.live="filterPriority" class="w-full">
                        <option value="">{{ __('All Priorities') }}</option>
                        <option value="low">{{ __('Low') }}</option>
                        <option value="medium">{{ __('Medium') }}</option>
                        <option value="high">{{ __('High') }}</option>
                    </x-select>
                </div>
            </div>

            <!-- Task Board -->
            <div class="flex space-x-4 overflow-x-auto pb-6">
                @foreach($lists as $list)
                    <div wire:key="list-{{ $list->id }}" class="flex-shrink-0 w-80">
                        <!-- List Header -->
                        <div class="bg-gray-50 rounded-t-lg p-4 flex items-center justify-between">
                            @if($editingList && $editingList['id'] === $list->id)
                                <input type="text" wire:model="editingList.name" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" @keydown.enter="$wire.updateList({{ $list->id }})" @keydown.escape="$wire.cancelEditing()">
                            @else
                                <h3 class="text-lg font-medium text-gray-900">{{ $list->name }}</h3>
                                <div class="flex items-center space-x-2">
                                    <button wire:click="startEditingList({{ $list->id }})" class="text-gray-400 hover:text-gray-500">
                                        <x-icon name="pencil" class="h-5 w-5" />
                                    </button>
                                    <button wire:click="deleteList({{ $list->id }})" class="text-gray-400 hover:text-gray-500">
                                        <x-icon name="trash" class="h-5 w-5" />
                                    </button>
                                </div>
                            @endif
                        </div>

                        <!-- Tasks -->
                        <div class="bg-white rounded-b-lg shadow">
                            <div class="p-4 space-y-4">
                                @foreach($list->tasks as $task)
                                    <div wire:key="task-{{ $task->id }}" class="bg-white border rounded-lg shadow-sm">
                                        @if($editingTask && $editingTask['id'] === $task->id)
                                            <div class="p-4">
                                                <input type="text" wire:model="editingTask.title" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm mb-4" placeholder="{{ __('Task title') }}">
                                                
                                                <textarea wire:model="editingTask.description" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm mb-4" placeholder="{{ __('Description') }}"></textarea>
                                                
                                                <div class="grid grid-cols-2 gap-4 mb-4">
                                                    <div>
                                                        <x-label for="status" value="{{ __('Status') }}" />
                                                        <x-select wire:model="editingTask.status" class="w-full">
                                                            <option value="pending">{{ __('Pending') }}</option>
                                                            <option value="in_progress">{{ __('In Progress') }}</option>
                                                            <option value="completed">{{ __('Completed') }}</option>
                                                        </x-select>
                                                    </div>
                                                    <div>
                                                        <x-label for="priority" value="{{ __('Priority') }}" />
                                                        <x-select wire:model="editingTask.priority" class="w-full">
                                                            <option value="low">{{ __('Low') }}</option>
                                                            <option value="medium">{{ __('Medium') }}</option>
                                                            <option value="high">{{ __('High') }}</option>
                                                        </x-select>
                                                    </div>
                                                </div>

                                                <div class="mb-4">
                                                    <x-label for="due_date" value="{{ __('Due Date') }}" />
                                                    <x-input type="date" wire:model="editingTask.due_date" class="w-full" />
                                                </div>

                                                <div class="mb-4">
                                                    <x-label for="members" value="{{ __('Assigned Members') }}" />
                                                    <div class="mt-2 space-y-2">
                                                        @foreach($this->teamMembers as $member)
                                                            <label class="inline-flex items-center">
                                                                <input type="checkbox" wire:model="selectedMembers" value="{{ $member->id }}" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                                                <span class="ml-2">{{ $member->name }}</span>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div class="mb-4">
                                                    <x-label for="attachment" value="{{ __('Attachment') }}" />
                                                    <input type="file" wire:model="attachment" class="mt-1">
                                                    @error('attachment') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                                                </div>

                                                <div class="flex justify-end space-x-2">
                                                    <x-secondary-button wire:click="cancelEditing">
                                                        {{ __('Cancel') }}
                                                    </x-secondary-button>
                                                    <x-button wire:click="updateTask({{ $task->id }})">
                                                        {{ __('Save') }}
                                                    </x-button>
                                                </div>
                                            </div>
                                        @else
                                            <div class="p-4">
                                                <div class="flex items-center justify-between mb-2">
                                                    <h4 class="text-sm font-medium text-gray-900">{{ $task->title }}</h4>
                                                    <div class="flex items-center space-x-2">
                                                        <button wire:click="startEditingTask({{ $task->id }})" class="text-gray-400 hover:text-gray-500">
                                                            <x-icon name="pencil" class="h-4 w-4" />
                                                        </button>
                                                        <button wire:click="deleteTask({{ $task->id }})" class="text-gray-400 hover:text-gray-500">
                                                            <x-icon name="trash" class="h-4 w-4" />
                                                        </button>
                                                    </div>
                                                </div>

                                                @if($task->description)
                                                    <p class="text-sm text-gray-500 mb-2">{{ $task->description }}</p>
                                                @endif

                                                <div class="flex items-center space-x-4 text-xs text-gray-500">
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $task->status === 'completed' ? 'bg-green-100 text-green-800' : ($task->status === 'in_progress' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                                                        {{ __(ucfirst(str_replace('_', ' ', $task->status))) }}
                                                    </span>
                                                    
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $task->priority === 'high' ? 'bg-red-100 text-red-800' : ($task->priority === 'medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                                                        {{ __(ucfirst($task->priority)) }}
                                                    </span>

                                                    @if($task->due_date)
                                                        <span class="inline-flex items-center">
                                                            <x-icon name="calendar" class="h-4 w-4 mr-1" />
                                                            {{ $task->due_date->format('M d, Y') }}
                                                        </span>
                                                    @endif
                                                </div>

                                                @if($task->members->isNotEmpty())
                                                    <div class="mt-2 flex -space-x-1">
                                                        @foreach($task->members as $member)
                                                            <img class="h-6 w-6 rounded-full ring-2 ring-white" src="{{ $member->profile_photo_url }}" alt="{{ $member->name }}" title="{{ $member->name }}">
                                                        @endforeach
                                                    </div>
                                                @endif

                                                @if($task->attachment_path)
                                                    <div class="mt-2">
                                                        <a href="{{ Storage::url($task->attachment_path) }}" target="_blank" class="inline-flex items-center text-sm text-indigo-600 hover:text-indigo-900">
                                                            <x-icon name="paper-clip" class="h-4 w-4 mr-1" />
                                                            {{ __('View Attachment') }}
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                @endforeach

                                <!-- New Task Form -->
                                <div class="mt-4">
                                    <div class="flex items-center space-x-2">
                                        <x-input type="text" wire:model="newTaskTitle" wire:keydown.enter="createTask({{ $list->id }})" placeholder="{{ __('Add a task...') }}" class="w-full" />
                                        <x-button wire:click="createTask({{ $list->id }})">
                                            {{ __('Add') }}
                                        </x-button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Create List Modal -->
    <x-modal name="create-list">
        <div class="p-6">
            <h2 class="text-lg font-medium text-gray-900">{{ __('Create New List') }}</h2>
            <div class="mt-4">
                <x-label for="newListName" value="{{ __('List Name') }}" />
                <x-input type="text" wire:model="newListName" class="mt-1 block w-full" />
            </div>
            <div class="mt-6 flex justify-end space-x-2">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-secondary-button>
                <x-button wire:click="createList">
                    {{ __('Create') }}
                </x-button>
            </div>
        </div>
    </x-modal>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.14.0/Sortable.min.js"></script>
<script>
    document.addEventListener('livewire:load', function () {
        const lists = document.querySelectorAll('.task-list');
        lists.forEach(list => {
            new Sortable(list, {
                group: 'tasks',
                animation: 150,
                onEnd: function (evt) {
                    const taskId = evt.item.getAttribute('data-task-id');
                    const newListId = evt.to.getAttribute('data-list-id');
                    const newPosition = evt.newIndex;
                    @this.updateTaskPosition(taskId, newListId, newPosition);
                }
            });
        });

        const board = document.querySelector('.task-board');
        new Sortable(board, {
            animation: 150,
            handle: '.list-handle',
            onEnd: function (evt) {
                const listId = evt.item.getAttribute('data-list-id');
                const newPosition = evt.newIndex;
                @this.updateListPosition(listId, newPosition);
            }
        });
    });
</script>
@endpush
