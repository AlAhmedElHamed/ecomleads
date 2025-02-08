<div>
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="md:flex md:items-center md:justify-between mb-4">
            <div class="flex-1 min-w-0">
                <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
                    A/B Tests
                </h2>
            </div>
            <div class="mt-4 flex md:mt-0 md:ml-4">
                <button wire:click="$set('showCreateModal', true)" class="ml-3 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Create New Test
                </button>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white shadow rounded-lg mb-6 p-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Status</label>
                    <select wire:model.live="filters.status" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="">All</option>
                        <option value="draft">Draft</option>
                        <option value="running">Running</option>
                        <option value="paused">Paused</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Type</label>
                    <select wire:model.live="filters.type" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="">All</option>
                        <option value="campaign">Campaign</option>
                        <option value="landing_page">Landing Page</option>
                        <option value="ad_creative">Ad Creative</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Search</label>
                    <input type="text" wire:model.live="filters.search" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md" placeholder="Search tests...">
                </div>
            </div>
        </div>

        <!-- Tests List -->
        <div class="bg-white shadow overflow-hidden sm:rounded-md">
            <ul class="divide-y divide-gray-200">
                @forelse($tests as $test)
                    <li>
                        <div class="px-4 py-4 sm:px-6">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <h3 class="text-lg font-medium text-gray-900">{{ $test->name }}</h3>
                                    <p class="mt-1 text-sm text-gray-500">{{ $test->description }}</p>
                                </div>
                                <div class="flex items-center space-x-2">
                                    @if($test->status === 'draft')
                                        <button wire:click="startTest({{ $test->id }})" class="inline-flex items-center px-3 py-1 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
                                            Start
                                        </button>
                                    @elseif($test->status === 'running')
                                        <button wire:click="pauseTest({{ $test->id }})" class="inline-flex items-center px-3 py-1 border border-transparent text-sm font-medium rounded-md text-white bg-yellow-600 hover:bg-yellow-700">
                                            Pause
                                        </button>
                                        <button wire:click="stopTest({{ $test->id }})" class="inline-flex items-center px-3 py-1 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700">
                                            Stop
                                        </button>
                                    @elseif($test->status === 'paused')
                                        <button wire:click="resumeTest({{ $test->id }})" class="inline-flex items-center px-3 py-1 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
                                            Resume
                                        </button>
                                    @endif
                                    <button wire:click="editTest({{ $test->id }})" class="inline-flex items-center px-3 py-1 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                        Edit
                                    </button>
                                    <button wire:click="confirmDelete({{ $test->id }})" class="inline-flex items-center px-3 py-1 border border-gray-300 text-sm font-medium rounded-md text-red-700 bg-white hover:bg-gray-50">
                                        Delete
                                    </button>
                                </div>
                            </div>
                            <div class="mt-2 sm:flex sm:justify-between">
                                <div class="sm:flex">
                                    <p class="flex items-center text-sm text-gray-500">
                                        Type: {{ ucfirst(str_replace('_', ' ', $test->type)) }}
                                    </p>
                                    <p class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0 sm:ml-6">
                                        Status: 
                                        <span class="ml-1 px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            @if($test->status === 'running') bg-green-100 text-green-800
                                            @elseif($test->status === 'paused') bg-yellow-100 text-yellow-800
                                            @elseif($test->status === 'completed') bg-gray-100 text-gray-800
                                            @else bg-blue-100 text-blue-800
                                            @endif">
                                            {{ ucfirst($test->status) }}
                                        </span>
                                    </p>
                                </div>
                                <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                                    <p>Created {{ $test->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </div>
                    </li>
                @empty
                    <li class="px-4 py-4 sm:px-6">
                        <p class="text-gray-500 text-center">No tests found.</p>
                    </li>
                @endforelse
            </ul>
        </div>

        <div class="mt-4">
            {{ $tests->links() }}
        </div>
    </div>

    <!-- Create/Edit Modal -->
    <x-modal wire:model="showCreateModal">
        <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900">
                {{ $selectedTest ? 'Edit Test' : 'Create New Test' }}
            </h3>
            <form wire:submit="save" class="mt-4 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <input type="text" wire:model="form.name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    @error('form.name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Type</label>
                    <select wire:model="form.type" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="">Select Type</option>
                        <option value="campaign">Campaign</option>
                        <option value="landing_page">Landing Page</option>
                        <option value="ad_creative">Ad Creative</option>
                    </select>
                    @error('form.type') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="flex justify-end">
                    <button type="button" wire:click="$set('showCreateModal', false)" class="mr-3 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        {{ $selectedTest ? 'Update' : 'Create' }}
                    </button>
                </div>
            </form>
        </div>
    </x-modal>

    <!-- Delete Confirmation Modal -->
    <x-modal wire:model="showDeleteModal">
        <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900">Delete Test</h3>
            <p class="mt-2 text-sm text-gray-500">
                Are you sure you want to delete this test? This action cannot be undone.
            </p>
            <div class="mt-4 flex justify-end">
                <button type="button" wire:click="$set('showDeleteModal', false)" class="mr-3 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Cancel
                </button>
                <button type="button" wire:click="deleteTest" class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                    Delete
                </button>
            </div>
        </div>
    </x-modal>
</div>
