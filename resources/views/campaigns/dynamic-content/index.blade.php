<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dynamic Content') }} - {{ $campaign->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    <!-- Dynamic Content List -->
                    <div class="space-y-6">
                        @foreach($dynamicContent as $content)
                            <div class="bg-white dark:bg-gray-700 shadow overflow-hidden sm:rounded-lg">
                                <div class="px-4 py-5 sm:px-6">
                                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100">
                                        {{ $content->name }}
                                    </h3>
                                </div>
                                <div class="border-t border-gray-200 dark:border-gray-600">
                                    <dl>
                                        <div class="bg-gray-50 dark:bg-gray-800 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                                Content
                                            </dt>
                                            <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100 sm:mt-0 sm:col-span-2">
                                                {{ $content->content }}
                                            </dd>
                                        </div>
                                        <div class="bg-white dark:bg-gray-700 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                                Conditions
                                            </dt>
                                            <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100 sm:mt-0 sm:col-span-2">
                                                <ul class="border border-gray-200 dark:border-gray-600 rounded-md divide-y divide-gray-200 dark:divide-gray-600">
                                                    @foreach($content->conditions as $condition)
                                                        <li class="pl-3 pr-4 py-3 flex items-center justify-between text-sm">
                                                            <div class="w-0 flex-1 flex items-center">
                                                                <span class="ml-2 flex-1 w-0 truncate">
                                                                    {{ $condition['field'] }} 
                                                                    {{ str_replace('_', ' ', $condition['operator']) }} 
                                                                    {{ $condition['value'] }}
                                                                </span>
                                                            </div>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </dd>
                                        </div>
                                    </dl>
                                </div>
                                <div class="bg-gray-50 dark:bg-gray-800 px-4 py-4 sm:px-6 flex justify-end space-x-3">
                                    <button type="button" onclick="Livewire.dispatch('openModal', { component: 'edit-dynamic-content', arguments: { id: {{ $content->id }} }})" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                                        Edit
                                    </button>
                                    <form action="{{ route('campaigns.dynamic-content.destroy', [$campaign, $content]) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach

                        @if($dynamicContent->isEmpty())
                            <div class="text-center text-gray-500 dark:text-gray-400 py-8">
                                No dynamic content found.
                            </div>
                        @endif
                    </div>

                    <!-- Add New Dynamic Content Button -->
                    <div class="mt-6">
                        <button type="button" onclick="Livewire.dispatch('openModal', { component: 'create-dynamic-content', arguments: { campaignId: {{ $campaign->id }} }})" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                            Add Dynamic Content
                        </button>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $dynamicContent->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
