<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Article Header -->
            <div class="mb-6">
                <nav class="sm:hidden" aria-label="Back">
                    <a href="{{ route('support.kb.index') }}" class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700">
                        <svg class="flex-shrink-0 -ml-1 mr-1 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Back
                    </a>
                </nav>
                <nav class="hidden sm:flex" aria-label="Breadcrumb">
                    <ol role="list" class="flex items-center space-x-4">
                        <li>
                            <div class="flex">
                                <a href="{{ route('support.kb.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-700">Knowledge Base</a>
                            </div>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="flex-shrink-0 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                                <span class="ml-4 text-sm font-medium text-gray-500">{{ $article->category }}</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>

            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6">
                    <div class="flex justify-between items-center">
                        <h2 class="text-2xl font-bold text-gray-900">{{ $article->title }}</h2>
                        @can('update', $article)
                        <a href="{{ route('support.kb.edit', $article) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Edit Article
                        </a>
                        @endcan
                    </div>
                    <div class="mt-2 flex items-center text-sm text-gray-500">
                        <span class="mr-4">
                            <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Updated {{ $article->updated_at->diffForHumans() }}
                        </span>
                        <span class="mr-4">
                            <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            {{ $article->views_count }} views
                        </span>
                        <span>
                            <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                            </svg>
                            {{ $article->category }}
                        </span>
                    </div>
                </div>
                <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
                    <div class="prose max-w-none">
                        {!! $article->content !!}
                    </div>

                    @if($article->attachments->count() > 0)
                    <div class="mt-8 border-t border-gray-200 pt-8">
                        <h3 class="text-lg font-medium text-gray-900">Attachments</h3>
                        <ul role="list" class="mt-4 divide-y divide-gray-200">
                            @foreach($article->attachments as $attachment)
                            <li class="py-3 flex justify-between items-center">
                                <div class="flex items-center">
                                    <svg class="flex-shrink-0 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                    </svg>
                                    <span class="ml-2 flex-1 w-0 truncate">{{ $attachment->file_name }}</span>
                                </div>
                                <div class="ml-4 flex-shrink-0">
                                    <a href="{{ Storage::url($attachment->file_path) }}" target="_blank" class="font-medium text-blue-600 hover:text-blue-500">Download</a>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                </div>

                <!-- Feedback Section -->
                <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
                    @if(!$showFeedbackForm)
                    <div class="flex justify-center">
                        <p class="text-sm text-gray-500 mr-4">Was this article helpful?</p>
                        <button wire:click="$set('showFeedbackForm', true)" wire:click="$set('feedbackType', 'helpful')" class="mr-2 inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-full text-green-700 bg-green-100 hover:bg-green-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                            Yes
                        </button>
                        <button wire:click="$set('showFeedbackForm', true)" wire:click="$set('feedbackType', 'not_helpful')" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-full text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            No
                        </button>
                    </div>
                    @else
                    <form wire:submit.prevent="submitFeedback" class="space-y-4">
                        <div>
                            <label for="feedback" class="block text-sm font-medium text-gray-700">Additional Comments (Optional)</label>
                            <div class="mt-1">
                                <textarea wire:model.defer="feedbackComment" rows="3" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md"></textarea>
                            </div>
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" wire:click="$set('showFeedbackForm', false)" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Cancel
                            </button>
                            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Submit Feedback
                            </button>
                        </div>
                    </form>
                    @endif
                </div>
            </div>

            <!-- Related Articles -->
            @if($relatedArticles->count() > 0)
            <div class="mt-8">
                <h3 class="text-lg font-medium text-gray-900">Related Articles</h3>
                <div class="mt-4 grid gap-5 max-w-lg mx-auto lg:grid-cols-3 lg:max-w-none">
                    @foreach($relatedArticles as $related)
                    <div class="flex flex-col rounded-lg shadow-lg overflow-hidden">
                        <div class="flex-1 bg-white p-6 flex flex-col justify-between">
                            <div class="flex-1">
                                <a href="{{ route('support.kb.show', $related) }}" class="block">
                                    <p class="text-sm font-medium text-blue-600">{{ $related->category }}</p>
                                    <p class="mt-2 text-base font-semibold text-gray-900">{{ $related->title }}</p>
                                    <p class="mt-3 text-sm text-gray-500">{{ Str::limit(strip_tags($related->content), 100) }}</p>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
