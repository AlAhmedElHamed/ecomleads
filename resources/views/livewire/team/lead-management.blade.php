<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <!-- Header -->
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-2xl font-semibold text-gray-800">Lead Management Center</h2>
                    <p class="mt-1 text-sm text-gray-600">Manage your lead forms, assignment rules, and scoring criteria.</p>
                </div>

                <!-- Tabs -->
                <div class="border-b border-gray-200">
                    <nav class="-mb-px flex space-x-8 px-6" aria-label="Tabs">
                        <button wire:click="$set('activeTab', 'forms')" 
                            class="{{ $activeTab === 'forms' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            Lead Forms
                        </button>
                        <button wire:click="$set('activeTab', 'assignment')"
                            class="{{ $activeTab === 'assignment' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            Assignment Rules
                        </button>
                        <button wire:click="$set('activeTab', 'scoring')"
                            class="{{ $activeTab === 'scoring' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            Lead Scoring
                        </button>
                    </nav>
                </div>

                <!-- Content Area -->
                <div class="p-6">
                    @if($activeTab === 'forms')
                        @include('livewire.team.partials.lead-forms')
                    @elseif($activeTab === 'assignment')
                        @include('livewire.team.partials.lead-assignment')
                    @else
                        @include('livewire.team.partials.lead-scoring')
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
