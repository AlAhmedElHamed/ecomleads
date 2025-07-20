<div>
    <!-- Header with Create Button -->
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-lg font-medium text-gray-900">Lead Scoring Rules</h3>
        <button wire:click="$set('showRuleModal', true)" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:outline-none focus:border-indigo-700 focus:ring focus:ring-indigo-200 active:bg-indigo-600 disabled:opacity-25 transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Add Scoring Rule
        </button>
    </div>

    <!-- Scoring Rules List -->
    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul class="divide-y divide-gray-200">
            @forelse($scoringRules ?? [] as $rule)
                <li class="px-6 py-4 hover:bg-gray-50">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="flex items-center">
                                <h4 class="text-lg font-medium text-gray-900">{{ $rule->name }}</h4>
                                <span class="ml-2 px-2.5 py-0.5 rounded-full text-xs font-medium {{ $rule->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $rule->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            <p class="mt-1 text-sm text-gray-500">{{ $rule->description }}</p>
                            <div class="mt-2 flex items-center text-sm text-gray-500">
                                <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                                Score Impact: +{{ $rule->score }} points
                            </div>
                        </div>
                        <div class="flex space-x-3">
                            <button wire:click="editRule({{ $rule->id }})" class="text-indigo-600 hover:text-indigo-900">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </button>
                            <button wire:click="deleteRule({{ $rule->id }})" class="text-red-600 hover:text-red-900">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </li>
            @empty
                <li class="px-6 py-12">
                    <div class="text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No scoring rules</h3>
                        <p class="mt-1 text-sm text-gray-500">Get started by creating a new scoring rule.</p>
                    </div>
                </li>
            @endforelse
        </ul>
    </div>

    <!-- Scoring Rule Modal -->
    <x-modal wire:model="showRuleModal">
        <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">
                {{ isset($scoringRule['id']) ? 'Edit Scoring Rule' : 'Create New Scoring Rule' }}
            </h3>
            
            <form wire:submit.prevent="saveRule">
                <div class="space-y-4">
                    <!-- Rule Name -->
                    <div>
                        <label for="ruleName" class="block text-sm font-medium text-gray-700">Rule Name</label>
                        <input type="text" id="ruleName" wire:model="scoringRule.name" 
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        @error('scoringRule.name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Rule Description -->
                    <div>
                        <label for="ruleDescription" class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea id="ruleDescription" wire:model="scoringRule.description" rows="3"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                        @error('scoringRule.description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Score Points -->
                    <div>
                        <label for="scorePoints" class="block text-sm font-medium text-gray-700">Score Points</label>
                        <input type="number" id="scorePoints" wire:model="scoringRule.score" min="1" max="100"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        @error('scoringRule.score') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Rule Conditions -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Rule Conditions</label>
                        @foreach($scoringRule['conditions'] as $index => $condition)
                            <div class="flex items-center space-x-4 mb-4">
                                <div class="flex-1">
                                    <select wire:model="scoringRule.conditions.{{ $index }}.field"
                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                        <option value="">Select Field</option>
                                        <option value="email">Email</option>
                                        <option value="phone">Phone</option>
                                        <option value="company_size">Company Size</option>
                                        <option value="industry">Industry</option>
                                        <option value="budget">Budget</option>
                                    </select>
                                </div>
                                <div class="flex-1">
                                    <select wire:model="scoringRule.conditions.{{ $index }}.operator"
                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                        <option value="">Select Operator</option>
                                        <option value="equals">Equals</option>
                                        <option value="contains">Contains</option>
                                        <option value="greater_than">Greater Than</option>
                                        <option value="less_than">Less Than</option>
                                        <option value="between">Between</option>
                                    </select>
                                </div>
                                <div class="flex-1">
                                    <input type="text" wire:model="scoringRule.conditions.{{ $index }}.value"
                                        placeholder="Value"
                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                </div>
                                <button type="button" wire:click="removeCondition({{ $index }})"
                                    class="text-red-600 hover:text-red-900">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        @endforeach

                        <button type="button" wire:click="addCondition"
                            class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <svg class="-ml-0.5 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Add Condition
                        </button>
                    </div>

                    <!-- Active Status -->
                    <div class="flex items-center">
                        <input type="checkbox" id="isActive" wire:model="scoringRule.is_active"
                            class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="isActive" class="ml-2 block text-sm text-gray-900">
                            Rule is active
                        </label>
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" wire:click="$set('showRuleModal', false)"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Cancel
                    </button>
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        {{ isset($scoringRule['id']) ? 'Update Rule' : 'Create Rule' }}
                    </button>
                </div>
            </form>
        </div>
    </x-modal>
</div>
