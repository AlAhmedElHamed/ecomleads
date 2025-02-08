<div class="space-y-6">
    <!-- Metrics -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-4">
        <x-metric-card 
            title="{{ __('Total Articles') }}" 
            value="{{ $metrics['total_articles'] }}" 
            icon="document-text" 
            class="bg-blue-50"
        />
        <x-metric-card 
            title="{{ __('Published') }}" 
            value="{{ $metrics['published_articles'] }}" 
            icon="check-circle"
            class="bg-green-50"
        />
        <x-metric-card 
            title="{{ __('Featured') }}" 
            value="{{ $metrics['featured_articles'] }}" 
            icon="star"
            class="bg-yellow-50"
        />
        <x-metric-card 
            title="{{ __('Categories') }}" 
            value="{{ $metrics['total_categories'] }}" 
            icon="folder"
            class="bg-purple-50"
        />
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 sm:p-6 lg:p-8">
        <div class="space-y-4">
            <div class="flex flex-col sm:flex-row gap-4">
                <x-input 
                    wire:model.live.debounce.300ms="filters.search" 
                    type="search" 
                    placeholder="{{ __('Search articles...') }}"
                    class="sm:w-1/3"
                />

                <x-select wire:model.live="filters.category_id" class="sm:w-1/3">
                    <option value="">{{ __('All Categories') }}</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->name }} ({{ $category->articles_count }})
                        </option>
                    @endforeach
                </x-select>

                <x-select wire:model.live="filters.status" class="sm:w-1/3">
                    <option value="">{{ __('All Statuses') }}</option>
                    <option value="draft">{{ __('Draft') }}</option>
                    <option value="published">{{ __('Published') }}</option>
                    <option value="archived">{{ __('Archived') }}</option>
                </x-select>
            </div>

            <div class="flex justify-end space-x-4">
                <x-button wire:click="createCategory" variant="secondary">
                    {{ __('New Category') }}
                </x-button>
                <x-button wire:click="createArticle">
                    {{ __('New Article') }}
                </x-button>
            </div>
        </div>
    </div>

    <!-- Categories List -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-4 sm:p-6 lg:p-8">
            <h2 class="text-lg font-medium text-gray-900">{{ __('Categories') }}</h2>
            <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($categories as $category)
                    <div wire:key="category-{{ $category->id }}" class="relative group bg-white p-6 rounded-lg border hover:shadow-lg transition-shadow">
                        <div class="flex items-center justify-between">
                            <h3 class="text-base font-semibold text-gray-900">{{ $category->name }}</h3>
                            <div class="flex items-center space-x-2">
                                <button wire:click="editCategory({{ $category->id }})" class="text-gray-400 hover:text-gray-500">
                                    <x-icon name="pencil" class="h-5 w-5" />
                                </button>
                                <button wire:click="deleteCategory({{ $category->id }})" class="text-gray-400 hover:text-red-500">
                                    <x-icon name="trash" class="h-5 w-5" />
                                </button>
                            </div>
                        </div>
                        <p class="mt-2 text-sm text-gray-500">{{ $category->description }}</p>
                        <p class="mt-4 text-sm text-gray-600">
                            {{ trans_choice('{0} No articles|{1} :count article|[2,*] :count articles', $category->articles_count, ['count' => $category->articles_count]) }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Articles List -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="min-w-full align-middle">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('Article') }}
                        </th>
                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('Category') }}
                        </th>
                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('Status') }}
                        </th>
                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('Author') }}
                        </th>
                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('Last Updated') }}
                        </th>
                        <th class="px-6 py-3 bg-gray-50 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('Actions') }}
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($articles as $article)
                        <tr wire:key="article-{{ $article->id }}" class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    @if($article->is_featured)
                                        <x-icon name="star" class="h-5 w-5 text-yellow-400 mr-2" />
                                    @endif
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $article->title }}</div>
                                        <div class="text-sm text-gray-500">{{ Str::limit(strip_tags($article->content), 100) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                    {{ $article->category->name }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button wire:click="toggleArticleStatus({{ $article->id }})" type="button" class="inline-flex items-center px-2.5 py-1.5 border border-transparent text-xs font-medium rounded shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 {{ $this->getStatusColor($article->status) }}">
                                    {{ __(ucfirst($article->status)) }}
                                </button>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-8 w-8">
                                        <img class="h-8 w-8 rounded-full" src="{{ $article->creator->profile_photo_url }}" alt="">
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $article->creator->name }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $article->updated_at->diffForHumans() }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <x-button wire:click="toggleFeatured({{ $article->id }})" size="sm" variant="secondary">
                                    @if($article->is_featured)
                                        {{ __('Unfeature') }}
                                    @else
                                        {{ __('Feature') }}
                                    @endif
                                </x-button>
                                <x-button wire:click="editArticle({{ $article->id }})" size="sm">
                                    {{ __('Edit') }}
                                </x-button>
                                <x-button wire:click="deleteArticle({{ $article->id }})" size="sm" variant="danger">
                                    {{ __('Archive') }}
                                </x-button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                {{ __('No articles found.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-gray-200">
            {{ $articles->links() }}
        </div>
    </div>

    <!-- Article Form Modal -->
    <x-modal name="article-form" :show="false" max-width="4xl">
        <form wire:submit="saveArticle" class="p-6">
            <h2 class="text-lg font-medium text-gray-900">
                {{ $editingArticle?->exists ? __('Edit Article') : __('Create Article') }}
            </h2>

            <div class="mt-6 space-y-6">
                <div>
                    <x-label for="title" value="{{ __('Title') }}" />
                    <x-input id="title" wire:model="editingArticle.title" class="mt-1 block w-full" type="text" />
                    <x-input-error for="editingArticle.title" class="mt-2" />
                </div>

                <div>
                    <x-label for="slug" value="{{ __('Slug') }}" />
                    <x-input id="slug" wire:model="editingArticle.slug" class="mt-1 block w-full" type="text" placeholder="{{ __('Leave empty to auto-generate') }}" />
                    <x-input-error for="editingArticle.slug" class="mt-2" />
                </div>

                <div>
                    <x-label for="content" value="{{ __('Content') }}" />
                    <div class="mt-1 bg-white">
                        <div class="max-w-4xl mx-auto">
                            <x-textarea id="content" wire:model="editingArticle.content" class="mt-1 block w-full" rows="20" />
                        </div>
                    </div>
                    <x-input-error for="editingArticle.content" class="mt-2" />
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <x-label for="category" value="{{ __('Category') }}" />
                        <x-select id="category" wire:model="editingArticle.category_id" class="mt-1 block w-full">
                            <option value="">{{ __('Select Category') }}</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </x-select>
                        <x-input-error for="editingArticle.category_id" class="mt-2" />
                    </div>

                    <div>
                        <x-label for="status" value="{{ __('Status') }}" />
                        <x-select id="status" wire:model="editingArticle.status" class="mt-1 block w-full">
                            <option value="draft">{{ __('Draft') }}</option>
                            <option value="published">{{ __('Published') }}</option>
                            <option value="archived">{{ __('Archived') }}</option>
                        </x-select>
                        <x-input-error for="editingArticle.status" class="mt-2" />
                    </div>
                </div>

                <div class="flex items-center">
                    <x-checkbox id="is_featured" wire:model="editingArticle.is_featured" />
                    <x-label for="is_featured" value="{{ __('Feature this article') }}" class="ml-2" />
                </div>

                <div>
                    <x-label for="attachments" value="{{ __('Attachments') }}" />
                    <input 
                        type="file" 
                        wire:model="attachments" 
                        multiple 
                        class="mt-1 block w-full text-sm text-gray-500
                            file:mr-4 file:py-2 file:px-4
                            file:rounded-full file:border-0
                            file:text-sm file:font-semibold
                            file:bg-blue-50 file:text-blue-700
                            hover:file:bg-blue-100"
                    />
                    <x-input-error for="attachments.*" class="mt-2" />
                </div>

                @if($editingArticle?->exists && $editingArticle->attachments->isNotEmpty())
                    <div>
                        <x-label value="{{ __('Current Attachments') }}" />
                        <div class="mt-1 space-y-2">
                            @foreach($editingArticle->attachments as $attachment)
                                <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg">
                                    <div class="flex items-center">
                                        <x-icon name="paper-clip" class="h-5 w-5 text-gray-400" />
                                        <span class="ml-2 text-sm text-gray-900">{{ $attachment->name }}</span>
                                    </div>
                                    <a href="{{ Storage::url($attachment->path) }}" target="_blank" class="text-sm text-blue-600 hover:text-blue-500">
                                        {{ __('Download') }}
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="mt-6 flex justify-end gap-x-4">
                <x-button type="button" variant="secondary" x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-button>
                <x-button type="submit">
                    {{ __('Save') }}
                </x-button>
            </div>
        </form>
    </x-modal>

    <!-- Category Form Modal -->
    <x-modal name="category-form" :show="false">
        <form wire:submit="saveCategory" class="p-6">
            <h2 class="text-lg font-medium text-gray-900">
                {{ $editingCategory?->exists ? __('Edit Category') : __('Create Category') }}
            </h2>

            <div class="mt-6 space-y-6">
                <div>
                    <x-label for="name" value="{{ __('Name') }}" />
                    <x-input id="name" wire:model="editingCategory.name" class="mt-1 block w-full" type="text" />
                    <x-input-error for="editingCategory.name" class="mt-2" />
                </div>

                <div>
                    <x-label for="description" value="{{ __('Description') }}" />
                    <x-textarea id="description" wire:model="editingCategory.description" class="mt-1 block w-full" rows="3" />
                    <x-input-error for="editingCategory.description" class="mt-2" />
                </div>

                <div>
                    <x-label for="parent_id" value="{{ __('Parent Category') }}" />
                    <x-select id="parent_id" wire:model="editingCategory.parent_id" class="mt-1 block w-full">
                        <option value="">{{ __('None') }}</option>
                        @foreach($categories as $category)
                            @if(!$editingCategory?->exists || $category->id !== $editingCategory->id)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endif
                        @endforeach
                    </x-select>
                    <x-input-error for="editingCategory.parent_id" class="mt-2" />
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-x-4">
                <x-button type="button" variant="secondary" x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-button>
                <x-button type="submit">
                    {{ __('Save') }}
                </x-button>
            </div>
        </form>
    </x-modal>
</div>

@push('scripts')
<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('notify', ({ type, message }) => {
            // Implement your notification system here
            console.log(type, message);
        });
    });
</script>
@endpush
