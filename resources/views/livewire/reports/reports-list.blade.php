<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Reports') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Lead Generation Report -->
                    <div class="border rounded-lg p-6">
                        <h3 class="text-lg font-medium mb-4">Lead Generation</h3>
                        <p class="text-gray-600 mb-4">Analyze lead generation performance and trends</p>
                        <a href="#" class="text-indigo-600 hover:text-indigo-900">View Report →</a>
                    </div>

                    <!-- Campaign Performance -->
                    <div class="border rounded-lg p-6">
                        <h3 class="text-lg font-medium mb-4">Campaign Performance</h3>
                        <p class="text-gray-600 mb-4">Track campaign metrics and ROI</p>
                        <a href="#" class="text-indigo-600 hover:text-indigo-900">View Report →</a>
                    </div>

                    <!-- Conversion Analytics -->
                    <div class="border rounded-lg p-6">
                        <h3 class="text-lg font-medium mb-4">Conversion Analytics</h3>
                        <p class="text-gray-600 mb-4">Monitor conversion rates and optimization</p>
                        <a href="#" class="text-indigo-600 hover:text-indigo-900">View Report →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
