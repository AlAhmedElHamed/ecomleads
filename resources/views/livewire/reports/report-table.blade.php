<div>
    <div class="sm:flex sm:gap-x-4 sm:items-center mb-6">
        <div class="flex-1">
            <x-input type="search" wire:model.live.debounce.300ms="searchQuery" 
                     placeholder="Search..." class="w-full" />
        </div>
        <div class="mt-4 sm:mt-0 sm:flex-shrink-0">
            <x-select wire:model.live="perPage" class="w-full sm:w-auto">
                <option value="10">10 per page</option>
                <option value="25">25 per page</option>
                <option value="50">50 per page</option>
                <option value="100">100 per page</option>
            </x-select>
        </div>
        <div class="mt-4 sm:mt-0 sm:flex-shrink-0">
            <x-button wire:click="exportSelected" class="w-full sm:w-auto">
                Export Selected
            </x-button>
        </div>
    </div>

    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <label class="flex items-center">
                                <x-checkbox wire:model.live="selectAll" />
                            </label>
                        </th>
                        @foreach($template->fields as $field)
                            <th scope="col" 
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer"
                                wire:click="sortBy('{{ $field['key'] }}')">
                                <div class="flex items-center space-x-1">
                                    <span>{{ $field['label'] }}</span>
                                    @if($sortField === $field['key'])
                                        <x-icon name="{{ $sortDirection === 'asc' ? 'chevron-up' : 'chevron-down' }}" 
                                               class="w-4 h-4" />
                                    @endif
                                </div>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($data as $row)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <label class="flex items-center">
                                    <x-checkbox wire:model.live="selectedRows" value="{{ $row['id'] }}" />
                                </label>
                            </td>
                            @foreach($template->fields as $field)
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if(isset($field['format']))
                                        <span class="{{ $field['format']['class'] ?? '' }}">
                                            {!! $field['format']['prefix'] ?? '' !!}
                                            {{ data_get($row, $field['key']) }}
                                            {!! $field['format']['suffix'] ?? '' !!}
                                        </span>
                                    @else
                                        {{ data_get($row, $field['key']) }}
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($template->fields) + 1 }}" class="px-6 py-4 text-center text-gray-500">
                                No data available.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $data->links() }}
    </div>
</div>
